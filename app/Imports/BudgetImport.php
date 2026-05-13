<?php

namespace App\Imports;


use App\budget;
use App\budget_approvers;
use App\department;
use App\department_budget;
use App\employee_company;
use App\Http\Controllers\SessionController;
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


class BudgetImport implements ToCollection, WithCalculatedFormulas, WithMultipleSheets
{


    public function __construct()
    {

    }

    public function collection(Collection $rows)
    {

        try{






            $budgets = array();

            $i = 0;

            foreach ($rows as $row)
            {
                if($i > 0){

                    $start_date_arr = explode("/",$row[3]);
                    $end_date_arr = explode("/",$row[4]);

                    $start_date = null;
                    $end_date = null;

                    if(!empty($start_date_arr) && is_array($start_date_arr)){
                        if(count($start_date_arr) == 3){
                            $start_date = $start_date_arr["2"]."-".$start_date_arr["1"]."-".$start_date_arr["0"];
                        }
                        else{
                            $start_date = $this->transformDate($row[3]);
                        }
                    }

                    if(!empty($end_date_arr) && is_array($end_date_arr)){
                        if(count($end_date_arr) == 3){
                            $end_date = $end_date_arr["2"]."-".$end_date_arr["1"]."-".$end_date_arr["0"];
                        }
                        else{
                            $end_date = $this->transformDate($row[4]);
                        }
                    }
                    array_push($budgets, array(
                        "budget_name" => $row[0],
                        "budget_allocation" => $row[1],
                        "cost_code" => $row[2],
                        "start_date" => $start_date,
                        "end_date" => $end_date,
                        "department" => $row[5],
                        "approvers" => $row[6]
                    ));
                }

                $i++;
            }




            DB::beginTransaction();

            foreach ($budgets as $budget){



                //check if budget exists
                $budget_exists = budget::where(["budget_name" => strtoupper(trim($budget["budget_name"]))])->get()->count();


                if($budget_exists > 0){
                    $budget_name = $budget["budget_name"]." - ".date("Y");
                }
                else{
                    $budget_name = $budget["budget_name"];
                }

                $departments =  trim($budget["department"]);

                $department_details = null;

                if($departments != "" && !is_null($departments)){
                    $departments_arr = explode(",", $departments);
                    $department_details = department::whereIn("department_name", $departments_arr)->get();
                }






                budget::create(
                    array(
                        "budget_name" => $budget_name,
                        "allocation" => $budget["budget_allocation"],
                        "start_date" => $budget["start_date"],
                        "end_date" => $budget["end_date"],
                        "user_id" => auth()->user()->id,
                        "cost_code" => $budget["cost_code"],
                        "budget_overrun" => "active",
                        "departmental_budget" => !is_null($department_details) ? "yes" : "no"
                    )
                );



                $budget_id = DB::getPdo()->lastInsertId();




                if(!is_null($department_details)){
                    foreach ($department_details as $department_detail){
                        department_budget::create(array(
                            "department_id" => $department_detail->id,
                            "budget_id" => $budget_id,
                            "user_id" => auth()->user()->id
                        ));
                    }
                }



                if(trim($budget["approvers"]) != "" && !is_null($departments)){

                    $approvers_arr = explode(",", trim($budget["approvers"]));


                    foreach ($approvers_arr as $approver){

                        $user = User::where("email", trim($approver))->first();

                        if(!is_null($user)){
                            budget_approvers::create(array(
                                "approver_id" => $user->id,
                                "budget_id" => $budget_id,
                                "user_id" => auth()->user()->id
                            ));
                        }


                    }
                }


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


