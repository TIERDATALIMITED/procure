<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace  App\Exports;


use App\po_debit;
use App\taxes;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use App\inventory_items;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\purchase_order;
use App\po_taxes;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PurchaseOrderReportExport implements FromCollection, WithHeadings
{
    use Exportable;

    private $from_date;
    
    private $to_date;
    private $status;

    /**
     * ExternalRequisitionExport constructor.
     * @param $from_date
     * @param $to_date
     * @param $status
     * @param $irfs
     */
    public function __construct($from_date, $to_date, $status)
    {
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->status = $status;
    }


    public function collection()
    {   
        info('PURCHASE ORDERS');
        info('From Date: ' . $this->from_date);
        info('To Date: ' . $this->to_date); 
        info('status: ' . $this->status); 
        
        $purchase_order_details = array();

        $po_status = array("pending", "approved", "cancelled", "delivered");

        if (strtolower($this->status) != "all") {
            $po_status = array($this->status);
        }

        if (trim($this->from_date) == "no_date" && trim($this->to_date) == "no_date" && trim($this->status) == "all") {

            $purchase_orders = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->select('submitted_on', 'full_filled_on', 'po_number', 'status', 'name', 'supplier_name', 'purchase_orders.id')
                ->get();
        } else {


            $from_date_arr = explode("-", $this->from_date);
            $to_date_arr = explode("-", $this->to_date);



            $from_date_formatted = $from_date_arr[2] . "-" . $from_date_arr[0] . "-" . $from_date_arr[1];
            $to_date_formatted = $to_date_arr[2] . "-" . $to_date_arr[0] . "-" . $to_date_arr[1];

            info('From Date Formatted: ' . $from_date_formatted);
            info('To Date Formatted: ' . $to_date_formatted);


            $purchase_orders_query = purchase_order::join('users', 'users.id', '=', 'purchase_orders.user_id')
                ->join('suppliers', 'suppliers.id', '=', 'purchase_orders.supplier_id')
                ->leftJoin('po_invoices', 'po_invoices.po_id', '=', 'purchase_orders.id')
                ->select('purchase_orders.submitted_on', 'purchase_orders.full_filled_on', 'purchase_orders.po_number', 'purchase_orders.status', 'users.name', 'suppliers.supplier_name', 'purchase_orders.id', 'purchase_orders.notes', 'purchase_orders.po_keywords', 'po_invoices.invoice_num as invoice_number', 'po_invoices.invoice_url', 'purchase_orders.currency' );


            info('SQL Query: ' . $purchase_orders_query->toSql());

            if ($this->from_date !== 'no_date' && $this->to_date !== 'no_date') {
                $from_date_formatted = Carbon::parse($this->from_date)->format('Y-m-d');
                $to_date_formatted = Carbon::parse($this->to_date)->format('Y-m-d');
                info('From Date Formatted two: ' . $from_date_formatted);
                info('To Date Formatted two: ' . $to_date_formatted);
                $purchase_orders_query->where('submitted_on', '>=', $from_date_formatted)
                    ->where('submitted_on', '<=', $to_date_formatted);
            }

            info('SQL Query two: ' . $purchase_orders_query->toSql());

            if ($this->status !== 'all') {
                $purchase_orders_query->whereIn('status', $po_status);
            }

            $purchase_orders = $purchase_orders_query->get();


            
                

        }
        info('Purchase Orders Count: ' . count($purchase_orders));
        if (count($purchase_orders) > 0) {
            foreach ($purchase_orders as $purchase_order) {


                $purchase_order_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->join('budgets', 'budgets.id', '=', 'purchase_order_items.budget_id')
                    ->select( 'unit_price', 'qty')
                    ->get();


                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {

                        //$currency = $purchase_order_item->currency;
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

                $purchase_order_sum = 0;
                $tax_sum = 0;
                $currency = "";

                $purchase_order_items = DB::table('purchase_order_items')
                    ->where(['po_id' => $purchase_order->id])
                    ->select('unit_price', 'qty',"tax_id")
                    ->get();

                if (count($purchase_order_items) > 0) {

                    foreach ($purchase_order_items as $purchase_order_item) {
                        $tax = taxes::find($purchase_order_item->tax_id);


                        $purchase_order_sum += $purchase_order_item->unit_price * $purchase_order_item->qty;

                        $tax_sum  += ($tax->value / 100) * ($purchase_order_item->unit_price * $purchase_order_item->qty);

                    }

                }

                /* $taxes = po_taxes::where(['po_id' => $purchase_order->id])->get();

                 if (count($taxes) > 0) {
                     foreach ($taxes as $tax) {
                         $tax_sum += ($tax->value / 100) * $purchase_order_sum;
                     }
                 }*/

                $purchase_order_sum = $purchase_order_sum + $tax_sum;
                $gross_amount = $purchase_order_sum + $tax_sum; 
                $net_amount = $gross_amount - $tax_sum;


                $total_amount_paid = po_debit::where("po_id", $purchase_order->id)->sum("debit_amount");

                array_push($purchase_order_details,
                    array(
                        "Date Submitted" => Carbon::parse($purchase_order->submitted_on)->format('d M Y'),
                        "PO #" => $purchase_order->po_number,
                        "PO Amount" => $purchase_order->currency . " " . number_format($purchase_order_sum,2),
                        "Total Paid" => $total_amount_paid,
                        "Status" => $purchase_order->status,
                        "From" => $purchase_order->name,
                        "Supplier" => $purchase_order->supplier_name,                        
                        "Notes" => $purchase_order->notes,
                        "PO_keywords" => $purchase_order->po_keywords,
                        "Gross Amount" => $purchase_order->currency . " " . number_format($gross_amount, 2),
                        "Net Amount" => $purchase_order->currency . " " . number_format($net_amount, 2),
                        "Invoice Number" => $purchase_order->invoice_number,
                        "Invoice URL" => $purchase_order->invoice_url,
                        "Currency" => $purchase_order->currency,

                    )
                );

            }
        }


            return collect($purchase_order_details);
    }

    public function headings(): array
    {
        return [
            "Date Submitted",
            "PO #",
            "PO Amount",
            "Total Paid",
            "Status",
            "From",
            "Supplier",
            "Notes",
            "PO keywords",
            "Gross Amount",
            "Net Amount",
            "Invoice Number",
            "Invoice URL",
            "Currency"
        ];
    }


}