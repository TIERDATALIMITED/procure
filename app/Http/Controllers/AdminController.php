<?php

namespace App\Http\Controllers;

use App\online_pending_accounts;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{

    public function connectWifi(Request $request)
    {


        $mac = $request->mac;
        $ap =  $request->ap;


        $controllerUser = "c.makori";
        $password = "Hillside@2022";
        $siteId = "6gn7qp48";
        $duration = 300;
        $url = "https://105.27.226.150:8443";
        $version = "6.5.55";

        $client_obj = new Client($controllerUser,$password ,$url ,$siteId,$version );
        $set_debug_mode = $client_obj->set_debug(false);
        $loginResult = $client_obj->login();

        $auth_results = $client_obj->authorize_guest($mac, $duration, $up = null, $down = null, $MBytes = null, $ap);

        return response()->json(["status" =>$auth_results] );


    }


    public function updateCompanyLicenseExpiry(Request $request)
    {
        try{

            setAdminConnection();



            $accounts = DB::table("user_accounts")->where("company_id", $request->company_id)->get();


            foreach ($accounts as $account){

                DB::table("users")->where("id", $account->user_id)->update(array("expiry" => $request->expiry_date));

            }

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }
    public function index()
    {

        return view("admin.index");
    }

    public function createNewDemoAccountRequest(Request $request)
    {
        try{
            online_pending_accounts::create(
                array(
                    "name" => $request->name,
                    "email_address" => $request->email_address,
                    "phone_number" => $request->phone_number,
                    "company_name" => $request->company_name,
                    "company_size" => $request->company_size
                )
            );

            //send email

            $message = "You have a new request for demo - <br/> <b>Name:</b> ".$request->name." <br/> <b>Email: </b> ".$request->email_address." <br/> <b>Phone number: </b>".$request->phone_number." <br/> <b>Company name: </b>".$request->company_name."<br/> <b>Company size</b>".$request->company_size;

            sendEmail("e.jabez@centum.co.ke",$message, "REQUEST FOR DEMO - PROCURE.KE");
            //sendEmail("i.kagechu@tierdata.co.ke",$message, "REQUEST FOR DEMO - PROCURE.KE");
            //sendEmail("s.karechio@tierdata.co.ke",$message, "REQUEST FOR DEMO - PROCURE.KE");
            sendEmail("s.muiruri@tierdata.co.ke",$message, "REQUEST FOR DEMO - PROCURE.KE");
            sendEmail("info@jafaricredit.co.ke",$message, "REQUEST FOR DEMO - PROCURE.KE");


            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }
}
