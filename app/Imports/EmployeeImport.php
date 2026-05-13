<?php

namespace App\Imports;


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


class EmployeeImport implements ToCollection, WithCalculatedFormulas, WithMultipleSheets
{

    protected $customer_id;
    protected $unit_id;
    protected $payment_type;
    protected $offer_amount;
    protected $paid_amount;

    public function __construct()
    {

    }

    public function collection(Collection $rows)
    {

        try{

            $employee_arr = array();

            $i = 0;

            foreach ($rows as $row)
            {
                if($i > 0){
                    array_push($employee_arr, array(
                        "company_id" => $row[0],
                        "user_id" => $row[1],
                        "name" => $row[2],
                        "roles" => $row[3],
                        "approval_limit" => $row[5],
                        "archived" => $row[6],
                        "email" => $row[7]
                    ));
                }

                $i++;

            }



            $j = 0;


            foreach ($employee_arr as $employee){

                $name = $employee["name"];
                $company_id = $employee["company_id"];
                $user_id = $employee["user_id"];
                $roles = str_replace(","," and ", $employee["roles"]);
                $approval_limit = $employee["approval_limit"];
                $archived = $employee["archived"];
                $email = $employee["email"];

                //echo $email."<br/>";

                $roles_arr = explode("and", $roles);

                //check if employee exists

                try{

                    setAdminConnection();

                    $company_details = DB::table("company")->where("id", $company_id)->get()->first();

                    //create user on parent DB
                    //$current_user = DB::table('users')->where("email", auth()->user()->email)->first();

                    $user_exists_on_master = DB::table('users')->where("email", $email)->count();


                    if($user_exists_on_master < 1){
                        DB::table('users')->insert(
                            array(
                                "id" => $user_id,
                                "name" => $name,
                                "phone" => "N/A",
                                "email" => $email,
                                "password" => bcrypt($name),
                                "enable_2fa" => "NO",
                                "current_database" => $company_details->database_name,
                                "sign_in_method" => "active directory",
                                "status" => "active",
                                "user_type" => "normal"
                            )
                        );

                        if(!is_null($company_details)){
                            DB::table("user_accounts")->insert(array(
                                "user_id" => $user_id,
                                "company_id" => $company_details->id
                            ));
                        }
                    }
                    else{

                        $user_exists_on_master = DB::table('users')->where("email", $email)->get()->first();

                        DB::table("user_accounts")->insert(array(
                            "user_id" => $user_exists_on_master->id,
                            "company_id" => $company_details->id
                        ));

                        $user_id = $user_exists_on_master->id;
                    }


                    setTenantConnection($company_details->database_name);

                    $user_exists = User::where("email", trim($email))->withTrashed()->first();

                    if(is_null($user_exists)){
                        $user_obj = new User();
                        $user_obj->id = $user_id;
                        $user_obj->name = $name;
                        $user_obj->email = trim($email);
                        $user_obj->phone_number = "0";
                        $user_obj->password = bcrypt(trim($name));
                        $user_obj->approval_limit = round( str_replace("EUR","",str_replace("UGX","",str_replace(",","", str_replace("KES","",$approval_limit)))));
                        $user_obj->landing_page = "Purchase Requests";
                        $user_obj->deleted_at = $archived == "TRUE"   ? Carbon::now() : null;

                        if(in_array("Approver", $roles_arr)){
                            $user_obj->approver = "yes";

                        }

                        $user_obj->save();




                        $company_details_obj = new employee_company();

                        $company_details_obj->parent_user_id = auth()->user()->id;
                        $company_details_obj->employee_id = $user_id;


                        $company_details_obj->save();

                        $roles_obj = new SessionController();

                        foreach ($roles_arr as $role){

                            $roles_arr_map = array(
                                "Companyadmin" => "company admin",
                                "Finance" => "Finance",
                                "Teammember" => "Team Member",
                                "Approver" => "Approver"
                            );

                            $user_role = new user_roles();

                            $user_role->user_id = $user_obj->id;
                            $user_role->role = $roles_arr_map[trim($role)];

                            $user_role->save();

                            $roles_obj->createUserRights($user_obj->id, $roles_arr_map[trim($role)]);
                        }

                    }
                    else{



                        $user_exists =  User::where("email", trim($email))->onlyTrashed()->first();

                        if(!is_null($user_exists)){

                            echo $email."<br/>";

                            $j++;

                            User::where("email", trim($email))->forceDelete();

                            DB::table("user_roles")->where("user_id", $user_exists->user_id)->delete();

                            $user_obj = new User();
                            $user_obj->id = $user_id;
                            $user_obj->name = $name;
                            $user_obj->email = trim($email);
                            $user_obj->phone_number = "0";
                            $user_obj->password = bcrypt(trim($name));
                            $user_obj->approval_limit = round( str_replace("EUR","",str_replace("UGX","",str_replace(",","", str_replace("KES","",$approval_limit)))));
                            $user_obj->landing_page = "Purchase Requests";
                            $user_obj->deleted_at = $archived == "TRUE"   ? Carbon::now() : null;

                            if(in_array("Approver", $roles_arr)){
                                $user_obj->approver = "yes";
                            }

                            $user_obj->save();


                            $company_details_obj = new employee_company();

                            $company_details_obj->parent_user_id = auth()->user()->id;
                            $company_details_obj->employee_id = $user_id;


                            $company_details_obj->save();

                            $roles_obj = new SessionController();

                            foreach ($roles_arr as $role){

                                $roles_arr_map = array(
                                    "Companyadmin" => "company admin",
                                    "Finance" => "Finance",
                                    "Teammember" => "Team Member",
                                    "Approver" => "Approver"
                                );

                                $user_role = new user_roles();

                                $user_role->user_id = $user_obj->id;
                                $user_role->role = $roles_arr_map[trim($role)];

                                $user_role->save();

                                $roles_obj->createUserRights($user_obj->id, $roles_arr_map[trim($role)]);
                            }




                        }
                    }





                }
                catch (\Exception $e){





                }

            }

            echo $j." <br/>";


            dd("Ok");



        }
        catch (\Exception $e){

            dd($e->getMessage());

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


