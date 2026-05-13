<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace  App\Exports;

use App\budget;
use App\irf_requests;
use App\po_invoices;
use App\po_taxes;
use App\purchase_order;
use App\purchase_order_approval_list;
use App\purchase_order_current_approvers;
use App\purchase_order_items;
use App\taxes;
use App\user_roles;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use App\User;
use Carbon\Carbon;
use App\external_requisition_current_approvers;
use App\external_requisition_approval_list;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;


class PurchaseOrderExport implements FromCollection
{
    use Exportable;

    public $status;
    public $budget;
    public $supplier;
    public $requester;
    public $duration;
    public $payment_status;
    public $delivery_status;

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
    public function __construct($status, $budget, $supplier, $requester, $duration,$payment_status, $delivery_status)
    {
        $this->status = $status;
        $this->budget = $budget;
        $this->supplier = $supplier;
        $this->requester = $requester;
        $this->duration = $duration;
        $this->payment_status = $payment_status;
        $this->delivery_status = $delivery_status;
    }


    public function collection()
    {

        $purchase_orders_arr = array();



        $pos_to_approve = array_unique(Arr::flatten(purchase_order_current_approvers::select("po_id")->where(["user_id" => auth()->user()->id])->get()->toArray()));

        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        $conditions_arr = array();
        $dates_arr = array();
        $poIds = array();


        if($this->status != "all")
        {
            $conditions_arr["status"] = $this->status;
        }

        if($this->delivery_status != "all")
        {
            $conditions_arr["delivery_status"] = $this->delivery_status;
        }

        if($this->payment_status != "all")
        {
            $conditions_arr["payment_status"] = $this->payment_status;
        }

        if($this->supplier != "all"){
            $conditions_arr["supplier_id"] = $this->supplier;
        }

        if($this->requester != "all") {
            $conditions_arr["purchase_orders.user_id"] = $this->requester;
        }


        if($this->duration != "all"){
            $from_date = Carbon::now()->subDays($this->duration)->format("yy-m-d");
            $to_date = Carbon::now()->format("yy-m-d");
            $dates_arr = array($from_date, $to_date);
        }
        else{
            $from_date = Carbon::now()->subYears(20)->format("yy-m-d");
            $to_date = Carbon::now()->format("yy-m-d");
            $dates_arr = array($from_date, $to_date);
        }

        if($this->budget != "all"){
            $poIds = Arr::flatten(purchase_order_items::where("budget_id", $this->budget)->select("po_id")->get()->toArray());
        }

        /*if(auth()->user()->can("View LPO")) {*/

        if(in_array("company admin", $user_roles) || in_array("Finance ", $user_roles) || in_array("Finance", $user_roles)) {

            if($this->status == "pending" && in_array("Approver", $user_roles)){
                $pending_pos_id = Arr::flatten(purchase_order_current_approvers::where(["approval_status" => "pending", "user_id" => auth()->user()->id])->select("po_id")->get());

                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id','name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->whereBetween("submitted_on", $dates_arr)
                    ->whereIn("purchase_orders.id",$pending_pos_id)
                    ->get();
            }
            else{
                $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                    ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                    ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id','name')
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->where($conditions_arr)
                    ->where(function ($query )use ( $poIds){
                        if(count($poIds) > 0){
                            $query->whereIn("purchase_orders.id", $poIds);
                        }
                    })
                    ->whereBetween("submitted_on", $dates_arr)
                    ->get();
            }
        }
        else if(in_array("Approver", $user_roles)){

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id','name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->whereIn("purchase_orders.id",$pos_to_approve)
                ->get();



        }
        else {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id','name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->where("purchase_orders.user_id",auth()->user()->id)

                ->get();

        }

        if(is_null($purchase_orders)){

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'supplier_name', 'purchase_orders.id', 'currency', 'purchase_orders.user_id','name')
                ->orderBy('purchase_orders.created_at', 'DESC')
                ->where($conditions_arr)
                ->whereBetween("submitted_on", $dates_arr)
                ->where(['purchase_orders.user_id' => auth()->user()->id])
                ->get();
        }


        if (!is_null($purchase_orders)) {


            foreach ($purchase_orders as $purchase_order) {

                $invoice_amount = po_invoices::where(["po_id" => $purchase_order->id])->sum("amount");

                $status = $purchase_order->status;

                if(in_array("Approver", $user_roles) ){
                    $current_approvers = purchase_order_current_approvers::where(["approval_status" => "approved", "po_id" => $purchase_order->id, "user_id" => auth()->user()->id])->count();

                    if($current_approvers > 0){
                        $status = "approved";
                    }
                }

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";
                $budgets = "";



                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty',"tax_id","budget_id")
                    ->get();

                $approvers = Arr::flatten(purchase_order_current_approvers::join("users","users.id","purchase_order_current_approvers.user_id")
                    ->select(DB::raw("GROUP_CONCAT(name SEPARATOR ',') as name"))
                    ->where("po_id", $purchase_order->id)
                    ->get()->toArray());


                $budgets_arr = array();


                if (count($purchase_order_items) > 0) {


                    foreach ($purchase_order_items as $purchase_order_item){
                        $tax = taxes::find($purchase_order_item->tax_id);

                        $budget = budget::withTrashed()->find($purchase_order_item->budget_id);

                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;

                        if(!is_null($tax)){
                            $tax_sum  += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty);
                        }

                        if(!is_null($budget)){
                            array_push($budgets_arr, $budget->budget_name);
                        }




                        /*if(!is_null($budget)){
                            $budgets .= ", ".$budget->budget_name;
                        }*/


                    }

                }

                $purchase_order_sum = $purchase_order_sum + $tax_sum;


                array_push($purchase_orders_arr,
                    array(
                        "Date" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "Submitted By" => $purchase_order->name,
                        "Approver" =>  implode(",", $approvers),
                        "Notes" =>  $purchase_order->notes,
                        "Supplier" =>  $purchase_order->supplier_name,
                        "Status" =>  $status,
                        "Currency" =>  $purchase_order->currency,
                        "Total Net" => $purchase_order_sum - $tax_sum,
                        "Total Gross" => $purchase_order_sum,
                        "PO Number" => $purchase_order->po_number,
                        "Budgets" => implode(",", $budgets_arr),
                        "Amount Utilised" => $invoice_amount

                    )
                );

            }
        }


        return collect($purchase_orders_arr);
    }

    public function headings(): array
    {
        return [
            'Date',
            'Submitted By',
            'Approver',
            'Notes',
            'Supplier',
            'Status',
            'Currency',
            'Total Net',
            'Total Gross',
            'PO Number',
            'Budgets',
            'Amount Utilised'
        ];
    }
}