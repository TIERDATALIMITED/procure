<?php

namespace App\Imports;


use App\budget;
use App\budget_approvers;
use App\department;
use App\department_budget;
use App\employee_company;
use App\Http\Controllers\SessionController;
use App\irf_quotations;
use App\supplier_rfq_submissions;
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


class QuotationImport implements ToCollection, WithCalculatedFormulas, WithMultipleSheets
{

    public $supplier_id;
    public $irf_id;


    public function __construct($supplier_id, $irf_id)
    {
        $this->supplier_id = $supplier_id;
        $this->irf_id = $irf_id;

    }

    public function collection(Collection $rows)
    {

        try{

            $quotations = array();

            $i = 0;

            foreach ($rows as $row)
            {
                if($i > 0){

                    array_push($quotations, array(
                        "item_id" => $row[0],
                        "qty" => $row[2],
                        "unit_cost" => $row[3],
                        "tax" => $row[4]
                    ));
                }

                $i++;
            }

            DB::beginTransaction();

            foreach ($quotations as $quotation){

                irf_quotations::create(array(
                    "irf_id" => $this->irf_id,
                    "irf_item_id" => $quotation["item_id"],
                    "supplier_id" => $this->supplier_id,
                    "unit_cost" => $quotation["unit_cost"],
                    "tax" => $quotation["tax"],
                    "qty" => $quotation["qty"]
                ));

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


