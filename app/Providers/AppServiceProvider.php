<?php

namespace App\Providers;

use App\company_details;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        view()->composer('layouts.header',function($view){

            $app_url = "";

            /*$company_settings = company_details::all();

            if(count($company_settings) > 0){

                if($company_settings[0]["company_name"] != 'null'){
                    $app_url = $company_settings[0]["company_name"];
                }
                else{
                    $app_url = "ProcInvent";
                }

            }
            else{
                $app_url = "ProcInvent";
            }*/


            $view->with(["app_url" => $app_url]);

        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
