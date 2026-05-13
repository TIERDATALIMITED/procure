<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;

class SuperMiddleware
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


        setAdminConnection();

        $user = DB::table("users")->where("email","=", auth()->user()->email)->first();




        if(!is_null($user)){

            if($user->user_type == "company admin"){
                return $next($request);
            }
            else{
                abort(404);
            }
        }
        else{
            abort(404);
        }
    }
}
