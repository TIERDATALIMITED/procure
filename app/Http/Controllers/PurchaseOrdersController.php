<?php

namespace App\Http\Controllers;

use App\approval_workflow_approver_departments;
use App\approval_workflow_approvers;
use App\approval_workflow_steps;
use App\approval_workflows;
use App\budget;
use App\stations;
use App\budget_approvers;
use App\budget_settings;
use App\department;
use App\department_budget;
use App\sales_order_counts;
use App\documents;
use App\Events\PoApproved;
use App\exchange_rates;
use App\Exports\PurchaseOrderExport;
use App\Exports\PurchaseOrderReportExport;
use App\customers;
use App\external_requisition_current_approvers;
use App\inventory_items;
use App\irf_item_requests;
use App\Notifications\PurchaseOrderNotifications;
use App\pdf_settings;
use App\po_approval_order;
use App\po_comments_uploads;
use App\po_invoices;
use App\po_payment_files;
use App\po_payments_files;
use App\po_taxes;
use App\prq_submissions;
use App\purchase_order_approval_list;
use App\purchase_order_count;
use App\purchase_order_current_approvers;
use App\purchase_order_payments;
use App\purchase_order_settings;
use App\rfq_categories;
use App\rfq_files;
use App\rfq_mpesa_payments;
use App\rfq_products;
use App\rfq_submissions;
use App\rfq_supplier_attachments;
use App\rfq_suppliers;
use App\rfqs;
use App\sales_order_approvers;
use App\sales_order_comments;
use App\sales_order_items;
use App\sales_orders;
use App\stock_transfer_approvers;
use App\stock_transfer_comments;
use App\stock_transfer_counts;
use App\stock_transfer_items;
use App\stock_transfers;
use App\supplier_prequalification_payments;
use App\supplier_rfq_submissions;
use App\supplier_rfq_submissions_attachment;
use App\suppliers;
use App\taxes;
use App\User;
use App\user_roles;
use App\users;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Http\Request;
use App\purchase_order;
use App\purchase_order_items;
use App\Http\Controllers\Utils;
use App\purchase_order_files;
use App\po_approval_status;
use App\po_comments;
use App\company_details;
use Carbon\Carbon;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PDF;
use App\Mail\PurchaseOrders;
use Illuminate\Support\Facades\Mail;
use App\goods_received;
use App\po_credit;
use App\po_debit;
use App\warehouses;


class PurchaseOrdersController extends Controller
{

    public function createSalesOrder()
    {
        return view("create_sales_order");
    }

    public function editSalesOrder($so_id)
    {
        return view("edit_sales_order");
    }

    public function editStockTransfer($transfer_id)
    {
        return view("edit_stock_transfer");
    }

    public function createStockTransfer()
    {
        return view("create_stock_transfer");
    }

    public function sendCustomEmail($email)
    {
        sendEmail("peter.omanga@beenergy.co", "Test from procure", "Test from BE Energy");
    }

    public function archivePurchaseOrderBulk(Request $request)
    {
        try {
            foreach ($request->all() as $purchase_order) {
                purchase_order::where("id", $purchase_order["id"])->delete();
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function awardRFQMarks(Request $request)
    {
        try {
            $rfq_submission = rfq_submissions::where(["rfq_id" => $request->rfq_id, "supplier_id" => $request->supplier_id])->first();

            if (!is_null($rfq_submission)) {
                $rfq_submission->marks = $request->marks;
                $rfq_submission->save();

                return returnSuccessJson();
            } else {
                throw new \Exception("RFQ submission does not exist");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function updatePurchaseOrderInvoiceStatus(Request $request)
    {
        try {
            //$po_invoice = po_invoices::find($request->id);

            DB::table("po_invoices")->where("id", $request->id)->update(["status" => $request->approval_status]);

            //$po_invoice->status = $request->approval_status;

            // throw new \Exception($request->id);

            //$po_invoice->save();

            return returnSuccessJson();
        } catch (\Exception $e) {
            //return returnFailureJson("An error occurred. Please try again later.");

            return returnFailureJson($e->getMessage());
        }
    }

    public function deletePo(Request $request)
    {
        try {
            purchase_order::find($request->po_id)->delete();

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }


    // test

    public function createPurchaseOrder()
    {

        setAdminConnection();

        $super_user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

        $current_company = DB::table("company")->where("database_name", $super_user->current_database)->first();

        $modules = Arr::flatten(Arr::pluck(DB::table("modules")->where("account_id", $current_company->account_id)->select("module")->get()->toArray(), "module"));

        setTenantConnection($super_user->current_database);



        return view('create_purchase_order', compact("modules"));
    }

    public function createPurchaseOrderDepartment()
    {
        setAdminConnection();

        $super_user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

        $current_company = DB::table("company")->where("database_name", $super_user->current_database)->first();

        $modules = Arr::flatten(Arr::pluck(DB::table("modules")->where("account_id", $current_company->account_id)->select("module")->get()->toArray(), "module"));

        setTenantConnection($super_user->current_database);

        return view('create_purchase_order', compact("modules"));
    }

    public function getPurchaseOrders()
    {
        setAdminConnection();

        $super_user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

        $current_company = DB::table("company")->where("database_name", $super_user->current_database)->first();

        $modules = Arr::flatten(Arr::pluck(DB::table("modules")->where("account_id", $current_company->account_id)->select("module")->get()->toArray(), "module"));

        setTenantConnection($super_user->current_database);

        return view('purchase_orders', compact('modules'));
    }


    public function cancelPO(Request $request)
    {
        try {


            DB::beginTransaction();

            $po = purchase_order::find($request->id);

            $po->status = "cancelled";

            $po->save();


            $comment = "Purchase order cancelled by " . auth()->user()->name;

            $po_comments_obj = new po_comments();
            $po_comments_obj->po_id = $request->id;
            $po_comments_obj->po_comment = $comment;
            $po_comments_obj->user_id = auth()->user()->id;

            $po_comments_obj->save();

            DB::commit();


            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }

    public function cancelPOBulk(Request $request)
    {

        try {
            $purchase_orders = $request->all();

            DB::beginTransaction();

            foreach ($purchase_orders as $purchase_order) {

                $po = purchase_order::find($purchase_order["id"]);

                $po->status = "cancelled";

                $po->save();


                $comment = "Purchase order cancelled by " . auth()->user()->name;

                $po_comments_obj = new po_comments();
                $po_comments_obj->po_id = $purchase_order["id"];
                $po_comments_obj->po_comment = $comment;
                $po_comments_obj->user_id = auth()->user()->id;

                $po_comments_obj->save();
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }

    public function getPurchaseOrdersJsonArchived()
    {

        $purchase_orders_arr = array();

        $pos_to_approve = array_unique(Arr::flatten(purchase_order_current_approvers::select("po_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));

        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        if (in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {
            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->onlyTrashed()
                ->get();
        } else {


            if (count($pos_to_approve) > 0) {
                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->whereIn("purchase_orders.id", $pos_to_approve)
                    ->onlyTrashed()
                    ->get();
            } else {
                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where("purchase_orders.user_id", auth()->user()->id)
                    ->onlyTrashed()
                    ->get();
            }
        }

        if ($purchase_orders == null) {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where(['purchase_orders.user_id' => auth()->user()->id])
                ->onlyTrashed()
                ->get();
        }


        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty', "tax_id")
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $tax = taxes::find($purchase_order_item->tax_id);


                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;

                        $tax_sum += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty);
                    }
                }



                $purchase_order_sum = $purchase_order_sum + $tax_sum;



                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "po_number" => $purchase_order->po_number,
                        "status" => $purchase_order->status,
                        "supplier_name" => $purchase_order->supplier_name,
                        "id" => $purchase_order->id,
                        "from" => $purchase_order->name,
                        "total" => $purchase_order->currency . " " . number_format($purchase_order_sum, 4),
                        'can_cancel' => auth()->user()->id == $purchase_order->user_id ? true : false

                    )
                );
            }
        }



        return response()->json($purchase_orders_arr);
    }


    public function searchPOByKeyword($keyword)
    {
        $purchase_orders_arr = array();

        $pos_to_approve = array_unique(Arr::flatten(purchase_order_current_approvers::select("po_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));

        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        $query = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
            ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
            ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
            ->orderBy('purchase_orders.created_at', 'DESC');

        if (in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {
            $query->where(function ($query) use ($keyword) {
                $query->where('submitted_on', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('full_filled_on', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('po_number', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('status', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('supplier_name', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('currency', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('name', 'LIKE', '%' . $keyword . '%');
            });
        } else {
            if (count($pos_to_approve) > 0) {
                $query->whereIn("purchase_orders.id", $pos_to_approve);
            } else {
                $query->where("purchase_orders.user_id", auth()->user()->id);
            }

            $query->where(function ($query) use ($keyword) {
                $query->where('submitted_on', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('full_filled_on', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('po_number', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('status', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('supplier_name', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('currency', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('name', 'LIKE', '%' . $keyword . '%');
            });
        }

        // $purchase_orders = $query->get();
        $purchase_orders = $query->paginate(20);

        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty', "tax_id")
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $tax = taxes::find($purchase_order_item->tax_id);


                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;

                        $tax_sum += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty);
                    }
                }


                $purchase_order_sum = $purchase_order_sum + $tax_sum;



                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "po_number" => $purchase_order->po_number,
                        "status" => $purchase_order->status,
                        "supplier_name" => $purchase_order->supplier_name,
                        "id" => $purchase_order->id,
                        "from" => $purchase_order->name,
                        "total" => $purchase_order->currency . " " . number_format($purchase_order_sum, 2),
                        'can_cancel' => auth()->user()->id == $purchase_order->user_id ? true : false

                    )
                );
            }
        }

        // return response()->json($purchase_orders_arr);
        $response = [
            'pagination' => [
                'total' => $purchase_orders->total(),
                'per_page' => $purchase_orders->perPage(),
                'current_page' => $purchase_orders->currentPage(),
                'last_page' => $purchase_orders->lastPage(),
                'from' => $purchase_orders->firstItem(),
                'to' => $purchase_orders->lastItem()
            ],
            'data' => $purchase_orders_arr
        ];

        return response()->json($response);
    }


    // public function searchPOByKeyword($keyword)
    // {



    //     $purchase_orders_arr = array();

    //     $pos_to_approve = array_unique(Arr::flatten(purchase_order_current_approvers::select("po_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));

    //     $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

    //     if (in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {
    //         $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
    //             ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
    //             ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
    //             ->orderBy('purchase_orders.created_at', 'DESC')
    //             ->where("po_keywords", "LIKE", "%" . $keyword . "%")
    //             ->get();
    //     } else {


    //         if (count($pos_to_approve) > 0) {
    //             $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
    //                 ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
    //                 ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
    //                 ->orderBy('purchase_orders.created_at', 'DESC')
    //                 ->whereIn("purchase_orders.id", $pos_to_approve)
    //                 ->where("po_keywords", "LIKE", "%" . $keyword . "%")
    //                 ->get();
    //         } else {
    //             $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
    //                 ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
    //                 ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
    //                 ->orderBy('purchase_orders.created_at', 'DESC')
    //                 ->where("purchase_orders.user_id", auth()->user()->id)
    //                 ->where("po_keywords", "LIKE", "%" . $keyword . "%")

    //                 ->get();
    //         }
    //     }


    //     if (count($purchase_orders) > 0) {
    //         foreach ($purchase_orders as $purchase_order) {

    //             $purchase_order_sum = 0;
    //             $tax_sum = 0;
    //             $currency = "";

    //             $purchase_order_items = DB::table('purchase_order_items')
    //                 ->where(['po_id' => $purchase_order->id])
    //                 ->select('unit_price', 'qty', "tax_id")
    //                 ->get();

    //             if (count($purchase_order_items) > 0) {

    //                 foreach ($purchase_order_items as $purchase_order_item) {
    //                     $tax = taxes::find($purchase_order_item->tax_id);


    //                     $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;

    //                     $tax_sum += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty);
    //                 }
    //             }


    //             $purchase_order_sum = $purchase_order_sum + $tax_sum;



    //             array_push(
    //                 $purchase_orders_arr,
    //                 array(
    //                     "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
    //                     "full_filled_on" => $purchase_order->full_filled_on,
    //                     "po_number" => $purchase_order->po_number,
    //                     "status" => $purchase_order->status,
    //                     "supplier_name" => $purchase_order->supplier_name,
    //                     "id" => $purchase_order->id,
    //                     "from" => $purchase_order->name,
    //                     "total" => $purchase_order->currency . " " . number_format($purchase_order_sum, 2),
    //                     'can_cancel' => auth()->user()->id == $purchase_order->user_id ? true : false

    //                 )
    //             );
    //         }
    //     }



    //     return response()->json($purchase_orders_arr);
    // }

    public function exportPurchaseOrders($status, $budget, $supplier, $requester, $duration, $payment_status, $delivery_status)
    {
        return (new PurchaseOrderExport($status, $budget, $supplier, $requester, $duration, $payment_status, $delivery_status))->download('purchase_order_report.xlsx');
    }

    public function getPurchaseOrdersIRFJson($status, $budget, $supplier, $requester, $duration, $payment_status, $delivery_status)
    {
        $purchase_orders_arr = array();

        $pos_to_approve = array_unique(Arr::flatten(purchase_order_current_approvers::select("po_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));

        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        $conditions_arr = array();
        $dates_arr = array();
        $poIds = array();


        if ($status != "all") {
            $conditions_arr["purchase_orders.status"] = $status;
        }

        if ($delivery_status != "all") {
            $conditions_arr["delivery_status"] = $delivery_status;
        }

        if ($payment_status != "all") {
            $conditions_arr["payment_status"] = $payment_status;
        }

        if ($supplier != "all") {
            $conditions_arr["supplier_id"] = $supplier;
        }

        if ($requester != "all") {
            $conditions_arr["purchase_orders.user_id"] = $requester;
        }


        if ($duration != "all") {
            $from_date = Carbon::now()->subDays($duration)->toDateString();
            $to_date = Carbon::now()->toDateString();
            $dates_arr = array($from_date, $to_date);
        } else {
            $from_date = Carbon::now()->subYears(20)->toDateString();
            $to_date = Carbon::now()->toDateString();
            $dates_arr = array($from_date, $to_date);
        }

        if ($budget != "all") {
            $poIds = Arr::flatten(purchase_order_items::where("budget_id", $budget)->select("po_id")->get()->toArray());
        }

        /*if(auth()->user()->can("View LPO")) {*/

        if (in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {

            if ($status == "pending" && in_array("Approver", $user_roles)) {
                $pending_pos_id = Arr::flatten(purchase_order_current_approvers::where(["approval_status" => "pending", "user_id" => auth()->user()->id])->select("po_id")->get());

                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->leftJoin('departments', 'purchase_orders.department_id', '=', 'departments.id')
                    ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                    ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->whereBetween("submitted_on", $dates_arr)
                    ->whereIn("purchase_orders.id", $pending_pos_id)
                    ->paginate(20);
            } else {
                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->leftJoin('departments', 'departments.id', '=', 'purchase_orders.department_id')
                    ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                    ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->where(function ($query) use ($poIds) {
                        if (count($poIds) > 0) {
                            $query->whereIn("purchase_orders.id", $poIds);
                        }
                    })
                    ->whereBetween("submitted_on", $dates_arr)
                    ->paginate(20);
            }
        } else if (in_array("Approver", $user_roles)) {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->leftJoin('departments', 'departments.id', '=', 'purchase_orders.department_id')
                ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->whereIn("purchase_orders.id", $pos_to_approve)
                ->paginate(20);

            /*if($status == "pending"){

                $pending_pos_id = Arr::flatten(purchase_order_current_approvers::where(["approval_status" => "pending", "user_id" => auth()->user()->id])->select("po_id")->get());


                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id','name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->whereBetween("submitted_on", $dates_arr)
                    ->whereIn("purchase_orders.id",$pending_pos_id)
                    ->paginate(20);
            }
            else{

            }*/
        } else {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->leftJoin('departments', 'departments.id', '=', 'purchase_orders.department_id')
                ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->where("purchase_orders.user_id", auth()->user()->id)

                ->paginate(20);
        }

        if ($purchase_orders->total() < 1) {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->leftJoin('departments', 'departments.id', '=', 'purchase_orders.department_id')
                ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->where(['purchase_orders.user_id' => auth()->user()->id])
                ->paginate(20);
        }


        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $status = $purchase_order->status;

                if (in_array("Approver", $user_roles)) {
                    $current_approvers = purchase_order_current_approvers::where(["approval_status" => "approved", "po_id" => $purchase_order->id, "user_id" => auth()->user()->id])->count();

                    if ($current_approvers > 0) {
                        $status = "approved";
                    }
                }

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty', "tax_id")
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $tax = taxes::find($purchase_order_item->tax_id);


                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;

                        $tax_sum += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty);
                    }
                }

                /* $taxes = po_taxes::where(['po_id' => $purchase_order->id])->get();

                 if (count($taxes) > 0) {
                     foreach ($taxes as $tax) {
                         $tax_sum += ($tax->value / 100) * $purchase_order_sum;
                     }
                 }*/

                $purchase_order_sum = $purchase_order_sum + $tax_sum;



                /*if ($status == "pending") {
                    $next_approver = $this->getNextApprover($purchase_order->id);


                    if (count($next_approver) > 0) {
                        $user_next_approver = User::find($next_approver[0]->user_id);

                        $status = $status . " - " . $user_next_approver->name;
                    }


                }*/



                if ($status == "pending") {
                    $next_approver = $this->getNextApprover($purchase_order->id);

                    if (!is_null($next_approver)) {
                        $status = $status . " - " . $next_approver->name;
                    }
                }

                $total_amount_paid = po_debit::where("po_id", $purchase_order->id)->sum("debit_amount");


                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "irf_no" => $purchase_order->irf_no,
                        "irf_id" => $purchase_order->irf_id,
                        "po_number" => $purchase_order->po_number,
                        "status" => $status,
                        "department" => $purchase_order->department_name,
                        "supplier_name" => $purchase_order->supplier_name,
                        "id" => $purchase_order->id,
                        "from" => $purchase_order->name,
                        "total" => $purchase_order->currency . " " . number_format($purchase_order_sum, 2),
                        "amount_paid" => $total_amount_paid,
                        'can_cancel' => auth()->user()->id == $purchase_order->user_id ? true : false
                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $purchase_orders->total(),
                'per_page' => $purchase_orders->perPage(),
                'current_page' => $purchase_orders->currentPage(),
                'last_page' => $purchase_orders->lastPage(),
                'from' => $purchase_orders->firstItem(),
                'to' => $purchase_orders->lastItem()
            ],
            'data' => $purchase_orders_arr
        ];

        return response()->json($response);
    }

    public function getPurchaseOrdersIRFJsonTest($status, $budget, $supplier, $requester, $duration, $payment_status, $delivery_status)
    {
        $purchase_orders_arr = array();

        $pos_to_approve = array_unique(Arr::flatten(purchase_order_current_approvers::select("po_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));

        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());



        $conditions_arr = array();
        $dates_arr = array();
        $poIds = array();


        if ($status != "all") {
            $conditions_arr["purchase_orders.status"] = $status;
        }

        if ($delivery_status != "all") {
            $conditions_arr["delivery_status"] = $delivery_status;
        }

        if ($payment_status != "all") {
            $conditions_arr["payment_status"] = $payment_status;
        }

        if ($supplier != "all") {
            $conditions_arr["supplier_id"] = $supplier;
        }

        if ($requester != "all") {
            $conditions_arr["purchase_orders.user_id"] = $requester;
        }


        if ($duration != "all") {
            $from_date = Carbon::now()->subDays($duration)->toDateString();
            $to_date = Carbon::now()->toDateString();
            $dates_arr = array($from_date, $to_date);
        } else {
            $from_date = Carbon::now()->subYears(20)->toDateString();
            $to_date = Carbon::now()->toDateString();
            $dates_arr = array($from_date, $to_date);
        }

        if ($budget != "all") {
            $poIds = Arr::flatten(purchase_order_items::where("budget_id", $budget)->select("po_id")->get()->toArray());
        }

        /*if(auth()->user()->can("View LPO")) {*/

        if (in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {

            if ($status == "pending" && in_array("Approver", $user_roles)) {
                $pending_pos_id = Arr::flatten(purchase_order_current_approvers::where(["approval_status" => "pending", "user_id" => auth()->user()->id])->select("po_id")->get());

                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->leftJoin('departments', 'purchase_orders.department_id', '=', 'departments.id')
                    ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                    ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->whereBetween("submitted_on", $dates_arr)
                    ->whereIn("purchase_orders.id", $pending_pos_id)
                    ->paginate(20);
            } else {
                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->leftJoin('departments', 'departments.id', '=', 'purchase_orders.department_id')
                    ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                    ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->where(function ($query) use ($poIds) {
                        if (count($poIds) > 0) {
                            $query->whereIn("purchase_orders.id", $poIds);
                        }
                    })
                    ->whereBetween("submitted_on", $dates_arr)
                    ->paginate(20);
            }
        } else if (in_array("Approver", $user_roles)) {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->leftJoin('departments', 'departments.id', '=', 'purchase_orders.department_id')
                ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->whereIn("purchase_orders.id", $pos_to_approve)
                ->paginate(20);

            /*if($status == "pending"){

                $pending_pos_id = Arr::flatten(purchase_order_current_approvers::where(["approval_status" => "pending", "user_id" => auth()->user()->id])->select("po_id")->get());


                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id','name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->whereBetween("submitted_on", $dates_arr)
                    ->whereIn("purchase_orders.id",$pending_pos_id)
                    ->paginate(20);
            }
            else{

            }*/
        } else {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->leftJoin('departments', 'departments.id', '=', 'purchase_orders.department_id')
                ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->where("purchase_orders.user_id", auth()->user()->id)

                ->paginate(20);
        }

        if ($purchase_orders->total() < 1) {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->leftJoin('departments', 'departments.id', '=', 'purchase_orders.department_id')
                ->leftJoin('irf_requests', 'purchase_orders.irf_id', '=', 'irf_requests.id')
                ->select('submitted_on', 'irf_no', 'irf_id', 'department_name', 'full_filled_on', 'po_number', 'purchase_orders.status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->where(['purchase_orders.user_id' => auth()->user()->id])
                ->paginate(20);
        }


        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $status = $purchase_order->status;

                if (in_array("Approver", $user_roles)) {
                    $current_approvers = purchase_order_current_approvers::where(["approval_status" => "approved", "po_id" => $purchase_order->id, "user_id" => auth()->user()->id])->count();

                    if ($current_approvers > 0) {
                        $status = "approved";
                    }
                }

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty', "tax_id")
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $tax = taxes::find($purchase_order_item->tax_id);


                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;

                        $tax_sum += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty);
                    }
                }

                /* $taxes = po_taxes::where(['po_id' => $purchase_order->id])->get();

                 if (count($taxes) > 0) {
                     foreach ($taxes as $tax) {
                         $tax_sum += ($tax->value / 100) * $purchase_order_sum;
                     }
                 }*/

                $purchase_order_sum = $purchase_order_sum + $tax_sum;



                /*if ($status == "pending") {
                    $next_approver = $this->getNextApprover($purchase_order->id);


                    if (count($next_approver) > 0) {
                        $user_next_approver = User::find($next_approver[0]->user_id);

                        $status = $status . " - " . $user_next_approver->name;
                    }


                }*/



                if ($status == "pending") {
                    $next_approver = $this->getNextApprover($purchase_order->id);

                    if (!is_null($next_approver)) {
                        $status = $status . " - " . $next_approver->name;
                    }
                }

                $total_amount_paid = po_debit::where("po_id", $purchase_order->id)->sum("debit_amount");


                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "irf_no" => $purchase_order->irf_no,
                        "irf_id" => $purchase_order->irf_id,
                        "po_number" => $purchase_order->po_number,
                        "status" => $status,
                        "department" => $purchase_order->department_name,
                        "supplier_name" => $purchase_order->supplier_name,
                        "id" => $purchase_order->id,
                        "from" => $purchase_order->name,
                        "total" => $purchase_order->currency . " " . number_format($purchase_order_sum, 2),
                        "amount_paid" => $total_amount_paid,
                        'can_cancel' => auth()->user()->id == $purchase_order->user_id ? true : false
                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $purchase_orders->total(),
                'per_page' => $purchase_orders->perPage(),
                'current_page' => $purchase_orders->currentPage(),
                'last_page' => $purchase_orders->lastPage(),
                'from' => $purchase_orders->firstItem(),
                'to' => $purchase_orders->lastItem()
            ],
            'data' => $purchase_orders_arr
        ];

        return response()->json($response);
    }


    public function getPurchaseOrdersJson($status, $budget, $supplier, $requester, $duration, $payment_status, $delivery_status)
    {
        $purchase_orders_arr = array();

        $pos_to_approve = array_unique(Arr::flatten(purchase_order_current_approvers::select("po_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));

        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        $conditions_arr = array();
        $dates_arr = array();
        $poIds = array();


        if ($status != "all") {
            $conditions_arr["status"] = $status;
        }

        if ($delivery_status != "all") {
            $conditions_arr["delivery_status"] = $delivery_status;
        }

        if ($payment_status != "all") {
            $conditions_arr["payment_status"] = $payment_status;
        }

        if ($supplier != "all") {
            $conditions_arr["supplier_id"] = $supplier;
        }

        if ($requester != "all") {
            $conditions_arr["purchase_orders.user_id"] = $requester;
        }


        if ($duration != "all") {
            $from_date = Carbon::now()->subDays($duration)->toDateString();
            $to_date = Carbon::now()->toDateString();
            $dates_arr = array($from_date, $to_date);
        } else {
            $from_date = Carbon::now()->subYears(20)->toDateString();
            $to_date = Carbon::now()->toDateString();
            $dates_arr = array($from_date, $to_date);
        }

        if ($budget != "all") {
            $poIds = Arr::flatten(purchase_order_items::where("budget_id", $budget)->select("po_id")->get()->toArray());
        }

        /*if(auth()->user()->can("View LPO")) {*/

        if (in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {

            if ($status == "pending" && in_array("Approver", $user_roles)) {
                $pending_pos_id = Arr::flatten(purchase_order_current_approvers::where(["approval_status" => "pending", "user_id" => auth()->user()->id])->select("po_id")->get());

                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->whereBetween("submitted_on", $dates_arr)
                    ->whereIn("purchase_orders.id", $pending_pos_id)
                    ->paginate(20);
            } else {
                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->where(function ($query) use ($poIds) {
                        if (count($poIds) > 0) {
                            $query->whereIn("purchase_orders.id", $poIds);
                        }
                    })
                    ->whereBetween("submitted_on", $dates_arr)
                    ->paginate(20);
            }
        } else if (in_array("Approver", $user_roles)) {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->whereIn("purchase_orders.id", $pos_to_approve)
                ->paginate(20);

            /*if($status == "pending"){

                                $pending_pos_id = Arr::flatten(purchase_order_current_approvers::where(["approval_status" => "pending", "user_id" => auth()->user()->id])->select("po_id")->get());


                                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                                    ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id','name')
                                    ->orderBy('purchase_orders.created_at', 'DESC')
                                    ->where($conditions_arr)
                                    ->whereBetween("submitted_on", $dates_arr)
                                    ->whereIn("purchase_orders.id",$pending_pos_id)
                                    ->paginate(20);
                            }
                            else{

                            }*/
        } else {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->where("purchase_orders.user_id", auth()->user()->id)

                ->paginate(20);
        }

        if ($purchase_orders->total() < 1) {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->where(['purchase_orders.user_id' => auth()->user()->id])
                ->paginate(20);
        }


        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $status = $purchase_order->status;

                if (in_array("Approver", $user_roles)) {
                    $current_approvers = purchase_order_current_approvers::where(["approval_status" => "approved", "po_id" => $purchase_order->id, "user_id" => auth()->user()->id])->count();

                    if ($current_approvers > 0) {
                        $status = "approved";
                    }
                }

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty', "tax_id")
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $tax = taxes::find($purchase_order_item->tax_id);


                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;

                        $tax_sum += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty);
                    }
                }

                /* $taxes = po_taxes::where(['po_id' => $purchase_order->id])->get();

                            if (count($taxes) > 0) {
                                foreach ($taxes as $tax) {
                                    $tax_sum += ($tax->value / 100) * $purchase_order_sum;
                                }
                            }*/

                $purchase_order_sum = $purchase_order_sum + $tax_sum;



                /*if ($status == "pending") {
                                $next_approver = $this->getNextApprover($purchase_order->id);


                                if (count($next_approver) > 0) {
                                    $user_next_approver = User::find($next_approver[0]->user_id);

                                    $status = $status . " - " . $user_next_approver->name;
                                }


                            }*/

                $total_amount_paid = po_debit::where("po_id", $purchase_order->id)->sum("debit_amount");


                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "po_number" => $purchase_order->po_number,
                        "status" => $status,
                        "supplier_name" => $purchase_order->supplier_name,
                        "id" => $purchase_order->id,
                        "from" => $purchase_order->name,
                        "total" => $purchase_order->currency . " " . number_format($purchase_order_sum, 2),
                        "amount_paid" => $total_amount_paid,
                        'can_cancel' => auth()->user()->id == $purchase_order->user_id ? true : false

                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $purchase_orders->total(),
                'per_page' => $purchase_orders->perPage(),
                'current_page' => $purchase_orders->currentPage(),
                'last_page' => $purchase_orders->lastPage(),
                'from' => $purchase_orders->firstItem(),
                'to' => $purchase_orders->lastItem()
            ],
            'data' => $purchase_orders_arr
        ];

        return response()->json($response);
    }




    public function filterPurchaseOrdersJson($po_number)
    {
        $purchase_orders_arr = array();

        $po_number = str_replace('-', '/', $po_number);

        $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
            ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
            ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency')
            ->where(["po_number" => $po_number])
            ->paginate(20);

        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty')
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;
                    }
                }


                $taxes = po_taxes::where(['po_id' => $purchase_order->id])->get();

                if (count($taxes) > 0) {
                    foreach ($taxes as $tax) {
                        $tax_sum += ($tax->value / 100) * $purchase_order_sum;
                    }
                }

                $purchase_order_sum = $purchase_order_sum + $tax_sum;


                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "po_number" => $purchase_order->po_number,
                        "status" => $purchase_order->status,
                        "supplier_name" => $purchase_order->supplier_name,
                        "po_id" => $purchase_order->id,
                        "total" => $purchase_order->currency . " " . number_format($purchase_order_sum)

                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $purchase_orders->total(),
                'per_page' => $purchase_orders->perPage(),
                'current_page' => $purchase_orders->currentPage(),
                'last_page' => $purchase_orders->lastPage(),
                'from' => $purchase_orders->firstItem(),
                'to' => $purchase_orders->lastItem()
            ],
            'data' => $purchase_orders_arr
        ];

        return response()->json($response);
    }

    public function filterPurchaseOrdersByBudget($budgetId)
    {
        $purchase_orders_arr = array();

        $poIds = Arr::flatten(purchase_order_items::where("budget_id", $budgetId)->select("po_id")->get()->toArray());

        $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
            ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
            ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'name')
            ->orderBy('purchase_orders.created_at', 'DESC')
            ->whereIn("purchase_orders.id", $poIds)
            ->paginate(20);

        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty')
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;
                    }
                }


                $taxes = po_taxes::where(['po_id' => $purchase_order->id])->get();

                if (count($taxes) > 0) {
                    foreach ($taxes as $tax) {
                        $tax_sum += ($tax->value / 100) * $purchase_order_sum;
                    }
                }

                $purchase_order_sum = $purchase_order_sum + $tax_sum;

                $status = $purchase_order->status;

                /*if ($status == "pending") {
                    $next_approver = $this->getNextApprover($purchase_order->id);


                    if (count($next_approver) > 0) {
                        $user_next_approver = User::find($next_approver[0]->user_id);

                        $status = $status . " - " . $user_next_approver->name;
                    }


                }*/




                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "po_number" => $purchase_order->po_number,
                        "status" => $purchase_order->status,
                        "supplier_name" => $purchase_order->supplier_name,
                        "id" => $purchase_order->id,
                        "from" => $purchase_order->name,
                        "total" => $purchase_order->currency . " " . number_format($purchase_order_sum),
                        'can_cancel' => auth()->user()->id == $purchase_order->user_id ? true : false

                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $purchase_orders->total(),
                'per_page' => $purchase_orders->perPage(),
                'current_page' => $purchase_orders->currentPage(),
                'last_page' => $purchase_orders->lastPage(),
                'from' => $purchase_orders->firstItem(),
                'to' => $purchase_orders->lastItem()
            ],
            'data' => $purchase_orders_arr
        ];

        return response()->json($response);
    }


    public function getPurchaseOrderArr()
    {
        $purchase_orders_arr = array();

        $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
            ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
            ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'name', 'supplier_name', 'purchase_orders.id')
            ->where('purchase_orders.user_id', auth()->id())
            ->limit(5)
            ->get();

        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty')
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;
                    }
                }


                $taxes = po_taxes::where(['po_id' => $purchase_order->id])->get();

                if (count($taxes) > 0) {
                    foreach ($taxes as $tax) {
                        $tax_sum += ($tax->value / 100) * $purchase_order_sum;
                    }
                }

                $purchase_order_sum = $purchase_order_sum + $tax_sum;


                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "po_number" => $purchase_order->po_number,
                        "status" => $purchase_order->status,
                        "supplier_name" => $purchase_order->supplier_name,
                        "po_id" => $purchase_order->id,
                        "total" => $purchase_order->currency . " " . number_format($purchase_order_sum)

                    )
                );
            }
        }

        return $purchase_orders_arr;
    }

    public function uploadFile(Request $request)
    {
        try {
            if ($request->hasFile('po_file')) {

                $image = $request->file('po_file');
                $photoName = $image->getClientOriginalName() . "_" . uniqid() . '.' . $image->getClientOriginalExtension();

                $destinationPath = public_path('/po_files');

                $image->move($destinationPath, $photoName);

                $po_file = url('/') . "/po_files/" . $photoName;

                return response()->json(array("statusCode" => 200, "fileUrl" => $po_file, "fileName" => $photoName, "fileSize" => $this->formatSizeUnits(filesize($destinationPath . "/" . $photoName))));
            } else {
                throw new \Exception("File cannot be found");
            }
        } catch (\Exception $e) {
            info($e);
            return returnFailureJson($e->getMessage());
        }
    }

    public function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }

        return $bytes;
    }

    public function updatePurchaseOrder(Request $request)
    {
        Log::info("upadate");
        Log::info($request);
        info('update purchase order');
        info($request);
        try {

            $purchase_order_setting = purchase_order_settings::first();

            $taxes_obj = new TaxController();
            $budget_obj = new BudgetController();

            $purchase_order_details = $request->po_details;

            $selected_items = $request->po_items;
            $supplier = $request->supplier;
            $department_id = $purchase_order_details["department_id"] == "" ? null : $purchase_order_details["department_id"];
            $notes = $request->notes;
            $internal_notes = $request->internal_notes;
            $currency = $request->selected_currency;
            $po_files = $request->po_files;
            $po_id = $request->po_id;

            //save on purchase order details

            DB::beginTransaction();

            info(1);
            $exchange_rate = exchange_rates::where("code", $currency)->first();

            $purchase_order = purchase_order::find($po_id);

            if (!is_null($purchase_order)) {

                $purchase_order->supplier_id = $supplier["id"];

                $purchase_order->department_id = $purchase_order_details["department_id"];

                $purchase_order->currency = $currency;
                $purchase_order->conversion_rate = $exchange_rate->exchange_rate;
                $purchase_order->notes = $notes;
                $purchase_order->additional_fields = json_encode($request->additional_fields);

                $purchase_order->save();

                if (trim($internal_notes) != "") {

                    $po_comments_obj = new po_comments();

                    $po_comments_obj->po_id = $po_id;
                    $po_comments_obj->po_comment = $internal_notes;
                    $po_comments_obj->user_id = auth()->user()->id;

                    $po_comments_obj->save();
                }


                $total_po_amount = 0;

                $budget_ids = array();

                purchase_order_items::where("po_id", $po_id)->forceDelete();

                info(2);

                foreach ($selected_items as $selected_item) {

                    //check if budget is available

                    if ($taxes_obj->getTaxValue($selected_item["taxRate"]["id"]) > 0) {
                        $total_amount = ((100 + $taxes_obj->getTaxValue($selected_item["taxRate"]["id"])) / 100) * ($selected_item["qty"] * $selected_item["unit_price"] * $exchange_rate->exchange_rate);

                        $total_po_amount += $total_amount;
                    } else {
                        $total_amount = $selected_item["qty"] * $selected_item["unit_price"] * $exchange_rate->exchange_rate;

                        $total_po_amount += $total_amount;
                    }

                    $budget = budget::withTrashed()->find($selected_item["budget"]["budget_id"]);


                    $budget_allocation = $budget_obj->getBudgetAllocation($selected_item["budget"]["budget_id"]);


                    //get sum for this specific budget
                    $total_amount_used = $this->getTotalPoAmountByBudget($selected_item["budget"]["budget_id"]);

                    $balance = $budget_allocation - $total_amount_used;
                    


                    //check if budget is available for the purchase order
                    if ($total_amount > $balance && !(bool) $budget->budget_overrun) {
                        // throw an error
                        $message = $budget->budget_name . ' budget is not enough to raise purchase request. Remaining Allocation: ' . number_format($balance) . ' Amount Requested: ' . number_format($total_amount);

                        throw new \Exception($message);
                    } else {

                        $purchase_order_items_obj = new purchase_order_items;

                        $purchase_order_items_obj->item_name = $selected_item["item_description"];
                        $purchase_order_items_obj->unit_price = $selected_item["unit_price"];
                        $purchase_order_items_obj->qty = $selected_item["qty"];
                        $purchase_order_items_obj->po_id = $po_id;
                        $purchase_order_items_obj->user_id = auth()->user()->id;
                        $purchase_order_items_obj->budget_id = $selected_item["budget"]["budget_id"];
                        $purchase_order_items_obj->tax_id = $selected_item["taxRate"]["id"];

                        $purchase_order_items_obj->save();

                        array_push($budget_ids, $selected_item["budget"]["budget_id"]);
                    }

                    
                }

                info(3);
                if (!is_null($purchase_order_setting)) {



                    if ($purchase_order_setting->budget_approvers == "yes") {

                        $budget_approvers = Arr::flatten(budget_approvers::whereIn("budget_id", $budget_ids)->select("approver_id")->get()->toArray());

                        if (!empty($budget_approvers)) {
                            $approvers = Arr::flatten(User::whereIn("id", $budget_approvers)->select("id")->orderBy("approval_limit", "asc")->get()->toArray());
                        } else {
                            throw new \Exception("No budget approvers present");
                        }
                    } else {

                        $approvers = Arr::flatten(User::whereIn("id", Arr::pluck($request->approvers, "id"))->select("id")->orderBy("approval_limit", "asc")->get()->toArray());
                    }
                } else {
                    $approvers = Arr::flatten(User::whereIn("id", Arr::pluck($request->approvers, "id"))->select("id")->orderBy("approval_limit", "asc")->get()->toArray());
                }

                //check if approval limit has been reached
                $approver_max_limit = User::whereIn("id", $approvers)->select("approval_limit", "id")->orderby("approval_limit", "desc")->limit(1)->first();

                $approvers_with_zero_limits = User::whereIn("id", $approvers)->where("approval_limit", '=', 0)->select("approval_limit", "id")->get();


                if (!is_null($approver_max_limit)) {
                    if ($total_po_amount > $approver_max_limit->approval_limit) {
                        $message = 'Approver limit is exceeded';

                        throw new \Exception($message);
                    }
                }

                info(4);

                $originalPoFiles = purchase_order_files::where("po_id", $po_id)->count();
                info('$originalPoFiles count');
                info($originalPoFiles);

                info("count(po_files)");
                info(count($po_files));

                if ($originalPoFiles > 0 && count($po_files) === 0) {
                    info("Delete Files");
                    purchase_order_files::where("po_id", $po_id)->forceDelete();
                }

                if (count($po_files) > 0) {
                    // info("")
                    purchase_order_files::where("po_id", $po_id)->forceDelete();

                    foreach ($po_files as $po_file) {
                        $po_file_obj = new purchase_order_files();
                        $po_file_obj->po_id = $po_id;
                        $po_file_obj->po_file_type = $po_file["po_file_type"];
                        $po_file_obj->file_name = $po_file["file_name"];
                        $po_file_obj->file_size = $po_file["file_size"];
                        $po_file_obj->user_id = auth()->user()->id;
                        $po_file_obj->save();
                    }
                }

                $approvers_with_zero_limits_ids = array();

                $po_approved_by_approvers = Arr::flatten(purchase_order_current_approvers::where("po_id", $po_id)->where("approval_status", "approved")->select("user_id")->get()->toArray());

                purchase_order_current_approvers::where("po_id", $po_id)->where("approval_status", "!=", "approved")->forceDelete();


                info(5);

                if ($purchase_order_setting->use_po_templates == 'yes') {
                    $approvers = $this->getPurchaseOrderApprovers($department_id, 0);
                } else {

                    if (count($approvers_with_zero_limits) > 0) {

                        foreach ($approvers_with_zero_limits as $approvers_with_zero_limit) {

                            if (!in_array($approvers_with_zero_limit->id, $po_approved_by_approvers)) {
                                $this->addPoApprovers($approvers_with_zero_limit->id, $po_id);

                                $approver_key = array_search($approvers_with_zero_limit->id, $approvers);

                                array_push($approvers_with_zero_limits_ids, $approvers_with_zero_limit->id);
                                unset($approver_key);
                            }
                        }
                    }
                }

                foreach ($approvers as $approver) {
                    // info("Approver");
                    // info($approver);
                    // $approver = array($approver);
                    // info("Approver Array");
                    // info($approver);
                    // $approverID = $purchase_order_setting->approve_by_lowest_approver == "yes" ? $approver : $approver['user_id'];
                    $approverID = $purchase_order_setting->approve_by_lowest_approver == "yes"
                        ? (is_array($approver) && isset($approver['user_id']) ? $approver['user_id'] : $approver)
                        : (is_int($approver) ? $approver : null);
                    info($approverID);
                    if (!in_array($approverID, $po_approved_by_approvers)) {

                        if ($purchase_order_setting->use_po_templates == 'yes') {

                            $this->addPoApprovers($approverID, $po_id, $approver["order"]);
                        } else {
                            if ($purchase_order_setting->approve_by_lowest_approver == "yes") {


                                $user = User::find($approver);


                                if ($user->approval_limit >= $total_po_amount) {

                                    $this->addPoApprovers($approver, $po_id);

                                    break 1;
                                } else {
                                    $this->addPoApprovers($approver, $po_id);
                                }
                            } else {

                                $this->addPoApprovers($approver, $po_id);
                            }
                        }
                    }
                }

                info(6);
                DB::commit();

                return returnSuccessJson();
            } else {
                throw new \Exception("Purchase order does not exist");
            }
        } catch (\Exception $e) {
            info($e);
            DB::rollback();
            return returnFailureJson($e->getMessage());
        }
    }

    public function savePurchaseOrder(Request $request)
    {

        \Artisan::call('log:clear');
        Log::info("Save");

        info($request->all());
        try {

            $purchase_order_setting = purchase_order_settings::first();

            $taxes_obj = new TaxController();
            $budget_obj = new BudgetController();

            $selected_items = $request->po_items;
            $supplier = $request->supplier_id;
            $notes = $request->notes;
            $internal_notes = $request->internal_notes;
            $currency = $request->selected_currency;
            $po_files = $request->file_names;
            $department_id = $request->department_id == "" ? null : $request->department_id;
            $irf = $request->po_details['irf_id'] ?? $request->irf;

            $recurring_purchase_order_frequency = $request->recurring_purchase_order_frequency;
            $recurring_purchase_order_frequency_date = $request->recurring_purchase_order_frequency_date;
            $additional_fields = $request->additional_fields;

            //save on purchase order details
            DB::beginTransaction();

            $exchange_rate = exchange_rates::where("code", $currency)->first();

            $po_data = array(
                "supplier_id" => $supplier["id"],
                "submitted_on" => Carbon::now()->format('Y-m-d'),
                "recurring_purchase_order_frequency" => $recurring_purchase_order_frequency,
                "recurring_purchase_order_frequency_date" => $recurring_purchase_order_frequency_date,
                "po_number" => null,
                "user_id" => auth()->user()->id,
                "currency" => $currency,
                "conversion_rate" => $exchange_rate->exchange_rate,
                "notes" => $notes,
                "department_id" => $department_id,
                'irf_id' => $irf,
                "additional_fields" => json_encode($additional_fields)
            );

            Log::info('Purchase Order Data:', $po_data);


            $purchase_order_id = purchase_order::create($po_data)->id;

            if (trim($internal_notes) != "") {
                $po_comments_obj = new po_comments();
                $po_comments_obj->po_id = $purchase_order_id;
                $po_comments_obj->po_comment = $internal_notes;
                $po_comments_obj->user_id = auth()->user()->id;
                $po_comments_obj->save();
            }

            $total_po_amount = 0;

            $budget_ids = array();

            $budget_str = "";

            foreach ($selected_items as $selected_item) {

                //check if budget is available

                if ($taxes_obj->getTaxValue($selected_item["taxRate"]["id"]) > 0) {
                    $total_amount = ((100 + $taxes_obj->getTaxValue($selected_item["taxRate"]["id"])) / 100) * ($selected_item["qty"] * $selected_item["unit_price"] * $exchange_rate->exchange_rate);
                    
                    $total_po_amount += $total_amount;
                } else {
                    $total_amount = $selected_item["qty"] * $selected_item["unit_price"] * $exchange_rate->exchange_rate;

                    $total_po_amount += $total_amount;
                }

                $budget = budget::find($selected_item["budget"]["budget_id"]);

                if (!is_null($budget)) {
                    $budget_str = $budget_str . " " . $budget->budget_name;
                }


                $budget_allocation = $budget_obj->getBudgetAllocation($selected_item["budget"]["budget_id"]);
                info('Budget Allocation');
                info($budget_allocation);


                //get sum for this specific budget
                $total_amount_used = $this->getTotalPoAmountByBudget($selected_item["budget"]["budget_id"]);

                $balance = $budget_allocation - $total_amount_used;
                info('Balance');
                info($balance);


                //check if budget is available for the purchase order
                if ($total_amount > $balance && $budget->budget_overrun == 'not active') {
                    // throw an error
                    info('Amount Used');
                    info(number_format($total_amount_used));
                    info('Amount Requested');
                    info(number_format($total_amount));
                    $message = $budget->budget_name . ' budget is not enough to raise purchase request. Remaining Allocation: ' . number_format($balance) . ' Amount Requested: ' . number_format($total_amount);

                    throw new \Exception($message);
                } else {

                    $purchase_order_items_obj = new purchase_order_items;

                    $purchase_order_items_obj->item_name = $selected_item["item_description"];
                    $purchase_order_items_obj->unit_price = $selected_item["unit_price"];
                    $purchase_order_items_obj->qty = $selected_item["qty"];
                    $purchase_order_items_obj->po_id = $purchase_order_id;
                    $purchase_order_items_obj->user_id = auth()->user()->id;
                    $purchase_order_items_obj->uom_id = $selected_item["uom"];
                    $purchase_order_items_obj->budget_id = $selected_item["budget"]["budget_id"];
                    $purchase_order_items_obj->tax_id = $selected_item["taxRate"]["id"];
                    $purchase_order_items_obj->inventory_item_id = $selected_item["inventory_item_id"] ?? null;

                    $purchase_order_items_obj->save();

                    array_push($budget_ids, $selected_item["budget"]["budget_id"]);
                }
            }




            $approvers_with_zero_limits_ids = array();

            //$approvers = $request->selected_approvers;

            if (!is_null($purchase_order_setting)) {
                info("purchase_order_setting not null");

                if ($purchase_order_setting->use_po_templates == 'yes') {
                    info("purchase order == yes");
                    $total_amount = $selected_item["qty"] * $selected_item["unit_price"] * $exchange_rate->exchange_rate;
                    $total_po_amount = $total_amount;
                    $approvers = $this->getPurchaseOrderApprovers($department_id, $total_po_amount);
                    info($approvers);
                } else {
                    if ($purchase_order_setting->budget_approvers == "yes") {


                        $budget_approvers = Arr::flatten(budget_approvers::whereIn("budget_id", $budget_ids)->select("approver_id")->get()->toArray());

                        if (!empty($budget_approvers)) {
                            info("Filled budget approvers");
                            $approvers = Arr::flatten(User::whereIn("id", $budget_approvers)->select("id")->orderBy("approval_limit", "asc")->get()->toArray());
                            info($approvers);
                        } else {
                            throw new \Exception("No budget approvers present");
                        }
                    } else {

                        if ($request->selected_approvers) {
                            info("Selected approvers");
                            info($request->selected_approvers);
                            $approvers = Arr::flatten(User::whereIn("id", $request->selected_approvers)->select("id")->orderBy("approval_limit", "asc")->get()->toArray());
                            info("selected approvers");
                            info($approvers);
                        } else {
                            info("No seleted approvers");
                            $approvers = Arr::flatten(User::where("approver", "yes")->select("id")->orderBy("approval_limit", "asc")->get()->toArray());
                            info($approvers);


                            //$approvers =   Arr::flatten(User::whereIn("id", $request->selected_approvers)->select("id")->orderBy("approval_limit","asc")->get()->toArray());
                        }
                    }
                }
            } else {
                info("Null purchase_order_setting");
                $approvers = Arr::flatten(User::whereIn("id", $request->selected_approvers)->select("id")->orderBy("approval_limit", "asc")->get()->toArray());
                info($approvers);
            }



            if ($purchase_order_setting->use_po_templates == 'no') {

                //check if approval limit has been reached

                $approver_max_limit = User::whereIn("id", $approvers)->select("approval_limit", "id")->orderby("approval_limit", "desc")->limit(1)->first();

                $approvers_with_zero_limits = User::whereIn("id", $approvers)->where("approval_limit", '=', 0)->select("approval_limit", "id")->get();


                if (!is_null($approver_max_limit)) {
                    if ($total_po_amount > $approver_max_limit->approval_limit) {
                        $message = 'Approver limit is exceeded';
                        throw new \Exception($message);
                    }
                }

                if (count($po_files) > 0) {
                    foreach ($po_files as $po_file) {
                        $po_file_obj = new purchase_order_files();
                        $po_file_obj->po_id = $purchase_order_id;
                        $po_file_obj->po_file_type = $po_file["fileUrl"];
                        $po_file_obj->file_name = $po_file["fileName"];
                        $po_file_obj->file_size = $po_file["fileSize"];
                        $po_file_obj->user_id = auth()->user()->id;
                        $po_file_obj->save();
                    }
                }



                if (count($approvers_with_zero_limits) > 0) {
                    info("approvers with zero limits");
                    info($approvers_with_zero_limits);


                    foreach ($approvers_with_zero_limits as $approvers_with_zero_limit) {
                        $this->addPoApprovers($approvers_with_zero_limit->id, $purchase_order_id);

                        $user = User::find($approvers_with_zero_limit->id);

                        $user->notify(new PurchaseOrderNotifications($purchase_order_id, auth()->user()->name));

                        $approver_key = array_search($approvers_with_zero_limit->id, $approvers);

                        array_push($approvers_with_zero_limits_ids, $approvers_with_zero_limit->id);
                        unset($approver_key);
                    }
                }
            }





            foreach ($approvers as $approver) {
                info("approvers for loop");
                info($approvers);

                if ($purchase_order_setting->use_po_templates == 'yes') {
                    info('po_templates === ypes');
                    $user = User::find($approver["user_id"]);
                    info($user);
                } else {
                    info('po_templates === no');
                    info('Before approver');
                    info($approver);
                    info('After approver');
                    $user = User::find($approver);
                    info($user);
                }

                // info($user);

                if ($purchase_order_setting->approve_by_lowest_approver == "yes") {

                    if ($user->approval_limit >= $total_po_amount) {

                        info($user->approval_limit);

                        if ($purchase_order_setting->use_po_templates == 'yes') {
                            info("use po templates");
                            $this->addPoApprovers($approver["user_id"], $purchase_order_id, $approver["order"]);
                        } else {
                            info("Dont use po templates");
                            $this->addPoApprovers($approver, $purchase_order_id);
                        }

                        $user->notify(new PurchaseOrderNotifications($purchase_order_id, auth()->user()->name));

                        // break 1;
                    } else {



                        if ($purchase_order_setting->use_po_templates == 'yes') {
                            info("Use po templates two");
                            $this->addPoApprovers($approver["user_id"], $purchase_order_id, $approver["order"]);
                        } else {
                            info("Dont Use po templates two");
                            $this->addPoApprovers($approver, $purchase_order_id);
                        }

                        $user->notify(new PurchaseOrderNotifications($purchase_order_id, auth()->user()->name));
                    }
                } else {

                    if ($purchase_order_setting->use_po_templates == 'yes') {
                        info("Use po templates thre");

                        $this->addPoApprovers($approver["user_id"], $purchase_order_id, $approver["order"]);
                    } else {
                        info("Dont Use po templates three ");

                        $this->addPoApprovers($approver, $purchase_order_id);
                    }

                    $user->notify(new PurchaseOrderNotifications($purchase_order_id, auth()->user()->name));
                }


                /*if($purchase_order_setting->budget_approvers == "yes"){


                    if($user->approval_limit >= $total_po_amount){

                        $this->addPoApprovers($approver, $purchase_order_id);

                        $user->notify( new PurchaseOrderNotifications($purchase_order_id, auth()->user()->name));

                        break 1;

                    }
                    else{
                        $this->addPoApprovers($approver, $purchase_order_id);

                        $user->notify( new PurchaseOrderNotifications($purchase_order_id, auth()->user()->name));
                    }
                }
                else{

                }*/
            }


            DB::commit();

            $keyword_str = $budget_str . " " . $supplier["supplier_name"] . " " . auth()->user()->name;

            $po_obj = purchase_order::find($purchase_order_id);
            $po_obj->po_keywords = $keyword_str;

            $po_obj->save();



            $company_details = getCurrentCompanyDetails();


            //$approvers = array_merge($approvers, $approvers_with_zero_limits_ids);

            if (count($approvers_with_zero_limits_ids) > 0 && $purchase_order_setting->use_po_templates == 'no') {


                foreach ($approvers_with_zero_limits_ids as $approver_with_zero_limits_id) {

                    $user = User::find($approver_with_zero_limits_id);


                    $message = "Hi " . $user->name . ", <br/> Please see below purchase order from " . auth()->user()->name;

                    $subject = "Purchase order from " . auth()->user()->name;



                    $this->sendPurchaseOrderEmail($company_details->name, $purchase_order_id, $user, $company_details->database_name, $user->email, $message, $subject, true);
                }
            } else {

                if ($purchase_order_setting->use_po_templates == 'yes') {
                    $approver_with_the_least_limit = Arr::flatten(purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->select("user_id")->where("po_id", $purchase_order_id)->where("approval_status", "pending")->orderBy("approval_order", "asc")->limit(1)->get()->toArray());
                } else {
                    $approver_with_the_least_limit = Arr::flatten(purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->select("user_id")->where("po_id", $purchase_order_id)->where("approval_limit", ">", 0)->where("approval_status", "pending")->orderBy("approval_limit", "asc")->limit(1)->get()->toArray());
                }




                foreach ($approver_with_the_least_limit as $approver) {


                    $user = User::find($approver);

                    $message = "Hi " . $user->name . ", <br/> Please see below purchase order from " . auth()->user()->name;

                    $subject = "Purchase order from " . auth()->user()->name;


                    $this->sendPurchaseOrderEmail($company_details->name, $purchase_order_id, $user, $company_details->database_name, $user->email, $message, $subject, true);




                    /*if($user->approval_limit >= $total_po_amount ){


                        break 1;

                    }
                    else{
                        $this->sendPurchaseOrderEmail($company_details->name, $purchase_order_id,$user,$company_details->database_name,  $user->email, $message, $subject, true);

                    }*/
                }
            }


            /* if($irf > 0){
                $approvers = Arr::flatten( external_requisition_current_approvers::where("irf_id", $irf)->select("user_id")->get()->toArray());

                foreach($approvers as $approver){
                    $this->addPoApprovers($approver, $purchase_order_id);
                }



            }*/



            return returnSuccessJson();
        } catch (\Exception $e) {
            info("Error ins save");
            info($e);
            DB::rollback();
            return returnFailureJson($e->getMessage());
        }
    }

    public function getSONumber()
    {

        $sales_order_count = sales_order_counts::first();

        if (is_null($sales_order_count)) {
            $last_so_generated = sales_orders::where("status", "approved")->count() + 1;
            sales_order_counts::create(array("current_so_number" => $last_so_generated));
        } else {
            $last_so_generated = $sales_order_count->current_so_number + 1;

            $sales_order_count->current_so_number = $last_so_generated;
            $sales_order_count->save();
        }



        /* if ($last_po_generated != null) {
            $last_po_generated = $last_po_generated["id"];
        } else {
            $first_time_generated_po = true;
            $last_po_generated = 1;
        }*/

        $last_so_generated++;

        if ($last_so_generated < 10) {
            $last_so_generated = "00" . $last_so_generated;
        } elseif ($last_so_generated< 10) {
            $last_so_generated = intval($last_so_generated) + 1;
            $last_so_generated = "00" . $last_so_generated;
        } elseif ($last_so_generated < 100) {
            $last_so_generated = intval($last_so_generated) + 1;
            $last_so_generated = "0" . $last_so_generated;
        } elseif ($last_so_generated >= 100 && $last_so_generated<= 999) {
            $last_so_generated= intval($last_so_generated) + 1;
        }

        $company_settings = company_details::first();

        $so_number = "";

        if (!is_null($company_settings)) {
            $so_number = $company_settings->so_suffix;

            if ($company_settings->pref_suf == "prefix") {
                $so_number = $last_so_generated . "-" . $so_number;
            } else {
                $so_number = $so_number . "-" . $last_so_generated;
            }

            if ($company_settings->po_date == "yes") {
                $so_number = $so_number . "-" . Carbon::now()->format("Y-m-d");
            }
        }

        return $so_number;
    }

    public function getTransferNumber()
    {

        $stock_transfer_count = stock_transfer_counts::first();

        if (is_null($stock_transfer_count)) {
            $last_transfer_generated = stock_transfers::where("status", "approved")->count() + 1;
            stock_transfer_counts::create(array("current_transfer_number" => $last_transfer_generated));
        } else {
            $last_transfer_generated = $stock_transfer_count->current_transfer_number + 1;

            $stock_transfer_count->current_transfer_number = $last_transfer_generated;
            $stock_transfer_count->save();
        }



        /* if ($last_po_generated != null) {
            $last_po_generated = $last_po_generated["id"];
        } else {
            $first_time_generated_po = true;
            $last_po_generated = 1;
        }*/

        $last_transfer_generated++;

        if ($last_transfer_generated < 10) {
            $last_transfer_generated = "00" . $last_transfer_generated;
        } elseif ($last_transfer_generated< 10) {
            $last_transfer_generated = intval($last_transfer_generated) + 1;
            $last_transfer_generated = "00" . $last_transfer_generated;
        } elseif ($last_transfer_generated < 100) {
            $last_transfer_generated = intval($last_transfer_generated) + 1;
            $last_so_generated = "0" . $last_transfer_generated;
        } elseif ($last_transfer_generated >= 100 && $last_transfer_generated<= 999) {
            $last_transfer_generated = intval($last_transfer_generated) + 1;
        }

        $company_settings = company_details::first();

        $transfer_number = "";

        if (!is_null($company_settings)) {
            // $transfer_number = $company_settings->so_suffix;
            $transfer_number = '';

            if ($company_settings->pref_suf == "prefix") {
                $so_number = $last_so_generated . "-" . $transfer_number;
            } else {
                $transfer_number = $transfer_number . "-" . $last_transfer_generated;
            }

            if ($company_settings->po_date == "yes") {
                $transfer_number = $transfer_number . "-" . Carbon::now()->format("Y-m-d");
            }
        }

        return $transfer_number;
    }


    // public function getSalesOrders($status)
    // {

    //     $conditions_arr = array();

    //     $sales_orders_arr = array();


    //     if ($status != "all") {
    //         $conditions_arr["status"] = $status;
    //     }

    //     $sales_orders = sales_orders::join('users', 'users.id', '=', 'sales_orders.user_id')
    //         ->join('customers', 'customers.id', '=', 'sales_orders.customer_id')
    //         ->select('submitted_on', 'so_number', 'status', 'company_name', 'sales_orders.id', 'sales_orders.user_id', 'name')
    //         ->orderBy('sales_orders.created_at', 'DESC')
    //         ->where($conditions_arr)
    //         ->paginate(20);


    //     if (count($sales_orders) > 0) {
    //         foreach ($sales_orders as $sales_order) {

    //             $sales_order_sum = 0;
    //             $tax_sum = 0;

    //             $sales_order_items = DB::table('sales_order_items')
    //                 ->where(['so_id' => $sales_order->id])
    //                 ->select('unit_price', 'qty', "tax_id")
    //                 ->get();

    //             if (count($sales_order_items) > 0) {

    //                 foreach ($sales_order_items as $sales_order_item) {
    //                     $tax = taxes::find($sales_order_item->tax_id);


    //                     $sales_order_sum += $sales_order_item->unit_price * $sales_order_item->qty;

    //                     $tax_sum += ($tax->value / 100) * ($sales_order_item->unit_price * $sales_order_item->qty);
    //                 }
    //             }

    //             $sales_order_sum = $sales_order_sum + $tax_sum;



    //             array_push(
    //                 $sales_orders_arr,
    //                 array(
    //                     "submitted_on" => Carbon::parse($sales_order->submitted_on)->format('d M Y'),
    //                     "so_number" => $sales_order->so_number,
    //                     "status" => $sales_order->status,
    //                     "customer_name" => $sales_order->company_name,
    //                     "id" => $sales_order->id,
    //                     "from" => $sales_order->name,
    //                     "total" => "KES. " . number_format($sales_order_sum, 2)

    //                 )
    //             );
    //         }
    //     }

    //     $response = [
    //         'pagination' => [
    //             'total' => $sales_orders->total(),
    //             'per_page' => $sales_orders->perPage(),
    //             'current_page' => $sales_orders->currentPage(),
    //             'last_page' => $sales_orders->lastPage(),
    //             'from' => $sales_orders->firstItem(),
    //             'to' => $sales_orders->lastItem()
    //         ],
    //         'data' => $sales_orders_arr
    //     ];

    //     return response()->json($response);
    // }
    
    public function searchSOByKeyword(Request $request)
    {
        $keyword = $request->keyword;
        info("Keyword");
        info($keyword);
        $status = $request->status;
        $conditions_arr = array();
        $sales_orders_arr = array();
    
        if ($status != "all") {
            $conditions_arr["status"] = $status;
        }
    
        $sales_orders = sales_orders::join('users', 'users.id', '=', 'sales_orders.user_id')
        ->join('customers', 'customers.id', '=', 'sales_orders.customer_id')
        ->select('submitted_on', 'so_number', 'status', 'company_name', 'sales_orders.id', 'sales_orders.user_id', 'name')
        ->orderBy('sales_orders.created_at', 'DESC')
        ->where($conditions_arr)
        ->where(function ($query) use ($keyword) {
            $query->where('so_number', 'like', '%' . $keyword . '%')
                ->orWhere('company_name', 'like', '%' . $keyword . '%');
        })
        ->paginate(20);
    
        if (count($sales_orders) > 0) {
            foreach ($sales_orders as $sales_order) {
                $sales_order_sum = 0;
                $tax_sum = 0;
    
                $sales_order_items = DB::table('sales_order_items')
                    ->where(['so_id' => $sales_order->id])
                    ->select('unit_price', 'qty', "tax_id")
                    ->get();
    
                if (count($sales_order_items) > 0) {
                    foreach ($sales_order_items as $sales_order_item) {
                        $tax = taxes::find($sales_order_item->tax_id);
    
                        $sales_order_sum += $sales_order_item->unit_price * $sales_order_item->qty;
                        $tax_sum += ($tax->value / 100) * ($sales_order_item->unit_price * $sales_order_item->qty);
                    }
                }
    
                $sales_order_sum = $sales_order_sum + $tax_sum;
    
                array_push(
                    $sales_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($sales_order->submitted_on)->format('d M Y'),
                        "so_number" => $sales_order->so_number,
                        "status" => $sales_order->status,
                        "customer_name" => $sales_order->company_name,
                        "id" => $sales_order->id,
                        "from" => $sales_order->name,
                        "total" => "KES. " . number_format($sales_order_sum, 2)
                    )
                );

            }
        }

        $response = [
            'pagination' => [
                'total' => $sales_orders->total(),
                'per_page' => $sales_orders->perPage(),
                'current_page' => $sales_orders->currentPage(),
                'last_page' => $sales_orders->lastPage(),
                'from' => $sales_orders->firstItem(),
                'to' => $sales_orders->lastItem()
            ],
            'data' => $sales_orders_arr
        ];

        return response()->json($response);
    }

    public function getSalesOrdersJson(Request $request)
    {
        $status = $request->status;
        $keyword = $request->keyword;
    
        if ($keyword != "") {
            return $this->searchSOByKeyword($request);
        } else {
            return $this->getSalesOrders($status);
        }
    }

    
    // public function getSalesOrders($status)
    // {
    //     $conditions_arr = array();
    //     $sales_orders_arr = array();
    
    //     if ($status != "all") {
    //         $conditions_arr["status"] = $status;
    //     }
    
    //     $sales_orders = sales_orders::join('users', 'users.id', '=', 'sales_orders.user_id')
    //         ->join('customers', 'customers.id', '=', 'sales_orders.customer_id')
    //         ->select('submitted_on', 'so_number', 'status', 'company_name', 'sales_orders.id', 'sales_orders.user_id', 'name')
    //         ->orderBy('sales_orders.created_at', 'DESC')
    //         ->where($conditions_arr)
    //         ->paginate(20);
    
    //     if (count($sales_orders) > 0) {
    //         foreach ($sales_orders as $sales_order) {
    //             $sales_order_sum = 0;
    //             $tax_sum = 0;
    
    //             $sales_order_items = DB::table('sales_order_items')
    //                 ->where(['so_id' => $sales_order->id])
    //                 ->select('unit_price', 'qty', "tax_id")
    //                 ->get();
    
    //             if (count($sales_order_items) > 0) {
    //                 foreach ($sales_order_items as $sales_order_item) {
    //                     $tax = taxes::find($sales_order_item->tax_id);
    
    //                     $sales_order_sum += $sales_order_item->unit_price * $sales_order_item->qty;
    //                     $tax_sum += ($tax->value / 100) * ($sales_order_item->unit_price * $sales_order_item->qty);
    //                 }
    //             }
    
    //             $sales_order_sum = $sales_order_sum + $tax_sum;
    
    //             // Get the approvers for the sales order
    //             $approvers = DB::table('sales_order_approvers')
    //                 ->join('users', 'users.id', '=', 'sales_order_approvers.user_id')
    //                 ->where([
    //                     ['so_id', '=', $sales_order->id],
    //                     ['approval_status', '=', 'pending']  // Add condition for 'pending' status
    //                 ])
    //                 ->orderBy('sales_order_approvers.approval_order')  // Order by 'approval_order'
    //                 ->first();
    
    //             array_push(
    //                 $sales_orders_arr,
    //                 array(
    //                     "submitted_on" => Carbon::parse($sales_order->submitted_on)->format('d M Y'),
    //                     "so_number" => $sales_order->so_number,
    //                     "status" => $sales_order->status,
    //                     "customer_name" => $sales_order->company_name,
    //                     "id" => $sales_order->id,
    //                     "from" => $sales_order->name,
    //                     "total" => "KES. " . number_format($sales_order_sum, 2),
    //                     "approvers" => $approvers  // Add the approvers to the response
    //                 )
    //             );
    //         }
    //     }
    
    //     $response = [
    //         'pagination' => [
    //             'total' => $sales_orders->total(),
    //             'per_page' => $sales_orders->perPage(),
    //             'current_page' => $sales_orders->currentPage(),
    //             'last_page' => $sales_orders->lastPage(),
    //             'from' => $sales_orders->firstItem(),
    //             'to' => $sales_orders->lastItem()
    //         ],
    //         'data' => $sales_orders_arr
    //     ];
    
    //     return response()->json($response);
    // }



    public function getSalesOrders($status)
    {
        $conditions_arr = array();
        $sales_orders_arr = array();

        if ($status != "all") {
            $conditions_arr["status"] = $status;
        }

        $sales_orders = sales_orders::join('users', 'users.id', '=', 'sales_orders.user_id')
            ->join('customers', 'customers.id', '=', 'sales_orders.customer_id')
            ->select('submitted_on', 'so_number', 'status', 'company_name', 'sales_orders.id', 'sales_orders.user_id', 'users.name')
            ->orderBy('sales_orders.created_at', 'DESC')
            ->where($conditions_arr)
            ->paginate(20);

        if (count($sales_orders) > 0) {
            foreach ($sales_orders as $sales_order) {
                $sales_order_sum = 0;
                $tax_sum = 0;

                $sales_order_items = DB::table('sales_order_items')
                    ->where(['so_id' => $sales_order->id])
                    ->select('unit_price', 'qty', 'tax_id')
                    ->get();

                if (count($sales_order_items) > 0) {
                    foreach ($sales_order_items as $sales_order_item) {
                        $tax = taxes::find($sales_order_item->tax_id);

                        $sales_order_sum += $sales_order_item->unit_price * $sales_order_item->qty;
                        $tax_sum += ($tax->value / 100) * ($sales_order_item->unit_price * $sales_order_item->qty);
                    }
                }

                $sales_order_sum = $sales_order_sum + $tax_sum;

                $approvers = DB::table('sales_order_approvers')
                    ->join('users', 'users.id', '=', 'sales_order_approvers.user_id')
                    ->where('so_id', $sales_order->id)
                    ->orderBy('sales_order_approvers.approval_order')  // Order by 'approval_order'
                    ->get();

                $approvers_with_alternates = [];
                foreach ($approvers as $approver) {
                    // Get the alternate approver for the current approver
                    $alternate_approver = DB::table('alternate_approvers')
                        ->join('users', 'users.id', '=', 'alternate_approvers.alternate_approver_user_id')
                        ->where('approval_workflow_approver_user_id', $approver->user_id)
                        ->select('users.id', 'users.name', 'users.email')
                        ->first();

                    $approvers_with_alternates[] = [
                        'approver' => $approver,
                        'alternate_approver' => $alternate_approver
                    ];
                }

                array_push(
                    $sales_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($sales_order->submitted_on)->format('d M Y'),
                        "so_number" => $sales_order->so_number,
                        "status" => $sales_order->status,
                        "customer_name" => $sales_order->company_name,
                        "id" => $sales_order->id,
                        "from" => $sales_order->name,
                        "total" => "KES. " . number_format($sales_order_sum, 2),
                        "approvers" => $approvers_with_alternates  // Add the approvers to the response
                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $sales_orders->total(),
                'per_page' => $sales_orders->perPage(),
                'current_page' => $sales_orders->currentPage(),
                'last_page' => $sales_orders->lastPage(),
                'from' => $sales_orders->firstItem(),
                'to' => $sales_orders->lastItem()
            ],
            'data' => $sales_orders_arr
        ];

        return response()->json($response);
    }
    
    public function getSalesOrdersForLoadingOrders($status)
    {
        $conditions_arr = array();
        $sales_orders_arr = array();
    
        if ($status != "all") {
            $conditions_arr["sales_orders.status"] = $status; // Specify table name for status
        }
    
        info('conditions_arr');
        info($conditions_arr);
    
        $query = sales_orders::join('users', 'users.id', '=', 'sales_orders.user_id')
            ->join('customers', 'customers.id', '=', 'sales_orders.customer_id')
            ->leftJoin('inventory_requests', 'inventory_requests.so_id', '=', 'sales_orders.id') // Left join with inventory_requests
            ->select(
                'submitted_on',
                'so_number',
                'sales_orders.status as sales_order_status', // Specify table name for status
                'company_name',
                'sales_orders.id',
                'sales_orders.user_id',
                'name'
            )
            ->orderBy('sales_orders.created_at', 'DESC')
            ->where($conditions_arr)
            ->whereNull('inventory_requests.id'); // Ensure no inventory request exists

        // Log the query and bindings
        info($query->toSql());
        info($query->getBindings());

        $sales_orders = $query->paginate(20);

        // Log the returned data
        info($sales_orders);

        
    
        if (count($sales_orders) > 0) {
            foreach ($sales_orders as $sales_order) {
                $sales_order_sum = 0;
                $tax_sum = 0;
    
                $sales_order_items = DB::table('sales_order_items')
                    ->where(['so_id' => $sales_order->id])
                    ->select('unit_price', 'qty', "tax_id")
                    ->get();
    
                if (count($sales_order_items) > 0) {
                    foreach ($sales_order_items as $sales_order_item) {
                        $tax = taxes::find($sales_order_item->tax_id);
    
                        $sales_order_sum += $sales_order_item->unit_price * $sales_order_item->qty;
                        $tax_sum += ($tax->value / 100) * ($sales_order_item->unit_price * $sales_order_item->qty);
                    }
                }
    
                $sales_order_sum = $sales_order_sum + $tax_sum;
    
                // Get the approvers for the sales order
                $approvers = DB::table('sales_order_approvers')
                    ->join('users', 'users.id', '=', 'sales_order_approvers.user_id')
                    ->where([
                        ['so_id', '=', $sales_order->id],
                        ['approval_status', '=', 'pending']  // Add condition for 'pending' status
                    ])
                    ->orderBy('sales_order_approvers.approval_order')  // Order by 'approval_order'
                    ->first();
    
                array_push(
                    $sales_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($sales_order->submitted_on)->format('d M Y'),
                        "so_number" => $sales_order->so_number,
                        // "status" => $sales_order->status,
                        "status" => $sales_order->sales_order_status, 
                        "customer_name" => $sales_order->company_name,
                        "id" => $sales_order->id,
                        "from" => $sales_order->name,
                        "total" => "KES. " . number_format($sales_order_sum, 2),
                        "approvers" => $approvers  // Add the approvers to the response
                    )
                );
            }
        }
    
        $response = [
            'pagination' => [
                'total' => $sales_orders->total(),
                'per_page' => $sales_orders->perPage(),
                'current_page' => $sales_orders->currentPage(),
                'last_page' => $sales_orders->lastPage(),
                'from' => $sales_orders->firstItem(),
                'to' => $sales_orders->lastItem()
            ],
            'data' => $sales_orders_arr
        ];
    
        return response()->json($response);
    }

    // public function getStockTransfers($status)
    // {

    //     $conditions_arr = array();

    //     $stock_transfers_arr = array();


    //     if ($status != "all") {
    //         $conditions_arr["status"] = $status;
    //     }

    //     $stock_transfers = stock_transfers::join('users', 'users.id', '=', 'stock_transfers.user_id')
    //         // ->join('customers', 'customers.id', '=', 'stock_transfers.customer_id')
    //         ->join('stations', 'stations.id', '=', 'stock_transfers.station_id')
    //         ->select('submitted_on', 'transfer_number', 'status','stock_transfers.id', 'stock_transfers.user_id', 'users.name')
    //         ->orderBy('stock_transfers.created_at', 'DESC')
    //         ->where($conditions_arr)
    //         ->paginate(20);


    //     if (count($stock_transfers) > 0) {
    //         foreach ($stock_transfers as $stock_transfer) {

    //             $stock_transfers_sum = 0;
    //             $tax_sum = 0;

    //             $stock_transfers_items = DB::table('stock_transfer_items')
    //                 ->where(['transfer_id' => $stock_transfer->id])
    //                 ->select(
    //                     'stock_transfer_items.*',
    //                     'inventory_items.item_name',
    //                     'inventory_items.product_code',
    //                     'inventory_items.initial_cost',
    //                     'taxes.name as tax_name',
    //                     'taxes.value as tax_value',
    //                     'inventory_items.pack_size',
    //                     'inventory_items.pieces',
    //                     'unit_of_measures.name as uom_name'
    //                 )
    //                 ->leftJoin('inventory_items', 'stock_transfer_items.item_id', '=', 'inventory_items.id')
    //                 ->leftJoin('taxes', 'stock_transfer_items.tax_id', '=', 'taxes.id')
    //                 ->leftJoin('unit_of_measures', 'inventory_items.uom', '=', 'unit_of_measures.id')
    //                 ->get();


    //                 $total_gross = 0;
    //                 $total_tax = 0;
    //                 $total_net = 0;

    //             if (count($stock_transfers_items) > 0) {

    //                 foreach ($stock_transfers_items as $stock_transfers_item) {
    //                     // $tax = taxes::find($stock_transfers_item->tax_id);


    //                     // // $stock_transfers_sum += $stock_transfers_item->unit_price * $stock_transfers_item->qty;
    //                     // $stock_transfers_sum += $stock_transfers_item->gross_price;

    //                     // // $tax_sum += ($tax->value / 100) * ($stock_transfers_item->unit_price * $stock_transfers_item->qty);
    //                     // $tax_sum += ($tax->value / 100) * ($stock_transfers_item->gross_price);

    //                     $tax = round((($stock_transfers_item->qty * $stock_transfers_item->pieces) * ($stock_transfers_item->tax_value / 100)), 2);
    //                     $gross = round($stock_transfers_item->gross_price - $tax, 2);
    //                     $net = $gross;
            
    //                     $total_gross += round($gross, 2);
    //                     $total_tax += round($tax, 2);
    //                     $total_net += round($net, 2);
    //                 }
    //             }

    //             info('Total Tax');
    //             info($total_tax);
    //             info('Total Net');
    //             info($total_net);
    //             info('Total Gross');
    //             info($total_gross);

    //             // $stock_transfers_sum = $stock_transfers_sum  + $tax_sum;
    //             $stock_transfers_sum = $stock_transfers_sum  - $tax_sum;
    //             info('$stock_transfers_sum');
    //             info($stock_transfers_sum);


    //             $approvers = DB::table('stock_transfer_approvers')
    //                 ->join('users', 'users.id', '=', 'stock_transfer_approvers.user_id')
    //                 ->where([
    //                     ['transfer_id', '=', $stock_transfer->id],
    //                     ['approval_status', '=', 'pending']  // Add condition for 'pending' status
    //                 ])
    //                 ->orderBy('stock_transfer_approvers.approval_order')  // Order by 'approval_order'
    //                 ->first();


    //             array_push(
    //                 $stock_transfers_arr,
    //                 array(
    //                     "submitted_on" => Carbon::parse($stock_transfer->submitted_on)->format('d M Y'),
    //                     "transfer_number" => $stock_transfer->transfer_number,
    //                     "status" => $stock_transfer->status,
    //                     "approvers" => $approvers,
    //                     // "customer_name" => $stock_transfer->company_name,
    //                     "id" => $stock_transfer->id,
    //                     "from" => $stock_transfer->name,
    //                     "total" => "KES. " . number_format($total_net, 2)

    //                 )                    
    //             );

                
    //         }
    //     }

    //     $response = [
    //         'pagination' => [
    //             'total' => $stock_transfers->total(),
    //             'per_page' => $stock_transfers->perPage(),
    //             'current_page' => $stock_transfers->currentPage(),
    //             'last_page' => $stock_transfers->lastPage(),
    //             'from' => $stock_transfers->firstItem(),
    //             'to' => $stock_transfers->lastItem()
    //         ],
    //         'data' => $stock_transfers_arr
    //     ];

    //     return response()->json($response);
    // }




public function getStockTransfers($status)
{
    $conditions_arr = array();
    $stock_transfers_arr = array();

    if ($status != "all") {
        $conditions_arr["status"] = $status;
    }

    $stock_transfers = stock_transfers::join('users', 'users.id', '=', 'stock_transfers.user_id')
        // ->join('customers', 'customers.id', '=', 'stock_transfers.customer_id')
        ->join('stations', 'stations.id', '=', 'stock_transfers.station_id')
        ->select('submitted_on', 'transfer_number', 'status', 'stock_transfers.id', 'stock_transfers.user_id', 'users.name')
        ->orderBy('stock_transfers.created_at', 'DESC')
        ->where($conditions_arr)
        ->paginate(20);

    if (count($stock_transfers) > 0) {
        foreach ($stock_transfers as $stock_transfer) {
            $stock_transfers_sum = 0;
            $tax_sum = 0;

            $stock_transfers_items = DB::table('stock_transfer_items')
                ->where(['transfer_id' => $stock_transfer->id])
                ->select(
                    'stock_transfer_items.*',
                    'inventory_items.item_name',
                    'inventory_items.product_code',
                    'inventory_items.initial_cost',
                    'taxes.name as tax_name',
                    'taxes.value as tax_value',
                    'inventory_items.pack_size',
                    'inventory_items.pieces',
                    'unit_of_measures.name as uom_name'
                )
                ->leftJoin('inventory_items', 'stock_transfer_items.item_id', '=', 'inventory_items.id')
                ->leftJoin('taxes', 'stock_transfer_items.tax_id', '=', 'taxes.id')
                ->leftJoin('unit_of_measures', 'inventory_items.uom', '=', 'unit_of_measures.id')
                ->get();

            $total_gross = 0;
            $total_tax = 0;
            $total_net = 0;

            if (count($stock_transfers_items) > 0) {
                foreach ($stock_transfers_items as $stock_transfers_item) {
                    $tax = round((($stock_transfers_item->qty * $stock_transfers_item->pieces) * ($stock_transfers_item->tax_value / 100)), 2);
                    $gross = round($stock_transfers_item->gross_price - $tax, 2);
                    $net = $gross;

                    $total_gross += round($gross, 2);
                    $total_tax += round($tax, 2);
                    $total_net += round($net, 2);
                }
            }

            info('Total Tax');
            info($total_tax);
            info('Total Net');
            info($total_net);
            info('Total Gross');
            info($total_gross);

            $stock_transfers_sum = $stock_transfers_sum - $tax_sum;
            info('$stock_transfers_sum');
            info($stock_transfers_sum);

            $approvers = DB::table('stock_transfer_approvers')
                ->join('users', 'users.id', '=', 'stock_transfer_approvers.user_id')
                ->where('transfer_id', $stock_transfer->id)
                ->orderBy('stock_transfer_approvers.approval_order')  // Order by 'approval_order'
                ->get();

            $approvers_with_alternates = [];
            foreach ($approvers as $approver) {
                // Get the alternate approver for the current approver
                $alternate_approver = DB::table('alternate_approvers')
                    ->join('users', 'users.id', '=', 'alternate_approvers.alternate_approver_user_id')
                    ->where('approval_workflow_approver_user_id', $approver->user_id)
                    ->select('users.id', 'users.name', 'users.email')
                    ->first();

                $approvers_with_alternates[] = [
                    'approver' => $approver,
                    'alternate_approver' => $alternate_approver
                ];
            }

            array_push(
                $stock_transfers_arr,
                array(
                    "submitted_on" => Carbon::parse($stock_transfer->submitted_on)->format('d M Y'),
                    "transfer_number" => $stock_transfer->transfer_number,
                    "status" => $stock_transfer->status,
                    "approvers" => $approvers_with_alternates,
                    "id" => $stock_transfer->id,
                    "from" => $stock_transfer->name,
                    "total" => "KES. " . number_format($total_net, 2)
                )
            );
        }
    }

    $response = [
        'pagination' => [
            'total' => $stock_transfers->total(),
            'per_page' => $stock_transfers->perPage(),
            'current_page' => $stock_transfers->currentPage(),
            'last_page' => $stock_transfers->lastPage(),
            'from' => $stock_transfers->firstItem(),
            'to' => $stock_transfers->lastItem()
        ],
        'data' => $stock_transfers_arr
    ];

    return response()->json($response);
}

    public function getStockTransfersForLoadingOrder($status)
    {

        $conditions_arr = array();

        $stock_transfers_arr = array();


        if ($status != "all") {
            $conditions_arr["stock_transfers.status"] = $status;
        }

        $stock_transfers = stock_transfers::join('users', 'users.id', '=', 'stock_transfers.user_id')
            // ->join('customers', 'customers.id', '=', 'stock_transfers.customer_id')
            ->join('stations', 'stations.id', '=', 'stock_transfers.station_id')
            ->leftJoin('inventory_requests', 'inventory_requests.transfer_id', '=', 'stock_transfers.id') // Left join with inventory_requests
            ->select(
                'submitted_on',
                'transfer_number',
                'stock_transfers.status as transfer_status', // Specify table name for status
                'stock_transfers.id',
                'stock_transfers.user_id',
                'users.name'
            )
            ->orderBy('stock_transfers.created_at', 'DESC')
            ->where($conditions_arr)
            ->whereNull('inventory_requests.id') // Ensure no inventory request exists
            ->paginate(20);


        if (count($stock_transfers) > 0) {
            foreach ($stock_transfers as $stock_transfer) {

                $stock_transfers_sum = 0;
                $tax_sum = 0;

                $stock_transfers_items = DB::table('stock_transfer_items')
                    ->where(['transfer_id' => $stock_transfer->id])
                    ->select('unit_price', 'qty', "tax_id")
                    ->get();

                if (count($stock_transfers_items) > 0) {

                    foreach ($stock_transfers_items as $stock_transfers_item) {
                        $tax = taxes::find($stock_transfers_item->tax_id);


                        $stock_transfers_sum += $stock_transfers_item->unit_price * $stock_transfers_item->qty;

                        $tax_sum += ($tax->value / 100) * ($stock_transfers_item->unit_price * $stock_transfers_item->qty);
                    }
                }

                $stock_transfers_sum = $stock_transfers_sum  + $tax_sum;
                info('$stock_transfers_sum');
                info($stock_transfers_sum);


                $approvers = DB::table('stock_transfer_approvers')
                    ->join('users', 'users.id', '=', 'stock_transfer_approvers.user_id')
                    ->where([
                        ['transfer_id', '=', $stock_transfer->id],
                        ['approval_status', '=', 'pending']  // Add condition for 'pending' status
                    ])
                    ->orderBy('stock_transfer_approvers.approval_order')  // Order by 'approval_order'
                    ->first();


                array_push(
                    $stock_transfers_arr,
                    array(
                        "submitted_on" => Carbon::parse($stock_transfer->submitted_on)->format('d M Y'),
                        "transfer_number" => $stock_transfer->transfer_number,
                        // "status" => $stock_transfer->status,
                        "status" => $stock_transfer->transfer_status,
                        "approvers" => $approvers,
                        // "customer_name" => $stock_transfer->company_name,
                        "id" => $stock_transfer->id,
                        "from" => $stock_transfer->name,
                        "total" => "KES. " . number_format($stock_transfers_sum, 2)

                    )                    
                );

                
            }
        }

        $response = [
            'pagination' => [
                'total' => $stock_transfers->total(),
                'per_page' => $stock_transfers->perPage(),
                'current_page' => $stock_transfers->currentPage(),
                'last_page' => $stock_transfers->lastPage(),
                'from' => $stock_transfers->firstItem(),
                'to' => $stock_transfers->lastItem()
            ],
            'data' => $stock_transfers_arr
        ];

        return response()->json($response);
    }

    /*public function savePurchaseOrderRecovery(Request $request)
    {

        try {

            setTenantConnection($request->database);


            $selected_items = $request->purchaseOrderItemsDTOS;
            $supplier = $request->Supplier;
            $currency = $request->Currency;
            $Status = $request->Status;
            $SubmittedOn = Carbon::createFromFormat("d M Y", $request->SubmittedOn);
            $Approvers = $request->Approvers;
            $Requester = $request->Requester;
            $poIdEncrypted = decryptIt(trim($request->poIdEncrypted));

            $supplier_obj = suppliers::where("supplier_name", trim($supplier))->first();

            if(is_null($supplier_obj)){
                $supplier =  suppliers::create(["supplier_name" => trim($supplier)])->id;
            }
            else{
                $supplier = $supplier_obj->id;
            }

            //save on purchase order details
            DB::beginTransaction();


            $user = User::where("name", trim($Requester))->first();


            //purchase order exists

            $purchase_order_exists = purchase_order::find($poIdEncrypted);

            if(is_null($purchase_order_exists)){
                $purchase_order_id = purchase_order::create(
                    array(
                        "id" => $poIdEncrypted,
                        "supplier_id" => $supplier,
                        "submitted_on" => $SubmittedOn->format('Y-m-d'),
                        "po_number" => null,
                        "user_id" => $user->id,
                        "currency" => $currency,
                        "conversion_rate" => 1,
                        "status" => $Status
                    ))->id;
            }
            else{
                $purchase_order_id = purchase_order::create(
                    array(
                        "supplier_id" => $supplier,
                        "submitted_on" => $SubmittedOn->format('Y-m-d'),
                        "po_number" => null,
                        "user_id" => $user->id,
                        "currency" => $currency,
                        "conversion_rate" => 1,
                        "status" => $Status
                    ))->id;
            }




            $total_po_amount = 0;

            $budget_ids = array();

            $budget_str = "";



            foreach ($selected_items as $selected_item){

                //check if budget is available

                $tax_rate = taxes::where("value", trim($selected_item["tax"]))->first();

                if($selected_item["tax"] > 0){
                    $total_amount = ((100 + $selected_item["tax"]) / 100) * ($selected_item["qty"] * $selected_item["unitPrice"] * 1);

                    $total_po_amount += $total_amount;
                }
                else{
                    $total_amount = $selected_item["qty"] * $selected_item["unitPrice"] * 1;

                    $total_po_amount += $total_amount;
                }

                $budgetObj = budget::where("budget_name", trim($selected_item["Budget"]))->first();

                if(is_null($budgetObj)){
                   $budget =  budget::create(["budget_name" => $selected_item["Budget"],"allocation" => 0]);
                }
                else{
                    $budget = $budgetObj;
                }


                if(!is_null($budget)){
                    $budget_str = $budget_str ." ".$budget->budget_name;
                }

                $purchase_order_items_obj = new purchase_order_items;

                $purchase_order_items_obj->item_name = $selected_item["Description"];
                $purchase_order_items_obj->unit_price = $selected_item["unitPrice"];
                $purchase_order_items_obj->qty = $selected_item["qty"];
                $purchase_order_items_obj->po_id = $purchase_order_id;
                $purchase_order_items_obj->user_id = $user->id;
                $purchase_order_items_obj->budget_id = $budget->id;
                $purchase_order_items_obj->tax_id = $tax_rate->id;

                $purchase_order_items_obj->save();

                array_push($budget_ids, $budget->id);

            }

            $approvers = array();

             $approverNames = explode(",", $Approvers);

             foreach ($approverNames as $approverName){

                 if($approverName == "Theodoros Pantis"){
                     $user_approver =  User::where("name", trim("Yiannis Kyriakopoulos"))->first();
                 }
                 else{
                     $user_approver =  User::where("name", trim($approverName) )->first();
                 }


                array_push($approvers, $user_approver->id);
             }

             $i = 1;

            foreach ($approvers as $approver){
                $this->addPoApprovers($approver, $purchase_order_id,  $i);

                $i++;
            }

            DB::commit();

            $keyword_str = $budget_str." ".$supplier_obj->supplier_name." ".$user->name;

            $po_obj = purchase_order::find($purchase_order_id);
            $po_obj->po_keywords = $keyword_str;

            $po_obj->save();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            DB::rollback();
            return returnFailureJson($e->getMessage());

        }
    }*/

    public function savePurchaseOrderRecovery(Request $request)
    {

        try {

            setTenantConnection($request->database);

            $selected_items = $request->items;
            $supplier = $request->supplier;
            $purchase_order_obj = $request->purchase_order;
            $approvers = $request->approvers;
            $comments = $request->comments;
            $po_files = $request->po_files;
            $invoices = $request->invoices;


            $supplier_obj = suppliers::where("supplier_name", trim($supplier["supplier_name"]))->first();

            if (is_null($supplier_obj)) {
                $purchase_order_obj["supplier_id"] = suppliers::create(["supplier_name" => trim($supplier["supplier_name"])])->id;
            }


            //save on purchase order details
            DB::beginTransaction();

            //purchase order exists

            $purchase_order_exists = purchase_order::find($purchase_order_obj["id"]);

            if (is_null($purchase_order_exists)) {
                $purchase_order_id = purchase_order::create($purchase_order_obj)->id;
            } else {
                unset($purchase_order_obj["id"]);
                $purchase_order_id = purchase_order::create($purchase_order_obj)->id;
            }

            foreach ($selected_items as $selected_item) {

                /*$budgetObj = budget::where("budget_name", trim($selected_item["Budget"]))->first();

                if(is_null($budgetObj)){
                    $selected_item["budget_id"] =  budget::create(["budget_name" => $selected_item["Budget"],"allocation" => 0])->id;
                }*/

                unset($selected_item["id"]);
                $selected_item["po_id"] = $purchase_order_id;

                purchase_order_items::create($selected_item);
            }

            foreach ($approvers as $approver) {

                unset($approver["id"]);

                $approver["po_id"] = $purchase_order_id;

                purchase_order_current_approvers::create($approver);
            }

            foreach ($comments as $comment) {

                unset($comment["id"]);

                $comment["po_id"] = $purchase_order_id;

                po_comments::create($comment);
            }

            foreach ($po_files as $po_file) {

                unset($po_file["id"]);

                $po_file["po_id"] = $purchase_order_id;

                purchase_order_files::create($po_file);
            }

            foreach ($invoices as $invoice) {

                unset($invoice["id"]);

                $invoice["po_id"] = $purchase_order_id;

                po_invoices::create($invoice);
            }

            DB::commit();


            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollback();
            return returnFailureJson($e->getMessage());
        }
    }

    public function transferPurchaseOrder($purchase_order_id)
    {
        try {
            $purchase_order = purchase_order::find($purchase_order_id);
            $po_items = purchase_order_items::where("po_id", $purchase_order_id)->get();
            $po_approvers = purchase_order_current_approvers::where("po_id", $purchase_order_id)->get();
            $po_comments = po_comments::where("po_id", $purchase_order_id)->get();
            $po_files = purchase_order_files::where("po_id", $purchase_order_id)->get();
            $supplier = suppliers::find($purchase_order->supplier_id);
            $po_invoices = po_invoices::where("po_id", $purchase_order_id)->get();

            $po_arr = array();
            $po_arr["purchase_order"] = $purchase_order;
            $po_arr["items"] = $po_items;
            $po_arr["supplier"] = $supplier;
            $po_arr["approvers"] = $po_approvers;
            $po_arr["comments"] = $po_comments;
            $po_arr["po_files"] = $po_files;
            $po_arr["invoices"] = $po_invoices;

            setAdminConnection();

            $super_user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

            $po_arr["database"] = $super_user->current_database;

            setTenantConnection($super_user->current_database);

            restorePurchaseOrder($po_arr);

            return returnSuccessJson();
        } catch (\Exception $e) {
        }
    }

    public function getSalesOrdersPage()
    {
        setAdminConnection();

        $super_user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

        $current_company = DB::table("company")->where("database_name", $super_user->current_database)->first();

        $modules = Arr::flatten(Arr::pluck(DB::table("modules")->where("account_id", $current_company->account_id)->select("module")->get()->toArray(), "module"));

        setTenantConnection($super_user->current_database);
        return view("sales_order_details", compact("modules"));
    }


public function getSalesOrderDetails($id)
{
    $sales_order_arr = array();
    
    $sales_order_details = sales_orders::select(
            'sales_orders.*',
            'users.name as user_name',
            'customers.company_name as customer_company_name',
            'delivery_cost as delivery_cost',
            'payment_method as payment_method',
            'warehouses.name as warehouse_name'
        )
        ->leftJoin('users', 'sales_orders.user_id', '=', 'users.id')
        ->leftJoin('customers', 'sales_orders.customer_id', '=', 'customers.id')
        ->leftJoin('warehouses', 'sales_orders.warehouse_id', '=', 'warehouses.id')
        ->where('sales_orders.id', $id)
        ->first();

    if ($sales_order_details) {
        // Retrieve so_number along with other details
        $so_number = $sales_order_details->so_number;

        $sales_order_items = sales_order_items::select(
                'sales_order_items.*',
                'inventory_items.item_name',
                'inventory_items.product_code',
                'inventory_items.initial_cost',
                'taxes.name as tax_name',
                'taxes.value as tax_value',
                'inventory_items.pack_size',
                'sales_orders.kebs_checked'
            )
            ->leftJoin('inventory_items', 'sales_order_items.item_id', '=', 'inventory_items.id')
            ->leftJoin('taxes', 'sales_order_items.tax_id', '=', 'taxes.id')
            ->leftJoin('sales_orders', 'sales_order_items.so_id', '=', 'sales_orders.id')
            ->where('sales_order_items.so_id', $id)
            ->get();

        $total_gross = 0;
        $total_tax = 0;
        $total_net = 0;

        $items_arr = [];

        foreach ($sales_order_items as $item) {
            $gross = $item->unit_price * $item->qty;

            if ($sales_order_details->kebs_checked == 0) {
                $gross -= $gross * 0.002; // Subtract 0.2% from the gross if kebs_checked is 0
            }

            $tax = $gross * ($item->tax_value / 100);
            $net = $gross + $tax;

            $total_gross += round($gross, 2);
            $total_tax += round($tax, 2);
            $total_net += round($net, 2);

            $items_arr[] = [
                'id' => $item->id,
                'item_name' => $item->item_name,
                'item_id' => $item->item_id,
                'unit_price' => $item->unit_price,
                'unit_cost' => $item->unit_cost,
                'initial_cost' => $item->initial_cost,
                'product_code' => $item->product_code,
                'pack_size' => $item->pack_size,
                'qty' => $item->qty,
                'tax_name' => $item->tax_name,
                'tax_rate' => $item->tax_value,
                'gross' => $gross,
                'tax' => $tax,
                'net' => $net,
            ];
        }

        $approvers = sales_order_approvers::join('users', 'sales_order_approvers.user_id', '=', 'users.id')
            ->select('users.name as approver_name', 'sales_order_approvers.approval_status', 'sales_order_approvers.approval_order', 'sales_order_approvers.user_id')
            ->where('sales_order_approvers.so_id', $id)
            ->get();

        $approvers_with_alternates = [];

        foreach ($approvers as $approver) {
            // Get the alternate approver for the current approver
            $alternate_approver = DB::table('alternate_approvers')
                ->join('users', 'users.id', '=', 'alternate_approvers.alternate_approver_user_id')
                ->where('approval_workflow_approver_user_id', $approver->user_id)
                ->select('users.id', 'users.name', 'users.email')
                ->first();

            $approvers_with_alternates[] = [
                'approver' => $approver,
                'alternate_approver' => $alternate_approver
            ];
        }

        $comments = sales_order_comments::select(
                'so_comment',
                'users.name as user_name',
                'sales_order_comments.created_at'
            )
            ->leftJoin('users', 'sales_order_comments.user_id', '=', 'users.id')
            ->where('sales_order_comments.so_id', $id)
            ->get();

        $sales_order_arr['id'] = $sales_order_details->id;
        $sales_order_arr['user_name'] = $sales_order_details->user_name;
        $sales_order_arr['customer_company_name'] = $sales_order_details->customer_company_name;
        $sales_order_arr['warehouse_name'] = $sales_order_details->warehouse_name;
        $sales_order_arr['delivery_cost'] = $sales_order_details->delivery_cost;
        $sales_order_arr['payment_method'] = $sales_order_details->payment_method;
        $sales_order_arr['so_number'] = $so_number; // Include so_number in the response
        $sales_order_arr['items'] = $items_arr;
        $sales_order_arr['approvers'] = $approvers_with_alternates;
        $sales_order_arr['comments'] = $comments;
        $sales_order_arr['status'] = $sales_order_details->status; 
        $sales_order_arr['total_gross'] = $total_gross;
        $sales_order_arr['total_tax'] = $total_tax;
        $sales_order_arr['total_net'] = $total_net;
        $sales_order_arr['kebs_checked'] = $sales_order_details->kebs_checked;
        $sales_order_arr['created_at'] = $sales_order_details->created_at;
    }

    return response()->json($sales_order_arr);
}

    // public function getSalesOrderDetails($id){
    //     $sales_order_arr = array();
        
    //     $sales_order_details = sales_orders::select(
    //             'sales_orders.*',
    //             'users.name as user_name',
    //             'customers.company_name as customer_company_name',
    //             'delivery_cost as delivery_cost',
    //             'payment_method as payment_method',
    //             'warehouses.name as warehouse_name'
    //         )
    //         ->leftJoin('users', 'sales_orders.user_id', '=', 'users.id')
    //         ->leftJoin('customers', 'sales_orders.customer_id', '=', 'customers.id')
    //         ->leftJoin('warehouses', 'sales_orders.warehouse_id', '=', 'warehouses.id')
    //         ->where('sales_orders.id', $id)
    //         ->first();
    
    //     if ($sales_order_details) {
    //         // Retrieve so_number along with other details
    //         $so_number = $sales_order_details->so_number;
    
    //         $sales_order_items = sales_order_items::select(
    //                 'sales_order_items.*',
    //                 'inventory_items.item_name',
    //                 'inventory_items.product_code',
    //                 'inventory_items.initial_cost',
    //                 'taxes.name as tax_name',
    //                 'taxes.value as tax_value',
    //                 'inventory_items.pack_size',
    //                 'sales_orders.kebs_checked'
    //             )
    //             ->leftJoin('inventory_items', 'sales_order_items.item_id', '=', 'inventory_items.id')
    //             ->leftJoin('taxes', 'sales_order_items.tax_id', '=', 'taxes.id')
    //             ->leftJoin('sales_orders', 'sales_order_items.so_id', '=', 'sales_orders.id')
    //             ->where('sales_order_items.so_id', $id)
    //             ->get();
    
    //         $total_gross = 0;
    //         $total_tax = 0;
    //         $total_net = 0;
    
    //         $items_arr = [];
    
    //         foreach ($sales_order_items as $item) {
    //             $gross = $item->unit_price * $item->qty;

    //             if ($sales_order_details->kebs_checked == 0) {
    //                 $gross -= $gross * 0.002; // Subtract 0.2% from the gross if kebs_checked is 0
    //             }

    //             $tax = $gross * ($item->tax_value / 100);
    //             $net = $gross + $tax;
    //             $tax = $gross * ($item->tax_value / 100);
    //             $net = $gross + $tax;
    
    //             $total_gross += round($gross, 2);
    //             $total_tax += round($tax, 2);
    //             $total_net += round($net, 2);

                
    
    //             $items_arr[] = [
    //                 'id' => $item->id,
    //                 'item_name' => $item->item_name,
    //                 'item_id' => $item->item_id,
    //                 'unit_price' => $item->unit_price,
    //                 'unit_cost' => $item->unit_cost,
    //                 'initial_cost' => $item->initial_cost,
    //                 'product_code' => $item->product_code,
    //                 'pack_size' => $item->pack_size,
    //                 'qty' => $item->qty,
    //                 'tax_name' => $item->tax_name,
    //                 'tax_rate' => $item->tax_value,
    //                 'gross' => $gross,
    //                 'tax' => $tax,
    //                 'net' => $net,
    //             ];
    //         }
    
    //         $approvers = sales_order_approvers::join('users', 'sales_order_approvers.user_id', '=', 'users.id')
    //             ->select('users.name as approver_name', 'sales_order_approvers.approval_status', 'sales_order_approvers.approval_order')
    //             ->where('sales_order_approvers.so_id', $id)
    //             ->get();
    
    //         $comments = sales_order_comments::select(
    //                 'so_comment',
    //                 'users.name as user_name',
    //                 'sales_order_comments.created_at'
    //             )
    //             ->leftJoin('users', 'sales_order_comments.user_id', '=', 'users.id')
    //             ->where('sales_order_comments.so_id', $id)
    //             ->get();
    
    //         $sales_order_arr['id'] = $sales_order_details->id;
    //         $sales_order_arr['user_name'] = $sales_order_details->user_name;
    //         $sales_order_arr['customer_company_name'] = $sales_order_details->customer_company_name;
    //         $sales_order_arr['warehouse_name'] = $sales_order_details->warehouse_name;
    //         $sales_order_arr['delivery_cost'] = $sales_order_details->delivery_cost;
    //         $sales_order_arr['payment_method'] = $sales_order_details->payment_method;
    //         $sales_order_arr['so_number'] = $so_number; // Include so_number in the response
    //         $sales_order_arr['items'] = $items_arr;
    //         $sales_order_arr['approvers'] = $approvers;
    //         $sales_order_arr['comments'] = $comments;
    //         $sales_order_arr['status'] = $sales_order_details->status; 
    //         $sales_order_arr['total_gross'] = $total_gross;
    //         $sales_order_arr['total_tax'] = $total_tax;
    //         $sales_order_arr['total_net'] = $total_net;
    //         $sales_order_arr['kebs_checked'] = $sales_order_details->kebs_checked;
            
    //         $sales_order_arr['created_at'] = $sales_order_details->created_at;
    //     }
    
    //     return response()->json($sales_order_arr);
    // }

    // public function getStockTransferDetails($id){
    //     info('id');
    //     info($id);
    //     $stock_transfers_arr = array();
        
    //     $stock_transfer_details = stock_transfers::select(
    //             'stock_transfers.*',
    //             'users.name as user_name',
    //             // 'customers.company_name as customer_company_name',
    //             'stations.name as station_name',
    //             'delivery_cost as delivery_cost',
    //             'warehouses.name as warehouse_name'
    //         )
    //         ->leftJoin('users', 'stock_transfers.user_id', '=', 'users.id')
    //         // ->leftJoin('customers', 'stock_transfers.customer_id', '=', 'customers.id')
    //         ->leftJoin('stations', 'stock_transfers.station_id', '=', 'stations.id')
    //         ->leftJoin('warehouses', 'stock_transfers.warehouse_id', '=', 'warehouses.id')
    //         ->where('stock_transfers.id', $id)
    //         ->first();
    
    //     if ($stock_transfer_details) {
    //         // Retrieve so_number along with other details
    //         $transfer_number = $stock_transfer_details->transfer_number;
    
    //         $stock_transfer_items = stock_transfer_items::select(
    //             'stock_transfer_items.*',
    //             'inventory_items.item_name',
    //             'inventory_items.product_code',
    //             'inventory_items.initial_cost',
    //             'taxes.name as tax_name',
    //             'taxes.value as tax_value',
    //             'inventory_items.pack_size',
    //             'inventory_items.pieces',
    //             'unit_of_measures.name as uom_name'
    //         )
    //         ->leftJoin('inventory_items', 'stock_transfer_items.item_id', '=', 'inventory_items.id')
    //         ->leftJoin('taxes', 'stock_transfer_items.tax_id', '=', 'taxes.id')
    //         ->leftJoin('unit_of_measures', 'inventory_items.uom', '=', 'unit_of_measures.id')
    //         ->where('stock_transfer_items.transfer_id', $id)
    //         ->get();
    //         $total_gross = 0;
    //         $total_tax = 0;
    //         $total_net = 0;
    
    //         $items_arr = [];
    
    //         foreach ($stock_transfer_items as $item) {                
    //             $tax = round((($item->qty * $item->pieces) * ($item->tax_value / 100)), 2);
    //             $gross = round($item->gross_price - $tax, 2);
    //             $net = $gross;
    
    //             $total_gross += round($gross, 2);
    //             $total_tax += round($tax, 2);
    //             $total_net += round($net, 2);
    
    //             $items_arr[] = [
    //                 'id' => $item->id,
    //                 'item_name' => $item->item_name,
    //                 'item_id' => $item->item_id,
    //                 'unit_price' => $item->unit_price,
    //                 'unit_cost' => $item->unit_cost,
    //                 'initial_cost' => $item->initial_cost,
    //                 'product_code' => $item->product_code,
    //                 'pack_size' => $item->pack_size,
    //                 'pieces'=> $item->pieces,
    //                 'uom_name'=> $item->uom_name,
    //                 'qty' => $item->qty,
    //                 'tax_name' => $item->tax_name,
    //                 'tax_rate' => $item->tax_value,
    //                 'gross' => $gross,
    //                 'tax' => $tax,
    //                 'net' => $net,
    //             ];
    //         }
    
    //         $approvers = stock_transfer_approvers::join('users', 'stock_transfer_approvers.user_id', '=', 'users.id')
    //             ->select('users.name as approver_name', 'stock_transfer_approvers.approval_status', 'stock_transfer_approvers.approval_order')
    //             ->where('stock_transfer_approvers.transfer_id', $id)
    //             ->get();
    
    //         $comments = stock_transfer_comments::select(
    //                 'transfer_comment',
    //                 'users.name as user_name',
    //                 'stock_transfer_comments.created_at'
    //             )
    //             ->leftJoin('users', 'stock_transfer_comments.user_id', '=', 'users.id')
    //             ->where('stock_transfer_comments.transfer_id', $id)
    //             ->get();
    
    //         $stock_transfers_arr['id'] = $stock_transfer_details->id;
    //         $stock_transfers_arr['user_name'] = $stock_transfer_details->user_name;
    //         // $stock_transfers_arr['customer_company_name'] = $stock_transfer_details->customer_company_name;
    //         $stock_transfers_arr['station_name'] = $stock_transfer_details->station_name;
    //         $stock_transfers_arr['warehouse_name'] = $stock_transfer_details->warehouse_name;
    //         $stock_transfers_arr['delivery_cost'] = $stock_transfer_details->delivery_cost;
    //         $stock_transfers_arr['transfer_number'] = $transfer_number; // Include so_number in the response
    //         $stock_transfers_arr['items'] = $items_arr;
    //         $stock_transfers_arr['approvers'] = $approvers;
    //         $stock_transfers_arr['comments'] = $comments;
    //         $stock_transfers_arr['status'] = $stock_transfer_details->status; 
    //         $stock_transfers_arr['total_gross'] = $total_gross;
    //         $stock_transfers_arr['total_tax'] = $total_tax;
    //         $stock_transfers_arr['total_net'] = $total_net;
            
    //         $stock_transfers_arr['created_at'] = $stock_transfer_details->created_at;
    //     }
    
    //     return response()->json($stock_transfers_arr);
    // }





    public function getStockTransferDetails($id)
    {
        info('id');
        info($id);
        $stock_transfers_arr = array();
        
        $stock_transfer_details = stock_transfers::select(
                'stock_transfers.*',
                'users.name as user_name',
                // 'customers.company_name as customer_company_name',
                'stations.name as station_name',
                'delivery_cost as delivery_cost',
                'warehouses.name as warehouse_name'
            )
            ->leftJoin('users', 'stock_transfers.user_id', '=', 'users.id')
            // ->leftJoin('customers', 'stock_transfers.customer_id', '=', 'customers.id')
            ->leftJoin('stations', 'stock_transfers.station_id', '=', 'stations.id')
            ->leftJoin('warehouses', 'stock_transfers.warehouse_id', '=', 'warehouses.id')
            ->where('stock_transfers.id', $id)
            ->first();
    
        if ($stock_transfer_details) {
            // Retrieve so_number along with other details
            $transfer_number = $stock_transfer_details->transfer_number;
    
            $stock_transfer_items = stock_transfer_items::select(
                'stock_transfer_items.*',
                'inventory_items.item_name',
                'inventory_items.product_code',
                'inventory_items.initial_cost',
                'taxes.name as tax_name',
                'taxes.value as tax_value',
                'inventory_items.pack_size',
                'inventory_items.pieces',
                'unit_of_measures.name as uom_name'
            )
            ->leftJoin('inventory_items', 'stock_transfer_items.item_id', '=', 'inventory_items.id')
            ->leftJoin('taxes', 'stock_transfer_items.tax_id', '=', 'taxes.id')
            ->leftJoin('unit_of_measures', 'inventory_items.uom', '=', 'unit_of_measures.id')
            ->where('stock_transfer_items.transfer_id', $id)
            ->get();
            $total_gross = 0;
            $total_tax = 0;
            $total_net = 0;
    
            $items_arr = [];
    
            foreach ($stock_transfer_items as $item) {                
                $tax = round((($item->qty * $item->pieces) * ($item->tax_value / 100)), 2);
                $gross = round($item->gross_price - $tax, 2);
                $net = $gross;
    
                $total_gross += round($gross, 2);
                $total_tax += round($tax, 2);
                $total_net += round($net, 2);
    
                $items_arr[] = [
                    'id' => $item->id,
                    'item_name' => $item->item_name,
                    'item_id' => $item->item_id,
                    'unit_price' => $item->unit_price,
                    'unit_cost' => $item->unit_cost,
                    'initial_cost' => $item->initial_cost,
                    'product_code' => $item->product_code,
                    'pack_size' => $item->pack_size,
                    'pieces'=> $item->pieces,
                    'uom_name'=> $item->uom_name,
                    'qty' => $item->qty,
                    'tax_name' => $item->tax_name,
                    'tax_rate' => $item->tax_value,
                    'gross' => $gross,
                    'tax' => $tax,
                    'net' => $net,
                ];
            }
    
            $approvers = stock_transfer_approvers::join('users', 'stock_transfer_approvers.user_id', '=', 'users.id')
                ->select('users.name as approver_name', 'stock_transfer_approvers.approval_status', 'stock_transfer_approvers.approval_order', 'stock_transfer_approvers.user_id')
                ->where('stock_transfer_approvers.transfer_id', $id)
                ->get();
    
            $approvers_with_alternates = [];
    
            foreach ($approvers as $approver) {
                // Get the alternate approver for the current approver
                $alternate_approver = DB::table('alternate_approvers')
                    ->join('users', 'users.id', '=', 'alternate_approvers.alternate_approver_user_id')
                    ->where('approval_workflow_approver_user_id', $approver->user_id)
                    ->select('users.id', 'users.name', 'users.email')
                    ->first();
    
                $approvers_with_alternates[] = [
                    'approver' => $approver,
                    'alternate_approver' => $alternate_approver
                ];
            }
    
            $comments = stock_transfer_comments::select(
                    'transfer_comment',
                    'users.name as user_name',
                    'stock_transfer_comments.created_at'
                )
                ->leftJoin('users', 'stock_transfer_comments.user_id', '=', 'users.id')
                ->where('stock_transfer_comments.transfer_id', $id)
                ->get();
    
            $stock_transfers_arr['id'] = $stock_transfer_details->id;
            $stock_transfers_arr['user_name'] = $stock_transfer_details->user_name;
            // $stock_transfers_arr['customer_company_name'] = $stock_transfer_details->customer_company_name;
            $stock_transfers_arr['station_name'] = $stock_transfer_details->station_name;
            $stock_transfers_arr['warehouse_name'] = $stock_transfer_details->warehouse_name;
            $stock_transfers_arr['delivery_cost'] = $stock_transfer_details->delivery_cost;
            $stock_transfers_arr['transfer_number'] = $transfer_number; // Include so_number in the response
            $stock_transfers_arr['items'] = $items_arr;
            $stock_transfers_arr['approvers'] = $approvers_with_alternates;
            $stock_transfers_arr['comments'] = $comments;
            $stock_transfers_arr['status'] = $stock_transfer_details->status; 
            $stock_transfers_arr['total_gross'] = $total_gross;
            $stock_transfers_arr['total_tax'] = $total_tax;
            $stock_transfers_arr['total_net'] = $total_net;
            
            $stock_transfers_arr['created_at'] = $stock_transfer_details->created_at;
        }
    
        return response()->json($stock_transfers_arr);
    }


    public function cancelSalesOrder($so_id)
    {
        try {
            DB::beginTransaction();

            // Find the sales order by its ID
            $so = sales_orders::find($so_id);

            if (!$so) {
                throw new \Exception("Sales order not found");
            }

            // Update the status of the sales order
            $so->status = "cancelled";
            $so->save();

            // Create a comment for the cancellation
            $comment = "Sales Order cancelled by " . auth()->user()->name;
            $so_comments_obj = new sales_order_comments();
            $so_comments_obj->so_id = $so->id; // Use $so->id instead of $so_id->id
            $so_comments_obj->so_comment = $comment;
            $so_comments_obj->user_id = auth()->user()->id;
            $so_comments_obj->save();

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();
            return returnFailureJson($e->getMessage());
        }
    }

    public function cancelStockTransfer($transfer_id)
    {
        try {
            DB::beginTransaction();

            // Find the sales order by its ID
            $transfer = stock_transfers::find($transfer_id);

            if (!$transfer) {
                throw new \Exception("Stock transfer not found");
            }

            // Update the status of the sales order
            $transfer->status = "cancelled";
            $transfer->save();

            // Create a comment for the cancellation
            $comment = "Stock transfer cancelled by " . auth()->user()->name;
            $transfer_comments_obj = new stock_transfers();
            $transfer_comments_obj ->transfer_id = $transfer->id; // Use $so->id instead of $so_id->id
            $transfer_comments_obj ->transfer_comment = $comment;
            $transfer_comments_obj ->user_id = auth()->user()->id;
            $transfer_comments_obj ->save();

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();
            return returnFailureJson($e->getMessage());
        }
    }


    
    public function approveSalesOrder($so_id)
    {
        try {
            $user_id = auth()->user()->id;
    
            // Check if the user is a primary approver
            $user_can_approve = sales_order_approvers::where(["user_id" => $user_id, "so_id" => $so_id])->first();
            info('User Approval Check:', ['user_id' => $user_id, 'so_id' => $so_id, 'user_can_approve' => $user_can_approve]);
    
            $is_alternate = false;
            $main_approvers = [];
    
            // If the user is not a primary approver, check if they are an alternate approver
            if (is_null($user_can_approve)) {
                $alternate_approvers = DB::table('alternate_approvers')
                    ->join('sales_order_approvers', 'alternate_approvers.approval_workflow_approver_user_id', '=', 'sales_order_approvers.user_id')
                    ->where('alternate_approvers.alternate_approver_user_id', $user_id)
                    ->where('sales_order_approvers.so_id', $so_id)
                    ->select('sales_order_approvers.*')
                    ->get();
    
                if ($alternate_approvers->isNotEmpty()) {
                    $user_can_approve = $alternate_approvers->first();
                    $is_alternate = true;
                    foreach ($alternate_approvers as $approver) {
                        $main_approvers[] = User::find($approver->user_id);
                    }
                    info('Alternate Approval Check:', ['user_id' => $user_id, 'so_id' => $so_id, 'alternate_approvers' => $alternate_approvers]);
                }
            }
    
            if (!is_null($user_can_approve)) {
                // Check if approval_order is not null before using it in the query
                if (!is_null($user_can_approve->approval_order)) {
                    $pending_lower_order = sales_order_approvers::where('so_id', $so_id)
                        ->where('approval_order', '<', $user_can_approve->approval_order)
                        ->where('approval_status', '!=', 'approved')
                        ->first();
    
                    if ($pending_lower_order) {
                        throw new \Exception("There is an approver with a lower approval order who hasn't approved yet.");
                    }
                }
    
                DB::beginTransaction();
                if ($is_alternate) {
                    foreach ($main_approvers as $main_approver) {
                        sales_order_approvers::where(["so_id" => $so_id, "user_id" => $main_approver->id])
                            ->update(["approval_status" => "approved"]);
                    }
                } else {
                    sales_order_approvers::where(["so_id" => $so_id, "user_id" => $user_can_approve->user_id])
                        ->update(["approval_status" => "approved"]);
                }
    
                $sales_order = sales_orders::find($so_id);
    
                $comment = $is_alternate
                    ? "Sales order approved by " . auth()->user()->name . " on behalf of " . implode(", ", array_map(function ($approver) { return $approver->name; }, $main_approvers))
                    : "Sales order approved by " . auth()->user()->name;
    
                sales_order_comments::create([
                    "so_id" => $so_id,
                    "so_comment" => $comment,
                    "user_id" => $user_id
                ]);
    
                DB::commit();
    
                $expected_num_of_approvers = sales_order_approvers::where(["so_id" => $so_id])->count();
                $currently_approved = sales_order_approvers::where(["so_id" => $so_id, "approval_status" => "approved"])->count();
    
                $company_details = getCurrentCompanyDetails();
    
                if ($expected_num_of_approvers == $currently_approved) {
                    $so_number = $this->getSONumber();
    
                    $sales_order->status = "approved";
                    $sales_order->so_number = $so_number;
                    $sales_order->save();
    
                    $raisedBy = User::find($sales_order->from_user_id);
    
                    if ($raisedBy !== null) {
                        $message = "Hi " . $raisedBy->name . ", <br/> Your Sales order request has been approved.";
                    } else {
                        $message = "Hi there, <br/> Your Sales order request has been approved.";
                    }
                    $subject = "Sales order approved";
    
                    info('Approval Email Details:', ['raisedBy' => $raisedBy, 'message' => $message, 'subject' => $subject]);
    
                    //$this->sendsales_orderEmail($company_details->name, $so_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);
    
                } else {
                    $approver_with_the_least_limit = Arr::flatten(sales_order_approvers::join("users", "users.id", "sales_order_approvers.user_id")
                        ->select("user_id")
                        ->where(["so_id" => $so_id, "approval_status" => "pending"])
                        ->orderBy("approval_order", "asc")
                        ->limit(1)
                        ->get()
                        ->toArray());
                    info('Next Approver Details:', ['sales_order_id' => $so_id, 'approver_with_the_least_limit' => $approver_with_the_least_limit]);
    
                    foreach ($approver_with_the_least_limit as $approver) {
                        $user = User::find($approver);
                        $requested_by = User::find($sales_order->from_user_id);
    
                        if ($user !== null && $requested_by !== null) {
                            $message = "Hi " . $user->name . ", <br/> Please see below sales order from " . $requested_by->name;
                        } else {
                            $message = "Hi there, <br/> Please see below sales order details.";
                        }
    
                        $subject = "Sales order request from " . ($requested_by !== null ? $requested_by->name : "unknown");
    
                        $this->sendSalesOrderEmail($company_details->name, $so_id, $user, $company_details->database_name, $user->email, $message, $subject);
                    }
                }
    
                return returnSuccessJson();
            } else {
                DB::rollBack();
                throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
            }
        } catch (\Exception $e) {
            info($e);
            return returnFailureJson($e->getMessage());
        }
    }
    // public function approveSalesOrder($so_id)
    // {
    //     try {
    //         $user_can_approve = sales_order_approvers::where(["user_id" => auth()->user()->id, "so_id" => $so_id])->first();
    //         info('User Approval Check:', ['user_id' => auth()->user()->id, 'so_id' => $so_id, 'user_can_approve' => $user_can_approve]);

    //         if (!is_null($user_can_approve)) {

    //             $pending_lower_order = sales_order_approvers::where('so_id', $so_id)
    //             ->where('approval_order', '<', $user_can_approve->approval_order)
    //             ->where('approval_status', '!=', 'approved')
    //             ->first();

    //             if ($pending_lower_order) {
    //                 throw new \Exception("There is an approver with a lower approval order who hasn't approved yet.");
    //             }

    //             DB::beginTransaction();
    //             sales_order_approvers::where(["so_id" => $so_id, "user_id" => auth()->user()->id])
    //                 ->update(["approval_status" => "approved"]);

    //             $sales_order = sales_orders::find($so_id);

    //             $comment = "Sales order approved by " . auth()->user()->name;


    //             sales_order_comments::create([
    //                 "so_id" => $so_id,
    //                 "so_comment" => $comment,
    //                 "user_id" => auth()->user()->id
    //             ]);

    //             DB::commit();

    //             $expected_num_of_approvers = sales_order_approvers::where(["so_id" => $so_id])->count();
    //             $currently_approved = sales_order_approvers::where(["so_id" => $so_id, "approval_status" => "approved"])->count();

    //             $company_details = getCurrentCompanyDetails();

    //             if ($expected_num_of_approvers == $currently_approved) {
    //                 $so_number = $this->getSONumber();

    //                 $sales_order->status = "approved";
    //                 $sales_order->so_number = $so_number;
    //                 $sales_order->save();

    //                 $raisedBy = User::find($sales_order->from_user_id);

    //                 if ($raisedBy !== null) {
    //                     $message = "Hi " . $raisedBy->name . ", <br/> Your Sales order request has been approved.";
    //                 } else {
    //                     $message = "Hi there, <br/> Your Sales order request has been approved.";
    //                 }
    //                 $subject = "Sales order approved";

    //                 info('Approval Email Details:', ['raisedBy' => $raisedBy, 'message' => $message, 'subject' => $subject]);

    //                 //$this->sendsales_orderEmail($company_details->name, $so_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

    //             } else {
    //                 $approver_with_the_least_limit = Arr::flatten(sales_order_approvers::join("users", "users.id", "sales_order_approvers.user_id")->select("user_id")->where(["so_id" => $so_id, "approval_status" => "pending"])->orderBy("approval_order", "asc")->limit(1)->get()->toArray());
    //                 info('Next Approver Details:', ['sales_order_id' => $so_id, 'approver_with_the_least_limit' => $approver_with_the_least_limit]);

    //                 foreach ($approver_with_the_least_limit as $approver) {

    //                     $user = User::find($approver);

    //                     $requested_by = User::find($sales_order->from_user_id);

    //                     $message = "Hi " . $user->name . ", <br/> Please see below sales order from " . $requested_by->name;

    //                     $subject = "Sales order request from " . $requested_by->name;

    //                     $this->sendSalesOrderEmail($company_details->name, $so_id, $user, $company_details->database_name, $user->email, $message, $subject);


    //                 }
    //             }

    //             return returnSuccessJson();
    //         } else {
    //             DB::rollBack();
    //             throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
    //         }
    //     } catch (\Exception $e) {
    //         info($e);
    //         return returnFailureJson($e->getMessage());
    //     }
    // }

    // public function approveStockTransfer($transfer_id)
    // {
    //     try {
    //         info('transfer_id');
    //         info($transfer_id);
    //         $user_can_approve = stock_transfer_approvers::where(["user_id" => auth()->user()->id, "transfer_id" => $transfer_id])->first();
    //         info('User Approval Check:', ['user_id' => auth()->user()->id, 'transfer_id' => $transfer_id, 'user_can_approve' => $user_can_approve]);

    //         if (!is_null($user_can_approve)) {
    //             $pending_lower_order = stock_transfer_approvers::where('transfer_id', $transfer_id)
    //             ->where('approval_order', '<', $user_can_approve->approval_order)
    //             ->where('approval_status', '!=', 'approved')
    //             ->first();

    //             if ($pending_lower_order) {
    //                 throw new \Exception("There is an approver with a lower approval order who hasn't approved yet.");
    //             }

    //             DB::beginTransaction();
    //             stock_transfer_approvers::where(["transfer_id" => $transfer_id, "user_id" => auth()->user()->id])
    //                 ->update(["approval_status" => "approved"]);

    //             $stock_transfer = stock_transfers::find($transfer_id);
    //             info('stock_transfer');
    //             info($stock_transfer);

    //             $comment = "Stock transfer approved by " . auth()->user()->name;

    //             info('transfer id 2');
    //             info($transfer_id);

    //             $new_transfer_id = $transfer_id;
    //             stock_transfer_comments::create([
    //                 "transfer_id" => $new_transfer_id,
    //                 "transfer_comment" => $comment,
    //                 "user_id" => auth()->user()->id
    //             ]);

    //             DB::commit();

    //             $expected_num_of_approvers = stock_transfer_approvers::where(["transfer_id" => $transfer_id])->count();
    //             $currently_approved = stock_transfer_approvers::where(["transfer_id" => $transfer_id, "approval_status" => "approved"])->count();

    //             $company_details = getCurrentCompanyDetails();

    //             if ($expected_num_of_approvers == $currently_approved) {
    //                 $transfer_number = $this->getTransferNumber();

    //                 $stock_transfer->status = "approved";
    //                 $stock_transfer->transfer_number = $transfer_number;
    //                 $stock_transfer->save();

    //                 $raisedBy = User::find($stock_transfer->from_user_id);

    //                 if ($raisedBy !== null) {
    //                     $message = "Hi " . $raisedBy->name . ", <br/> Your Stock transfer request has been approved.";
    //                 } else {
    //                     $message = "Hi there, <br/> Your Sales order request has been approved.";
    //                 }
    //                 $subject = "Stock Transfer approved";

    //                 info('Approval Email Details:', ['raisedBy' => $raisedBy, 'message' => $message, 'subject' => $subject]);

    //                 //$this->sendsales_orderEmail($company_details->name, $so_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

    //             } else {
    //                 $approver_with_the_least_limit = Arr::flatten(stock_transfer_approvers::join("users", "users.id", "stock_transfer_approvers.user_id")->select("user_id")->where(["transfer_id" => $transfer_id, "approval_status" => "pending"])->orderBy("approval_order", "asc")->limit(1)->get()->toArray());
    //                 info('Next Approver Details:', ['stock_transfer_id' => $transfer_id, 'approver_with_the_least_limit' => $approver_with_the_least_limit]);

    //                 foreach ($approver_with_the_least_limit as $approver) {

    //                     $user = User::find($approver);

    //                     $requested_by = User::find($stock_transfer->from_user_id);

    //                     $message = "Hi " . $user->name . ", <br/> Please see below stock transfer from " . $requested_by->name;

    //                     $subject = "Stock transfer request from " . $requested_by->name;

    //                     //$this->sendSalesOrderEmail($company_details->name, $transfer_id, $user, $company_details->database_name, $user->email, $message, $subject);


    //                 }
    //             }

    //             return returnSuccessJson();
    //         } else {
    //             DB::rollBack();
    //             throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
    //         }
    //     } catch (\Exception $e) {
    //         info($e);
    //         return returnFailureJson($e->getMessage());
    //     }
    // }
    


public function approveStockTransfer($transfer_id)
{
    try {
        info('transfer_id');
        info($transfer_id);
        $user_id = auth()->user()->id;

        // Check if the user is a primary approver
        $user_can_approve = stock_transfer_approvers::where(["user_id" => $user_id, "transfer_id" => $transfer_id])->first();
        info('User Approval Check:', ['user_id' => $user_id, 'transfer_id' => $transfer_id, 'user_can_approve' => $user_can_approve]);

        $is_alternate = false;
        $main_approvers = [];

        // If the user is not a primary approver, check if they are an alternate approver
        if (is_null($user_can_approve)) {
            $alternate_approvers = DB::table('alternate_approvers')
                ->join('stock_transfer_approvers', 'alternate_approvers.approval_workflow_approver_user_id', '=', 'stock_transfer_approvers.user_id')
                ->where('alternate_approvers.alternate_approver_user_id', $user_id)
                ->where('stock_transfer_approvers.transfer_id', $transfer_id)
                ->select('stock_transfer_approvers.*')
                ->get();

            if ($alternate_approvers->isNotEmpty()) {
                $user_can_approve = $alternate_approvers->first();
                $is_alternate = true;
                foreach ($alternate_approvers as $approver) {
                    $main_approvers[] = User::find($approver->user_id);
                }
                info('Alternate Approval Check:', ['user_id' => $user_id, 'transfer_id' => $transfer_id, 'alternate_approvers' => $alternate_approvers]);
            }
        }

        if (!is_null($user_can_approve)) {
            // Check if approval_order is not null before using it in the query
            if (!is_null($user_can_approve->approval_order)) {
                $pending_lower_order = stock_transfer_approvers::where('transfer_id', $transfer_id)
                    ->where('approval_order', '<', $user_can_approve->approval_order)
                    ->where('approval_status', '!=', 'approved')
                    ->first();

                if ($pending_lower_order) {
                    throw new \Exception("There is an approver with a lower approval order who hasn't approved yet.");
                }
            }

            DB::beginTransaction();
            if ($is_alternate) {
                foreach ($main_approvers as $main_approver) {
                    stock_transfer_approvers::where(["transfer_id" => $transfer_id, "user_id" => $main_approver->id])
                        ->update(["approval_status" => "approved"]);
                }
            } else {
                stock_transfer_approvers::where(["transfer_id" => $transfer_id, "user_id" => $user_can_approve->user_id])
                    ->update(["approval_status" => "approved"]);
            }

            $stock_transfer = stock_transfers::find($transfer_id);
            info('stock_transfer');
            info($stock_transfer);

            $comment = $is_alternate
                ? "Stock transfer approved by " . auth()->user()->name . " on behalf of " . implode(", ", array_map(function ($approver) { return $approver->name; }, $main_approvers))
                : "Stock transfer approved by " . auth()->user()->name;

            info('transfer id 2');
            info($transfer_id);

            $new_transfer_id = $transfer_id;
            stock_transfer_comments::create([
                "transfer_id" => $new_transfer_id,
                "transfer_comment" => $comment,
                "user_id" => $user_id
            ]);

            DB::commit();

            $expected_num_of_approvers = stock_transfer_approvers::where(["transfer_id" => $transfer_id])->count();
            $currently_approved = stock_transfer_approvers::where(["transfer_id" => $transfer_id, "approval_status" => "approved"])->count();

            $company_details = getCurrentCompanyDetails();

            if ($expected_num_of_approvers == $currently_approved) {
                $transfer_number = $this->getTransferNumber();

                $stock_transfer->status = "approved";
                $stock_transfer->transfer_number = $transfer_number;
                $stock_transfer->save();

                $raisedBy = User::find($stock_transfer->from_user_id);

                if ($raisedBy !== null) {
                    $message = "Hi " . $raisedBy->name . ", <br/> Your Stock transfer request has been approved.";
                } else {
                    $message = "Hi there, <br/> Your Sales order request has been approved.";
                }
                $subject = "Stock Transfer approved";

                info('Approval Email Details:', ['raisedBy' => $raisedBy, 'message' => $message, 'subject' => $subject]);

                //$this->sendsales_orderEmail($company_details->name, $so_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

            } else {
                $approver_with_the_least_limit = Arr::flatten(stock_transfer_approvers::join("users", "users.id", "stock_transfer_approvers.user_id")
                    ->select("user_id")
                    ->where(["transfer_id" => $transfer_id, "approval_status" => "pending"])
                    ->orderBy("approval_order", "asc")
                    ->limit(1)
                    ->get()
                    ->toArray());
                info('Next Approver Details:', ['stock_transfer_id' => $transfer_id, 'approver_with_the_least_limit' => $approver_with_the_least_limit]);

                foreach ($approver_with_the_least_limit as $approver) {
                    $user = User::find($approver);
                    $requested_by = User::find($stock_transfer->from_user_id);

                    if ($user !== null && $requested_by !== null) {
                        $message = "Hi " . $user->name . ", <br/> Please see below stock transfer from " . $requested_by->name;
                    } else {
                        $message = "Hi there, <br/> Please see below stock transfer details.";
                    }

                    $subject = "Stock transfer request from " . ($requested_by !== null ? $requested_by->name : "unknown");

                    //$this->sendSalesOrderEmail($company_details->name, $transfer_id, $user, $company_details->database_name, $user->email, $message, $subject);
                }
            }

            return returnSuccessJson();
        } else {
            DB::rollBack();
            throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
        }
    } catch (\Exception $e) {
        info($e);
        return returnFailureJson($e->getMessage());
    }
}

    // public function rejectSalesOrder($so_id)
    // {
    //     try {
    //         $user_can_approve = sales_order_approvers::where(["user_id" => auth()->user()->id, "so_id" => $so_id])->first();
    //         info('User Approval Check:', ['user_id' => auth()->user()->id, 'so_id' => $so_id, 'user_can_approve' => $user_can_approve]);

    //         if (!is_null($user_can_approve)) {

    //             DB::beginTransaction();
    //             sales_order_approvers::where(["so_id" => $so_id, "user_id" => auth()->user()->id])
    //                 ->update(["approval_status" => "rejected"]);

    //             $sales_order = sales_orders::find($so_id);

    //             $comment = "Loading order rejected by " . auth()->user()->name. ' on ' . now()->format('Y-m-d H:i:s');;


    //             sales_order_comments::create([
    //                 "so_id" => $so_id,
    //                 "so_comment" => $comment,
    //                 "user_id" => auth()->user()->id
    //             ]);

    //             $company_details = getCurrentCompanyDetails();
                
    //             $sales_order->status = "rejected";
    //             $sales_order->save();

    //             DB::commit();

    //             $raisedBy = User::find($sales_order->from_user_id);

    //             if ($raisedBy !== null) {
    //                 $message = "Hi " . $raisedBy->name . ", <br/> Your Sales order request has been rejected.";
    //             } else {
    //                 $message = "Hi there, <br/> Your Sales order request has been rejected.";
    //             }
    //             $subject = "Sales order rejected";
                
    //             $this->sendSalesOrderEmail($company_details->name, $so_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);
    //             return returnSuccessJson();
    //         } else {
    //             DB::rollBack();
    //             throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
    //         }
    //     } catch (\Exception $e) {

    //         return returnFailureJson($e->getMessage());
    //     }
    // }




public function rejectSalesOrder($so_id)
{
    try {
        $user_id = auth()->user()->id;

        // Check if the user is a primary approver
        $user_can_approve = sales_order_approvers::where(["user_id" => $user_id, "so_id" => $so_id])->first();
        info('User Approval Check:', ['user_id' => $user_id, 'so_id' => $so_id, 'user_can_approve' => $user_can_approve]);

        $is_alternate = false;
        $main_approvers = [];

        // If the user is not a primary approver, check if they are an alternate approver
        if (is_null($user_can_approve)) {
            $alternate_approvers = DB::table('alternate_approvers')
                ->join('sales_order_approvers', 'alternate_approvers.approval_workflow_approver_user_id', '=', 'sales_order_approvers.user_id')
                ->where('alternate_approvers.alternate_approver_user_id', $user_id)
                ->where('sales_order_approvers.so_id', $so_id)
                ->select('sales_order_approvers.*')
                ->get();

            if ($alternate_approvers->isNotEmpty()) {
                $user_can_approve = $alternate_approvers->first();
                $is_alternate = true;
                foreach ($alternate_approvers as $approver) {
                    $main_approvers[] = User::find($approver->user_id);
                }
                info('Alternate Approval Check:', ['user_id' => $user_id, 'so_id' => $so_id, 'alternate_approvers' => $alternate_approvers]);
            }
        }

        if (!is_null($user_can_approve)) {
            DB::beginTransaction();
            if ($is_alternate) {
                foreach ($main_approvers as $main_approver) {
                    sales_order_approvers::where(["so_id" => $so_id, "user_id" => $main_approver->id])
                        ->update(["approval_status" => "rejected"]);
                }
            } else {
                sales_order_approvers::where(["so_id" => $so_id, "user_id" => $user_can_approve->user_id])
                    ->update(["approval_status" => "rejected"]);
            }

            $sales_order = sales_orders::find($so_id);

            $comment = $is_alternate
                ? "Sales order rejected by " . auth()->user()->name . " on behalf of " . implode(", ", array_map(function ($approver) { return $approver->name; }, $main_approvers)) . ' on ' . now()->format('Y-m-d H:i:s')
                : "Sales order rejected by " . auth()->user()->name . ' on ' . now()->format('Y-m-d H:i:s');

            sales_order_comments::create([
                "so_id" => $so_id,
                "so_comment" => $comment,
                "user_id" => $user_id
            ]);

            $company_details = getCurrentCompanyDetails();
            
            $sales_order->status = "rejected";
            $sales_order->save();

            DB::commit();

            $raisedBy = User::find($sales_order->from_user_id);

            if ($raisedBy !== null) {
                $message = "Hi " . $raisedBy->name . ", <br/> Your Sales order request has been rejected.";
            } else {
                $message = "Hi there, <br/> Your Sales order request has been rejected.";
            }
            $subject = "Sales order rejected";
            
            $this->sendSalesOrderEmail($company_details->name, $so_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);
            return returnSuccessJson();
        } else {
            DB::rollBack();
            throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
        }
    } catch (\Exception $e) {
        info($e);
        return returnFailureJson($e->getMessage());
    }
}
    // public function rejectStockTransfer($transfer_id)
    // {
    //     try {
    //         $user_can_approve = stock_transfer_approvers::where(["user_id" => auth()->user()->id, "transfer_id" => $transfer_id])->first();
    //         info('User Approval Check:', ['user_id' => auth()->user()->id, 'transfer_id' => $transfer_id, 'user_can_approve' => $user_can_approve]);

    //         if (!is_null($user_can_approve)) {

    //             DB::beginTransaction();
    //             stock_transfer_approvers::where(["transfer_id" => $transfer_id, "user_id" => auth()->user()->id])
    //                 ->update(["approval_status" => "rejected"]);

    //             $stock_transfer = stock_transfers::find($transfer_id);

    //             $comment = "Loading order rejected by " . auth()->user()->name. ' on ' . now()->format('Y-m-d H:i:s');;


    //             stock_transfer_comments::create([
    //                 "transfer_id" => $transfer_id,
    //                 "transfer_comment" => $comment,
    //                 "user_id" => auth()->user()->id
    //             ]);

    //             $company_details = getCurrentCompanyDetails();
                
    //             $stock_transfer->status = "rejected";
    //             $stock_transfer->save();

    //             DB::commit();

    //             $raisedBy = User::find($stock_transfer->from_user_id);

    //             if ($raisedBy !== null) {
    //                 $message = "Hi " . $raisedBy->name . ", <br/> Your Stock transfer request has been rejected.";
    //             } else {
    //                 $message = "Hi there, <br/> Your Stock transfer request has been rejected.";
    //             }
    //             $subject = "Stock transfer rejected";
                
    //             //$this->sendSalesOrderEmail($company_details->name, $so_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);
    //             return returnSuccessJson();
    //         } else {
    //             DB::rollBack();
    //             throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
    //         }
    //     } catch (\Exception $e) {

    //         return returnFailureJson($e->getMessage());
    //     }
    // }


    
    public function rejectStockTransfer($transfer_id)
    {
        try {
            $user_id = auth()->user()->id;
    
            // Check if the user is a primary approver
            $user_can_approve = stock_transfer_approvers::where(["user_id" => $user_id, "transfer_id" => $transfer_id])->first();
            info('User Approval Check:', ['user_id' => $user_id, 'transfer_id' => $transfer_id, 'user_can_approve' => $user_can_approve]);
    
            $is_alternate = false;
            $main_approvers = [];
    
            // If the user is not a primary approver, check if they are an alternate approver
            if (is_null($user_can_approve)) {
                $alternate_approvers = DB::table('alternate_approvers')
                    ->join('stock_transfer_approvers', 'alternate_approvers.approval_workflow_approver_user_id', '=', 'stock_transfer_approvers.user_id')
                    ->where('alternate_approvers.alternate_approver_user_id', $user_id)
                    ->where('stock_transfer_approvers.transfer_id', $transfer_id)
                    ->select('stock_transfer_approvers.*')
                    ->get();
    
                if ($alternate_approvers->isNotEmpty()) {
                    $user_can_approve = $alternate_approvers->first();
                    $is_alternate = true;
                    foreach ($alternate_approvers as $approver) {
                        $main_approvers[] = User::find($approver->user_id);
                    }
                    info('Alternate Approval Check:', ['user_id' => $user_id, 'transfer_id' => $transfer_id, 'alternate_approvers' => $alternate_approvers]);
                }
            }
    
            if (!is_null($user_can_approve)) {
                DB::beginTransaction();
                if ($is_alternate) {
                    foreach ($main_approvers as $main_approver) {
                        stock_transfer_approvers::where(["transfer_id" => $transfer_id, "user_id" => $main_approver->id])
                            ->update(["approval_status" => "rejected"]);
                    }
                } else {
                    stock_transfer_approvers::where(["transfer_id" => $transfer_id, "user_id" => $user_can_approve->user_id])
                        ->update(["approval_status" => "rejected"]);
                }
    
                $stock_transfer = stock_transfers::find($transfer_id);
    
                $comment = $is_alternate
                    ? "Stock transfer rejected by " . auth()->user()->name . " on behalf of " . implode(", ", array_map(function ($approver) { return $approver->name; }, $main_approvers)) . ' on ' . now()->format('Y-m-d H:i:s')
                    : "Stock transfer rejected by " . auth()->user()->name . ' on ' . now()->format('Y-m-d H:i:s');
    
                stock_transfer_comments::create([
                    "transfer_id" => $transfer_id,
                    "transfer_comment" => $comment,
                    "user_id" => $user_id
                ]);
    
                $company_details = getCurrentCompanyDetails();
                
                $stock_transfer->status = "rejected";
                $stock_transfer->save();
    
                DB::commit();
    
                $raisedBy = User::find($stock_transfer->from_user_id);
    
                if ($raisedBy !== null) {
                    $message = "Hi " . $raisedBy->name . ", <br/> Your Stock transfer request has been rejected.";
                } else {
                    $message = "Hi there, <br/> Your Stock transfer request has been rejected.";
                }
                $subject = "Stock transfer rejected";
                
                //$this->sendSalesOrderEmail($company_details->name, $transfer_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);
                return returnSuccessJson();
            } else {
                DB::rollBack();
                throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
            }
        } catch (\Exception $e) {
            info($e);
            return returnFailureJson($e->getMessage());
        }
    }


    public function sendSalesOrderEmail($companyName, $so_id, $approver, $current_database, $approverEmail, $message, $subject)
    {
        try {
            info('so_id');
            info($so_id);
            $sales_order = sales_orders::find($so_id);
            if (!$sales_order) {
                throw new \Exception('Sales order not found.');
            }
            
            info('Sales Order');
            info($sales_order);
            $customer = customers::find($sales_order->customer_id);
            if (!$customer) {
                throw new \Exception('Customer not found.');
            }

            info('customer');
            info($customer);
    
            $sales_order_items = sales_order_items::select(
                'sales_order_items.*',
                'inventory_items.item_name',
                'inventory_items.product_code',
                'inventory_items.initial_cost',
                'taxes.name as tax_name',
                'taxes.value as tax_value',
                'inventory_items.pack_size'
            )
            ->leftJoin('inventory_items', 'sales_order_items.item_id', '=', 'inventory_items.id')
            ->leftJoin('taxes', 'sales_order_items.tax_id', '=', 'taxes.id')
            ->where('sales_order_items.so_id', $so_id)
            ->get();

            info('items');
            info($sales_order_items);
    
            $sales_order_items_html = "";
            foreach ($sales_order_items as $item) {
                $sales_order_items_html .= '<tr>
                    <td align="left">' . htmlspecialchars($item->product_code) . '</td>
                    <td align="left">' . htmlspecialchars($item->product_name) . '</td>
                    <td align="left">' . htmlspecialchars($item->quantity) . '</td>
                    <td align="left">' . htmlspecialchars($item->unit_price) . '</td>
                    <td align="left">' . htmlspecialchars($item->total) . '</td>
                </tr>';
            }
    
            $email_message = '<!DOCTYPE html>
            <html>
            <head>
                <meta charset="utf-8">
                <meta http-equiv="x-ua-compatible" content="ie=edge">
                <title>' . htmlspecialchars($subject) . '</title>
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <style type="text/css">
                    /* Email styles go here */
                </style>
            </head>
            <body>
                <table border="0" cellpadding="10" cellspacing="0" width="100%">
                    <tr bgcolor="#596885">
                        <td align="center" style="color:#fff;font-size: 2em;font-weight: bolder;">
                            ' . htmlspecialchars($companyName) . '
                        </td>
                    </tr>
                    <tr>
                        <td>
                            ' . nl2br(htmlspecialchars($message)) . ', <br/>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b>Customer Name:</b> ' . htmlspecialchars($customer->company_name) . '
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b>Customer Account:</b> ' . htmlspecialchars($customer->acc_number) . '
                        </td>
                    </tr>
                    <!-- More details here -->
                    <tr>
                        <td align="left" bgcolor="#596885" style="color:#fff;">
                            Sales Order Items
                        </td>
                    </tr>
                    <tr>
                        <td align="center" bgcolor="#e9ecef">
                            <table border="1" cellpadding="5" cellspacing="0" width="100%">
                                <tr>
                                    <td align="left">Product Code</td>
                                    <td align="left">Product Name</td>
                                    <td align="left">Quantity</td>
                                    <td align="left">Unit Price</td>
                                    <td align="left">Total</td>
                                </tr>
                                ' . $sales_order_items_html . '
                            </table>
                        </td>
                    </tr>
                </table>
            </body>
            </html>';
    
            sendEmail($approverEmail, $email_message, $subject);
        } catch (\Exception $e) {
            // Log the exception
            info('error');
            info($e);
            error_log($e->getMessage());
        }
    }
    

//     public function sendSalesOrderEmail($companyName, $so_id, $approver, $current_database, $approverEmail, $message, $subject)
// {
//     try {
//         $sales_order = sales_orders::find($so_id);

//         $customer = customers::find($sales_order->customer_id);

//         $sales_order_items = sales_order_items::join("products", "products.id", "sales_order_items.product_id")
//             ->select("sales_order_items.*", "products.product_name", "products.product_code")
//             ->where("sales_order_id", $so_id)
//             ->get();

//         $sales_order_items_html = "";
//         foreach ($sales_order_items as $item) {
//             $sales_order_items_html .= '<tr>
//                 <td align="left">' . $item->product_code . '</td>
//                 <td align="left">' . $item->product_name . '</td>
//                 <td align="left">' . $item->quantity . '</td>
//                 <td align="left">' . $item->unit_price . '</td>
//                 <td align="left">' . $item->total . '</td>
//             </tr>';
//         }

//         $message = '<!DOCTYPE html>
//         <html>
//         <head>
//             <meta charset="utf-8">
//             <meta http-equiv="x-ua-compatible" content="ie=edge">
//             <title></title>
//             <meta name="viewport" content="width=device-width, initial-scale=1">
//             <style type="text/css">
//                 /* Email styles go here */
//             </style>
//         </head>
//         <body>
//             <table border="0" cellpadding="10" cellspacing="0" width="100%">
//                 <tr bgcolor="#596885">
//                     <td align="center" style="color:#fff;font-size: 2em;font-weight: bolder;">
//                         ' . $companyName . '
//                     </td>
//                 </tr>
//                 <tr>
//                     <td>
//                         ' . $message . ', <br/>
//                     </td>
//                 </tr>
//                 <tr>
//                     <td>
//                         <b>Customer Name:</b> ' . $customer->company_name . '
//                     </td>
//                 </tr>
//                 <tr>
//                     <td>
//                         <b>Customer Account:</b> ' . $customer->acc_number . '
//                     </td>
//                 </tr>
//                 <!-- More details here -->
//                 <tr>
//                     <td align="left" bgcolor="#596885" style="color:#fff;">
//                         Sales Order Items
//                     </td>
//                 </tr>
//                 <tr>
//                     <td align="center" bgcolor="#e9ecef">
//                         <table border="1" cellpadding="5" cellspacing="0" width="100%">
//                             <tr>
//                                 <td align="left">Product Code</td>
//                                 <td align="left">Product Name</td>
//                                 <td align="left">Quantity</td>
//                                 <td align="left">Unit Price</td>
//                                 <td align="left">Total</td>
//                             </tr>
//                             ' . $sales_order_items_html . '
//                         </table>
//                     </td>
//                 </tr>
//             </table>
//         </body>
//         </html>';

//         // Assuming sendEmail is a function to send emails
//         sendEmail($approverEmail, $message, $subject);
//     } catch (\Exception $e) {
//         // Handle any exceptions here
//     }
// }

public function stockTransferEdit(Request $request){
    info("Editing stock transfer");
    info($request);
    try {
        $transfer_id = $request->id; // Assuming the ID of the stock transfer to be edited is passed in the request

        $station_name = $request->station['station_name'];
        $warehouse_name = $request->warehouse['name'];
        $delivery_cost = doubleval($request->delivery_cost);
        info('Delivery cost');
        info($delivery_cost);

        DB::beginTransaction();

        // Find station ID
        $station_id = stations::where('name', $station_name)->value('id');

        // Find warehouse ID
        $warehouse_id = warehouses::where('name', $warehouse_name)->value('id');

        // Update stock transfer
        stock_transfers::where('id', $transfer_id)->update([
            "station_id" => $station_id,
            "delivery_cost" => $delivery_cost,
            "warehouse_id" => $warehouse_id,
        ]);

        // Delete existing stock transfer items

        stock_transfer_items::where('transfer_id', $transfer_id)->delete();

        // Create/update stock transfer items

        foreach ($request->items as $item) {
            stock_transfer_items::create([
                "item_id" => $item["item_id"],
                "unit_price" => $item["unit_price"],
                "unit_cost" => $item["unit_cost"],
                "gross_price" => $item["final_price"],
                "qty" => $item["qty"],
                "pieces"=> $item["number_of_pieces"],
                "transfer_id" => $transfer_id,
                "tax_id" => 1
            ]);
        }
        
        DB::commit();

        return returnSuccessJson();
    } catch (\Exception $e) {
        DB::rollBack();
        return returnFailureJson($e->getMessage());
    }
}

    
    
public function salesOrderEdit(Request $request)
{
    info("Editing sales order");
    info($request);
    try {
        $so_id = $request->id; // Assuming the ID of the sales order to be edited is passed in the request

        $customer_name = $request->customer['company_name'];
        $warehouse_name = $request->warehouse['name'];
        $kebs_checked = $request->kebs_checked;
        $delivery_cost = doubleval($request->delivery_cost);
        info('Delivery cost');
        info($delivery_cost);

        DB::beginTransaction();

        // Find customer ID
        $customer_id = customers::where('company_name', $customer_name)->value('id');

        // Find warehouse ID
        $warehouse_id = warehouses::where('name', $warehouse_name)->value('id');

        // Update sales order
        sales_orders::where('id', $so_id)->update([
            "customer_id" => $customer_id,
            "delivery_cost" => $delivery_cost,
            "warehouse_id" => $warehouse_id,
            "kebs_checked" => $kebs_checked,
        ]);

        // Delete existing sales order items
        sales_order_items::where('so_id', $so_id)->delete();

        // Create/update sales items
        foreach ($request->items as $item) {
            sales_order_items::create([
                "item_id" => $item["item_id"],
                "unit_price" => $item["unit_price"],
                "unit_cost" => $item["unit_cost"],
                "gross_price" => $item["final_price"],
                "qty" => $item["qty"],
                "so_id" => $so_id,
                "tax_id" => 1
            ]);
        }
        
        DB::commit();

        return returnSuccessJson();
    } catch (\Exception $e) {
        DB::rollBack();
        return returnFailureJson($e->getMessage());
    }
}

    public function saveSalesOrder(Request $request)
    {
        info("salesOrders");
        info($request->all());

        try {
            $customer_id = $request->customerId;
            $warehouse_id = $request->warehouseId;
            $kebs_checked = $request->kebs_checked;
            $delivery_cost = doubleval($request->delivery_cost);
            $payment_method = $request->payment_method;

            info('Payment Method');
            info($payment_method);
            info('Delivery Cost');
            info($delivery_cost);

            DB::beginTransaction();

            // Create sales order
            $salesOrder = sales_orders::create([
                "customer_id" => $customer_id,
                "delivery_cost" => $delivery_cost,
                "payment_method" => $payment_method,
                "warehouse_id" => $warehouse_id,
                "submitted_on" => Carbon::now()->toDateString(),
                "user_id" => auth()->user()->id,
                "status" => "pending",
                "kebs_checked" => $kebs_checked == 1 ? true : false
            ]);

            $so_id = $salesOrder->id;
            info("Sales order ID: $so_id");

            // Create sales items
            foreach ($request->items as $item) {
                sales_order_items::create([
                    "item_id" => $item["item_id"],
                    "unit_price" => $item["unit_price"],
                    "unit_cost" => $item["unit_cost"],
                    "gross_price" => $item["final_price"],
                    "qty" => $item["qty"],
                    "so_id" => $so_id,
                    "tax_id" => $item["tax_id"]
                ]);
            }

            // Get approvers (optional)
            $approvers = $this->getSalesOrderApprovers($payment_method);

            if (!empty($approvers)) {
                info('Sales order approvers found');
                info(json_encode($approvers));

                foreach ($approvers as $approver) {
                    sales_order_approvers::create([
                        "user_id" => $approver["user_id"],
                        "so_id" => $so_id,
                        "approval_order" => $approver["order"],
                        "approval_status" => "pending"
                    ]);
                }
            } else {
                info("No approvers found for payment method: $payment_method. Skipping approval setup.");
            }

            // Commit the transaction
            DB::commit();

            // Send emails only if approvers exist
            if (!empty($approvers)) {
                $company_details = getCurrentCompanyDetails();
                $companyName = $company_details->name;
                $current_database = $company_details->database_name;
                $subject = 'New Sales Order Pending Approval';

                foreach ($approvers as $approver) {
                    $user = DB::table('users')->where('id', $approver['user_id'])->first();

                    if ($user) {
                        $approverEmail = $user->email;
                        $approverName = $user->name;
                        $message = "Dear $approverName, a new sales order (ID: $so_id) is pending your approval.";

                        info('Sending Email to Approver...');
                        $this->sendSalesOrderEmail($companyName, $so_id, $approverName, $current_database, $approverEmail, $message, $subject);
                    }
                }
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();
            info('Error while saving sales order: ' . $e->getMessage());
            return returnFailureJson($e->getMessage());
        }
    }
    

    // public function saveSalesOrder(Request $request)
    // {
    //     info("salesOrders");
    //     info($request);
    //     try {
    //         $customer_id = $request->customerId;
    //         $warehouse_id = $request->warehouseId;
    //         $delivery_cost = doubleval($request->delivery_cost);
    //         info('delivery_cost');
    //         info($delivery_cost);


    //         DB::beginTransaction();

    //         //create sales order
    //         $so_id = sales_orders::create([
    //             "customer_id" => $customer_id,
    //             "delivery_cost" => $delivery_cost,
    //             "warehouse_id" => $warehouse_id,
    //             "submitted_on" => Carbon::now()->toDateString(),
    //             "user_id" => auth()->user()->id,
    //             "status" => "pending"
    //         ])->id;



    //         //create sales items
    //         foreach ($request->items as $item) {
    //             sales_order_items::create(
    //                 [
    //                     "item_id" => $item["item_id"],
    //                     "unit_price" => $item["unit_price"],
    //                     "unit_cost" => $item["unit_cost"],
    //                     "gross_price" => $item["final_price"],
    //                     "qty" => $item["qty"],
    //                     "so_id" => $so_id,
    //                     "tax_id" => $item["tax_id"]
    //                 ]
    //             );
    //         }


    //         //add approvers
    //         $approvers = $this->getSalesOrderApprovers();

    //         foreach ($approvers as $approver) {
    //             sales_order_approvers::create([
    //                 "user_id" => $approver["user_id"],
    //                 "so_id" => $so_id,
    //                 "approval_order" => $approver["order"],
    //                 "approval_status" => "pending"
    //             ]);

                
    //         }

    //         $approvers = $this->getSalesOrderApprovers();
    //         $company_details = getCurrentCompanyDetails();
    //         $companyName = $company_details->name;
    //         $current_database = $company_details->database_name;
    //         $subject = 'New Sales Order Pending Approval';
    
    //         foreach ($approvers as $approver) {
    //             $user = DB::table('users')->where('id', $approver['user_id'])->first();
            
    //             if ($user) {
    //                 $approverEmail = $user->email;
    //                 $approverName = $user->name;
    //                 $message = "Dear $approverName, a new sales order (ID: $so_id) is pending your approval.";
                    
    //                 info('Sending Email........');
    //                 // Send email to each approver
    //                 $this->sendSalesOrderEmail($companyName, $so_id, $approverName, $current_database, $approverEmail, $message, $subject);
    //             }
    //         }
            

    //         DB::commit();


            

    //         return returnSuccessJson();
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         info('Error while saving sales order: ' . $e->getMessage());
    //         return returnFailureJson($e->getMessage());
    //     }
    // }

    public function saveStockTransfer(Request $request)
    {
        info("stock transfer");
        info($request);
        try {
            // $customer_id = $request->customerId;
            $station_id = $request->stationId;
            info('Station id.......................................');
            info($station_id);
            $warehouse_id = $request->warehouseId;
            info('Warehouse id');
            info($warehouse_id);            
            $delivery_cost = doubleval($request->delivery_cost);
            info('delivery_cost');
            info($delivery_cost);


            DB::beginTransaction();

            //create sales order
            $transfer_id = stock_transfers::create([
                // "customer_id" => $customer_id,
                "station_id" => $station_id,
                "delivery_cost" => $delivery_cost,
                "warehouse_id" => $warehouse_id,
                "submitted_on" => Carbon::now()->toDateString(),
                "user_id" => auth()->user()->id,
                "status" => "pending"
            ])->id;



            //create sales items
            foreach ($request->items as $item) {
                stock_transfer_items::create(
                    [
                        "item_id" => $item["item_id"],
                        "unit_price" => $item["unit_price"],
                        "unit_cost" => $item["unit_cost"],
                        "pieces" => $item["number_of_pieces"],
                        "gross_price" => $item["final_price"],
                        "qty" => $item["qty"],
                        "transfer_id" => $transfer_id,
                        "tax_id" => $item["tax_id"]
                    ]
                );
            }


            //add approvers
            $approvers = $this->getStockTransferApprovers();

            foreach ($approvers as $approver) {
                stock_transfer_approvers::create([
                    "user_id" => $approver["user_id"],
                    "transfer_id" => $transfer_id,
                    "approval_order" => $approver["order"],
                    "approval_status" => "pending"
                ]);
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }



    public function getPurchaseOrderApprovers($department_id, $po_amount)
    {

        $approval_workflow = approval_workflows::where("workflow_name", "Purchase_orders")->first();

        $steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->get()->toArray();

        $i = 1;

        $approvers_arr = array();

        $existing_approvers = array();

        foreach ($steps as $step) {

            $departmental_approver_user_ids = Arr::flatten(approval_workflow_approver_departments::where(["step_id" => $step["id"], "department_id" => $department_id])->select("user_id")->get()->toArray());


            //get  approvers who can approve any
            // $departmental_approvers = approval_workflow_approvers::join("users", "users.id", "approval_workflow_approvers.user_id")->whereIn("user_id", $departmental_approver_user_ids)->where(["approval_workflow_step_id" => $step["id"], "threshold" => "any"])->select("name", "user_id")->get();


            // foreach ($departmental_approvers as $departmental_approver) {
            //     array_push($approvers_arr, array(
            //         "user_id" => $departmental_approver->user_id,
            //         "order" => $i
            //     )
            //     );

            //     $i++;
            // }

            // /*// get less than or equal approvers
            // $threshold_less_than_or_equal_approvers = approval_workflow_approvers::join("users","users.id","approval_workflow_approvers.user_id")->whereIn("user_id", $departmental_approver_user_ids)->where(["approval_workflow_step_id" =>  $step["id"], "threshold" => "less"])->where("threshold_minimum",">=",$po_amount)->select("name","user_id")->get();


            // foreach ($threshold_less_than_or_equal_approvers as $overall_approver){
            //     array_push($approvers_arr,array(
            //         "name" => $overall_approver->name,
            //         "user_id" => $overall_approver->user_id,
            //         "order" => $i
            //     ));

            //     $i++;
            // }

            // // get greater than or equal approvers
            // $threshold_less_than_or_equal_approvers = approval_workflow_approvers::join("users","users.id","approval_workflow_approvers.user_id")->whereIn("user_id", $departmental_approver_user_ids)->where(["approval_workflow_step_id" =>  $step["id"], "threshold" => "less"])->where("threshold_minimum",">=",$po_amount)->select("name","user_id")->get();


            // foreach ($threshold_less_than_or_equal_approvers as $overall_approver){
            //     array_push($approvers_arr,array(
            //         "name" => $overall_approver->name,
            //         "user_id" => $overall_approver->user_id,
            //         "order" => $i
            //     ));

            //     $i++;
            // }*/

            $departmental_approvers = approval_workflow_approvers::join("users", "users.id", "approval_workflow_approvers.user_id")
                ->whereIn("user_id", $departmental_approver_user_ids)
                ->where("approval_workflow_step_id", $step["id"])
                ->where(function ($query) use ($po_amount) {
                    $query->where(function ($query) use ($po_amount) {
                        $query->where([
                            ["threshold", "greater"],
                            ["threshold_minimum", "<=", $po_amount]
                        ])
                            ->orWhere([
                                ["threshold", "less"],
                                ["threshold_maximum", ">=", $po_amount]
                            ]);
                    })
                        ->orWhere("threshold", "any");
                })
                ->select("name", "user_id")
                ->get();

            foreach ($departmental_approvers as $departmental_approver) {
                array_push(
                    $approvers_arr,
                    array(
                        "user_id" => $departmental_approver->user_id,
                        "order" => $i++
                    )
                );
            }
        }




        return $approvers_arr;
    }

    public function getSalesOrderApprovers($payment_method)
    {

        $approval_workflow = approval_workflows::where("workflow_name", "Sales_orders")->first();

        $steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->get()->toArray();

        $i = 1;

        $approvers_arr = array();


        $loggedInUser = auth()->user();

        if ($loggedInUser->current_database == 'proc_be_energy_20210208082459' && $payment_method == 'cash') {
            foreach ($steps as $step) {

                //get  approvers who can approve any
                // $approvers = approval_workflow_approvers::join("users", "users.id", "approval_workflow_approvers.user_id")->where(["approval_workflow_step_id" => $step["id"], "threshold" => "any"])->select("name", "user_id")->get();
    
    
                // foreach ($approvers as $approver) {
                //     array_push(
                //         $approvers_arr,
                //         array(
                //             "user_id" => $approver->user_id,
                //             "order" => $i
                //         )
                //     );
    
                //     $i++;
                // }

                $approvers = approval_workflow_approvers::join("users", "users.id", "approval_workflow_approvers.user_id")
                    ->where(["approval_workflow_step_id" => $step["id"], "threshold" => "any"])
                    ->where("users.email", "!=", "ali.abdelghany@beenergy.co")
                    ->select("name", "user_id")
                    ->distinct()
                    ->get();

                foreach ($approvers as $approver) {
                    array_push(
                        $approvers_arr,
                        array(
                            "user_id" => $approver->user_id,
                            "order" => $i
                        )
                    );

                    $i++;
                }

                info('Sales Order Approvers');
                info($approvers);
                
            }
        } else {
            foreach ($steps as $step) {

                //get  approvers who can approve any
                $approvers = approval_workflow_approvers::join("users", "users.id", "approval_workflow_approvers.user_id")->where(["approval_workflow_step_id" => $step["id"], "threshold" => "any"])->select("name", "user_id")->get();
    
    
                foreach ($approvers as $approver) {
                    array_push(
                        $approvers_arr,
                        array(
                            "user_id" => $approver->user_id,
                            "order" => $i
                        )
                    );
    
                    $i++;
                }
            }
        }

        return $approvers_arr;
    }

    public function getApproversCurrentSalesOrder($so_id)
    {
        $approvers = sales_order_approvers::join("users", "users.id", "sales_order_approvers.user_id")->where("so_id", $so_id)->where("approval_status", "pending")->orderBy("approval_order", "asc")->get();

        return $approvers;
    }

    public function getStockTransferApprovers()
    {

        $approval_workflow = approval_workflows::where("workflow_name", "Stock_transfers")->first();

        $steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->get()->toArray();

        $i = 1;

        $approvers_arr = array();


        foreach ($steps as $step) {

            //get  approvers who can approve any
            $approvers = approval_workflow_approvers::join("users", "users.id", "approval_workflow_approvers.user_id")->where(["approval_workflow_step_id" => $step["id"], "threshold" => "any"])->select("name", "user_id")->get();


            foreach ($approvers as $approver) {
                array_push(
                    $approvers_arr,
                    array(
                        "user_id" => $approver->user_id,
                        "order" => $i
                    )
                );

                $i++;
            }
        }

        return $approvers_arr;
    }







    public function resendPOToApprover(Request $request)
    {

        try {

            $company_details = getCurrentCompanyDetails();
            $po_details = purchase_order::find($request->id);

            $mandatory_approvers = purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->where("po_id", $request->id)->where("approval_status", "pending")->where("approval_limit", 0)->groupBy("purchase_order_current_approvers.user_id")->get()->toArray();

            if (count($mandatory_approvers) > 0) {
                foreach ($mandatory_approvers as $mandatory_approver) {
                    $user = User::find($mandatory_approver["user_id"]);

                    $from_user = User::find($po_details->user_id);

                    $message = "Hi " . $user->name . ", <br/> Please see below purchase order from " . $from_user->name;

                    $subject = "Purchase request from " . $from_user->name;

                    $this->sendPurchaseOrderEmail($company_details->name, $request->id, $user, $company_details->database_name, $user->email, $message, $subject, true);
                }
            }


            if (count($mandatory_approvers) < 1) {
                $approvers = purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->where("po_id", $request->id)->where("approval_limit", ">", 0)->where("approval_status", "pending")->orderBy("approval_limit", "asc")->limit(1)->get()->toArray();


                if (count($approvers) > 0) {

                    foreach ($approvers as $approver) {

                        $user = User::find($approver["user_id"]);

                        $from_user = User::find($po_details->user_id);

                        $message = "Hi " . $user->name . ", <br/> Please see below purchase order from " . $from_user->name;

                        $subject = "Purchase request from " . auth()->user()->name;

                        $this->sendPurchaseOrderEmail($company_details->name, $request->id, $user, $company_details->database_name, $user->email, $message, $subject, true);
                    }

                    return returnSuccessJson();
                } else {
                    throw new \Exception("Approvers do not exist. Please contact your system's administrator.");
                }
            }
            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getPONumber()
    {

        $purchase_order_count = purchase_order_count::first();

        if (is_null($purchase_order_count)) {
            $last_po_generated = purchase_order::where("status", "approved")->count() + 1;
            purchase_order_count::create(array("current_po_number" => $last_po_generated));
        } else {
            $last_po_generated = $purchase_order_count->current_po_number + 1;

            $purchase_order_count->current_po_number = $last_po_generated;
            $purchase_order_count->save();
        }



        /* if ($last_po_generated != null) {
            $last_po_generated = $last_po_generated["id"];
        } else {
            $first_time_generated_po = true;
            $last_po_generated = 1;
        }*/

        $last_po_generated++;

        if ($last_po_generated < 10) {
            $last_po_generated = "00" . $last_po_generated;
        } elseif ($last_po_generated < 10) {
            $last_po_generated = intval($last_po_generated) + 1;
            $last_po_generated = "00" . $last_po_generated;
        } elseif ($last_po_generated < 100) {
            $last_po_generated = intval($last_po_generated) + 1;
            $last_po_generated = "0" . $last_po_generated;
        } elseif ($last_po_generated >= 100 && $last_po_generated <= 999) {
            $last_po_generated = intval($last_po_generated) + 1;
        }

        $company_settings = company_details::first();

        $po_number = "";

        if (!is_null($company_settings)) {
            $po_number = $company_settings->po_prefix;

            if ($company_settings->pref_suf == "prefix") {
                $po_number = $last_po_generated . "-" . $po_number;
            } else {
                $po_number = $po_number . "-" . $last_po_generated;
            }

            if ($company_settings->po_date == "yes") {
                $po_number = $po_number . "-" . Carbon::now()->format("Y-m-d");
            }
        }

        return $po_number;
    }

    public function addPoApprovers($approver, $purchase_order_id, $order = 0, $approve_automatically = false)
    {
        info("addPoApprovers");
        info($approver);

        $po_current_approvers_obj = new purchase_order_current_approvers();

        $po_current_approvers_obj->user_id = $approver;

        $po_current_approvers_obj->po_id = $purchase_order_id;

        if ($approve_automatically) {
            $po_current_approvers_obj->approval_status = "approved";
        }

        if ($order > 0) {
            $po_current_approvers_obj->approval_order = "$order";
        }


        $po_current_approvers_obj->save();
    }



    public function getPODetailsPage()
    {
        setAdminConnection();

        $super_user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

        $current_company = DB::table("company")->where("database_name", $super_user->current_database)->first();

        $modules = Arr::flatten(Arr::pluck(DB::table("modules")->where("account_id", $current_company->account_id)->select("module")->get()->toArray(), "module"));

        setTenantConnection($super_user->current_database);

        return view('purchase_order_details', compact("modules"));
    }



    public function duplicatePo($action, $po_id)
    {
        setAdminConnection();

        $super_user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

        $current_company = DB::table("company")->where("database_name", $super_user->current_database)->first();

        $modules = Arr::flatten(Arr::pluck(DB::table("modules")->where("account_id", $current_company->account_id)->select("module")->get()->toArray(), "module"));

        setTenantConnection($super_user->current_database);

        return view('edit_purchase_order', compact('modules'));
    }

    public function deleteDebit(Request $request)
    {
        try {
            po_debit::where("id", $request->id)->delete();

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }
    public function getPoDetails($po_id)
    {
        return response()->json($this->getPODetailsArr($po_id));
    }

    public function getPODetailsArr($po_id)
    {
        //$raised_by = User::find(auth()->user()->id);

        //get order details
        $purchase_order_arr = array();

        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        $purchase_order = purchase_order::where('purchase_orders.id', $po_id)
            ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
            ->join('users', 'users.id', '=', 'purchase_orders.user_id')
            ->leftJoin('irf_requests', 'purchase_orders.irf_id', 'irf_requests.id')
            ->select('po_number', 'irf_id', 'irf_no', 'purchase_orders.status', 'notes', 'submitted_on', 'full_filled_on', 'name', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id', 'suppliers.email_address as supplier_email', 'payment_status', 'delivery_status', 'supplier_id', 'purchase_orders.department_id', 'purchase_orders.additional_fields')
            ->first();

        $purchase_order_setting = purchase_order_settings::first();

        if (!is_null($purchase_order) > 0) {

            //check if user has approved

            $status = $purchase_order->status;


            if (in_array("Approver", $user_roles)) {
                $purchase_order_approved_by_current_approver = purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id, "approval_status" => "approved"])->count();

                if ($purchase_order_approved_by_current_approver > 0) {
                    $status = "approved";
                }
            }

            $purchase_order_arr["po_details"]["irf_id"] = $purchase_order->irf_id;
            $purchase_order_arr["po_details"]["irf_no"] = $purchase_order->irf_no;
            $purchase_order_arr["po_details"]["additional_fields"] = json_decode($purchase_order->additional_fields, true);
            $purchase_order_arr["po_details"]["po_number"] = $purchase_order->po_number;
            $purchase_order_arr["po_details"]["status"] = $status;
            $purchase_order_arr["po_details"]["notes"] = $purchase_order->notes;
            $purchase_order_arr["po_details"]["submitted_on"] = $purchase_order->submitted_on;
            $purchase_order_arr["po_details"]["full_filled_on"] = $purchase_order->full_filled_on;
            $purchase_order_arr["po_details"]["name"] = $purchase_order->name;
            $purchase_order_arr["po_details"]["supplier_name"] = $purchase_order->supplier_name;
            $purchase_order_arr["po_details"]["id"] = $purchase_order->id;
            $purchase_order_arr["po_details"]["user_id"] = $purchase_order->user_id;
            $purchase_order_arr["po_details"]["supplier_email"] = $purchase_order->supplier_email;
            $purchase_order_arr["po_details"]["payment_status"] = $purchase_order->payment_status;
            $purchase_order_arr["po_details"]["delivery_status"] = $purchase_order->delivery_status;
            $purchase_order_arr["po_details"]["supplier_id"] = $purchase_order->supplier_id;
            $purchase_order_arr["po_details"]["supplier"] = suppliers::find($purchase_order->supplier_id);
            $purchase_order_arr["po_details"]["department_id"] = $purchase_order->department_id;
            $purchase_order_arr["po_details"]["currency"] = $purchase_order->currency;
            $purchase_order_arr["inventory_items"] = irf_item_requests::join("inventory_items", "inventory_items.id", "irf_item_requests.inventory_item_id")->select("item_name", "inventory_items.id", "quantity_requested")->where("irf_request_id", $purchase_order->irf_id)->get();

            //$purchase_order_arr["po_details"] = $purchase_order;

            $purchase_order["supplier"] = suppliers::find($purchase_order->supplier_id);

            $purchase_order_arr["items"] = array();

            $po_items = purchase_order_items::where(['po_id' => $po_id])
                ->join("taxes", "taxes.id", "purchase_order_items.tax_id")
                ->join("budgets", "budgets.id", "purchase_order_items.budget_id")
                ->leftJoin("unit_of_measures", "purchase_order_items.uom_id", "unit_of_measures.id")
                ->select('unit_price', 'inventory_item_id', 'unit_of_measures.name as uom', 'qty', 'item_name', 'purchase_order_items.id', "budget_name", "taxes.name", "taxes.value", "qty_delivered", "budget_id", "tax_id")
                ->get();


            foreach ($po_items as $item) {

                $budget = DB::table("budgets")->where("id", $item->budget_id)->first();

                $tax = DB::table("taxes")->where("id", $item->tax_id)->first();

                $purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty ) AS purchase_order_total"))->where("budget_id", $budget->id)->first();

                $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("status", ["pending"])->first();

                $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("status", ["approved"])->first();

                $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("purchase_orders.payment_status", ["paid"])->first();

                $departments = department_budget::join("departments", "departments.id", "department_budgets.department_id")->select("department_name")->where(["budget_id" => $budget->id])->get()->toArray();

                $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
                $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
                $paid = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;


                array_push(
                    $purchase_order_arr["items"],
                    array(
                        'unit_price' => $item->unit_price,
                        'uom' => $item->uom,
                        'qty' => $item->qty,
                        'item_name' => $item->item_name,
                        'item_description' => $item->item_name,
                        "budget_name" => $item->budget_name,
                        "name" => $item->name,
                        "inventory_item_id" => $item->inventory_item_id,
                        "value" => $item->value,
                        "new_item" => "",
                        "warehouse_id" => 0,
                        "qty_delivered" => $item->qty_delivered,
                        "id" => $item->id,
                        "budget" => array(
                            "budget_name" => $budget->budget_name,
                            "cost_code" => $budget->cost_code,
                            "allocation" => $budget->allocation,
                            "used_percentage" => ($purchase_order_item_total->purchase_order_total / ($budget->allocation > 0 ? $budget->allocation : 1)) * 100,
                            "used" => $purchase_order_item_total->purchase_order_total,
                            "requested" => $requested,
                            "approved" => $approved,
                            "paid" => $paid,
                            "balance" => $budget->allocation - ($requested + $approved),
                            "start_date" => Carbon::parse($budget->start_date)->format('d M Y'),
                            "end_date" => Carbon::parse($budget->end_date)->format('d M Y'),
                            "departments" => $departments,
                            "budget_id" => $budget->id,

                        ),
                        "taxRate" => $tax
                    )
                );
            }

            $purchase_order_arr["taxes"] = po_taxes::where(['po_id' => $po_id])
                ->select('tax_value', 'tax_name')
                ->get();

            $po_comments = po_comments::where(["po_id" => $po_id])
                ->join('users', 'users.id', '=', 'po_comments.user_id')
                ->select('name', 'po_comment', 'po_comments.created_at', 'users.id', 'po_comments.id as po_comment_id')
                ->orderBy('po_comments.created_at', 'desc')
                ->get();

            $purchase_order_arr["po_comments"] = array();

            foreach ($po_comments as $po_comment) {
                $po_comments_files = po_comments_uploads::where("po_comment_id", $po_comment->po_comment_id)->get();

                array_push(
                    $purchase_order_arr["po_comments"],
                    array(
                        "name" => $po_comment->name,
                        "po_comment" => $po_comment->po_comment,
                        "created_at" => Carbon::parse($po_comment->created_at)->format("d M Y h:i A"),
                        "id" => $po_comment->id,
                        "files" => $po_comments_files
                    )
                );
            }

            if ($purchase_order_setting->use_po_templates == 'yes') {
                $purchase_order_arr["approvers"] = purchase_order_current_approvers::join('users', 'purchase_order_current_approvers.user_id', 'users.id')
                    ->leftJoin('user_roles', 'purchase_order_current_approvers.user_id', 'user_roles.user_id')
                    ->where(["purchase_order_current_approvers.po_id" => $po_id])
                    ->groupBy("users.id")
                    ->select("users.id", "name", "users.email", "users.phone_number", "users.approver", "approval_limit", "landing_page", "users.created_at", "users.updated_at", "users.deleted_at", "approval_status")
                    ->orderBy("approval_order", "asc")
                    ->get()
                    ->toArray();
            } else {
                $purchase_order_arr["approvers"] = purchase_order_current_approvers::join('users', 'purchase_order_current_approvers.user_id', 'users.id')
                    ->leftJoin('user_roles', 'purchase_order_current_approvers.user_id', 'user_roles.user_id')
                    ->where(["purchase_order_current_approvers.po_id" => $po_id])
                    ->groupBy("users.id")
                    ->select("users.id", "name", "users.email", "users.phone_number", "users.approver", "approval_limit", "landing_page", "users.created_at", "users.updated_at", "users.deleted_at", "approval_status")
                    ->orderBy("created_at", "asc")
                    ->get()
                    ->toArray();
            }

            $po_debits = po_debit::where(["po_id" => $po_id])->get();

            $purchase_order_arr["po_debits"] = array();

            foreach ($po_debits as $po_debit) {
                $po_files = po_payments_files::where("payment_id", $po_debit->id)->get();

                array_push(
                    $purchase_order_arr["po_debits"],
                    array(
                        "id" => $po_debit->id,
                        "invoice_id" => $po_debit->invoice_id,
                        "debit_amount" => $po_debit->debit_amount,
                        "date_of_debit" => $po_debit->date_of_debit,
                        "files" => $po_files
                    )
                );
            }


            $purchase_order_arr["po_files"] = purchase_order_files::where("po_id", $po_id)->get();

            $po_invoices = po_invoices::join("users", "users.id", "po_invoices.uploaded_by")->select("po_invoices.created_at", "invoice_num", "amount", "invoice_url", "status", "file_name", "po_invoices.id", "users.name", "po_invoices.name as invoiceTo")->where("po_id", $po_id)->get();

            $purchase_order_arr["invoices"] = array();

            foreach ($po_invoices as $po_invoice) {
                $amount_paid = po_debit::where("invoice_id", $po_invoice->id)->sum("debit_amount");

                array_push(
                    $purchase_order_arr["invoices"],
                    array(
                        "invoice_num" => $po_invoice->invoice_num,
                        "created" => $po_invoice->created_at,
                        "amount" => $po_invoice->amount,
                        "amount_paid" => $amount_paid,
                        "invoice_url" => $po_invoice->invoice_url,
                        "status" => $po_invoice->status,
                        "file_name" => $po_invoice->file_name,
                        "id" => $po_invoice->id,
                        "name" => $po_invoice->name,
                        "invoiceTo" => $po_invoice->invoiceTo
                    )
                );
            }




            $approver = purchase_order_current_approvers::where(["user_id" => auth()->user()->id, "po_id" => $po_id, "approval_status" => "pending"])->first();


            if (!is_null($approver)) {
                $purchase_order_arr["can_approve_po"] = true;
            } else {
                $purchase_order_arr["can_approve_po"] = false;
            }


            if (auth()->user()->id == $purchase_order->user_id) {
                $purchase_order_arr["raised_by_current_user"] = true;
            } else {
                $purchase_order_arr["raised_by_current_user"] = false;
            }

            $purchase_order_arr["total_paid"] = $this->getTotalAmountPaid($po_id);
            $purchase_order_arr["invoiced_amount"] = $this->getTotalInvoiceAmount($po_id);
            $purchase_order_arr["status_code"] = 200;

            $purchase_order_arr["file_names"] = array();


            return $purchase_order_arr;
        } else {
            return array("status_code" => 300, "message" => "NO data");
        }
    }

    public function postToQuickbooks($po_id)
    {
        $po_details = $this->getPODetailsArr($po_id);

        $additional_fields = json_decode($po_details["po_details"]["supplier"]["additional_fields"], true);


        $line_items = array();

        $total_paid = 0;

        foreach ($po_details["items"] as $item) {

            $inventory_item_obj = inventory_items::find($item["inventory_item_id"]);


            array_push(
                $line_items,
                array(
                    "Amount" => $item["unit_price"] * $item["qty"],
                    "DetailType" => "ItemBasedExpenseLineDetail",
                    "ItemBasedExpenseLineDetail" => array(
                        /*"CustomerRef" => array(
                                "value" => "3",
                                "name" => $po_details["po_details"]["supplier_name"]
                            ),*/
                        "BillableStatus" => "NotBillable",
                        "ItemRef" => array(
                            "value" => $inventory_item_obj->qb_vendor_id,
                            "name" => $item["item_name"]
                        ),
                        "UnitPrice" => $item["unit_price"],
                        "Qty" => $item["qty"],
                        "TaxCodeRef" => array(
                            "value" => "NON"
                        )
                    )
                )
            );

            $total_paid += $item["unit_price"] * $item["qty"];
        }



        $qb_po_array = array(
            "Line" => $line_items,

            "VendorRef" => array(
                "value" => $additional_fields["Quick_Books Vendor Id"],
                "name" => $po_details["po_details"]["supplier_name"]
            ),
            "APAccountRef" => array(
                "value" => "33",
                "name" => "Accounts Payable (A/P)"
            ),
            "TotalAmt" => $total_paid
        );



        $response = postToQB($qb_po_array);



        //return returnSuccessJson();
    }

    public function deleteInvoice(Request $request)
    {
        try {
            po_invoices::where("id", $request->id)->delete();

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson("An error occurred. Please try again later");
        }
    }

    public function getPurchaseOrdersReport(Request $request)
    {
        $from_date = $request->from_date;

        $to_date = $request->to_date;

        $status = $request->status;


        $purchase_orders_arr = array();

        $po_status = array("pending", "approved", "cancelled", "delivered");

        if ($status != "all") {
            $po_status = array($status);
        }

        if ($from_date == "no_date" && $to_date == "no_date" && $status == "all") {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'name', 'supplier_name', 'purchase_orders.id')
                ->get();
        } else {

            $from_date_arr = explode("/", $from_date);
            $to_date_arr = explode("/", $to_date);

            $from_date_formatted = $from_date_arr[2] . "-" . $from_date_arr[0] . "-" . $from_date_arr[1];
            $to_date_formatted = $to_date_arr[2] . "-" . $to_date_arr[0] . "-" . $to_date_arr[1];


            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'name', 'supplier_name', 'purchase_orders.id')
                ->where('submitted_on', '>=', $from_date_formatted)
                ->where('submitted_on', '<=', $to_date_formatted)
                ->whereIn('status', $po_status)
                ->get();
        }




        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $purchase_order_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->join('budgets', 'budgets.id', '=', 'purchase_order_items.budget_id')
                    ->select('currency', 'unit_price', 'qty')
                    ->get();



                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {


                        $currency = $purchase_order_item->currency;
                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;
                    }
                }

                //get tax value

                $taxes = po_taxes::where(["po_id" => $purchase_order->id])->get();

                $tax_sum = 0;

                if (count($taxes) > 0) {

                    foreach ($taxes as $tax) {
                        $tax_sum += ($tax->tax_value / 100) * $purchase_order_sum;
                    }
                }


                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "po_number" => $purchase_order->po_number,
                        "status" => $purchase_order->status,
                        "from" => $purchase_order->name,
                        "supplier_name" => $purchase_order->supplier_name,
                        "po_id" => $purchase_order->id,
                        "total" => $currency . " " . number_format($purchase_order_sum + $tax_sum),

                    )
                );
            }
        }

        return response()->json($purchase_orders_arr);
    }

    public function regeneratePoNumber(Request $request)
    {
        try {
            $po_number = $this->getPONumber();

            $purchase_order = purchase_order::find($request->id);
            $purchase_order->po_number = $po_number;
            $purchase_order->save();

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function purchaseOrderBulkApproval(Request $request)
    {
        try {
            $purchase_orders = $request->all();


            foreach ($purchase_orders as $purchase_order) {
                $response = $this->approvePurchaseOrder($purchase_order);

                if (!$response["success"]) {

                    return returnFailureJson($response["message"]);
                }
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }


    public function approvePoViaApprovalMatrix(Request $request)
    {

        $response = $this->approvePurchaseOrder($request->all());


        if ($response["success"]) {
            return returnSuccessJson();
        } else {
            return returnFailureJson($response["message"]);
        }
    }

    public function autoApprovePOs(Request $request)
    {
        try {
            foreach ($request->all() as $po) {
                $purchase_order = purchase_order::find($po["id"]);
                $purchase_order->status = "approved";
                $purchase_order->po_number = $this->getPONumber();
                $purchase_order->save();
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function updatePurchaseOrderDates()
    {
        try {
            $purchase_orders = purchase_order::whereBetween("submitted_on", ["2022-11-25", "2023-02-07"])->get();

            foreach ($purchase_orders as $purchase_order) {
                DB::table("purchase_orders")->where(["id" => $purchase_order->id])->update(["created_at" => Carbon::parse($purchase_order->submitted_on)->toDateTimeString()]);
            }
        } catch (\Exception $e) {
        }
    }

    public function poSystemApproval(Request $request)
    {
        try {

            setTenantConnection($request->database);
            $po_id = $request->poId; //decryptIt($request->poId);

            DB::beginTransaction();

            $purchaseOrder = purchase_order::find($po_id);
            $purchaseOrder->status = "approved";
            $purchaseOrder->po_number = $this->getPONumber();
            $purchaseOrder->save();

            //auto approve for
            $purchase_order_approvers = DB::table("purchase_order_current_approvers")->where("po_id", $po_id)->get();

            if (count($purchase_order_approvers) < 1) {
                throw new \Exception($po_id);
            }

            foreach ($purchase_order_approvers as $purchase_order_approver) {
                DB::table("purchase_order_current_approvers")->where("id", $purchase_order_approver->id)->update(["approval_status" => "approved"]);
            }

            DB::commit();
            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }



    // public function approvePurchaseOrder($purchase_order)
    // {
    //     $po_id = $purchase_order["id"];

    //     $user_can_approve = purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id])->count();

    //     if ($user_can_approve > 0) {
    //         try {

    //             $company_details = getCurrentCompanyDetails();
    //             DB::beginTransaction();

    //             $purchase_order = purchase_order::find($po_id);

    //             purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id])
    //                 ->update(["approval_status" => "approved", "ip_address" => request()->ip()]);

    //             $comment = "Purchase order approved by " . auth()->user()->name;

    //             $po_comments_obj = new po_comments();
    //             $po_comments_obj->po_id = $po_id;
    //             $po_comments_obj->po_comment = $comment;
    //             $po_comments_obj->user_id = auth()->user()->id;

    //             $po_comments_obj->save();

    //             //check if PO is fully approved
    //             $expected_num_of_approvers = purchase_order_current_approvers::where(["po_id" => $po_id])->count();
    //             $currently_approved = purchase_order_current_approvers::where(["po_id" => $po_id, "approval_status" => "approved"])->count();

    //             DB::commit();

    //             event(new PoApproved($purchase_order));

    //             $purchase_order_setting = purchase_order_settings::first();

    //             if ($expected_num_of_approvers == $currently_approved) {

    //                 $po_number = $this->getPONumber();

    //                 $purchase_order->status = "approved";
    //                 $purchase_order->po_number = $po_number;
    //                 $purchase_order->save();


    //                 $raisedBy = User::find($purchase_order->user_id);

    //                 $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been approved.";
    //                 $subject = "Purchase request approved";

    //                 $this->sendPurchaseOrderEmail($company_details->name, $po_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

    //                 if (!is_null($purchase_order_setting)) {

    //                     if ($purchase_order_setting->post_on_qb == "yes") {
    //                         $this->postToQuickbooks($po_id);
    //                     }
    //                 }
    //             } else {




    //                 if (!is_null($purchase_order_setting)) {

    //                     if ($purchase_order_setting->use_po_templates == 'yes') {
    //                         //$approver_with_the_least_limit = Arr::flatten(purchase_order_current_approvers::join("users","users.id", "purchase_order_current_approvers.user_id")->select("user_id")->where("po_id", $po_id)->where("approval_status", "pending")->orderBy("approval_order","asc")->limit(1)->get()->toArray());

    //                         $approver_with_the_least_limit = Arr::flatten(purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->select("user_id")->where(["po_id" => $po_id, "approval_status" => "pending"])->orderBy("approval_order", "asc")->limit(1)->get()->toArray());
    //                     } else {
    //                         $approver_with_the_least_limit = Arr::flatten(purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->where("po_id", $po_id)->where("approval_limit", ">", 0)->where("approval_status", "pending")->select("user_id")->orderBy("approval_limit", "asc")->limit(1)->get()->toArray());
    //                     }
    //                 } else {
    //                     $approver_with_the_least_limit = Arr::flatten(purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->where("po_id", $po_id)->where("approval_limit", ">", 0)->where("approval_status", "pending")->select("user_id")->orderBy("approval_limit", "asc")->limit(1)->get()->toArray());
    //                 }

    //                 $company_details = getCurrentCompanyDetails();

    //                 foreach ($approver_with_the_least_limit as $approver) {


    //                     $user = User::find($approver);

    //                     $requested_by = User::find($purchase_order->user_id);

    //                     $message = "Hi " . $user->name . ", <br/> Please see below purchase order from " . $requested_by->name;

    //                     $subject = "Purchase request from " . $requested_by->name;

    //                     $this->sendPurchaseOrderEmail($company_details->name, $po_id, $user, $company_details->database_name, $user->email, $message, $subject, true);


    //                     /*if($user->approval_limit >= $total_po_amount ){


    //                         break 1;

    //                     }
    //                     else{
    //                         $this->sendPurchaseOrderEmail($company_details->name, $purchase_order_id,$user,$company_details->database_name,  $user->email, $message, $subject, true);

    //                     }*/
    //                 }
    //             }





    //             return returnSuccess();
    //         } catch (\Exception $e) {

    //             DB::rollBack();

    //             return returnFailure($e->getMessage());
    //         }
    //     } else {

    //         return returnFailure("You have not been added as an approver. Kindly contact system admin.");
    //     }
    // }



public function approvePurchaseOrder($purchase_order)
{
    try {
        $po_id = $purchase_order["id"];
        $user_id = auth()->user()->id;

        // Check if the user is a primary approver
        $user_can_approve = purchase_order_current_approvers::where(["user_id" => $user_id, "po_id" => $po_id])->first();
        info('User can approve');
        info($user_can_approve);
        info('User Approval Check:', ['user_id' => $user_id, 'po_id' => $po_id, 'user_can_approve' => $user_can_approve]);

        $is_alternate = false;
        $main_approvers = [];

        // If the user is not a primary approver, check if they are an alternate approver
        if (is_null($user_can_approve)) {
            $alternate_approvers = DB::table('alternate_approvers')
                ->join('purchase_order_current_approvers', 'alternate_approvers.approval_workflow_approver_user_id', '=', 'purchase_order_current_approvers.user_id')
                ->where('alternate_approvers.alternate_approver_user_id', $user_id)
                ->where('purchase_order_current_approvers.po_id', $po_id)
                ->select('purchase_order_current_approvers.*')
                ->get();

            if ($alternate_approvers->isNotEmpty()) {
                $user_can_approve = $alternate_approvers->first();
                $is_alternate = true;
                foreach ($alternate_approvers as $approver) {
                    $main_approvers[] = User::find($approver->user_id);
                }
                info('Alternate Approval Check:', ['user_id' => $user_id, 'po_id' => $po_id, 'alternate_approvers' => $alternate_approvers]);
            } else {
                info('No alternate approvers found for user:', ['user_id' => $user_id, 'po_id' => $po_id]);
            }
        }

        if (!is_null($user_can_approve)) {
            // Check if approval_order is not null before using it in the query
            if (!is_null($user_can_approve->approval_order)) {
                $pending_lower_order = purchase_order_current_approvers::where('po_id', $po_id)
                    ->where('approval_order', '<', $user_can_approve->approval_order)
                    ->where('approval_status', '!=', 'approved')
                    ->first();

                if ($pending_lower_order) {
                    throw new \Exception("There is an approver with a lower approval order who hasn't approved yet.");
                }
            }

            DB::beginTransaction();
            if ($is_alternate) {
                foreach ($main_approvers as $main_approver) {
                    purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => $main_approver->id])
                        ->update(["approval_status" => "approved"]);
                }
            }

            // Update the approval status for the current user (whether main or alternate)
            purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => $user_can_approve->user_id])
                ->update(["approval_status" => "approved"]);

            $purchase_order = purchase_order::find($po_id);

            $comment = $is_alternate
                ? "Purchase order approved by " . auth()->user()->name . " on behalf of " . implode(", ", array_map(function ($approver) { return $approver->name; }, $main_approvers))
                : "Purchase order approved by " . auth()->user()->name;

            po_comments::create([
                "po_id" => $po_id,
                "po_comment" => $comment,
                "user_id" => $user_id
            ]);

            DB::commit();

            $expected_num_of_approvers = purchase_order_current_approvers::where(["po_id" => $po_id])->count();
            $currently_approved = purchase_order_current_approvers::where(["po_id" => $po_id, "approval_status" => "approved"])->count();

            $company_details = getCurrentCompanyDetails();
            $purchase_order_setting = purchase_order_settings::first();

            if ($expected_num_of_approvers == $currently_approved) {
                $po_number = $this->getPONumber();

                $purchase_order->status = "approved";
                $purchase_order->po_number = $po_number;
                $purchase_order->save();

                $raisedBy = User::find($purchase_order->user_id);

                if ($raisedBy !== null) {
                    $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been approved.";
                } else {
                    $message = "Hi there, <br/> Your purchase request has been approved.";
                }
                $subject = "Purchase request approved";

                info('Approval Email Details:', ['raisedBy' => $raisedBy, 'message' => $message, 'subject' => $subject]);

                $this->sendPurchaseOrderEmail($company_details->name, $po_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

                if (!is_null($purchase_order_setting) && $purchase_order_setting->post_on_qb == "yes") {
                    $this->postToQuickbooks($po_id);
                }
            } else {
                $approver_with_the_least_limit = Arr::flatten(purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")
                    ->select("user_id")
                    ->where(["po_id" => $po_id, "approval_status" => "pending"])
                    ->orderBy("approval_order", "asc")
                    ->limit(1)
                    ->get()
                    ->toArray());
                info('Next Approver Details:', ['purchase_order_id' => $po_id, 'approver_with_the_least_limit' => $approver_with_the_least_limit]);

                foreach ($approver_with_the_least_limit as $approver) {
                    $user = User::find($approver);
                    $requested_by = User::find($purchase_order->user_id);

                    if ($user !== null && $requested_by !== null) {
                        $message = "Hi " . $user->name . ", <br/> Please see below purchase order from " . $requested_by->name;
                    } else {
                        $message = "Hi there, <br/> Please see below purchase order details.";
                    }

                    $subject = "Purchase order request from " . ($requested_by !== null ? $requested_by->name : "unknown");

                    $this->sendPurchaseOrderEmail($company_details->name, $po_id, $user, $company_details->database_name, $user->email, $message, $subject);
                }
            }

            return returnSuccess();
        } else {
            info('User not added as approver:', ['user_id' => $user_id, 'po_id' => $po_id]);
            DB::rollBack();
            throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
        }
    } catch (\Exception $e) {
        info($e);
        return returnFailure($e->getMessage());
    }
}
     public function approvePoViaEmail($po_id, $user_id, $company_id)
    {

        $po_id = decryptIt($po_id);
        $userId = decryptIt($user_id);
        $company = decryptIt($company_id);

        if ($userId == auth()->user()->id) {
            setAdminConnection();



            $user = User::find($userId); //DB::table("users")->where("id", $userId)->first();

            if ($user != null) {

                Auth::login($user);

                switchCompany($company);



                //check if user can approve
                $user_can_approve = purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id])->count();

                if ($user_can_approve > 0) {
                    try {

                        //check if PO has been approved
                        $po_rejected = purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id, "approval_status" => "rejected"])->count();
                        $po_approved = purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id, "approval_status" => "approved"])->count();

                        if ($po_approved < 1 && $po_rejected < 1) {

                            $purchase_order = purchase_order::find($po_id);

                            $company_details = getCurrentCompanyDetails();

                            DB::beginTransaction();

                            purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id])
                                ->update(["approval_status" => "approved"]);

                            $comment = "Purchase order approved by " . auth()->user()->name;

                            $po_comments_obj = new po_comments();
                            $po_comments_obj->po_id = $po_id;
                            $po_comments_obj->po_comment = $comment;
                            $po_comments_obj->user_id = auth()->user()->id;

                            $po_comments_obj->save();

                            DB::commit();

                            event(new PoApproved($purchase_order));

                            //check if PO is fully approved
                            $expected_num_of_approvers = purchase_order_current_approvers::where(["po_id" => $po_id])->count();
                            $currently_approved = purchase_order_current_approvers::where(["po_id" => $po_id, "approval_status" => "approved"])->count();

                            if ($expected_num_of_approvers == $currently_approved) {

                                //generate PO
                                $po_number = $this->getPONumber();

                                $purchase_order->status = "approved";
                                $purchase_order->po_number = $po_number;
                                $purchase_order->save();

                                $raisedBy = User::find($purchase_order->user_id);

                                $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been approved.";
                                $subject = "Purchase request approved";

                                $this->sendPurchaseOrderEmail($company_details->name, $po_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);
                            } else {
                                $approver_with_the_least_limit = Arr::flatten(purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->where("po_id", $po_id)->where("approval_limit", ">", 0)->where("approval_status", "pending")->select("user_id")->orderBy("approval_limit", "asc")->limit(1)->get()->toArray());

                                $company_details = getCurrentCompanyDetails();

                                foreach ($approver_with_the_least_limit as $approver) {

                                    $user = User::find($approver);

                                    $requested_by = User::find($purchase_order->user_id);

                                    $message = "Hi " . $user->name . ", <br/> Please see below purchase order from " . $requested_by->name;

                                    $subject = "Purchase request from " . $requested_by->name;

                                    $this->sendPurchaseOrderEmail($company_details->name, $po_id, $user, $company_details->database_name, $user->email, $message, $subject, true);


                                    /*if($user->approval_limit >= $total_po_amount ){


                                            break 1;

                                        }
                                        else{
                                            $this->sendPurchaseOrderEmail($company_details->name, $purchase_order_id,$user,$company_details->database_name,  $user->email, $message, $subject, true);

                                        }*/
                                }
                            }



                            session()->flash("message", "Success! Purchase order approved.");
                            session()->flash("alert-class", "alert-success");


                            return redirect("/poDetails/" . $po_id);
                        } else {
                            throw new \Exception("Purchase order already approved");
                        }
                    } catch (\Exception $e) {

                        DB::rollBack();

                        session()->flash("message", $e->getMessage());
                        session()->flash("alert-class", "alert-danger");

                        return redirect("/poDetails/" . $po_id);
                    }
                } else {


                    session()->flash("message", "You have not been added as an approver. Kindly contact system admin.");
                    session()->flash("alert-class", "alert-danger");

                    return redirect("/poDetails/" . $po_id);
                }
            } else {
                return redirect()->route("login");
            }
        } else {
            return redirect()->route("login");
        }
    }

    public function getNextApprover($po_id)
    {

        try {

            $purchase_order_setting = purchase_order_settings::first();


            $next_approver = purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->select("name", "purchase_order_current_approvers.id", "user_id")->where(["po_id" => $po_id, "approval_status" => "pending"])->orderBy("approval_order", "asc")->first();


            return $next_approver;
            /*$approvers = Arr::flatten(purchase_order_current_approvers::where(["po_id" => $po_id])->select("user_id")->get()->pluck("user_id")->toArray());

            $approved = Arr::flatten(purchase_order_approval_list::where(["po_id" => $po_id, "action_type" => "approved"])->select("user_id")->get()->pluck("user_id")->toArray());


            $collection = collect($approvers);

            $not_approved = $collection->diff($approved)->toArray();

            if (count($not_approved) > 0) {
                $user_id = collect($not_approved)->first();

                return purchase_order_current_approvers::where(["user_id" => $user_id, "po_id" => $po_id])->get();
            } else {
                return array();
            }*/
        } catch (\Exception $e) {

            return null;
        }
    }

    public function approvePo(Request $request)
    {

        $po_id = $request->po_id;
        $additional_comments = $request->additional_comments;

        $today = Carbon::today();

        $user = User::find(auth()->user()->id);


        try {

            DB::beginTransaction();

            $finance_approval_count = po_approval_status::where(["p_id" => $po_id, "finance_approval" => "approved"])->count();
            $proc_approval_count = po_approval_status::where(["p_id" => $po_id, "proc_approval" => "approved"])->count();
            $operations_head_approval_count = po_approval_status::where(["p_id" => $po_id, "operations_head_approval" => "approved"])->count();


            if ($user->hasPermissionTo("Approve LPO Proc") && $proc_approval_count < 1) {


                po_approval_status::where(["p_id" => $po_id])->update(["proc_approval" => "approved", "proc_approval_date" => $today->format('Y-m-d')]);

                if ($additional_comments != "") {
                    $po_comments_obj = new po_comments();
                    $po_comments_obj->po_id = $po_id;
                    $po_comments_obj->po_comment = $additional_comments;
                    $po_comments_obj->user_id = auth()->user()->id;
                    $po_comments_obj->save();
                }
            } else if ($user->hasPermissionTo("Approve LPO FIN") && $finance_approval_count < 1) {

                $finance_approval_count = po_approval_status::where(["p_id" => $po_id, "finance_approval" => "approved"])->count();

                if ($finance_approval_count < 1) {
                    po_approval_status::where(["p_id" => $po_id])->update(["finance_approval" => "approved", "finance_approval_date" => $today->format('Y-m-d')]);

                    if ($additional_comments != "") {
                        $po_comments_obj = new po_comments();
                        $po_comments_obj->po_id = $po_id;
                        $po_comments_obj->po_comment = $additional_comments;
                        $po_comments_obj->user_id = auth()->user()->id;
                        $po_comments_obj->save();
                    }
                }
            } else if ($user->hasPermissionTo("Approve LPO OPS") && $operations_head_approval_count < 1) {


                po_approval_status::where(["p_id" => $po_id])->update(["operations_head_approval" => "approved", "operations_head_approval_date" => $today->format('Y-m-d')]);


                if ($additional_comments != "") {
                    $po_comments_obj = new po_comments();
                    $po_comments_obj->po_id = $po_id;
                    $po_comments_obj->po_comment = $additional_comments;
                    $po_comments_obj->user_id = auth()->user()->id;
                    $po_comments_obj->save();
                }


                //check all has been approved and update po

            } else {
                return back()->withErrors([
                    "message" => "Already approved."
                ]);
            }

            $all_approvals_done = po_approval_status::where(["operations_head_approval" => "approved", "finance_approval" => "approved", "proc_approval" => "approved", "p_id" => $po_id])->count();

            if ($all_approvals_done > 0) {
                //update po as approved

                $po = purchase_order::find($po_id);
                $po->status = "approved";
                $po->save();


                //credit po account
                $po_credit_obj = new po_credit();

                $po_credit_obj->po_id = $po_id;
                $po_credit_obj->credit_amount = $this->getPoAmount($po_id);
                $po_credit_obj->date_of_credit = $today->format('Y-m-d');

                $po_credit_obj->save();
            }


            DB::commit();

            session()->flash("message", "Success! Purchase Order approved.");

            return redirect("/poDetails/" . $po_id);
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->withErrors([
                "message" => $e->getMessage()
            ]);
        }
    }

    private function getPoAmount($po_id)
    {

        $total_tax = 0;


        $po_gross_total = purchase_order_items::where(["po_id" => $po_id])
            ->sum(DB::raw('qty * unit_price'));

        $po_items = purchase_order_items::where(["po_id" => $po_id])->get();

        if (count($po_items) > 0) {



            foreach ($po_items as $po_item) {
                $tax = taxes::find($po_item->tax_id);

                if ($tax->value > 0) {
                    $po_total = $po_item->qty * $po_item->unit_price;
                    $total_tax += ($tax->value / 100) * $po_total;
                }
            }
        }

        return $po_gross_total + $total_tax;
    }

    public function getTotalAmountPaid($po_id)
    {
        return po_debit::where("po_id", $po_id)->sum("debit_amount");
    }

    public function getTotalInvoiceAmount($po_id)
    {
        return po_invoices::where(["po_id" => $po_id])->sum("amount");
    }

    // private function getTotalPoAmountByBudget($budget_id)
    // {

    //     $sum = 0;
    //     $sum_pending = 0;

    //     $po_items = purchase_order_items::join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
    //         ->join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")
    //         ->select('qty', 'unit_price', 'value')
    //         // ->whereIn('purchase_orders.status', ["pending","approved"])
    //         ->whereIn('purchase_orders.status', ["approved"])
    //         ->where(["budget_id" => $budget_id])
    //         ->get();

    //     $po_items_where_pending = purchase_order_items::join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
    //         ->join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")
    //         ->select('qty', 'unit_price', 'value')
    //         // ->whereIn('purchase_orders.status', ["pending","approved"])
    //         ->whereIn('purchase_orders.status', ["pending"])
    //         ->where(["budget_id" => $budget_id])
    //         ->get();
    //     info('po_items_where_pending');
    //     info($po_items_where_pending);

    //     if (count($po_items_where_pending) > 0) {
    //         foreach ($po_items_where_pending as $po_item) {
    //             if ($po_item->value > 0) {
    //                 $sum_pending += ((100 + $po_item->value) / 100) * ($po_item->unit_price * $po_item->qty);
    //             } else {
    //                 $sum_pending += ($po_item->unit_price * $po_item->qty);
    //             }
    //         }
    //     }



    //     if (count($po_items) > 0) {

    //         foreach ($po_items as $po_item) {
    //             if ($po_item->value > 0) {
    //                 $sum += ((100 + $po_item->value) / 100) * ($po_item->unit_price * $po_item->qty);
    //             } else {
    //                 $sum += ($po_item->unit_price * $po_item->qty);
    //             }
    //         }
    //     }
    //     info('sum');
    //     info($sum);
    //     info('sum_pending');
    //     info($sum_pending);
    //     return $sum;
    // }

    private function getTotalPoAmountByBudget($budget_id)
    {
        $sum = 0;
        $sum_pending = 0;
           

        $po_items = purchase_order_items::join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
            ->join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
            ->select('purchase_order_items.qty', 'purchase_order_items.unit_price', 'taxes.value', 'purchase_orders.conversion_rate')
            ->whereIn('purchase_orders.status', ["approved"])
            ->where(["budget_id" => $budget_id])
            ->get();

        $po_items_where_pending = purchase_order_items::join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
            ->join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
            ->select('purchase_order_items.qty', 'purchase_order_items.unit_price', 'taxes.value', 'purchase_orders.conversion_rate')
            ->whereIn('purchase_orders.status', ["pending"])
            ->where(["budget_id" => $budget_id])
            ->get();


        info('po_items_where_pending');
        info($po_items_where_pending);

        if (count($po_items) > 0) {
            foreach ($po_items as $po_item) {
                $taxMultiplier = $po_item->value > 0 ? (100 + $po_item->value) / 100 : 1;
                $sum += $taxMultiplier * $po_item->unit_price * $po_item->qty * $po_item->conversion_rate;
            }
        }

        if (count($po_items_where_pending) > 0) {
            foreach ($po_items_where_pending as $po_item) {
                if ($po_item->value > 0) {
                    $sum_pending += ((100 + $po_item->value) / 100) * ($po_item->unit_price * $po_item->qty);
                } else {
                    $sum_pending += ($po_item->unit_price * $po_item->qty);
                }
            }
        }


        info('sum');
        info($sum);
        info('sum_pending');
        info($sum_pending);
        return $sum;
    }


    public function downLoadOrderNote($po_id)
    {
        $purchase_order_arr = array();

        $purchase_order_arr["pdf_settings"] = pdf_settings::first();

        $purchase_order = purchase_order::where('purchase_orders.id', $po_id)
            ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
            ->join('users', 'users.id', 'purchase_orders.user_id')
            ->select('po_number', 'notes', 'submitted_on', 'full_filled_on', 'supplier_name', 'suppliers.phone_number', 'currency', 'users.name as created_by', 'users.phone_number', 'status')
            ->first();

        if (!is_null($purchase_order)) {

            $purchase_order_arr["po_details"] = $purchase_order;

            $purchase_order_arr["items"] = DB::table('purchase_order_items')
                ->leftJoin("taxes", "purchase_order_items.tax_id", "taxes.id")
                ->where(['purchase_order_items.po_id' => $po_id])
                ->select('unit_price', 'qty', 'item_name', 'value')
                ->get();
            info('$purchase_order_arr');
            info($purchase_order_arr);

            $purchase_order_arr["po_approvers"] = implode(" , ", Arr::flatten(purchase_order_current_approvers::join("users", "purchase_order_current_approvers.user_id", "users.id")->where("po_id", $po_id)->distinct("purchase_order_current_approvers.user_id")->select("name")->get()->toArray()));

            $company_details = company_details::first();

            if (!is_null($company_details)) {
                $purchase_order_arr["purchase"] = $company_details->company_name;




                if (trim($company_details->company_logo) != "") {
                    $purchase_order_arr["logo"] = public_path() . "" . str_replace("http://app.procinvent.co.ke", "", str_replace("http://procure.ke", "", str_replace(url('/') . "/logo/", "/logo/", $company_details->company_logo)));
                } else {
                    $purchase_order_arr["logo"] = "";
                }
            } else {
                $purchase_order_arr["purchase"] = "";
                $purchase_order_arr["logo"] = "";
            }




            $company_details = company_details::first();



            if (trim($company_details->company_name) == "Procure Test") {
                $purchase_order_arr["signature"] = public_path() . "/signature_tierdata.jpg";
                $purchase_order_arr["stamp"] = public_path() . "/stamp_tierdata.jpg";
            } else {
                $purchase_order_arr["signature"] = "";
                $purchase_order_arr["stamp"] = "";
            }

            $purchase_order_arr["company_details"] = $company_details;
            info('$purchase_order_arr2.....');
            info($purchase_order_arr);



            $pdf = PDF::loadView('purchase_order_download', compact('purchase_order_arr'));

            //return PDF::loadView('purchase_order_download', compact('purchase_order_arr','company_details'))->save("purchase_order_downloads/".$purchase_order_arr["po_details"][0]->po_number.'-purchase_order.pdf')->download($purchase_order_arr["po_details"][0]->po_number.'-purchase_order.pdf');

            return $pdf->download($purchase_order_arr["po_details"]->po_number . '-' . $company_details->company_name . '-purchase_order.pdf');
        }
    }


    public function sendEmailToSupplier(Request $request)
    {

        try {
            $purchase_order_arr = array();

            $purchase_order = purchase_order::where('purchase_orders.id', $request->id)
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->join('users', 'users.id', 'purchase_orders.user_id')
                ->select('po_number', 'notes', 'submitted_on', 'full_filled_on', 'supplier_name', 'suppliers.phone_number', 'currency', 'users.name as created_by', 'users.phone_number')
                ->first();

            if (!is_null($purchase_order)) {


                $purchase_order_arr["po_details"] = $purchase_order;

                $purchase_order_arr["items"] = DB::table('purchase_order_items')
                    ->leftJoin("taxes", "purchase_order_items.tax_id", "taxes.id")
                    ->where(['purchase_order_items.po_id' => $request->id])
                    ->select('unit_price', 'qty', 'item_name', 'value')
                    ->get();

                $purchase_order_arr["po_approvers"] = implode(" , ", Arr::flatten(purchase_order_current_approvers::join("users", "purchase_order_current_approvers.user_id", "users.id")->where("po_id", $request->id)->select("name")->get()->toArray()));

                $company_details = company_details::first();

                if (!is_null($company_details)) {
                    $purchase_order_arr["purchase"] = $company_details->company_name;
                    $purchase_order_arr["logo"] = public_path() . "" . str_replace(url('/') . "/logo/", "/logo/", $company_details->company_logo);
                } else {
                    $purchase_order_arr["purchase"] = "";
                    $purchase_order_arr["logo"] = "";
                }



                $path = public_path("/purchase_order_downloads/") . str_replace("/", "-", $purchase_order_arr["po_details"]->po_number) . '-purchase_order.pdf';

                PDF::loadView('purchase_order_download', compact('purchase_order_arr', 'company_details'))->save($path);

                $mailAttachments = array();

                array_push(
                    $mailAttachments,
                    array(
                        "file_name" => $purchase_order_arr["po_details"]->po_number,
                        "path" => $path

                    )
                );

                $message = "Hello, <br/> Please see attached purchase order from " . auth()->user()->email;

                $to_email = $request->supplier_email;

                $subject = "Purchase Order";

                sendEmailWithAttachment($to_email, $message, $subject, $mailAttachments);

                return returnSuccessJson();
            } else {
                throw new \Exception("Purchase order does not exist");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function receiveInventory(Request $request)
    {
        $po_id = $request->po_id;
        $po_items = $request->po_items;
        $full_fillment_date = $request->fullfillment_date;
        $additional_comments = $request->comments;

        try {

            DB::beginTransaction();

            $goods_received = new goods_received();
            $goods_received->po_id = $po_id;
            $goods_received->comments = $additional_comments;
            $goods_received->save();

            foreach ($po_items as $po_item) {

                if ($po_item["new_item"] == "yes") {
                    //create new item
                    $inventory_item_obj = new InventoryController();
                    $inventory_item_obj->createInventoryItem($po_item["item_name"], $po_item["qty_delivered"], 0, $po_item["warehouse_id"], $po_item["item_name"], 0, [], "no", $po_item["uom"], "N/A", 0);
                } else {
                    $inventory_item_obj = inventory_items::find($po_item["id"]);
                    $inventory_item_obj->available_balance = $inventory_item_obj->available_balance + $po_item["qty_delivered"];
                    $inventory_item_obj->save();
                }
                /* $purchase_order_item_obj = purchase_order_items::find($po_item["id"]);

                 $purchase_order_item_obj->qty_delivered = $po_item["qty_delivered"];
                 $purchase_order_item_obj->date_delivered = $full_fillment_date;

                 $purchase_order_item_obj->save();*/

                //$irf_item_obj = irf_item_requests::where("inventory_item_id")


            }

            $po_obj = purchase_order::find($po_id);

            $po_obj->delivery_status = "delivered";
            $po_obj->full_filled_on = $full_fillment_date;
            $po_obj->save();

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollback();

            return returnFailureJson($e->getMessage());
        }
    }

    public function receiveGoods(Request $request)
    {
        $po_id = $request->po_id;
        $po_items = $request->po_items;
        $full_fillment_date = $request->fullfillment_date;
        $additional_comments = $request->comments;

        try {

            DB::beginTransaction();

            $goods_received = new goods_received();
            $goods_received->po_id = $po_id;
            $goods_received->comments = $additional_comments;
            $goods_received->save();

            foreach ($po_items as $po_item) {
                /* $purchase_order_item_obj = purchase_order_items::find($po_item["id"]);

                $purchase_order_item_obj->qty_delivered = $po_item["qty_delivered"];
                $purchase_order_item_obj->date_delivered = $full_fillment_date;

                $purchase_order_item_obj->save();*/

                //$irf_item_obj = irf_item_requests::where("inventory_item_id")

                $inventory_item_obj = inventory_items::find($po_item["id"]);
                $inventory_item_obj->available_balance = $inventory_item_obj->available_balance + $po_item["qty_delivered"];
                $inventory_item_obj->save();
            }

            $po_obj = purchase_order::find($po_id);

            $po_obj->delivery_status = "delivered";
            $po_obj->full_filled_on = $full_fillment_date;
            $po_obj->save();

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollback();

            return returnFailureJson($e->getMessage());
        }
    }

    public function uploadInvoice(Request $request)
    {
        try {


            po_invoices::create(
                array(
                    "invoice_num" => $request->invoice_num,
                    "name" => $request->name,
                    "amount" => $request->amount,
                    "invoice_url" => $request->fileUrl,
                    "file_name" => $request->fileName,
                    "po_id" => $request->po_id,
                    "uploaded_by" => auth()->user()->id,
                    "status" => "Pending"
                )
            );

            //get email to approve notification
            $purchase_order_settings = purchase_order_settings::first();

            if ($purchase_order_settings != null) {

                $user = User::find($purchase_order_settings->payment_approver_id);

                if ($user != null) {
                    //draft message

                    $company_details = getCurrentCompanyDetails();

                    $email_message = 'Dear ' . $user->name . '<br/> A new invoice has been uploaded by <strong>' . auth()->user()->name . ' </strong> for your approval. <br/> Click  <a style="text-decoration: underline;font-weight: bolder;" href="' . url("/") . '/viewInvoice/' . $request->po_id . '/' . $company_details->id . '">here</a> to view.';

                    sendEmail($user->email, $email_message, "Invoice upload approval");
                }
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson("An error occurred. Please try again later");
        }
    }

    public function viewInvoice($po_id, $company_id)
    {
        setAdminConnection();


        $company = DB::table("company")->where("id", "=", $company_id)->first();

        //dd($company->database_name);

        DB::table("users")->where("id", auth()->user()->id)->update(["current_database" => $company->database_name]);

        setTenantConnection($company->database_name);


        return redirect("/poDetails/" . $po_id);
    }


    public function payGoods(Request $request)
    {

        $po_id = $request->po_id;
        $amount_paid = $request->amount_paid;
        $additional_comments = $request->comments;
        $invoice_id = $request->invoice_id;
        $payment_files = $request->payment_files;

        try {

            DB::beginTransaction();

            $po_debit_obj = new po_debit();
            $po_debit_obj->invoice_id = $invoice_id;
            $po_debit_obj->po_id = $po_id;
            $po_debit_obj->debit_amount = $amount_paid;
            $po_debit_obj->date_of_debit = Carbon::now()->format("Y-m-d");

            $po_debit_obj->save();

            //get po amount
            $po_amount = $this->getPoAmount($po_id);

            foreach ($payment_files as $payment_file) {
                po_payments_files::create(
                    array(
                        "po_id" => $po_id,
                        "invoice_id" => $invoice_id,
                        "payment_id" => $po_debit_obj->id,
                        "file_url" => $payment_file["fileUrl"],
                        "user_id" => auth()->user()->id
                    )
                );
            }

            if (trim($additional_comments) != "") {
                $po_comments_obj = new po_comments();
                $po_comments_obj->po_id = $po_id;
                $po_comments_obj->po_comment = $additional_comments;
                $po_comments_obj->user_id = auth()->user()->id;

                $po_comments_obj->save();
            }



            //check if PO is fully paid

            $total_paid = po_debit::where("po_id", $po_id)->sum("debit_amount");

            $purchase_order = purchase_order::find($po_id);

            if ($po_amount == $total_paid) {
                if ($purchase_order->payment_status != "paid") {
                    $purchase_order->payment_status = "paid";
                    $purchase_order->save();
                }
            } else if ($total_paid < $po_amount) {
                if ($purchase_order->payment_status != "paid") {
                    $purchase_order->payment_status = "partially paid";
                    $purchase_order->save();
                }
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }

    public function downloadPoReport($from_date, $to_date, $status)
    {

        info('PURCHASE ORDER DOWNLOAD');
        $purchase_order_details = array();
        info('from', $from_date);
        info('to', $to_date);

        $purchase_order_details["pos"] = array();


        $purchase_order_details["from"] = "---";
        $purchase_order_details["to"] = "---";


        $po_status = array("pending", "approved", "cancelled", "delivered");

        if (strtolower($status) != "all") {
            $po_status = array($status);
        }

        if (trim($from_date) == "no_date" && trim($to_date) == "no_date" && trim($status) == "all") {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'name', 'supplier_name', 'purchase_orders.id')
                ->get();
        } else {

            $purchase_order_details["from"] = $from_date;
            $purchase_order_details["to"] = $to_date;

            $from_date_arr = explode("-", $from_date);
            $to_date_arr = explode("-", $to_date);

            $from_date_formatted = $from_date_arr[2] . "-" . $from_date_arr[0] . "-" . $from_date_arr[1];
            $to_date_formatted = $to_date_arr[2] . "-" . $to_date_arr[0] . "-" . $to_date_arr[1];


            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'name', 'supplier_name', 'purchase_orders.id')
                ->where('submitted_on', '>=', $from_date_formatted)
                ->where('submitted_on', '<=', $to_date_formatted)
                ->whereIn('status', $po_status)
                ->get();
        }

        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {


                $purchase_order_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->join('budgets', 'budgets.id', '=', 'purchase_order_items.budget_id')
                    ->select('currency', 'unit_price', 'qty')
                    ->get();



                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {


                        $currency = $purchase_order_item->currency;
                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;
                    }
                }

                //get tax value

                $taxes = po_taxes::where(["po_id" => $purchase_order->id])->get();

                $tax_sum = 0;

                if (count($taxes) > 0) {

                    foreach ($taxes as $tax) {
                        $tax_sum += ($tax->tax_value / 100) * $purchase_order_sum;
                    }
                }


                array_push(
                    $purchase_order_details["pos"],
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "po_number" => $purchase_order->po_number,
                        "status" => $purchase_order->status,
                        "from" => $purchase_order->name,
                        "supplier_name" => $purchase_order->supplier_name,
                        "po_id" => $purchase_order->id,
                        "total" => $currency . " " . number_format($purchase_order_sum + $tax_sum),

                    )
                );
            }

            $purchase_order_details["company_details"] = company_details::get();

            //dd($purchase_order_details);

            $pdf = PDF::loadView('purchase_order_report_download', compact('purchase_order_details'));

            //return PDF::loadView('purchase_order_download', compact('purchase_order_arr','company_details'))->save("purchase_order_downloads/".$purchase_order_arr["po_details"][0]->po_number.'-purchase_order.pdf')->download($purchase_order_arr["po_details"][0]->po_number.'-purchase_order.pdf');

            return $pdf->download('purchase_order_report.pdf');
        }
    }

    public function approvePOBulk(Request $request)
    {
        $purchase_orders = $request->all();

        try {

            $company_details = getCurrentCompanyDetails();

            DB::beginTransaction();
            foreach ($purchase_orders as $purchase_order) {

                $user_can_approve = purchase_order_current_approvers::where(["po_id" => $purchase_order["id"], "user_id" => auth()->user()->id])->where("approval_status", "!=", "approved")->count();

                if ($user_can_approve > 0) {
                    purchase_order_current_approvers::where(["po_id" => $purchase_order["id"], "user_id" => auth()->user()->id])
                        ->update(["approval_status" => "approved"]);


                    $comment = "Purchase order approved by " . auth()->user()->name;

                    $po_comments_obj = new po_comments();

                    $po_comments_obj->po_id = $purchase_order["id"];
                    $po_comments_obj->po_comment = $comment;
                    $po_comments_obj->user_id = auth()->user()->id;

                    $po_comments_obj->save();

                    event(new PoApproved($purchase_order));

                    //check if PO is fully approved
                    $expected_num_of_approvers = purchase_order_current_approvers::where(["po_id" => $purchase_order["id"]])->count();
                    $currently_approved = purchase_order_current_approvers::where(["po_id" => $purchase_order["id"], "approval_status" => "approved"])->count();

                    if ($expected_num_of_approvers == $currently_approved) {
                        $purchase_order = purchase_order::find($purchase_order["id"]);
                        $purchase_order->status = "approved";
                        $purchase_order->save();

                        $raisedBy = User::find($purchase_order->user_id);

                        $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been approved.";
                        $subject = "Purchase request approved";

                        $this->sendPurchaseOrderEmail($company_details->name, $purchase_order["id"], $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);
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

    public function viewPoViaEmail($po_id, $user_id, $company_id)
    {
        $po_id = decryptIt($po_id);
        $userId = decryptIt($user_id);
        $company = decryptIt($company_id);

        setAdminConnection();

        $user = User::find($userId);


        return redirect()->route("login");

        /*if($user != null) {

            Auth::login($user);

            switchCompany($company);

            return redirect("/poDetails/".$po_id);

        }
        else{
            return redirect()->route("login");
        }*/
    }

    public function rejectPOViaEmail($po_id, $user_id, $company_id)
    {

        $po_id = decryptIt($po_id);
        $userId = decryptIt($user_id);
        $company = decryptIt($company_id);

        setAdminConnection();

        $user = User::find($userId); //DB::table("users")->where("id", $userId)->first();

        if ($user != null) {

            Auth::login($user);

            switchCompany($company);

            //check if user can approve
            $user_can_approve = purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id])->count();

            if ($user_can_approve > 0) {
                try {

                    //check if PO has been approved
                    $po_approved = purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id, "approval_status" => "approved"])->count();
                    $po_rejected = purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id, "approval_status" => "rejected"])->count();


                    $company_details = getCurrentCompanyDetails();
                    if ($po_approved < 1 && $po_rejected < 1) {
                        DB::beginTransaction();

                        purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id])
                            ->update(["approval_status" => "rejected"]);


                        $comment = "Purchase order rejected by " . auth()->user()->name;

                        $po_comments_obj = new po_comments();
                        $po_comments_obj->po_id = $po_id;
                        $po_comments_obj->po_comment = $comment;
                        $po_comments_obj->user_id = auth()->user()->id;

                        $po_comments_obj->save();

                        $purchase_order = purchase_order::find($po_id);

                        $purchase_order->status = "rejected";

                        $purchase_order->save();

                        DB::commit();

                        event(new PoApproved($purchase_order));

                        $raisedBy = User::find($purchase_order->user_id);

                        $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been rejected by " . auth()->user()->name;
                        $subject = "Purchase request rejected";

                        $this->sendPurchaseOrderEmail($company_details->name, $po_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

                        session()->flash("message", "Success! Purchase request rejected.");
                        session()->flash("alert-class", "alert-success");



                        return redirect("/poDetails/" . $po_id);
                    } else {
                        throw new \Exception("Purchase request already rejected");
                    }
                } catch (\Exception $e) {

                    DB::rollBack();

                    session()->flash("message", $e->getMessage());
                    session()->flash("alert-class", "alert-danger");

                    return redirect("/poDetails/" . $po_id);
                }
            } else {
                return redirect()->route("login");
            }
        } else {
            return redirect()->route("login");
        }
    }

    public function rejectPO(Request $request)
    {

        $response = $this->rejectPurchaseOrder($request->all());

        if ($response["success"]) {
            return returnSuccessJson();
        } else {
            return returnFailureJson($response["message"]);
        }
    }

    public function purchaseOrderRejectBulk(Request $request)
    {

        try {
            $purchase_orders = $request->all();

            foreach ($purchase_orders as $purchase_order) {
                $response = $this->rejectPurchaseOrder($purchase_order);

                if (!$response["success"]) {
                    return returnFailureJson($response["message"]);
                }
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    // public function rejectPurchaseOrder($purchase_order)
    // {

    //     $po_id = $purchase_order["id"];

    //     //check if user can approve
    //     $users_can_approve = purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id])->count();

    //     if ($users_can_approve > 0) {
    //         try {

    //             $company_details = getCurrentCompanyDetails();

    //             DB::beginTransaction();

    //             purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => auth()->user()->id])
    //                 ->update(["approval_status" => "rejected"]);

    //             $comment = "Purchase order rejected by " . auth()->user()->name;

    //             $po_comments_obj = new po_comments();
    //             $po_comments_obj->po_id = $po_id;
    //             $po_comments_obj->po_comment = $comment;
    //             $po_comments_obj->user_id = auth()->user()->id;

    //             $po_comments_obj->save();


    //             $purchase_order = purchase_order::find($po_id);

    //             $purchase_order->status = "rejected";

    //             $purchase_order->save();

    //             DB::commit();

    //             event(new PoApproved($purchase_order));

    //             $raisedBy = User::find($purchase_order->user_id);

    //             $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been rejected by " . auth()->user()->name;

    //             $subject = "Purchase order rejected";

    //             $this->sendPurchaseOrderEmail($company_details->name, $po_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

    //             return returnSuccess();
    //         } catch (\Exception $e) {

    //             DB::rollBack();

    //             return returnFailure($e->getMessage());
    //         }
    //     } else {
    //         return returnFailure("You have not been added as an approver. Kindly contact system admin.");
    //     }
    // }


public function rejectPurchaseOrder($purchase_order)
{
    $po_id = $purchase_order["id"];
    $user_id = auth()->user()->id;

    // Check if the user is a primary approver
    $user_can_approve = purchase_order_current_approvers::where(["user_id" => $user_id, "po_id" => $po_id])->first();
    info('User Approval Check:', ['user_id' => $user_id, 'po_id' => $po_id, 'user_can_approve' => $user_can_approve]);

    $is_alternate = false;
    $main_approvers = [];

    // If the user is not a primary approver, check if they are an alternate approver
    if (is_null($user_can_approve)) {
        $alternate_approvers = DB::table('alternate_approvers')
            ->join('purchase_order_current_approvers', 'alternate_approvers.approval_workflow_approver_user_id', '=', 'purchase_order_current_approvers.user_id')
            ->where('alternate_approvers.alternate_approver_user_id', $user_id)
            ->where('purchase_order_current_approvers.po_id', $po_id)
            ->select('purchase_order_current_approvers.*')
            ->get();

        if ($alternate_approvers->isNotEmpty()) {
            $user_can_approve = $alternate_approvers->first();
            $is_alternate = true;
            foreach ($alternate_approvers as $approver) {
                $main_approvers[] = User::find($approver->user_id);
            }
            info('Alternate Approval Check:', ['user_id' => $user_id, 'po_id' => $po_id, 'alternate_approvers' => $alternate_approvers]);
        }
    }

    if (!is_null($user_can_approve)) {
        try {
            $company_details = getCurrentCompanyDetails();
            DB::beginTransaction();

            if ($is_alternate) {
                foreach ($main_approvers as $main_approver) {
                    purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => $main_approver->id])
                        ->update(["approval_status" => "rejected"]);
                }
            } else {
                purchase_order_current_approvers::where(["po_id" => $po_id, "user_id" => $user_can_approve->user_id])
                    ->update(["approval_status" => "rejected"]);
            }

            $comment = $is_alternate
                ? "Purchase order rejected by " . auth()->user()->name . " on behalf of " . implode(", ", array_map(function ($approver) { return $approver->name; }, $main_approvers))
                : "Purchase order rejected by " . auth()->user()->name;

            po_comments::create([
                "po_id" => $po_id,
                "po_comment" => $comment,
                "user_id" => $user_id
            ]);

            $purchase_order = purchase_order::find($po_id);
            $purchase_order->status = "rejected";
            $purchase_order->save();

            DB::commit();

            event(new PoApproved($purchase_order));

            $raisedBy = User::find($purchase_order->user_id);

            $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been rejected by " . auth()->user()->name;
            $subject = "Purchase order rejected";

            $this->sendPurchaseOrderEmail($company_details->name, $po_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

            return returnSuccess();
        } catch (\Exception $e) {
            DB::rollBack();
            return returnFailure($e->getMessage());
        }
    } else {
        return returnFailure("You have not been added as an approver. Kindly contact system admin.");
    }
}

    public function rejectPOBulk(Request $request)
    {
        $purchase_orders = $request->all();

        try {

            $company_details = getCurrentCompanyDetails();


            DB::beginTransaction();

            foreach ($purchase_orders as $purchase_order) {

                $users_can_approve = purchase_order_current_approvers::where(["po_id" => $purchase_order["id"], "user_id" => auth()->user()->id])->count();


                if ($users_can_approve > 0) {

                    purchase_order_current_approvers::where(["po_id" => $purchase_order["id"], "user_id" => auth()->user()->id])
                        ->update(["approval_status" => "rejected"]);

                    $comment = "Purchase order rejected by " . auth()->user()->name;

                    $po_comments_obj = new po_comments();
                    $po_comments_obj->po_id = $purchase_order["id"];
                    $po_comments_obj->po_comment = $comment;
                    $po_comments_obj->user_id = auth()->user()->id;

                    $po_comments_obj->save();

                    $purchase_order = purchase_order::find($purchase_order["id"]);

                    $purchase_order->status = "rejected";

                    $purchase_order->save();

                    event(new PoApproved($purchase_order));

                    $raisedBy = User::find($purchase_order->user_id);

                    $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been rejected by " . auth()->user()->name;

                    $subject = "Purchase request rejected";

                    $this->sendPurchaseOrderEmail($company_details->name, $purchase_order["id"], $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);


                    /*//check if PO is fully rejected
                    $expected_num_of_approvers = purchase_order_current_approvers::where(["po_id" => $purchase_order["id"]])->count();
                    $currently_approved = purchase_order_current_approvers::where(["po_id" => $purchase_order["id"], "approval_status" => "rejected"])->count();

                    if($expected_num_of_approvers == $currently_approved){

                        $purchase_order = purchase_order::find($purchase_order["id"]);
                        $purchase_order->status = "rejected";
                        $purchase_order->save();
                    }*/
                } else {
                    throw new \Exception("You do not have rights to reject purchase order");
                }
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }

    public function getPOSByDate($numberOfDays)
    {
        $purchase_orders_arr = array();

        $date = Carbon::now();

        $from_date = $date->subDays($numberOfDays)->format("yyyy-MM-dd");
        $to_date = $date->format("yyyy-MM-dd");

        $pos_to_approve = array_unique(Arr::flatten(purchase_order_current_approvers::select("po_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));


        if (auth()->user()->can("View LPO")) {
            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->whereIn("purchase_orders.id", $pos_to_approve)
                ->where('submitted_on', '>=', $from_date)
                ->where('submitted_on', '<=', $to_date)
                ->paginate(10);
        } else {
            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where(["user_id" => auth()->user()->id])
                ->where('submitted_on', '>=', $from_date)
                ->where('submitted_on', '<=', $to_date)
                ->paginate(10);
        }

        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty')
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;
                    }
                }


                $taxes = po_taxes::where(['po_id' => $purchase_order->id])->get();

                if (count($taxes) > 0) {
                    foreach ($taxes as $tax) {
                        $tax_sum += ($tax->value / 100) * $purchase_order_sum;
                    }
                }

                $purchase_order_sum = $purchase_order_sum + $tax_sum;

                $status = $purchase_order->status;

                if ($status == "pending") {
                    $next_approver = $this->getNextApprover($purchase_order->id);


                    if (count($next_approver) > 0) {
                        $user_next_approver = User::find($next_approver[0]->user_id);

                        $status = $status . " - " . $user_next_approver->name;
                    }
                }


                array_push(
                    $purchase_orders_arr,
                    array(
                        "submitted_on" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "full_filled_on" => $purchase_order->full_filled_on,
                        "po_number" => $purchase_order->po_number,
                        "status" => $status,
                        "supplier_name" => $purchase_order->supplier_name,
                        "po_id" => $purchase_order->id,
                        "total" => $purchase_order->currency . " " . number_format($purchase_order_sum),
                        'can_cancel' => auth()->user()->id == $purchase_order->user_id ? true : false

                    )
                );
            }
        }

        $response = [
            'pagination' => [
                'total' => $purchase_orders->total(),
                'per_page' => $purchase_orders->perPage(),
                'current_page' => $purchase_orders->currentPage(),
                'last_page' => $purchase_orders->lastPage(),
                'from' => $purchase_orders->firstItem(),
                'to' => $purchase_orders->lastItem()
            ],
            'data' => $purchase_orders_arr
        ];

        return response()->json(array("status_code" => 200, "po_data" => $response));
    }



    public function getInvoiceApprover()
    {

        $purchase_order_settings = purchase_order_settings::first();

        if ($purchase_order_settings != null) {

            if ($purchase_order_settings->payment_approver_id == \auth()->user()->id) {
                return response()->json(array("can_approve_invoice" => true));
            } else {
                return response()->json(array("can_approve_invoice" => false));
            }
        } else {
            return response()->json(array("can_approve_invoice" => false));
        }
    }
    public function exportPoReport($from_date, $to_date, $status)
    {
        return (new PurchaseOrderReportExport($from_date, $to_date, $status))->download('purchase_order_report.xlsx');
    }

    public function addPOComment(Request $request)
    {
        try {


            $po_comments_obj = new po_comments();

            $po_comments_obj->po_id = $request->id;
            $po_comments_obj->po_comment = $request->comment;
            $po_comments_obj->user_id = auth()->user()->id;

            $po_comments_obj->save();



            if (!empty($request->comment_file)) {

                $po_file = $request->comment_file;

                $po_comments_uploads_obj = new po_comments_uploads();
                $po_comments_uploads_obj->po_comment_id = $po_comments_obj->id;
                $po_comments_uploads_obj->file_name = $po_file["fileName"];
                $po_comments_uploads_obj->file_content_type = $po_file["fileName"];
                $po_comments_uploads_obj->url = $po_file["fileUrl"];
                $po_comments_uploads_obj->save();
            }

            $companyDetails = getCurrentCompanyDetails();

            $approvers = Arr::flatten(purchase_order_current_approvers::where("po_id", $request->id)->select("user_id")->get()->toArray());




            setAdminConnection();

            $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

            setTenantConnection($user->current_database);




            foreach ($approvers as $approver) {
                //setTenantConnection($user->current_database);
                if (auth()->user()->id != $approver) {
                    $user = User::find($approver);

                    $message = "Hi " . $user->name . ", <br/> Purchase order commented by " . auth()->user()->name . " <br/> " . $request->comment . "<br/>";

                    $this->sendPurchaseOrderEmail($companyDetails->name, $request->id, $user, $companyDetails->database_name, $user->email, $message, auth()->user()->name . " has commented on your purchase order", true);
                }
            }





            setAdminConnection();

            $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();


            if (!in_array(auth()->user()->id, $approvers)) {

                setTenantConnection($user->current_database);

                $purchase_order = purchase_order::find($request->id);
                $user = User::find($purchase_order->user_id);

                $message = "Hi " . $user->name . ", <br/> Purchase order commented by " . auth()->user()->name . " <br/> " . $request->comment . "<br/>";



                $this->sendPurchaseOrderEmail($companyDetails->name, $request->id, $user, $companyDetails->database_name, $user->email, $message, auth()->user()->name . " has commented on your purchase order", false);
            }


            setTenantConnection($user->current_database);



            //throw new \Exception("Okay");



            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function addSOComment(Request $request)
    {
        try {
            info("so comment request");
            info($request);

            $so_comments_obj = new sales_order_comments();

            $so_comments_obj->so_id = $request->id;
            $so_comments_obj->so_comment = $request->comment;
            $so_comments_obj->user_id = auth()->user()->id;

            $so_comments_obj->save();



            if (!empty($request->comment_file)) {

                $so_file = $request->comment_file;

                $so_comments_uploads_obj = new po_comments_uploads();
                $so_comments_uploads_obj->so_comment_id = $so_comments_obj->id;
                $so_comments_uploads_obj->file_name = $so_file["fileName"];
                $so_comments_uploads_obj->file_content_type = $so_file["fileName"];
                $so_comments_uploads_obj->url = $so_file["fileUrl"];
                $so_comments_uploads_obj->save();
            }

            $companyDetails = getCurrentCompanyDetails();

            $approvers = Arr::flatten(sales_order_approvers::where("so_id", $request->id)->select("user_id")->get()->toArray());




            setAdminConnection();

            $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

            setTenantConnection($user->current_database);




            foreach ($approvers as $approver) {
                //setTenantConnection($user->current_database);
                if (auth()->user()->id != $approver) {
                    $user = User::find($approver);

                    $message = "Hi " . $user->name . ", <br/> Sales order commented by " . auth()->user()->name . " <br/> " . $request->comment . "<br/>";

                    $this->sendSalesOrderEmail($companyDetails->name, $request->id, $user, $companyDetails->database_name, $user->email, $message, auth()->user()->name . " has commented on your sales order", true);
                }
            }





            setAdminConnection();

            $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();


            if (!in_array(auth()->user()->id, $approvers)) {

                setTenantConnection($user->current_database);

                $purchase_order = sales_orders::find($request->id);
                $user = User::find($purchase_order->user_id);

                $message = "Hi " . $user->name . ", <br/> Sales order commented by " . auth()->user()->name . " <br/> " . $request->comment . "<br/>";



                $this->sendSalesOrderEmail($companyDetails->name, $request->id, $user, $companyDetails->database_name, $user->email, $message, auth()->user()->name . " has commented on your sales order", false);
            }


            setTenantConnection($user->current_database);



            //throw new \Exception("Okay");



            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function addTransferComment(Request $request)
    {
        try {
            info("transfer comment request");
            info($request);

            $transfer_comments_obj = new stock_transfer_comments();

            $transfer_comments_obj->transfer_id = $request->id;
            $transfer_comments_obj->transfer_comment = $request->comment;
            $transfer_comments_obj->user_id = auth()->user()->id;

            $transfer_comments_obj->save();



            if (!empty($request->comment_file)) {

                $transfer_file = $request->comment_file;

                $transfer_comments_uploads_obj = new po_comments_uploads();
                $transfer_comments_uploads_obj->so_comment_id = $transfer_comments_obj->id;
                $transfer_comments_uploads_obj->file_name = $transfer_file["fileName"];
                $transfer_comments_uploads_obj->file_content_type = $transfer_file["fileName"];
                $transfer_comments_uploads_obj->url = $transfer_file["fileUrl"];
                $transfer_comments_uploads_obj->save();
            }

            $companyDetails = getCurrentCompanyDetails();

            $approvers = Arr::flatten(stock_transfer_approvers::where("transfer_id", $request->id)->select("user_id")->get()->toArray());




            setAdminConnection();

            $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

            setTenantConnection($user->current_database);




            foreach ($approvers as $approver) {
                //setTenantConnection($user->current_database);
                if (auth()->user()->id != $approver) {
                    $user = User::find($approver);

                    $message = "Hi " . $user->name . ", <br/> Stock transfer commented by " . auth()->user()->name . " <br/> " . $request->comment . "<br/>";

                    //$this->sendSalesOrderEmail($companyDetails->name, $request->id, $user, $companyDetails->database_name, $user->email, $message, auth()->user()->name . " has commented on your sales order", true);
                }
            }





            setAdminConnection();

            $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();


            if (!in_array(auth()->user()->id, $approvers)) {

                setTenantConnection($user->current_database);

                $stock_transfer = stock_transfers::find($request->id);
                $user = User::find($stock_transfer->user_id);

                $message = "Hi " . $user->name . ", <br/> Stock transfer commented by " . auth()->user()->name . " <br/> " . $request->comment . "<br/>";



               // $this->sendSalesOrderEmail($companyDetails->name, $request->id, $user, $companyDetails->database_name, $user->email, $message, auth()->user()->name . " has commented on your sales order", false);
            }


            setTenantConnection($user->current_database);



            //throw new \Exception("Okay");



            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getPurchaseOrderSummary()
    {
        $po_summary = array(
            "approved" => purchase_order::where("status", "approved")->count(),
            "delivered" => purchase_order::where("delivery_status", "delivered")->count(),
            "invoice_received" => 0,
            "ready_to_pay" => purchase_order::where("status", "approved")->count(),
            "sent_to_supplier" => 0,
            "paid" => purchase_order::where("payment_status", "paid")->count()
        );

        return response()->json($po_summary);
    }

    public function testEmailPo()
    {

        setAdminConnection();

        $companyDetails = getCurrentCompanyDetails();

        setAdminConnection();

        $current_user = DB::table("users")->where("id", auth()->user()->id)->first();

        setTenantConnection($current_user->current_database);

        $pos = purchase_order::all();

        foreach ($pos as $po) {

            if ($po->status != "approved") {
                $approvers = purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->select("name", "email")->where("po_id", $po["id"])->get();

                foreach ($approvers as $approver) {
                    //$this->sendPurchaseOrderEmail($companyDetails->name, $po["id"], $approver->name, $current_user->current_database, $approver->email);
                }
            }
        }
    }

    public function sendPurchaseOrderEmail($companyName, $po_id, $approver, $current_database, $approverEmail, $message, $subject, $showApprovers = false)
    {
        $purchaseOrder = purchase_order::find($po_id);



        $gross_amount = 0;

        $tax_total = 0;

        $currency = $purchaseOrder->currency;

        $supplier_details = suppliers::find($purchaseOrder->supplier_id);

        $attachments = "";

        $po_order_files = purchase_order_files::where("po_id", $po_id)->get();

        $i = 1;

        foreach ($po_order_files as $po_order_file) {
            $attachments .= '<a href="' . url("/") . '/po_files/' . $po_order_file->file_name . '">' . $i . ' ' . $po_order_file->file_name . '</a> <br/>';
            $i++;
        }

        $supplier = $supplier_details->supplier_name;

        $submitted_on = Carbon::parse($purchaseOrder->created_at)->format("d M Y");

        $status = $purchaseOrder->status;

        $approvers = "";

        if ($showApprovers) {
            $approvers = implode(
                ",",
                Arr::flatten(purchase_order_current_approvers::join("users", "users.id", "purchase_order_current_approvers.user_id")->where("po_id", $po_id)->select("name")->groupBy("purchase_order_current_approvers.user_id")->get()->toArray())
            );
        }


        $notes = $purchaseOrder->notes;

        $purchase_order_items = purchase_order_items::where("po_id", $po_id)->get();

        $po_items = "";

        $budget_ids = array();


        foreach ($purchase_order_items as $purchase_order_item) {

            if (!in_array($purchase_order_item->budget_id, $budget_ids)) {
                array_push($budget_ids, $purchase_order_item->budget_id);
            }


            $tax = taxes::find($purchase_order_item->tax_id);
            $budget = budget::withTrashed()->find($purchase_order_item->budget_id);





            $item_total = $purchase_order_item->qty * $purchase_order_item->unit_price;



            $gross_amount += $item_total;
            $tax_total += ($tax->value / 100) * $gross_amount;

            $po_item_net_value = floatval($gross_amount) + floatval($tax_total);


            $po_items .= '<tr><td align="left" >
                ' . $purchase_order_item->item_name . '
            </td>
            <td align="left" >
            ' . $budget->budget_name . '
               
            </td>
            <td align="left" >
            ' . $currency . " " . number_format($purchase_order_item->unit_price) . '
             
            </td>
            <td align="left" >
            ' . $purchase_order_item->qty . '
              
            </td>
             <td align="left" >
             ' . $tax->value . '
               
            </td>
            <td align="left" >
            ' . $currency . " " . number_format($po_item_net_value) . '
           
            </td>
            <td align="left" >
            ' . $currency . " " . number_format($gross_amount) . '
               
            </td></tr>';
        }

        $net_amount = $gross_amount + $tax_total;



        $budget_items = '<tr>';

        $budget_settings = budget_settings::first();

        $display_budget = true;

        if (!is_null($budget_settings)) {
            $display_budget = $budget_settings->display_on_email == "yes" ? true : false;
        }

        if ($showApprovers && $display_budget) {
            foreach ($budget_ids as $budget_id) {
                $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty) AS purchase_order_total"))->where(["budget_id" => $budget_id])->whereIn("status", ["pending"])->first();

                $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty) AS purchase_order_total"))->where(["budget_id" => $budget_id])->whereIn("status", ["approved"])->first();

                $approved_purchase_order_this_month = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty) AS purchase_order_total"))->where(["budget_id" => $budget_id])->whereBetween("purchase_order_items.created_at", [Carbon::now()->startOfMonth()->toDateTimeString(), Carbon::now()->toDateTimeString()])->whereIn("status", ["approved"])->first();

                $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total * $purchaseOrder->conversion_rate;
                $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total * $purchaseOrder->conversion_rate;
                $approved_this_month = is_null($approved_purchase_order_this_month->purchase_order_total) ? 0 : $approved_purchase_order_this_month->purchase_order_total * $purchaseOrder->conversion_rate;

                $budget = budget::withTrashed()->find($budget_id);

                $remaining_allocation = $budget->allocation - ($requested + $approved);

                $budget_items .= '
            <tr>
                <td align="left" >
                    ' . $budget->budget_name . '
                </td>
                <td align="left" >
                   ' . getDefaultCurrency() . " " . number_format($budget->allocation) . '
                </td>
                <td align="left" >
                    ' . getDefaultCurrency() . " " . number_format($remaining_allocation) . '
                </td>
                <td align="left" >
                  ' . getDefaultCurrency() . " " . number_format($approved_this_month) . '
                </td>
     
          </tr>
            ';
            }
            $budget_items .= '</tr>';

            $budget_row = '<tr>
             <td align="center" bgcolor="#e9ecef">
           
                    
               
                <table border="1" cellpadding="5" cellspacing="0" width="100%" >
        
                          <!-- start copy -->
                          <tr style="background-color: #596885;color:#fff;">
                            <td align="left" >
                                Budget
                            </td>
                            <td align="left" >
                                Budget Total
                            </td>
                            <td align="left" >
                                Budget Remaining
                            </td>
                            <td align="left" >
                               Approved This Month
                            </td>
                          
                          </tr>
                  
                            ' . $budget_items . '
                
                    </table>
            </td>
        </tr>';
        } else {
            $budget_row = "";
        }



        $link_parameters = encryptIt($po_id) . "/" . encryptIt($approver->id) . "/" . encryptIt($current_database);




        $actions = "";

        if ($showApprovers) {
            $actions = '<tr>
                              <td >
                                
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" >
                                  <tr>
                                    <td align="left"  >
                                      <a style="background-color: #009900;padding:10px 15px;color:#fff;text-decoration: none;" href="' . url("/") . '/approve/' . $link_parameters . '">Accept</a>
                                    </td>
                                    <td align="right"  >
                                        <a style="background-color: #cc0000;padding:10px 15px;color:#fff;text-decoration: none;" href="' . url("/") . '/reject/' . $link_parameters . '">Reject</a>
                                    </td>
                                   
                                  </tr>
                                  
                                </table>
                                
                              </td>
                        </tr>';
        } else {
            $actions = '<tr>
                              <td >
                                
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" >
                                  <tr>
                                    <td align="left"  >
                                      <a style="background-color: #009900;padding:10px 15px;color:#fff;text-decoration: none;" href="' . url("/") . '/viewPoViaEmail/' . $link_parameters . '">View Purchase Request </a>
                                    </td>
                                   
                                   
                                  </tr>
                                  
                                </table>
                                
                              </td>
                        </tr>';
        }





        $message = '<!DOCTYPE html>
<html>
<head>

  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style type="text/css">
  /**
   * Google webfonts. Recommended to include the .woff version for cross-client compatibility.
   */
  @media screen {
    @font-face {
      font-family: \'Source Sans Pro\';
      font-style: normal;
      font-weight: 400;
      src: local(\'Source Sans Pro Regular\'), local(\'SourceSansPro-Regular\'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/ODelI1aHBYDBqgeIAH2zlBM0YzuT7MdOe03otPbuUS0.woff) format(\'woff\');
    }
    @font-face {
      font-family: \'Source Sans Pro\';
      font-style: normal;
      font-weight: 700;
      src: local(\'Source Sans Pro Bold\'), local(\'SourceSansPro-Bold\'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/toadOcfmlt9b38dHJxOBGFkQc6VGVFSmCnC_l7QZG60.woff) format(\'woff\');
    }
  }
  /**
   * Avoid browser level font resizing.
   * 1. Windows Mobile
   * 2. iOS / OSX
   */
  body,
  table,
  td,
  a {
    -ms-text-size-adjust: 100%; /* 1 */
    -webkit-text-size-adjust: 100%; /* 2 */
  }
  /**
   * Remove extra space added to tables and cells in Outlook.
   */
  table,
  td {
    mso-table-rspace: 0pt;
    mso-table-lspace: 0pt;
    font-size: 1em;
  }
  /**
   * Better fluid images in Internet Explorer.
   */
  img {
    -ms-interpolation-mode: bicubic;
  }
  /**
   * Remove blue links for iOS devices.
   */
  a[x-apple-data-detectors] {
    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important;
    color: inherit !important;
    text-decoration: none !important;
  }
  /**
   * Fix centering issues in Android 4.4.
   */
  div[style*="margin: 16px 0;"] {
    margin: 0 !important;
  }
  body {
    width: 100% !important;
    height: 100% !important;
    padding: 0 !important;
    margin: 0 !important;
  }
  /**
   * Collapse table borders to avoid space between cells.
   */
  table {
    border-collapse: collapse !important;
  }
  a {
    color: #1a82e2;
  }
  img {
    height: auto;
    line-height: 100%;
    text-decoration: none;
    border: 0;
    outline: none;
  }
  </style>

</head>
<body style="background-color: #fff;">

  <!-- start body -->
  <table border="0" cellpadding="10" cellspacing="0" width="100%">
    <!-- start logo -->
    <tr bgcolor="#596885" >
      <td align="center" style="color:#fff;font-size: 2em;font-weight: bolder;">
         ' . $companyName . '
      </td>
    </tr>
    
    
    <tr>
        <td>
           ' . $message . ', <br/>
            
        </td>
    </tr>
    
    ' . $actions . '
  

    <!-- start hero -->
    <tr>
      <td >
        
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          <tr>
            <td align="left"  >
              <b>Total gross amount:</b>
            </td>
            <td align="right"  >
              ' . $currency . " " . number_format($gross_amount) . '
            </td>
           
          </tr>
          
        </table>
        
      </td>
    </tr>
    <tr>
      <td >
        
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          
          <tr>
            <td align="left"  >
              <b>Supplier:</b>
            </td>
            <td align="right"  >
              ' . $supplier . '
            </td>
           
          </tr>
        </table>
        
      </td>
    </tr>
    <tr>
      <td >
        
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          
          <tr>
            <td align="left"  >
              <b>Currency:</b>
            </td>
            <td align="right"  >
              ' . $currency . '
            </td>
           
          </tr>
        </table>
        
      </td>
    </tr>
    <tr>
      <td >
        
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          
          <tr>
            <td align="left"  >
              <b>Total net amount:</b>
            </td>
            <td align="right"  >
              ' . $currency . " " . number_format($net_amount) . '
            </td>
           
          </tr>
        </table>
        
      </td>
    </tr>
    <tr>
      <td >
        
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          
          <tr>
            <td align="left"  >
              <b>Status:</b>
            </td>
            <td align="right"  >
              ' . $status . '
            </td>
           
          </tr>
        </table>
        
      </td>
    </tr>
    <tr>
      <td >
        
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          
          <tr>
            <td align="left"  >
              <b>Submitted On:</b>
            </td>
            <td align="right"  >
              ' . $submitted_on . '
            </td>
           
          </tr>
        </table>
        
      </td>
    </tr>
    <tr>
      <td >
        
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          
          <tr>
            <td align="left"  >
              <b>Approvers:</b>
            </td>
            <td align="right"  >
              ' . $approvers . '
            </td>
           
          </tr>
        </table>
        
      </td>
    </tr>
    <tr>
      <td >
       
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          
          <tr>
            <td align="left"  >
              <b>Notes:</b>
            </td>
            <td align="right"  >
              ' . $notes . '
            </td>
           
          </tr>
        </table>
        
      </td>
    </tr>
    
    <tr>
      <td >
       
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          
          <tr>
            <td align="left"  >
              <b>Attachments:</b>
            </td>
            <td align="right"  >
              ' . $attachments . '
            </td>
           
          </tr>
        </table>
        
      </td>
    </tr>
    <!-- end hero -->

    <!-- start copy block -->
    
    <tr>
      <td align="left" bgcolor="#596885" style="color:#fff;">
        Purchase Order Item Details
      </td>
    </tr>
    
    
        <tr>
             <td align="center" bgcolor="#e9ecef">
       
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
        
                  <!-- start copy -->
                  <tr>
                    <td align="left" >
                        Description
                    </td>
                    <td align="left" >
                        Budget
                    </td>
                    <td align="left" >
                      Unit Price
                    </td>
                    <td align="left" >
                       QTY
                    </td>
                     <td align="left" >
                       TAX
                    </td>
                    <td align="left" >
                       Net amount
                    </td>
                    <td align="left" >
                       Gross amount
                    </td>
                  
                  </tr>
                  
                  ' . $po_items . '
                  </table>
          </td>
          
        
         </tr>
         
         
         ' . $budget_row . '
         
         <tr>
              <td >
               
                <table border="0" cellpadding="0" cellspacing="0" width="100%" >
                  
                  <tr>
                    <td align="center"  >
                      <a href="' . url("/") . '/viewPoViaEmail/' . $link_parameters . '"  style="text-decoration: underline;">Go to purchase order and add comment</a>
                    </td>
                  
                   
                  </tr>
                </table>
                
              </td>
        </tr>
         
         
         

        </table>
        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
    <!-- end copy block -->

  </table>
  <!-- end body -->

</body>
</html>';

        sendEmail($approverEmail, $message, $subject);
    }

    public function debugEmail()
    {
        sendEmail("jayb2oteno@gmail.com", "test", "test");
    }

    public function savePurchaseOrderSettings(Request $request)
    {
        try {
            purchase_order_settings::truncate();

            purchase_order_settings::create($request->all());

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getPurchaseOrderSettings()
    {
        return response()->json(purchase_order_settings::first());
    }

    public function isApprover()
    {
        $is_approver = User::where(["approver" => "yes", "id" => auth()->user()->id])->count();

        if ($is_approver > 0) {
            return response()->json(array("can_approve" => true));
        } else {
            return response()->json(array("can_approve" => false));
        }
    }

    public function getSupplierStats($supplier_id)
    {
        $po_supplier_arr = array();

        $approved_purchase_orders = purchase_order::where(["supplier_id" => $supplier_id, "status" => "approved"])->get();
        $pending_purchase_orders = purchase_order::where(["supplier_id" => $supplier_id, "status" => "pending"])->get();

        $approved_purchase_order_sum = 0;
        $approved_tax_sum = 0;

        $pending_purchase_order_sum = 0;
        $pending_tax_sum = 0;

        foreach ($approved_purchase_orders as $purchase_order) {


            $purchase_order_items = DB::table('purchase_order_items')
                ->where(['po_id' => $purchase_order->id])
                ->select('unit_price', 'qty', "tax_id")
                ->get();

            if (count($purchase_order_items) > 0) {

                foreach ($purchase_order_items as $purchase_order_item) {
                    $tax = taxes::find($purchase_order_item->tax_id);

                    $approved_purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty * $purchase_order->conversion_rate;

                    $approved_tax_sum += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty * $purchase_order->conversion_rate);
                }
            }
        }




        foreach ($pending_purchase_orders as $purchase_order) {


            $purchase_order_items = DB::table('purchase_order_items')
                ->where(['po_id' => $purchase_order->id])
                ->select('unit_price', 'qty', "tax_id")
                ->get();

            if (count($purchase_order_items) > 0) {

                foreach ($purchase_order_items as $purchase_order_item) {
                    $tax = taxes::find($purchase_order_item->tax_id);


                    $pending_purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty * $purchase_order->conversion_rate;

                    $pending_tax_sum += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty * $purchase_order->conversion_rate);
                }
            }
        }


        $po_supplier_arr["total_pos"] = purchase_order::where("supplier_id", $supplier_id)->count();
        $po_supplier_arr["approved_pos"] = purchase_order::where(["supplier_id" => $supplier_id, "status" => "approved"])->count();
        $po_supplier_arr["pending_pos"] = purchase_order::where(["supplier_id" => $supplier_id, "status" => "pending"])->count();
        $po_supplier_arr["rejected_pos"] = purchase_order::where(["supplier_id" => $supplier_id, "status" => "rejected"])->count();
        $po_supplier_arr["total_amount_approved"] = getDefaultCurrency() . " " . number_format($approved_purchase_order_sum + $approved_tax_sum);
        $po_supplier_arr["total_amount_pending"] = getDefaultCurrency() . " " . number_format($pending_purchase_order_sum + $pending_tax_sum);

        return response()->json($po_supplier_arr);
    }

    public function getSupplierProfilePage($supplier_id)
    {
        $supplier = suppliers::find($supplier_id);
        $supplier_name = $supplier->supplier_name;

        return view("supplier_profile", compact("supplier_name"));
    }

    public function rfqPage()
    {
        return view("rfqs");
    }

    public function newRFQPage()
    {
        return view("create_rfq");
    }


    public function createRFQ(Request $request)
    {
        try {
            $tender_document = $request->tender_document;

            $rfq_id = rfqs::create(
                array(
                    "rfq_name" => $request->rfq_name,
                    "start_date" => $request->start_date,
                    "closing_date" => $request->closing_date,
                    "currency" => $request->currency,
                    "rfq_type" => $request->rfq_type,
                    "notes" => $request->notes,
                    "rfq_fees" => $request->fee,
                    "document_fees" => $request->document_fees,
                    "evaluation_criteria" => $request->evaluation_criteria,
                    "tender_document" => $tender_document[0]["document_url"]
                )
            )->id;

            //documents
            foreach ($request->documents as $document) {
                rfq_files::create(
                    array(
                        "document_name" => $document["document_name"],
                        "document_url" => $document["document_url"],
                        "rfq_id" => $rfq_id
                    )
                );
            }

            //suppliers
            foreach ($request->suppliers as $supplier) {
                rfq_suppliers::create(
                    array(
                        "rfq_id" => $rfq_id,
                        "supplier_id" => $supplier["id"]
                    )
                );

                //send to email
            }

            foreach ($request->categories as $category) {

                $category_id = rfq_categories::create(
                    array(
                        "category_name" => $category["category_title"],
                        "rfq_id" => $rfq_id
                    )
                )->id;

                //products
                foreach ($category["products"] as $product) {
                    rfq_products::create(
                        array(
                            "product_name" => $product["item_name"],
                            "product_id" => $product["id"],
                            "rfq_id" => $rfq_id,
                            "qty" => $product["qty_to_supply"],
                            "rfq_category_id" => $category_id
                        )
                    );
                }
            }



            //supplier attachments
            foreach ($request->supplier_attachments as $supplier_attachment) {
                rfq_supplier_attachments::create(
                    array(
                        "attachment_name" => $supplier_attachment,
                        "rfq_id" => $rfq_id
                    )
                );
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getRFQs()
    {
        $rfqs_arr = array();


        $rfqs = rfqs::all();

        foreach ($rfqs as $rfq) {

            $closing_date = Carbon::parse($rfq["closing_date"]);
            $today = Carbon::now();
            array_push(
                $rfqs_arr,
                array(
                    "id" => $rfq["id"],
                    "rfq_name" => $rfq["rfq_name"],
                    "start_date" => $rfq["start_date"],
                    "closing_date" => $rfq["closing_date"],
                    "currency" => $rfq["currency"],
                    "rfq_type" => $rfq["rfq_type"],
                    "notes" => $rfq["notes"],
                    "deactivate_link" => $today->diffInDays($closing_date) > 0 ? false : true,
                    "rfq_fees" => $rfq["rfq_fees"],
                    "document_fees" => $rfq["document_fees"],
                    "tender_document" => $rfq["tender_document"],
                    "evaluation_criteria" => $rfq["evaluation_criteria"]
                )

            );
        }

        return response()->json($rfqs_arr);
    }

    public function getSupplierRFQs()
    {
        $supplier = suppliers::where("email_address", auth()->user()->email)->first();





        if (!is_null($supplier)) {

            $rfqs = rfqs::leftJoin("rfq_suppliers", "rfqs.id", "rfq_suppliers.rfq_id")->select("rfq_suppliers.created_at", "payment_status", "rfqs.id", "rfq_name", "start_date", "closing_date", "currency", "rfq_type", "notes", "rfq_fees", "document_fees")->where("supplier_id", $supplier->id)->get();

            return response()->json($rfqs);
        } else {
            return response()->json([]);
        }
    }
    public function supplierRfqsPage()
    {
        return view("supplier_rfqs");
    }

    public function supplierPQsPage()
    {
        return view("supplier_pqs");
    }

    public function supplierRfqDetailsPage($rfq_id)
    {

        $rfq = rfqs::find($rfq_id);
        $rfq_name = $rfq->rfq_name;

        return view("supplier_rfq_details", compact("rfq_name"));
    }

    public function supplierRfqSubmissionPage($rfq_id)
    {

        $rfq = rfqs::find($rfq_id);
        $rfq_name = $rfq->rfq_name;

        return view("supplier_rfq_submission", compact("rfq_name"));
    }

    public function getRFQDetails($rfq_id)
    {

        $rfq_products_arr = array();

        $supplier = suppliers::where("email_address", auth()->user()->email)->first();

        $rfq = rfqs::find($rfq_id);

        $rfq_files = rfq_files::where("rfq_id", $rfq_id)->get();
        $rfq_payment = rfq_suppliers::where(["rfq_id" => $rfq_id, "supplier_id" => $supplier->id])->first();
        $rfq_attachments = rfq_supplier_attachments::where("rfq_id", $rfq_id)->get();

        $categories = rfq_categories::where("rfq_id", $rfq_id)->get();

        foreach ($categories as $category) {

            $products = array();

            $rfq_products = rfq_products::where(["rfq_id" => $rfq_id, "rfq_category_id" => $category["id"]])->get();

            foreach ($rfq_products as $rfq_product) {
                array_push(
                    $products,
                    array(
                        "cost" => "",
                        "product_name" => $rfq_product->product_name,
                        "id" => $rfq_product->id,
                        "qty" => $rfq_product->qty,
                        "rfq_id" => $rfq_id
                    )
                );
            }

            $rfq_products_arr[$category["category_name"]] = $products;
        }



        return response()->json(
            array(
                "rfq_name" => $rfq->rfq_name,
                "tender_document" => $rfq->tender_document,
                "payment_status" => $rfq_payment->payment_status,
                "start_date" => $rfq->start_date,
                "closing_date" => $rfq->closing_date,
                "currency" => $rfq->currency,
                "rfq_type" => $rfq->rfq_type,
                "notes" => $rfq->notes,
                "fee" => $rfq->rfq_fees,
                "document_fees" => $rfq->document_fees,
                "documents" => $rfq_files,
                "products" => $rfq_products_arr,
                "attachments" => $rfq_attachments
            )
        );
    }

    public function checkIfRFQHasBeenPaid(Request $request)
    {
        $rfq = rfq_suppliers::where("rfq_id", $request->rfq_id)->first();

        if (!is_null($rfq)) {
            if ($rfq->payment_status == "paid") {
                return returnSuccessJson();
            } else {
                return returnFailureJson("Not paid");
            }
        } else {
            return returnFailureJson("Not paid");
        }
    }

    public function checkIfPQHasBeenPaid(Request $request)
    {
        $rfq = supplier_prequalification_payments::where(["prq_id" => $request->prq_id, "user_id" => auth()->user()->id, "status" => "paid"])->first();

        $amount_paid = supplier_prequalification_payments::where(["prq_id" => $request->prq_id, "user_id" => auth()->user()->id, "status" => "paid"])->sum("amount");

        if (!is_null($rfq)) {
            if ($rfq->status == "paid") {
                return response()->json(array("status_code" => 200, "message" => $amount_paid));
            } else {
                return returnFailureJson("Not paid");
            }
        } else {
            return returnFailureJson("Not paid");
        }
    }




    public function submitSupplierRFQ(Request $request)
    {
        try {


            $supplier = suppliers::where("email_address", auth()->user()->email)->first();

            rfq_submissions::create(
                array(
                    "rfq_id" => $request->rfq_id,
                    "supplier_id" => $supplier->id,
                    "additional_fields" => json_encode($request->additional_fields)
                )
            );

            foreach ($request->products as $product) {
                supplier_rfq_submissions::create(
                    array(
                        "rfq_id" => $request->rfq_id,
                        "supplier_id" => $supplier->id,
                        "rfq_product_id" => $product["id"],
                        "cost" => $product["cost"]
                    )
                );
            }

            foreach ($request->attachments as $attachment) {

                supplier_rfq_submissions_attachment::create(
                    array(
                        "supplier_id" => $supplier->id,
                        "rfq_id" => $request->rfq_id,
                        "file_name" => $attachment["document_name"],
                        "document_url" => $attachment["document_url"]
                    )
                );
            }


            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getRFQSuppliersPage($rfq_id)
    {
        $rfq = rfqs::find($rfq_id);

        $rfq_name = $rfq->rfq_name;

        return view("rfq_suppliers", compact("rfq_name"));
    }

    public function getSuppliersByRFQ($rfq_id)
    {
        $suppliers = rfq_submissions::join("suppliers", "suppliers.id", "rfq_submissions.supplier_id")->select("rfq_submissions.created_at", "supplier_name", "rfq_submissions.id", "rfq_id", "supplier_id", "marks")->where("rfq_id", $rfq_id)->get();

        return response()->json($suppliers);
    }

    public function getSupplierRFQDetailsPage($rfq_id, $supplier_id)
    {

        $rfq = rfqs::find($rfq_id);

        $rfq_name = $rfq->rfq_name;

        return view("rfq_details", compact("rfq_name"));
    }

    public function getSupplierRFQDetails($rfq_id, $supplier_id)
    {
        $rfq = rfqs::find($rfq_id);
        $rfq_payment = rfq_suppliers::where(["rfq_id" => $rfq_id, "supplier_id" => $supplier_id])->first();

        $rfq_submission = rfq_submissions::where(["rfq_id" => $rfq_id, "supplier_id" => $supplier_id])->select("additional_fields")->first();

        $quotations = supplier_rfq_submissions::leftJoin("rfq_products", "supplier_rfq_submissions.rfq_id", "rfq_products.rfq_id")->where(["supplier_id" => $supplier_id, "supplier_rfq_submissions.rfq_id" => $rfq_id])->select("supplier_rfq_submissions.cost", "product_name", "supplier_rfq_submissions.qty")->groupBy("rfq_product_id")->get();

        $attachements = supplier_rfq_submissions_attachment::where(["supplier_rfq_submissions_attachments.rfq_id" => $rfq_id, "supplier_rfq_submissions_attachments.supplier_id" => $supplier_id])->get();

        return response()->json(
            array(
                "rfq_name" => $rfq->rfq_name,
                "payment_status" => $rfq_payment->payment_status,
                "start_date" => $rfq->start_date,
                "closing_date" => $rfq->closing_date,
                "currency" => $rfq->currency,
                "rfq_type" => $rfq->rfq_type,
                "notes" => $rfq->notes,
                "fee" => $rfq->rfq_fees,
                "document_fees" => $rfq->document_fees,
                "documents" => $attachements,
                "products" => $quotations,
                "additional_fields" => is_null($rfq_submission) ? array() : json_decode($rfq_submission->additional_fields, true)
            )
        );
    }

    public function makeRFQPayments(Request $request)
    {

        date_default_timezone_set('Africa/Nairobi');

        try {

            //return returnFailureJson($request->phone_number);

            //$user = User::find($request->user_id);


            rfq_mpesa_payments::create(
                array(
                    "phone_number" => formatPhoneNumberMpesa($request->phone_number),
                    "rfq_id" => $request->rfq_id,
                    "amount" => $request->amount
                )
            );

            //stk push
            stkPushInstallments(formatPhoneNumberMpesa($request->phone_number), $request->amount);

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function reconcileRFQPayments(Request $request)
    {

        try {

            setTenantConnection("proc_procure_test_20200616091345");


            $first_name = $request->first_name;
            $last_name = $request->last_name;
            $phone_number = $request->phone_number;
            $trans_id = $request->trans_id;


            $pending_payment = rfq_mpesa_payments::where("phone_number", $phone_number)->first();

            if (!is_null($pending_payment)) {
                $pending_payment->status = "paid";
                $pending_payment->first_name = $first_name;
                $pending_payment->last_name = $last_name;
                $pending_payment->trans_id = $trans_id;

                $pending_payment->save();

                //update rfq status
                $rfq_supplier = rfq_suppliers::where("rfq_id", $pending_payment->rfq_id)->first();
                $rfq_supplier->payment_status = "paid";
                $rfq_supplier->save();
            }
        } catch (\Exception $e) {
        }
    }

    public function downloadTestDoc($po_id)
    {
        $page_content = documents::where("name", "Purchase Order")->first();

        $page_content = $page_content->document_content;


        $purchase_order_arr["pdf_settings"] = pdf_settings::first();

        $purchase_order = purchase_order::where('purchase_orders.id', $po_id)
            ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
            ->join('users', 'users.id', 'purchase_orders.user_id')
            ->select('po_number', 'purchase_orders.additional_fields', 'notes', 'job_title', 'submitted_on', 'full_filled_on', 'supplier_name', 'suppliers.phone_number', 'currency', 'users.name as created_by', 'users.phone_number', 'e_signature', 'status', 'supplier_id')
            ->first();

        if (!is_null($purchase_order)) {

            $purchase_order_arr["po_details"] = $purchase_order;

            $purchase_order_arr["items"] = DB::table('purchase_order_items')
                ->leftJoin("taxes", "purchase_order_items.tax_id", "taxes.id")
                ->leftJoin("unit_of_measures", "purchase_order_items.uom_id", "unit_of_measures.id")
                ->where(['purchase_order_items.po_id' => $po_id])
                ->select('unit_price', 'qty', 'item_name', 'value', 'unit_of_measures.name as uom')
                ->get();

            $purchase_order_arr["po_approvers"] = implode(" , ", Arr::flatten(purchase_order_current_approvers::join("users", "purchase_order_current_approvers.user_id", "users.id")->where("po_id", $po_id)->distinct("purchase_order_current_approvers.user_id")->select("name")->get()->toArray()));

            $company_details = company_details::first();

            if (!is_null($company_details)) {
                $purchase_order_arr["purchase"] = $company_details->company_name;


                if (trim($company_details->company_logo) != "") {
                    $purchase_order_arr["logo"] = public_path() . "" . str_replace("http://app.procinvent.co.ke", "", str_replace("http://procure.ke", "", str_replace(url('/') . "/logo/", "/logo/", $company_details->company_logo)));
                } else {
                    $purchase_order_arr["logo"] = "";
                }
            } else {
                $purchase_order_arr["purchase"] = "";
                $purchase_order_arr["logo"] = "";
            }

            $company_details = company_details::first();

            if (trim($company_details->company_name) == "Procure Test") {
                $purchase_order_arr["signature"] = public_path() . "/signature_tierdata.jpg";
                $purchase_order_arr["stamp"] = public_path() . "/stamp_tierdata.jpg";
            } else {
                $purchase_order_arr["signature"] = "";
                $purchase_order_arr["stamp"] = "";
            }

            $purchase_order_arr["company_details"] = $company_details;

            $supplier = suppliers::find($purchase_order->supplier_id);


            $approvers = purchase_order_current_approvers::join("users", "purchase_order_current_approvers.user_id", "users.id")->select("name", "e_signature", "approval_status", "purchase_order_current_approvers.updated_at", "job_title")->where("po_id", $po_id)->groupBy("user_id")->orderBy("approval_order", "asc")->get();

            $page_content = $this->generatePurchaseOrder($company_details, $page_content, $purchase_order_arr, $supplier, $approvers);

            return response()->json(array("content" => $page_content));

            //$pdf = PDF::loadView('purchase_order_custom_download', compact('page_content','purchase_order_arr'));

            //return PDF::loadView('purchase_order_download', compact('purchase_order_arr','company_details'))->save("purchase_order_downloads/".$purchase_order_arr["po_details"][0]->po_number.'-purchase_order.pdf')->download($purchase_order_arr["po_details"][0]->po_number.'-purchase_order.pdf');

            //return $pdf->download($purchase_order_arr["po_details"]->po_number . '-'.$company_details->company_name.'-purchase_order.pdf');

        }
    }

    public function generatePurchaseOrder($company_details, $page_content, $purchase_order_arr, $supplier, $approvers)
    {
        $tags = findAllTags($page_content);

        $tag_arr = array();

        $additional_fields = array();
        if (!is_null($purchase_order_arr["po_details"]->additional_fields)) {
            $additional_fields = json_decode($purchase_order_arr["po_details"]->additional_fields, true);
        }

        $supplier_additional_fields = array();

        if (!is_null($purchase_order_arr["po_details"]->additional_fields)) {
            $supplier_additional_fields = json_decode($supplier->additional_fields, true);
        }


        foreach ($tags as $tag) {

            $striped_tag_0 = trim(str_replace("]", "", str_replace("[", "", $tag[0])));

            if (!array_key_exists(1, $tag)) {
                $striped_tag_1 = "";
            } else {
                $striped_tag_1 = trim(str_replace("]", "", str_replace("[", "", $tag[1])));
            }

            if ($striped_tag_1 == "company_details") {

                if ($striped_tag_0 == "document_header") {
                    //$logo_src = public_path()."". str_replace("http://app.procinvent.co.ke","",str_replace("http://procure.ke","",str_replace(url('/')."/logo/","/logo/",$company_details->company_logo)));

                    $document_header = '<img style="height: 150px;width: 100%;" src="' . $company_details->company_logo . '" />';

                    array_push(
                        $tag_arr,
                        array(
                            $tag[0] => $document_header,
                            $tag[1] => ""
                        )
                    );
                }
            } else if ($striped_tag_1 == "users") {


                if ($striped_tag_0 == "signatures") {
                    $approvers_html = '<table border="1" style="width: 100%;">';

                    $date_submitted = Carbon::parse($purchase_order_arr["po_details"]->submitted_on)->format("d M Y");

                    $approvers_count = count($approvers) + 1;

                    $approvers_html .= '<tr><td style="font-size: 1.2em;padding-top:5px;padding-bottom: 5px;" colspan="' . $approvers_count . '"> <strong> Approved By </strong> </td></tr> <tr> <td><strong>Name: </strong>' . $purchase_order_arr["po_details"]->created_by . '  <br/> ' . $purchase_order_arr["po_details"]->job_title . ' <br/> <br/> <strong>Sign:</strong> <img style="height: 100px;width: 150px;" src="' . $purchase_order_arr["po_details"]->e_signature . '" /><br/> <strong>Date:</strong> ' . $date_submitted . '</td>';

                    foreach ($approvers as $approver) {

                        $signature = "";

                        if ($approver->approval_status == "approved") {

                            $signature = "";

                            $signature .= '<span ><strong>Name: </strong> ' . $approver->name . '</span> <br/> ' . $approver->job_title . '  <br/><br/>';


                            $signature .= '<strong>Sign: </strong> <img style="height: 100px;width: 150px;" src="' . $approver->e_signature . '" /> <br/>';

                            $approved_date = Carbon::parse($approver->updated_at)->format("d M Y");

                            $signature .= '<strong>Date: </strong> ' . $approved_date;
                        }


                        $approvers_html .= '<td>' . $signature . '</td>';
                    }

                    $approvers_html .= '</tr/></table>';

                    array_push(
                        $tag_arr,
                        array(
                            $tag[0] => $approvers_html,
                            $tag[1] => ""
                        )
                    );
                }
            } else if ($striped_tag_1 == "purchase_orders") {


                if ($striped_tag_0 == "po_number") {
                    array_push(
                        $tag_arr,
                        array(
                            $tag[0] => $purchase_order_arr["po_details"]->po_number,
                            $tag[1] => ""
                        )
                    );
                } else if ($striped_tag_0 == "current_date") {
                    array_push(
                        $tag_arr,
                        array(
                            $tag[0] => $purchase_order_arr["po_details"]->submitted_on,
                            $tag[1] => ""
                        )
                    );
                } else if ($striped_tag_0 == "Shipping_Method") {


                    if (isset($additional_fields["Shipping_Method"])) {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => $additional_fields["Shipping_Method"],
                                $tag[1] => ""
                            )
                        );
                    } else {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => "",
                                $tag[1] => ""
                            )
                        );
                    }
                } else if ($striped_tag_0 == "Delivery_date") {

                    if (isset($additional_fields["Delivery_date"])) {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => $additional_fields["Delivery_date"],
                                $tag[1] => ""
                            )
                        );
                    } else {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => "",
                                $tag[1] => ""
                            )
                        );
                    }
                } else if ($striped_tag_0 == "Payment_terms") {

                    if (isset($additional_fields["Payment_terms"])) {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => $additional_fields["Payment_terms"],
                                $tag[1] => ""
                            )
                        );
                    } else {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => "",
                                $tag[1] => ""
                            )
                        );
                    }
                } else if ($striped_tag_0 == "End_user") {

                    if (isset($additional_fields["End_user"])) {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => $additional_fields["End_user"],
                                $tag[1] => ""
                            )
                        );
                    } else {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => "",
                                $tag[1] => ""
                            )
                        );
                    }
                } else if ($striped_tag_0 == "Ultimate_destination") {

                    if (isset($additional_fields["Ultimate_destination"])) {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => $additional_fields["Ultimate_destination"],
                                $tag[1] => ""
                            )
                        );
                    } else {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => "",
                                $tag[1] => ""
                            )
                        );
                    }
                } else if ($striped_tag_0 == "Vendor_Ref_No") {

                    if (isset($additional_fields["Vendor_Ref No"])) {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => $additional_fields["Vendor_Ref No"],
                                $tag[1] => ""
                            )
                        );
                    } else {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => "",
                                $tag[1] => ""
                            )
                        );
                    }
                } else if ($striped_tag_0 == "Incoterm") {

                    if (isset($additional_fields["Vendor_Ref_No"])) {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => $additional_fields["Incoterm"],
                                $tag[1] => ""
                            )
                        );
                    } else {
                        array_push(
                            $tag_arr,
                            array(
                                $tag[0] => "",
                                $tag[1] => ""
                            )
                        );
                    }
                } else if ($striped_tag_0 == "items") {

                    $po_items = '<table style="margin-top:0px;width: 100%;border-collapse: collapse;" border="1">
                                <tr style="background-color: #f2f2f2;">
                                    <th>Item #</th>
                                    <th>Description</th>
                                     <th>Qty</th>
                                     <th>UoM</th>
                                   
                                    <th>Unit Price</th>
                                    <th>Tax</th>
                                    <th>Line Total</th>
                                </tr>
                                <tbody>';

                    $no = 1;
                    $total_tax = 0;
                    $sub_total = 0;
                    $total = 0;

                    foreach ($purchase_order_arr["items"] as $po_item) {

                        $po_items .= '<tr >
                                        <td >' . $no . '</td>
                                        <td >' . $po_item->item_name . '</td>
                                        <td >' . $po_item->qty . '</td>
                                        <td >' . $po_item->uom . '</td>
                                        
                                        <td >' . $purchase_order_arr["po_details"]->currency . ' ' . number_format($po_item->unit_price, 5) . '</td>
                                        <td >' . $po_item->value . ' %</td>
                                        <td >' . $purchase_order_arr["po_details"]->currency . ' ' . number_format($po_item->unit_price * $po_item->qty, 5) . '</td>
                    
                                    </tr>';

                        $sub_total += $po_item->unit_price * $po_item->qty;
                        $total_tax += ($po_item->value / 100) * ($po_item->unit_price * $po_item->qty);

                        $no++;
                    }
                    $po_items .= ' <tr style="background-color: #f2f2f2;">
                                <td colspan="6">
                                    <strong>GROSS TOTAL</strong>
                                </td>
                                <td style="text-align: right;">' . $purchase_order_arr["po_details"]->currency . ' ' . number_format($sub_total, 5) . ' </td>
                                </tr>
                                 <tr style="background-color: #f2f2f2;">
                                <td colspan="6">
                                    <strong>TAX</strong>
                                </td>
                                <td style="text-align: right;">' . $purchase_order_arr["po_details"]->currency . ' ' . number_format($total_tax, 5) . ' </td>
                                </tr>
                                <tr style="background-color: #f2f2f2;">
                                <td colspan="6">
                                    <strong>NET Total</strong>
                                </td>
                                <td style="text-align: right;">' . $purchase_order_arr["po_details"]->currency . ' ' . number_format($sub_total + $total_tax, 5) . ' </td>
                            </tr>';


                    array_push(
                        $tag_arr,
                        array(
                            $tag[0] => $po_items,
                            $tag[1] => ""
                        )
                    );
                }
            } else if ($striped_tag_1 == "suppliers") {
                if ($striped_tag_0 == "supplier_name") {

                    array_push(
                        $tag_arr,
                        array(
                            $tag[0] => $supplier->supplier_name,
                            $tag[1] => ""
                        )
                    );
                } else if ($striped_tag_0 == "email") {
                    array_push(
                        $tag_arr,
                        array(
                            $tag[0] => $supplier->email_address,
                            $tag[1] => ""
                        )
                    );
                } else if ($striped_tag_0 == "phone_number") {
                    array_push(
                        $tag_arr,
                        array(
                            $tag[0] => $supplier->phone_number,
                            $tag[1] => ""
                        )
                    );
                } else if ($striped_tag_0 == "Address") {
                    array_push(
                        $tag_arr,
                        array(
                            $tag[0] => isset($supplier_additional_fields["Address"]) ? $supplier_additional_fields["Address"] : "",
                            $tag[1] => ""
                        )
                    );
                }
            }
        }



        $template = replaceTagsWithValueLof($tag_arr, $page_content);


        return $template;
    }

    public function previewPurchaseOrder($po_id)
    {
        return view("html_purchase_order_download");
    }

    public function previewLoadingOrder($loading_order_id, $warehouse_id)
    {
        info("Loading order id: " . $loading_order_id . " Warehouse id: " . $warehouse_id);
        return view("html_preview_loading_order_download");
    }

    public function previewWarehousesales_order()
    {
        return view("html_preview_loading_order_download");
    }
    public function previewCustomerStatement($customer_id)
    {
        return view("html_customer_statement");
    }

    public function previewSalesOrder($sales_order_id)
    {
        return view("html_sales_order_download");
    }

    public function previewStockTransfer($stock_transfer_id)
    {
        return view("html_stock_transfer_download");
    }
}
