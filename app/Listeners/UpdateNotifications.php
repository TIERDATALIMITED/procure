<?php

namespace App\Listeners;

use App\Events\PoApproved;
use Carbon\Carbon;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;

class UpdateNotifications
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  PoApproved  $event
     * @return void
     */
    public function handle(PoApproved $event)
    {
        $purchase_order = $event->purchaseOrder;

        $notification = DB::table("notifications")->whereJsonContains("data->po_id", $purchase_order->id)->where("notifiable_id", auth()->user()->id)->first();

        if(!is_null($notification)){
            DB::table("notifications")->where("id", $notification->id)->update(array("read_at" => Carbon::now()->toDateTimeString()));
        }


    }
}
