<?php

namespace App\Http\Controllers;

use App\budget_approvers;
use App\budget_settings;
use App\department;
use App\department_budget;
use App\department_employees;
use App\employee_departments;
use App\Imports\BudgetImport;
use App\purchase_order;
use App\purchase_order_items;
use App\User;
use App\user_roles;
use Illuminate\Http\Request;
use App\budget;
use App\Http\Controllers\Utils;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use File;
use Excel;
use Illuminate\Support\Arr;
use App\Exports\BudgetExport;


class BudgetController extends Controller
{
    public function importBudgetPage()
    {
        return view("import_budget");
    }
    public function index()
    {
        return view('budgets');
    }

    public function createBudget()
    {
        return view('create_budget');
    }

    public function exportBudgets()
    {
        return (new BudgetExport())->download('budgets.xlsx');
    }

    public function saveBudget(Request $request)
    {

        $budget_name = $request->budget_name;
        $budget_allocation = $request->budget_allocation;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $departments = $request->departments;
        $department_type = $request->department_type;
        $cost_code = $request->cost_code;
        $approver_type = $request->approver_type;
        $approvers = $request->approvers;
        $budget_overrun = $request->budget_overrun;

        try {


            DB::beginTransaction();
            //check if budget exists
            $department_exists = budget::where(["budget_name" => strtoupper(trim($budget_name))])->get()->count();

            if ($department_exists > 0) {

                throw new \Exception("Budget with the same name already exists.");

            } else {

                budget::create(
                    array(
                        "budget_name" => $budget_name,
                        "allocation" => $budget_allocation,
                        "start_date" => $start_date,
                        "end_date" => $end_date,
                        "user_id" => auth()->user()->id,
                        "cost_code" => $cost_code,
                        "budget_overrun" => $budget_overrun,
                        "departmental_budget" => $department_type == "specific" ? "yes" : "no"
                    )
                );

                $budget_id = DB::getPdo()->lastInsertId();


                if ($department_type == "specific") {
                    foreach ($departments as $department) {
                        department_budget::create(
                            array(
                                "department_id" => $department,
                                "budget_id" => $budget_id,
                                "user_id" => auth()->user()->id
                            )
                        );
                    }
                }

                if ($approver_type == "specific") {
                    foreach ($approvers as $approver) {
                        budget_approvers::create(
                            array(
                                "approver_id" => $approver,
                                "budget_id" => $budget_id,
                                "user_id" => auth()->user()->id
                            )
                        );
                    }
                }



            }

            DB::commit();

            return response()->json(array("status_code" => 200));
        } catch (\Exception $e) {

            DB::rollBack();
            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }


    }

    public function updateBudget(Request $request)
    {
        \Artisan::call('log:clear');
        info($request->all());
        $budget = $request->budget;

        setAdminConnection();
        $super_user = DB::table("users")->where("email", "=", auth()->user()->email)->first();
        setTenantConnection($super_user->current_database);

        $user_roles = DB::table("user_roles")
            ->where("user_id", auth()->user()->id)
            ->pluck("role")
            ->toArray();

        $canEditBudgets = false;

        foreach ($user_roles as $role_name) {
            $role_id = DB::table('roles')
                ->where('name', $role_name)
                ->value('id');

            $permission_ids = DB::table('role_has_permissions')
                ->where('role_id', $role_id)
                ->pluck('permission_id')
                ->toArray();

            foreach ($permission_ids as $permission_id) {
                $permission = DB::table('permissions')
                    ->where('id', $permission_id)
                    ->first();

                if ($permission && $permission->name == 'Edit Budgets') {
                    $canEditBudgets = true;
                    break 2; // Break out of both foreach loops
                }
            }
        }

        if ($canEditBudgets) {
            try{

                DB::beginTransaction();
                //check if budget exists
                $budget_exists = budget::where([["budget_name","=", strtoupper(trim($budget["budget_name"]))], ["id" ,"!=", $budget["id"]]])->get()->count();

                if($budget_exists > 0){

                    throw  new \Exception("Budget with the same name already exists.");

                }
                else{
                    $budget_obj = budget::find($budget["id"]);

                    $budget_obj->budget_name = $budget["budget_name"];
                    $budget_obj->allocation = $budget["allocation"];
                    $budget_obj->start_date = $budget["start_date"];
                    $budget_obj->end_date = $budget["end_date"];
                    $budget_obj->cost_code = $budget["cost_code"];
                    $budget_obj->budget_overrun = $budget["budget_overrun"];
                    $budget_obj->departmental_budget = $budget["department_type"] == "specific" ? "yes" : "no";

                    $budget_obj->save();

                    if($budget["department_type"] == "specific"){

                        department_budget::where("budget_id", $budget["id"])->delete();

                        foreach ($budget["departments"] as $department){
                            department_budget::create(array(
                                "department_id" => $department,
                                "budget_id" => $budget["id"],
                                "user_id" => auth()->user()->id
                            ));
                        }
                    }

                    if($budget["approver_type"] == "specific") {

                        budget_approvers::where("budget_id", $budget["id"])->delete();

                        foreach ($budget["approvers"] as $approver) {
                            budget_approvers::create(array(
                                "approver_id" => $approver,
                                "budget_id" => $budget["id"],
                                "user_id" => auth()->user()->id
                            ));
                        }
                    } else if ($budget["approver_type"] == "all") {
                    //    $approvers = User::where('approver', 'yes')->get();
                       budget_approvers::where("budget_id", $budget["id"])->delete();

                        // foreach ($approvers as $approver) {
                        //     budget_approvers::create(array(
                        //         "approver_id" => $approver->id,
                        //         "budget_id" => $budget["id"],
                        //         "user_id" => auth()->user()->id
                        //     ));
                        // }
                    }
                }

                DB::commit();

                return response()->json(array("status_code" => 200));
            }
            catch (\Exception $e){

                DB::rollBack();
                return response()->json(array("status_code" => 300,"message" => $e->getMessage()));
            }
        } else {
            throw  new \Exception("You do not have permission to edit this budget");
            // The user does not have the 'Edit Budgets' permission, deny the operation
        }






        // try{

        //     DB::beginTransaction();
        //     //check if budget exists
        //     $budget_exists = budget::where([["budget_name","=", strtoupper(trim($budget["budget_name"]))], ["id" ,"!=", $budget["id"]]])->get()->count();

        //     if($budget_exists > 0){

        //         throw  new \Exception("Budget with the same name already exists.");

        //     }
        //     else{
        //         $budget_obj = budget::find($budget["id"]);

        //         $budget_obj->budget_name = $budget["budget_name"];
        //         $budget_obj->allocation = $budget["allocation"];
        //         $budget_obj->start_date = $budget["start_date"];
        //         $budget_obj->end_date = $budget["end_date"];
        //         $budget_obj->cost_code = $budget["cost_code"];
        //         $budget_obj->budget_overrun = $budget["budget_overrun"];
        //         $budget_obj->departmental_budget = $budget["department_type"] == "specific" ? "yes" : "no";

        //         $budget_obj->save();

        //         if($budget["department_type"] == "specific"){

        //             department_budget::where("budget_id", $budget["id"])->delete();

        //             foreach ($budget["departments"] as $department){
        //                 department_budget::create(array(
        //                     "department_id" => $department,
        //                     "budget_id" => $budget["id"],
        //                     "user_id" => auth()->user()->id
        //                 ));
        //             }
        //         }

        //         if($budget["approver_type"] == "specific") {

        //             budget_approvers::where("budget_id", $budget["id"])->delete();

        //             foreach ($budget["approvers"] as $approver) {
        //                 budget_approvers::create(array(
        //                     "approver_id" => $approver,
        //                     "budget_id" => $budget["id"],
        //                     "user_id" => auth()->user()->id
        //                 ));
        //             }
        //         }

        //     }

        //     DB::commit();

        //     return response()->json(array("status_code" => 200));
        // }
        // catch (\Exception $e){

        //     DB::rollBack();
        //     return response()->json(array("status_code" => 300,"message" => $e->getMessage()));
        // }

    }

    public function updateBudgetApprovers()
    {
        $budgets = budget::all();

        $approvers = array(35124, 41872);

        foreach ($budgets as $budget) {
            budget_approvers::where("budget_id", $budget["id"])->delete();

            foreach ($approvers as $approver) {
                budget_approvers::create(
                    array(
                        "approver_id" => $approver,
                        "budget_id" => $budget["id"],
                        "user_id" => auth()->user()->id
                    )
                );
            }

        }

    }
    public function editBudget($budget_id)
    {
        return view('edit_budget');
    }

    public function getBudgetDetails($budget_id)
    {
        try {

            $budget = budget::find($budget_id);
            $department_budgets = Arr::flatten(department_budget::where("budget_id", $budget->id)->select("department_id")->get()->toArray());
            $budget_approvers = Arr::flatten(budget_approvers::where("budget_id", $budget->id)->select("approver_id")->get()->toArray());

            return response()->json(
                array(
                    "id" => $budget->id,
                    "budget_name" => $budget->budget_name,
                    "allocation" => $budget->allocation,
                    "start_date" => $budget->start_date,
                    "end_date" => $budget->end_date,
                    "cost_code" => $budget->cost_code,
                    "budget_overrun" => $budget->budget_overrun,
                    "departments" => $department_budgets,
                    "approvers" => $budget_approvers,
                    "department_type" => count($department_budgets) > 0 ? "specific" : "all",
                    "approver_type" => count($budget_approvers) > 0 ? "specific" : "all",
                )
            );
        } catch (\Exception $e) {
            return response()->json(array());
        }
    }

    public function getBudgets()
    {
        $budgets_arr = array();

        $budgets = budget::
            select('budget_name', 'allocation', 'start_date', 'end_date', 'budgets.id', 'cost_code')
            ->orderBy('budget_name', 'asc')
            ->paginate(20);

        foreach ($budgets as $budget) {

            //get budget spent

            $purchase_order_item_total = purchase_order_items::select(DB::raw("SUM(unit_price * qty) AS purchase_order_total"))->where("budget_id", $budget->id)->first();

            //$requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("status", ["pending"])->first();

            // $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("status", ["approved"])->first();

            $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
            ->join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
            ->select(DB::raw("SUM((purchase_order_items.unit_price * (1 + taxes.value / 100) * purchase_order_items.qty) * purchase_orders.conversion_rate) AS purchase_order_total"))
            ->where(["purchase_order_items.budget_id" => $budget->id])
            ->whereIn("purchase_orders.status", ["pending"])
            ->first();

            $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
            ->join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
            ->select(DB::raw("SUM((purchase_order_items.unit_price * (1 + taxes.value / 100) * purchase_order_items.qty) * purchase_orders.conversion_rate) AS purchase_order_total"))
            ->where(["purchase_order_items.budget_id" => $budget->id])
            ->whereIn("purchase_orders.status", ["approved"])
            ->first();

            $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
            ->join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
            ->select(DB::raw("SUM((purchase_order_items.unit_price * (1 + taxes.value / 100) * purchase_order_items.qty) * purchase_orders.conversion_rate) AS purchase_order_total"))
            ->where(["purchase_order_items.budget_id" => $budget->id])
            ->whereIn("purchase_orders.status", ["paid", "partially paid"])
            ->first();
            

            // $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("purchase_orders.payment_status", ["paid", "partially paid"])->first();

            $departments = department_budget::join("departments", "departments.id", "department_budgets.department_id")->select("department_name")->where(["budget_id" => $budget->id])->get()->toArray();
            $purchase_order_item_sum = 0;

            /*if(count($purchase_order_items) > 0){

                foreach ($purchase_order_items as $purchase_order_item){
                    $purchase_order_item_sum += $purchase_order_item["unit_price"] * $purchase_order_item["qty"];
                }
            }*/

            $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
            $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
            $paid = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;

            array_push(
                $budgets_arr,
                array(
                    "budget_name" => $budget->budget_name,
                    "allocation" => $budget->allocation,
                    "used_percentage" => round((($requested + $approved) / ($budget->allocation > 0 ? $budget->allocation : 1)) * 100),
                    "used" => $requested + $approved,
                    "requested" => $requested,
                    "approved" => $approved,
                    "paid" => $paid,
                    // "balance" => $budget->allocation - ($requested + $approved),
                    "balance" => $budget->allocation - ($approved),
                    "start_date" => Carbon::parse($budget->start_date)->format('d M Y'),
                    "end_date" => Carbon::parse($budget->end_date)->format('d M Y'),
                    "departments" => $departments,
                    "budget_id" => $budget->id,

                )
            );
        }

        $response = [
            'pagination' => [
                'total' => $budgets->total(),
                'per_page' => $budgets->perPage(),
                'current_page' => $budgets->currentPage(),
                'last_page' => $budgets->lastPage(),
                'from' => $budgets->firstItem(),
                'to' => $budgets->lastItem()
            ],
            'data' => $budgets_arr
        ];


        return response()->json($response);
    }

    // public function getBudgetBalance($budget_name) {
    //     $budgets_arr = array();
    //     $budget = budget::
    //     select('budget_name', 'allocation', 'start_date', 'end_date', 'budgets.id', 'cost_code')->where('budget_name', $budget_name)->first();

    //     $purchase_order_item_total = purchase_order_items::select(DB::raw("SUM(unit_price * qty) AS purchase_order_total"))->where("budget_id", $budget->id)->first();

    //     $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
    //         ->join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
    //         ->select(DB::raw("SUM((purchase_order_items.unit_price * (1 + taxes.value / 100) * purchase_order_items.qty) * purchase_orders.conversion_rate) AS purchase_order_total"))
    //         ->where(["purchase_order_items.budget_id" => $budget->id])
    //         ->whereIn("purchase_orders.status", ["pending"])
    //         ->first();

    //     $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
    //         ->join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
    //         ->select(DB::raw("SUM((purchase_order_items.unit_price * (1 + taxes.value / 100) * purchase_order_items.qty) * purchase_orders.conversion_rate) AS purchase_order_total"))
    //         ->where(["purchase_order_items.budget_id" => $budget->id])
    //         ->whereIn("purchase_orders.status", ["approved"])
    //         ->first();
        
    //     $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
    //         ->join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
    //         ->select(DB::raw("SUM((purchase_order_items.unit_price * (1 + taxes.value / 100) * purchase_order_items.qty) * purchase_orders.conversion_rate) AS purchase_order_total"))
    //         ->where(["purchase_order_items.budget_id" => $budget->id])
    //         ->whereIn("purchase_orders.status", ["paid", "partially paid"])
    //         ->first();
        
    //     $departments = department_budget::join("departments", "departments.id", "department_budgets.department_id")->select("department_name")->where(["budget_id" => $budget->id])->get()->toArray();

    //     $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
    //     $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
    //     $paid = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;

    //     array_push(
    //         $budgets_arr,
    //         array(
    //             "budget_name" => $budget->budget_name,
    //             "allocation" => $budget->allocation,
    //             "used_percentage" => round((($requested + $approved) / ($budget->allocation > 0 ? $budget->allocation : 1)) * 100),
    //             "used" => $requested + $approved,
    //             "requested" => $requested,
    //             "approved" => $approved,
    //             "paid" => $paid,
    //             // "balance" => $budget->allocation - ($requested + $approved),
    //             "balance" => $budget->allocation - ($approved),
    //             "start_date" => Carbon::parse($budget->start_date)->format('d M Y'),
    //             "end_date" => Carbon::parse($budget->end_date)->format('d M Y'),
    //             "departments" => $departments,
    //             "budget_id" => $budget->id,

    //         )
    //     );

    //     $response = [ 'data' => $budgets_arr ];

    //     return response()->json($response);

    // }

    public function restoreBudget(Request $request)
    {
        try {
            budget::withTrashed()->find($request->id)->restore();

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getArchivedBudgets()
    {

        $budgets_arr = array();

        $budgets = budget::onlyTrashed()->select('budget_name', 'allocation', 'start_date', 'end_date', 'budgets.id', 'cost_code')
            ->orderBy("budget_name", "asc")
            ->paginate(20);

        foreach ($budgets as $budget) {

            //get budget spent

            $purchase_order_item_total = purchase_order_items::select(DB::raw("SUM(unit_price * qty) AS purchase_order_total"))->where("budget_id", $budget->id)->first();

            $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("status", ["pending"])->first();

            $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("status", ["approved"])->first();

            $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("purchase_orders.payment_status", ["paid", "partially paid"])->first();
            ;

            $departments = department_budget::join("departments", "departments.id", "department_budgets.department_id")->select("department_name")->where(["budget_id" => $budget->id])->get()->toArray();
            $purchase_order_item_sum = 0;

            /*if(count($purchase_order_items) > 0){

                foreach ($purchase_order_items as $purchase_order_item){
                    $purchase_order_item_sum += $purchase_order_item["unit_price"] * $purchase_order_item["qty"];
                }
            }*/

            $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
            $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
            $paid = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;


            $budget_allocation = 1;

            if ($budget->allocation > 0) {
                $budget_allocation = $budget->allocation;
            }
            array_push(
                $budgets_arr,
                array(
                    "budget_name" => $budget->budget_name,
                    "allocation" => $budget->allocation,
                    "used_percentage" => round((($requested + $approved) / $budget_allocation) * 100),
                    "used" => $requested + $approved,
                    "requested" => $requested,
                    "approved" => $approved,
                    "paid" => $paid,
                    "balance" => $budget->allocation - ($requested + $approved),
                    "start_date" => Carbon::parse($budget->start_date)->format('d M Y'),
                    "end_date" => Carbon::parse($budget->end_date)->format('d M Y'),
                    "departments" => $departments,
                    "budget_id" => $budget->id,

                )
            );
        }

        $response = [
            'pagination' => [
                'total' => $budgets->total(),
                'per_page' => $budgets->perPage(),
                'current_page' => $budgets->currentPage(),
                'last_page' => $budgets->lastPage(),
                'from' => $budgets->firstItem(),
                'to' => $budgets->lastItem()
            ],
            'data' => $budgets_arr
        ];


        return response()->json($response);
    }

    public function getBudgetSummaryDashboard()
    {
        $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->whereIn("status", ["approved"])->first();
        $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->whereIn("status", ["pending"])->first();

        $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
        $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;


        return response()->json(
            array(
                "labels" => array("Approved", "Pending"),
                "summaries" => array(
                    "approved" => $approved,
                    "pending" => $requested,
                ),
                "series" => array((int) $approved, (int) $requested)
            )
        );

    }

    public function getBudgetSummary()
    {
        $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->whereIn("status", ["approved"])->first();
        $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->whereIn("purchase_orders.payment_status", ["paid", "partially paid"])->first();
        $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->whereIn("status", ["pending"])->first();
        $total_allocation = budget::sum("allocation");

        $paid_po = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;
        $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
        $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;


        return response()->json(
            array(
                "labels" => array("Paid", "Approved", "Requested", "Balance"),
                "summaries" => array(
                    "allocation" => $total_allocation,
                    "paid" => $paid_po,
                    "approved" => $approved,
                    "requested" => $requested,
                    "balance" => $total_allocation - ($approved + $requested)
                ),
                "series" => array((int) $paid_po, (int) $approved, (int) $requested, $total_allocation - ($approved + $requested))
            )
        );

    }
    public function checkBudgetApprovers($budget_id)
    {
        $budget_approvers = Arr::flatten(budget_approvers::where("budget_id", $budget_id)->join("users", "users.id", "budget_approvers.approver_id")->select("approver_id")->get()->toArray());

        if (count($budget_approvers) > 0) {
            return response()->json($budget_approvers);
        } else {
            return response()->json(array());
        }
    }

    public function getEmployeeDepartmentalBudgets()
    {
        $budgets_arr = array();

        $overall_budgets = budget::where("departmental_budget", "no")->get()->toArray();

        $departments = Arr::flatten(employee_departments::where("user_id", auth()->user()->id)->select("department_id")->get()->toArray());

        $budget_ids = Arr::flatten(department_budget::whereIn("department_id", $departments)->select("budget_id")->get()->toArray());

        $departmental_budgets = budget::whereIn("id", $budget_ids)->where("departmental_budget", "yes")->get()->toArray();

        $budgets = array_merge($overall_budgets, $departmental_budgets);


        foreach ($budgets as $budget) {

            //get budget spent

            $purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty ) AS purchase_order_total"))->where("budget_id", $budget["id"])->first();

            $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget["id"]])->whereIn("status", ["pending"])->first();

            $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget["id"]])->whereIn("status", ["approved"])->first();

            $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget["id"]])->whereIn("purchase_orders.payment_status", ["paid"])->first();

            $departments = department_budget::join("departments", "departments.id", "department_budgets.department_id")->select("department_name")->where(["budget_id" => $budget["id"]])->get()->toArray();
            $purchase_order_item_sum = 0;

            /*if(count($purchase_order_items) > 0){

                foreach ($purchase_order_items as $purchase_order_item){
                    $purchase_order_item_sum += $purchase_order_item["unit_price"] * $purchase_order_item["qty"];
                }
            }*/

            $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
            $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
            $paid = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;


            array_push(
                $budgets_arr,
                array(
                    "budget_name" => $budget["budget_name"],
                    "cost_code" => $budget["cost_code"],
                    "allocation" => $budget["allocation"],
                    "used_percentage" => ($purchase_order_item_total->purchase_order_total / ($budget["allocation"] > 0 ? $budget["allocation"] : 1)) * 100,
                    "used" => $purchase_order_item_total->purchase_order_total,
                    "requested" => $requested,
                    "approved" => $approved,
                    "paid" => $paid,
                    "balance" => $budget["allocation"] - ($requested + $approved),
                    "start_date" => Carbon::parse($budget["start_date"])->format('d M Y'),
                    "end_date" => Carbon::parse($budget["end_date"])->format('d M Y'),
                    "departments" => $departments,
                    "budget_id" => $budget["id"],

                )
            );
        }

        return response()->json($budgets_arr);

    }


    public function getUnpaginatedBudgets()
    {
        $budgets_arr = array();

        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        $budgets = budget::select('budget_name', 'allocation', 'start_date', 'end_date', 'budgets.id', 'cost_code')
            ->get()->toArray();

        /*if(in_array("company admin", $user_roles)){
            $budgets = budget::select('budget_name','allocation','start_date','end_date','budgets.id','cost_code')
                ->get()->toArray();
        }
        else{

            $general_budgets = budget::where("departmental_budget","no")->get()->toArray();

            $departments = Arr::flatten(department_employees::where("employee_id", auth()->user()->id)->select("department_id")->get()->toArray());

            $department_budgets = Arr::flatten(department_budget::whereIn("department_id", $departments)->select("budget_id")->get()->toArray());

            $budgets = budget::select('budget_name','allocation','start_date','end_date','budgets.id','cost_code')
                ->whereIn("id", $department_budgets)
                ->where("departmental_budget","yes")
                ->get()
                ->toArray();

            $budgets = array_merge($budgets, $general_budgets);
        }*/


        foreach ($budgets as $budget) {

            //get budget spent

            $purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty ) AS purchase_order_total"))->where("budget_id", $budget["id"])->first();

            // $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget["id"]])->whereIn("status", ["pending"])->first();

            // $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget["id"]])->whereIn("status", ["approved"])->first();

            // $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget["id"]])->whereIn("purchase_orders.payment_status", ["paid"])->first();

            $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
                ->join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
                ->select(DB::raw("SUM((purchase_order_items.unit_price * (1 + taxes.value / 100) * purchase_order_items.qty) * purchase_orders.conversion_rate) AS purchase_order_total"))
                ->where(["purchase_order_items.budget_id" => $budget["id"]])
                ->whereIn("purchase_orders.status", ["pending"])
                ->first();

            $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
                ->join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
                ->select(DB::raw("SUM((purchase_order_items.unit_price * (1 + taxes.value / 100) * purchase_order_items.qty) * purchase_orders.conversion_rate) AS purchase_order_total"))
                ->where(["purchase_order_items.budget_id" => $budget["id"]])
                ->whereIn("purchase_orders.status", ["approved"])
                ->first();

            $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "=", "purchase_order_items.po_id")
                ->join('taxes', 'taxes.id', '=', 'purchase_order_items.tax_id')
                ->select(DB::raw("SUM((purchase_order_items.unit_price * (1 + taxes.value / 100) * purchase_order_items.qty) * purchase_orders.conversion_rate) AS purchase_order_total"))
                ->where(["purchase_order_items.budget_id" => $budget["id"]])
                ->whereIn("purchase_orders.status", ["paid", "partially paid"])
                ->first();

            $departments = department_budget::join("departments", "departments.id", "department_budgets.department_id")->select("department_name")->where(["budget_id" => $budget["id"]])->get()->toArray();
            $purchase_order_item_sum = 0;

            /*if(count($purchase_order_items) > 0){

                foreach ($purchase_order_items as $purchase_order_item){
                    $purchase_order_item_sum += $purchase_order_item["unit_price"] * $purchase_order_item["qty"];
                }
            }*/

            // $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
            // $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
            // $paid = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;

            $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
            $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
            $paid = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;

            array_push(
                $budgets_arr,
                array(
                    "budget_name" => $budget["budget_name"],
                    "cost_code" => $budget["cost_code"],
                    "allocation" => $budget["allocation"],
                    "used_percentage" => ($purchase_order_item_total->purchase_order_total / ($budget["allocation"] > 0 ? $budget["allocation"] : 1)) * 100,
                    "used" => $purchase_order_item_total->purchase_order_total,
                    "requested" => $requested,
                    "approved" => $approved,
                    "paid" => $paid,
                    // "balance" => $budget["allocation"] - ($requested + $approved),
                    "balance" => $budget["allocation"] - ($approved),
                    "start_date" => Carbon::parse($budget["start_date"])->format('d M Y'),
                    "end_date" => Carbon::parse($budget["end_date"])->format('d M Y'), 
                    "departments" => $departments,
                    "budget_id" => $budget["id"],

                )
            );
        }

        return response()->json($budgets_arr);
    }

    public function getBudgetAllocation($budget_id)
    {
        $budget = budget::find($budget_id);

        return $budget->allocation;
    }

    public function getBudgetName($budget_id)
    {
        $budget = budget::find($budget_id);

        return $budget->budget_name;
    }

    public function deleteBudget(Request $request)
    {

        try {
            budget::find($request->budget_id)->delete();
            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }


    }

    public function filterBudgetByDepartment($department_id)
    {
        $budgets_arr = array();

        $budgets = budget::join('departments', 'departments.id', '=', 'budgets.department_id')
            ->select('budget_name', 'allocation', 'start_date', 'end_date', 'department_name', 'budgets.id', 'currency')
            ->where("budgets.department_id", $department_id)
            ->paginate(10);

        foreach ($budgets as $budget) {

            $purchase_order_items = purchase_order_items::where("budget_id", $budget->id)->get()->toArray();


            $purchase_order_item_sum = 0;

            if (count($purchase_order_items) > 0) {

                foreach ($purchase_order_items as $purchase_order_item) {
                    $purchase_order = purchase_order::find($purchase_order_item["po_id"]);

                    if (!is_null($purchase_order)) {
                        $purchase_order_item_sum += $purchase_order_item["unit_price"] * $purchase_order_item["qty"] * $purchase_order->conversion_rate;
                    }

                }
            }

            array_push(
                $budgets_arr,
                array(
                    "budget_name" => $budget->budget_name,
                    "allocation" => $budget->currency . ' ' . number_format($budget->allocation),
                    "used" => $budget->currency . ' ' . number_format($purchase_order_item_sum),
                    "balance" => $budget->currency . ' ' . number_format($budget->allocation - $purchase_order_item_sum),
                    "start_date" => Carbon::parse($budget->start_date)->format('d M Y'),
                    "end_date" => Carbon::parse($budget->end_date)->format('d M Y'),
                    "department_name" => $budget->department_name,
                    "budget_id" => $budget->id,

                )
            );
        }

        $response = [
            'pagination' => [
                'total' => $budgets->total(),
                'per_page' => $budgets->perPage(),
                'current_page' => $budgets->currentPage(),
                'last_page' => $budgets->lastPage(),
                'from' => $budgets->firstItem(),
                'to' => $budgets->lastItem()
            ],
            'data' => $budgets_arr
        ];


        return response()->json($response);
    }

    public function getDepartmentalBudgets()
    {
        $departments = department::all();

        $department_arr = array();

        $i = 0;

        foreach ($departments as $department) {
            $budgets = Arr::flatten(department_budget::where("department_id", $department["id"])->select("budget_id")->get()->toArray());

            if (count($budgets) > 0 && $i < 3) {
                $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->whereIn("status", ["approved"])->whereIn("budget_id", $budgets)->first();
                $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->whereIn("status", ["pending"])->whereIn("budget_id", $budgets)->first();

                $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
                $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
                $totalAllocation = budget::whereIn("id", $budgets)->sum("allocation");


                array_push(
                    $department_arr,
                    array(
                        "spend" => $approved + $requested,
                        "allocation" => $totalAllocation,
                        "Department" => $department["department_name"],
                        "percentage" => round((($approved + $requested) / $totalAllocation) * 100)
                    )
                );

                $i++;
            }


        }

        return response()->json($department_arr);
    }

    public function getOverallBudgets()
    {
        $budgets = budget::all();
        $budget_arr = array();


        $i = 0;

        foreach ($budgets as $budget) {

            if ($i < 6) {
                $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate ) AS purchase_order_total"))->where("budget_id", $budget["id"])->where("purchase_orders.status", "approved")->first();
                $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate ) AS purchase_order_total"))->where("budget_id", $budget["id"])->where("purchase_orders.status", "pending")->first();


                $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
                $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;

                array_push(
                    $budget_arr,
                    array(
                        "name" => $budget["budget_name"],
                        "total" => $budget["allocation"],

                        "spent" => $budget["allocation"] - ($approved + $requested),
                        "percentage" => round((($approved + $requested) / ($budget["allocation"] > 0 ? $budget["allocation"] : 1)) * 100)
                    )
                );

                $i++;
            }

        }

        return response()->json($budget_arr);
    }

    public function saveBudgetSettings(Request $request)
    {
        try {
            budget_settings::truncate();


            budget_settings::create($request->all());

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getBudgetSettings()
    {
        return response()->json(budget_settings::first());
    }

    public function archiveBudgetBulk(Request $request)
    {
        try {
            $budgets = $request->all();

            foreach ($budgets as $budget) {
                budget::find($budget["budget_id"])->delete();
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }


    public function importBudget(Request $request)
    {
        try {
            if ($request->hasFile('budget_file')) {




                $image = $request->file('budget_file');

                $photoName = uniqid() . '.' . $image->getClientOriginalExtension();


                $destinationPath = storage_path('/app');

                $image->move($destinationPath, $photoName);


                $extension = File::extension($request->budget_file->getClientOriginalName());


                if ($extension == "xlsx" || $extension == "xls" || $extension == "csv") {

                    $path = $request->budget_file->getClientOriginalName();

                    //return returnFailureJson($photoName);



                    Excel::import(new BudgetImport(), $photoName);

                    return returnSuccessJson();

                } else {
                    throw new \Exception("Wrong file extension. Please use an excel file");

                }
            } else {

                throw new \Exception("An error occurred. Please try again");

            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function searchBudget($search_term)
    {

        $budgets_arr = array();

        $budgets = budget::select('budget_name', 'allocation', 'start_date', 'end_date', 'budgets.id', 'cost_code')
            ->orderBy('budget_name', 'asc')->where('budget_name', 'like', '%' . $search_term . '%')->paginate(20);

        foreach ($budgets as $budget) {

            //get budget spent

            $purchase_order_item_total = purchase_order_items::select(DB::raw("SUM(unit_price * qty) AS purchase_order_total"))->where("budget_id", $budget->id)->first();

            $requested_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("status", ["pending"])->first();

            $approved_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("status", ["approved"])->first();

            $paid_purchase_order_item_total = purchase_order_items::join("purchase_orders", "purchase_orders.id", "purchase_order_items.po_id")->select(DB::raw("SUM(unit_price * qty * conversion_rate) AS purchase_order_total"))->where(["budget_id" => $budget->id])->whereIn("purchase_orders.payment_status", ["paid", "partially paid"])->first();

            $departments = department_budget::join("departments", "departments.id", "department_budgets.department_id")->select("department_name")->where(["budget_id" => $budget->id])->get()->toArray();
            $purchase_order_item_sum = 0;

            /*if(count($purchase_order_items) > 0){

                foreach ($purchase_order_items as $purchase_order_item){
                    $purchase_order_item_sum += $purchase_order_item["unit_price"] * $purchase_order_item["qty"];
                }
            }*/

            $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
            $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
            $paid = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;

            array_push(
                $budgets_arr,
                array(
                    "budget_name" => $budget->budget_name,
                    "allocation" => $budget->allocation,
                    "used_percentage" => round((($requested + $approved) / ($budget->allocation > 0 ? $budget->allocation : 1)) * 100),
                    "used" => $requested + $approved,
                    "requested" => $requested,
                    "approved" => $approved,
                    "paid" => $paid,
                    "balance" => $budget->allocation - ($requested + $approved),
                    "start_date" => Carbon::parse($budget->start_date)->format('d M Y'),
                    "end_date" => Carbon::parse($budget->end_date)->format('d M Y'),
                    "departments" => $departments,
                    "budget_id" => $budget->id,

                )
            );
        }

        $response = [
            'pagination' => [
                'total' => $budgets->total(),
                'per_page' => $budgets->perPage(),
                'current_page' => $budgets->currentPage(),
                'last_page' => $budgets->lastPage(),
                'from' => $budgets->firstItem(),
                'to' => $budgets->lastItem()
            ],
            'data' => $budgets_arr
        ];


        return response()->json($response);
    }

    public function adjustBudgetOverrunBulk(Request $request)
    {
        try {

            $budgets = $request->budgets;

            foreach ($budgets as $budget) {
                $budget_obj = budget::find($budget["budget_id"]);


                if ($budget_obj->action_type == "active") {
                    $budget_obj->budget_overrun = "active";
                } else {
                    $budget_obj->budget_overrun = "not active";
                }

                $budget_obj->save();

            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }
}
