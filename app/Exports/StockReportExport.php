<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\inventory_items;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StockReportExport implements FromCollection, WithHeadings
{

    use Exportable;

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $modified_inventory_items = array();



        $inventory_items = inventory_items::join('warehouses','warehouses.id','=','inventory_items.warehouse_id')
            ->select('item_name','product_code','opening_stock','reorder_level','name','inventory_items.created_at','inventory_items.id','available_balance','currency','initial_cost')
            ->orderBy('inventory_items.item_name', 'asc')
            ->get();


        foreach ($inventory_items as $inventory_item){

            if($inventory_item["initial_cost"] > 0){
                $total_cost = (float)$inventory_item["initial_cost"] * (int) $inventory_item["available_balance"];
                array_push($modified_inventory_items ,array(
                    "Item name" => $inventory_item["item_name"],
                    "SKU" => $inventory_item["product_code"],
                    "Available Stock" => $inventory_item["available_balance"],
                    "Unit Cost" => $inventory_item["initial_cost"],
                    "Total" => $total_cost

                ));

            }

        }

        return collect($modified_inventory_items);
    }

    public function headings(): array
    {
        return [
            "Item name",
            "SKU",
            "Available Stock",
            "Unit Cost",
            "Total"
        ];
    }
}
