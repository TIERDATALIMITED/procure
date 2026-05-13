<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\company_details;

class Utils{

    public  static function getCompanyId($user_id){
        $company_details = company_details::where(["user_id" => $user_id])->get();

        return 1;
    }
}


?>