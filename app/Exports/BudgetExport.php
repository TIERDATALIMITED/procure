<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use App\budget;
use App\department_budget;
use Carbon\Carbon;
use App\irf_requests;
use App\po_taxes;
use App\purchase_order;
use App\purchase_order_approval_list;
use App\purchase_order_current_approvers;
use App\purchase_order_items;
use App\suppliers;
use App\taxes;
use App\user_roles;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;
use App\User;

class BudgetExport implements FromCollection, WithHeadings
{
    use Exportable;

    /**
     * Purchase Order constructor.
     * @param $budget
     * @param $supplier
     * @param $status
     * @param $requester
     * @param $duration
     * @param $payment_status
     * @param $delivery_status
     */
    public function __construct()
    {

    }

    public function collection()
    {
        $budgets_arr = array();

        $budgets = budget::select('budget_name', 'allocation', 'start_date', 'end_date', 'budgets.id', 'cost_code')
            ->orderBy('budget_name', 'asc')
            ->paginate(20);

        foreach ($budgets as $budget) {

            // Get budget spent
            $purchase_order_item_total = purchase_order_items::select(DB::raw("SUM(unit_price * qty) AS purchase_order_total"))
                ->where("budget_id", $budget->id)
                ->first();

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

            $departments = department_budget::join("departments", "departments.id", "department_budgets.department_id")
                ->select("department_name")
                ->where(["budget_id" => $budget->id])
                ->get()
                ->toArray();

            $requested = is_null($requested_purchase_order_item_total->purchase_order_total) ? 0 : $requested_purchase_order_item_total->purchase_order_total;
            $approved = is_null($approved_purchase_order_item_total->purchase_order_total) ? 0 : $approved_purchase_order_item_total->purchase_order_total;
            $paid = is_null($paid_purchase_order_item_total->purchase_order_total) ? 0 : $paid_purchase_order_item_total->purchase_order_total;

            array_push(
                $budgets_arr,
                array(
                    "Name" => $budget->budget_name,
                    "Allocation" => $budget->allocation,
                    "Percentage Used" => round((($requested + $approved) / ($budget->allocation > 0 ? $budget->allocation : 1)) * 100),
                    "Amount Used" => $requested + $approved,
                    "Amount Requested" => $requested,
                    "Amount Approved" => $approved,
                    "Amount Paid" => $paid,
                    "Budget Balance" => $budget->allocation - ($approved),
                )
            );
        }

        return collect($budgets_arr);
    }

    public function headings(): array
    {
        return [
            'Name',
            'Allocation',
            'Percentage Used',
            'Amount Used',
            'Amount Requested',
            'Amount Approved',
            'Amount Paid',
            'Budget Balance',
        ];
    }
}