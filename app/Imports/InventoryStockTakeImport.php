<?php

namespace App\Imports;


use App\budget;
use App\budget_approvers;
use App\department;
use App\department_budget;
use App\employee_company;
use App\Http\Controllers\SessionController;
use App\inventory_items;
use App\inventory_skus;
use App\User;
use App\user_roles;
use Carbon\Carbon;
use function GuzzleHttp\Psr7\str;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;


class InventoryStockTakeImport implements ToCollection, WithCalculatedFormulas, WithMultipleSheets
{


    public function __construct()
    {

    }

    public function collection(Collection $rows)
    {

        try{


            $i = 0;

            DB::beginTransaction();

            foreach ($rows as $row)
            {
                if($i > 0){

                    if(trim($row[0]) != ""){
                        $inventory_item_obj = inventory_items::where(["product_code" => trim($row[0]), "warehouse_id" => 3])->first();

                        if(!is_null($inventory_item_obj)){
                            $inventory_item_obj->available_balance = trim($row[1]);
                            $inventory_item_obj->save();
                        }

                    }
                }

                $i++;
            }


            DB::commit();


            //return returnSuccess();


        }
        catch (\Exception $e){
            DB::rollBack();
            return returnFailure($e->getMessage());
        }

    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function transformDate($value, $format = 'Y-m-d')
    {
        try {
            return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value))->toDateString();
        } catch (\ErrorException $e) {
            return Carbon::createFromFormat($format, $value)->toDateString();
        }
    }
}


