<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        date_default_timezone_set('Africa/Nairobi');



        setAdminConnection();

        //get current tenant connection
        $db = DB::table("users")->where("email","=", auth()->user()->email)->first();


        $current_database = $db->current_database;

        setTenantConnection($current_database);

        return $next($request);
    }
}
