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


class InventoryExport implements FromCollection, WithHeadings
{
    use Exportable;

    /**
     * ExternalRequisitionExport constructor.
     * @param $from_date
     * @param $to_date
     * @param $status
     * @param $irfs
     */
    public function __construct()
    {

    }


    public function collection()
    {

        $inventory_items = inventory_items::join('warehouses','warehouses.id','=','inventory_items.warehouse_id')
            ->select('item_name','product_code','opening_stock','reorder_level','name','inventory_items.created_at','available_balance','initial_cost')
            ->orderBy('inventory_items.item_name', 'asc')
            ->get()->toArray();



        return collect($inventory_items);
    }

    public function headings(): array
    {
        return [
            'Item name',
            'SKU',
            'Opening stock',
            'Reorder level',
            'Warehouse',
            'Date added',
            'Available Stock',
            'Initial cost'
        ];
    }


}