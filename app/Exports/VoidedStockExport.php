<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace  App\Exports;


use App\customers;
use App\inventory_item_requests;
use App\inventory_requests;
use App\stations;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use App\inventory_items;
use Maatwebsite\Excel\Concerns\WithHeadings;


class VoidedStockExport implements FromCollection, WithHeadings
{
    use Exportable;

    private $startDate;
    private $endDate;


    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }


    public function collection()
    {

        $items_arr = array();

         if($this->startDate != "all"){
            $inventory_requests = inventory_requests::where("status","cancelled")->whereBetween("date_of_request",[$this->startDate, $this->endDate])->get();
        }
        else{
            $inventory_requests = inventory_requests::where("status","cancelled")->get();
        }

        foreach ($inventory_requests as $inventory_request){

            $customer_name = "";
            if($inventory_request["order_type"] == "loading order"){
                $customer = customers::where(["id" => $inventory_request["customer_id"]])->first();

                if(!is_null($customer)){
                    $customer_name = $customer->company_name;
                }

            }
            else{
                $station = stations::where(["id" => $inventory_request["station"]])->first();

                if(!is_null($station)){
                    $customer_name = $station->name;
                }
            }

            $items = inventory_item_requests::join("inventory_items","inventory_items.id","inventory_item_requests.item_id")->select("quantity_requested","item_name","product_code")->where(["inventory_request_id" => $inventory_request["id"]])->groupBy("inventory_item_requests.id")->get()->toArray();

            foreach ($items as $item){
                array_push($items_arr, array(
                    "Product Code" => $item["product_code"],
                    "Item Name" => $item["item_name"],
                    "Quantity" => $item["quantity_requested"],
                    "Date" => $inventory_request["date_of_request"],
                    "Customer" => $customer_name
                ));
            }

        }


        return collect($items_arr);
    }

    public function headings(): array
    {
        return [
            'Product Code',
            'Item Name',
            'Quantity',
            'Date',
            'Customer'
        ];
    }


}