<?php

namespace App\Http\Controllers;

use App\approval_workflow_approver_departments;
use App\approval_workflow_approvers;
use App\approval_workflow_steps;
use App\approval_workflows;
use App\exchange_rates;
use App\budget;
use App\company_details;
use App\customers;
use App\department;
use App\department_employees;
use App\department_inventory;
use App\department_inventory_issues;
use App\employee_departments;
use App\employees;
use App\Exports\DailyStockExport;
use App\Exports\DepartmentRequestsReportExport;
use App\Exports\ExternalRequisitionExport;
use App\Exports\InventoryExport;
use App\Exports\QuotationExport;
use App\Exports\StockReportExport;
use App\Exports\VoidedStockExport;
use App\external_requisition_approval_list;
use App\external_requisition_approval_order;
use App\external_requisition_current_approvers;
use App\external_requisition_matrix;
use App\Imports\BudgetImport;
use App\Imports\InventoryImport;
use App\Imports\InventoryStockTakeImport;
use App\Imports\QuotationImport;
use App\inventory_history;
use App\inventory_item_request_skus;
use App\inventory_sku_history;
use App\inventory_skus;
use App\inventory_stock_history;
use App\inventory_stock_history_files;
use App\irf_approval_matrix;
use App\irf_comments_uploads;
use App\irf_quotation_files;
use App\irf_quotations;
use App\irf_request_taxes;
use App\Jobs\IRFApprovalRequestJob;
use App\Jobs\POGenerationRequestJob;
use App\loading_order_approvers;
use App\loading_order_comments;
use App\loading_order_files;
use App\Mail\ExternalRequisitionApproved;
use App\Mail\RequestRejected;
use App\purchase_order_current_approvers;
use App\purchase_order_items;
use App\stations;
use App\suppliers;
use App\User;
use App\user_roles;
use App\users;
use App\warehouses;
use http\Env\Response;
use Illuminate\Http\Request;
use App\inventory_items;
use App\inventory_item_requests;
use App\inventory_item_request_comments;
use App\inventory_requests;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Notifications\IRFApproved;
use App\inventory_group;
use App\Notifications\ReorderLevels;
use App\items_issued;
use App\pharmacy_items;
use App\pharmacy_items_issued;
use File;
use App\irf_item_requests;
use App\irf_item_request_comments;
use App\irf_requests;
use App\irf_status;
use App\sales_orders;
use App\stock_transfers;
use Illuminate\Support\Facades\Storage;
use PDF;
use Excel;
use App\Mail\ExternalRequisitionRejected;
use App\Mail\IRFApprovalRequest;
use App\Mail\POGenerationRequest;
use App\Mail\QuotationReminder;
use App\Jobs\ExternalRequisitionApprovedJob;
use App\Exports\ItemsIssuedExport;
use  Illuminate\Support\Arr;



class InventoryController extends Controller
{

    public function cancelStock(Request  $request)
    {

        try {

            $requestId = $request->id;
            DB::beginTransaction();

            $inventory_request = inventory_requests::find($requestId);
            $inventory_request->status = "cancelled";
            $inventory_request->save();

            $inventory_items = inventory_item_requests::where("inventory_request_id", $requestId)->get();

            foreach ($inventory_items as $item) {

                $inventory_item_obj =  inventory_items::find($item->item_id);
                $available_balance = $inventory_item_obj->available_balance;
                $inventory_item_obj->available_balance = $inventory_item_obj->available_balance + $item->quantity_requested;
                $inventory_item_obj->save();

                $inventory_stock = new inventory_stock_history();
                $inventory_stock->current_stock = $available_balance;
                $inventory_stock->num_of_items_added = $item->quantity_requested;
                $inventory_stock->inventory_item_id = $item->item_id;
                $inventory_stock->user_id = auth()->user()->id;
                $inventory_stock->comments = "From voided loading order";

                $inventory_stock->save();
            }



            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }
    public function getDailyStockReport()
    {
        return view("daily_stock_report");
    }

    public function getVoidedStockReport()
    {
        return view("voided_stock_report");
    }

    public function downloadDeliveryNote(Request  $request)
    {
        try {
            $loading_order = inventory_requests::find($request->id);

            if ($loading_order->delivery_note_downloaded == "yes") {
                throw new \Exception("Delivery note already downloaded");
            } else {
                $loading_order->delivery_note_downloaded = "yes";
                $loading_order->save();
            }


            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function downloadLoadingOrder(Request  $request)
    {
        try {
            $loading_order = inventory_requests::find($request->id);

            if ($loading_order->loading_order_downloaded == "yes") {
                throw new \Exception("Loading order already downloaded");
            } else {
                $loading_order->loading_order_downloaded = "yes";
                $loading_order->save();
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function deleteInventoryRequest($request_id)
    {

        try {
            inventory_requests::where(["id" => $request_id])->delete();

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }
    public function updateInventorySKUStock(Request  $request)
    {
        try {

            DB::beginTransaction();

            $inventory_history_id = inventory_history::create([
                "inventory_id" => $request->inventory_id,
                "lpo_no" => $request->lpo_no,
                "lpo_url" => $request->lpo_url,
                "user_id" => auth()->user()->id,
                "supplier_id" => $request->supplier
            ])->id;

            foreach ($request->new_inventories as $sku) {

                $inventory_sku = inventory_skus::find($sku["sku_id"]);

                $inventory_sku->qty += $sku["qty"];

                $inventory_sku->save();

                inventory_sku_history::create([
                    "sku_id" => $sku["sku_id"],
                    "qty" => $sku["qty"],
                    "inventory_history_id" => $inventory_history_id
                ]);
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }

    public function searchCustomer($keyword)
    {
        $customers = customers::where('company_name', 'like', '%' . $keyword . '%')->get();

        return response()->json($customers);
    }

    public function createCustomer(Request  $request)
    {
        try {
            $customer_exists = customers::where(["company_name" => $request->company_name, "email_address" => $request->email_address])->first();

            if ($customer_exists == null) {

                customers::create([
                    "company_name" => $request->company_name,
                    "name_of_customer" => $request->name_of_customer,
                    "phone_number" => $request->phone_number,
                    "acc_number" => $request->acc_number,
                    "email_address" => $request->email_address,
                    "credit_limit" => $request->credit_limit,
                    "credit_days" => $request->credit_days
                ]);

                return returnSuccessJson();
            } else {
                throw new \Exception("Customer with the same name already exists");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function editCustomer(Request  $request)
    {
        try {
            $customer_exists = customers::where(["company_name" => $request->company_name])->where("id", "!=", $request->id)->first();

            if ($customer_exists == null) {

                $customer = customers::find($request->id);

                $customer->company_name = $request->company_name;
                $customer->name_of_customer = $request->name_of_customer;
                $customer->phone_number = $request->phone_number;
                $customer->acc_number = $request->acc_number;
                $customer->email_address = $request->email_address;
                $customer->credit_limit = $request->credit_limit;
                $customer->credit_days = $request->credit_days;

                $customer->save();


                return returnSuccessJson();
            } else {
                throw new \Exception("Customer with the same name already exists");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getCustomers()
    {
        return customers::all();
    }

    public function customers()
    {
        return view("customers");
    }

    public function getStationsPage()
    {
        return view("stations");
    }

    // public function getDeliveryNotePage()
    // {
    //     return view("delivery_note");
    // }

    public function getDeliveryNotePage($loading_order_id, $warehouse_id)
    {
        return view("delivery_note");
    }

    public function invoices()
    {
        return view("invoices");
    }

    public function createInvoice()
    {
        return view("create_invoice");
    }

    public function archivePurchaseRequestBulk(Request $request)
    {
        try {

            foreach ($request->all() as $irf) {
                irf_requests::where("id", $irf["id"])->delete();
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }


    public function getPurchaseRequestsJsonArchived()
    {
        $irf_arr = array();


        $irfs_to_approve = array_unique(Arr::flatten(external_requisition_current_approvers::select("irf_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));


        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());



        if (in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {
            $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                ->orderBy("irf_requests.created_at", "desc")
                ->onlyTrashed()
                ->get();
        } else if (in_array("Approver", $user_roles)) {
            $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                ->orderBy("irf_requests.created_at", "desc")
                ->whereIn("irf_requests.id", $irfs_to_approve)
                ->onlyTrashed()
                ->get();
        } else {
            $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                ->where(['from_user_id' => auth()->user()->id])
                ->onlyTrashed()
                ->orderBy("irf_requests.created_at", "desc")
                ->get();
        }


        foreach ($irfs as $irf) {

            $status =  $irf->status;


            array_push($irf_arr, array(
                'id' => $irf->id,
                'status' => $status,
                'irf_no' => $irf->irf_no,
                'name' => $irf->name,
                'department_name' => $irf->department_name,
                'department_id' => $irf->department_id,
                'date_of_request' => Carbon::parse($irf->date_of_request)->format('d M Y'),
                'can_cancel' => auth()->user()->id == $irf->from_user_id ? true : false
            ));
        }


        return response()->json($irf_arr);
    }

    public function addIRFQuotationTax(Request $request)
    {
        try {

            $taxes = $request->taxes;

            irf_request_taxes::where("irf_id", $request->irf_id)->delete();

            foreach ($taxes as $tax) {

                //check if tax exists
                $tax_exists = irf_request_taxes::where(["irf_id" => $request->irf_id, "tax_id" =>  $tax["id"]])->count();

                if ($tax_exists < 1) {
                    irf_request_taxes::create(
                        array(
                            "irf_id" => $request->irf_id,
                            "tax_id" => $tax["id"]
                        )
                    );
                }
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }



    public function getLoadingOrderPage($loading_order)
    {
        return view("loading_order");
    }
    public function index()
    {
        return view('inventory');
    }

    public function getInventoryDashboard()
    {
        return view('inventory_dashboard');
    }

    public function getInventoryRequests()
    {
        return view('department_request');
    }

    public function lowInventoryItemsPage()
    {
        return view('low_inventory');
    }

    public function stockInventoryPage()
    {
        return view('stock');
    }


    public function getDeliveryReportPage()
    {
        return view('delivery_report');
    }

    public function getInventoryReportsPage()
    {
        return view('inventory_report');
    }
    public function pharmacy()
    {

        return view('pharmacy_inventory');
    }

    public function duplicatePR($action, $po_id)
    {
        if ($action == "edit") {
            return view('edit_irf');
        } else {
            return view('copy_irf');
        }
    }

    public function deletePR(Request $request)
    {
        try {

            irf_requests::where("id", $request->id)->delete();

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }
    public function getPharmacyItemsIssued()
    {
        $pharmacy_issues_arr = array();

        $pharmacy_issues = pharmacy_items_issued::leftJoin('users', 'pharmacy_items_issueds.employee_id', 'users.id')
            ->join('pharmacy_items', 'pharmacy_items_issueds.item_id', 'pharmacy_items.id')
            ->select('item_name', 'product_code', 'quantity_issued', 'hospital_no', 'issue_type', 'date_of_issue', 'name')
            ->paginate(10);


        foreach ($pharmacy_issues as $pharmacy_issue) {

            array_push($pharmacy_issues_arr, array(
                'item_name' => $pharmacy_issue["item_name"],
                'product_code' => $pharmacy_issue["product_code"],
                'quantity_issued' => $pharmacy_issue["quantity_issued"],
                'hospital_no' => $pharmacy_issue["hospital_no"],
                'issue_type' => $pharmacy_issue["issue_type"],
                'date_of_issue' => Carbon::parse($pharmacy_issue["date_of_issue"])->format('d M Y'),
                'name' => $pharmacy_issue["name"]
            ));
        }

        $response = [
            'pagination' => [
                'total' => $pharmacy_issues->total(),
                'per_page' => $pharmacy_issues->perPage(),
                'current_page' => $pharmacy_issues->currentPage(),
                'last_page' => $pharmacy_issues->lastPage(),
                'from' => $pharmacy_issues->firstItem(),
                'to' => $pharmacy_issues->lastItem()
            ],
            'data' => $pharmacy_issues_arr
        ];




        return response()->json($response);
    }
    public function addPharmacyItem()
    {
        return view('create_pharmacy_item');
    }
    public function createInventory()
    {
        return view('create_inventory_item');
    }

    public function itemsRequest()
    {
        return view('items_request');
    }

    public function editInventoryItem($item_id)
    {
        return view('edit_inventory_item');
    }

    public function editPharmacyItem($item_id)
    {
        return view('edit_pharmacy_item');
    }

    public function saveImportInventoryData(Request $request)
    {

        $insert = array();

        try {
            if ($request->hasFile('inventory_file')) {

                $extension = File::extension($request->inventory_file->getClientOriginalName());
                info($extension);

                if ($extension == "xlsx" || $extension == "xls" || $extension == "csv") {

                    $image = $request->file('inventory_file');

                    $photoName = uniqid() . '.' . $image->getClientOriginalExtension();

                    $destinationPath =  storage_path('/app');

                    $image->move($destinationPath, $photoName);

                    Excel::import(new InventoryImport(), $photoName);
                    info('here');

                    session()->flash("message", "Success! Products added to inventory.");

                    return redirect()->route("inventory");
                } else {
                    return back()->withErrors([
                        "message" => "Wrong file extension. Please use an excel file"
                    ]);
                }
            } else {
                return back()->withErrors([
                    "message" => "An error occurred. Please try again"
                ]);
            }
        } catch (\Exception $e) {
            info($e);

            DB::rollBack();

            return back()->withErrors([
                "message" => $e->getMessage()
            ]);
        }
    }

    public function importStockTake(Request $request)
    {

        $insert = array();

        try {
            if ($request->hasFile('inventory_file')) {

                $extension = File::extension($request->inventory_file->getClientOriginalName());

                if ($extension == "xlsx" || $extension == "xls" || $extension == "csv") {

                    $image = $request->file('inventory_file');

                    $photoName = uniqid() . '.' . $image->getClientOriginalExtension();

                    $destinationPath =  storage_path('/app');

                    $image->move($destinationPath, $photoName);

                    Excel::import(new InventoryStockTakeImport(), $photoName);

                    return returnSuccessJson();
                } else {
                    throw new \Exception("File extension not supported");
                }
            } else {

                throw new \Exception("An error occurred. Please try again");
            }
        } catch (\Exception $e) {

            return returnFailureJson($e->getMessage());
        }
    }

    public function saveInventoryItem(Request $request)
    {

        $inventory_response = $this->createInventoryItem($request->inventory_item, $request->opening_stock, $request->reorder_level, $request->warehouse, $request->description, $request->inventory_group, $request->skus, $request->has_skus, $request->uom, $request->product_code, $request->pack_size, $request->cost);

        if ($inventory_response["success"]) {
            return returnSuccessJson();
        } else {
            return returnFailureJson($inventory_response["message"]);
        }
    }



    public function getSKUNumber($inventory_group_id)
    {
        $sku  = "";
        $last_item_inserted = inventory_items::where("inventory_group_id", $inventory_group_id)->get();
        $inventory_group = inventory_group::find($inventory_group_id);

        if (!empty($last_item_inserted)) {
            $last_inserted_item_increment = count($last_item_inserted) + 1;
            $sku = $inventory_group->name[0] . "00" . $last_inserted_item_increment;
        } else {
            $sku = $inventory_group[0] . "001";
        }

        return $sku;
    }



    public function savePharmacyImportData(Request $request)
    {

        $insert = array();

        try {
            if ($request->hasFile('inventory_file')) {

                $extension = File::extension($request->inventory_file->getClientOriginalName());

                if ($extension == "xlsx" || $extension == "xls" || $extension == "csv") {

                    $path = $request->inventory_file->getRealPath();
                    $data = Excel::load($path, function ($reader) {
                    })->get();
                    if (!empty($data) && $data->count()) {

                        foreach ($data as $key => $value) {

                            array_push($insert, array(
                                'item_name' => $value->name,
                                'opening_stock' => intval($value->opening_stock),
                                'available_balance' => intval($value->opening_stock),
                                'reorder_level' => intval($value->reorder_level),
                                'warehouse_id' => intval($value->warehouse_id),
                                'description' => $value->description,
                                'user_id' => auth()->user()->id,
                                'inventory_group_id' => intval($value->inventory_group_id),
                                'product_code' => $value->sku,
                                'created_at' => now()->toDateTimeString(),
                                'updated_at' => now()->toDateTimeString()
                            ));
                        }
                    }

                    DB::beginTransaction();

                    pharmacy_items::insert($insert);

                    DB::commit();

                    session()->flash("message", "Success! New items added to pharmacy inventory.");

                    return redirect()->route("pharmacy");
                } else {
                    return back()->withErrors([
                        "message" => "Wrong file extension. Please use an excel file"
                    ]);
                }
            } else {
                return back()->withErrors([
                    "message" => "An error occurred. Please try again"
                ]);
            }
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->withErrors([
                "message" => $e->getMessage()
            ]);
        }
    }

    public function savePharmacyItem(Request $request)
    {
        $inventory_item = $request->inventory_item;
        $opening_stock = $request->opening_stock;
        $reorder_level = $request->reorder_level;
        $warehouse = $request->warehouse;
        $description = $request->description;
        $inventory_group = $request->inventory_group;
        $sku = $request->sku;

        $expiration_date_arr = explode("/", $request->expiration_date);

        $expiration_date = $expiration_date_arr[2] . "-" . $expiration_date_arr[0] . '-' . $expiration_date_arr[1];



        $inventory_createRequestresponse = $this->createPharmacyItem($inventory_item, $opening_stock, $reorder_level, $warehouse, $description, $inventory_group, $sku, $expiration_date);

        if ($inventory_response["success"]) {
            session()->flash("message", "Success! New item added to pharmacy inventory.");

            return redirect()->route("pharmacy");
        } else {
            return back()->withErrors([
                "message" => $inventory_response["message"]
            ]);
        }
    }


    public function getInventoryItems()
    {
        $modified_inventory_items = array();
        $conditions_arr = array();
        $roles = collect(user_roles::where(["user_id" => auth()->user()->id])->select("role")->get()->toArray())->mapWithKeys(function ($role) {
            return $role;
        });

        if (in_array("Inventory Team Member", Arr::flatten($roles))) {
            $conditions_arr["warehouse_id"] = 2;
        }

        $inventory_items = inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
            ->select('item_name', 'product_code', 'initial_cost', 'opening_stock', 'reorder_level', 'name', 'inventory_items.created_at', 'inventory_items.id', 'available_balance', 'currency', 'initial_cost', 'has_skus', "pack_size", "pieces")
            ->where($conditions_arr)
            ->orderBy('inventory_items.item_name', 'asc')
            ->paginate(20);

        $total_count = 0;

        foreach ($inventory_items as $inventory_item) {
            $sku_arr = array();

            if (!is_null($inventory_item["has_skus"]) && $inventory_item["has_skus"] == "yes") {
                $sku_arr = inventory_skus::where(["inventory_id" => $inventory_item["id"]])->get()->toArray();
            }

            array_push($modified_inventory_items, array(
                "id" => $inventory_item["id"],
                "has_skus" => is_null($inventory_item["has_skus"]) ? "no" : "yes",
                "item_name" => $inventory_item["item_name"],
                "skus" => $sku_arr,
                "product_code" => $inventory_item["product_code"],
                "opening_stock" => $inventory_item["opening_stock"],
                "reorder_level" => $inventory_item["reorder_level"],
                "warehouse" => $inventory_item["name"],
                "pack_size" => $inventory_item["pack_size"],
                "pieces" => $inventory_item["pieces"],
                "stock_holding_days" => Carbon::parse($inventory_item["created_at"])->diffInDays(Carbon::now()),
                "created_at" => Carbon::parse($inventory_item["created_at"])->format('d M Y'),
                "available_balance" => $inventory_item["available_balance"],
                "currency" => $inventory_item["currency"],
                "initial_cost" => number_format($inventory_item["initial_cost"])
            ));

            $total_count++;
        }

        $response = [
            'pagination' => [
                'total' => $inventory_items->total(),
                'per_page' => $inventory_items->perPage(),
                'current_page' => $inventory_items->currentPage(),
                'last_page' => $inventory_items->lastPage(),
                'from' => $inventory_items->firstItem(),
                'to' => $inventory_items->lastItem()
            ],
            'data' => $modified_inventory_items,
            'total_count' => $total_count
        ];

        return response()->json($response);
    }

    public function getAllInventoryItems()
    {
        $modified_inventory_items = array();

        $modified_inventory_items["items"] = array();

        $modified_inventory_items["total_cost"] = 0;

        $inventory_items = inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
            ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'inventory_items.created_at', 'inventory_items.id', 'available_balance', 'currency', 'initial_cost', 'has_skus', "pack_size")
            ->orderBy('item_name', 'asc')
            ->get();



        foreach ($inventory_items as $inventory_item) {

            array_push($modified_inventory_items["items"], array(
                "id" => $inventory_item["id"],
                "has_skus" => is_null($inventory_item["has_skus"]) ? "no" : "yes",
                "item_name" => $inventory_item["item_name"],
                "product_code" => $inventory_item["product_code"],
                "opening_stock" => $inventory_item["opening_stock"],
                "reorder_level" => $inventory_item["reorder_level"],
                "warehouse" => $inventory_item["name"],
                "pack_size" => $inventory_item["pack_size"],
                "stock_holding_days" => Carbon::parse($inventory_item["created_at"])->diffInDays(Carbon::now()),
                "created_at" => Carbon::parse($inventory_item["created_at"])->format('d M Y'),
                "available_balance" => $inventory_item["available_balance"],
                "currency" => $inventory_item["currency"],
                "initial_cost" => number_format($inventory_item["initial_cost"])
            ));
        }

        $modified_inventory_items["total_cost"] = number_format($modified_inventory_items["total_cost"]);

        return response()->json($modified_inventory_items);
    }

    public function filterInventoryGroup($inventory_group_id)
    {
        $modified_inventory_items = array();

        $inventory_items = inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
            ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'inventory_items.created_at', 'inventory_items.id', 'available_balance', 'currency', 'initial_cost')
            ->orderBy('inventory_items.item_name', 'asc')
            ->where('inventory_group_id', $inventory_group_id)
            ->get();


        foreach ($inventory_items as $inventory_item) {
            array_push($modified_inventory_items, array(
                "id" => $inventory_item["id"],
                "item_name" => $inventory_item["item_name"],
                "product_code" => $inventory_item["product_code"],
                "opening_stock" => $inventory_item["opening_stock"],
                "reorder_level" => $inventory_item["reorder_level"],
                "name" => $inventory_item["name"],
                "created_at" => Carbon::parse($inventory_item["created_at"])->format('d M Y'),
                "available_balance" => $inventory_item["available_balance"],
                "currency" => $inventory_item["currency"],
                "initial_cost" => number_format($inventory_item["initial_cost"])

            ));
        }

        return response()->json($modified_inventory_items);
    }

    public function getLowInventoryItems()
    {
        $modified_inventory_items = array();

        $inventory_items = inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
            ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'inventory_items.created_at', 'inventory_items.id', 'available_balance', 'currency', 'initial_cost')
            ->whereColumn('reorder_level', '>', 'available_balance')
            ->orderBy('inventory_items.item_name', 'asc')
            ->paginate(10);


        foreach ($inventory_items as $inventory_item) {
            array_push($modified_inventory_items, array(
                "id" => $inventory_item["id"],
                "item_name" => $inventory_item["item_name"],
                "product_code" => $inventory_item["product_code"],
                "opening_stock" => $inventory_item["opening_stock"],
                "reorder_level" => $inventory_item["reorder_level"],
                "name" => $inventory_item["name"],
                "created_at" => Carbon::parse($inventory_item["created_at"])->format('d M Y'),
                "available_balance" => $inventory_item["available_balance"],
                "currency" => $inventory_item["currency"],
                "initial_cost" => number_format($inventory_item["initial_cost"])

            ));
        }

        $response = [
            'pagination' => [
                'total' => $inventory_items->total(),
                'per_page' => $inventory_items->perPage(),
                'current_page' => $inventory_items->currentPage(),
                'last_page' => $inventory_items->lastPage(),
                'from' => $inventory_items->firstItem(),
                'to' => $inventory_items->lastItem()
            ],
            'data' => $modified_inventory_items
        ];

        return response()->json($response);
    }


    public function getDepartmentInventoryItems()
    {

        $department_obj = new DepartmentController();

        $user = User::find(auth()->user()->id);
        $department_hod = $department_obj->getDepartmentHOD($user);



        $inventory_items = department_inventory::join('inventory_items', 'department_inventories.item_id', '=', 'inventory_items.id')
            ->select('item_name', 'product_code', 'department_inventories.opening_stock', 'department_inventories.created_at', 'department_inventories.id', 'department_inventories.available_stock', 'inventory_items.id as item_id', 'expiration_date')
            ->orderBy('department_inventories.id', 'desc')
            ->where(["department_id" => $department_hod[0]->id])
            ->paginate(10);

        $response = [
            'pagination' => [
                'total' => $inventory_items->total(),
                'per_page' => $inventory_items->perPage(),
                'current_page' => $inventory_items->currentPage(),
                'last_page' => $inventory_items->lastPage(),
                'from' => $inventory_items->firstItem(),
                'to' => $inventory_items->lastItem()
            ],
            'data' => $inventory_items
        ];

        return response()->json($response);
    }

    public function searchDepartmentInventoryItem($keyword)
    {
        $department_obj = new DepartmentController();

        $user = User::find(auth()->user()->id);
        $department_hod = $department_obj->getDepartmentHOD($user);



        $inventory_items = department_inventory::join('inventory_items', 'department_inventories.item_id', '=', 'inventory_items.id')
            ->select('item_name', 'product_code', 'department_inventories.opening_stock', 'department_inventories.created_at', 'department_inventories.id', 'department_inventories.available_stock')
            ->orderBy('department_inventories.id', 'desc')
            ->where(["department_id" => $department_hod[0]->id])
            ->where('item_name', 'like', '%' . $keyword . '%')
            ->paginate(10);

        $response = [
            'pagination' => [
                'total' => $inventory_items->total(),
                'per_page' => $inventory_items->perPage(),
                'current_page' => $inventory_items->currentPage(),
                'last_page' => $inventory_items->lastPage(),
                'from' => $inventory_items->firstItem(),
                'to' => $inventory_items->lastItem()
            ],
            'data' => $inventory_items
        ];

        return response()->json($response);
    }

    public function getUnpaginatedInventoryItems()
    {
        $inventory_items = inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
            ->leftJoin('inventory_histories', 'inventory_histories.inventory_id', '=', 'inventory_items.id')
            ->leftJoin('unit_of_measures', 'unit_of_measures.id', '=', 'inventory_items.uom')
            ->select(
                'inventory_items.pack_size',
                'inventory_items.pieces',
                'inventory_items.item_name',
                'inventory_items.initial_cost',
                'inventory_items.product_code',
                'inventory_items.opening_stock',
                'inventory_items.reorder_level',
                'warehouses.name',
                'inventory_items.created_at',
                'inventory_items.id',
                'inventory_items.available_balance',
                'inventory_items.has_skus',
                'inventory_items.uom',
                'unit_of_measures.name AS uom_name',
                'inventory_items.warehouse_id'
            )
            ->orderBy('inventory_items.id', 'desc')
            ->get();

        $inventory_item_arr = [];

        foreach ($inventory_items as $inventory_item) {
            $itemData = $inventory_item->toArray();
            $itemData['histories'] = [];

            // Fetching stock histories using getInventoryDetails function
            $stock_histories = $this->getInventoryDetails($inventory_item->id)->original['stock_histories'];
            $itemData['histories'] = $stock_histories;

            $inventory_item_arr[] = $itemData;
        }

        return response()->json($inventory_item_arr);
    }


    public function getPharmacyInventoryItems()
    {
        $inventory_items = pharmacy_items::join('warehouses', 'warehouses.id', '=', 'pharmacy_items.warehouse_id')
            ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'pharmacy_items.created_at', 'pharmacy_items.id', 'available_balance')
            ->orderBy('pharmacy_items.id', 'desc')
            ->paginate(10);


        $response = [
            'pagination' => [
                'total' => $inventory_items->total(),
                'per_page' => $inventory_items->perPage(),
                'current_page' => $inventory_items->currentPage(),
                'last_page' => $inventory_items->lastPage(),
                'from' => $inventory_items->firstItem(),
                'to' => $inventory_items->lastItem()
            ],
            'data' => $inventory_items
        ];

        return response()->json($response);
    }

    public function getInventoryItemsArr()
    {
        return inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
            ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'inventory_items.created_at', 'inventory_items.id', 'available_balance')
            ->whereRaw('inventory_items.available_balance <= inventory_items.reorder_level')
            ->limit(5)
            ->get()->toArray();
    }

    public function getAllIRFs()
    {
        return view('irfs');
    }

    public function createIRF()
    {
        return view('create_irf');
    }

    public function createRequest()
    {
        return view('create_request');
    }

    public function createTempRequest()
    {
        return view('create_temp_request');
    }


    public function getInventoryRequest()
    {
        return view('create_internal_request');
    }

    public function getInternalRequest()
    {
        return view('requests');
    }

    public function importDataInventory()
    {
        return view('import_inventory');
    }

    public function importStockPage()
    {
        return view('import_stock');
    }

    public function importDataPharmacyInventory()
    {
        return view('import_pharmacy');
    }

    public function getInternalRequests()
    {

        $inventory_requests_arr = array();

        //View Overral IRF

        $user = User::find(auth()->user()->id);

        if ($user->can('View Overral IRF')) {

            $inventory_requests = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                ->select('date_of_request', 'status', 'date_of_approval', 'name', 'inventory_requests.id'/*,'inventory_requests.comments'*/)
                ->orderBy('inventory_requests.created_at', 'desc')
                ->paginate(10);
        } else {
            $inventory_requests = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                ->select('date_of_request', 'status', 'date_of_approval', 'name', 'inventory_requests.id'/*,'inventory_requests.comments'*/)
                ->where(['from_user_id' => auth()->user()->id])
                ->orderBy('inventory_requests.created_at', 'desc')
                ->paginate(10);
        }

        foreach ($inventory_requests as $inventory_request) {
            //get inventory items
            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->where(["inventory_request_id" => $inventory_request->id])
                ->select('item_name', 'quantity_requested')

                ->get()
                ->toArray();

            array_push($inventory_requests_arr, array(
                "date_of_request" => Carbon::parse($inventory_request->date_of_request)->format('d M Y'),
                "status" => $inventory_request->status,
                "date_of_approval" => $inventory_request->date_of_approval,
                "name" => $inventory_request->name,
                "inventory_items" => $inventory_items,
                "id" => $inventory_request->id
                //"comments" => $inventory_request->comments
            ));
        }


        $response = [
            'pagination' => [
                'total' => $inventory_requests->total(),
                'per_page' => $inventory_requests->perPage(),
                'current_page' => $inventory_requests->currentPage(),
                'last_page' => $inventory_requests->lastPage(),
                'from' => $inventory_requests->firstItem(),
                'to' => $inventory_requests->lastItem()
            ],
            'data' => $inventory_requests_arr
        ];

        return response()->json($response);
    }

    public function exportDepartmentRequests($from_date, $to_date, $department)
    {

        return (new DepartmentRequestsReportExport($from_date, $to_date, $department))->download('department_requests.xlsx');
    }

    public function exportStockTake()
    {

        return (new StockReportExport())->download('stock_take.xlsx');
    }


    public function downloadDepartmentRequestsReport($from_date, $to_date, $department)
    {

        $requests = array();

        $requests["from"] = "---";
        $requests["to"]   = "---";

        $inventory_requests_arr =  array();

        if ($from_date == "no_date" && $to_date == "no_date") {

            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('item_name', 'quantity_requested', 'inventory_request_id', 'inventory_item_requests.created_at')
                ->orderBy("inventory_item_requests.created_at", "desc")
                ->get()
                ->toArray();
        } else {

            $requests["from"] = $from_date;
            $requests["to"]   = $to_date;

            $from_date_arr = explode("-", $from_date);
            $to_date_arr = explode("-", $to_date);

            $from_date_formatted = $from_date_arr[2] . "-" . $from_date_arr[0] . "-" . $from_date_arr[1];
            $to_date_formatted = $to_date_arr[2] . "-" . $to_date_arr[0] . "-" . $to_date_arr[1];

            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('item_name', 'quantity_requested', 'inventory_request_id', 'inventory_item_requests.created_at')
                ->where('inventory_item_requests.created_at', '>=', $from_date_formatted)
                ->where('inventory_item_requests.created_at', '<=', $to_date_formatted)
                ->get()
                ->toArray();
        }


        foreach ($inventory_items as $inventory_item) {
            //get inventory items

            //get department and user

            if ($department == "all") {
                $inventory_request_obj = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'inventory_requests.department_id')
                    ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                    ->select("department_name", "name")
                    ->get();
            } else {
                $inventory_request_obj = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'inventory_requests.department_id')
                    ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                    ->where(["departments.id" => $department])
                    ->select("department_name", "name")
                    ->get();
            }

            if (count($inventory_request_obj) > 0) {
                array_push($inventory_requests_arr, array(
                    "item_name" => $inventory_item["item_name"],
                    "quantity_requested" => $inventory_item["quantity_requested"],
                    "created_at" => Carbon::parse($inventory_item["created_at"])->format('d M Y'),
                    "department_name" => $inventory_request_obj[0]->department_name,
                    "name" => $inventory_request_obj[0]->name,
                ));
            }
        }


        $requests["requests"] = $inventory_requests_arr;


        $pdf = PDF::loadView('department_request_report_download', compact('requests'));

        return $pdf->download('department_request_report.pdf');
    }

    public function getDepartmentRequests(Request $request)
    {
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $department = $request->department_id;

        $inventory_requests_arr =  array();

        if ($from_date == "no_date" && $to_date == "no_date") {

            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('item_name', 'quantity_requested', 'inventory_request_id', 'inventory_item_requests.created_at')
                ->orderBy("inventory_item_requests.created_at", "desc")
                ->get()
                ->toArray();
        } else {

            $from_date_arr = explode("/", $from_date);
            $to_date_arr = explode("/", $to_date);

            $from_date_formatted = $from_date_arr[2] . "-" . $from_date_arr[0] . "-" . $from_date_arr[1];
            $to_date_formatted = $to_date_arr[2] . "-" . $to_date_arr[0] . "-" . $to_date_arr[1];

            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('item_name', 'quantity_requested', 'inventory_request_id', 'inventory_item_requests.created_at')
                ->where('inventory_item_requests.created_at', '>=', $from_date_formatted)
                ->where('inventory_item_requests.created_at', '<=', $to_date_formatted)
                ->orderBy("inventory_item_requests.created_at", "desc")
                ->get()
                ->toArray();
        }



        foreach ($inventory_items as $inventory_item) {
            //get inventory items

            //get department and user

            if ($department == "all") {
                $inventory_request_obj = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'inventory_requests.department_id')
                    ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                    ->select("department_name", "name")
                    ->get();
            } else {
                $inventory_request_obj = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'inventory_requests.department_id')
                    ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                    ->where(["departments.id" => $department])
                    ->select("department_name", "name")
                    ->get();
            }

            if (count($inventory_request_obj) > 0) {
                array_push($inventory_requests_arr, array(
                    "item_name" => $inventory_item["item_name"],
                    "quantity_requested" => $inventory_item["quantity_requested"],
                    "created_at" => Carbon::parse($inventory_item["created_at"])->format('d M Y'),
                    "department_name" => $inventory_request_obj[0]->department_name,
                    "name" => $inventory_request_obj[0]->name,
                ));
            }
        }


        /*foreach ($inventory_requests as $inventory_request){
            //get inventory items


            array_push($inventory_requests_arr, array(
                "date_of_request" => Carbon::parse($inventory_request->date_of_request)->format('d M Y') ,
                "status" => $inventory_request->status,
                "date_of_approval" => $inventory_request->date_of_approval,
                "name" => $inventory_request->name,
                "inventory_items" => $inventory_items,
                "id" => $inventory_request->id
            ));

        }


        $response = [
            'pagination' => [
                'total' => $inventory_requests->total(),
                'per_page' => $inventory_requests->perPage(),
                'current_page' => $inventory_requests->currentPage(),
                'last_page' => $inventory_requests->lastPage(),
                'from' => $inventory_requests->firstItem(),
                'to' => $inventory_requests->lastItem()
            ],
            'data' => $inventory_requests_arr
        ];*/

        return response()->json($inventory_requests_arr);
    }

    public function getExpenditureReport(Request $request)
    {
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $department = $request->department_id;


        $inventory_requests_arr =  array();

        $unique_items = array();

        if ($from_date == "no_date" && $to_date == "no_date") {

            $inventory_requests = inventory_requests::where("status", "issued")->pluck('id');

            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('item_name', 'quantity_requested', 'inventory_request_id', 'inventory_item_requests.created_at', 'item_id', 'initial_cost')
                ->whereIn("inventory_request_id", $inventory_requests)
                ->orderBy("inventory_item_requests.created_at", "desc")
                ->get()
                ->toArray();
        } else {

            $from_date_arr = explode("/", $from_date);
            $to_date_arr = explode("/", $to_date);

            $from_date_formatted = $from_date_arr[2] . "-" . $from_date_arr[0] . "-" . $from_date_arr[1];
            $to_date_formatted = $to_date_arr[2] . "-" . $to_date_arr[0] . "-" . $to_date_arr[1];

            $inventory_requests = inventory_requests::where("status", "issued")
                ->where('date_of_request', '>=', $from_date_formatted)
                ->where('date_of_request', '<=', $to_date_formatted)
                ->pluck('id');

            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('item_name', 'quantity_requested', 'inventory_request_id', 'inventory_item_requests.created_at', 'item_id', 'initial_cost')
                ->whereIn("inventory_request_id", $inventory_requests)
                ->orderBy("inventory_item_requests.created_at", "desc")
                ->get()
                ->toArray();
        }

        foreach ($inventory_items as $inventory_item) {
            if (!array_key_exists($inventory_item["item_id"], $unique_items)) {

                if ($department == "all") {
                    $inventory_request_obj = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                        ->join('departments', 'departments.id', '=', 'inventory_requests.department_id')
                        ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                        ->select("department_name", "name")
                        ->get();
                } else {
                    $inventory_request_obj = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                        ->join('departments', 'departments.id', '=', 'inventory_requests.department_id')
                        ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                        ->where(["departments.id" => $department])
                        ->select("department_name", "name")
                        ->get();
                }

                if (count($inventory_request_obj) > 0) {

                    $unique_items[$inventory_item["item_id"]] = array(
                        "item_name" => $inventory_item["item_name"],
                        "department_name" => $inventory_request_obj[0]->department_name,
                        "quantity_requested" => $inventory_item["quantity_requested"],
                        "inventory_request_id" => $inventory_item["inventory_request_id"],
                        "unit_cost" => $inventory_item["initial_cost"],
                        "item_id" => $inventory_item["item_id"]
                    );
                }
            } else {
                $unique_items[$inventory_item["item_id"]]["quantity_requested"] += $inventory_item["quantity_requested"];
            }
        }

        return response()->json(array_values($unique_items));
    }


    public function downloadExpenditureReport($from_date, $to_date, $department)
    {

        $requests = array();

        $requests["from"] = "---";
        $requests["to"]   = "---";

        $inventory_requests_arr =  array();


        if ($from_date == "no_date" && $to_date == "no_date") {

            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('item_name', 'quantity_requested', 'inventory_request_id', 'inventory_item_requests.created_at', 'item_id', 'initial_cost')
                ->orderBy("inventory_item_requests.created_at", "desc")
                ->get()
                ->toArray();
        } else {

            $requests["from"] = $from_date;
            $requests["to"]   = $to_date;

            $from_date_arr = explode("-", $from_date);
            $to_date_arr = explode("-", $to_date);

            $from_date_formatted = $from_date_arr[2] . "-" . $from_date_arr[0] . "-" . $from_date_arr[1];
            $to_date_formatted = $to_date_arr[2] . "-" . $to_date_arr[0] . "-" . $to_date_arr[1];

            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('item_name', 'quantity_requested', 'inventory_request_id', 'inventory_item_requests.created_at', 'item_id', 'initial_cost')
                ->where('inventory_item_requests.created_at', '>=', $from_date_formatted)
                ->where('inventory_item_requests.created_at', '<=', $to_date_formatted)
                ->orderBy("inventory_item_requests.created_at", "desc")
                ->get()
                ->toArray();
        }


        foreach ($inventory_items as $inventory_item) {
            if (!array_key_exists($inventory_item["item_id"], $inventory_requests_arr)) {

                if ($department == "all") {
                    $inventory_request_obj = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                        ->join('departments', 'departments.id', '=', 'inventory_requests.department_id')
                        ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                        ->select("department_name", "name")
                        ->get();
                } else {
                    $inventory_request_obj = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                        ->join('departments', 'departments.id', '=', 'inventory_requests.department_id')
                        ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                        ->where(["departments.id" => $department])
                        ->select("department_name", "name")
                        ->get();
                }

                if (count($inventory_request_obj) > 0) {

                    $inventory_requests_arr[$inventory_item["item_id"]] = array(
                        "item_name" => $inventory_item["item_name"],
                        "department_name" => $inventory_request_obj[0]->department_name,
                        "quantity_requested" => $inventory_item["quantity_requested"],
                        "inventory_request_id" => $inventory_item["inventory_request_id"],
                        "unit_cost" => $inventory_item["initial_cost"],
                        "item_id" => $inventory_item["item_id"]
                    );
                }
            } else {
                $inventory_requests_arr[$inventory_item["item_id"]]["quantity_requested"] += $inventory_item["quantity_requested"];
            }
        }


        $requests["requests"] = $inventory_requests_arr;


        $pdf = PDF::loadView('expenditure_report_download', compact('requests'));

        return $pdf->download('expenditure_request_report.pdf');
    }

    public function searchPRByKeyword($keyword)
    {

        $irf_arr = array();
        $user = User::find(auth()->user()->id);

        $irfs_to_approve = array_unique(Arr::flatten(external_requisition_current_approvers::select("irf_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));


        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        $irfs = array();


        if (in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {
            $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                ->orderBy("irf_requests.created_at", "desc")
                ->where("irf_keywords", "LIKE", "%" . $keyword . "%")
                ->paginate(10);
        } else if (in_array("Approver", $user_roles)) {
            $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                ->orderBy("irf_requests.created_at", "desc")
                ->whereIn("irf_requests.id", $irfs_to_approve)
                ->where("irf_keywords", "LIKE", "%" . $keyword . "%")
                ->paginate(10);
        } else {
            $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                ->orderBy("irf_requests.created_at", "desc")
                ->where(['from_user_id' => auth()->user()->id])
                ->where("irf_keywords", "LIKE", "%" . $keyword . "%")
                ->paginate(10);
        }






        foreach ($irfs as $irf) {

            $status =  $irf->status;

            if ($irf->status == "pending") {
                $next_approver = $this->getNextApprover($irf->id);




                if (!is_null($next_approver)) {
                    $status = $status . " - " . $next_approver->name;
                }
            }

            array_push($irf_arr, array(
                'id' => $irf->id,
                'status' => $status,
                'irf_no' => $irf->irf_no,
                'name' => $irf->name,
                'department_name' => $irf->department_name,
                'department_id' => $irf->department_id,
                'date_of_request' => Carbon::parse($irf->date_of_request)->format('d M Y'),
                'can_cancel' => auth()->user()->id == $irf->from_user_id ? true : false
            ));
        }

        $response = [
            'pagination' => [
                'total' => $irfs->total(),
                'per_page' => $irfs->perPage(),
                'current_page' => $irfs->currentPage(),
                'last_page' => $irfs->lastPage(),
                'from' => $irfs->firstItem(),
                'to' => $irfs->lastItem()
            ],
            'data' => $irf_arr,
            'can_raise_irf' => $user->can('Raise IRF'),
            'approve_irf' => ($user->can('Approve IRF FIN') || $user->can('Approve IRF SM') || $user->can('Approve IRF PROC') || $user->can('Approve IRF OPS')) ? true : false
        ];

        return response()->json($response);
    }

    public function getIRFRequests($status, $duration)
    {

        $irf_arr = array();
        $user = User::find(auth()->user()->id);


        $irfs_to_approve = array_unique(Arr::flatten(external_requisition_current_approvers::select("irf_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));




        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        $irfs = array();



        if ($duration != "all") {
            $from_date = Carbon::now()->subDays($duration)->toDateString();
            $to_date = Carbon::now()->toDateString();
            $dates_arr = array($from_date, $to_date);
        } else {
            $from_date = Carbon::now()->subYears(20)->toDateString();
            $to_date = Carbon::now()->toDateString();
            $dates_arr = array($from_date, $to_date);
        }



        if (in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {
            if ($status == "all") {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->leftJoin("purchase_orders", "irf_requests.id", "purchase_orders.irf_id")
                    ->select("purchase_orders.id as po_id", "irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                    ->orderBy("irf_requests.created_at", "desc")
                    ->whereBetween("date_of_request", $dates_arr)
                    ->paginate(20);
            } else {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->leftJoin("purchase_orders", "irf_requests.id", "purchase_orders.irf_id")
                    ->select("purchase_orders.id as po_id", "irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                    ->orderBy("irf_requests.created_at", "desc")
                    ->where(["irf_requests.status" => $status])
                    ->whereBetween("date_of_request", $dates_arr)
                    ->paginate(20);
            }
        } else if (in_array("Approver", $user_roles)) {

            if ($status == "all") {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->leftJoin("purchase_orders", "irf_requests.id", "purchase_orders.irf_id")
                    ->select("purchase_orders.id as po_id", "irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                    ->orderBy("irf_requests.created_at", "desc")
                    ->whereIn("irf_requests.id", $irfs_to_approve)
                    ->whereBetween("date_of_request", $dates_arr)
                    ->paginate(20);
            } else {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->leftJoin("purchase_orders", "irf_requests.id", "purchase_orders.irf_id")
                    ->select("purchase_orders.id as po_id", "irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                    ->orderBy("irf_requests.created_at", "desc")
                    ->where(["irf_requests.status" => $status])
                    ->whereIn("irf_requests.id", $irfs_to_approve)
                    ->whereBetween("date_of_request", $dates_arr)
                    ->paginate(20);
            }
        } else {
            if ($status == "all") {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->leftJoin("purchase_orders", "irf_requests.id", "purchase_orders.irf_id")
                    ->select("purchase_orders.id as po_id", "irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                    ->orderBy("irf_requests.created_at", "desc")
                    ->where(['from_user_id' => auth()->user()->id])
                    ->whereBetween("date_of_request", $dates_arr)
                    ->paginate(20);
            } else {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->leftJoin("purchase_orders", "irf_requests.id", "purchase_orders.irf_id")
                    ->select("purchase_orders.id as po_id", "irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id", "from_user_id")
                    ->where(['from_user_id' => auth()->user()->id])
                    ->where(["irf_requests.status" => $status])
                    ->whereBetween("date_of_request", $dates_arr)
                    ->orderBy("irf_requests.created_at", "desc")
                    ->paginate(20);
            }
        }







        foreach ($irfs as $irf) {

            $status =  $irf->status;

            if ($irf->status == "pending") {
                $next_approver = $this->getNextApprover($irf->id);


                if (!is_null($next_approver)) {
                    $status = $status . " - " . $next_approver->name;
                }
            }

            array_push($irf_arr, array(
                'po_status' => is_null($irf->po_id) ? "pending" : "processed",
                'id' => $irf->id,
                'status' => $status,
                'irf_no' => $irf->irf_no,
                'name' => $irf->name,
                'department_name' => $irf->department_name,
                'department_id' => $irf->department_id,
                'date_of_request' => Carbon::parse($irf->date_of_request)->format('d M Y'),
                'can_cancel' => auth()->user()->id == $irf->from_user_id ? true : false
            ));
        }

        $response = [
            'pagination' => [
                'total' => $irfs->total(),
                'per_page' => $irfs->perPage(),
                'current_page' => $irfs->currentPage(),
                'last_page' => $irfs->lastPage(),
                'from' => $irfs->firstItem(),
                'to' => $irfs->lastItem()
            ],
            'data' => $irf_arr,
            'can_raise_irf' => $user->can('Raise IRF'),
            'approve_irf' => ($user->can('Approve IRF FIN') || $user->can('Approve IRF SM') || $user->can('Approve IRF PROC') || $user->can('Approve IRF OPS')) ? true : false
        ];

        return response()->json($response);
    }

    public function getIRFSByDates($from_date, $to_date)
    {
        try {
            $irf_arr = array();
            $user = User::find(auth()->user()->id);

            $irfs_to_approve = array_unique(Arr::flatten(external_requisition_current_approvers::select("irf_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));

            $irfs = array();

            if (auth()->user()->can("View Overral IRF")) {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id")
                    ->orderBy("irf_requests.created_at", "desc")
                    ->whereIn("irf_requests.id", $irfs_to_approve)
                    ->where('date_of_request', '>=', $from_date)
                    ->where('date_of_request', '<=', $to_date)
                    ->paginate(10);
            } else {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id")
                    ->orderBy("irf_requests.created_at", "desc")
                    ->where(['from_user_id' => auth()->user()->id])
                    ->where('date_of_request', '>=', $from_date)
                    ->where('date_of_request', '<=', $to_date)
                    ->paginate(10);
            }




            if (count($irfs) < 1) {
            }


            if (auth()->user()->id == 1) {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id")
                    ->orderBy("irf_requests.created_at", "desc")
                    ->where('date_of_request', '>=', $from_date)
                    ->where('date_of_request', '<=', $to_date)
                    ->paginate(10);
            }




            foreach ($irfs as $irf) {

                $status =  $irf->status;

                if ($irf->status == "pending") {
                    $next_approver = $this->getNextApprover($irf->id);




                    if (count($next_approver) > 0) {
                        $user_next_approver = User::find($next_approver[0]->user_id);

                        $status = $status . " - " . $user_next_approver->name;
                    }
                }

                array_push($irf_arr, array(
                    'id' => $irf->id,
                    'status' => $status,
                    'irf_no' => $irf->irf_no,
                    'name' => $irf->name,
                    'department_name' => $irf->department_name,
                    'department_id' => $irf->department_id,
                    'date_of_request' => Carbon::parse($irf->date_of_request)->format('d M Y'),
                ));
            }

            $response = [
                'pagination' => [
                    'total' => $irfs->total(),
                    'per_page' => $irfs->perPage(),
                    'current_page' => $irfs->currentPage(),
                    'last_page' => $irfs->lastPage(),
                    'from' => $irfs->firstItem(),
                    'to' => $irfs->lastItem()
                ],
                'data' => $irf_arr,
                'can_raise_irf' => $user->can('Raise IRF'),
                'approve_irf' => ($user->can('Approve IRF FIN') || $user->can('Approve IRF SM') || $user->can('Approve IRF PROC') || $user->can('Approve IRF OPS')) ? true : false
            ];

            return response()->json(array("status_code" => 200, "irf_data" => $response));
        } catch (\Exception $e) {
            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }

    public function cancelIrf(Request $request)
    {
        $irf_id = $request->id;

        $irf = irf_requests::find($irf_id);

        $irf->status = "cancelled";

        $irf->save();

        return response()->json(array("status_code" => 200));
    }
    public function filterIRFRequests($search_term)
    {
        $irf_arr = array();
        $user = User::find(auth()->user()->id);

        if ($user->can('Approve an IRF')) {

            $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id")
                ->where(["irf_no" => $search_term])
                ->orderBy("date_of_request", "desc")
                ->paginate(10);
        } else {

            $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id")
                ->where(['from_user_id' => auth()->user()->id])
                ->where(["irf_no" => $search_term])
                ->orderBy("date_of_request", "desc")
                ->paginate(10);
        }


        foreach ($irfs as $irf) {

            array_push($irf_arr, array(
                'id' => $irf->id,
                'status' => $irf->status,
                'irf_no' => $irf->irf_no,
                'name' => $irf->name,
                'department_name' => $irf->department_name,
                'date_of_request' => Carbon::parse($irf->date_of_request)->format('d M Y'),
            ));
        }

        $response = [
            'pagination' => [
                'total' => $irfs->total(),
                'per_page' => $irfs->perPage(),
                'current_page' => $irfs->currentPage(),
                'last_page' => $irfs->lastPage(),
                'from' => $irfs->firstItem(),
                'to' => $irfs->lastItem()
            ],
            'data' => $irf_arr
        ];

        return response()->json($response);
    }

    public function getItemsRequests($status)
    {

        $irfs_arr = array();

        if ($status == "all") {
            $irfs = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                //->join('departments','inventory_requests.department_id','=','departments.id')
                ->leftJoin('stations', 'inventory_requests.station', 'stations.id')
                ->leftJoin('customers', 'inventory_requests.customer_id', 'customers.id')
                ->select("inventory_requests.id", "inventory_requests.status", "order_type", "date_of_request", "users.name", "stations.name as station", "atl_no", "truck_no", "company_name", "inventory_requests.delivery_site")
                ->orderBy('date_of_request', 'desc')
                ->paginate(20);
        } else {
            $irfs = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                ->leftJoin('customers', 'inventory_requests.customer_id', 'customers.id')
                ->leftJoin('stations', 'inventory_requests.station', 'stations.id')
                ->select("inventory_requests.id", "inventory_requests.status", "order_type", "date_of_request", "users.name", "stations.name as station", "atl_no", "truck_no", "company_name", "inventory_requests.delivery_site")
                ->where(['inventory_requests.status' => $status])
                ->orderBy('date_of_request', 'desc')
                ->paginate(20);
        }


        foreach ($irfs as $irf) {
            //get items
            $items = inventory_item_requests::join('inventory_items', 'inventory_item_requests.item_id', 'inventory_items.id')
                ->join('warehouses', 'warehouses.id', 'inventory_items.warehouse_id')
                ->select('quantity_requested as qty', 'item_name', 'initial_cost', 'inventory_item_requests.id', "warehouse_id", "warehouses.name")
                ->where(["inventory_request_id" => $irf->id])
                ->get()->toArray();

            $items_arr = array();

            $warehouse_ids = array();
            $warehouses_arr = array();

            foreach ($items as $item) {

                if (!in_array($item["warehouse_id"], $warehouse_ids)) {
                    array_push($warehouses_arr, array(
                        "name" => $item["name"],
                        "id" => $item["warehouse_id"]
                    ));

                    array_push($warehouse_ids, $item["warehouse_id"]);
                }

                $skus = inventory_item_request_skus::join("inventory_skuses", "inventory_skuses.id", "inventory_item_request_skuses.sku_id")->select("inventory_skuses.name", "inventory_item_request_skuses.qty")->where("inventory_request_id", $item["id"])->get();

                array_push($items_arr, array(
                    "qty" => $item["qty"],
                    "item_name" => $item["item_name"],
                    "initial_cost" => $item["initial_cost"],
                    "skus" => $skus
                ));
            }

            $approvers = DB::table('loading_order_approvers')
                ->join('users', 'users.id', '=', 'loading_order_approvers.user_id')
                ->where([
                    ['request_id', '=', $irf->id],
                    ['approval_status', '=', 'pending']
                ])
                ->orderBy('loading_order_approvers.approval_order')
                ->first();

            // Ensure approvers is always an object
            $approvers = $approvers ? $approvers : (object)[];

            array_push(
                $irfs_arr,
                array(
                    "id" => $irf->id,
                    "status" => $irf->status,
                    "order_type" => $irf->order_type,
                    "customer" => $irf->company_name,
                    "station" => $irf->station,
                    "atl_no" => $irf->atl_no,
                    "truck_no" => $irf->truck_no,
                    "date_of_request" => Carbon::parse($irf->date_of_request)->format('d M Y'),
                    "name" => $irf->name,
                    "delivery_site"   => $irf->delivery_site,
                    "inventory_items" => $items_arr,
                    "has_skus" => $irf->has_skus,
                    "warehouses" => $warehouses_arr,
                    "approvers" => $approvers
                )
            );
        }


        // foreach ($irfs as $irf) {
        //     //get items
        //     $items = inventory_item_requests::join('inventory_items', 'inventory_item_requests.item_id', 'inventory_items.id')
        //         ->join('warehouses', 'warehouses.id', 'inventory_items.warehouse_id')
        //         ->select('quantity_requested as qty', 'item_name', 'initial_cost', 'inventory_item_requests.id', "warehouse_id", "warehouses.name")
        //         ->where(["inventory_request_id" => $irf->id])
        //         ->get()->toArray();

        //     $items_arr = array();

        //     $warehouse_id = null;

        //     // Fetch warehouse_id based on order_type
        //     if ($irf->order_type == 'loading order') {
        //         $warehouse_id = inventory_requests::
        //             join('sales_orders', 'inventory_requests.so_id', '=', 'sales_orders.id')
        //             ->where('inventory_requests.id', $irf->id)
        //             ->value('sales_orders.warehouse_id');
        //     } elseif ($irf->order_type == 'stock transfer') {
        //         $warehouse_id = inventory_requests::
        //             join('stock_transfers', 'inventory_requests.transfer_id', '=', 'stock_transfers.id')
        //             ->where('inventory_requests.id', $irf->id)
        //             ->value('stock_transfers.warehouse_id');
        //     }

        //     foreach ($items as $item) {
        //         //$skus = inventory_item_request_skus::join("inventory_skuses", "inventory_skuses.id", "inventory_item_request_skus.sku_id")->select("inventory_skuses.name", "inventory_item_request_skus.qty")->where("inventory_request_id", $item["id"])->get();

        //         array_push($items_arr, array(
        //             "qty" => $item["qty"],
        //             "item_name" => $item["item_name"],
        //             "initial_cost" => $item["initial_cost"],
        //             // "skus" => $skus
        //         ));
        //     }


        //         // $skus = inventory_item_request_skus::join("inventory_skuses", "inventory_skuses.id", "inventory_item_request_skuses.sku_id")->select("inventory_skuses.name", "inventory_item_request_skuses.qty")->where("inventory_request_id", $item["id"])->get();
        //         array_push(
        //             $irfs_arr,
        //             array(
        //                 "id" => $irf->id,
        //                 "status" => $irf->status,
        //                 "order_type" => $irf->order_type,
        //                 "customer" => $irf->company_name,
        //                 "station" => $irf->station,
        //                 "atl_no" => $irf->atl_no,
        //                 "truck_no" => $irf->truck_no,
        //                 "date_of_request" => Carbon::parse($irf->date_of_request)->format('d M Y'),
        //                 "name" => $irf->name,
        //                 "inventory_items" => $items_arr,
        //                 "has_skus" => $irf->has_skus,
        //                 "warehouse_id" => $warehouse_id
        //             )
        //         );
        //     }



        $response = [
            'pagination' => [
                'total' => $irfs->total(),
                'per_page' => $irfs->perPage(),
                'current_page' => $irfs->currentPage(),
                'last_page' => $irfs->lastPage(),
                'from' => $irfs->firstItem(),
                'to' => $irfs->lastItem()
            ],
            'data' => $irfs_arr
        ];

        return response()->json($response);
    }

    public function getItemsRequestsByDepartment($department_id)
    {

        $irfs_arr = array();

        $irfs = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
            ->join('departments', 'inventory_requests.department_id', '=', 'departments.id')
            ->select("inventory_requests.id", "inventory_requests.status", "date_of_request", "name", "department_name",)
            ->where("department_id", $department_id)
            ->orderBy('date_of_request', 'desc')
            ->paginate(10000000);


        foreach ($irfs as $irf) {
            //get items
            $items = inventory_item_requests::join('inventory_items', 'inventory_item_requests.item_id', 'inventory_items.id')
                ->select('quantity_requested as qty', 'item_name')
                ->where(["inventory_request_id" => $irf->id])
                ->get()->toArray();

            array_push(
                $irfs_arr,
                array(
                    "id" => $irf->id,
                    "status" => $irf->status,
                    "date_of_request" => Carbon::parse($irf->date_of_request)->format('d M Y'),
                    "name" => $irf->name,
                    "department_name" => $irf->department_name,
                    "inventory_items" => $items
                )
            );
        }

        $response = [
            'pagination' => [
                'total' => $irfs->total(),
                'per_page' => $irfs->perPage(),
                'current_page' => $irfs->currentPage(),
                'last_page' => $irfs->lastPage(),
                'from' => $irfs->firstItem(),
                'to' => $irfs->lastItem()
            ],
            'data' => $irfs_arr
        ];

        return response()->json($response);
    }

    public function getApprovedIRFRequests()
    {
        $irfs =  irf_requests::join('departments', 'departments.id', '=', 'irf_requests.department_id')
            ->where(['status' => "approved"])
            ->orderBy('irf_requests.created_at', 'DESC')
            ->select("irf_requests.id", "irf_no", "department_name")
            ->get()->toArray();

        return response()->json($irfs);
    }

    public function getInventoryDetails($item_id)
    {
        $base_currency = 'KES';
        $exchange_rates = DB::table('exchange_rates')->pluck('exchange_rate', 'code');

        $item_details = inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
            ->select('qb_vendor_id', 'item_name', 'opening_stock','initial_cost', 'reorder_level', 'name', 'inventory_items.created_at', 'inventory_items.id', 'available_balance', 'warehouse_id', 'inventory_group_id', 'description', 'has_skus', 'uom', 'pack_size', 'product_code')
            ->where(["inventory_items.id" => $item_id])
            ->first()->toArray();

        $item_details["skus"] = inventory_skus::where("inventory_id", $item_id)->get();
        $stock_histories = inventory_stock_history::join("users", "users.id", "inventory_stock_histories.user_id")->select("inventory_stock_histories.created_at", "current_stock", "num_of_items_added", "name", "cost", "currency", "inventory_stock_histories.id")->where("inventory_item_id", $item_id)->get();
        $item_details["stock_histories"] = array();

        $total_cost_base_currency = 0;
        $num_costs = 0;

        foreach ($stock_histories as $stock_history) {
            $cost_base_currency = $stock_history->cost;
            if ($stock_history->currency !== $base_currency && isset($exchange_rates[$stock_history->currency])) {
                $cost_base_currency = $stock_history->cost / $exchange_rates[$stock_history->currency];
            }

            $total_cost_base_currency += $cost_base_currency;
            $num_costs++;

            array_push($item_details["stock_histories"], array(
                "previous_stock" => $stock_history->current_stock,
                "quantity_added" => $stock_history->num_of_items_added,
                "cost" =>  $stock_history->cost,
                "currency" => $stock_history->currency,
                "cost_base_currency" => $cost_base_currency,
                "addedBy" => $stock_history->name,
                "created_at" => Carbon::parse($stock_history->created_at)->format("d M Y"),
                "files" => inventory_stock_history_files::where("stock_history_id", $stock_history->id)->get()
            ));
        }

        $average_cost_base_currency = $num_costs > 0 ? $total_cost_base_currency / $num_costs : 0;
        $item_details["average_cost_base_currency"] = $average_cost_base_currency;

        return response()->json($item_details);
    }

    public function getPharmacyDetails($item_id)
    {
        $item_details = pharmacy_items::join('warehouses', 'warehouses.id', '=', 'pharmacy_items.warehouse_id')
            ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'pharmacy_items.created_at', 'pharmacy_items.id', 'available_balance', 'expiration_date', 'warehouse_id', 'inventory_group_id', 'description')
            ->where(["pharmacy_items.id" => $item_id])
            ->get()->toArray();

        if (count($item_details) > 0) {
            return response()->json(array("status_code" => 200, "data" => $item_details[0]));
        } else {
            return response()->json(array("status_code" => 300));
        }
    }

    public function getIRFItemsById($irf_id, $supplier_id)
    {
        $irfs_arr = array();

        $irfs = irf_item_requests::join('irf_quotations', 'irf_item_requests.id', 'irf_quotations.irf_item_id')
            ->join('suppliers', 'irf_quotations.supplier_id', 'suppliers.id')
            ->leftJoin("inventory_items", "irf_item_requests.inventory_item_id", "inventory_items.id")
            ->select('irf_quotations.id as id', 'uom_id', 'item_desc', 'unit_cost', 'supplier_name', 'quantity_requested', 'suppliers.id as supplier_id', 'item_name', 'inventory_items.id as item_id', 'irf_item_requests.id as irf_item_id')
            ->where(["irf_request_id" => $irf_id, "irf_quotations.supplier_id" => $supplier_id, "irf_quotations.status" => "yes", "po_status" => "no"])
            ->get()->toArray();

        $irf_request = irf_requests::find($irf_id);

        if (count($irfs) > 0) {
            foreach ($irfs as $irf) {

                array_push(
                    $irfs_arr,
                    array(
                        "irf_item_id" => $irf["irf_item_id"],
                        "id" => $irf["id"],
                        "uom" => $irf["uom_id"],
                        "item_desc" => $irf["item_desc"] == null ? $irf["item_name"] : $irf["item_desc"],
                        "unit_cost" => $irf["unit_cost"],
                        "supplier_name" => $irf["supplier_name"],
                        "quantity_requested" => $irf["quantity_requested"],
                        "supplier_id" => $irf["supplier_id"],
                        "is_inventory_item" => $irf["item_id"] == null ? false : true,
                        "item_id" => $irf["item_id"] == null ? "" : $irf["item_id"],
                        "selected_budget" => "",
                        "budget_cost" => "",
                        "inventory_item_id" => $irf["item_id"]
                    )
                );
            }
        }



        $budgets = budget::get()->toArray();



        $budgets = array_map(function ($budget) {

            $purchase_order_items = purchase_order_items::where("budget_id", $budget["id"])->get()->toArray();


            $purchase_order_item_sum = 0;

            if (count($purchase_order_items) > 0) {

                foreach ($purchase_order_items as $purchase_order_item) {
                    $purchase_order_item_sum += $purchase_order_item["unit_price"] * $purchase_order_item["qty"];
                }
            }

            $budget["allocation"] = $budget["allocation"] - $purchase_order_item_sum;
            $budget["original_allocation"] = $budget["allocation"];

            return $budget;
        }, $budgets);


        $supplier_ids = array_unique(array_column($irfs, 'supplier_id'));

        $suppliers = suppliers::whereIn('id', $supplier_ids)
            ->get()->toArray();


        return response()->json(array("status_code" => 200, "irfs" => $irfs_arr, "budgets" => $budgets, "suppliers" => $suppliers));

        /*foreach ($irfs as $irf){
            //get quotations

            $quotations = irf_quotations::join('suppliers','irf_quotations.supplier_id','suppliers.id')
                ->where(["irf_item_id" => $irf->id,"status" => "yes"])
                ->select('suppliers.id as supplier_id','irf_quotations.id as irf_quotation_id','unit_cost','supplier_name')
                ->get()->toArray();

                array_push($irfs_arr,array(
                    "id" => $irf->id,
                    "item_desc" => $irf->item_desc,
                    "quantity_requested" => $irf->quantity_requested,
                    "quotations" => $quotations
                ));


        }*/
    }

    public function getIRFSupplier($irf_id)
    {
        $irfs_arr = array();

        $irfs = irf_item_requests::join('irf_quotations', 'irf_item_requests.id', 'irf_quotations.irf_item_id')
            ->join('suppliers', 'irf_quotations.supplier_id', 'suppliers.id')
            ->leftJoin("inventory_items", "irf_item_requests.inventory_item_id", "inventory_items.id")
            ->select('irf_quotations.id as id', 'uom_id', 'item_desc', 'unit_cost', 'supplier_name', 'quantity_requested', 'suppliers.id as supplier_id', 'item_name', 'inventory_items.id as item_id', 'irf_item_requests.id as irf_item_id')
            ->where(["irf_request_id" => $irf_id, "irf_quotations.status" => "yes", "po_status" => "no"])
            ->get()->toArray();

        $irf_request = irf_requests::find($irf_id);

        if (count($irfs) > 0) {
            foreach ($irfs as $irf) {

                array_push(
                    $irfs_arr,
                    array(
                        "irf_item_id" => $irf["irf_item_id"],
                        "id" => $irf["id"],
                        "uom" => $irf["uom_id"],
                        "item_desc" => $irf["item_desc"] == null ? $irf["item_name"] : $irf["item_desc"],
                        "unit_cost" => $irf["unit_cost"],
                        "supplier_name" => $irf["supplier_name"],
                        "quantity_requested" => $irf["quantity_requested"],
                        "supplier_id" => $irf["supplier_id"],
                        "is_inventory_item" => $irf["item_id"] == null ? false : true,
                        "item_id" => $irf["item_id"] == null ? "" : $irf["item_id"],
                        "selected_budget" => "",
                        "budget_cost" => ""
                    )
                );
            }
        }

        $budgets = budget::get()->toArray();

        $budgets = array_map(function ($budget) {

            $purchase_order_items = purchase_order_items::where("budget_id", $budget["id"])->get()->toArray();


            $purchase_order_item_sum = 0;

            if (count($purchase_order_items) > 0) {

                foreach ($purchase_order_items as $purchase_order_item) {
                    $purchase_order_item_sum += $purchase_order_item["unit_price"] * $purchase_order_item["qty"];
                }
            }

            $budget["allocation"] = $budget["allocation"] - $purchase_order_item_sum;
            $budget["original_allocation"] = $budget["allocation"];

            return $budget;
        }, $budgets);

        $supplier_ids = array_unique(array_column($irfs, 'supplier_id'));

        $suppliers = suppliers::whereIn('id', $supplier_ids)
            ->get()->toArray();

        return response()->json(array("status_code" => 200, "suppliers" => $suppliers));
    }

    public function getIRFRequestsArr()
    {

        $inventory_requests_arr = array();

        $inventory_requests = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
            ->select('date_of_request', 'status', 'date_of_approval', 'name', 'inventory_requests.id')
            ->where(['approver_user_id' => auth()->user()->id])
            ->orWhere(['from_user_id' => auth()->user()->id])
            ->limit(5)
            ->get();

        foreach ($inventory_requests as $inventory_request) {
            //get inventory items


            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->where(["inventory_request_id" => $inventory_request->id])
                ->select('item_name')
                ->get()
                ->toArray();

            array_push($inventory_requests_arr, array(
                "date_of_request" => $inventory_request->date_of_request,
                "status" => $inventory_request->status,
                "date_of_approval" => $inventory_request->date_of_approval,
                "name" => $inventory_request->name,
                "inventory_items" => Arr::flatten($inventory_items),
                "id" => $inventory_request->id
            ));
        }


        return $inventory_requests_arr;
    }

    public function getLoadingOrderDetails($loading_order_id, $warehouse_id)
    {
        $loading_order_arr = array();

        $warehouse = warehouses::find($warehouse_id);

        $loading_order_arr["details"] = inventory_requests::leftJoin("customers", "inventory_requests.customer_id", "customers.id")->leftJoin("stations", "inventory_requests.station", "stations.id")->join("users", "users.id", "inventory_requests.from_user_id")->select("inventory_requests.id", "company_name", "acc_number", "inventory_requests.status", "loading_no", "so_id", "lpo_no", "comments", "truck_no", "driver_phone_number", "driver_id_number", "driver_name", "type_of_sale", "delivery_type", "date_of_request", "payment_method", "users.name as raised_by", "customers.phone_number", "order_type", "stations.name as station")->where("inventory_requests.id", $loading_order_id)->first();
        $loading_order_arr["products"] = inventory_item_requests::join("inventory_items", "inventory_items.id", "inventory_item_requests.item_id")->join("warehouses", "inventory_items.warehouse_id", "warehouses.id")->leftjoin("unit_of_measures", "unit_of_measures.id", "inventory_items.uom")->select("quantity_requested", "item_name", "warehouses.name", "warehouse_id", "product_code", "unit_of_measures.name as uom", "inventory_item_requests.id")->where(["inventory_request_id" => $loading_order_id, "warehouse_id" => $warehouse_id])->groupBy("inventory_item_requests.id")->get();
        $loading_order_arr["attachments"] = loading_order_files::where("request_id", $loading_order_id)->get();
        $loading_order_arr["warehouse"] = $warehouse->name;
        $loading_order_arr["approvers"] = loading_order_approvers::join("users", "users.id", "loading_order_approvers.user_id")->select("name", "user_id", "approval_status")->orderBy("approval_order", "asc")->where("request_id", $loading_order_id)->get();
        $loading_order_arr["company_details"] = company_details::first();

        return response()->json($loading_order_arr);
    }

    public function getLoadingOrderDetailsView($loading_order_id)
    {
        $loading_order_arr = array();

        //$warehouse = warehouses::find($warehouse_id);

        // $loading_order_arr["details"] = inventory_requests::leftJoin("customers", "inventory_requests.customer_id", "customers.id")->leftJoin("stations", "inventory_requests.station", "stations.id")->join("users", "users.id", "inventory_requests.from_user_id")->select("inventory_requests.id", "company_name", "acc_number", "inventory_requests.status", "loading_no","so_id", "comments", "truck_no", "driver_phone_number", "driver_id_number", "driver_name", "type_of_sale", "delivery_type", "date_of_request", "users.name as raised_by", "customers.phone_number", "order_type", "stations.name as station")->where("inventory_requests.id", $loading_order_id)->first();

        $loading_order_arr["details"] = inventory_requests::join("users", "users.id", "=", "inventory_requests.from_user_id")
            ->select("inventory_requests.id", "inventory_requests.customer_id", "inventory_requests.station", "inventory_requests.status", "loading_no","so_id", "lpo_no", "comments", "truck_no", "driver_phone_number", "driver_id_number", "driver_name", "type_of_sale", "delivery_type", "date_of_request", "users.name as raised_by", "order_type", "transfer_id")
            ->where("inventory_requests.id", $loading_order_id)
            ->first();

        if ($loading_order_arr["details"]) {
            if ($loading_order_arr["details"]->order_type == 'loading order') {
                $sales_order = sales_orders::where('id', $loading_order_arr["details"]->so_id)->first();
                $customer = customers::where('id', $loading_order_arr["details"]->customer_id)->first();
                $loading_order_arr["details"]->company_name = $customer->company_name;
                $loading_order_arr["details"]->acc_number = $customer->acc_number;
                $loading_order_arr["details"]->phone_number = $customer->phone_number;
                $loading_order_arr["details"]->sales_order = $sales_order;
            } elseif ($loading_order_arr["details"]->order_type == 'stock transfer') {
                $stock_transfer = stock_transfers::where('id', $loading_order_arr["details"]->transfer_id)->first();
                $station = stations::where('id', $loading_order_arr["details"]->station)->first();
                $loading_order_arr["details"]->station = $station->name;
                $loading_order_arr["details"]->stock_transfer = $stock_transfer;
            }
        }
        $loading_order_arr["products"] = inventory_item_requests::join("inventory_items", "inventory_items.id", "inventory_item_requests.item_id")->leftJoin("warehouses", "inventory_items.warehouse_id", "warehouses.id")->leftJoin("unit_of_measures", "unit_of_measures.id", "inventory_items.uom")->select("quantity_requested", "item_name", "warehouses.name", "warehouse_id", "product_code", "unit_of_measures.name as uom", "inventory_item_requests.id")->where(["inventory_request_id" => $loading_order_id])->groupBy("inventory_item_requests.id")->get();

        $loading_order_arr["attachments"] = loading_order_files::where("request_id", $loading_order_id)->get();
        //$loading_order_arr["warehouse"] = $warehouse->name;
        $loading_order_arr["approvers"] = loading_order_approvers::join("users", "users.id", "loading_order_approvers.user_id")->select("name", "user_id", "approval_status")->orderBy("approval_order", "asc")->where("request_id", $loading_order_id)->get();

        return response()->json($loading_order_arr);
    }

    public function getLoadingOrderDetailsForEdit($loading_order_id)
    {
        $loading_order_arr = array();

        $loading_order_arr["details"] = inventory_requests::leftJoin("customers", "inventory_requests.customer_id", "customers.id")->leftJoin("stations", "inventory_requests.station", "stations.id")->join("users", "users.id", "inventory_requests.from_user_id")->select("inventory_requests.id", "company_name", "acc_number", "inventory_requests.status", "loading_no", "comments", "truck_no", "driver_phone_number", "driver_id_number", "driver_name", "type_of_sale", "delivery_type", "date_of_request", "users.name as raised_by", "customers.phone_number", "order_type", "station", "customer_id")->where("inventory_requests.id", $loading_order_id)->first();
        $loading_order_arr["station"] = $loading_order_arr["details"]->station;
        $loading_order_arr["customer"] = $loading_order_arr["details"]->customer_id;
        $items = inventory_item_requests::join("inventory_items", "inventory_items.id", "inventory_item_requests.item_id")->join("warehouses", "inventory_items.warehouse_id", "warehouses.id")->select("quantity_requested", "item_name", "warehouses.name", "warehouse_id", "product_code", "inventory_item_requests.id", "item_id")->where(["inventory_request_id" => $loading_order_id])->groupBy("inventory_item_requests.id")->get()->toArray();
        $loading_order_arr["attachments"] = loading_order_files::where("request_id", $loading_order_id)->get();
        $loading_order_arr["inventory_items"] = array();
        foreach ($items as $item) {
            $inventory_item = inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
                ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'inventory_items.created_at', 'inventory_items.id', 'available_balance', 'has_skus', 'uom', 'warehouse_id')
                ->where("inventory_items.id", $item["item_id"])
                ->first();


            array_push($loading_order_arr["inventory_items"], array(
                "product" => $inventory_item,
                "id" => $item["id"],
                "quantity_requested" => $item["quantity_requested"]
            ));
        }


        return response()->json($loading_order_arr);
    }
    // public function getLoadingOrderDetailsByWarehouse($loading_order_id, $warehouse_id)
    // {
    //     $loading_order_arr = array();

    //     $warehouse = warehouses::find($warehouse_id);

    //     $loading_order_arr["details"] = inventory_requests::leftJoin("customers", "inventory_requests.customer_id", "customers.id")->leftJoin("stations", "inventory_requests.station", "stations.id")->join("users", "users.id", "inventory_requests.from_user_id")->select("inventory_requests.id", "company_name", "acc_number", "inventory_requests.status", "loading_no", "comments", "truck_no", "driver_phone_number", "driver_id_number", "driver_name", "type_of_sale", "delivery_type", "date_of_request", "users.name as raised_by", "customers.phone_number", "order_type", "stations.name as station")->where(["inventory_requests.id" => $loading_order_id])->first();
    //     $loading_order_arr["products"] = inventory_item_requests::join("inventory_items", "inventory_items.id", "inventory_item_requests.item_id")->join("warehouses", "inventory_items.warehouse_id", "warehouses.id")->join("unit_of_measures", "unit_of_measures.id", "inventory_items.uom")->select("quantity_requested", "item_name", "warehouses.name", "warehouse_id", "product_code", "unit_of_measures.name as uom", "inventory_item_requests.id")->where(["inventory_request_id" => $loading_order_id, "warehouse_id" => $warehouse_id])->groupBy("inventory_item_requests.id")->get();
    //     $loading_order_arr["attachments"] = loading_order_files::where("request_id", $loading_order_id)->get();
    //     $loading_order_arr["warehouse"] = $warehouse->name;
    //     $loading_order_arr["approvers"] = loading_order_approvers::join("users", "users.id", "loading_order_approvers.user_id")->select("name", "user_id", "approval_status")->orderBy("approval_order", "asc")->where("request_id", $loading_order_id)->get();

    //     return response()->json($loading_order_arr);
    // }

    public function getLoadingOrderDetailsByWarehouse($loading_order_id, $warehouse_ids)
    {
        $loading_order_arr = array();

        if (!is_array($warehouse_ids)) {
            $warehouse_ids = explode(',', $warehouse_ids);
        }


        $warehouses = warehouses::whereIn('id', $warehouse_ids)->get();

        $loading_order_arr["details"] = inventory_requests::leftJoin("customers", "inventory_requests.customer_id", "customers.id")->leftJoin("stations", "inventory_requests.station", "stations.id")->join("users", "users.id", "inventory_requests.from_user_id")->select("inventory_requests.id", "company_name", "acc_number", "inventory_requests.status", "loading_no", "lpo_no", "comments","delivery_site", "truck_no", "driver_phone_number", "driver_id_number", "driver_name", "type_of_sale", "delivery_type", "date_of_request", "users.name as raised_by", "customers.phone_number", "order_type", "stations.name as station")->where(["inventory_requests.id" => $loading_order_id])->first();
        $loading_order_arr["products"] = inventory_item_requests::join("inventory_items", "inventory_items.id", "inventory_item_requests.item_id")->join("warehouses", "inventory_items.warehouse_id", "warehouses.id")->join("unit_of_measures", "unit_of_measures.id", "inventory_items.uom")->select("quantity_requested", "item_name", "warehouses.name", "warehouse_id", "product_code", "unit_of_measures.name as uom", "inventory_item_requests.id")->where(["inventory_request_id" => $loading_order_id])->whereIn("warehouse_id", $warehouse_ids)->groupBy("inventory_item_requests.id")->get();
        $loading_order_arr["attachments"] = loading_order_files::where("request_id", $loading_order_id)->get();
        $loading_order_arr["warehouse"] = $warehouses->pluck('name');
        $loading_order_arr["approvers"] = loading_order_approvers::join("users", "users.id", "loading_order_approvers.user_id")->select("name", "user_id", "approval_status")->orderBy("approval_order", "asc")->where("request_id", $loading_order_id)->get();
        $loading_order_arr["company_details"] = company_details::first();

        return response()->json($loading_order_arr);
    }



    public function rejectLoadingOrder(Request $request)
    {
        try {
            $user_can_approve = loading_order_approvers::where(["user_id" => auth()->user()->id, "request_id" => $request->loadingId])->first();

            if (!is_null($user_can_approve)) {

                DB::beginTransaction();
                loading_order_approvers::where(["request_id" => $request->loadingId, "user_id" => auth()->user()->id])
                    ->update(["approval_status" => "rejected"]);

                $loadingOrder = inventory_requests::find($request->loadingId);

                $comment = "Loading order rejected by " . auth()->user()->name;

                loading_order_comments::create([
                    "loading_id" => $request->loadingId,
                    "comment" => $comment,
                    "user_id" => auth()->user()->id
                ]);

                $company_details = getCurrentCompanyDetails();

                $loadingOrder->status = "not approved";
                $loadingOrder->save();

                DB::commit();

                $raisedBy = User::find($loadingOrder->from_user_id);

                $message = "Hi " . $raisedBy->name . ", <br/> Your loading order request has been rejected.";
                $subject = "Loading order rejected";


                $this->sendLoadingOrderEmail($company_details->name, $request->loadingId, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

                return returnSuccessJson();
            } else {
                DB::rollBack();
                throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function approveLoadingOrder(Request $request)
    {
        try {
            $user_can_approve = loading_order_approvers::where(["user_id" => auth()->user()->id, "request_id" => $request->loadingId])->first();

            if (!is_null($user_can_approve)) {

                DB::beginTransaction();
                loading_order_approvers::where(["request_id" => $request->loadingId, "user_id" => auth()->user()->id])
                    ->update(["approval_status" => "approved"]);

                $loadingOrder = inventory_requests::find($request->loadingId);

                $comment = "Loading order approved by " . auth()->user()->name;


                loading_order_comments::create([
                    "loading_id" => $request->loadingId,
                    "comment" => $comment,
                    "user_id" => auth()->user()->id
                ]);

                DB::commit();

                $expected_num_of_approvers = loading_order_approvers::where(["request_id" => $request->loadingId])->count();
                $currently_approved = loading_order_approvers::where(["request_id" => $request->loadingId, "approval_status" => "approved"])->count();

                $company_details = getCurrentCompanyDetails();

                if ($expected_num_of_approvers == $currently_approved) {

                    $loadingOrder->status = "approved";
                    $loadingOrder->save();

                    $raisedBy = User::find($loadingOrder->from_user_id);

                    $message = "Hi " . $raisedBy->name . ", <br/> Your loading order request has been approved.";
                    $subject = "Loading order approved";



                    //$this->sendLoadingOrderEmail($company_details->name, $request->loadingId, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

                } else {
                    $approver_with_the_least_limit = Arr::flatten(loading_order_approvers::join("users", "users.id", "loading_order_approvers.user_id")->select("user_id")->where(["request_id" => $request->loadingId, "approval_status" => "pending"])->orderBy("approval_order", "asc")->limit(1)->get()->toArray());


                    foreach ($approver_with_the_least_limit as $approver) {

                        $user = User::find($approver);

                        $requested_by = User::find($loadingOrder->from_user_id);

                        $message = "Hi " . $user->name . ", <br/> Please see below loading order from " . $requested_by->name;

                        $subject = "Loading order request from " . $requested_by->name;

                        $this->sendLoadingOrderEmail($company_details->name, $request->loadingId,$user,$company_details->database_name,  $user->email, $message, $subject);


                    }
                }



                return returnSuccessJson();
            } else {
                DB::rollBack();
                throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function sendLoadingOrderEmail($companyName, $loading_id, $approver, $current_database, $approverEmail, $message, $subject)
    {
        info('Logging all parameters in sendLoadingOrderEmail:');
        info('companyName: ' . $companyName);
        info('loading_id: ' . $loading_id);
        info('approver: ' . $approver);
        info('current_database: ' . $current_database);
        info('approverEmail: ' . $approverEmail);
        info('message: ' . $message);
        info('subject: ' . $subject);
        // $inventoryRequest = inventory_requests::join("customers", "customers.id", "inventory_requests.customer_id")->join("users", "users.id", "inventory_requests.from_user_id")->select("inventory_requests.id", "company_name", "acc_number", "inventory_requests.status", "loading_no", "comments", "truck_no", "driver_phone_number", "driver_id_number", "driver_name", "type_of_sale", "delivery_type", "date_of_request", "users.name as raised_by", "customers.phone_number")->where("inventory_requests.id", $loading_id)->first();
        $inventoryRequest = inventory_requests::join("customers", "customers.id", "inventory_requests.customer_id")
            ->join("users", "users.id", "inventory_requests.from_user_id")
            ->select(
                "inventory_requests.id",
                "customers.company_name",
                "customers.acc_number",
                "inventory_requests.status",
                "loading_no",
                "comments",
                "truck_no",
                "driver_phone_number",
                "driver_id_number",
                "driver_name",
                "type_of_sale",
                "delivery_type",
                "date_of_request",
                "users.name as raised_by",
                "customers.phone_number"
            )
            ->where("inventory_requests.id", $loading_id)
            ->first();
        info('inventory request');
        info($inventoryRequest);

        $inventory_item_requests = inventory_item_requests::join("inventory_items", "inventory_items.id", "inventory_item_requests.item_id")->join("warehouses", "inventory_items.id", "inventory_item_requests.item_id")->join("unit_of_measures", "unit_of_measures.id", "inventory_items.uom")->select("quantity_requested", "item_name", "warehouses.name", "warehouse_id", "product_code", "unit_of_measures.name as uom", "inventory_item_requests.id")->where("inventory_request_id", $loading_id)->groupBy("inventory_item_requests.id")->get();
        info('inventory item requests');
        info($inventory_item_requests);


        $loading_items = "";
        foreach ($inventory_item_requests as $inventory_item_request) {

            $loading_items .= '<tr><td align="left" >
                ' . $inventory_item_request->product_code . '
            </td><td align="left" >
                ' . $inventory_item_request->item_name . '
            </td>
            
            <td align="left" >
           ' . $inventory_item_request->quantity_requested . '
            </td>
            <td align="left" >
            ' . $inventory_item_request->uom . '
              
            </td>
            <td align="left" >
            ' . $inventory_item_request->name . '
            </td>
             </tr>';
        }

        //$link_parameters = encryptIt($loading_id)."/".encryptIt($approver->id)."/".encryptIt($current_database);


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
    
   
    <tr>
      <td >
        
        <table border="0" cellpadding="0" cellspacing="0" width="100%" >
          <tr>
            <td align="left"  >
              <b>Customer Name:</b>
            </td>
            <td align="right">
                ' . ($inventoryRequest->company_name ?? '') . '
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
              <b>Customer Account:</b>
            </td>
            <td align="right"  >
              ' . ($inventoryRequest->acc_number ?? '') . '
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
              <b>Type of Sale:</b>
            </td>
            <td align="right"  >
              ' . ($inventoryRequest->type_of_sale ?? '') . '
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
              <b>Delivery Type:</b>
            </td>
            <td align="right"  >
              ' . ($inventoryRequest->delivery_type ?? '') . '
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
              <b>Driver Name:</b>
            </td>
            <td align="right"  >
              ' . ($inventoryRequest->driver_name ?? '') . '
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
              <b>Driver Phone Number:</b>
            </td>
            <td align="right"  >
              ' . ($inventoryRequest->driver_phone_number ?? '') . '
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
              <b>Driver ID Number:</b>
            </td>
            <td align="right"  >
              ' . ($inventoryRequest->driver_id_number ?? '') . '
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
              <b>Truck No:</b>
            </td>
            <td align="right"  >
              ' . ($inventoryRequest->truck_no ?? '') . '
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
              <b>Date Submitted:</b>
            </td>
            <td align="right"  >
              ' . ($inventoryRequest->date_of_request ?? ''). '
            </td>
           
          </tr>
        </table>
        
      </td>
    </tr>
    <!-- end hero -->

    <!-- start copy block -->
    
    <tr>
      <td align="left" bgcolor="#596885" style="color:#fff;">
        Loading Order Item Details
      </td>
    </tr>
    
    
        <tr>
             <td align="center" bgcolor="#e9ecef">
       
                <table border="1" cellpadding="5" cellspacing="0" width="100%">
        
                  <!-- start copy -->
                  <tr>
                    <td align="left" >
                        Product Code
                    </td>
                    <td align="left" >
                        Description
                    </td>
                    <td align="left" >
                      Qty
                    </td>
                    <td align="left" >
                       UoM
                    </td>
                     <td align="left" >
                       Warehouse
                    </td>
                  
                  </tr>
                  
                  ' . ($loading_items ?? '') . '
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

        Log::info('Messo:', $message);

        // Log the final email message
        info('Final Email Message Content: ' . $message);



        sendEmail($approverEmail, $message, $subject);
    }


    public function saveRequest(Request $request)
    {
        info('Request Received');
        info($request);
        $today = Carbon::today();

        DB::beginTransaction();

        try {
            $latestRequest = inventory_requests::latest()->first();
            $loadingNo = ($latestRequest ? $latestRequest->id : 0) + 1;
            info("Generated Loading No: $loadingNo");

            $inventory_request_obj = new inventory_requests();
            $inventory_request_obj->from_user_id = auth()->user()->id;
            $inventory_request_obj->order_type = $request->order_type;
            $inventory_request_obj->date_of_request = $today->format('Y-m-d');
            $inventory_request_obj->status = "approved";
            $inventory_request_obj->delivery_site = $request->delivery_site;
            $inventory_request_obj->comments = $request->comments;
            $inventory_request_obj->delivery_type = $request->delivery_type;
            $inventory_request_obj->type_of_sale = $request->type_of_sale;
            $inventory_request_obj->driver_name = $request->driver_name;
            $inventory_request_obj->driver_id_number = $request->driver_id_number;
            $inventory_request_obj->driver_phone_number = $request->driver_phone_number;
            $inventory_request_obj->loading_no = $loadingNo;
            $inventory_request_obj->lpo_no = $request->lpo_no;
            $inventory_request_obj->truck_no = $request->truck_no;
            $inventory_request_obj->date_of_approval = $today->format('Y-m-d');

            // Handle customer or station based on order_type
            if ($request->order_type === 'loading order') {
                $customer = customers::where('company_name', $request->customer)->first();
                if (!$customer) throw new \Exception('Customer not found');
                $inventory_request_obj->customer_id = $customer->id;
                $inventory_request_obj->so_id = $request->sales_order_id;
            } elseif ($request->order_type === 'stock transfer') {
                $station = stations::where('name', $request->station)->first();
                if (!$station) throw new \Exception('Station not found');
                $inventory_request_obj->station = $station->id;
                $inventory_request_obj->transfer_id = $request->stock_transfer_id;
            }

            $inventory_request_obj->save();

            // Save inventory items
            foreach ($request->inventory_items as $item) {
                $inventory_item_requests_obj = new inventory_item_requests([
                    'inventory_request_id' => $inventory_request_obj->id,
                    'item_id' => $item["value"]["id"],
                    'quantity_requested' => $item["qty"]
                ]);
                $inventory_item_requests_obj->save();

                // Save SKU items if present
                if (!empty($item["sku_items"])) {
                    foreach ($item["sku_items"] as $sku_item) {
                        inventory_item_request_skus::create([
                            'sku_id' => $sku_item["id"],
                            'qty' => $sku_item["qty"],
                            'inventory_request_id' => $inventory_item_requests_obj->id
                        ]);
                    }
                }
            }

            // Save attached files
            foreach ($request->files as $file) {
                loading_order_files::create([
                    'request_id' => $inventory_request_obj->id,
                    'file_url' => $file["fileUrl"],
                    'file_name' => $file["fileName"]
                ]);
            }

            // Handle approvers
            $approvers = [];
            $i = 1;
            $approval_workflow = approval_workflows::where("workflow_name", "Inventory_requests")->first();

            if ($approval_workflow) {
                $steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->get();

                foreach ($steps as $step) {
                    $departmental_approvers = approval_workflow_approvers::join("users", "users.id", "approval_workflow_approvers.user_id")
                        ->where(["approval_workflow_step_id" => $step->id, "threshold" => "any"])
                        ->select("users.id")
                        ->distinct()
                        ->get();

                    foreach ($departmental_approvers as $approver) {
                        $approvers[] = [
                            "user_id" => $approver->id,
                            "order" => $i++
                        ];
                    }
                }
            } else {
                info("No approval workflow found for Inventory_requests. Proceeding without approvals.");
            }

            if (!empty($approvers)) {
                foreach ($approvers as $approver) {
                    loading_order_approvers::create([
                        "user_id" => $approver["user_id"],
                        "request_id" => $inventory_request_obj->id,
                        "approval_order" => $approver["order"],
                        "approval_status" => "pending"
                    ]);
                }

                // Notify first approver
                $firstApprover = loading_order_approvers::join("users", "users.id", "loading_order_approvers.user_id")
                    ->select("users.id", "users.email", "users.name")
                    ->where([
                        "request_id" => $inventory_request_obj->id,
                        "approval_status" => "pending"
                    ])
                    ->orderBy("approval_order", "asc")
                    ->first();

                if ($firstApprover) {
                    $message = "Hi " . $firstApprover->name . ",<br/>Please see below loading order request from " . auth()->user()->name;
                    $subject = "Loading Order Request";

                    $this->sendLoadingOrderEmail(
                        "Your Company Name", // Replace with dynamic if needed
                        $inventory_request_obj->id,
                        $firstApprover->id,
                        "your_database_name", // Replace with actual if available
                        $firstApprover->email,
                        $message,
                        $subject
                    );
                }
            } else {
                info("No approvers found or defined. Skipping approval setup and email notification.");
            }

            DB::commit();
            return response()->json(["status_code" => 200]);
        } catch (\Exception $e) {
            info('Error saving inventory request: ' . $e->getMessage());
            DB::rollback();
            return response()->json(["status_code" => 300, "message" => $e->getMessage()]);
        }
    }

    public function saveRequestTemp(Request $request)
    {

        $today = Carbon::today();


        DB::beginTransaction();

        try {

            $inventory_request_obj = new inventory_requests();

            $inventory_request_obj->from_user_id = auth()->user()->id;
            $inventory_request_obj->order_type = $request->order_type;
            $inventory_request_obj->station = $request->station;
            $inventory_request_obj->date_of_request = $request->date;
            $inventory_request_obj->status = "approved";
            $inventory_request_obj->customer_id = $request->customer;
            $inventory_request_obj->comments = $request->comments;
            $inventory_request_obj->delivery_type = $request->delivery_type;
            $inventory_request_obj->type_of_sale = $request->type_of_sale;
            $inventory_request_obj->driver_name = $request->driver_name;
            $inventory_request_obj->driver_id_number = $request->driver_id_number;
            $inventory_request_obj->driver_phone_number = $request->driver_phone_number;
            $inventory_request_obj->loading_no = $request->loading_no;
            $inventory_request_obj->truck_no = $request->truck_no;
            $inventory_request_obj->date_of_approval = $request->date;

            $inventory_request_obj->save();

            foreach ($request->inventory_items as $item) {
                $inventory_item_requests_obj = new inventory_item_requests();

                $inventory_item_requests_obj->inventory_request_id = $inventory_request_obj->id;
                $inventory_item_requests_obj->item_id = $item["value"]["id"];
                $inventory_item_requests_obj->quantity_requested = $item["qty"];

                $inventory_item_requests_obj->save();

                foreach ($item["sku_items"] as $sku_item) {
                    $inventory_request_item_sku = new inventory_item_request_skus();

                    $inventory_request_item_sku->sku_id = $sku_item["id"];
                    $inventory_request_item_sku->qty = $sku_item["qty"];
                    $inventory_request_item_sku->inventory_request_id = $inventory_item_requests_obj->id;

                    $inventory_request_item_sku->save();
                }
            }


            //add files
            /*foreach ($request->files as $file){
                loading_order_files::create([
                    "request_id" => $inventory_request_obj->id,
                    "file_url" => $file["fileUrl"],
                    "file_name" => $file["fileName"]
                ]);
            }*/



            //add approvers
            $approval_workflow = approval_workflows::where("workflow_name", "Inventory_requests")->first();

            $steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->get()->toArray();

            $i = 1;

            $user_ids = array();

            $approvers = array();

            foreach ($steps as $step) {

                //get  approvers who can approve any
                $departmental_approvers = approval_workflow_approvers::join("users", "users.id", "approval_workflow_approvers.user_id")->where(["approval_workflow_step_id" =>  $step["id"], "threshold" => "any"])->select("name", "user_id")->distinct()->get();

                foreach ($departmental_approvers as $departmental_approver) {
                    array_push($approvers, array(
                        "user_id" => $departmental_approver->user_id,
                        "order" => $i
                    ));

                    $i++;
                }
            }


            foreach ($approvers as $approver) {
                loading_order_approvers::create(
                    [
                        "user_id" => $approver["user_id"],
                        "request_id" => $inventory_request_obj->id,
                        "approval_order" => $approver["order"],
                        "approval_status" => "approved"
                    ]
                );
            }

            DB::commit();

            return response()->json(array("status_code" => 200));
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }

    public function editRequest(Request $request)
    {


        DB::beginTransaction();

        try {



            $inventory_request_obj = inventory_requests::find($request->id);

            $inventory_request_obj->from_user_id = auth()->user()->id;
            $inventory_request_obj->order_type = $request->order_type;
            $inventory_request_obj->station = $request->station;
            $inventory_request_obj->customer_id = $request->customer;
            $inventory_request_obj->comments = $request->comments;
            $inventory_request_obj->delivery_type = $request->delivery_type;
            $inventory_request_obj->type_of_sale = $request->type_of_sale;
            $inventory_request_obj->driver_name = $request->driver_name;
            $inventory_request_obj->driver_id_number = $request->driver_id_number;
            $inventory_request_obj->driver_phone_number = $request->driver_phone_number;
            $inventory_request_obj->truck_no = $request->truck_no;
            $inventory_request_obj->save();

            inventory_item_requests::where("inventory_request_id", $inventory_request_obj->id)->delete();


            foreach ($request->inventory_items as $item) {

                $inventory_item_requests_obj = new inventory_item_requests();

                $inventory_item_requests_obj->inventory_request_id = $inventory_request_obj->id;
                $inventory_item_requests_obj->item_id = $item["product"]["id"];
                $inventory_item_requests_obj->quantity_requested = $item["quantity_requested"];

                $inventory_item_requests_obj->save();


                /*if($item["id"] > 0){

                    $inventory_item_requests_obj = inventory_item_requests::find($item["id"]);
                    $inventory_item_requests_obj->item_id = $item["product"]["id"];
                    $inventory_item_requests_obj->quantity_requested = $item["quantity_requested"];
                    $inventory_item_requests_obj->save();
                }
                else{





                }*/
            }


            //add files
            /* foreach ($request->files as $file){
                loading_order_files::create([
                    "request_id" => $inventory_request_obj->id,
                    "file_url" => $file["fileUrl"],
                    "file_name" => $file["fileName"]
                ]);
            }*/


            DB::commit();

            return response()->json(array("status_code" => 200));
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }

    public function updatePurchaseRequest(Request $request)
    {
        try {

            DB::beginTransaction();
            $purchase_request = $request->all();

            $items_to_delete = $request->items_to_delete;

            //update purchase request

            $irf_request = irf_requests::find($purchase_request["item_details"]["id"]);
            //$irf_request->from_user_id = auth()->user()->id;
            $irf_request->department_id = $purchase_request["item_details"]["department_id"];
            $irf_request->save();

            //update purchase request items

            if (count($items_to_delete) > 0) {
                irf_item_requests::whereIn("id", $items_to_delete)->delete();
            }


            foreach ($purchase_request["items"] as $item) {



                if (isset($item["id"]) && $item["id"] > 0) {

                    $inventory_item_requests_obj = irf_item_requests::find($item["id"]);
                } else {
                    $inventory_item_requests_obj = new irf_item_requests;
                }




                $inventory_item_requests_obj->irf_request_id = $purchase_request["item_details"]["id"];

                if ($item["is_inventory_item"]) {
                    $inventory_item_requests_obj->inventory_item_id = $item["product"]["id"];
                    $inventory_item_requests_obj->is_inventory_item = "yes";
                }

                $inventory_item_requests_obj->item_desc = $item["item_desc"];
                $inventory_item_requests_obj->quantity_requested = $item["quantity_requested"];
                $inventory_item_requests_obj->uom_id = $item["uom"];
                $inventory_item_requests_obj->item_remarks = $item["item_remarks"];

                $inventory_item_requests_obj->save();
            }


            if (trim($request->internal_notes) != "") {
                $irf_item_request_comments_obj = new irf_item_request_comments();

                $irf_item_request_comments_obj->item_id = $purchase_request["item_details"]["id"];
                $irf_item_request_comments_obj->item_comment = $request->internal_notes;
                $irf_item_request_comments_obj->user_id = auth()->user()->id;

                $irf_item_request_comments_obj->save();
            }


            //update approvers list
            $current_approvers = external_requisition_current_approvers::where("irf_id", $purchase_request["item_details"]["id"])->get();

            foreach ($current_approvers as $current_approver) {
                if ($current_approver->approval_status == "pending") {
                    external_requisition_current_approvers::where("id", $current_approver->id)->delete();
                }
            }

            $this->addPurchaseRequestApprovers($purchase_request["item_details"]["id"], $purchase_request["item_details"]["department_id"]);

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function addPurchaseRequestApprovers($irf_id, $department_id)
    {
        $first_approver = "";

        $approval_workflow = approval_workflows::where("workflow_name", "Purchase_requests")->first();

        $steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->get()->toArray();

        $i = 1;


        $approvers_arr = array();

        foreach ($steps as $step) {

            $departmental_approver_user_ids = Arr::flatten(approval_workflow_approver_departments::where(["step_id" => $step["id"], "department_id" => $department_id])->select("user_id")->get()->toArray());


            //get departmental approvers who can approve any
            $departmental_approvers = approval_workflow_approvers::whereIn("user_id", $departmental_approver_user_ids)->where("approval_workflow_step_id",  $step["id"])->get();




            foreach ($departmental_approvers as $departmental_approver) {
                array_push($approvers_arr, array(
                    "user_id" => $departmental_approver->user_id,
                    "order" => $i
                ));

                $i++;
            }



            /*$overall_approvers = approval_workflow_approvers::whereNotIn("user_id",$departmental_approver_user_ids)->where("approval_workflow_step_id",  $step["id"])->get();

            foreach ($overall_approvers as $overall_approver){
                array_push($approvers_arr,array(
                    "user_id" => $overall_approver->user_id,
                    "order" => $i
                ));

                $i++;
            }*/


            $approver_count = 0;
            //get approvers who can approve by limit
            foreach ($approvers_arr as $approver) {

                //purchase request approved
                $external_requisition_approver_exists = external_requisition_current_approvers::where(["irf_id" => $irf_id, "user_id" => $approver["user_id"]/*, "approval_status" => "approved"*/])->count();


                if ($external_requisition_approver_exists < 1) {
                    $external_requisition_current_approvers_obj = new external_requisition_current_approvers();

                    $external_requisition_current_approvers_obj->user_id  = $approver["user_id"];

                    $external_requisition_current_approvers_obj->irf_id  = $irf_id;

                    $external_requisition_current_approvers_obj->order  = $approver["order"];

                    $external_requisition_current_approvers_obj->save();
                }


                if ($approver_count == 0) {
                    $first_approver = $approver;
                }


                $approver_count++;
            }
        }

        return $first_approver;
    }

    public function saveIRF(Request $request)

    {
        $user = User::find(auth()->user()->id);


        $purchase_request = $request->all();

        //if($user->can("Raise IRF")){

        $items = $purchase_request["items"];

        $internal_notes = $request->internal_notes;


        $today = Carbon::today();

        //get IRF count
        $irf_count = irf_requests::all()->count() + 1;

        $irf_number = "IRF-00" . $irf_count;


        DB::beginTransaction();

        try {

            $approval_workflow = approval_workflows::where("workflow_name", "Purchase_requests")->first();

            if (!is_null($approval_workflow)) {

                $steps = approval_workflow_steps::where("approval_workflow_id", $approval_workflow->id)->get()->toArray();

                if (count($steps) > 0) {
                    $external_requisition_matrix_obj = User::where("approver", "yes")->get();

                    if (count($external_requisition_matrix_obj) > 0) {

                        //$department = employee_departments::where("user_id", auth()->user()->id)->select("department_id")->first();


                        //$department = department::find($department_id);

                        $irf_request_obj = new irf_requests();

                        $irf_request_obj->irf_no = $irf_number;
                        $irf_request_obj->from_user_id = auth()->user()->id;
                        $irf_request_obj->department_id = $purchase_request["item_details"]["department_id"];
                        $irf_request_obj->date_of_request = $today->format('Y-m-d');
                        //$irf_request_obj->date_of_approval_hod = $today->format('Y-m-d');

                        $irf_request_obj->save();

                        if (count($items) > 0) {

                            foreach ($items as $item) {

                                $inventory_item_requests_obj = new irf_item_requests();

                                $inventory_item_requests_obj->irf_request_id = $irf_request_obj->id;

                                if ($item["is_inventory_item"]) {

                                    $inventory_item_requests_obj->inventory_item_id = $item["product"]["id"];
                                    $inventory_item_requests_obj->is_inventory_item = "yes";
                                    $inventory_item_requests_obj->item_desc = $item["product"]["item_name"];
                                } else {
                                    $inventory_item_requests_obj->item_desc = $item["item_desc"];
                                }

                                $inventory_item_requests_obj->quantity_requested = $item["quantity_requested"];
                                $inventory_item_requests_obj->uom_id = $item["uom"];
                                $inventory_item_requests_obj->item_remarks = $item["item_remarks"];

                                $inventory_item_requests_obj->save();


                                if (isset($item["id"])) {

                                    $irf_quotations = irf_quotations::where(["irf_item_id" => $item["id"]])->get();

                                    foreach ($irf_quotations as $irf_quotation) {

                                        if (!is_null($irf_quotation)) {

                                            irf_quotations::create(
                                                array(
                                                    "irf_id" => $irf_request_obj->id,
                                                    "irf_item_id" => $inventory_item_requests_obj->id,
                                                    "supplier_id" => $irf_quotation->supplier_id,
                                                    "unit_cost" => $irf_quotation->unit_cost,
                                                    "tax" => $irf_quotation->tax,
                                                    "qty" => $irf_quotation->qty
                                                )
                                            );

                                            $irf_quotation_file = irf_quotation_files::where(["supplier_id" => $irf_quotation->supplier_id, "irf_id" => $request->irf_id])->first();

                                            if (!is_null($irf_quotation_file)) {

                                                $quotation_exists = irf_quotation_files::where(["supplier_id" => $irf_quotation->supplier_id, "irf_id" => $irf_request_obj->id])->first();

                                                if (is_null($quotation_exists)) {
                                                    irf_quotation_files::create(array(
                                                        "file_url" => $irf_quotation_file->file_url,
                                                        "irf_id" => $irf_request_obj->id,
                                                        "supplier_id" => $irf_quotation->supplier_id
                                                    ));
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }


                        if (trim($internal_notes) != "") {
                            $irf_item_request_comments_obj = new irf_item_request_comments();

                            $irf_item_request_comments_obj->item_id = $irf_request_obj->id;
                            $irf_item_request_comments_obj->item_comment = $internal_notes;
                            $irf_item_request_comments_obj->user_id = auth()->user()->id;

                            $irf_item_request_comments_obj->save();
                        }



                        $first_approver = $this->addPurchaseRequestApprovers($irf_request_obj->id, $purchase_request["item_details"]["department_id"]);


                        //copy irf quotations
                        $irf_quotations = irf_quotations::where("irf_id", $request->irf_id)->get();


                        DB::commit();


                        $department_name = "";

                        $department_obj = department::find($purchase_request["item_details"]["department_id"]);

                        if (!is_null($department_obj)) {
                            $department_name = $department_obj->department_name;
                        }

                        $keyword_str = $department_name . " " . $irf_number . " " . auth()->user()->name;

                        $irf_obj = irf_requests::find($irf_request_obj->id);
                        $irf_obj->irf_keywords = $keyword_str;

                        $irf_obj->save();





                        $user_approver = users::find($first_approver["user_id"]);

                        try {

                            $message = "Hi " . $user_approver->name . ", <br/> Please see below purchase request from " . auth()->user()->name;

                            $subject = "Purchase request from " . auth()->user()->name;


                            $company_details = getCurrentCompanyDetails();


                            //$internalRequisition = irf_requests::find($irf_request_obj->id);

                            //throw new \Exception($internalRequisition->status);

                            $this->sendPurchaseRequestEmail($company_details->name, $irf_request_obj->id, $user_approver, $company_details->database_name, $user_approver->email, $message, $subject, $internal_notes, true);
                        } catch (\Exception $e) {
                            throw new \Exception($e->getMessage());
                        }
                    } else {

                        return response()->json(array("status_code" => 300, "message" => "No approver has been added to your department"));
                    }
                } else {
                    return response()->json(array("status_code" => 300, "message" => "Approval steps not set."));
                }
            } else {
                return response()->json(array("status_code" => 300, "message" => "Approval workflow does not exist."));
            }
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }

        return response()->json(array("status_code" => 200, "message" => "External requisition request has been raised. You'll be notified once its approved."));


        /*}
        else{

            return response()->json(array("status_code" => 300, "message" => "You have no rights to raise an external requisition."));


        }*/
    }

    public function getRequestDetails($request_id)
    {

        $item_request_details_arr = array();

        $inventory_request = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
            ->select('date_of_request', 'status', 'date_of_approval', 'name', 'inventory_requests.id')
            ->where(['inventory_requests.id' => $request_id])
            ->get();

        if (count($inventory_request) > 0) {
            $item_request_details_arr["item_details"] = $inventory_request;

            $item_request_details_arr["items"] = DB::table('inventory_item_requests')
                ->where(['inventory_request_id' => $request_id])
                ->join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('inventory_items.item_name', 'inventory_item_requests.id', 'quantity_requested')
                ->get();

            $item_request_details_arr["comments"] = inventory_item_request_comments::where(["item_id" => $request_id])
                ->join('users', 'users.id', '=', 'inventory_item_request_comments.user_id')
                ->select('item_comment', 'name', 'inventory_item_request_comments.created_at', 'users.id')
                ->orderBy('inventory_item_request_comments.created_at', 'asc')
                ->get();
        }



        return view('item_request_details', compact('item_request_details_arr'));
    }

    public function addDepartmentIrfApprovers(Request $request)
    {
        $irf_id = $request->irf_id;
        $irf_approvers = $request->irf_approvers;
        $mark_as_approved = $request->mark_as_approved;
        $department_id = $request->department_id;

        //add to approvers list if any
        $irf_request_obj = irf_requests::find($irf_id);
        $department_obj = department::find($department_id);
        $raised_by = User::find($irf_request_obj->from_user_id);

        if (count($irf_approvers) > 0) {

            try {

                DB::beginTransaction();

                $i = count($irf_approvers);

                foreach ($irf_approvers as $irf_approver) {

                    $external_requisition_current_approvers_obj = new external_requisition_current_approvers();

                    $external_requisition_current_approvers_obj->user_id  = $irf_approver;

                    $external_requisition_current_approvers_obj->irf_id  = $irf_id;

                    $external_requisition_current_approvers_obj->order  = $i;

                    $external_requisition_current_approvers_obj->save();

                    //if mark as approved approve for all users
                    if ($mark_as_approved == "yes") {

                        $today = Carbon::now();



                        $current_role = user_roles::where(["user_id" => $irf_approver])->select("role")->get();
                        $external_requisition_approval_list_obj = new external_requisition_approval_list();


                        $external_requisition_approval_list_obj->user_id = auth()->user()->id;
                        $external_requisition_approval_list_obj->irf_id = $irf_id;
                        $external_requisition_approval_list_obj->action_type = "approved";
                        $external_requisition_approval_list_obj->irf_date_time = $today->toDateTimeString();
                        $external_requisition_approval_list_obj->current_user_role = $current_role[0]->role;

                        $external_requisition_approval_list_obj->save();
                    } else {
                        //send email to approvers

                        if ($i == 1) {
                            try {

                                $user_approver = User::find($irf_approver);

                                \Mail::to($user_approver->email)->send(new IRFApprovalRequest($irf_request_obj, $user_approver, $raised_by, $department_obj));
                            } catch (\Exception $e) {
                            }
                        }
                    }

                    $i--;
                }


                //change status of irf if not marked as approved
                if ($mark_as_approved != "yes") {


                    $irf_request_obj->status = "pending";


                    $irf_request_obj->save();
                }

                DB::commit();


                session()->flash("message", "Success! External requisition approver(s) added.");
                return redirect()->route("getIRFDetails", ["irf_id" => $irf_id]);
            } catch (\Exception $e) {
                DB::rollBack();

                return back()->withErrors([
                    "message" => "An error occurred. please try again later"
                ]);
            }
        } else {
            return back()->withErrors([
                "message" => "No approvers selected"
            ]);
        }
    }

    public function getIRFDetails($irf_id)
    {

        $item_request_details_arr = array();

        $inventory_request = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
            ->select('irf_no', 'date_of_request', 'name', 'irf_requests.id', 'dept_code', 'departments.id as department_id')
            ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
            ->where(['irf_requests.id' => $irf_id])
            ->get();




        if (count($inventory_request) > 0) {
            $item_request_details_arr["item_details"] = $inventory_request;

            $item_request_details_arr["items"] = array();

            $items = DB::table('irf_item_requests')
                ->leftJoin("inventory_items", "irf_item_requests.inventory_item_id", "inventory_items.id")
                ->select("irf_item_requests.id", "irf_request_id", "item_desc", "quantity_requested", "item_remarks", "item_name")
                ->where(['irf_request_id' => $irf_id])
                ->get();


            if (count($items) > 0) {

                $can_approve_arr = array();

                foreach ($items as $item) {

                    $selected_supplier = irf_quotations::join("suppliers", "irf_quotations.supplier_id", "suppliers.id")
                        ->select("supplier_name")
                        ->where(["irf_item_id" => $item->id, "status" => "yes"])->get();

                    if (count($selected_supplier) > 0) {
                        $selected_supplier = $selected_supplier[0]->supplier_name;

                        array_push($can_approve_arr, $selected_supplier);
                    } else {
                        $selected_supplier = "Not selected";
                    }

                    array_push($item_request_details_arr["items"], array(
                        "id" => $item->id,
                        "item_desc" =>  $item->item_desc != null ? $item->item_desc : $item->item_name,
                        "quantity_requested" => $item->quantity_requested,
                        "selected_supplier" => $selected_supplier,
                        "item_remarks" => $item->item_remarks,
                        "quotations" => irf_quotations::where(["irf_item_id" => $item->id])->count()
                    ));
                }
            }

            $irf_comments = irf_item_request_comments::where(["item_id" => $irf_id])
                ->join('users', 'users.id', '=', 'irf_item_request_comments.user_id')
                ->select('item_comment', 'name', 'irf_item_request_comments.created_at', 'users.id', 'irf_item_request_comments.id as irf_comment_id')
                ->orderBy('irf_item_request_comments.created_at', 'asc')
                ->get();

            $item_request_details_arr["comments"] = array();

            foreach ($irf_comments as $irf_comment) {
                $irf_comments_files = irf_comments_uploads::where("irf_comment_id", $irf_comment->irf_comment_id)->get();

                array_push($item_request_details_arr["comments"], array(
                    "name" => $irf_comment->name,
                    "item_comment" => $irf_comment->item_comment,
                    "created_at" => Carbon::parse($irf_comment->created_at)->format("d M Y h:i A"),
                    "id" => $irf_comment->id,
                    "files" => $irf_comments_files
                ));
            }

            $item_request_details_arr["suppliers"] = suppliers::all();

            $item_request_details_arr["approvals"] = irf_status::where(["irf_id" => $irf_id])->get();


            //get irf approvers
            $approvers_arr = array();
            $approvers_ids = array();

            $approvers = external_requisition_current_approvers::join('users', 'external_requisition_current_approvers.user_id', 'users.id')
                ->leftJoin('user_roles', 'external_requisition_current_approvers.user_id', 'user_roles.user_id')
                ->where(["external_requisition_current_approvers.irf_id" => $irf_id])->select('users.name', 'external_requisition_current_approvers.user_id as id', 'role')->orderBy("order", "ASC")->get()->toArray();




            if (count($approvers) > 0) {

                $approver_exists = array();

                foreach ($approvers as $approver) {
                    //check if approver already approved

                    $irf_approved = external_requisition_approval_list::where(["user_id" => $approver["id"], "irf_id" => $irf_id])->get();

                    if (count($irf_approved) > 0) {

                        if (!in_array($approver["id"], $approver_exists)) {
                            array_push(
                                $approvers_arr,
                                array(
                                    "name" => $approver["name"],
                                    "id" => $approver["id"],
                                    "role" => $irf_approved[0]->current_user_role,
                                    "date_of_approval" => Carbon::parse($irf_approved[0]->irf_date_time)->format('d M Y'),
                                    "action_type" => $irf_approved[0]->action_type
                                )
                            );
                        }
                    } else {

                        if (!in_array($approver["id"], $approver_exists)) {
                            array_push(
                                $approvers_arr,
                                array(
                                    "name" => $approver["name"],
                                    "id" => $approver["id"],
                                    "role" => $approver["role"],
                                    "date_of_approval" => "",
                                    "action_type" => ""
                                )
                            );
                        }
                    }

                    array_push($approver_exists, $approver["id"]);
                }

                $approvers_collection = collect($approvers);

                $approvers_ids = $approvers_collection->pluck("id")->toArray();

                if (in_array(auth()->user()->id, $approvers_ids)) {
                    $item_request_details_arr["approver"] = true;
                    $item_request_details_arr["approved"] = external_requisition_approval_list::where(["user_id" => auth()->user()->id, "irf_id" => $irf_id, "action_type" => "approved"])->get()->count() > 0 ? true : false;
                    $item_request_details_arr["rejected"] = external_requisition_approval_list::where(["user_id" => auth()->user()->id, "irf_id" => $irf_id, "action_type" => "rejected"])->get()->count() > 0 ? true : false;
                } else {
                    $item_request_details_arr["approver"] = false;
                }
            } else {
                $item_request_details_arr["approver"] = false;
                $item_request_details_arr["approved"] = false;
                $item_request_details_arr["rejected"] = false;
            }
            $item_request_details_arr["approvers"] = $approvers_arr;


            $external_requisition_matrix_id = external_requisition_matrix::where(["department_id" => $inventory_request[0]->department_id])->get();


            if (count($external_requisition_matrix_id) > 0) {
                $department_irf_approvers = external_requisition_approval_order::join('users', 'external_requisition_approval_orders.user_id', 'users.id')
                    ->leftJoin('user_roles', 'external_requisition_approval_orders.user_id', 'user_roles.user_id')
                    ->where(["external_requisition_matrix_id" => $external_requisition_matrix_id[0]->id])
                    ->whereNotIn("external_requisition_approval_orders.user_id", $approvers_ids)
                    ->select('users.name', 'users.id as id', 'role')
                    ->orderBy("order", "DESC")
                    ->get()
                    ->toArray();
            } else {
                $department_irf_approvers = array();
            }

            $item_request_details_arr["department_irf_approvers"] = $department_irf_approvers;

            //check if logged in user is an approver and has approved


            return view('irf_request_details', compact('item_request_details_arr', 'can_approve_arr'));
        }
    }

    public function getPurchaseRequestDetails($irf_id)
    {
        $item_request_details_arr = array();

        $inventory_request = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
            ->select('irf_no', 'date_of_request', 'status', 'name', 'irf_requests.id', 'dept_code', 'departments.id as department_id', 'department_name')
            ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
            ->where(['irf_requests.id' => $irf_id])
            ->first();


        if (!is_null($inventory_request)) {
            $item_request_details_arr["item_details"] = $inventory_request;

            $item_request_details_arr["items"] = array();

            $items = DB::table('irf_item_requests')
                ->leftJoin("inventory_items", "irf_item_requests.inventory_item_id", "inventory_items.id")
                ->leftJoin("unit_of_measures", "irf_item_requests.uom_id", "unit_of_measures.id")
                ->select("irf_item_requests.id", "irf_request_id", "item_desc", "quantity_requested", "item_remarks", "item_name", "unit_of_measures.name as uom_name", "unit_of_measures.id as uom_id", "is_inventory_item", "inventory_item_id")
                ->where(['irf_request_id' => $irf_id])
                ->get();


            if (count($items) > 0) {

                $can_approve_arr = array();

                foreach ($items as $item) {

                    $product = "";

                    $selected_supplier = irf_quotations::join("suppliers", "irf_quotations.supplier_id", "suppliers.id")
                        ->select("supplier_name")
                        ->where(["irf_item_id" => $item->id, "status" => "yes"])->get();

                    if (count($selected_supplier) > 0) {
                        $selected_supplier = $selected_supplier[0]->supplier_name;

                        array_push($can_approve_arr, $selected_supplier);
                    } else {
                        $selected_supplier = "Not selected";
                    }

                    if ($item->is_inventory_item == "yes") {
                        $product = inventory_items::find($item->inventory_item_id);
                    }

                    //check if its an inventory_item

                    array_push($item_request_details_arr["items"], array(
                        "id" => $item->id,
                        "uom_name" => $item->uom_name,
                        "product" => $product,
                        "is_inventory_item" => $item->is_inventory_item == "yes" ? true : false,
                        "uom" => $item->uom_id,
                        "item_desc" =>  $item->item_desc != null ? $item->item_desc : $item->item_name,
                        "quantity_requested" => $item->quantity_requested,
                        "selected_supplier" => $selected_supplier,
                        "item_remarks" => $item->item_remarks,
                        "cost" => 0,
                        "quotations" => irf_quotations::where(["irf_item_id" => $item->id])->count()
                    ));
                }
            }




            $irf_comments = irf_item_request_comments::where(["item_id" => $irf_id])
                ->join('users', 'users.id', '=', 'irf_item_request_comments.user_id')
                ->select('item_comment', 'name', 'irf_item_request_comments.created_at', 'users.id', 'irf_item_request_comments.id as irf_comment_id')
                ->orderBy('irf_item_request_comments.created_at', 'asc')
                ->get();

            $item_request_details_arr["comments"] = array();

            foreach ($irf_comments as $irf_comment) {
                $irf_comments_files = irf_comments_uploads::where("irf_comment_id", $irf_comment->irf_comment_id)->get();

                array_push($item_request_details_arr["comments"], array(
                    "name" => $irf_comment->name,
                    "item_comment" => $irf_comment->item_comment,
                    "created_at" => Carbon::parse($irf_comment->created_at)->format("d M Y h:i A"),
                    "id" => $irf_comment->id,
                    "files" => $irf_comments_files
                ));
            }

            //$item_request_details_arr["approvals"] = irf_status::where(["irf_id" => $irf_id])->get();


            //get irf approvers
            $approvers_arr = array();
            $approvers_ids = array();

            $approvers = external_requisition_current_approvers::join('users', 'external_requisition_current_approvers.user_id', 'users.id')
                ->leftJoin('user_roles', 'external_requisition_current_approvers.user_id', 'user_roles.user_id')
                ->where(["external_requisition_current_approvers.irf_id" => $irf_id])->select('users.name', 'external_requisition_current_approvers.user_id as id', 'role', 'approval_status')->orderBy("order", "ASC")->get()->toArray();


            if (count($approvers) > 0) {

                $approver_exists = array();

                foreach ($approvers as $approver) {
                    //check if approver already approved

                    $irf_approved = external_requisition_approval_list::where(["user_id" => $approver["id"], "irf_id" => $irf_id])->get();

                    if (count($irf_approved) > 0) {

                        if (!in_array($approver["id"], $approver_exists)) {
                            array_push(
                                $approvers_arr,
                                array(
                                    "name" => $approver["name"],
                                    "id" => $approver["id"],
                                    "role" => $irf_approved[0]->current_user_role,
                                    "date_of_approval" => Carbon::parse($irf_approved[0]->irf_date_time)->format('d M Y'),
                                    "approval_status" => $approver["approval_status"]
                                )
                            );
                        }
                    } else {

                        if (!in_array($approver["id"], $approver_exists)) {
                            array_push(
                                $approvers_arr,
                                array(
                                    "name" => $approver["name"],
                                    "id" => $approver["id"],
                                    "role" => $approver["role"],
                                    "date_of_approval" => "",
                                    "approval_status" => $approver["approval_status"]
                                )
                            );
                        }
                    }

                    array_push($approver_exists, $approver["id"]);
                }

                $approvers_collection = collect($approvers);

                $approvers_ids = $approvers_collection->pluck("id")->toArray();

                if (in_array(auth()->user()->id, $approvers_ids)) {
                    $item_request_details_arr["approver"] = true;
                    $item_request_details_arr["approved"] = external_requisition_approval_list::where(["user_id" => auth()->user()->id, "irf_id" => $irf_id, "action_type" => "approved"])->get()->count() > 0 ? true : false;
                    $item_request_details_arr["rejected"] = external_requisition_approval_list::where(["user_id" => auth()->user()->id, "irf_id" => $irf_id, "action_type" => "rejected"])->get()->count() > 0 ? true : false;
                } else {
                    $item_request_details_arr["approver"] = false;
                }
            } else {
                $item_request_details_arr["approver"] = false;
                $item_request_details_arr["approved"] = false;
                $item_request_details_arr["rejected"] = false;
            }
            $item_request_details_arr["approvers"] = $approvers_arr;


            $external_requisition_matrix_id = external_requisition_matrix::where(["department_id" => $inventory_request->department_id])->get();


            if (count($external_requisition_matrix_id) > 0) {
                $department_irf_approvers = external_requisition_approval_order::join('users', 'external_requisition_approval_orders.user_id', 'users.id')
                    ->leftJoin('user_roles', 'external_requisition_approval_orders.user_id', 'user_roles.user_id')
                    ->where(["external_requisition_matrix_id" => $external_requisition_matrix_id[0]->id])
                    ->whereNotIn("external_requisition_approval_orders.user_id", $approvers_ids)
                    ->select('users.name', 'users.id as id', 'role')
                    ->orderBy("order", "DESC")
                    ->get()
                    ->toArray();
            } else {
                $department_irf_approvers = array();
            }

            $item_request_details_arr["department_irf_approvers"] = $department_irf_approvers;

            $irf_approver = external_requisition_current_approvers::where(["user_id" => auth()->user()->id, "irf_id" => $irf_id, "approval_status" => "pending"])->first();


            if (!is_null($irf_approver)) {
                $item_request_details_arr["can_approve_irf"] = true;
            } else {
                $item_request_details_arr["can_approve_irf"] = false;
            }

            //check if logged in user is an approver and has approved

        }

        return response()->json($item_request_details_arr);
    }

    public function generateQuotation(Request $request)
    {

        $company_details = getCurrentCompanyDetails();


        $item_ids = Arr::flatten(Arr::pluck($request->all(), "id"));

        $timestamp = Carbon::now()->timestamp;

        $company_name = str_replace(" ", "_", $company_details->name);




        (new QuotationExport($item_ids))->store('/public/' . $company_name . "_" . $timestamp . '_supplier_quotation.xlsx');

        //return \response()->json();

        return response()->json(array("message" => asset('/storage/' . $company_name . "_" . $timestamp . '_supplier_quotation.xlsx')));


        //return response()->json(\Maatwebsite\Excel\Excel::store(new QuotationExport($item_ids), 'supplier_quotations.xlsx', 'local'));

    }

    /*public function importQuotation(Request $request)
    {
        try {

            //check if quotation

            $quotation_exists = irf_quotations::where(["irf_id" => $request->irf_id, "supplier_id" => $request->supplier_id])->count();

            if($quotation_exists < 1){

                $supplier_quotation_path = "";

                if($request->hasFile('supplier_quotation_file')){
                    $image = $request->file('supplier_quotation_file');
                    $photoName = $image->getClientOriginalName()."_".uniqid().'.'.$image->getClientOriginalExtension();

                    $destinationPath = public_path('/po_files');

                    $image->move($destinationPath, $photoName);

                    $supplier_quotation_path = url('/')."/po_files/".$photoName;
                }

                if($request->hasFile('quotation_file')){


                    $image = $request->file('quotation_file');

                    $photoName = uniqid().'.'.$image->getClientOriginalExtension();


                    $extension = File::extension($request->quotation_file->getClientOriginalName());


                    if ($extension == "xlsx" || $extension == "xls"){

                        $destinationPath =  storage_path('/app');

                        $image->move($destinationPath, $photoName);

                        $po_file = url('/')."/app/".$photoName;

                        $path = $request->quotation_file->getClientOriginalName();

                        //return returnFailureJson($photoName);

                        Excel::import(new QuotationImport($request->supplier_id, $request->irf_id), $photoName);

                       irf_quotation_files::create(array(
                            "file_url" => $supplier_quotation_path,
                            "irf_id" => $request->irf_id,
                            "supplier_id" => $request->supplier_id
                        ));

                        return returnSuccessJson();

                    }
                    else {
                        throw new \Exception("Wrong file extension. Please use an excel file");

                    }
                }
                else{

                    throw new \Exception("An error occurred. Please try again");

                }
            }
            else{
                throw new \Exception("Quotation already exists.");
            }

        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage()); //response()->json();
        }
    }*/

    public function importQuotation(Request $request)
    {
        try {

            //check if quotation

            $quotation_exists = irf_quotations::where(["irf_id" => $request->irf_id, "supplier_id" => $request->supplier_id])->count();

            if ($quotation_exists < 1) {


                $supplier_quotation_path = "";

                if ($request->hasFile('supplier_quotation_file')) {
                    $image = $request->file('supplier_quotation_file');
                    $photoName = $image->getClientOriginalName() . "_" . uniqid() . '.' . $image->getClientOriginalExtension();

                    $destinationPath = public_path('/po_files');

                    $image->move($destinationPath, $photoName);

                    $supplier_quotation_path = url('/') . "/po_files/" . $photoName;
                }




                DB::beginTransaction();
                irf_quotation_files::create(array(
                    "file_url" => $supplier_quotation_path,
                    "irf_id" => $request->irf_id,
                    "supplier_id" => $request->supplier_id
                ));

                $items = json_decode($request->items, true);

                foreach ($items as $item) {

                    irf_quotations::create(array(
                        "irf_id" => $request->irf_id,
                        "irf_item_id" => $item["id"],
                        "supplier_id" => $request->supplier_id,
                        "unit_cost" => $item["cost"],
                        "status" => $request->mark_as_selected  ? "yes" : "no",
                        "qty" => $item["quantity_requested"]
                    ));
                }

                DB::commit();

                return returnSuccessJson();
            } else {
                throw new \Exception("Quotation already exists.");
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return returnFailureJson($e->getMessage()); //response()->json();
        }
    }

    public function deleteSupplierQuotationFile($supplier_id, $irf_id)
    {
        irf_quotation_files::where(["supplier_id" => $supplier_id, "irf_id" => $irf_id])->delete();

        return redirect("/viewIRFQuotations/" . $irf_id);
    }

    public function filterDeliveredInventory($start_date, $end_date)
    {

        if ($start_date != "all") {
            $issued_items = inventory_item_requests::whereBetween("")->get();
        }
    }


    public function issueItemsIrf(Request $request)
    {

        try {

            DB::beginTransaction();


            $today = Carbon::today();

            $item_id = $request->item_id;

            $inventory_request = inventory_requests::find($item_id);

            $inventory_request->status = "issued";

            $inventory_request->save();

            //get items requested
            $inventory_items = DB::table('inventory_item_requests')
                ->where(['inventory_request_id' => $item_id])
                ->join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->join('inventory_requests', 'inventory_requests.id', '=', 'inventory_item_requests.inventory_request_id')
                ->select('inventory_items.item_name', 'inventory_item_requests.id', 'quantity_requested', 'inventory_item_requests.item_id', 'inventory_requests.from_user_id')
                ->get();



            //get department warehouse
            /*$department_details = inventory_requests::leftJoin("departments","inventory_requests.department_id","departments.id")
                ->select("warehouse_id","departments.id")->where(["inventory_requests.id" => $item_id])->get();*/


            //reduce stock
            foreach ($inventory_items as $inventory_item) {

                //check item availability

                $stock_inventory_item = DB::table("inventory_items")->where("id", $inventory_item->item_id)->first();

                DB::table("inventory_items")->where("id", $inventory_item->item_id)->update(["available_balance" => $stock_inventory_item->available_balance > 0 ? $stock_inventory_item->available_balance - $inventory_item->quantity_requested : 0]);
                /*$stock_inventory_item->available_balance = $stock_inventory_item->available_balance - $inventory_item->quantity_requested;

                $stock_inventory_item->save();*/


                $items_issued_obj = new items_issued();

                $items_issued_obj->item_id = $inventory_item->item_id;
                $items_issued_obj->quantity_issued = $inventory_item->quantity_requested;
                $items_issued_obj->user_id = $inventory_item->from_user_id;
                $items_issued_obj->date_of_issue = $today->format('Y-m-d');

                $items_issued_obj->save();




                //check if item exists
                /*$department_inventory_exists = department_inventory::where(["item_id" => $inventory_item->item_id,"department_id" => $department_details[0]->id])->get();

                if(count($department_inventory_exists) < 1){

                    $department_inventory = new department_inventory();

                    //$department_inventory->department_id = $department_details[0]->id;
                    $department_inventory->warehouse_id = $department_details[0]->warehouse_id;
                    $department_inventory->item_id = $inventory_item->item_id;
                    $department_inventory->opening_stock = $inventory_item->quantity_requested;
                    $department_inventory->available_stock = $inventory_item->quantity_requested;

                    $department_inventory->save();


                }
                else{

                    $available_stock = $department_inventory_exists[0]->available_stock + $inventory_item->quantity_requested;

                    DB::table("department_inventories")
                        ->where('item_id', $inventory_item->item_id)
                        ->update(['available_stock' => $available_stock]);
                }*/
            }

            DB::commit();

            return response()->json(array("status_code" => 200));
        } catch (\Exception $e) {

            DB::rollback();

            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }

    public function getDepartmentItemsIssued()
    {
        $department_obj = new DepartmentController();

        $user = User::find(auth()->user()->id);
        $department_hod = $department_obj->getDepartmentHOD($user);

        $department_issues_arr = array();

        $department_issues = department_inventory_issues::leftJoin('users', 'department_inventory_issues.user_id', 'users.id')
            ->leftJoin('inventory_items', 'department_inventory_issues.item_id', 'inventory_items.id')
            ->select('item_name', 'product_code', 'quantity_issued', 'date_of_issue', 'name', 'issue_type', 'hospital_no')
            ->where(["department_id" => $department_hod[0]->id])
            ->paginate(10);


        foreach ($department_issues as $department_issue) {

            array_push($department_issues_arr, array(
                'item_name' => $department_issue["item_name"],
                'product_code' => $department_issue["product_code"],
                'quantity_issued' => $department_issue["quantity_issued"],
                'date_of_issue' => Carbon::parse($department_issue["date_of_issue"])->format('d M Y'),
                'name' => $department_issue["name"],
                'issue_type' => $department_issue["issue_type"],
                'hospital_no' => $department_issue["hospital_no"]
            ));
        }

        $response = [
            'pagination' => [
                'total' => $department_issues->total(),
                'per_page' => $department_issues->perPage(),
                'current_page' => $department_issues->currentPage(),
                'last_page' => $department_issues->lastPage(),
                'from' => $department_issues->firstItem(),
                'to' => $department_issues->lastItem()
            ],
            'data' => $department_issues_arr
        ];




        return response()->json($response);
    }

    public function issueDepartmentItem(Request $request)
    {
        $item_id = $request->item_id;
        $quantity_issued = $request->quantity_issued;
        $item_name = $request->item_name;
        $employee_id = $request->employee_id;
        $date_issued = $request->date_issued;
        $user_type = $request->user_type;
        $hospital_no = $request->hospital_no;

        $age = $request->age;
        $gender = $request->gender;
        $patient_name = $request->patient_name;

        $full_names = $hospital_no;

        if ($user_type == "guest") {
            $employee_id = 0;
        } else {
            $full_names = "";
        }

        try {

            DB::beginTransaction();

            $user = User::find(auth()->user()->id);

            $department_obj = new DepartmentController();

            $department = $department_obj->getDepartmentHOD($user);

            $stock_inventory_item = department_inventory::where(["item_id" => $item_id, "department_id" => $department[0]->id])->get();


            if (($stock_inventory_item[0]->available_stock - $quantity_issued) < 0) {
                throw new \Exception("The inventory stock for item " . $item_name . " is less than the requested quantity");
            }

            DB::table("department_inventories")
                ->where(["item_id" => $item_id, "department_id" => $department[0]->id])
                ->update(['available_stock' => $stock_inventory_item[0]->available_stock - $quantity_issued]);

            $department_issued_obj = new department_inventory_issues();

            $department_issued_obj->item_id = $item_id;
            $department_issued_obj->quantity_issued = $quantity_issued;
            $department_issued_obj->user_id = $employee_id;
            $department_issued_obj->issue_type = $user_type;

            if ($user_type == "guest") {
                $department_issued_obj->hospital_no = $hospital_no;
                $department_issued_obj->age = $age;
                $department_issued_obj->gender = $gender;
                $department_issued_obj->patient_name = $patient_name;
            }


            $department_issued_obj->department_id = $department[0]->id;
            $department_issued_obj->date_of_issue = $date_issued;

            $department_issued_obj->save();

            DB::commit();

            return response()->json(array("status_code" => 200));
        } catch (\Exception $e) {
            DB::rollback();

            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }

    public function issuePharmacyItem(Request $request)
    {

        $item_id = $request->item_id;
        $hospital_no = $request->hospital_no;
        $quantity_issued = $request->quantity_issued;
        $item_name = $request->item_name;
        $user_type = $request->user_type;
        $employee_id = $request->employee_id;

        $full_names = $hospital_no;

        if ($user_type == "Guest") {
            $employee_id = 0;
        } else {
            $full_names = "";
        }


        $date_arr = explode("/", $request->date_issued);

        $date_issued =  $date_arr[2] . "-" . $date_arr[0] . "-" . $date_arr[1];


        try {

            DB::beginTransaction();

            $stock_inventory_item = pharmacy_items::find($item_id);

            if (($stock_inventory_item->available_balance - $quantity_issued) < 1) {
                throw new \Exception("The inventory stock for item " . $item_name . " is less than the requested quantity");
            }

            $stock_inventory_item->available_balance = $stock_inventory_item->available_balance - $quantity_issued;

            $stock_inventory_item->save();

            $pharamcy_issued_obj = new pharmacy_items_issued();

            $pharamcy_issued_obj->item_id = $item_id;
            $pharamcy_issued_obj->quantity_issued = $quantity_issued;
            $pharamcy_issued_obj->hospital_no = $hospital_no;
            $pharamcy_issued_obj->employee_id = $employee_id;
            $pharamcy_issued_obj->issue_type = $user_type;
            $pharamcy_issued_obj->date_of_issue = $date_issued;


            $pharamcy_issued_obj->save();

            DB::commit();

            if ($user_type != "Guest") {
                $user =  User::find($employee_id);
                $full_names = $user->name;
            }



            session()->flash("message", "Success! " . $item_name . " issued to " . $full_names);

            return redirect("/pharmacy");
        } catch (\Exception $e) {
            DB::rollback();

            return back()->withErrors([
                "message" => $e->getMessage()
            ]);
        }
    }

    /*public function approveIRFViaApprovalMatrix(Request $request)
    {
        $irf_id = $request->irf_id;
        $department_id = $request->department_id;
        $additional_comments = $request->additional_comments;

        //$user = User::find(auth()->user()->id);
        $today = Carbon::now();


        //check if user can approve
       $users_can_approve = Arr::flatten(external_requisition_current_approvers::where(["irf_id" => $irf_id])->get()->pluck("user_id")->toArray());

        if(in_array(auth()->user()->id,$users_can_approve)){

            $user_approved = external_requisition_approval_list::where([["user_id","=", auth()->user()->id], ["irf_id","=", $irf_id],["action_type","!=", "approved"]])->get()->count();

            //get next approver

            $next_approver_irf = $this->getNextApprover($irf_id);
            $user_next_approver_irf = "";

            if(count($next_approver_irf) > 0){
                $user_next_approver_irf = User::find($next_approver_irf[0]->user_id);
            }

            if($user_approved < 1 ){

                if( $user_next_approver_irf->id ==  auth()->user()->id){
                    try{

                        DB::beginTransaction();

                        $current_role = user_roles::where(["user_id" => auth()->user()->id])->select("role")->get();
                        $external_requisition_approval_list_obj = new external_requisition_approval_list();

                        $external_requisition_approval_list_obj->user_id = auth()->user()->id;
                        $external_requisition_approval_list_obj->irf_id = $irf_id;
                        $external_requisition_approval_list_obj->action_type = "approved";
                        $external_requisition_approval_list_obj->irf_date_time = $today->toDateTimeString();
                        $external_requisition_approval_list_obj->current_user_role = $current_role[0]->role;

                        $external_requisition_approval_list_obj->save();


                        //get all irf approvers
                        $approvers = Arr::flatten(external_requisition_current_approvers::where(["irf_id" => $irf_id])->select("user_id")->get()->pluck("user_id")->toArray());

                        $approved = Arr::flatten(external_requisition_approval_list::where(["irf_id" => $irf_id,"action_type" => "approved"])->select("user_id")->get()->pluck("user_id")->toArray());

                        $irf = irf_requests::find($irf_id);

                        if($approvers == $approved){
                            DB::table("irf_requests")->where(["id" => $irf_id])->update(["status" => "approved"]);

                            // send success email for approval
                            try{

                                $raised_by_user = User::find($irf->from_user_id);

                                \Mail::to($raised_by_user->email)->send(new ExternalRequisitionApproved($irf, $raised_by_user));

                            }
                            catch (\Exception $e){

                            }

                            //get user who has the role of procurement and send email for po generation
                            $users_procurement = user_roles::join('users','users.id','user_roles.user_id')->where(["role" => "Procurement"])->get();

                            if(count($users_procurement) > 0){
                                foreach ($users_procurement as $user_procurement){
                                    try{

                                        $procurement_user = User::find($user_procurement->user_id);

                                        \Mail::to($procurement_user->email)->send(new POGenerationRequest($irf, $procurement_user));

                                    }
                                    catch (\Exception $e){

                                    }
                                }
                            }


                        }
                        else{
                            //send email to the next approver
                            $next_approver = $this->getNextApprover($irf_id);

                            if(count($next_approver) > 0){
                                $user_next_approver = User::find($next_approver[0]->user_id);
                                $raised_by = User::find($irf->from_user_id);
                                $department_obj = department::find($department_id);


                                try{

                                    \Mail::to($user_next_approver->email)->send(new IRFApprovalRequest($irf,$user_next_approver, $raised_by,$department_obj));

                                }
                                catch (\Exception $e){

                                }
                            }

                        }





                        $irf_comment_obj = new irf_item_request_comments();

                        $irf_comment_obj->item_id = $irf_id;
                        $irf_comment_obj->item_comment = $additional_comments;
                        $irf_comment_obj->user_id = auth()->user()->id;

                        $irf_comment_obj->save();

                        DB::commit();

                        session()->flash("message","Success! External requisition approved.");
                        return redirect()->route("getIRFDetails",["irf_id" => $irf_id ]);
                    }
                    catch (\Exception $e){
                        DB::rollBack();

                        return back()->withErrors([
                            "message" => $e->getMessage()
                        ]);
                    }
                }
                else{

                    return back()->withErrors([
                        "message" => $user_next_approver_irf->name." has not approved. You can only approve after he/she approves"
                    ]);
                }

            }
            else{
                return back()->withErrors([
                    "message" => "Already approved."
                ]);
            }
        }
        else{
            return back()->withErrors([
                "message" => "You have no permission to approve External requisition. Contact system admin for more information."
            ]);
        }

    }*/

    public function approveIRFViaApprovalMatrix(Request $request)
    {

        try {
            $user_can_approve = external_requisition_current_approvers::where(["irf_id" => $request->irf_id, "user_id" => auth()->user()->id])->count();

            if ($user_can_approve > 0) {



                DB::beginTransaction();

                $irf_obj = irf_requests::find($request->irf_id);

                external_requisition_current_approvers::where(["irf_id" => $request->irf_id, "user_id" => auth()->user()->id])
                    ->update(["approval_status" => "approved"]);

                $comment = "Purchase request approved by " . auth()->user()->name;

                $irf_comment_obj = new irf_item_request_comments();

                $irf_comment_obj->item_id = $request->irf_id;
                $irf_comment_obj->item_comment = $comment;
                $irf_comment_obj->user_id = auth()->user()->id;

                $irf_comment_obj->save();


                //check if PO is fully approved
                $expected_num_of_approvers = external_requisition_current_approvers::where(["irf_id" => $request->irf_id])->count();

                $currently_approved = external_requisition_current_approvers::where(["irf_id" => $request->irf_id, "approval_status" => "approved"])->count();


                DB::commit();

                //event(new PoApproved($purchase_order));

                if ($expected_num_of_approvers == $currently_approved) {

                    $irf_obj->status = "approved";

                    $irf_obj->save();


                    $raisedBy = User::find($irf_obj->from_user_id);


                    try {

                        $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been approved.";
                        $subject = "Purchase request approved";


                        $company_details = getCurrentCompanyDetails();


                        //$internalRequisition = irf_requests::find($irf_request_obj->id);

                        //throw new \Exception($internalRequisition->status);

                        $this->sendPurchaseRequestEmail($company_details->name, $request->irf_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject, "", true);
                    } catch (\Exception $e) {
                        throw new \Exception($e->getMessage());
                    }
                } else {
                    $approver_with_the_least_limit = Arr::flatten(external_requisition_current_approvers::where("irf_id", $request->irf_id)->where("approval_status", "pending")->select("user_id")->orderBy("order", "asc")->limit(1)->get()->toArray());


                    foreach ($approver_with_the_least_limit as $approver) {


                        $user = User::find($approver);

                        //$requested_by = User::find($irf_obj->from_user_id);



                        $raisedBy = User::find($irf_obj->from_user_id);


                        try {

                            $message = "Hi " . $user->name . ", <br/> Please see below purchase order from " . $raisedBy->name;


                            $subject = "Purchase request from " . $raisedBy->name;

                            $company_details = getCurrentCompanyDetails();


                            //$internalRequisition = irf_requests::find($irf_request_obj->id);

                            //throw new \Exception($internalRequisition->status);

                            $this->sendPurchaseRequestEmail($company_details->name,  $request->irf_id, $user, $company_details->database_name, $user->email, $message, $subject, "", true);
                        } catch (\Exception $e) {
                            throw new \Exception($e->getMessage());
                        }
                    }
                }




                return returnSuccessJson();
            } else {

                throw new \Exception("You have not been added as an approver. Kindly contact system admin.");
            }
        } catch (\Exception $e) {

            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }

    public function rejectIRFViaApprovalMatrix(Request $request)
    {

        //check if user can approve
        $users_can_approve = external_requisition_current_approvers::where(["irf_id" => $request->irf_id, "user_id" => auth()->user()->id])->count();

        if ($users_can_approve > 0) {

            try {

                //$company_details = getCurrentCompanyDetails();

                DB::beginTransaction();

                external_requisition_current_approvers::where(["irf_id" => $request->irf_id, "user_id" => auth()->user()->id])
                    ->update(["approval_status" => "rejected"]);

                $comment = "Purchase request rejected by " . auth()->user()->name;

                $irf_comment_obj = new irf_item_request_comments();

                $irf_comment_obj->item_id = $request->irf_id;
                $irf_comment_obj->item_comment = $comment;
                $irf_comment_obj->user_id = auth()->user()->id;

                $irf_comment_obj->save();


                $purchase_request = irf_requests::find($request->irf_id);

                $purchase_request->status = "rejected";

                $purchase_request->save();

                DB::commit();

                //event(new PoApproved($purchase_order));

                $raisedBy = User::find($purchase_request->from_user_id);

                $message = "Hi " . $raisedBy->name . ", <br/> Your purchase request has been rejected by " . auth()->user()->name;

                $subject = "Purchase request rejected";

                //$this->sendPurchaseOrderEmail($company_details->name, $po_id, $raisedBy, $company_details->database_name, $raisedBy->email, $message, $subject);

                return returnSuccessJson();
            } catch (\Exception $e) {

                DB::rollBack();

                return returnFailureJson($e->getMessage());
            }
        } else {
            return returnFailureJson("You have not been added as an approver. Kindly contact system admin.");
        }
    }


    public function getNextApprover($irf_id)
    {

        try {

            $next_approver = external_requisition_current_approvers::join("users", "users.id", "external_requisition_current_approvers.user_id")->select("name", "external_requisition_current_approvers.id", "user_id")->where(["irf_id" => $irf_id, "approval_status" => "pending"])->orderBy("order", "asc")->first();

            /*$approvers = Arr::flatten(external_requisition_current_approvers::where(["irf_id" => $irf_id])->select("user_id")->get()->pluck("user_id")->toArray());


            $approved = Arr::flatten(external_requisition_approval_list::where(["irf_id" => $irf_id,"action_type" => "approved"])->select("user_id")->get()->pluck("user_id")->toArray());


            $collection = collect($approvers);

            $not_approved = $collection->diff($approved)->toArray();*/

            return $next_approver;
        } catch (\Exception $e) {
            return array();
        }
    }


    public function addPRComment(Request $request)
    {
        try {

            $irf_comments_obj = new irf_item_request_comments();

            $irf_comments_obj->item_id = $request->irf_id;
            $irf_comments_obj->item_comment = $request->comment;
            $irf_comments_obj->user_id = auth()->user()->id;

            $irf_comments_obj->save();

            if (!empty($request->comment_file)) {

                $irf_file = $request->comment_file;

                $irf_comments_uploads_obj = new irf_comments_uploads();

                $irf_comments_uploads_obj->irf_comment_id = $irf_comments_obj->id;
                $irf_comments_uploads_obj->file_name = $irf_file["fileName"];
                $irf_comments_uploads_obj->file_content_type = $irf_file["fileName"];
                $irf_comments_uploads_obj->url = $irf_file["fileUrl"];

                $irf_comments_uploads_obj->save();
            }

            $companyDetails = getCurrentCompanyDetails();

            $approvers = Arr::flatten(external_requisition_current_approvers::where("irf_id", $request->irf_id)->select("user_id")->get()->toArray());


            $irf = irf_requests::find($request->irf_id);

            $raisedBy = User::find($irf->from_user_id);

            foreach ($approvers as $approver) {

                if (auth()->user()->id != $approver) {
                    $user = User::find($approver);

                    $message = "Hi " . $user->name . ", <br/> Purchase request commented by " . auth()->user()->name . " <br/> " . $request->comment . "<br/>";

                    $this->sendPurchaseRequestEmail($companyDetails->name, $request->irf_id, $raisedBy, $companyDetails->database_name, $raisedBy->email, $message, auth()->user()->name . " has commented on your purchase request", "", true);
                }
            }

            if (!in_array(auth()->user()->id, $approvers)) {


                $user = User::find($raisedBy->from_user_id);

                $message = "Hi " . $user->name . ", <br/> Purchase request commented by " . auth()->user()->name . " <br/> " . $request->comment . "<br/>";

                $this->sendPurchaseRequestEmail($companyDetails->name, $request->irf_id, $raisedBy, $companyDetails->database_name,  $raisedBy->email, $message, auth()->user()->name . " has commented on your purchase request", "", true);
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function approveIrfBulk(Request $request)
    {
        $irfs = $request->irfs;


        $additional_comments = $request->additional_comments;

        $today = Carbon::now();

        try {



            DB::beginTransaction();
            foreach ($irfs as $irf) {

                $users_can_approve = Arr::flatten(external_requisition_current_approvers::where(["irf_id" => $irf["id"]])->get()->pluck("user_id")->toArray());


                if (in_array(auth()->user()->id, $users_can_approve)) {

                    $user_approved = external_requisition_approval_list::where([["user_id", "=", auth()->user()->id], ["irf_id", "=", $irf["id"]], ["action_type", "!=", "approved"]])->get()->count();

                    if ($user_approved < 1) {

                        $next_approver_irf = $this->getNextApprover($irf["id"]);
                        $user_next_approver_irf = "";

                        if (count($next_approver_irf) > 0) {
                            $user_next_approver_irf = User::find($next_approver_irf[0]->user_id);
                        }

                        if ($user_next_approver_irf->id ==  auth()->user()->id) {


                            $this->addUserToIrfApprovalList(auth()->user()->id, $irf["id"], "approved", $today->toDateTimeString());


                            //get all irf approvers
                            $approvers = $this->getAllIrfApprovers($irf["id"]);

                            //get all users who have approved
                            $approved = $this->getIrfApprovedUsers($irf["id"], "approved");

                            $irf_obj = irf_requests::find($irf["id"]);


                            if ($approvers == $approved) {


                                DB::table("irf_requests")->where(["id" => $irf["id"]])->update(["status" => "approved"]);

                                // send success email for approval
                                $this->emailExternalRequisitionApproved($irf_obj);

                                //get user who have the role of procurement and send email for po generation
                                $this->emailProcurementForPOGeneration($irf_obj);
                            } else {
                                //send email to the next approver
                                $collection = collect($approvers);

                                $not_approved = $collection->diff($approved);

                                $next_approver = external_requisition_current_approvers::whereIn("user_id", $not_approved)->orderBy('order', "ASC")->limit(1)->get();

                                if (count($next_approver) > 0) {
                                    $user_next_approver = User::find($next_approver[0]->user_id);
                                    $raised_by = User::find($irf_obj->from_user_id);
                                    $department_obj = department::find($irf["department_id"]);

                                    $this->emailNextIrfApprover($irf_obj, $user_next_approver, $raised_by, $department_obj);
                                }
                            }


                            //add comments

                            if (!empty(trim($additional_comments))) {
                                $this->addExternalRequisitionComments($irf["id"], $additional_comments, auth()->user()->id);
                            }
                        }
                    }
                } else {
                    return response()->json(array("status_code" => 300, "message" => "You have no permission to approve " . $irf['irf_no'] . " . Contact system admin for more information."));
                }
            }

            DB::commit();

            return response()->json(array("status_code" => 200, "message" => "success"));
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }

    public function rejectIRFBulk(Request $request)
    {
        $irfs = $request->irfs;


        $additional_comments = $request->additional_comments;

        $today = Carbon::now();

        try {


            DB::beginTransaction();
            foreach ($irfs as $irf) {

                $users_can_approve = Arr::flatten(external_requisition_current_approvers::where(["irf_id" => $irf["id"]])->get()->pluck("user_id")->toArray());


                if (in_array(auth()->user()->id, $users_can_approve)) {

                    $user_approved = external_requisition_approval_list::where([["user_id", "=", auth()->user()->id], ["irf_id", "=", $irf["id"]], ["action_type", "!=", "approved"]])->get()->count();



                    if ($user_approved < 1) {

                        $this->addUserToIrfApprovalList(auth()->user()->id, $irf["id"], "rejected", $today->toDateTimeString());

                        //add comments

                        if (!empty(trim($additional_comments))) {
                            $this->addExternalRequisitionComments($irf["id"], $additional_comments, auth()->user()->id);
                        }
                    }
                } else {
                    return response()->json(array("status_code" => 300, "message" => "You have no permission to reject " . $irf['irf_no'] . " . Contact system admin for more information."));
                }
            }

            DB::commit();

            return response()->json(array("status_code" => 200, "message" => "success"));
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }

    public function addExternalRequisitionComments($irf_id, $additional_comments, $user_id)
    {
        $irf_comment_obj = new irf_item_request_comments();

        $irf_comment_obj->item_id = $irf_id;
        $irf_comment_obj->item_comment = $additional_comments;
        $irf_comment_obj->user_id = $user_id;

        $irf_comment_obj->save();
    }

    public function addUserToIrfApprovalList($user_id, $irf_id, $action_type, $date)
    {
        $current_role = user_roles::where(["user_id" => $user_id])->select("role")->get();

        $external_requisition_approval_list_obj = new external_requisition_approval_list();

        $external_requisition_approval_list_obj->user_id = $user_id;
        $external_requisition_approval_list_obj->irf_id = $irf_id;
        $external_requisition_approval_list_obj->action_type = $action_type;
        $external_requisition_approval_list_obj->irf_date_time = $date;
        $external_requisition_approval_list_obj->current_user_role = $current_role[0]->role;

        $external_requisition_approval_list_obj->save();
    }

    public function getAllIrfApprovers($irf_id)
    {
        return Arr::flatten(external_requisition_current_approvers::where(["irf_id" => $irf_id])->select("user_id")->get()->pluck("user_id")->toArray());
    }

    public function getIrfApprovedUsers($irf_id, $status)
    {
        return Arr::flatten(external_requisition_approval_list::where(["irf_id" => $irf_id, "action_type" => $status])->select("user_id")->get()->pluck("user_id")->toArray());
    }

    public function emailExternalRequisitionApproved($irf_obj)
    {
        try {
            dispatch(new ExternalRequisitionApprovedJob($irf_obj));
        } catch (\Exception $e) {
        }
    }

    public function emailNextIrfApprover($irf_obj, $user_next_approver, $raised_by, $department_obj)
    {
        try {
            dispatch(new IRFApprovalRequestJob($irf_obj, $user_next_approver, $raised_by, $department_obj));
        } catch (\Exception $e) {
        }
    }

    public function emailProcurementForPOGeneration($irf_obj)
    {
        $users_procurement = user_roles::join('users', 'users.id', 'user_roles.user_id')->where(["role" => "Procurement"])->get();

        if (count($users_procurement) > 0) {
            foreach ($users_procurement as $user_procurement) {
                $procurement_user = User::find($user_procurement->user_id);

                $this->dispatch(new POGenerationRequestJob($irf_obj, $procurement_user));
            }
        }
    }

    /*public function rejectIRFViaApprovalMatrix(Request $request)
    {
        $irf_id = $request->irf_id;
        $department_id = $request->department_id;
        $additional_comments = $request->additional_comments;

        //$user = User::find(auth()->user()->id);
        $today = Carbon::now();

        //check if user can reject
        $users_can_approve = Arr::flatten(external_requisition_current_approvers::where(["irf_id" => $irf_id])->get()->pluck("user_id")->toArray());

        if(in_array(auth()->user()->id,$users_can_approve)){

            $user_rejected = external_requisition_approval_list::where([["user_id","=", auth()->user()->id], ["irf_id","=", $irf_id],["action_type","!=", "approved"]])->get()->count();

            if($user_rejected < 1){
                try{

                    DB::beginTransaction();

                    $current_role = user_roles::where(["user_id" => auth()->user()->id])->select("role")->get();

                    $external_requisition_approval_list_obj = new external_requisition_approval_list();

                    $external_requisition_approval_list_obj->user_id = auth()->user()->id;
                    $external_requisition_approval_list_obj->irf_id = $irf_id;
                    $external_requisition_approval_list_obj->action_type = "rejected";
                    $external_requisition_approval_list_obj->irf_date_time = $today->toDateTimeString();
                    $external_requisition_approval_list_obj->current_user_role = $current_role[0]->role;

                    $external_requisition_approval_list_obj->save();

                    $irf_comment_obj = new irf_item_request_comments();

                    $irf_comment_obj->item_id = $irf_id;
                    $irf_comment_obj->item_comment = $additional_comments;
                    $irf_comment_obj->user_id = auth()->user()->id;

                    $irf_comment_obj->save();

                    DB::commit();

                    //get details of the person who raised the IRF

                    $irf = irf_requests::find($irf_id);

                    $raised_by_user = User::find($irf->from_user_id);


                    // send email for rejection
                    try{
                        \Mail::to($raised_by_user->email)->send(new ExternalRequisitionRejected($additional_comments, $irf, $raised_by_user,auth()->user()->name));

                    }
                    catch (\Exception $e){

                    }

                    session()->flash("message","Success! External requisition rejected.");


                    return redirect()->route("getIRFDetails",["irf_id" => $irf_id ]);
                }
                catch (\Exception $e){
                    DB::rollBack();

                    return back()->withErrors([
                        "message" => $e->getMessage()
                    ]);
                }
            }
            else{
                return back()->withErrors([
                    "message" => "Already rejected."
                ]);
            }
        }
        else{
            return back()->withErrors([
                "message" => "You have no permission to reject external requisition. Contact system admin for more information."
            ]);
        }

    }*/

    public function approveIRF(Request $request)
    {
        $irf_id = $request->irf_id;
        $additional_comments = $request->additional_comments;

        $user = User::find(auth()->user()->id);

        $today = Carbon::today();

        $is_irf_approved_sm = irf_status::where(["senior_manager_approval" => "approved", "irf_id" => $irf_id])->count();
        $is_irf_approved_proc = irf_status::where(["procurement_approval" => "approved", "irf_id" => $irf_id])->count();
        $is_irf_approved_ops = irf_status::where(["operations_head_approval" => "approved", "irf_id" => $irf_id])->count();
        $is_irf_approved_fin = irf_status::where(["finance_approval" => "approved", "irf_id" => $irf_id])->count();


        //get role

        $user_role = user_roles::where(["user_id" => auth()->user()->id])->get();

        if ($user_role[0]->role == "Departmental Senior Manager" && $is_irf_approved_sm < 1) {
            //get departments valid for approval
            $valid_departments = Arr::flatten(irf_approval_matrix::where(["user_id" => auth()->user()->id])->select("department_id")->get()->toArray());


            $irf_department = irf_requests::find($irf_id);

            if (in_array($irf_department->department_id, $valid_departments)) {
                DB::table("irf_statuses")->where(["irf_id" => $irf_id])->update(["senior_manager_approval" => "approved"]);
                DB::table("irf_requests")->where(["id" => $irf_id])->update(["date_of_approval_senior_manager" => $today->format('Y-m-d')]);
            }
        } else if ($user->can("Approve IRF SM") && $is_irf_approved_sm < 1) {

            DB::table("irf_statuses")->where(["irf_id" => $irf_id])->update(["senior_manager_approval" => "approved"]);
            DB::table("irf_requests")->where(["id" => $irf_id])->update(["date_of_approval_senior_manager" => $today->format('Y-m-d')]);
        } else if ($user->can("Approve IRF PROC") && $is_irf_approved_proc < 1) {



            DB::table("irf_statuses")->where(["irf_id" => $irf_id])->update(["procurement_approval" => "approved"]);
            DB::table("irf_requests")->where(["id" => $irf_id])->update(["date_of_approval_procurement" => $today->format('Y-m-d')]);
        } else if ($user->can("Approve IRF OPS") && $is_irf_approved_ops < 1) {

            //approve for sm

            DB::table("irf_statuses")->where(["irf_id" => $irf_id])->update(["operations_head_approval" => "approved"]);
            DB::table("irf_requests")->where(["id" => $irf_id])->update(["date_of_approval_operations" => $today->format('Y-m-d')]);
        } else if ($user->can("Approve IRF FIN") && $is_irf_approved_fin < 1) {

            //approve for sm

            DB::table("irf_statuses")->where(["irf_id" => $irf_id])->update(["finance_approval" => "approved"]);
            DB::table("irf_requests")->where(["id" => $irf_id])->update(["date_of_approval_finance" => $today->format('Y-m-d')]);
        } else {
            return back()->withErrors([
                "message" => "Already approved."
            ]);
        }

        //check if all have approved
        $all_approved = irf_status::where(["operations_head_approval" => "approved", "finance_approval" => "approved", "irf_id" => $irf_id, "procurement_approval" => "approved", "senior_manager_approval" => "approved"])->count();

        if ($all_approved > 0) {
            DB::table("irf_requests")->where(["id" => $irf_id])->update(["status" => "approved"]);
        }

        //add irf comment
        $irf_comment_obj = new irf_item_request_comments();

        $irf_comment_obj->item_id = $irf_id;
        $irf_comment_obj->item_comment = $additional_comments;
        $irf_comment_obj->user_id = auth()->user()->id;

        $irf_comment_obj->save();


        session()->flash("message", "Success! IRF approved.");
        return redirect()->route("getIRFDetails", ["irf_id" => $irf_id]);
    }



    /*public function rejectIRF(Request $request)
    {
        $irf_id = $request->item_id_reject;
        $additional_comments = $request->additional_comments;

        $user = User::find(auth()->user()->id);


        $is_irf_approved_sm = irf_status::where(["senior_manager_approval" => "rejected","irf_id" => $irf_id])->count();
        $is_irf_approved_proc = irf_status::where(["procurement_approval" => "rejected","irf_id" => $irf_id])->count();
        $is_irf_approved_ops = irf_status::where(["operations_head_approval" => "rejected","irf_id" => $irf_id])->count();
        $is_irf_approved_fin = irf_status::where(["finance_approval" => "rejected","irf_id" => $irf_id])->count();


        if($user->can("Approve IRF SM") && $is_irf_approved_sm < 1){

            DB::table("irf_statuses")->where(["irf_id" => $irf_id])->update(["senior_manager_approval" => "rejected"]);


        }
        else if($user->can("Approve IRF PROC") && $is_irf_approved_proc < 1){

            DB::table("irf_statuses")->where(["irf_id" => $irf_id])->update(["procurement_approval" => "rejected"]);



        }
        else if($user->can("Approve IRF OPS") && $is_irf_approved_ops < 1){

            //approve for sm

            DB::table("irf_statuses")->where(["irf_id" => $irf_id])->update(["operations_head_approval" => "rejected"]);



        }

        else if($user->can("Approve IRF FIN") && $is_irf_approved_fin < 1){

            //approve for sm

            DB::table("irf_statuses")->where(["irf_id" => $irf_id])->update(["finance_approval" => "rejected"]);



        }
        else{
            return back()->withErrors([
                "message" => "Already rejected."
            ]);
        }



        //add irf comment
        $irf_comment_obj = new irf_item_request_comments();

        $irf_comment_obj->item_id = $irf_id;
        $irf_comment_obj->item_comment = $additional_comments;
        $irf_comment_obj->user_id = auth()->user()->id;

        $irf_comment_obj->save();


        session()->flash("message","Success! IRF rejected.");
        return redirect()->route("getIRFDetails",["irf_id" => $irf_id ]);



    }*/

    public function addIRFComment(Request $request)
    {
        $item_id = $request->item_id;
        $internal_notes = $request->internal_notes;

        $irf_comment_obj = new irf_item_request_comments();

        $irf_comment_obj->item_id = $item_id;
        $irf_comment_obj->item_comment = $internal_notes;
        $irf_comment_obj->user_id = auth()->user()->id;

        $irf_comment_obj->save();



        session()->flash("message", "Success! Comment added to IRF");

        return redirect()->route("getIRFDetails", ["irf_id" => $item_id]);
    }

    public function approveRequest(Request $request)
    {

        $today = Carbon::today();
        $item_id = $request->item_id;
        $additional_comments = $request->additional_comments;


        DB::beginTransaction();

        try {

            //update request status
            $inventory_request = inventory_requests::find($item_id);

            $inventory_request->status = "approved";

            $inventory_request->date_of_approval = $today->format('Y-m-d');

            $inventory_request->save();


            //update comments
            $inventory_item_request_comments_obj = new inventory_item_request_comments();

            $inventory_item_request_comments_obj->item_id = $item_id;
            $inventory_item_request_comments_obj->item_comment = $additional_comments;
            $inventory_item_request_comments_obj->user_id = auth()->user()->id;

            $inventory_item_request_comments_obj->save();


            //get items requested
            $inventory_items = DB::table('inventory_item_requests')
                ->where(['inventory_request_id' => $item_id])
                ->join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->select('inventory_items.item_name', 'inventory_item_requests.id', 'quantity_requested', 'inventory_item_requests.item_id')
                ->get();

            foreach ($inventory_items as $inventory_item) {

                //check item availability

                $stock_inventory_item = inventory_items::find($inventory_item->item_id);

                if ($inventory_item->quantity_requested > $stock_inventory_item->available_balance) {
                    throw new \Exception("The inventory stock for item " . $inventory_item->item_name . " is less than the requested quantity");
                }
            }

            $user = User::find($inventory_request->from_user_id);

            $user->notify(new IRFApproved($inventory_items));

            DB::commit();

            session()->flash("message", "Success! IRF approved. Notification email sent to the recipient");

            return redirect("/requestDetails/" . $item_id);
        } catch (\Exception $e) {
            DB::rollback();

            return back()->withErrors([
                "message" => $e->getMessage()
            ]);
        }
    }

    public function cancelRequest(Request $request)
    {

        $today = Carbon::today();
        $item_id = $request->item_id;
        $additional_comments = $request->additional_comments;

        DB::beginTransaction();

        try {

            //update request status
            $inventory_request = inventory_requests::find($item_id);

            $inventory_request->status = "cancelled";

            $inventory_request->save();


            //update comments
            $inventory_item_request_comments_obj = new inventory_item_request_comments();

            $inventory_item_request_comments_obj->item_id = $item_id;
            $inventory_item_request_comments_obj->item_comment = $additional_comments;
            $inventory_item_request_comments_obj->user_id = auth()->user()->id;

            $inventory_item_request_comments_obj->save();

            DB::commit();

            session()->flash("message", "Success! IRF has been cancelled.");

            return redirect("/requestDetails/" . $item_id);
        } catch (\Exception $e) {
            DB::rollback();

            return back()->withErrors([
                "message" => $e->getMessage()
            ]);
        }
    }

    public function addCommentRequest(Request $request)
    {
        $item_id = $request->item_id;
        $internal_notes = $request->internal_notes;

        $inventory_item_request_comments_obj = new inventory_item_request_comments();

        $inventory_item_request_comments_obj->item_id = $item_id;
        $inventory_item_request_comments_obj->item_comment = $internal_notes;
        $inventory_item_request_comments_obj->user_id = auth()->user()->id;

        $inventory_item_request_comments_obj->save();



        session()->flash("message", "Success! Comment added to request");

        return redirect("/requestDetails/" . $item_id);
    }

    public function getInventoryGroups()
    {
        return inventory_group::all()->toJson();
    }

    public function deleteInventoryGroup(Request $request)
    {
        $inventory_group_entry = inventory_group::find($request->inventory_group_id);

        $inventory_group_entry->delete();

        return response()->json(array('statusCode' => 200));
    }

    public function deleteInventoryItem(Request $request)
    {
        $inventory_entry = inventory_items::find($request->item_id);

        $inventory_entry->delete();

        return response()->json(array('statusCode' => 200));
    }

    public function saveInventoryGroup(Request $request)
    {
        try {
            $inventory_group_name = trim(strtoupper($request->inventory_group_name));

            $warehouse_count = inventory_group::where(["name" => $inventory_group_name])->get()->count();


            if ($warehouse_count > 0) {
                throw new \Exception("Inventory group already exists.");
            } else {
                $inventory_group_obj = new inventory_group();

                $inventory_group_obj->name = $inventory_group_name;

                $inventory_group_obj->save();

                return returnSuccessJson();
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function allInventoryGroups()
    {
        return view('inventory_groups');
    }

    public  function createInventoryGroup()
    {
        return view('create_inventory_groups');
    }

    public function createInventoryItem($inventory_item, $opening_stock, $reorder_level, $warehouse, $description, $inventory_group, $skus, $has_skus, $uom, $product_code, $pack_size, $cost)
    {

        try {

            $inventory_item_obj = new inventory_items();

            $inventory_item_obj->item_name = $inventory_item;
            $inventory_item_obj->opening_stock = $opening_stock;
            $inventory_item_obj->product_code = $product_code;
            $inventory_item_obj->initial_cost = $cost;
            $inventory_item_obj->available_balance = $opening_stock;
            $inventory_item_obj->reorder_level = $reorder_level;
            $inventory_item_obj->description = $description;
            $inventory_item_obj->user_id = auth()->user()->id;
            $inventory_item_obj->warehouse_id = $warehouse;
            $inventory_item_obj->inventory_group_id = $inventory_group;
            $inventory_item_obj->has_skus = $has_skus;
            $inventory_item_obj->uom = $uom;
            $inventory_item_obj->pack_size = $pack_size;
            $inventory_item_obj->save();

            info($inventory_item_obj);

            foreach ($skus as $sku) {
                inventory_skus::create([
                    "product_code" => $sku["product_code"],
                    "name" => $sku["name"],
                    "qty" => $sku["qty"],
                    "inventory_id" => $inventory_item_obj->id
                ]);
            }

            return array("success" => true);
        } catch (\Exception $e) {
            DB::rollback();

            return array("success" => false, "message" => $e->getMessage());
        }
    }

    public function createPharmacyItem($inventory_item, $opening_stock, $reorder_level, $warehouse, $description, $inventory_group, $sku, $expiration_date)
    {


        DB::beginTransaction();

        try {

            if (!$this->checkSKUExistsPharmacy($sku)) {


                $inventory_item_obj = new pharmacy_items();

                $inventory_item_obj->item_name = $inventory_item;
                $inventory_item_obj->product_code = strtoupper(trim($sku));
                $inventory_item_obj->opening_stock = $opening_stock;
                $inventory_item_obj->available_balance = $opening_stock;
                $inventory_item_obj->reorder_level = $reorder_level;
                $inventory_item_obj->description = $description;
                $inventory_item_obj->expiration_date = $expiration_date;
                $inventory_item_obj->user_id = auth()->user()->id;
                $inventory_item_obj->warehouse_id = $warehouse;
                $inventory_item_obj->inventory_group_id = $inventory_group;

                $inventory_item_obj->save();
                DB::commit();

                return array("success" => true);
            } else {
                dd("not okay");

                throw new \Exception("Item with SKU: " . $sku . " already exists on inventory.");
            }
        } catch (\Exception $e) {
            DB::rollback();

            return array("success" => false, "message" => $e->getMessage());
        }
    }



    public function checkSKUExists($sku)
    {
        //get count for item name
        $item_count = inventory_items::where(["product_code" => strtoupper(trim($sku))])->count();

        if ($item_count > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function checkSKUExistsPharmacy($sku)
    {
        //get count for item name
        $item_count = pharmacy_items::where(["product_code" => strtoupper(trim($sku))])->count();



        if ($item_count > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function checkStockLevels()
    {

        $restock_items_arr = array();

        $inventory_items = inventory_items::all();

        if (count($inventory_items) > 0) {
            foreach ($inventory_items as $inventory_item) {
                if ($inventory_item->available_balance < $inventory_item->reorder_level) {
                    array_push($restock_items_arr, array(
                        "item_name" => $inventory_item->item_name,
                        "product_code" => $inventory_item->product_code,
                        "available_balance" => $inventory_item->available_balance,
                        "reorder_level" => $inventory_item->reorder_level
                    ));
                }
            }
        }

        if (count($restock_items_arr) > 0) {
            //notify admin

            $user = User::find(1);

            $user->notify(new ReorderLevels($restock_items_arr));
        }
    }

    public function downloadIRF($irf_id)
    {
        $item_request_details_arr = array();

        $inventory_request = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
            ->select('irf_no', 'date_of_request', 'status', 'date_of_approval_hod', 'date_of_approval_senior_manager', 'date_of_approval_procurement', 'date_of_approval_operations', 'date_of_approval_finance', 'name', 'irf_requests.id', 'dept_code')
            ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
            ->where(['irf_requests.id' => $irf_id])
            ->get();

        if (count($inventory_request) > 0) {
            $item_request_details_arr["item_details"] = $inventory_request;

            $items = DB::table('irf_item_requests')
                ->leftJoin("inventory_items", "irf_item_requests.inventory_item_id", "inventory_items.id")
                ->select("irf_item_requests.id", "irf_request_id", "item_desc", "quantity_requested", "item_remarks", "item_name")
                ->where(['irf_request_id' => $irf_id])
                ->get();


            $item_request_details_arr["items"] = array();



            if (count($items) > 0) {

                foreach ($items as $item) {

                    array_push($item_request_details_arr["items"], array(
                        "item_desc" =>  $item->item_desc != null ? $item->item_desc : $item->item_name,
                        "quantity_requested" => $item->quantity_requested,
                        "item_remarks" => $item->item_remarks,
                    ));
                }
            }





            $item_request_details_arr["comments"] = irf_item_request_comments::where(["item_id" => $irf_id])
                ->join('users', 'users.id', '=', 'irf_item_request_comments.user_id')
                ->select('item_comment', 'name', 'irf_item_request_comments.created_at', 'users.id')
                ->orderBy('irf_item_request_comments.created_at', 'asc')
                ->get();


            $approvers_arr = array();

            $approvers = external_requisition_current_approvers::join('users', 'external_requisition_current_approvers.user_id', 'users.id')
                ->leftJoin('user_roles', 'external_requisition_current_approvers.user_id', 'user_roles.user_id')
                ->where(["external_requisition_current_approvers.irf_id" => $irf_id])->select('users.name', 'external_requisition_current_approvers.user_id as id', 'role')->orderBy("order", "DESC")->get()->toArray();


            if (count($approvers) > 0) {

                foreach ($approvers as $approver) {
                    //check if approver already approved

                    $irf_approved = external_requisition_approval_list::where(["user_id" => $approver["id"], "irf_id" => $irf_id])->get();

                    if (count($irf_approved) > 0) {
                        array_push(
                            $approvers_arr,
                            array(
                                "name" => $approver["name"],
                                "id" => $approver["id"],
                                "role" => $irf_approved[0]->current_user_role,
                                "date_of_approval" => Carbon::parse($irf_approved[0]->irf_date_time)->format('d M Y'),
                                "action_type" => $irf_approved[0]->action_type
                            )
                        );
                    } else {
                        array_push(
                            $approvers_arr,
                            array(
                                "name" => $approver["name"],
                                "id" => $approver["id"],
                                "role" => $approver["role"],
                                "date_of_approval" => "",
                                "action_type" => ""
                            )
                        );
                    }
                }
            }

            $item_request_details_arr["approvers"] = $approvers_arr;
        }

        $pdf = PDF::loadView('irf_order_download', compact('purchase_order_arr', 'item_request_details_arr'));

        //return PDF::loadView('purchase_order_download', compact('purchase_order_arr','company_details'))->save("purchase_order_downloads/".$purchase_order_arr["po_details"][0]->po_number.'-purchase_order.pdf')->download($purchase_order_arr["po_details"][0]->po_number.'-purchase_order.pdf');

        return $pdf->download($item_request_details_arr["item_details"][0]->irf_no . '.pdf');
    }

    public function addQuotation(Request $request)
    {
        $quoation_item_id = $request->quoation_item_id;
        $irf_id = $request->irf_id;
        $supplier_id = $request->supplier_id;
        $unit_cost = $request->unit_cost;
        $additional_comments = $request->additional_comments;

        $path = "";

        try {
            if ($request->userfile != null) {
                $file = $request->userfile;

                $name = uniqid() . '.' . $file->getClientOriginalExtension();

                $destinationPath = public_path('/supplier_files');

                $file->move($destinationPath, $name);

                $path = url('/') . "/supplier_files/" . $name;
            }

            $irf_quotion_obj = new irf_quotations();

            $irf_quotion_obj->irf_id = $irf_id;
            $irf_quotion_obj->irf_item_id = $quoation_item_id;
            $irf_quotion_obj->supplier_id = $supplier_id;
            $irf_quotion_obj->unit_cost = $unit_cost;
            $irf_quotion_obj->file_url = $path;
            $irf_quotion_obj->additional_comments = $additional_comments;

            $irf_quotion_obj->save();

            session()->flash("message", "Success! Quotation added.");
            return redirect()->route("getIRFDetails", ["irf_id" => $irf_id]);
        } catch (\Exception $e) {
            return back()->withErrors([
                "message" => $e->getMessage()
            ]);
        }
    }

    public function viewQuotation($irf_id, $item_id, $item_name)
    {
        $quotations = irf_quotations::join("suppliers", "suppliers.id", "irf_quotations.supplier_id")
            ->select("supplier_name", "unit_cost", "file_url", "additional_comments", "irf_quotations.id", "irf_quotations.status")
            ->where(["irf_item_id" => $item_id])->get();


        return view("quotation_details", compact("quotations", "item_name", "item_id", "irf_id"));
    }

    /*public function approveQuotation($irf_id,$supplier_name, $item_id,$item_name, $quotation_id){

        try{

            $irf_quotations_count = irf_quotations::where(["irf_item_id" => $item_id, "status" => "yes"])->get();

            $quotation = irf_quotations::find($quotation_id);

            if(count($irf_quotations_count) < 1 ){

                $quotation->status = "yes";

                $quotation->save();

                session()->flash("message","Success! ".$supplier_name." selected as the preferred supplier");

                return redirect()->route("viewQuotations",["irf_id" =>$irf_id, "item_id" => $item_id,"item_name" =>$item_name ]);
            }
            else{
                return back()->withErrors([
                    "message" => "Supplier quotation already selected"
                ]);
            }




        }
        catch (\Exception $e){
            return back()->withErrors([
                "message" => $e->getMessage()
            ]);
        }

    }*/

    public function selectSupplierQuotation(Request $request)
    {

        try {

            $supplier_items = $request->selected_suppliers;
            $irf_id = $request->irf_id;

            //reset all quotations

            $irf_quotations = irf_quotations::where(["irf_id" => $irf_id])->get();

            foreach ($irf_quotations as $irf_quotation) {
                $irf_quotation->status = "no";
                $irf_quotation->save();
            }


            foreach ($supplier_items as $supplier_item) {

                $supplier_item_arr = explode("_", $supplier_item);

                $quotation = irf_quotations::where(["irf_item_id" => $supplier_item_arr[1], "supplier_id" => $supplier_item_arr[0]])->first();


                $quotation->status = "yes";

                $quotation->save();
            }


            return returnSuccessJson();
        } catch (\Exception $e) {

            return returnFailureJson($e->getMessage());
        }
    }

    public function checkInventoryItemExistence(Request $request)
    {


        $inventory_item = inventory_items::find($request->item_id);

        if (!is_null($inventory_item)) {
            if ($inventory_item->available_balance >= $request->quantity) {
                return response()->json(array("status_code" => 200));
            } else {
                return response()->json(array("status_code" => 300, "available_balance" => $inventory_item->available_balance));
            }
        } else {
            return response()->json(array("status_code" => 300, "available_balance" => 0));
        }
    }

    public function updateInventoryItem(Request $request)
    {

        try {
            DB::beginTransaction();

            $usd_exchange_rate = exchange_rates::where('code', 'USD')->value('exchange_rate');

            if (!$usd_exchange_rate) {
                throw new \Exception('USD exchange rate not found.');
            }

            $converted_cost = round($request->initial_cost * $usd_exchange_rate, 3);

            $inventory_item = inventory_items::find($request->id);

            $inventory_item->item_name = $request->item_name;
            $inventory_item->uom = $request->uom;
            $inventory_item->opening_stock = $request->opening_stock;
            $inventory_item->initial_cost = $converted_cost;
            $inventory_item->product_code = $request->product_code;
            $inventory_item->reorder_level = $request->reorder_level;
            $inventory_item->inventory_group_id = $request->inventory_group_id;
            $inventory_item->available_balance = $request->available_balance;
            $inventory_item->warehouse_id = $request->warehouse_id;
            $inventory_item->description = $request->description;
            $inventory_item->pack_size = $request->pack_size;

            $inventory_item->save();

            foreach ($request->skus as $sku) {
                if ($sku["exists"]) {
                    inventory_skus::where("id", $sku["id"])->update(["name" => $sku["name"], "qty" => $sku["qty"]]);
                } else {
                    inventory_skus::create([
                        "product_code" => $sku["product_code"],
                        "name" => $sku["name"],
                        "qty" => $sku["qty"],
                        "inventory_id" => $request->id
                    ]);
                }
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }


    public function updatePharmacyItem(Request $request)
    {

        $item_name = $request->item_name;

        $inventory_group_id = $request->inventory_group_id;


        $opening_stock = $request->opening_stock;


        $reorder_level = $request->reorder_level;


        $warehouse_id = $request->warehouse_id;

        $product_code = $request->product_code;


        $description = $request->description;

        /*$expiration_date = $request->expiration_date;



        $expiration_date_arr = explode("/",$request->expiration_date);





        if(count($expiration_date_arr) == 3){
            $expiration_date = $expiration_date_arr[2]."-".$expiration_date_arr[0].'-'.$expiration_date_arr[1];
        }*/



        $item_id = $request->id;

        $inventory_exists = pharmacy_items::where("product_code", "=", $product_code)->where("id", "!=", $item_id)->get()->count();


        if ($inventory_exists < 1) {


            try {
                DB::beginTransaction();

                $inventory_item = pharmacy_items::find($item_id);

                $inventory_item->item_name = $item_name;
                $inventory_item->product_code = $product_code;
                $inventory_item->opening_stock = $opening_stock;
                $inventory_item->reorder_level = $reorder_level;
                $inventory_item->inventory_group_id = $inventory_group_id;
                $inventory_item->warehouse_id = $warehouse_id;
                $inventory_item->description = $description;
                //$inventory_item->expiration_date = $expiration_date;

                $inventory_item->save();

                DB::commit();

                return response()->json(array("status_code" => 200));
            } catch (\Exception $e) {
                DB::rollBack();

                return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
            }
        } else {
            return response()->json(array("status_code" => 300, "message" => "SKU already exists"));
        }
    }

    public function searchInventoryItem($search_term)
    {

        $modified_inventory_items = array();

        $inventory_items = inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
            ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'inventory_items.created_at', 'inventory_items.id', 'available_balance', 'currency', 'initial_cost', 'has_skus', "pack_size")
            ->where('item_name', 'like', '%' . $search_term . '%')
            ->orderBy('inventory_items.id', 'desc')
            ->paginate(20);

        if ($inventory_items->total() < 1) {
            $inventory_items = inventory_items::join('warehouses', 'warehouses.id', '=', 'inventory_items.warehouse_id')
                ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'inventory_items.created_at', 'inventory_items.id', 'available_balance', 'currency', 'initial_cost', 'has_skus', "pack_size")
                ->where('product_code', 'like', '%' . $search_term . '%')
                ->orderBy('inventory_items.id', 'desc')
                ->paginate(20);
        }


        /*if(trim($search_term) != "no_term" && trim($from_date) == "no_date" && trim($to_date) == "no_date"){

        }
        else if(trim($search_term) != "no_term" && trim($from_date) != "no_date" && trim($to_date) != "no_date"){
            $inventory_items = inventory_items::join('warehouses','warehouses.id','=','inventory_items.warehouse_id')
                ->select('item_name','product_code','opening_stock','reorder_level','name','inventory_items.created_at','inventory_items.id','available_balance','currency','initial_cost','has_skus',"pack_size")
                ->where('item_name', 'like', '%' . $search_term.'%')
                ->where('inventory_items.created_at','>=',$from_date)
                ->where('inventory_items.created_at','<=',$to_date)
                ->orderBy('inventory_items.id', 'desc')
                ->paginate(10);
        }
        else if(trim($search_term) == "no_term" && trim($from_date) != "no_date" && trim($to_date) != "no_date"){
            $inventory_items = inventory_items::join('warehouses','warehouses.id','=','inventory_items.warehouse_id')
                ->select('item_name','product_code','opening_stock','reorder_level','name','inventory_items.created_at','inventory_items.id','available_balance','currency','initial_cost','has_skus',"pack_size")
                ->where('inventory_items.created_at','>=',$from_date)
                ->where('inventory_items.created_at','<=',$to_date)
                ->orderBy('inventory_items.id', 'desc')
                ->paginate(10);
        }*/

        foreach ($inventory_items as $inventory_item) {

            $sku_arr = array();

            if (!is_null($inventory_item["has_skus"]) && $inventory_item["has_skus"] == "yes") {
                $sku_arr = inventory_skus::where(["inventory_id" => $inventory_item["id"]])->get()->toArray();
            }

            array_push($modified_inventory_items, array(
                "id" => $inventory_item["id"],
                "has_skus" => is_null($inventory_item["has_skus"]) ? "no" : "yes",
                "item_name" => $inventory_item["item_name"],
                "skus" => $sku_arr,
                "product_code" => $inventory_item["product_code"],
                "opening_stock" => $inventory_item["opening_stock"],
                "reorder_level" => $inventory_item["reorder_level"],
                "warehouse" => $inventory_item["name"],
                "pack_size" => $inventory_item["pack_size"],
                "stock_holding_days" => Carbon::parse($inventory_item["created_at"])->diffInDays(Carbon::now()),
                "created_at" => Carbon::parse($inventory_item["created_at"])->format('d M Y'),
                "available_balance" => $inventory_item["available_balance"],
                "currency" => $inventory_item["currency"],
                "initial_cost" => number_format($inventory_item["initial_cost"])
            ));
        }


        $response = [
            'pagination' => [
                'total' => $inventory_items->total(),
                'per_page' => $inventory_items->perPage(),
                'current_page' => $inventory_items->currentPage(),
                'last_page' => $inventory_items->lastPage(),
                'from' => $inventory_items->firstItem(),
                'to' => $inventory_items->lastItem()
            ],
            'data' => $modified_inventory_items
        ];


        return response()->json($response);
    }

    public function searchPharmacyItem($search_term, $from_date, $to_date)
    {

        if (trim($search_term) != "no_term" && trim($from_date) == "no_date" && trim($to_date) == "no_date") {
            $search_results = pharmacy_items::join('warehouses', 'warehouses.id', '=', 'pharmacy_items.warehouse_id')
                ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'pharmacy_items.created_at', 'pharmacy_items.id', 'available_balance')
                ->where('item_name', 'like', '%' . $search_term . '%')
                ->orderBy('pharmacy_items.id', 'desc')
                ->paginate(10);
        } else if (trim($search_term) != "no_term" && trim($from_date) != "no_date" && trim($to_date) != "no_date") {
            $search_results = pharmacy_items::join('warehouses', 'warehouses.id', '=', 'pharmacy_items.warehouse_id')
                ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'pharmacy_items.created_at', 'pharmacy_items.id', 'available_balance')
                ->where('item_name', 'like', '%' . $search_term . '%')
                ->where('pharmacy_items.created_at', '>=', $from_date)
                ->where('pharmacy_items.created_at', '<=', $to_date)
                ->orderBy('pharmacy_items.id', 'desc')
                ->paginate(10);
        } else if (trim($search_term) == "no_term" && trim($from_date) != "no_date" && trim($to_date) != "no_date") {
            $search_results = pharmacy_items::join('warehouses', 'warehouses.id', '=', 'pharmacy_items.warehouse_id')
                ->select('item_name', 'product_code', 'opening_stock', 'reorder_level', 'name', 'pharmacy_items.created_at', 'pharmacy_items.id', 'available_balance')
                ->where('pharmacy_items.created_at', '>=', $from_date)
                ->where('pharmacy_items.created_at', '<=', $to_date)
                ->orderBy('pharmacy_items.id', 'desc')
                ->paginate(10);
        }



        $response = [
            'pagination' => [
                'total' => $search_results->total(),
                'per_page' => $search_results->perPage(),
                'current_page' => $search_results->currentPage(),
                'last_page' => $search_results->lastPage(),
                'from' => $search_results->firstItem(),
                'to' => $search_results->lastItem()
            ],
            'data' => $search_results
        ];


        return response()->json($response);
    }

    public function searchPharmacyItemIssued($search_term, $from_date, $to_date)
    {

        $pharmacy_issues_arr = array();


        if (trim($search_term) != "no_term" && trim($from_date) == "no_date" && trim($to_date) == "no_date") {


            $pharmacy_issues = pharmacy_items_issued::leftJoin('users', 'pharmacy_items_issueds.employee_id', 'users.id')
                ->join('pharmacy_items', 'pharmacy_items_issueds.item_id', 'pharmacy_items.id')
                ->select('item_name', 'product_code', 'quantity_issued', 'hospital_no', 'issue_type', 'date_of_issue', 'name')
                ->where('item_name', 'like', '%' . $search_term . '%')
                ->paginate(10);
        } else if (trim($search_term) != "no_term" && trim($from_date) != "no_date" && trim($to_date) != "no_date") {

            $pharmacy_issues = pharmacy_items_issued::leftJoin('users', 'pharmacy_items_issueds.employee_id', 'users.id')
                ->join('pharmacy_items', 'pharmacy_items_issueds.item_id', 'pharmacy_items.id')
                ->select('item_name', 'product_code', 'quantity_issued', 'hospital_no', 'issue_type', 'date_of_issue', 'name')
                ->where('item_name', 'like', '%' . $search_term . '%')
                ->where('date_of_issue', '>=', $from_date)
                ->where('date_of_issue', '<=', $to_date)
                ->paginate(10);
        } else if (trim($search_term) == "no_term" && trim($from_date) != "no_date" && trim($to_date) != "no_date") {
            $pharmacy_issues = pharmacy_items_issued::leftJoin('users', 'pharmacy_items_issueds.employee_id', 'users.id')
                ->join('pharmacy_items', 'pharmacy_items_issueds.item_id', 'pharmacy_items.id')
                ->select('item_name', 'product_code', 'quantity_issued', 'hospital_no', 'issue_type', 'date_of_issue', 'name')
                ->where('date_of_issue', '>=', $from_date)
                ->where('date_of_issue', '<=', $to_date)
                ->paginate(10);
        }


        foreach ($pharmacy_issues as $pharmacy_issue) {

            array_push($pharmacy_issues_arr, array(
                'item_name' => $pharmacy_issue["item_name"],
                'product_code' => $pharmacy_issue["product_code"],
                'quantity_issued' => $pharmacy_issue["quantity_issued"],
                'hospital_no' => $pharmacy_issue["hospital_no"],
                'issue_type' => $pharmacy_issue["issue_type"],
                'date_of_issue' => Carbon::parse($pharmacy_issue["date_of_issue"])->format('d M Y'),
                'name' => $pharmacy_issue["name"]
            ));
        }

        $response = [
            'pagination' => [
                'total' => $pharmacy_issues->total(),
                'per_page' => $pharmacy_issues->perPage(),
                'current_page' => $pharmacy_issues->currentPage(),
                'last_page' => $pharmacy_issues->lastPage(),
                'from' => $pharmacy_issues->firstItem(),
                'to' => $pharmacy_issues->lastItem()
            ],
            'data' => $pharmacy_issues_arr
        ];

        return response()->json($response);
    }

    public function filterInternalRequests($from_date, $to_date)
    {
        $inventory_requests_arr = array();

        //View Overral IRF

        $user = User::find(auth()->user()->id);

        if ($user->can('View Overral IRF')) {
            $inventory_requests = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                ->select('date_of_request', 'status', 'date_of_approval', 'name', 'inventory_requests.id', 'approver_user_id', 'from_user_id')
                ->where('date_of_request', '>=', $from_date)
                ->where('date_of_request', '<=', $to_date)
                ->paginate(10);
        } else {
            $inventory_requests = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
                ->select('date_of_request', 'status', 'date_of_approval', 'name', 'inventory_requests.id')
                ->where(['from_user_id' => auth()->user()->id])
                ->where('date_of_request', '>=', $from_date)
                ->where('date_of_request', '<=', $to_date)
                ->paginate(10);
        }


        foreach ($inventory_requests as $inventory_request) {
            //get inventory items


            $inventory_items = inventory_item_requests::join('inventory_items', 'inventory_items.id', '=', 'inventory_item_requests.item_id')
                ->where(["inventory_request_id" => $inventory_request->id])
                ->select('item_name')
                ->get()
                ->toArray();

            array_push($inventory_requests_arr, array(
                "date_of_request" => Carbon::parse($inventory_request->date_of_request)->format('d M Y'),
                "status" => $inventory_request->status,
                "date_of_approval" => $inventory_request->date_of_approval,
                "name" => $inventory_request->name,
                "inventory_items" => $inventory_items,
                "id" => $inventory_request->id
            ));
        }


        $response = [
            'pagination' => [
                'total' => $inventory_requests->total(),
                'per_page' => $inventory_requests->perPage(),
                'current_page' => $inventory_requests->currentPage(),
                'last_page' => $inventory_requests->lastPage(),
                'from' => $inventory_requests->firstItem(),
                'to' => $inventory_requests->lastItem()
            ],
            'data' => $inventory_requests_arr
        ];

        return response()->json($response);
    }

    public function searchDepartmentItemIssued($search_term, $from_date, $to_date)
    {
        $department_issues_arr = array();


        if (trim($search_term) != "no_term" && trim($from_date) == "no_date" && trim($to_date) == "no_date") {




            $deparmtment_issues =  department_inventory_issues::leftJoin('users', 'department_inventory_issues.user_id', 'users.id')
                ->join('inventory_items', 'department_inventory_issues.item_id', 'inventory_items.id')
                ->select('item_name', 'product_code', 'quantity_issued', 'date_of_issue', 'name')
                ->where('item_name', 'like', '%' . $search_term . '%')
                ->paginate(10);
        } else if (trim($search_term) != "no_term" && trim($from_date) != "no_date" && trim($to_date) != "no_date") {

            $deparmtment_issues = department_inventory_issues::leftJoin('users', 'department_inventory_issues.user_id', 'users.id')
                ->join('inventory_items', 'department_inventory_issues.item_id', 'inventory_items.id')
                ->select('item_name', 'product_code', 'quantity_issued', 'date_of_issue', 'name')
                ->where('item_name', 'like', '%' . $search_term . '%')
                ->where('date_of_issue', '>=', $from_date)
                ->where('date_of_issue', '<=', $to_date)
                ->paginate(10);
        } else if (trim($search_term) == "no_term" && trim($from_date) != "no_date" && trim($to_date) != "no_date") {
            $deparmtment_issues = department_inventory_issues::leftJoin('users', 'department_inventory_issues.user_id', 'users.id')
                ->join('inventory_items', 'department_inventory_issues.item_id', 'inventory_items.id')
                ->select('item_name', 'product_code', 'quantity_issued', 'date_of_issue', 'name')
                ->where('date_of_issue', '>=', $from_date)
                ->where('date_of_issue', '<=', $to_date)
                ->paginate(10);
        }


        foreach ($deparmtment_issues as $department_issue) {



            array_push($department_issues_arr, array(
                'item_name' => $department_issue["item_name"],
                'product_code' => $department_issue["product_code"],
                'quantity_issued' => $department_issue["quantity_issued"],

                'date_of_issue' => Carbon::parse($department_issue["date_of_issue"])->format('d M Y'),
                'name' => $department_issue["name"]
            ));
        }

        $response = [
            'pagination' => [
                'total' => $deparmtment_issues->total(),
                'per_page' => $deparmtment_issues->perPage(),
                'current_page' => $deparmtment_issues->currentPage(),
                'last_page' => $deparmtment_issues->lastPage(),
                'from' => $deparmtment_issues->firstItem(),
                'to' => $deparmtment_issues->lastItem()
            ],
            'data' => $department_issues_arr
        ];

        return response()->json($response);
    }

    public function getRequestsByDates($from_date, $to_date)
    {

        $irfs_arr = array();

        $irfs = inventory_requests::join('users', 'users.id', '=', 'inventory_requests.from_user_id')
            //->join('departments','inventory_requests.department_id','=','departments.id')
            ->leftJoin('stations', 'inventory_requests.station', 'stations.id')
            ->leftJoin('customers', 'inventory_requests.customer_id', 'customers.id')
            ->where('date_of_request', '>=', $from_date)
            ->where('date_of_request', '<=', $to_date)
            ->select("inventory_requests.id", "inventory_requests.status", "order_type", "date_of_request", "users.name", "stations.name as station", "atl_no", "truck_no", "company_name")
            ->orderBy('date_of_request', 'desc')
            ->paginate(10000000);


        foreach ($irfs as $irf) {
            //get items
            $items = inventory_item_requests::join('inventory_items', 'inventory_item_requests.item_id', 'inventory_items.id')
                ->join('warehouses', 'warehouses.id', 'inventory_items.warehouse_id')
                ->select('quantity_requested as qty', 'item_name', 'initial_cost', 'inventory_item_requests.id', "warehouse_id", "warehouses.name")
                ->where(["inventory_request_id" => $irf->id])
                ->get()->toArray();

            $items_arr = array();

            $warehouse_ids = array();
            $warehouses_arr = array();

            foreach ($items as $item) {

                if (!in_array($item["warehouse_id"], $warehouse_ids)) {
                    array_push($warehouses_arr, array(
                        "name" => $item["name"],
                        "id" => $item["warehouse_id"]
                    ));

                    array_push($warehouse_ids, $item["warehouse_id"]);
                }

                $skus = inventory_item_request_skus::join("inventory_skuses", "inventory_skuses.id", "inventory_item_request_skuses.sku_id")->select("inventory_skuses.name", "inventory_item_request_skuses.qty")->where("inventory_request_id", $item["id"])->get();

                array_push($items_arr, array(
                    "qty" => $item["qty"],
                    "item_name" => $item["item_name"],
                    "initial_cost" => $item["initial_cost"],
                    "skus" => $skus
                ));
            }

            array_push(
                $irfs_arr,
                array(
                    "id" => $irf->id,
                    "status" => $irf->status,
                    "order_type" => $irf->order_type,
                    "customer" => $irf->company_name,
                    "station" => $irf->station,
                    "atl_no" => $irf->atl_no,
                    "truck_no" => $irf->truck_no,
                    "date_of_request" => Carbon::parse($irf->date_of_request)->format('d M Y'),
                    "name" => $irf->name,
                    "inventory_items" => $items_arr,
                    "has_skus" => $irf->has_skus,
                    "warehouses" => $warehouses_arr
                )
            );
        }

        $response = [
            'pagination' => [
                'total' => $irfs->total(),
                'per_page' => $irfs->perPage(),
                'current_page' => $irfs->currentPage(),
                'last_page' => $irfs->lastPage(),
                'from' => $irfs->firstItem(),
                'to' => $irfs->lastItem()
            ],
            'data' => $irfs_arr
        ];

        return response()->json($response);
    }

    public function exportInventoryItems()
    {

        return (new InventoryExport())->download('inventory_items.xlsx');
    }

    public function exportDailyStock($start_date, $end_date)
    {
        return (new DailyStockExport($start_date, $end_date))->download('daily_stock_report.xlsx');
    }

    public function exportVoidedStock($start_date, $end_date)
    {
        return (new VoidedStockExport($start_date, $end_date))->download('voided_stock_report.xlsx');
    }

    public function exportDepartmentIssuesToExcel()
    {
        return (new ItemsIssuedExport())->download('department_items_issued.xlsx');
    }

    public function exportIRFToExcel($status, $from_date, $to_date)
    {


        $irfs_to_approve = array_unique(Arr::flatten(external_requisition_current_approvers::select("irf_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));


        return (new ExternalRequisitionExport($from_date, $to_date, $status, $irfs_to_approve))->download('external_requisition.xlsx');
    }

    public function addStock(Request $request)
    {
        try {


            DB::beginTransaction();

            // $usd_exchange_rate = exchange_rates::where('code', 'USD')->value('exchange_rate');

            // if (!$usd_exchange_rate) {
            //     throw new \Exception('USD exchange rate not found.');
            // }

            // $converted_cost = round($request->cost * $usd_exchange_rate, 3);

            $inventory_stock = new inventory_stock_history();

            $inventory_stock->current_stock = $request->current_stock;
            $inventory_stock->num_of_items_added = $request->quantity;
            $inventory_stock->cost = $request->cost;
            $inventory_stock->currency = $request->currency;
            $inventory_stock->inventory_item_id = $request->item_id;
            $inventory_stock->user_id = auth()->user()->id;
            $inventory_stock->save();

            //update inventory with new items
            $inventory = inventory_items::find($request->item_id);
            $inventory->available_balance = $inventory->available_balance + $request->quantity;
            $inventory->save();




            //upload files
            foreach ($request->attached_files as $file) {

                inventory_stock_history_files::create([
                    "stock_history_id" => $inventory_stock->id,
                    "file_url" => $file["fileUrl"],
                    "file_name" => $file["fileName"]
                ]);
            }

            DB::commit();

            return returnSuccessJson();
        } catch (\Exception $e) {
            DB::rollBack();

            return returnFailureJson($e->getMessage());
        }
    }

    public function viewIRFViaEmail($irf_id, $user_id, $company_id)
    {
        $po_id = decryptIt($irf_id);
        $userId = decryptIt($user_id);
        $company = decryptIt($company_id);

        setAdminConnection();

        $user = User::find($userId);

        if ($user != null) {

            Auth::login($user);

            switchCompany($company);

            return redirect("/getIRFDetails/" . $po_id);
        } else {
            return redirect()->route("login");
        }
    }

    public function rejectDepartmentRequest(Request $request)
    {

        try {
            $inventory_request = inventory_requests::find($request->request_id);

            $inventory_request->status = "cancelled";

            $inventory_request->comments = $request->comments;

            $inventory_request->save();

            //send email
            $user = User::find($inventory_request->from_user_id);

            \Mail::to($user->email)->send(new RequestRejected($user->name, $request->comments));

            return response()->json(array("status_code" => 200));
        } catch (\Exception $e) {
            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }



    public function resendIRFToApprover(Request $request)
    {

        try {

            $companyDetails = getCurrentCompanyDetails();
            $irf_details = irf_requests::find($request->id);


            //get next approver
            $next_approver = external_requisition_current_approvers::where(["irf_id" => $request->id, "approval_status" => "pending"])->orderBy("order", "asc")->first();



            if (!is_null($next_approver)) {
                $approver = User::find($next_approver->user_id);

                $from_user = User::find($irf_details->from_user_id);

                $message = "Hi " . $approver->name . ", <br/> Please see below purchase order from " . $from_user->name;

                $subject = "Purchase request from " . $from_user->name;

                $this->sendPurchaseRequestEmail($companyDetails->name, $request->id, $approver, $companyDetails->database_name, $approver->email, $message, $subject, "", true);

                return returnSuccessJson();
            } else {
                throw new \Exception("Approvers do not exist. Please contact your system's administrator.");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getIRFQuotations($irf_id)
    {
        $irf_suppliers =   suppliers::join("irf_quotations", "irf_quotations.supplier_id", "suppliers.id")->select("supplier_name", "suppliers.id")->groupBy("supplier_id")->where("irf_id", $irf_id)->get();

        $quotations = array();
        $headers = array();
        $suppliers = array();

        foreach ($irf_suppliers as $irf_supplier) {

            $supplier_irf_items = irf_item_requests::join("irf_quotations", "irf_quotations.irf_item_id", "irf_item_requests.id")->select("irf_item_requests.id", "irf_quotations.unit_cost", "irf_quotations.tax", "irf_quotations.qty", "item_desc")->where("irf_quotations.supplier_id", $irf_supplier->id)->get();

            array_push($quotations, $supplier_irf_items);

            array_push($headers, array(
                "text" => $irf_supplier->supplier_name,
                "value" => $irf_supplier->supplier_name,
                "sortable" => false
            ));
        }


        return response()->json(array(

            "quotations" => $quotations,
            "headers" => $headers,
            "suppliers" => $suppliers

        ));
    }

    public function getIRFQuotationsPage()
    {
        return view("irf_quotation_details");
    }
    public function getIRFQuotations2($irf_id)
    {

        $headers = array();
        $quotations = array();
        $suppliers = array();

        $irf_suppliers =   suppliers::join("irf_quotations", "irf_quotations.supplier_id", "suppliers.id")->select("supplier_name", "suppliers.id")->groupBy("supplier_id")->where("irf_id", $irf_id)->get();

        $rf_items = irf_item_requests::leftJoin("unit_of_measures", "irf_item_requests.uom_id", "unit_of_measures.id")->select("item_desc", "quantity_requested", "irf_item_requests.id", "unit_of_measures.name")->where("irf_item_requests.irf_request_id", $irf_id)->get();

        $irf_details = irf_requests::find($irf_id);

        foreach ($rf_items as $rf_item) {

            $quotation["id"] = $rf_item->id;
            $quotation["item_name"] = $rf_item->item_desc;
            $quotation["qty"] = $rf_item->quantity_requested;
            $quotation["uom"] = $rf_item->name;


            foreach ($irf_suppliers as $irf_supplier) {

                $supplier_irf_item = irf_item_requests::join("irf_quotations", "irf_quotations.irf_item_id", "irf_item_requests.id")->select("irf_quotations.unit_cost", "irf_quotations.tax", "irf_quotations.status")->where(["irf_item_requests.id" => $rf_item->id, "supplier_id" => $irf_supplier->id])->first();

                if (!is_null($supplier_irf_item)) {
                    $quotation["cost_" . $irf_supplier->id] = $supplier_irf_item->unit_cost;
                    $quotation["status_" . $irf_supplier->id] = $supplier_irf_item->status;
                } else {
                    $quotation["cost_" . $irf_supplier->id] = 0;
                    $quotation["status_" . $irf_supplier->id] = "no";
                }
            }

            array_push($quotations, $quotation);
        }

        foreach ($irf_suppliers as $irf_supplier) {

            $supplier_quotation_file = irf_quotation_files::where(["irf_id" => $irf_id, "supplier_id" => $irf_supplier->id])->first();

            array_push($headers, array(
                "text" => $irf_supplier->supplier_name,
                "value" => $irf_supplier->id,
                "supplier_file" => is_null($supplier_quotation_file) ? "" :  $supplier_quotation_file->file_url,
                "sortable" => false
            ));

            array_push($suppliers, array(
                "id" =>  $irf_supplier->id,
                "supplier_name" => $irf_supplier->supplier_name
            ));
        }

        $taxes = irf_request_taxes::join("taxes", "taxes.id", "irf_request_taxes.tax_id")->select("taxes.id", "name", "value", "user_id", "taxes.created_at", "taxes.updated_at", "taxes.deleted_at")->where("irf_id", $irf_id)->get();

        return response()->json(array(
            "quotations" => $quotations,
            "headers" => $headers,
            "taxes" => $taxes,
            "suppliers" => $suppliers,
            "irf_details" => $irf_details
        ));
    }

    public function getQuotationbySupplier($irf_id, $supplier_id)
    {


        $supplier_irf_items = irf_item_requests::leftJoin("irf_quotations", "irf_quotations.irf_item_id", "irf_item_requests.id")->select("irf_quotations.unit_cost", "item_desc", "irf_quotations.id")->where(["irf_request_id" => $irf_id, "supplier_id" => $supplier_id])->get();



        return response()->json($supplier_irf_items);
    }

    public function updateQuotation(Request $request)
    {
        try {

            $items = $request->items;

            foreach ($items as $item) {
                $irf_quotation = irf_quotations::find($item["id"]);

                $irf_quotation->unit_cost = $item["unit_cost"];

                $irf_quotation->save();
            }

            if (trim($request->supplier_file) != "") {


                irf_quotation_files::create(array(
                    "file_url" => $request->supplier_file,
                    "irf_id" => (int) $request->irf_id,
                    "supplier_id" => $request->supplier_id
                ));
            }


            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function deleteSupplierQuotation(Request $request)
    {
        try {
            irf_quotations::where(["irf_id" => $request->irf_id, "supplier_id" => $request->supplier_id])->delete();

            return returnSuccessJson();
        } catch (\Exception $exception) {
            return returnFailureJson("An error occurred. Please try again");
        }
    }



    public function sendPurchaseRequestEmail($companyName, $irf_id, $approver, $current_database, $approverEmail, $message, $subject, $notes, $showApprovers = false)
    {
        $internalRequisition = irf_requests::find($irf_id);

        //throw new \Exception();


        $submitted_on = Carbon::parse($internalRequisition->created_at)->format("d M Y");

        $status = $internalRequisition->status;

        $approvers = "";

        if ($showApprovers) {
            $approvers = implode(
                ",",
                Arr::flatten(external_requisition_current_approvers::join("users", "users.id", "external_requisition_current_approvers.user_id")->where("irf_id", $irf_id)->select("name")->groupBy("external_requisition_current_approvers.user_id")->get()->toArray())
            );
        }


        $pr_items = irf_item_requests::where("irf_request_id", $irf_id)->get();

        $irf_items = "";




        foreach ($pr_items as $irf_item) {


            $irf_items .= '<tr>
                    <td align="left" >
                            ' . $irf_item->item_desc . '
                    </td>
                    <td align="left" >
                    ' . $irf_item->quantity_requested . '
                    </td>
                    
           
           
                </tr>';
        }


        $link_parameters = encryptIt($irf_id) . "/" . encryptIt($approver->id) . "/" . encryptIt($current_database);


        $actions = '<tr>
                              <td >
                                
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" >
                                  <tr>
                                    <td align="left"  >
                                      <a style="background-color: #009900;padding:10px 15px;color:#fff;text-decoration: none;" href="' . url("/") . '/viewIRFViaEmail/' . $link_parameters . '">View Purchase Request </a>
                                    </td>
                                   
                                   
                                  </tr>
                                  
                                </table>
                                
                              </td>
                        </tr>';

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
    
    
    <!-- end hero -->

    <!-- start copy block -->
    
    <tr>
      <td align="left" bgcolor="#596885" style="color:#fff;">
        Purchase request item details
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
                       QTY
                    </td>
                  
                  
                  </tr>
                  
                  ' . $irf_items . '
                  </table>
          </td>
          
        
         </tr>
         
         
       
         
         <tr>
              <td >
               
                <table border="0" cellpadding="0" cellspacing="0" width="100%" >
                  
                  <tr>
                    <td align="center"  >
                      <a href="' . url("/") . '/viewIRFViaEmail/' . $link_parameters . '"  style="text-decoration: underline;">Go to purchase request and add comment</a>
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

    public function getStations()
    {
        return stations::all();
    }

    public function editLoadingOrder($loading_order_id, $warehouseId)
    {
        return view("edit_request");
    }

    public function deleteStation($stationId)
    {
        stations::where(["id" => $stationId])->delete();

        return returnSuccessJson();
    }
    public function createStation(Request $request)
    {
        try {
            $station_exists = stations::where(["name" => $request->name, "accNumber" => $request->accNumber])->first();

            if (is_null($station_exists)) {
                stations::create(["name" => $request->name, "user_id" => auth()->user()->id]);
                return returnSuccessJson();
            } else {
                throw new \Exception("Station with the same name already exists");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function editStation(Request $request)
    {
        try {
            $station_exists = stations::where(["name" => $request->name])->where("id", "!=", $request->id)->first();

            if (is_null($station_exists)) {

                $station = stations::find($request->id);

                $station->name = $request->name;
                $station->accNumber = $request->accNumber;
                $station->save();

                return returnSuccessJson();
            } else {
                throw new \Exception("Station with the same name already exists");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getIssuedStock($start_date, $end_date)
    {
        $items_arr = array();
        if ($start_date != "all") {
            $inventory_requests = inventory_requests::where("status", "issued")->whereBetween("date_of_request", [$start_date, $end_date])->paginate(20);
        } else {
            $inventory_requests = inventory_requests::where("status", "issued")->paginate(20);
        }



        foreach ($inventory_requests as $inventory_request) {

            $customer_name = "";
            if ($inventory_request["order_type"] == "loading order") {
                $customer = customers::where(["id" => $inventory_request["customer_id"]])->first();

                if (!is_null($customer)) {
                    $customer_name = $customer->company_name;
                }
            } else {
                $station = stations::where(["id" => $inventory_request["station"]])->first();

                if (!is_null($station)) {
                    $customer_name = $station->name;
                }
            }

            $items = inventory_item_requests::join("inventory_items", "inventory_items.id", "inventory_item_requests.item_id")->select("quantity_requested", "item_name", "product_code")->where(["inventory_request_id" => $inventory_request["id"]])->groupBy("inventory_item_requests.id")->get()->toArray();

            foreach ($items as $item) {
                array_push($items_arr, array(
                    "product_code" => $item["product_code"],
                    "item_name" => $item["item_name"],
                    "quantity_requested" => $item["quantity_requested"],
                    "date" => $inventory_request["date_of_request"],
                    "customer" => $customer_name,
                    "customer_id" => $inventory_request["customer_id"],
                    "order_type" => $inventory_request["order_type"]
                ));
            }
        }

        $response = [
            'pagination' => [
                'total' => $inventory_requests->total(),
                'per_page' => 20,
                'current_page' => $inventory_requests->currentPage(),
                'last_page' => $inventory_requests->lastPage(),
                'from' => $inventory_requests->firstItem(),
                'to' => $inventory_requests->lastItem()
            ],
            'data' => $items_arr
        ];

        return response()->json($response);
    }

    public function getVoidedStock($start_date, $end_date)
    {
        $items_arr = array();
        if ($start_date != "all") {
            $inventory_requests = inventory_requests::where("status", "cancelled")->whereBetween("date_of_request", [$start_date, $end_date])->paginate(20);
        } else {
            $inventory_requests = inventory_requests::where("status", "cancelled")->paginate(20);
        }

        foreach ($inventory_requests as $inventory_request) {

            $customer_name = "";
            if ($inventory_request["order_type"] == "loading order") {
                $customer = customers::where(["id" => $inventory_request["customer_id"]])->first();

                if (!is_null($customer)) {
                    $customer_name = $customer->company_name;
                }
            } else {
                $station = stations::where(["id" => $inventory_request["station"]])->first();

                if (!is_null($station)) {
                    $customer_name = $station->name;
                }
            }

            $items = inventory_item_requests::join("inventory_items", "inventory_items.id", "inventory_item_requests.item_id")->select("quantity_requested", "item_name", "product_code")->where(["inventory_request_id" => $inventory_request["id"]])->groupBy("inventory_item_requests.id")->get()->toArray();

            foreach ($items as $item) {
                array_push($items_arr, array(
                    "product_code" => $item["product_code"],
                    "item_name" => $item["item_name"],
                    "quantity_requested" => $item["quantity_requested"],
                    "date" => $inventory_request["date_of_request"],
                    "customer" => $customer_name,
                    "customer_id" => $inventory_request["customer_id"],
                    "order_type" => $inventory_request["order_type"]
                ));
            }
        }

        $response = [
            'pagination' => [
                'total' => $inventory_requests->total(),
                'per_page' => 20,
                'current_page' => $inventory_requests->currentPage(),
                'last_page' => $inventory_requests->lastPage(),
                'from' => $inventory_requests->firstItem(),
                'to' => $inventory_requests->lastItem()
            ],
            'data' => $items_arr
        ];

        return response()->json($response);
    }

    public function previewLoadingOrder($loading_order_id)
    {
        return view("html_preview_loading_order_download");
    }
}
