<?php

namespace App\Http\Controllers;

use App\alternate_approvers;
use App\approval_workflow_approver_departments;
use App\approval_workflow_approvers;
use App\approval_workflow_steps;
use App\approval_workflows;
use App\brands;
use App\department_employees;
use App\documents;
use App\exchange_rates;
use App\pdf_settings;
use App\product_categories;
use App\purchase_order_custom_fields;
use App\purchase_request_custom_fields;
use App\qb_access;
use App\rfq_custom_fields;
use App\supplier_custom_fields;
use App\supplier_evaluations;
use App\supplier_settings;
use App\unit_of_measures;
use Illuminate\Http\Request;
use App\User;
use App\company_details;
use Illuminate\Support\Facades\DB;
use Image;

class SystemSettingsController extends Controller
{

    public function getAuditLogs($from_date, $to_date)
    {
        if($from_date == "all"){
            $audit_logs = DB::table("audits")->join("users","users.id","=","audits.user_id")->select("audits.id", "name","user_id", "event","auditable_type","old_values","new_values","ip_address","user_agent","audits.created_at")->orderBy("audits.created_at","desc")->paginate(20);
        }
        else{
            $audit_logs = DB::table("audits")->join("users","users.id","=","audits.user_id")->select("audits.id", "name","user_id", "event","auditable_type","old_values","new_values","ip_address","user_agent","audits.created_at")->whereBetween("audits.created_at",[$from_date, $to_date])->orderBy("audits.created_at","desc")->paginate(20);
        }

        $response = [
            'pagination' => [
                'total' => $audit_logs->total(),
                'per_page' => $audit_logs->perPage(),
                'current_page' => $audit_logs->currentPage(),
                'last_page' => $audit_logs->lastPage(),
                'from' => $audit_logs->firstItem(),
                'to' => $audit_logs->lastItem()
            ],
            'data' => $audit_logs->items()
        ];

        return response()->json($response);


    }

    public function index()
    {


        return view('company_settings');
    }


    public function deleteRFQCustomField(Request $request)
    {
        try{
            rfq_custom_fields::where("id", $request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }


    public function createRFQCustomField(Request $request)
    {
        try{
            $field_exists = rfq_custom_fields::where("name", $request->name)->count();

            if($field_exists < 1){
                rfq_custom_fields::create(
                    array(
                        "name" => $request->label,
                        "type" => $request->field_type,
                        "schema" => json_encode($request->schema)
                    )
                );

                return returnSuccessJson();
            }
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getRFQSchemaFields()
    {
        $fields_arr["fields"] = array();

        $fields = rfq_custom_fields::select("schema")->get();

        foreach ($fields as $field){
            array_push($fields_arr["fields"], json_decode($field["schema"], true));
        }

        return response()->json($fields_arr);
    }


    public function deletePurchaseOrderCustomField(Request $request)
    {
        try{


            purchase_order_custom_fields::where("id", $request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getPurchaseOrderSchemaFields()
    {
        $fields_arr = array();

        $fields = purchase_order_custom_fields::select("schema")->get();

        foreach ($fields as $field){
            array_push($fields_arr, json_decode($field["schema"], true));
        }

        return response()->json($fields_arr);
    }


    public function createPurchaseOrderCustomField(Request $request)
    {
        try{
            $field_exists = purchase_order_custom_fields::where("name", $request->name)->count();

            if($field_exists < 1){
                purchase_order_custom_fields::create(
                    array(
                        "name" => $request->label,
                        "type" => $request->field_type,
                        "schema" => json_encode($request->schema)
                    )
                );

                return returnSuccessJson();
            }
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }


    public function updatePurchaseOrderCustomField(Request $request)
    {
        try{
            $purchase_order_custom_field = purchase_order_custom_fields::find($request->id);

            $purchase_order_custom_field->name = $request->label;
            $purchase_order_custom_field->type = $request->field_type;
            $purchase_order_custom_field->schema = json_encode($request->schema);

            $purchase_order_custom_field->save();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getPurchaseOrderCustomFields()
    {

        $fields = purchase_order_custom_fields::all();


        return response()->json($fields);
    }


    public function deletePurchaseRequestCustomField(Request $request)
    {
        try{
            purchase_request_custom_fields::where("id", $request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }


    public function createSupplierCustomField(Request $request)
    {
        try{
            $field_exists = supplier_custom_fields::where("name", $request->name)->count();

            if($field_exists < 1){
                supplier_custom_fields::create(
                    array(
                        "name" => $request->label,
                        "type" => $request->field_type,
                        "schema" => json_encode($request->schema)
                    )
                );

                return returnSuccessJson();
            }
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getSupplierCustomFields()
    {

        $fields = supplier_custom_fields::all();


        return response()->json($fields);
    }


    public function getSupplierCustomSchemaFields()
    {
        $fields_arr = array();

        $fields = supplier_custom_fields::select("schema")->get();

        foreach ($fields as $field){
            array_push($fields_arr, json_decode($field["schema"], true));
        }

        return response()->json($fields_arr);
    }

    public function deleteSupplierCustomField(Request $request)
    {
        try{
            supplier_custom_fields::where("id", $request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function createPurchaseRequestCustomField(Request $request)
    {
        try{
            $field_exists = purchase_request_custom_fields::where("name", $request->name)->count();

            if($field_exists < 1){
                purchase_request_custom_fields::create(
                    array(
                        "name" => $request->label,
                        "type" => $request->field_type,
                        "schema" => json_encode($request->schema)
                    )
                );

                return returnSuccessJson();
            }
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getPurchaseRequestSchemaFields()
    {

        $fields = purchase_request_custom_fields::all();


        return response()->json($fields);
    }

    public function newTemplate()
    {
        return view("create_template");
    }

    public function getRFQCustomFields()
    {
        $fields_arr = array();

        $fields = rfq_custom_fields::all();

        foreach ($fields as $field){
            array_push($fields_arr, array(
                "id" => $field["id"],
                "name" => $field["name"],
                "type" => $field["type"],
                "schema" => json_decode($field["schema"], true)
            ));
        }

        return response()->json($fields_arr);
    }

    public function getCompanyDetails()
    {
        $company_details = company_details::get();
        info('company_details');
        info($company_details);

        if(count($company_details) > 0){
            $company_details = array(
                "id" => $company_details[0]->id,
                "company_name" => $company_details[0]->company_name,
                "company_logo"  => $company_details[0]->company_logo,
                "e_signature"  => $company_details[0]->e_signature,
                "e_stamp"  => $company_details[0]->e_stamp,
                "email_address"  => $company_details[0]->email_address,
                "phone_number"  => $company_details[0]->phone_number,
                "default_currency"  => $company_details[0]->default_currency,
                "po_prefix"  => $company_details[0]->po_prefix,
                "so_suffix"  => $company_details[0]->so_suffix,
                "pref_suf"  => $company_details[0]->pref_suf,
                "po_date"  => $company_details[0]->po_date
            );
        }
        else{
            $company_details = array(
                "id" => "",
                "company_name" => "",
                "company_logo"  => "",
                "email_address"  => "",
                "phone_number"  => "",
                "default_currency"  => "",
                 "po_prefix"  => "",
                 "so_suffix"  => "",
                "pref_suf"  => "",
                "po_date"  => ""
            );
        }

        return response()->json($company_details);

    }

    public function  getSupplierSettings()
    {
        $supplier_settings = supplier_settings::first();

        if(!is_null($supplier_settings)){
            return response()->json($supplier_settings);
        }
        else{
            return response()->json(array(
                "prq_prefix" => "",
                "pref_suf" => "",
                "prq_year" => ""
            ));
        }
    }

    public function saveSupplierSettings(Request $request)
    {
        try{
            supplier_settings::truncate();

            supplier_settings::create(array(
                "prq_prefix" => $request->prq_prefix,
                "pref_suf" => $request->pref_suf,
                "prq_year" => $request->prq_year
            ));

            return returnSuccessJson();

        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }




    }
    public function saveSettings(Request $request)
    {
        $company_name = $request->company_name;
        $email_address = strtoupper(trim($request->email_address));
        $phone_number = $request->phone_number;
        $company_logo = $request->company_logo;


        //$company_id = $request->company_id;
        $currency = $request->currency;
        $po_prefix = $request->po_prefix;
        $so_suffix = $request->so_suffix;
        $pref_suf = $request->pref_suf;
        $po_date =  $request->po_date ;



        //check image exists
        if ($request->hasFile('company_logo')){

            $image = $request->file('company_logo');
            $photoName = uniqid().'.'.$image->getClientOriginalExtension();

            $destinationPath = public_path('/logo');

            $image->move($destinationPath, $photoName);

            $company_logo = url('/')."/logo/".$photoName;

            $img = Image::make(public_path("/logo/")."".$photoName);/*->resize(null, 400, function ($constraint) {
                //$constraint->aspectRatio();
            });*/

            //$img = Image::make(public_path("/logo/")."".$photoName)->resize(2178, 615);


            //$img->save(public_path("/logo/")."".$photoName);


        }

        if ($request->hasFile('e_signature')){

            $image = $request->file('e_signature');
            $photoName = uniqid().'.'.$image->getClientOriginalExtension();

            $destinationPath = public_path('/');

            $image->move($destinationPath, $photoName);

            $e_signature = url('/').$photoName;


            //$img = Image::make(public_path("/logo/")."".$photoName)->resize(2178, 615);


            //$img->save(public_path("/")."".$photoName);


        }

        if ($request->hasFile('e_stamp')){

            $image = $request->file('e_stamp');
            $photoName = uniqid().'.'.$image->getClientOriginalExtension();

            $destinationPath = public_path('/');

            $image->move($destinationPath, $photoName);

            $e_stamp = url('/').$photoName;



        }

        //dd($company_id);

        company_details::truncate();

        $company_details = new company_details();

        $company_details->company_name = $company_name;
        $company_details->email_address = $email_address;
        $company_details->phone_number = $phone_number;
        $company_details->company_logo = $company_logo;
        /*$company_details->e_signature = $e_signature;
        $company_details->e_stamp = $e_stamp;*/
        $company_details->default_currency = $currency;
        $company_details->po_prefix = $po_prefix;
        $company_details->so_suffix = $so_suffix;
        $company_details->pref_suf = $pref_suf;
        $company_details->po_date = $po_date;
        $company_details->save();


        //redirect
        session()->flash("message","Success! Settings updated.");

        return redirect()->route("settings");

    }

    public function changePassword(Request $request)
    {
        $new_password = trim($request->new_password);
        $confirm_password = trim($request->confirm_password);


        if($new_password != $confirm_password){
            //return error
            return back()->withErrors([
                "message" => "Passwords do not match."
            ]);
        }

        setAdminConnection();


        DB::table("users")->where("id","=",auth()->user()->id)->update(["password" => bcrypt($new_password)]);

        $user = DB::table("users")->where("id","=",auth()->user()->id)->first();

        setTenantConnection($user->current_database);


        /*$user = User::find(auth()->user()->id);

        $user->password = bcrypt($new_password);

        $user->save();*/

        session()->flash("message","Success! New password updated.");

        return redirect()->route("changePassword");


    }

    public function deleteLogo($company_id)
    {
        $company_details = company_details::find($company_id);

        $company_details->company_logo = "";

        $company_details->save();

        session()->flash("message","Success! Logo deleted.");

        return redirect()->route("settings");

    }

    public function deleteEsignature($company_id)
    {
        $company_details = company_details::find($company_id);

        $company_details->e_signature = "";

        $company_details->save();

        session()->flash("message","Success! E-signature deleted.");

        return redirect()->route("settings");

    }

    public function deleteEstamp($company_id)
    {
        $company_details = company_details::find($company_id);

        $company_details->e_stamp = "";

        $company_details->save();

        session()->flash("message","Success! E-stamp deleted.");

        return redirect()->route("settings");

    }

    public function getDefaultCurrency()
    {
        $company_settings = company_details::all();

        $currencies = exchange_rates::select('name','symbol','code','exchange_rate')->get()->toArray();

        if(count($company_settings) > 0){
            return response()->json(array(
                "default_currency" => $company_settings[0]["default_currency"],
                "currencies" => $currencies
            ));
        }
        else{
            return response()->json(array(
                "default_currency" => "Not Set",
                "currencies" => $currencies
            ));
        }


    }

    

    public function saveCurrency(Request $request)
    {
        $currencies = $request->currencies;

        try{

            DB::beginTransaction();

            if(count($currencies) > 0){
                DB::table("exchange_rates")->delete();

                exchange_rates::insert($currencies);
            }

            DB::commit();

            return response()->json(array("status_code" => 200));

        }
        catch (\Exception $e){
            DB::rollBack();

            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }

    }

    public function getSupportedCurrencies()
    {
        return response()->json(exchange_rates::all());
    }

    public function changePasswordPage()
    {
        return view("change_password");
    }

    public function savePDFSettings(Request $request)
    {
        try{
            pdf_settings::truncate();
            pdf_settings::create($request->all());

            return returnSuccessJson();

        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getPDFSettings()
    {
        $pdf_settings = pdf_settings::first();

        if(is_null($pdf_settings))
        {
            $pdf_settings = array(
                "footer_text" => "",
                "company_name_on_pdf" => "no",
                "budget_on_pdf" => "no",
                "tax_on_pdf" => "no",
                "requester_on_pdf" => "no",
                "payment_status_on_pdf" => "no",
                "department_on_pdf" => "no",
                "fullfilment_on_pdf" => "no",
                "purchase_order_on_pdf" => "no"
            );

        }

        return response()->json($pdf_settings);
    }

    public function createBrand(Request $request)
    {
        try{
            brands::create(array(
                "brand_name" => $request->brand_name,
                "standard" => $request->standard
            ));

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function editBrand(Request $request)
    {
        try{
            $brand_exists = brands::where("brand_name", $request->brand_name)->where("id","!=", $request->id)->get();

            if(!is_null($brand_exists)){
                $brand = brands::find($request->id);
                $brand->brand_name = $request->brand_name;
                $brand->standard = $request->standard;
                $brand->save();

                return returnSuccessJson();

            }
            else{
                throw new \Exception("Brand with the same name already exists");
            }
        }
        catch (\Exception $e){
             return returnFailureJson($e->getMessage());
        }

    }

    public function deleteBrand(Request $request)
    {
        try{
            brands::where("id", $request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getBrands()
    {
        return response()->json(brands::all());
    }

    public function createProductCategory(Request $request)
    {
        try{
            product_categories::create($request->all());

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }

    }

    public function editCategory(Request $request)
    {
        try{
            $product_category_exists = product_categories::where("id","!=", $request->id)->where("category_name", $request->category_name)->get();

            if(is_null($product_category_exists)){
                $product_category = product_categories::find($request->id);
                $product_category->category_name = $request->category_name;
                $product_category->save();

                return returnSuccessJson();
            }
            else{
                throw new \Exception("Category with the same name already exists");
            }
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function deleteCategory(Request $request)
    {
        try{
            product_categories::where("id", $request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getCategories()
    {
        return response()->json(product_categories::all());
    }

    public function createSupplierEvaluation(Request $request)
    {
        try{
            supplier_evaluations::create($request->all());

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getSupplierEvaluations()
    {
        $supplier_evaluations_arr = array();
        $supplier_evaluations = supplier_evaluations::all();

        foreach ($supplier_evaluations as $supplier_evaluation){
            $supplier_evaluation["awarded_marks"] = "";
            array_push($supplier_evaluations_arr, $supplier_evaluation);
        }
        return response()->json($supplier_evaluations_arr);
    }

    public function deleteEvaluation(Request $request)
    {
        try{
            supplier_evaluations::where("id",$request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function createApprovalStep(Request $request)
    {
        try{

            $approval_workflow = approval_workflows::where("workflow_name", $request->workflow_name)->first();

            if(!is_null($approval_workflow)){
                //check if step already exists

                $approval_workflow_step_exists = approval_workflow_steps::where(["step_name" => $request->step_name, "approval_workflow_id" => $approval_workflow->id])->count();

                if($approval_workflow_step_exists < 1){
                    $approval_workflow_steps_count = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->count();

                    if($approval_workflow_steps_count > 0){
                        $approval_workflow_steps_count = $approval_workflow_steps_count + 1;
                    }
                    else{
                        $approval_workflow_steps_count = 1;
                    }

                    approval_workflow_steps::create(array(
                        "step_name" => $request->step_name,
                        "step_order" => $approval_workflow_steps_count,
                        "approval_workflow_id" => $approval_workflow->id
                    ));

                    return returnSuccessJson();
                }
                else{
                    throw new \Exception("Approval workflow step with the same name already exists.");
                }

            }
            else{
                throw new \Exception("Approval workflow does not exist.");
            }

        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function editApprovalStep(Request $request)
    {
        try{
            $approval_workflow = approval_workflows::where("workflow_name", $request->workflow_name)->first();

            if(!is_null($approval_workflow)){
                //check if step already exists

                $approval_workflow_step_exists = approval_workflow_steps::where(["step_name" => $request->step_name, "approval_workflow_id" => $approval_workflow->id])->where("id","!=", $request->approval_workflow_step_id)->count();

                if($approval_workflow_step_exists < 1){
                    $approval_workflow_step = approval_workflow_steps::find($request->approval_workflow_step_id);
                    $approval_workflow_step->step_name = $request->step_name;
                    $approval_workflow_step->save();


                    return returnSuccessJson();
                }
                else{
                    throw new \Exception("Approval workflow step with the same name already exists.");
                }

            }
            else{
                throw new \Exception("Approval workflow does not exist.");
            }


        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function deleteApprovalStep(Request $request)
    {
        try{
            approval_workflow_steps::where("id",$request->approval_workflow_step_id)->delete();

            $approval_workflow = approval_workflows::where("workflow_name", $request->workflow_name)->first();

            $approval_workflow_steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->orderBy("step_order","asc")->get();

            $step = 1;
            foreach ($approval_workflow_steps as $approval_workflow_step){

                $approval_workflow_step_pbj = approval_workflow_steps::find($approval_workflow_step->id);
                $approval_workflow_step_pbj->step_order = $step;
                $approval_workflow_step_pbj->save();

                ++$step;
            }

            approval_workflow_approver_departments::where("step_id", $request->approval_workflow_step_id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function deleteApproverFromWorkflow(Request $request)
    {
        try{
            approval_workflow_approvers::where("id", $request->id)->delete();

            //approval_workflow_approver_departments::where("approval_workflow_approver_id", $request->id)->delete();
            return returnSuccessJson();

        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function createWorkflowApprover(Request $request)
    {
        info('createWorkflowApprover');
        info($request->all());
        try{

            DB::beginTransaction();

            $approval_workflow = approval_workflows::where("workflow_name", $request->workflow_name)->first();



            $approval_workflow_approver_exists = approval_workflow_approvers::join("approval_workflow_steps","approval_workflow_steps.id","approval_workflow_approvers.approval_workflow_step_id")
                                                 ->join("approval_workflows","approval_workflows.id","approval_workflow_steps.approval_workflow_id")

                                                 ->where(["user_id" => $request->user_id, "approval_workflows.id" => $approval_workflow->id])
                                                 ->count();


            if($approval_workflow_approver_exists < 1){
                $approval_workflow_approver_id = approval_workflow_approvers::create(array(
                    "user_id" => $request->user_id,
                    "threshold" => $request->threshold,
                    "threshold_minimum" => $request->threshold_minimum,
                    "threshold_maximum" => $request->threshold_maximum,
                    "approval_workflow_step_id" => $request->approval_workflow_step_id
                ))->id;

                info('alternate_user_id');
                info($request->alternate_user_id);

                // Ensure alternate_user_id is an array
                $alternate_user_ids = (array) $request->alternate_user_id;

                // Handle alternate approvers
                if (isset($alternate_user_ids) && count($alternate_user_ids) > 0) {
                    foreach ($alternate_user_ids as $alternate_user_id) {
                        alternate_approvers::create(array(
                            "approval_workflow_id" => $approval_workflow->id,
                            "alternate_approver_user_id" => $alternate_user_id,
                            "approval_workflow_approver_user_id" => $request->user_id,
                            "approval_workflow_step_id" => $request->approval_workflow_step_id
                        ));
                    }
                }

                //add to departments
                foreach ($request->departments as $department){

                    //check if approver already exists in department as an approver
                    $approval_workflow_approver_in_department = approval_workflow_approver_departments::where(["approver_id" => $approval_workflow_approver_id, "user_id" => $request->user_id, "department_id" => $department["department_id"]])->count();


                    if($approval_workflow_approver_in_department < 1){

                        approval_workflow_approver_departments::create(array(
                            "approver_id" => $approval_workflow_approver_id,
                            "user_id" => $request->user_id,
                            "department_id" => $department["department_id"],
                            "step_id" => $request->approval_workflow_step_id,
                        ));
                    }
                    else{
                        throw new \Exception("Approver already exists in department.");
                    }
                }

                DB::commit();
                return returnSuccessJson();
            }
            else{
                throw new \Exception("Approver already exists in: ".$request->workflow_name." workflow");
            }

        }
        catch (\Exception $e){
            DB::rollBack();
            return returnFailureJson($e->getMessage());
        }
    }

    // public function editWorkflowApprover(Request $request)
    // {
    //     info('editWorkflowApprover');
    //     info($request->all());
    //     try{

    //         approval_workflow_approvers::where("id", $request->id)->delete();
    //         approval_workflow_approver_departments::where("approver_id", $request->id)->delete();


    //         DB::beginTransaction();

    //         $approval_workflow = approval_workflows::where("workflow_name", $request->workflow_name)->first();




    //         $approval_workflow_approver_exists = approval_workflow_approvers::join("approval_workflow_steps","approval_workflow_steps.id","approval_workflow_approvers.approval_workflow_step_id")
    //             ->join("approval_workflows","approval_workflows.id","approval_workflow_steps.approval_workflow_id")
    //             ->where(["user_id" => $request->user_id, "approval_workflows.id" => $approval_workflow->id])
    //             ->count();


    //         if($approval_workflow_approver_exists < 1){



    //             $approval_workflow_approver_id = approval_workflow_approvers::create(array(
    //                 "user_id" => $request->user_id,
    //                 "threshold" => $request->threshold,
    //                 "threshold_minimum" => $request->threshold_minimum,
    //                 "threshold_maximum" => $request->threshold_maximum,
    //                 "approval_workflow_step_id" => $request->approval_workflow_step_id
    //             ))->id;

    //             info('alternate_user_id');
    //             info($request->alternate_user_id);

    //             // Ensure alternate_user_id is an array
    //             $alternate_user_ids = (array) $request->alternate_user_id;

    //             // Handle alternate approvers
    //             if (isset($alternate_user_ids) && count($alternate_user_ids) > 0) {
    //                 foreach ($alternate_user_ids as $alternate_user_id) {
    //                     alternate_approvers::create(array(
    //                         "approval_workflow_id" => $approval_workflow->id,
    //                         "alternate_approver_user_id" => $alternate_user_id,
    //                         "approval_workflow_approver_user_id" => $request->user_id,
    //                         "approval_workflow_step_id" => $request->approval_workflow_step_id
    //                     ));
    //                 }
    //             }



    //             //add to departments
    //             foreach ($request->departments as $department){

    //                 //check if approver already exists in department as an approver
    //                 $approval_workflow_approver_in_department = approval_workflow_approver_departments::where(["approver_id" => $approval_workflow_approver_id, "user_id" => $request->user_id, "department_id" => $department["department_id"]])->count();


    //                 if($approval_workflow_approver_in_department < 1){

    //                     approval_workflow_approver_departments::create(array(
    //                         "approver_id" => $approval_workflow_approver_id,
    //                         "user_id" => $request->user_id,
    //                         "department_id" => $department["department_id"],
    //                         "step_id" => $request->approval_workflow_step_id
    //                     ));
    //                 }
    //                 else{
    //                     throw new \Exception("Approver already exists in department.");
    //                 }
    //             }

    //             DB::commit();
    //             return returnSuccessJson();
    //         }
    //         else{
    //             throw new \Exception("Approver already exists in: ".$request->workflow_name." workflow");
    //         }
    //     }
    //     catch (\Exception $e){
    //         DB::rollBack();
    //         return returnFailureJson($e->getMessage());
    //     }
    // }



    // public function getApprovalStepByWorkflow($workflow)
    // {
    //     $approval_workflow = approval_workflows::where("workflow_name", $workflow)->first();

    //     $aaproval_workflow_steps_arr = array();

    //     if(!is_null($approval_workflow)){
    //         $approval_workflow_steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->orderBy("step_order","asc")->get();



    //         foreach ($approval_workflow_steps as $approval_workflow_step){
    //             //approval_workflow_approvers
    //             $approvers = approval_workflow_approvers::join("users","users.id","approval_workflow_approvers.user_id")
    //                 ->select("approval_workflow_approvers.id","users.name","approval_workflow_approvers.id","user_id","threshold","threshold_minimum","threshold_maximum","approval_workflow_step_id")
    //                 ->where("approval_workflow_step_id", $approval_workflow_step->id)->get();

    //             $approvers_arr = array();


    //             foreach ($approvers as $approver){
    //                 $approver_workflow_departments = approval_workflow_approver_departments::where("approver_id", $approver->id)->join("departments","departments.id","approval_workflow_approver_departments.department_id")->select("department_id","department_name","dept_code","email_address")->get();

    //                 $departments_arr = array();

    //                 foreach ($approver_workflow_departments as $department){
    //                     $department_details = array();


    //                     $department_employees = department_employees::join('users','users.id','=','department_employees.employee_id')
    //                         ->select('name','users.id')
    //                         ->groupBy('users.id')
    //                         ->where(["department_id" => $department->department_id])->get()->toArray();

    //                     $department_details["department_id"] = $department->department_id;
    //                     $department_details["department_name"] = $department->department_name;
    //                     $department_details["dept_code"] = $department->dept_code;
    //                     $department_details["email_address"] = $department->email_address;

    //                     $department_details["department_employees"] = $department_employees;


    //                     array_push($departments_arr, $department_details);



    //                 }

    //                 array_push($approvers_arr, array(
    //                     "id" => $approver->id,
    //                     "name" => $approver->name,
    //                     "user_id" => $approver->user_id,
    //                     "threshold" => $approver->threshold ,
    //                     "threshold_minimum" => $approver->threshold_minimum,
    //                     "threshold_maximum" => $approver->threshold_maximum,
    //                     "departments" => $departments_arr
    //                 ));

    //             }

    //             array_push($aaproval_workflow_steps_arr, array(
    //                 "approval_workflow_step_id" => $approval_workflow_step["id"],
    //                 "step_name"  => $approval_workflow_step["step_name"],
    //                 "step_order" => $approval_workflow_step["step_order"],
    //                 "approvers" => $approvers_arr
    //             ));

    //         }


    //     }

    //     return response()->json($aaproval_workflow_steps_arr);
    // }




public function editWorkflowApprover(Request $request)
{
    info('editWorkflowApprover');
    info($request->all());
    try {
        // Delete existing approver and their departments
        approval_workflow_approvers::where("id", $request->id)->delete();
        approval_workflow_approver_departments::where("approver_id", $request->id)->delete();

        DB::beginTransaction();

        $approval_workflow = approval_workflows::where("workflow_name", $request->workflow_name)->first();

        $approval_workflow_approver_exists = approval_workflow_approvers::join("approval_workflow_steps", "approval_workflow_steps.id", "approval_workflow_approvers.approval_workflow_step_id")
            ->join("approval_workflows", "approval_workflows.id", "approval_workflow_steps.approval_workflow_id")
            ->where(["user_id" => $request->user_id, "approval_workflows.id" => $approval_workflow->id])
            ->count();

        if ($approval_workflow_approver_exists < 1) {
            $approval_workflow_approver_id = approval_workflow_approvers::create(array(
                "user_id" => $request->user_id,
                "threshold" => $request->threshold,
                "threshold_minimum" => $request->threshold_minimum,
                "threshold_maximum" => $request->threshold_maximum,
                "approval_workflow_step_id" => $request->approval_workflow_step_id
            ))->id;

            info('alternate_user_id');
            info($request->alternate_user_id);

            // Ensure alternate_user_id is a single value
            $alternate_user_id = $request->alternate_user_id;

            // Handle alternate approver
            if (isset($alternate_user_id)) {
                // Delete existing alternate approvers for this user and workflow step
                alternate_approvers::where([
                    "approval_workflow_approver_user_id" => $request->user_id,
                    "approval_workflow_step_id" => $request->approval_workflow_step_id
                ])->delete();

                // Add the new alternate approver
                alternate_approvers::create(array(
                    "approval_workflow_id" => $approval_workflow->id,
                    "alternate_approver_user_id" => $alternate_user_id,
                    "approval_workflow_approver_user_id" => $request->user_id,
                    "approval_workflow_step_id" => $request->approval_workflow_step_id
                ));
            } else {
                // If no alternate_user_id is provided, delete existing alternate approvers
                alternate_approvers::where([
                    "approval_workflow_approver_user_id" => $request->user_id,
                    "approval_workflow_step_id" => $request->approval_workflow_step_id
                ])->delete();
            }

            // Add to departments
            foreach ($request->departments as $department) {
                // Check if approver already exists in department as an approver
                $approval_workflow_approver_in_department = approval_workflow_approver_departments::where([
                    "approver_id" => $approval_workflow_approver_id,
                    "user_id" => $request->user_id,
                    "department_id" => $department["department_id"]
                ])->count();

                if ($approval_workflow_approver_in_department < 1) {
                    approval_workflow_approver_departments::create(array(
                        "approver_id" => $approval_workflow_approver_id,
                        "user_id" => $request->user_id,
                        "department_id" => $department["department_id"],
                        "step_id" => $request->approval_workflow_step_id
                    ));
                } else {
                    throw new \Exception("Approver already exists in department.");
                }
            }

            DB::commit();
            return returnSuccessJson();
        } else {
            throw new \Exception("Approver already exists in: " . $request->workflow_name . " workflow");
        }
    } catch (\Exception $e) {
        DB::rollBack();
        return returnFailureJson($e->getMessage());
    }
}
    

    public function getApprovalStepByWorkflow($workflow)
    {
        $approval_workflow = approval_workflows::where("workflow_name", $workflow)->first();

        $aaproval_workflow_steps_arr = array();

        if (!is_null($approval_workflow)) {
            $approval_workflow_steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->orderBy("step_order", "asc")->get();

            foreach ($approval_workflow_steps as $approval_workflow_step) {
                // approval_workflow_approvers
                $approvers = approval_workflow_approvers::join("users", "users.id", "approval_workflow_approvers.user_id")
                    ->select("approval_workflow_approvers.id", "users.name", "approval_workflow_approvers.id", "user_id", "threshold", "threshold_minimum", "threshold_maximum", "approval_workflow_step_id")
                    ->where("approval_workflow_step_id", $approval_workflow_step->id)->get();

                $approvers_arr = array();

                foreach ($approvers as $approver) {
                    $approver_workflow_departments = approval_workflow_approver_departments::where("approver_id", $approver->id)->join("departments", "departments.id", "approval_workflow_approver_departments.department_id")->select("department_id", "department_name", "dept_code", "email_address")->get();

                    $departments_arr = array();

                    foreach ($approver_workflow_departments as $department) {
                        $department_details = array();

                        $department_employees = department_employees::join('users', 'users.id', '=', 'department_employees.employee_id')
                            ->select('name', 'users.id')
                            ->groupBy('users.id')
                            ->where(["department_id" => $department->department_id])->get()->toArray();

                        $department_details["department_id"] = $department->department_id;
                        $department_details["department_name"] = $department->department_name;
                        $department_details["dept_code"] = $department->dept_code;
                        $department_details["email_address"] = $department->email_address;

                        $department_details["department_employees"] = $department_employees;

                        array_push($departments_arr, $department_details);
                    }

                    // Fetch alternate approvers
                    $alternate_approvers = alternate_approvers::join("users", "users.id", "alternate_approvers.alternate_approver_user_id")
                        ->select("users.id", "users.name", "users.email")
                        ->where("approval_workflow_approver_user_id", $approver->user_id)
                        ->get()
                        ->toArray();

                    array_push($approvers_arr, array(
                        "id" => $approver->id,
                        "name" => $approver->name,
                        "user_id" => $approver->user_id,
                        "threshold" => $approver->threshold,
                        "threshold_minimum" => $approver->threshold_minimum,
                        "threshold_maximum" => $approver->threshold_maximum,
                        "departments" => $departments_arr,
                        "alternate_approvers" => $alternate_approvers
                    ));
                }

                array_push($aaproval_workflow_steps_arr, array(
                    "approval_workflow_step_id" => $approval_workflow_step["id"],
                    "step_name" => $approval_workflow_step["step_name"],
                    "step_order" => $approval_workflow_step["step_order"],
                    "approvers" => $approvers_arr
                ));
            }
        }

        return response()->json($aaproval_workflow_steps_arr);
    }

    public function getApprovalStepByWorkflowPage($workflow)
    {
        $workflow_arr = array(
            "Purchase_orders" => "Purchase Orders",
            "Purchase_requests" => "Purchase Requests",
            "Quotations_approval" => "Quotations Approval",
            "Inventory_requests" => "Inventory Requests",
            "Sales_orders" => "Sales Orders",
            "Stock_transfers" => "Stock Transfers",
        );

        $approval_workflow = $workflow_arr[$workflow];

        return view("approval_workflow", compact("approval_workflow"));
    }

    public function getUoMs()
    {
        return response()->json(unit_of_measures::all());
    }

    public function saveUoM(Request $request)
    {
        try{

            $uom_exists = unit_of_measures::where("name", $request->name)->count();

            if($uom_exists < 1){
                unit_of_measures::create(array(
                    "name" => $request->name
                ));

                return returnSuccessJson();
            }
            else{
                throw new \Exception("Unit of measure already exists");
            }
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function deleteUoM(Request $request)
    {
        try{
            unit_of_measures::where("id", $request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function createTemplate(Request $request)
    {
        try{

            $document_exists = documents::where("name", $request->name)->count();

            if($document_exists < 1){
                documents::create(array(
                    "name" => $request->name,
                    "document_content" => $request->document_content
                ));

                return returnSuccessJson();
            }
            else{
                throw new \Exception("Document already exists");
            }


        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getTemplates()
    {
        return response()->json(documents::all());
    }

    public function deleteTemplate(Request $request)
    {
        try{
            documents::where("id", $request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function updateTemplate(Request $request)
    {
       try{
           $document = documents::find($request->document_id);

           $document->name = $request->name;
           $document->document_content = $request->document_content;

           $document->save();

           return returnSuccessJson();
       }
       catch (\Exception $e){
           return returnFailureJson($e->getMessage());
       }
    }

    public function getEditTemplateId($template_id)
    {
        $document = documents::find($template_id);

        return response()->json($document);
    }


    public function editTemplate()
    {
        return view("edit_template");
    }

    public function createToken()
    {
        try{


            qb_access::create(array(

            ));
        }
        catch (\Exception $e){

        }
    }

    public function updateExchangeRates()
    {
        setTenantConnection("proc_be_energy_20210208082459");

        $client = new \GuzzleHttp\Client();
        $response = $client->get('https://api.currencyfreaks.com/v2.0/rates/latest', [
                'query' => [
                    'apikey' => 'df2bb26d71b04333a819c39202e926c4',
                    'symbols' => 'USD,KES',
                ],
        ]);
        $data = json_decode($response->getBody(), true);
        

        if (!empty($data['rates']['USD']) && !empty($data['rates']['KES'])) {
            exchange_rates::where('code', 'USD')->update(['exchange_rate' => $data['rates']['KES']]);
            exchange_rates::where('code', 'KES')->update(['exchange_rate' => $data['rates']['USD']]);
            info('currency updated successfully');
        } else {
            info('Failed to fetch exchange rates from the API.');
        }
    }
}
