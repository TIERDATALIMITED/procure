<?php

namespace App\Http\Controllers;

use App\irf_requests;
use App\User;
use App\user_roles;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class HomeController extends Controller
{
    public function index()
    {



        $user = User::find(auth()->user()->id);

        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        if($user->landing_page == "Dashboard"){
            $purchase_order_obj = new PurchaseOrdersController();
            $pos = $purchase_order_obj->getPurchaseOrderArr();
            return view('index',compact('pos'));
        }
        else if(in_array("Supplier",$user_roles)){
            return redirect("/supplierPqs");
        }
        else{
            return redirect("/allPurchaseOrders");

        }

    }
}
