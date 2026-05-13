<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace  App\Exports;


use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use App\inventory_items;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\purchase_order;
use App\po_taxes;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\inventory_item_requests;
use App\inventory_requests;

class DepartmentRequestsReportExport implements FromCollection, WithHeadings
{
    use Exportable;

    private $from_date;
    private $to_date;
    private $department;

    /**
     * ExternalRequisitionExport constructor.
     * @param $from_date
     * @param $to_date
     * @param $status
     * @param $irfs
     */
    public function __construct($from_date, $to_date, $department)
    {
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->department = $department;
    }


    public function collection()
    {

        $inventory_requests_arr =  array();

        if ($this->from_date == "no_date" && $this->to_date == "no_date") {

            $inventory_items = inventory_item_requests::join('inventory_items','inventory_items.id','=','inventory_item_requests.item_id')
                ->select('item_name','quantity_requested','inventory_request_id','inventory_item_requests.created_at')
                ->get()
                ->toArray();
        }
        else{

            $from_date_arr = explode("-", $this->from_date);
            $to_date_arr = explode("-", $this->to_date);

            $from_date_formatted = $from_date_arr[2] . "-" . $from_date_arr[0] . "-" . $from_date_arr[1];
            $to_date_formatted = $to_date_arr[2] . "-" . $to_date_arr[0] . "-" . $to_date_arr[1];

            $inventory_items = inventory_item_requests::join('inventory_items','inventory_items.id','=','inventory_item_requests.item_id')
                ->select('item_name','quantity_requested','inventory_request_id','inventory_item_requests.created_at')
                ->where('inventory_item_requests.created_at', '>=', $from_date_formatted)
                ->where('inventory_item_requests.created_at', '<=', $to_date_formatted)
                ->get()
                ->toArray();

        }


        foreach ($inventory_items as $inventory_item){
            //get inventory items

            //get department and user

            if($this->department == "all"){
                $inventory_request_obj = inventory_requests::join('users','users.id','=','inventory_requests.from_user_id')
                    ->join('departments','departments.id','=','inventory_requests.department_id')
                    ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                    ->select("department_name","name")
                    ->get();
            }
            else{
                $inventory_request_obj = inventory_requests::join('users','users.id','=','inventory_requests.from_user_id')
                    ->join('departments','departments.id','=','inventory_requests.department_id')
                    ->where(["inventory_requests.id" => $inventory_item["inventory_request_id"]])
                    ->where(["departments.id" => $this->department])
                    ->select("department_name","name")
                    ->get();

            }

            if(count($inventory_request_obj) > 0){
                array_push($inventory_requests_arr, array(
                    "Date" => Carbon::parse($inventory_item["created_at"])->format('d M Y'),
                    "Department" => $inventory_request_obj[0]->department_name,
                    "Item name" => $inventory_item["item_name"] ,
                    "Qty" => $inventory_item["quantity_requested"],
                    "Requested By" => $inventory_request_obj[0]->name,
                ));
            }

        }


            return collect($inventory_requests_arr);
    }

    public function headings(): array
    {
        return [
                "Date ",
                "Department",
                "Item name",
                "Qty",
                "Requested By"
        ];


    }


}