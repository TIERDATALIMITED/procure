<?php

namespace App\Http\Controllers;

use App\purchase_order;
use App\purchase_order_current_approvers;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationsController extends Controller
{
    public function getUserNotifications()
    {

        //$user = User::find(auth()->user()->id);



        $user = User::find(auth()->user()->id);



        return response()->json($user->unreadNotifications);
    }

    public function markAsRead(Request $request)
    {
        try{
            //DB::table("notifications")->where("id", $request->notification_id)->update(["read_at" => Carbon::now()]);

            DB::table("notifications")->where("id", $request->notification_id)->update(array("read_at" => Carbon::now()->toDateTimeString()));

            //auth()->user()->unreadNotifications->markAsRead();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function harmonizeNotifications()
    {

        setAdminConnection();

        $companies = DB::table("company")->get();

        //$notification = DB::table("notifications")->whereJsonContains("data->po_id", $purchase_order->id)->where("notifiable_id", auth()->user()->id)->first();


        foreach ($companies as $company)
        {
            setTenantConnection($company->database_name);

            $notifications = DB::table("notifications")->whereNull("read_at")->get();

            foreach ($notifications as $notification){

                $decoded_po_id = json_decode($notification->data, true);

                $purchase_order_current_approvers = purchase_order_current_approvers::where(["po_id" => $decoded_po_id["po_id"]])->get();

                foreach ($purchase_order_current_approvers as $purchase_order_current_approver){
                    if($purchase_order_current_approver->approval_status == "approved" || $purchase_order_current_approver->approval_status == "rejected"){
                        DB::table("notifications")->where("id", $notification->id)->update(array("read_at" => Carbon::now()->toDateTimeString()));
                    }
                }

            }

        }
    }
}
