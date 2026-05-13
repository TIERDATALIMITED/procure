<?php

namespace App\Http\Controllers;

use App\department_employees;
use App\Exports\SuppliersExport;
use App\prq_submissions;
use App\supplier_attachments_pq_conditionals;
use App\supplier_category_products;
use App\supplier_prequalification_attachments;
use App\supplier_prequalification_categories;
use App\supplier_prequalification_custom_fields;
use App\supplier_prequalification_files;
use App\supplier_prequalification_payments;
use App\supplier_prequalification_products;
use App\supplier_prequalifications;
use App\supplier_prq_attachments;
use App\User;
use Illuminate\Http\Request;
use App\suppliers;
use App\supplier_departments;
use Illuminate\Support\Facades\DB;
use App\department;
use App\Http\Requests\suppliers\UpdateSupplierDocumentRequest;
use mysql_xdevapi\CrudOperationBindable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Routing\Controller;
use App\Http\Controllers\MpesaController;

class SuppliersController extends Controller
{

    public function createSupplierPRQ()
    {
        return view("create_supplier_prequalification");
    }

    public function getEditSupplierPRQPage($prq_id)
    {
        return view("edit_supplier_prequalification");
    }

    public function exportSuppliers()
    {
        return (new SuppliersExport())->download('suppliers.xlsx');
    }
    public function createSupplier()
    {
        return view('create_supplier');
    }

    public function getSuppliers()
    {
        return view('suppliers');
    }


    public function getPrequalificationsDetailsPage($prq_id)
    {
        $prq = supplier_prequalifications::find($prq_id);

        $prq_name = $prq->name;

        return view("supplier_prq_details", compact("prq_name"));
    }

    public function makePQPayments(Request $request)
    {
        try {
            // Validate input
            $request->validate([
                'phone_number' => ['required', 'regex:/^(07\d{8}|2547\d{8})$/'],
                'amount' => 'required|numeric|min:1'
            ]);

            // Format phone number to international format (convert 07xxxxxxxx to 2547xxxxxxxx)
            $formattedPhone = preg_replace('/^07/', '2547', $request->phone_number);
            $amount = $request->amount;

            // Store payment record
            supplier_prequalification_payments::create([
                "user_id" => auth()->user()->id,
                "prq_id" => $request->prq_id,
                "phone_number" => $formattedPhone,
                "amount" => $amount,
                "status" => "pending"
            ]);

            // Call MpesaController
            $mpesa = new MpesaController();
            $stkResponse = $mpesa->stkPush($formattedPhone, $amount);

            if (isset($stkResponse['ResponseCode']) && $stkResponse['ResponseCode'] == "0") {
                return returnSuccessJson("STK Push sent successfully. Check your phone.");
            } else {
                return returnFailureJson("Payment request failed.");
            }

        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }
    public function confirmPQPayments(Request $request)
    {
        try {
            setTenantConnection("proc_tier_data_limited_20200206042040");

            $TransID = $request->TransID;
            //$TransTime = $request->TransTime;
            $TransAmount = $request->TransAmount;
            //$BillRefNumber = $request->BillRefNumber;
            $MSISDN = $request->MSISDN;
            /*$FirstName = $request->FirstName;
            $MiddleName = $request->MiddleName;
            $LastName = $request->LastName;*/

            $supplier_prequalification = supplier_prequalification_payments::where(["phone_number" => $MSISDN, "amount" => $TransAmount])->first();

            if (!is_null($supplier_prequalification)) {
                $supplier_prequalification->status = "paid";
                $supplier_prequalification->trans_id = $TransID;
                $supplier_prequalification->save();
            }
        } catch (\Exception $e) {
        }
    }

    public function getSupplierPRQDetails($prq_id)
    {
        $prq = supplier_prequalifications::find($prq_id);

        //$rfq_payment = rfq_suppliers::where(["rfq_id" => $rfq_id, "supplier_id" => $supplier_id])->first();

        $prq_submission = prq_submissions::where(["id" => $prq_id])->first();

        $categories = supplier_prequalification_categories::where("supplier_pre_id", $prq_id)->get();

        $quotations = supplier_category_products::leftJoin("supplier_prequalification_products", "supplier_category_products.prq_id", "supplier_prequalification_products.supplier_pre_id")->where(["supplier_category_products.prq_submission_id" => $prq_id])->select("product_name", "supplier_pre_category_id")->groupBy("prq_id")->get();

        $attachements = supplier_prq_attachments::where(["prq_submission_id" => $prq_id])->get();

        return response()->json(array(
            "prq_name" => $prq->name,
            "payment_status" => "Free",
            "start_date" => $prq->start_date,
            "closing_date" => $prq->closing_date,
            "notes" => $prq->notes,
            "fee" => $prq->fees,
            "documents" => $attachements,
            "products" => $quotations,
            "supplier_name" => $prq_submission->name,
            "phone_number" => $prq_submission->phone_number,
            "email" => $prq_submission->email,
            "categories" => $categories,
            "additional_fields" => is_null($prq_submission) ? array() : json_decode($prq_submission->additional_fields, true)
        ));
    }

    public function submitSupplierPrequalification(Request $request)
    {
        try {
            /* setAdminConnection();

            $company = DB::table("company")->where("id",$request->company_id )->first();

            setTenantConnection($company->database_name);*/

            DB::beginTransaction();


            $prq_id = prq_submissions::create(
                array(
                    "prq_id" => $request->prq_id,
                    "user_id" => auth()->user()->id,
                    "additional_fields" => json_encode($request->additional_fields)
                )
            )->id;

            foreach ($request->products as $product) {
                supplier_category_products::create(array(
                    "prq_id" => $request->prq_id,
                    "prq_submission_id" => $prq_id,
                    "prq_product_id" => $product["id"],
                ));
            }

            foreach ($request->attachments as $attachment) {
                supplier_prq_attachments::create(
                    array(
                        "prq_id" => $request->prq_id,
                        "prq_submission_id" => $prq_id,
                        "attachment_name" => $attachment["document_name"],
                        "file_name" => $attachment["document_name"],
                        "document_url" => $attachment["document_url"]
                    )
                );
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {

            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }


    // get urls of kra_pin, payment_details, tax_pin, srf, identification, cert_of_registration using supplier_id
    public function getSupplierDocuments()
    {
        $supplier_id = session("supplier_id");
        // get current database
        setAdminConnection();
        $user = DB::table("users")->where("email", auth()->user()->email)->first();
        $company = DB::table("company")->where("database_name", $user->current_database)->first();
        setTenantConnection($user->current_database);
        // get the urls of the documents from the database table called suppliers
        $supplier = DB::table("suppliers")->where("id", $supplier_id)->first();
        $supplier_documents = array(
            "kra_pin" => $supplier->kra_pin,
            "payment_details" => $supplier->payment_details,
            "tax_pin" => $supplier->tax_pin_url,
            "srf" => $supplier->srf_url,
            "identification" => $supplier->identification_url,
            "cert_of_registration" => $supplier->cert_of_registration_url
        );
        return response()->json($supplier_documents);

    }


    public function viewSupplierDocuments($supplier_id){
        session(["supplier_id" => $supplier_id]);
        // get supplier name from supplier id
        $supplier = DB::table("suppliers")->where("id", $supplier_id)->first();
        $supplier_name = $supplier->supplier_name;
        session(["supplier_name" => $supplier_name]);
        return view("view_supplier_documents", compact("supplier_name"));
    }



    public function getSupplierPrequalifications()
    {
        $supplier_prequalifications_arr = array();
        $supplier_prequalifications = supplier_prequalifications::select("supplier_prequalifications.id", "supplier_prequalifications.name", "start_date", "closing_date", "notes", "fees")->distinct()->get();

        foreach ($supplier_prequalifications as $supplier_prequalification) {
            $supplier_prequalification_payment = supplier_prequalification_payments::where(["user_id" => auth()->user()->id, "prq_id" => $supplier_prequalification->id])->first();
            $status = "not paid";
            $submitted = "not submitted";

            $prq_submission = prq_submissions::where(["prq_id" => $supplier_prequalification->id, "user_id" => auth()->user()->id])->first();

            if (!is_null($supplier_prequalification_payment)) {
                $status = $supplier_prequalification_payment->status;
            }

            if (!is_null($prq_submission)) {
                $submitted = "submitted";
            }

            array_push($supplier_prequalifications_arr, array(
                "id" => $supplier_prequalification->id,
                "name" => $supplier_prequalification->name,
                "start_date" => $supplier_prequalification->start_date,
                "closing_date" => $supplier_prequalification->closing_date,
                "notes" => $supplier_prequalification->notes,
                "fees" => $supplier_prequalification->fees,
                "status" => $status,
                "submission_status" => $submitted
            ));
        }

        return response()->json($supplier_prequalifications_arr);
    }

    public function getPrequalificationPage($pre_qualification_id)
    {

        /*setAdminConnection();

        $db = DB::table("company")->where("id","=", $company_id)->first();


        $current_database = $db->database_name;

        setTenantConnection($current_database);*/


        $prf_obj = supplier_prequalifications::find($pre_qualification_id);

        $prequalification_name = strtoupper($prf_obj->name);

        return view("supplier_prequalification_submission", compact("prequalification_name"));
    }

    public function getSupplierPrequalificationDetails($pre_qualification_id)
    {

        $supplier_products_arr = array();
        $custom_fields_arr = array();


        $supplier_prequalification = supplier_prequalifications::find($pre_qualification_id);

        $supplier_prequalification_files = supplier_prequalification_files::where("supplier_pre_id", $pre_qualification_id)->get();

        $supplier_prequalification_attachements = supplier_prequalification_attachments::where("supplier_pre_id", $pre_qualification_id)->get();

        $categories = supplier_prequalification_categories::where("supplier_pre_id", $pre_qualification_id)->get();

        $custom_fields = supplier_prequalification_custom_fields::where("supplier_pre_id", $pre_qualification_id)->select("schema")->get();

        $supplier_prequalification_payment = supplier_prequalification_payments::where(["prq_id" => $pre_qualification_id, "user_id" => auth()->user()->id])->first();

        $payment_status = "not paid";

        $amount_paid = supplier_prequalification_payments::where(["prq_id" => $pre_qualification_id, "user_id" => auth()->user()->id, "status" => "paid"])->sum("amount");

        if (!is_null($supplier_prequalification_payment)) {
            $payment_status = $supplier_prequalification_payment->status;
        }

        foreach ($categories as $category) {

            $products = array();

            $supplier_products = supplier_prequalification_products::where(["supplier_pre_id" => $pre_qualification_id, "supplier_pre_category_id" => $category["id"]])->get();

            foreach ($supplier_products as $supplier_product) {
                array_push($products, array(
                    "product_name" => $supplier_product->product_name,
                    "product_code" => $supplier_product->product_code,
                    "id" => $supplier_product->id,
                ));
            }

            $supplier_products_arr[$category["category_name"]] = $products;
        }

        foreach ($custom_fields as $custom_field) {
            array_push($custom_fields_arr, json_decode($custom_field->schema, true));
        }

        return response()->json(array(
            "name" => $supplier_prequalification->name,
            "start_date" => $supplier_prequalification->start_date,
            "closing_date" => $supplier_prequalification->closing_date,
            "notes" => $supplier_prequalification->notes,
            "fee" => $supplier_prequalification->fees,
            "documents" => $supplier_prequalification_files,
            "products" => $supplier_products_arr,
            "attachments" => $supplier_prequalification_attachements,
            "custom_fields" => $custom_fields_arr,
            "payment_status" => $payment_status,
            "amount_paid" => $amount_paid
        ));
    }

    public function getEditableSupplierPrequalificationDetails($pre_qualification_id)
    {




        $supplier_products_arr = array();
        $custom_fields_arr = array();
        $supplier_prequalification_attachements_arr = array();


        $supplier_prequalification = supplier_prequalifications::find($pre_qualification_id);

        $supplier_prequalification_files = supplier_prequalification_files::where("supplier_pre_id", $pre_qualification_id)->get();

        $supplier_prequalification_attachements = supplier_prequalification_attachments::where("supplier_pre_id", $pre_qualification_id)->get();



        $categories = supplier_prequalification_categories::where("supplier_pre_id", $pre_qualification_id)->get();

        $custom_fields = supplier_prequalification_custom_fields::where("supplier_pre_id", $pre_qualification_id)->select("schema")->get();

        foreach ($categories as $category) {

            $products = array();

            $supplier_products = supplier_prequalification_products::where(["supplier_pre_id" => $pre_qualification_id, "supplier_pre_category_id" => $category["id"]])->get();

            foreach ($supplier_products as $supplier_product) {
                array_push($products, array(
                    "product_name" => $supplier_product->product_name,
                    "product_code" => $supplier_product->product_code,
                    "id" => $supplier_product->id,
                ));
            }

            array_push($supplier_products_arr, array(
                "id" => $category["id"],
                "category_name" => $category["category_name"],
                "categories" => $products
            ));
        }

        foreach ($custom_fields as $custom_field) {
            array_push($custom_fields_arr, json_decode($custom_field->schema, true));
        }

        foreach ($supplier_prequalification_attachements as $supplier_prequalification_attachement) {
            $attachments = supplier_attachments_pq_conditionals::where(["supplier_prequalification_attachment_id" => $supplier_prequalification_attachement->id])->join("supplier_prequalification_products", "supplier_prequalification_products.id", "supplier_attachments_pq_conditionals.supplier_category_id")->select("supplier_attachments_pq_conditionals.id", "product_name", "product_code", "supplier_pre_id", "supplier_pre_category_id")->get()->toArray();

            array_push($supplier_prequalification_attachements_arr, array(
                "id" => $supplier_prequalification_attachement->id,
                "attachment_name" => $supplier_prequalification_attachement->attachment_name,
                "is_required" => $supplier_prequalification_attachement->is_mandatory,
                "supplier_pre_id" => $supplier_prequalification_attachement->supplier_pre_id,
                "attachments" => $attachments
            ));
        }

        return response()->json(array(
            "id" => $supplier_prequalification->id,
            "name" => $supplier_prequalification->name,
            "start_date" => $supplier_prequalification->start_date,
            "closing_date" => $supplier_prequalification->closing_date,
            "notes" => $supplier_prequalification->notes,
            "fee" => $supplier_prequalification->fees,
            "documents" => $supplier_prequalification_files,
            "products" => $supplier_products_arr,
            "attachments" => $supplier_prequalification_attachements_arr,
            "custom_fields" => $custom_fields_arr
        ));
    }

    public function createSupplierPrequalification(Request $request)
    {
        try {

            setAdminConnection();

            $user = DB::table("users")->where("email", auth()->user()->email)->first();

            $company = DB::table("company")->where("database_name", $user->current_database)->first();

            setTenantConnection($user->current_database);



            DB::beginTransaction();


            $supplier_rfq_id = supplier_prequalifications::create(
                array(
                    "name" => $request->rfq_name,
                    "start_date" => $request->start_date,
                    "closing_date" => $request->closing_date,
                    "notes" => $request->notes,
                    "fees" => $request->fees,
                    "company_id" => $company->id
                )
            )->id;


            //documents
            foreach ($request->documents as $document) {
                supplier_prequalification_files::create(
                    array(
                        "document_name" => $document["document_name"],
                        "document_url" =>  $document["document_url"],
                        "supplier_pre_id" => $supplier_rfq_id
                    )
                );
            }



            foreach ($request->categories as $category) {

                $category_id = supplier_prequalification_categories::create(array(
                    "category_name" => $category["category_title"],
                    "supplier_pre_id" => $supplier_rfq_id
                ))->id;

                //products
                foreach ($category["products"] as $product) {
                    supplier_prequalification_products::create(
                        array(
                            "product_code" => $product["product_code"],
                            "product_name" => $product["item_name"],
                            "supplier_pre_id" => $supplier_rfq_id,
                            "supplier_pre_category_id" => $category_id
                        )
                    );
                }
            }


            //supplier attachments
            foreach ($request->supplier_attachments as  $supplier_attachment) {
                supplier_prequalification_attachments::create(array(
                    "attachment_name" => $supplier_attachment,
                    "supplier_pre_id" => $supplier_rfq_id
                ));
            }

            //custom fields
            foreach ($request->custom_fields as $custom_field) {
                supplier_prequalification_custom_fields::create(
                    array(
                        "supplier_pre_id" => $supplier_rfq_id,
                        "schema" => json_encode($custom_field)
                    )

                );
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();
            return returnFailureJson($e->getMessage());
        }
    }

    public function editSupplierPrequalification(Request $request)
    {
        try {
            setAdminConnection();

            $user = DB::table("users")->where("email", auth()->user()->email)->first();

            $company = DB::table("company")->where("database_name", $user->current_database)->first();

            setTenantConnection($user->current_database);


            DB::beginTransaction();

            $supplier_prequalification = supplier_prequalifications::find($request->id);
            $supplier_prequalification->name = $request->name;
            $supplier_prequalification->start_date = $request->start_date;
            $supplier_prequalification->closing_date = $request->closing_date;
            $supplier_prequalification->notes = $request->notes;
            $supplier_prequalification->fees = $request->fee;
            $supplier_prequalification->company_id = $company->id;
            $supplier_prequalification->save();


            //documents
            supplier_prequalification_files::where("supplier_pre_id", $request->id)->delete();
            foreach ($request->documents as $document) {
                supplier_prequalification_files::create(
                    array(
                        "document_name" => $document["document_name"],
                        "document_url" =>  $document["document_url"],
                        "supplier_pre_id" => $request->id
                    )
                );
            }



            foreach ($request->categories as $supplier_category) {

                $category_id = 0;

                if ($supplier_category["id"] > 0) {
                    $category_id = $supplier_category["id"];
                    $supplier_prequalification_category = supplier_prequalification_categories::find($supplier_category["id"]);
                    $supplier_prequalification_category->category_name = $supplier_category["category_name"];
                    $supplier_prequalification_category->save();
                } else {
                    $category_id = supplier_prequalification_categories::create(array(
                        "category_name" => $supplier_category["category_name"],
                        "supplier_pre_id" => $request->id
                    ))->id;
                }

                //products
                supplier_prequalification_products::where(["supplier_pre_id" => $request->id, "supplier_pre_category_id" => $category_id])->delete();

                foreach ($supplier_category["categories"] as  $product) {

                    supplier_prequalification_products::create(
                        array(
                            "product_code" => $product["product_code"],
                            "product_name" => $product["product_name"],
                            "supplier_pre_id" => $request->id,
                            "supplier_pre_category_id" => $category_id
                        )
                    );
                }
            }

            //custom fields
            supplier_prequalification_custom_fields::where("supplier_pre_id", $request->id)->delete();

            foreach ($request->custom_fields as $custom_field) {
                supplier_prequalification_custom_fields::create(
                    array(
                        "supplier_pre_id" => $request->id,
                        "schema" => json_encode($custom_field)
                    )
                );
            }



            //supplier attachments
            supplier_prequalification_attachments::where("supplier_pre_id", $request->id)->delete();

            foreach ($request->attachments as  $supplier_attachment) {

                $supplier_attachment_id =  supplier_prequalification_attachments::create(array(
                    "attachment_name" => $supplier_attachment["attachment_name"],
                    "is_mandatory" => $supplier_attachment["is_required"],
                    "supplier_pre_id" => $request->id
                ))->id;

                foreach ($supplier_attachment["attachments"] as $attachment) {
                    $supplier_prequalification_product = supplier_prequalification_products::where("product_name", $attachment["product_name"])->first();

                    if (!is_null($supplier_prequalification_product)) {
                        supplier_attachments_pq_conditionals::create(array(
                            "supplier_prequalification_attachment_id" => $supplier_attachment_id,
                            "supplier_category_id" => $supplier_prequalification_product->id
                        ));
                    }
                }
            }


            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();
            return returnFailureJson($e->getMessage());
        }
    }


    public function searchSupplier($search_term)
    {

        $suppliers_arr = array();


        $suppliers = suppliers::where('supplier_name', 'like', '%' . $search_term . '%')->paginate(20);

        if (count($suppliers) > 0) {
            foreach ($suppliers as $supplier) {
                $supplier_departments = supplier_departments::join("departments", "departments.id", "supplier_departments.department_id")
                    ->where("supplier_id", $supplier->id)
                    ->select("department_name")

                    ->get()->toArray();


                array_push(
                    $suppliers_arr,
                    array(
                        "supplier_name" => $supplier->supplier_name,
                        "email_address" => $supplier->email_address,
                        "phone_number" => $supplier->phone_number,
                        "id" => $supplier->id,
                        "kra_pin" => $supplier->kra_pin,
                        "payment_details" => $supplier->payment_details,
                        "departments" => $supplier_departments

                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $suppliers->total(),
                'per_page' => $suppliers->perPage(),
                'current_page' => $suppliers->currentPage(),
                'last_page' => $suppliers->lastPage(),
                'from' => $suppliers->firstItem(),
                'to' => $suppliers->lastItem()
            ],
            'data' => $suppliers_arr
        ];

        return response()->json($response);
    }


    public function getPendingSuppliersJson()
    {
        return response()->json(suppliers::where("supplier_status", "inactive")->get());
    }

    public function approveSupplier(Request $request)
    {
        try {
            $supplier = suppliers::find($request->id);

            if ($supplier != null) {
                $supplier->supplier_status = "active";
                $supplier->save();

                //send email
                $user = User::find($supplier->user_id);

                $message = "Dear " . $user->name . " <br/> Your request for supplier addition <b>(" . $supplier->supplier_name . ")</b> has been  approved. <br/>";

                sendEmail($user->email, $message, "Supplier Approval Request - " . $supplier->supplier_name);

                return returnSuccessJson();
            } else {
                throw new \Exception("Supplier does not exist");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function declineSupplier(Request $request)
    {
        try {
            $supplier = suppliers::find($request->id);

            DB::table("suppliers")->where("id", $request->id)->delete();

            if ($supplier != null) {

                //send email

                $user = User::find($supplier->user_id);

                $message = "Dear " . $user->name . " <br/> your request for supplier addition (" . $supplier->supplier_name . ") has been  declined. <br/> Comments: " . $request->comments;

                sendEmail($user->email, $message, "Supplier Addition Denied - " . $supplier->supplier_name);

                return returnSuccessJson();
            } else {
                throw new \Exception("Supplier does not exist");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function saveSupplier(Request $request)
    {
        $supplier_name = $request->supplier_name;
        $email_address = $request->email_address;
        $phone_number = $request->phone_number;
        $kra_pin = $request->kra_pin;
        $payment_details = $request->payment_details;
        $departments = $request->departments;
        $additional_fields = $request->additional_fields;

        try {

            //check if supplier does exist
            $suppliers_exists = suppliers::where(["supplier_name" => strtoupper(trim($supplier_name))])->get()->count();

            if ($suppliers_exists > 0) {
                throw new \Exception("Supplier with the same name  or email address already exists.");
            } else {

                DB::beginTransaction();

                $supplier_obj = new suppliers();

                $supplier_obj->supplier_name = strtoupper(trim($supplier_name));
                $supplier_obj->email_address = strtoupper(trim($email_address));
                $supplier_obj->phone_number = $phone_number;
                $supplier_obj->kra_pin = $kra_pin;
                $supplier_obj->payment_details = $payment_details;
                $supplier_obj->additional_fields = json_encode($additional_fields);
                $supplier_obj->user_id = auth()->user()->id;

                $supplier_obj->save();

                foreach ($departments as $department) {

                    $supplier_department_obj = new supplier_departments();

                    $supplier_department_obj->supplier_id = $supplier_obj->id;
                    $supplier_department_obj->department_id = $department;

                    $supplier_department_obj->save();
                }

                DB::commit();

                return returnSuccessJson();
            }
        } catch (\Exception $e) {

            DB::rollback();

            return returnFailureJson($e->getMessage());
        }
    }

    public function approvePrequalifiedSupplier(Request $request)
    {
        $supplier_name = $request->supplier_name;
        $email_address = $request->email;
        $phone_number = $request->phone_number;
        $additional_fields = $request->additional_fields;

        $supplier_obj = new suppliers();

        $supplier_obj->supplier_name = strtoupper(trim($supplier_name));
        $supplier_obj->email_address = strtoupper(trim($email_address));
        $supplier_obj->phone_number = $phone_number;
        $supplier_obj->additional_fields = json_encode($additional_fields);
        $supplier_obj->user_id = auth()->user()->id;

        $supplier_obj->save();

        return returnSuccessJson();
    }


    public function addSupplier()
    {
        return view("add_supplier");
    }

    public function getSupplierDetailsPage($supplier_id)
    {
        $supplier = suppliers::find($supplier_id);

        try {
            if ($supplier->supplier_name != "") {

                return view('approve_supplier', compact('supplier'));
            } else {
                return back()->withErrors([
                    "message" => "Supplier not found."
                ]);
            }
        } catch (\Exception $e) {
            return back()->withErrors([
                "message" => "An error occurred. Please try again."
            ]);
        }
    }
    public function saveTempSupplier(Request $request)
    {

        try {

            $supplier_name = $request->supplier_name;
            $email_address = $request->email_address;
            $phone_number = $request->phone_number;
            $kra_pin = $request->kra_pin;
            $payment_details = $request->payment_details;



            $cert_of_registration_url = "";
            $identification_url = "";
            $srf_url = "";
            $tax_pin_url = "";

            if ($request->hasFile('certificate_of_registration')) {
                $file = $request->file('certificate_of_registration');

                $file_name = uniqid() . '.' . $file->getClientOriginalExtension();

                $destinationPath = public_path('/supplier_files');
                $file->move($destinationPath, $file_name);

                $cert_of_registration_url = url('/') . "/supplier_files/" . $file_name;
            }

            if ($request->hasFile('srf')) {
                $file = $request->file('srf');

                $file_name = uniqid() . '.' . $file->getClientOriginalExtension();

                $destinationPath = public_path('/supplier_files');
                $file->move($destinationPath, $file_name);

                $srf_url = url('/') . "/supplier_files/" . $file_name;
            }


            if ($request->hasFile('directors_id')) {
                $file = $request->file('directors_id');

                $file_name = uniqid() . '.' . $file->getClientOriginalExtension();

                $destinationPath = public_path('/supplier_files');
                $file->move($destinationPath, $file_name);

                $identification_url = url('/') . "/supplier_files/" . $file_name;
            }


            if ($request->hasFile('pin_certificate')) {
                $file = $request->file('pin_certificate');

                $file_name = uniqid() . '.' . $file->getClientOriginalExtension();

                $destinationPath = public_path('/supplier_files');
                $file->move($destinationPath, $file_name);

                $tax_pin_url = url('/') . "/supplier_files/" . $file_name;
            }


            //check if supplier does exist
            $suppliers_exists = suppliers::where(["supplier_name" => strtoupper(trim($supplier_name))])->get()->count();

            if ($suppliers_exists > 0) {
                throw new \Exception("Supplier with the same name  or email address already exists.");
            } else {

                DB::beginTransaction();

                $supplier_obj = new suppliers();

                $supplier_obj->supplier_name = strtoupper(trim($supplier_name));
                $supplier_obj->email_address = strtoupper(trim($email_address));
                $supplier_obj->phone_number = $phone_number;
                $supplier_obj->kra_pin = $kra_pin;
                $supplier_obj->payment_details = $payment_details;
                $supplier_obj->user_id = auth()->user()->id;
                $supplier_obj->cert_of_registration_url = $cert_of_registration_url;
                $supplier_obj->identification_url = $identification_url;
                $supplier_obj->srf_url = $srf_url;
                $supplier_obj->tax_pin_url = $tax_pin_url;
                $supplier_obj->supplier_status = "inactive";

                $supplier_obj->save();

                DB::commit();

                return returnSuccessJson();
            }
        } catch (\Exception $e) {

            DB::rollback();

            return returnFailureJson($e->getMessage());
        }
    }


    //function to get all supplier attachments



    public function updateSupplier(Request $request)
    {


        try {

            DB::beginTransaction();

            $supplier = suppliers::find($request->id);

            $supplier->supplier_name = $request->supplier_name;
            $supplier->email_address = $request->email_address;
            $supplier->phone_number = $request->phone_number;
            $supplier->kra_pin = $request->kra_pin;
            $supplier->payment_details = $request->payment_details;
            $supplier->additional_fields = json_encode($request->additional_fields);

            $supplier->save();

            supplier_departments::where(["supplier_id" => $supplier->id])->delete();

            foreach ($request->departments as $department) {

                $supplier_department_obj = new supplier_departments();

                $supplier_department_obj->supplier_id = $supplier->id;
                $supplier_department_obj->department_id = $department;

                $supplier_department_obj->save();
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {

            DB::rollback();

            return returnFailureJson($e->getMessage());
        }
    }

    public function restoreSupplier(Request $request)
    {
        try {
            suppliers::withTrashed()->find($request->id)->restore();

            return returnSuccessJson();
        } catch (\Exception $e) {
            info("supplier error");
            info($e);
            return returnFailureJson($e->getMessage());
        }
    }

    public function getArchivedSuppliers()
    {

        $suppliers_arr = array();

        $suppliers =  suppliers::onlyTrashed()->paginate(20);

        if (count($suppliers) > 0) {
            foreach ($suppliers as $supplier) {
                $supplier_departments = supplier_departments::join("departments", "departments.id", "supplier_departments.department_id")
                    ->where("supplier_id", $supplier->id)
                    ->select("department_name")
                    ->get()->toArray();


                array_push(
                    $suppliers_arr,
                    array(
                        "supplier_name" => $supplier->supplier_name,
                        "email_address" => $supplier->email_address,
                        "phone_number" => $supplier->phone_number,
                        "id" => $supplier->id,
                        "kra_pin" => $supplier->kra_pin,
                        "payment_details" => $supplier->payment_details,
                        "departments" => $supplier_departments

                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $suppliers->total(),
                'per_page' => $suppliers->perPage(),
                'current_page' => $suppliers->currentPage(),
                'last_page' => $suppliers->lastPage(),
                'from' => $suppliers->firstItem(),
                'to' => $suppliers->lastItem()
            ],
            'data' => $suppliers_arr
        ];

        return response()->json($response);
    }

    public function getSuppliersJson()
    {

        $suppliers_arr = array();

        $suppliers =  suppliers::orderBy("supplier_name", "asc")->where("supplier_status", "active")->paginate(20);

        if (count($suppliers) > 0) {
            foreach ($suppliers as $supplier) {
                $supplier_departments = supplier_departments::join("departments", "departments.id", "supplier_departments.department_id")
                    ->where("supplier_id", $supplier->id)
                    ->select("department_name")

                    ->get()->toArray();


                array_push(
                    $suppliers_arr,
                    array(
                        "supplier_name" => $supplier->supplier_name,
                        "email_address" => $supplier->email_address,
                        "phone_number" => $supplier->phone_number,
                        "id" => $supplier->id,
                        "kra_pin" => $supplier->kra_pin,
                        "payment_details" => $supplier->payment_details,
                        "departments" => $supplier_departments

                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $suppliers->total(),
                'per_page' => $suppliers->perPage(),
                'current_page' => $suppliers->currentPage(),
                'last_page' => $suppliers->lastPage(),
                'from' => $suppliers->firstItem(),
                'to' => $suppliers->lastItem()
            ],
            'data' => $suppliers_arr
        ];

        return response()->json($response);
    }


    public function getDepartmentSuppliers()
    {

        $department_id = department_employees::select("department_id")->where(["employee_id" => auth()->user()->id])->get();

        $supplier_departments = supplier_departments::select("supplier_id")->where("department_id", $department_id[0]->department_id)->get()->pluck("supplier_id")->toArray();

        return suppliers::select('supplier_name', 'id')
            ->whereIn("id", $supplier_departments)
            ->get()
            ->toJSON();
    }

    public function getAllSuppliers()
    {
        return response()->json(suppliers::where("supplier_status", "active")->get());
    }

    public function deleteSupplier(Request $request)
    {
        $supplier = suppliers::find($request->supplier_id);

        $supplier->delete();

        return response()->json(array("statusCode" => 200));
    }

    public function editSupplierDocument(UpdateSupplierDocumentRequest $request, $supplier_id)
    {
        $supplier = suppliers::find($supplier_id);

        if (!$supplier) {
            return response()->json([
                'message' => "Supplier not found"
            ], 404);
        }

        $file = $request->file('file');
        $file_name = uniqid() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('/supplier_files');
        $file->move($destinationPath, $file_name);
        $url = url('/') . "/supplier_files/" . $file_name;

        if ($request->fileName === 'certificate_of_registration') {
            $supplier->cert_of_registration_url = $url;
        }

        if ($request->fileName === 'srf') {
            $supplier->srf_url = $url;
        }

        if ($request->fileName === 'directors_id') {
            $supplier->identification_url = $url;
        }

        if ($request->fileName === 'pin_certificate') {
            $supplier->tax_pin_url = $url;
        }

        $supplier->save();

        return response()->json([
            'tax_pin_url' => $supplier->tax_pin_url,
            'identification_url' => $supplier->identification_url,
            'cert_of_registration_url' =>          $supplier->cert_of_registration_url,
            'srf_url' =>           $supplier->srf_url,
        ], 200);
    }


    public function editSupplier($supplier_id)
    {
        $supplier = suppliers::find($supplier_id);

        try {
            if ($supplier->supplier_name != "") {

                return view('edit_supplier', compact('supplier'));
            } else {
                return back()->withErrors([
                    "message" => "Supplier not found."
                ]);
            }
        } catch (\Exception $e) {
            return back()->withErrors([
                "message" => "An error occurred. Please try again."
            ]);
        }
    }

    public function getSupplierDetails($supplier_id)
    {

        $supplier = suppliers::find($supplier_id);


        $supplier_departments = Arr::flatten(supplier_departments::where("supplier_id", $supplier_id)
            ->select("department_id")
            ->get()->toArray());

        return response()->json(
            array(
                "id" => $supplier->id,
                "supplier_name" => $supplier->supplier_name,
                "email_address" => $supplier->email_address,
                "phone_number" => $supplier->phone_number,
                "kra_pin" => $supplier->kra_pin,
                "payment_details" => $supplier->payment_details,
                "tax_pin_url" => $supplier->tax_pin_url,
                "cert_of_registration_url" => $supplier->cert_of_registration_url,
                "identification_url" => $supplier->identification_url,
                "srf_url" => $supplier->srf_url,
                "departments" => $supplier_departments,
                "additional_fields" => json_decode($supplier->additional_fields, true),
                "department_type" => count($supplier_departments) > 0 ? "specific"  : "all"
            )
        );
    }
}
