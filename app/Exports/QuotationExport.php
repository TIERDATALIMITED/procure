<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace  App\Exports;


use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use App\inventory_items;
use Maatwebsite\Excel\Concerns\WithHeadings;


class QuotationExport implements FromCollection, WithHeadings
{
    use Exportable;

    private $item_ids;


    /**
     * ExternalRequisitionExport constructor.
     * @param $from_date
     * @param $to_date
     * @param $status
     * @param $irfs
     */
    public function __construct($item_ids)
    {
        $this->item_ids = $item_ids;

    }


    public function collection()
    {

        $irf_items_arr = array();


        $irf_items = DB::table('irf_item_requests')
            ->leftJoin("inventory_items","irf_item_requests.inventory_item_id","inventory_items.id")
            ->select("irf_item_requests.id as item_id","item_desc","quantity_requested","item_remarks","item_name")
            ->whereIn("irf_item_requests.id", $this->item_ids)
            ->get();




        foreach ($irf_items as $irf_item){
            array_push($irf_items_arr, array(
                "Item ID" => $irf_item->item_id,
                "Item Name" => $irf_item->item_desc,
                "Qty" => $irf_item->quantity_requested,
                "Unit Cost" => "",
                "Tax" => "",
                "Total" => ""
            ));
        }






        return collect($irf_items_arr);
    }

    public function headings(): array
    {
        return [
            'Item ID',
            'Item Name',
            'Qty',
            'Unit Cost',
            'Tax',
            'Total'
        ];
    }


}