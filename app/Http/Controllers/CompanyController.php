<?php

namespace App\Http\Controllers;

use App\accounts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    public function index()
    {

        $user = DB::table("users")->where("email", auth()->user()->email)->first();

        $company = DB::table("company")->where("database_name", $user->current_database)->first();

        $account =  accounts::find($company->account_id);

        $company_name = $account->company_name;


        return view("company_admin.companies", compact("company_name"));
    }

    public function getCompaniesByAccount()
    {
        $companies_arr = array();


        $user = DB::table("users")->where("email", auth()->user()->email)->first();

        $company_account = DB::table("company")->where("database_name", $user->current_database)->first();

        $companies = DB::table("company")->where("account_id", $company_account->account_id)->get();

        foreach ($companies as $company){

            $no_of_employees = DB::table("user_accounts")->where("company_id", $company->id)->groupBy("user_id")->count();

            array_push($companies_arr, array(
                "company_name" => $company->name,
                "no_of_employees" => $no_of_employees,
                "account_status" => $company->account_status,
                "id" => $company->id
            ));
        }

        return response()->json($companies_arr);
    }

    public function disableCompany(Request $request)
    {
        try{
            DB::table("company")->where("id", $request->id)->update(["account_status" => "inactive"]);

            return returnSuccessJson();
        }
        catch(\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function activateCompany(Request $request)
    {
        try{
            DB::table("company")->where("id", $request->id)->update(["account_status" => "active"]);

            return returnSuccessJson();
        }
        catch(\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }
}
