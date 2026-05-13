<?php

namespace App\Http\Controllers;

use App\budget;
use App\budget_approvers;
use App\budget_settings;
use App\company;
use App\company_details;
use App\db_tests;
use App\department;
use App\department_budget;
use App\department_employees;
use App\employee_company;
use App\exchange_rates;
use App\Imports\EmployeeImport;
use App\inventory_requests;
use App\po_comments;
use App\po_comments_uploads;
use App\prq_submissions;
use App\purchase_order;
use App\purchase_order_current_approvers;
use App\purchase_order_files;
use App\purchase_order_items;
use App\purchase_order_settings;
use App\supplier_departments;
use App\suppliers;
use App\taxes;
use App\User;
use App\user_roles;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Excel;
use File;
use Illuminate\Support\Facades\Schema;

class DatamigrationController extends Controller
{
    public function createCompanies()
    {

        ini_set('max_execution_time', 30000);

        $headers = [
            'authentication_token' => '75CSz2y8zM5t3kdFynxK'
        ];


        $client = new \GuzzleHttp\Client();


        try{

            $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/companies',
                [
                    'headers' => $headers,
                ]);


            $companies = json_decode($response->getBody()->getContents(),true);


            setAdminConnection();

            $user_account = DB::table("user_accounts")->where("user_id", 58)->first();



            foreach ($companies as $company) {
                try {

                    if(!$company["is_locked"]){
                        setAdminConnection();

                        if (!is_null($user_account)){
                            $account_company_details = DB::table("company")->where("id", $user_account->company_id)->first();

                            if (!is_null($account_company_details) ){
                                $today = Carbon::now();

                                $database_name = "proc_" . strtolower(str_replace("-","",str_replace(" ", "_", $company["name"]))) . "_";
                                $database_name .= $today->format("Ymdhis");

                                DB::table('company')->insert(
                                    array(
                                        "id" => $company["id"],
                                        "database_name" => $database_name,
                                        "name" => $company["name"],
                                        "account_id" => $account_company_details->account_id
                                    )
                                );

                                $company_id = $company["id"];

                                DB::table('user_accounts')->insert(
                                    array(
                                        "user_id" => auth()->user()->id,
                                        "company_id" => $company_id
                                    )
                                );

                                DB::table("users")->where("email", "=", auth()->user()->email)->update(["current_database" => $database_name]);

                                $this->setupCompanyDatabase($database_name);

                                setTenantConnection($database_name);

                                $session_controller = new SessionController();
                                $session_controller->createPermissions();

                                $user_obj = new User();
                                $user_obj->id = auth()->user()->id;
                                $user_obj->name = auth()->user()->name;
                                $user_obj->email = auth()->user()->email;
                                $user_obj->phone_number = auth()->user()->phone_number;
                                $user_obj->password = bcrypt(trim(auth()->user()->name));
                                $user_obj->approver = "no";
                                $user_obj->approval_limit = 0;

                                $user_obj->save();

                                $user_role = new user_roles();

                                $user_role->user_id = auth()->user()->id;
                                $user_role->role = "company admin";

                                $user_role->save();

                                $company_details = new company_details();

                                $company_details->company_name = $company["name"];

                                $company_details->save();

                                $session_controller->createUserRights(auth()->user()->id, "company admin");


                            } else {
                                throw new \Exception("An error occurred. Pleas try again.");
                            }
                        } else {
                            throw new \Exception("User account does not exist");
                        }
                    }

                } catch (\Exception $e) {
                    return returnFailureJson($e->getMessage());
                }
            }

            //dd($response->getBody()->getContents());

        }
        catch (\GuzzleHttp\Exception\GuzzleException $e){
            dd($e->getMessage());

        }
    }


    public function updateFileURLS()
    {

        setTenantConnection("proc_uhuru_heights_limited_20200222052820");

        $po_files = purchase_order_files::all();

        $po_files_arr = array();

        foreach ($po_files as $po_file){

            //array_push($po_files_arr, str_replace("procure.ke","app.procure.ke", $po_file["po_file_type"]));
            $po_file_obj = purchase_order_files::find($po_file["id"]);
            $po_file_obj->po_file_type = str_replace("procure.ke","app.procure.ke", $po_file_obj->po_file_type);
            $po_file_obj->save();
        }

        return returnSuccessJson();
    }

    public function addAdminUser()
    {

        ini_set('max_execution_time', 30000);


        try{

            setAdminConnection();

            $companies = DB::table("company")->get();

           /* DB::table('users')->insert(
                array(
                    "id" => 17503,
                    "name" => "Collins Waswa",
                    "phone" => "N/A",
                    "email" => "c.waswa@centum.co.ke",
                    "password" => bcrypt("Collins Waswa"),
                    "enable_2fa" => "NO",
                    "current_database" => "proc_two_rivers_lifestyle_centre_20200222052653",
                    "sign_in_method" => "active directory",
                    "status" => "active",
                    "user_type" => "normal"
                )
            );*/


            foreach ($companies as $company) {
                try {

                    if($company->id != 4){
                        setTenantConnection($company->database_name);


                        DB::table("users")->insert(
                            array(
                                "id" => 5,
                                "name" => "Admin Tier Data",
                                "email" => "admin@tierdata.co.ke",
                                "phone_number" => "0",
                                "password" => bcrypt("Admin Tier Data"),
                                "approval_limit" => 0,
                                "landing_page" => "Purchase Requests",
                                "deleted_at" => null
                            )
                        );


                        $company_details_obj = new employee_company();

                        $company_details_obj->parent_user_id = auth()->user()->id;
                        $company_details_obj->employee_id = 5;

                        $company_details_obj->save();

                        $roles_obj = new SessionController();

                        $user_role = new user_roles();

                        $user_role->user_id = 5;
                        $user_role->role = "company admin";

                        $user_role->save();

                        $roles_obj->createUserRights(5, "company admin");
                    }




                } catch (\Exception $e) {

                    dd($e->getMessage());

                    return returnFailureJson($e->getMessage());
                }
            }

            //dd($response->getBody()->getContents());



        }
        catch (\Exception $e){
            dd($e->getMessage());

        }
    }

    public function setupCompanyDatabase($database_name)
    {

        //run database migration
        DB::statement("CREATE DATABASE ".$database_name);

        setTenantConnection($database_name);


        Artisan::call('migrate', array('--path' => 'database/migrations', '--force' => true));

        //Artisan::call('migrate', array('--path' => 'database/migrations', '--force' => false));
    }

    public function setupAdminMigration()
    {

        ini_set('max_execution_time', 30000);
        setAdminConnection();

        Artisan::call('migrate', array('--path' => 'database/migrations/2023_11_20_073324_add_licendes_user_table.php', '--force' => true));

        return returnSuccessJson();
    }

    public function logDBTests()
    {
        setAdminConnection();

        $logs = [
            [
                "date" => "2022-01-09",
                "responsible" => "Emmanuel Jabez",
                "database_backup" => "/home/home/centos/Database_Backup_2022_01_08_1802.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-02-07",
                "responsible" => "Emmanuel Jabez",
                "database_backup" => "/home/home/centos/Database_Backup_2022_02_07_0804.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-03-05",
                "responsible" => "Emmanuel Jabez",
                "database_backup" => "/home/home/centos/Database_Backup_2022_03_05_1302.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-04-06",
                "responsible" => "Emmanuel Jabez",
                "database_backup" => "/home/home/centos/Database_Backup_2022_04_06_1004.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-05-01",
                "responsible" => "Emmanuel Jabez",
                "database_backup" => "/home/home/centos/Database_Backup_2022_05_01_1403.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-06-02",
                "responsible" => "Emmanuel Jabez",
                "database_backup" => "/home/home/centos/Database_Backup_2022_06_01_1102.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-07-09",
                "responsible" => "Emmanuel Jabez",
                "database_backup" => "/home/home/centos/Database_Backup_2022_07_08_2002.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-08-04",
                "responsible" => "Adrean Kibe",
                "database_backup" => "/home/home/centos/Database_Backup_2022_08_04_1502.sql",
                "status" => "FAILED",
                "comments" => "ERROR 1064 (42000) at line 2842: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '
Fatal error: Maximum execution time of 600 seconds exceeded"
            ],
            [
                "date" => "2022-08-04",
                "responsible" => "Adrean Kibe",
                "database_backup" => "/home/home/centos/Database_Backup_2022_08_04_1502.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-09-05",
                "responsible" => "Adrean Kibe",
                "database_backup" => "/home/home/centos/Database_Backup_2022_09_05_1803.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-10-09",
                "responsible" => "Adrean Kibe",
                "database_backup" => "/home/home/centos/Database_Backup_2022_10_09_0800.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ],
            [
                "date" => "2022-11-11",
                "responsible" => "Adrean Kibe",
                "database_backup" => "/home/home/centos/Database_Backup_2022_11_10_2202.sql",
                "status" => "SUCCESS",
                "comments" => "WORKING"
            ]
        ];

        db_tests::insert($logs);

        return returnSuccessJson();
    }

    public function setupSingleMigration()
    {

            ini_set('max_execution_time', 30000);

                setTenantConnection("proc_be_energy_20210208082459");
                
                try{  
                    
                    Artisan::call('migrate', array('--path' => 'database/migrations/2024_11_14_101212_add_lpo_no_to_inventory_requests.php', '--force' => true));

                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_09_11_050856_create_alternate_approvers_table.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_09_06_051330_add_payment_method_to_sales_order.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_09_02_064918_add_payment_method_to_inventory_requests.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_06_13_124802_add_kebs_checked_to_sales_order_table.php', '--force' => true));

                    //Artisan::call('migrate', array('--path' => 'database/migrations/2024_06_05_133510_remove_customer_id_from_stock_transfers_and_add_station_id.php', '--force' => true));

                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_16_113407_add_stock_transfer_id_to_inventory_requests.php', '--force' => true)); 

                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_16_061809_add_new_approval_workflow.php', '--force' => true)); 

                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_16_043717_create_stock_transfers_table.php', '--force' => true)); 
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_16_043937_create_stock_transfer_items_table.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_16_044407_create_stock_transfer_approvers_table.php', '--force' => true)); 
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_16_044531_create_stock_transfer_comments_table.php', '--force' => true)); 
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_16_044614_create_stock_transfer_counts_table.php', '--force' => true));


                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_15_062906_add_pieces_to_inventory_items.php', '--force' => true)); 
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_15_044329_add_so_id_to_inventory_requests.php', '--force' => true));                
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_14_062517_add_unit_cost_to_sales_orders_items.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_09_131801_add_currency_to_inventory_stock_histories.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_09_091032_add_delivery_cost_to_sales_orders_table.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_02_090918_add_cost_to_inventory_item_histories.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_02_073255_create_sales_order_counts_table.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_05_02_064915_add_so_suffix_to_company_details_table.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2024_04_26_114755_add_warehouse_id_to_sales_orders_table.php', '--force' => true));


                    // Artisan::call('migrate', array('--path' => 'database/migrations/2023_02_28_125500_create_sales_orders_table.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2023_02_28_125514_create_sales_order_items_table.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2023_02_28_125522_create_sales_order_approvers_table.php', '--force' => true));
                    // Artisan::call('migrate', array('--path' => 'database/migrations/2023_02_28_130115_create_sales_order_comments_table.php', '--force' => true));
                }
                catch (\Exception $e){
                    info($e->getMessage());
                }

            /*setAdminConnection();

            $companies = DB::table("company")->get();

            foreach ($companies as $company){


            }*/

            return returnSuccessJson();
    }



    public function setupMultiMigration()
    {
        ini_set('max_execution_time', 30000);

        try {
            // Set admin connection to get the list of companies
            setAdminConnection();

            // Get all companies
            $companies = DB::table("company")->get();

            foreach ($companies as $company) {
                // Set tenant connection for each company
                setTenantConnection($company->database_name);

                try {
                    // Run the migration
                    Artisan::call('migrate', [
                        '--path' => 'database/migrations/2024_09_11_050856_create_alternate_approvers_table.php',
                        '--force' => true
                    ]);

                    // Uncomment and add more migrations as needed
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_09_06_051330_add_payment_method_to_sales_order.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_09_02_064918_add_payment_method_to_inventory_requests.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_06_13_124802_add_kebs_checked_to_sales_order_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_06_05_133510_remove_customer_id_from_stock_transfers_and_add_station_id.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_16_113407_add_stock_transfer_id_to_inventory_requests.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_16_061809_add_new_approval_workflow.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_16_043717_create_stock_transfers_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_16_043937_create_stock_transfer_items_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_16_044407_create_stock_transfer_approvers_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_16_044531_create_stock_transfer_comments_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_16_044614_create_stock_transfer_counts_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_15_062906_add_pieces_to_inventory_items.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_15_044329_add_so_id_to_inventory_requests.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_14_062517_add_unit_cost_to_sales_orders_items.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_09_131801_add_currency_to_inventory_stock_histories.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_09_091032_add_delivery_cost_to_sales_orders_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_02_090918_add_cost_to_inventory_item_histories.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_02_073255_create_sales_order_counts_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_05_02_064915_add_so_suffix_to_company_details_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2024_04_26_114755_add_warehouse_id_to_sales_orders_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2023_02_28_125500_create_sales_orders_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2023_02_28_125514_create_sales_order_items_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2023_02_28_125522_create_sales_order_approvers_table.php', '--force' => true]);
                    // Artisan::call('migrate', ['--path' => 'database/migrations/2023_02_28_130115_create_sales_order_comments_table.php', '--force' => true]);

                } catch (\Exception $e) {
                    info("Migration failed for database: " . $company->database_name . " with error: " . $e->getMessage());
                }
            }

            return returnSuccessJson();
        } catch (\Exception $e) {
            info($e->getMessage());
            return returnFailureJson($e->getMessage());
        }
    }

    public function deleteMigrations()
    {

        ini_set('max_execution_time', 30000);
        setAdminConnection();

        $companies = DB::table("company")->get();

        foreach ($companies as $company){
            setTenantConnection($company->database_name);

            DB::table("migrations")->where("migration","2021_02_05_070505_create_approval_workflow_approver_departments_table")->delete();

            //Schema::drop('approval_workflow_approver_departments');
            //Schema::drop('schedule_days');
            //Schema::drop('schedule_dates');

        }

        return returnSuccessJson();

    }

    public function alterTables()
    {
        ini_set('max_execution_time', 30000);

        setAdminConnection();


         $companies = DB::table("company")->get();

         foreach ($companies as $company){

             try{
                 setTenantConnection($company->database_name);

                 DB::statement("ALTER TABLE `inventory_stock_histories` ADD `comments` VARCHAR(200)  NULL DEFAULT NULL AFTER `num_of_items_added`;");


                 //DB::statement("ALTER TABLE `inventory_skuses` ADD `product_code` VARCHAR(200)  NULL DEFAULT NULL AFTER `qty`;");

             }
             catch (\Exception $e){

                 //dd($e->getMessage());
                 continue;
             }

         }

         return returnSuccessJson();
    }



    public function addKeywords()
    {
        ini_set('max_execution_time', 300000000);

        setAdminConnection();

        $companies = DB::table("company")->get();

        foreach ($companies as $company){

            setTenantConnection($company->database_name);

            $purchase_orders = purchase_order::whereBetween("submitted_on",["2022-11-20","2023-02-07"])->get();

            foreach ($purchase_orders as $purchase_order){

                $budget_str = "";

                $supplier = suppliers::find($purchase_order->supplier_id);
                $creator = User::find($purchase_order->user_id);

                $po_items = purchase_order_items::where("po_id", $purchase_order->id)->get();

                foreach ($po_items as $po_item){
                    $budget = budget::find($po_item["budget_id"]);

                    if(!is_null($budget)){
                        $budget_str = $budget_str ." ".$budget->budget_name;
                    }
                }

                $supplier_name = is_null($supplier) ? "" :$supplier->supplier_name;
                $creator_name = is_null($creator) ? "" : $creator->name;
                $po_number = is_null($purchase_order->po_number) ? "": $purchase_order->po_number;

                $keywords = $budget_str." ". $supplier_name." ".$creator_name." ". $po_number;


                $purchase_order_obj = purchase_order::find($purchase_order->id);
                $purchase_order_obj->po_keywords = $keywords;
                $purchase_order_obj->save();
            }

        }

        return returnSuccessJson();
    }

    public function updateUserDetails()
    {
        setAdminConnection();

        $companies = DB::table("company")->get();

        foreach ($companies as $company) {

            setTenantConnection($company->database_name);

            DB::table("users")->where("id", 12771)->update(array(
                "email" => "s.karechio@tierdata.co.ke"
            ));
        }

    }


    public function importData(Request $request)
    {

        ini_set('max_execution_time', 300000);

        try{
            if($request->hasFile('document_file')){


                $image = $request->file('document_file');

                $photoName = uniqid().'.'.$image->getClientOriginalExtension();


                $destinationPath =  storage_path('/app');

                $image->move($destinationPath, $photoName);


                $extension = File::extension($request->document_file->getClientOriginalName());


                if ($extension == "xlsx" || $extension == "xls" || $extension == "csv"){

                    $path = $request->document_file->getClientOriginalName();

                    //return returnFailureJson($photoName);


                    Excel::import(new EmployeeImport(), $photoName);




                    return returnSuccessJson();


                }
                else {
                    throw new \Exception("Wrong file extension. Please use an excel file");

                }
            }
            else{

                throw new \Exception("An error occurred. Please try again");

            }
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function importDataPage()
    {
        return view("import_data");
    }

    public function deletePurchaseOrders()
    {
        ini_set('max_execution_time', 30000000);

        setAdminConnection();

        $companies = DB::table("company")->get();

        foreach ($companies as $company){

            setTenantConnection($company->database_name);

            DB::statement("SET FOREIGN_KEY_CHECKS = 0");

            purchase_order_items::truncate();
            purchase_order::truncate();
            po_comments_uploads::truncate();
            po_comments::truncate();
            purchase_order_files::truncate();
            purchase_order_current_approvers::truncate();

            DB::statement("SET FOREIGN_KEY_CHECKS = 1");

        }

        return returnSuccessJson();

    }

    public function deleteUserFromSystem()
    {
        ini_set('max_execution_time', 30000000);

        setAdminConnection();

        $companies = DB::table("company")->get();

        $users = DB::table("users")->get();

        foreach ($users as $user)
        {
            if(!in_array($user->id, array(5, 60, 62))){
                DB::table("users")->where("id", $user->id)->delete();
                DB::table("user_accounts")->where("user_id", $user->id)->delete();
            }
        }

        DB::statement("SET FOREIGN_KEY_CHECKS=0");

        foreach ($companies as $company){
            if($company->id != 4){
                setTenantConnection($company->database_name);

                DB::table("employee_departments")->delete();
                DB::table("users")->delete();

                DB::table("user_roles")->delete();
            }

        }

        DB::statement("SET FOREIGN_KEY_CHECKS=1");

        return returnSuccessJson();
    }


    public function deleteSingleUserFromSystem()
    {
        ini_set('max_execution_time', 30000000);

        setAdminConnection();

        $companies = DB::table("company")->get();

        DB::table("users")->where("id", 17503)->delete();
        DB::table("user_accounts")->where("user_id", 17503)->delete();

        DB::statement("SET FOREIGN_KEY_CHECKS=0");

        foreach ($companies as $company){
            if($company->id != 4){
                setTenantConnection($company->database_name);

                DB::table("employee_departments")->where("user_id", 17503)->delete();
                DB::table("users")->where("id", 17503)->delete();

                DB::table("user_roles")->where("user_id", 17503)->delete();
            }

        }

        DB::statement("SET FOREIGN_KEY_CHECKS=1");

        return returnSuccessJson();
    }


    public function deleteBudgets()
    {
        ini_set('max_execution_time', 30000000);

        setAdminConnection();

        $companies = DB::table("company")->get();



        foreach ($companies as $company){

            setTenantConnection($company->database_name);

            DB::statement("SET FOREIGN_KEY_CHECKS = 0");

            budget::truncate();


            DB::statement("SET FOREIGN_KEY_CHECKS = 1");

        }

        return returnSuccessJson();

    }


    public function getPurchaseOrders()
    {

        ini_set('max_execution_time', 30000000);

        setAdminConnection();

        $companies = DB::table("company")->get();


        $client = new \GuzzleHttp\Client();


        foreach ($companies as $company){

            echo "Company id: ".$company->id." <br/>";

            if(!in_array($company->id,array(7539, 4, 8189))){
                $headers = [
                    'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                    'app_company_id' => $company->id
                ];


                try{

                    setTenantConnection($company->database_name);

                    $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/purchase_orders?page=1',
                        [
                            'headers' => $headers,
                        ]);


                    $pos = json_decode($response->getBody()->getContents(),true);


                    $total_pages = $pos["meta"]["total_pages"];

                    for($i = 15; $i <= $total_pages; $i++){
                        echo "PageNo ". $i ."<br/>";
                        $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/purchase_orders?page='.$i,
                            [
                                'headers' => $headers,
                            ]);

                        $purchase_orders = json_decode($response->getBody()->getContents(),true);


                        foreach ($purchase_orders["purchase_orders"] as $purchase_order){

                            echo "Purchase # ". $purchase_order["id"] ."<br/>";


                            $po_exists = purchase_order::find($purchase_order["id"]);

                            if(is_null($po_exists)){
                                $response_po_details = $client->request('GET', 'https://app.procurementexpress.com/api/v1/purchase_orders/'.$purchase_order["id"],
                                    [
                                        'headers' => $headers,
                                    ]);

                                $po_details = json_decode($response_po_details->getBody()->getContents(),true);



                                $selected_items = $po_details["purchase_order_items"];
                                $supplier = $po_details["supplier_id"];
                                $notes = $po_details["notes"];

                                $currency = $po_details["currency_id"];
                                $po_files = $po_details["uploads"];

                                $exchange_rate = exchange_rates::find($currency);


                                //save on purchase order details


                                DB::beginTransaction();



                                $payment_status  = "not paid";

                                if( $po_details["status"] == "paid"){
                                    $status = "approved";
                                    $payment_status = "paid";
                                }
                                else{
                                    $status = $po_details["status"];
                                }





                                $purchase_order_obj = new purchase_order();
                                $purchase_order_obj->id = $purchase_order["id"];
                                $purchase_order_obj->supplier_id = $supplier;
                                $purchase_order_obj->submitted_on = Carbon::createFromTimestamp($po_details["created_at"])->format("Y-m-d");
                                $purchase_order_obj->po_number = $purchase_order["approval_key"];
                                $purchase_order_obj->status = $status;
                                $purchase_order_obj->delivery_status = $po_details["delivery_status"];
                                $purchase_order_obj->payment_status = $payment_status;
                                $purchase_order_obj->user_id = $po_details["creator_id"];
                                $purchase_order_obj->currency = $exchange_rate->code;
                                $purchase_order_obj->conversion_rate = $po_details["conversion_rate"];
                                $purchase_order_obj->notes = $notes;
                                $purchase_order_obj->created_at = Carbon::createFromTimestamp($po_details["created_at"])->toDateTimeString();

                                $purchase_order_obj->save();


                                $purchase_order_id = $purchase_order["id"];

                                foreach ($po_details["purchase_order_comments"] as $comment){
                                    $po_comments_obj = new po_comments();
                                    $po_comments_obj->po_id =  $purchase_order_id;
                                    $po_comments_obj->po_comment = $comment["comment"];
                                    $po_comments_obj->user_id = $comment["creator_id"];
                                    $po_comments_obj->created_at = Carbon::createFromTimestamp($comment["created_at"])->format("Y-m-d");
                                    $po_comments_obj->save();

                                    $comment_uploads = $comment["uploads"];

                                    foreach ($comment_uploads as $comment_upload){

                                        $po_comment_upload_obj = new po_comments_uploads();

                                        $po_comment_upload_obj->po_comment_id = $po_comments_obj->id;
                                        $po_comment_upload_obj->file_name = $comment_upload["file_file_name"];
                                        $po_comment_upload_obj->url = $comment_upload["url"];
                                        $po_comment_upload_obj->file_content_type = $comment_upload["file_content_type"];


                                        $po_comment_upload_obj->save();
                                    }
                                }



                                foreach ($selected_items as $selected_item){

                                    $purchase_order_items_obj = new purchase_order_items();

                                    $purchase_order_items_obj->item_name = $selected_item["description"];
                                    $purchase_order_items_obj->unit_price = $selected_item["unit_price"];
                                    $purchase_order_items_obj->qty = $selected_item["quantity"];
                                    $purchase_order_items_obj->po_id = $purchase_order_id;
                                    $purchase_order_items_obj->user_id = $po_details["creator_id"];
                                    $purchase_order_items_obj->budget_id = $selected_item["budget_id"];
                                    $purchase_order_items_obj->tax_id = $selected_item["tax_rate"]["id"];

                                    $purchase_order_items_obj->save();

                                }



                                if(count($po_files) > 0){
                                    foreach ($po_files as $po_file){
                                        $po_file_obj = new purchase_order_files();
                                        $po_file_obj->po_id = $purchase_order_id;
                                        $po_file_obj->po_file_type = $po_file["file_content_type"];
                                        $po_file_obj->file_name = $po_file["file_file_name"];
                                        $po_file_obj->po_file_type = $po_file["url"];
                                        $po_file_obj->user_id = $po_details["creator_id"];
                                        $po_file_obj->save();
                                    }
                                }





                                foreach ($po_details["approver_requests"] as $approver){

                                    $po_current_approvers_obj = new purchase_order_current_approvers();

                                    $po_current_approvers_obj->user_id = $approver["approver_id"];

                                    $po_current_approvers_obj->po_id = $purchase_order_id;

                                    $po_current_approvers_obj->approval_status = $approver["status"];

                                    $po_current_approvers_obj->save();

                                }


                                DB::commit();
                            }






                        }

                    }



                    //dd($response->getBody()->getContents());

                }
                catch (\GuzzleHttp\Exception\GuzzleException $e){
                    dd($e->getMessage());

                }
            }


        }

    }


    public function markAsCompleted(Request $request)
    {

        try{
            setAdminConnection();

            DB::table("company")->where("id", $request->company_id)->update(array("status" => "complete"));

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getTotalPages(Request $request)
    {

        try{
            $company_id = $request->company_id;

            $headers = [
                'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                'app_company_id' => $company_id
            ];

            $client = new \GuzzleHttp\Client();

            $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/purchase_orders?page=1',
                [
                    'headers' => $headers,
                ]);

            $purchase_orders = json_decode($response->getBody()->getContents(),true);

            $total_pages = $purchase_orders["meta"]["total_pages"];

            return response()->json(array("statusCode" => 200, "pages" => $total_pages));
        }
        catch (\GuzzleHttp\Exception\GuzzleException $e){
            return response()->json(array("statusCode" => 300, "message" => $e->getMessage()));
        }


    }

    public function runAutomatedMigration(Request $request)
    {
        try{

            $company_id = $request->company_id;
            $current_page = $request->current_page;


            setAdminConnection();

            //$migrated_companies = array_flatten(array_pluck(DB::table("migrated_companies")->get()->toArray(), "company_id"));

            $company = DB::table("company")->where("id" , $company_id)->first();


                $headers = [
                    'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                    'app_company_id' => $company_id
                ];


                try{

                    $client = new \GuzzleHttp\Client();

                    setTenantConnection($company->database_name);

                    for($i = 1; $i <= 5; $i++){
                        $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/purchase_orders?page='.$current_page,
                            [
                                'headers' => $headers,
                            ]);

                        $purchase_orders = json_decode($response->getBody()->getContents(),true);

                        $total_pages = $purchase_orders["meta"]["total_pages"];

                        if($current_page <= $total_pages ){
                            foreach ($purchase_orders["purchase_orders"] as $purchase_order){

                                //echo "Purchase # ". $purchase_order["id"] ."<br/>";


                                $po_exists = purchase_order::find($purchase_order["id"]);



                                if(is_null($po_exists)){
                                    $response_po_details = $client->request('GET', 'https://app.procurementexpress.com/api/v1/purchase_orders/'.$purchase_order["id"],
                                        [
                                            'headers' => $headers,
                                        ]);

                                    $po_details = json_decode($response_po_details->getBody()->getContents(),true);



                                    $selected_items = $po_details["purchase_order_items"];
                                    $supplier = $po_details["supplier_id"];
                                    $notes = $po_details["notes"];

                                    $currency = $po_details["currency_id"];
                                    $po_files = $po_details["uploads"];

                                    $exchange_rate = exchange_rates::find($currency);

                                    if(!is_null($exchange_rate)){



                                        DB::beginTransaction();

                                        //save on purchase order details


                                        $payment_status  = "not paid";

                                        if( $po_details["status"] == "paid"){
                                            $status = "approved";
                                            $payment_status = "paid";
                                        }
                                        else{
                                            $status = $po_details["status"];
                                        }

                                        $purchase_order_obj = new purchase_order();
                                        $purchase_order_obj->id = $purchase_order["id"];
                                        $purchase_order_obj->supplier_id = $supplier;
                                        $purchase_order_obj->submitted_on = Carbon::createFromTimestamp($po_details["created_at"])->format("Y-m-d");
                                        $purchase_order_obj->po_number = $purchase_order["approval_key"];
                                        $purchase_order_obj->status = $status;
                                        $purchase_order_obj->delivery_status = $po_details["delivery_status"];
                                        $purchase_order_obj->payment_status = $payment_status;
                                        $purchase_order_obj->user_id = $po_details["creator_id"];
                                        $purchase_order_obj->currency = $exchange_rate->code;
                                        $purchase_order_obj->conversion_rate = $po_details["conversion_rate"];
                                        $purchase_order_obj->notes = $notes;
                                        $purchase_order_obj->created_at = Carbon::createFromTimestamp($po_details["created_at"])->toDateTimeString();

                                        $purchase_order_obj->save();


                                        $purchase_order_id = $purchase_order["id"];

                                        foreach ($po_details["purchase_order_comments"] as $comment){
                                            $po_comments_obj = new po_comments();
                                            $po_comments_obj->po_id =  $purchase_order_id;
                                            $po_comments_obj->po_comment = $comment["comment"];
                                            $po_comments_obj->user_id = $comment["creator_id"];
                                            $purchase_order_obj->created_at = Carbon::createFromTimestamp($comment["created_at"])->toDateTimeString();
                                            $po_comments_obj->save();

                                            $comment_uploads = $comment["uploads"];

                                            foreach ($comment_uploads as $comment_upload){

                                                $po_comment_upload_obj = new po_comments_uploads();

                                                $po_comment_upload_obj->po_comment_id = $po_comments_obj->id;
                                                $po_comment_upload_obj->file_name = $comment_upload["file_file_name"];
                                                $po_comment_upload_obj->url = $comment_upload["url"];
                                                $po_comment_upload_obj->file_content_type = $comment_upload["file_content_type"];

                                                $po_comment_upload_obj->save();
                                            }
                                        }

                                        foreach ($selected_items as $selected_item){

                                            $purchase_order_items_obj = new purchase_order_items();

                                            $purchase_order_items_obj->item_name = $selected_item["description"];
                                            $purchase_order_items_obj->unit_price = $selected_item["unit_price"];
                                            $purchase_order_items_obj->qty = $selected_item["quantity"];
                                            $purchase_order_items_obj->po_id = $purchase_order_id;
                                            $purchase_order_items_obj->user_id = $po_details["creator_id"];
                                            $purchase_order_items_obj->budget_id = $selected_item["budget_id"];
                                            $purchase_order_items_obj->tax_id = $selected_item["tax_rate"]["id"];

                                            $purchase_order_items_obj->save();

                                        }

                                        if(count($po_files) > 0){
                                            foreach ($po_files as $po_file){
                                                $po_file_obj = new purchase_order_files();
                                                $po_file_obj->po_id = $purchase_order_id;
                                                $po_file_obj->po_file_type = $po_file["file_content_type"];
                                                $po_file_obj->file_name = $po_file["file_file_name"];
                                                $po_file_obj->po_file_type = $po_file["url"];
                                                $po_file_obj->user_id = $po_details["creator_id"];
                                                $po_file_obj->save();
                                            }
                                        }

                                        foreach ($po_details["approver_requests"] as $approver){

                                            $po_current_approvers_obj = new purchase_order_current_approvers();

                                            $po_current_approvers_obj->user_id = $approver["approver_id"];

                                            $po_current_approvers_obj->po_id = $purchase_order_id;

                                            $po_current_approvers_obj->approval_status = $approver["status"];

                                            $po_current_approvers_obj->save();

                                        }


                                        DB::commit();
                                    }
                                    else{
                                        throw new \Exception("Exchange rate not available");
                                    }

                                }
                                else {
                                    if ($po_exists->status != $purchase_order["status"]) {
                                        purchase_order::where("id", $purchase_order["id"])->forceDelete();

                                        po_comments::where("po_id", $purchase_order["id"])->forceDelete();

                                        purchase_order_items::where("po_id", $purchase_order["id"])->forceDelete();

                                        purchase_order_files::where("po_id", $purchase_order["id"])->forceDelete();

                                        purchase_order_current_approvers::where("po_id", $purchase_order["id"])->forceDelete();

                                        $response_po_details = $client->request('GET', 'https://app.procurementexpress.com/api/v1/purchase_orders/' . $purchase_order["id"],
                                            [
                                                'headers' => $headers,
                                            ]);

                                        $po_details = json_decode($response_po_details->getBody()->getContents(), true);


                                        $selected_items = $po_details["purchase_order_items"];
                                        $supplier = $po_details["supplier_id"];
                                        $notes = $po_details["notes"];

                                        $currency = $po_details["currency_id"];
                                        $po_files = $po_details["uploads"];

                                        $exchange_rate = exchange_rates::find($currency);

                                        if (!is_null($exchange_rate)) {
                                            DB::beginTransaction();

                                            //save on purchase order details


                                            $payment_status = "not paid";

                                            if ($po_details["status"] == "paid") {
                                                $status = "approved";
                                                $payment_status = "paid";
                                            } else {
                                                $status = $po_details["status"];
                                            }

                                            $purchase_order_obj = new purchase_order();
                                            $purchase_order_obj->id = $purchase_order["id"];
                                            $purchase_order_obj->supplier_id = $supplier;
                                            $purchase_order_obj->submitted_on = Carbon::createFromTimestamp($po_details["created_at"])->format("Y-m-d");
                                            $purchase_order_obj->po_number = $purchase_order["approval_key"];
                                            $purchase_order_obj->status = $status;
                                            $purchase_order_obj->delivery_status = $po_details["delivery_status"];
                                            $purchase_order_obj->payment_status = $payment_status;
                                            $purchase_order_obj->user_id = $po_details["creator_id"];
                                            $purchase_order_obj->currency = $exchange_rate->code;
                                            $purchase_order_obj->conversion_rate = $po_details["conversion_rate"];
                                            $purchase_order_obj->notes = $notes;
                                            $purchase_order_obj->created_at = Carbon::createFromTimestamp($po_details["created_at"])->toDateTimeString();

                                            $purchase_order_obj->save();


                                            $purchase_order_id = $purchase_order["id"];

                                            foreach ($po_details["purchase_order_comments"] as $comment) {
                                                $po_comments_obj = new po_comments();
                                                $po_comments_obj->po_id = $purchase_order_id;
                                                $po_comments_obj->po_comment = $comment["comment"];
                                                $po_comments_obj->user_id = $comment["creator_id"];
                                                $purchase_order_obj->created_at = Carbon::createFromTimestamp($comment["created_at"])->toDateTimeString();
                                                $po_comments_obj->save();

                                                $comment_uploads = $comment["uploads"];

                                                foreach ($comment_uploads as $comment_upload) {

                                                    $po_comment_upload_obj = new po_comments_uploads();

                                                    $po_comment_upload_obj->po_comment_id = $po_comments_obj->id;
                                                    $po_comment_upload_obj->file_name = $comment_upload["file_file_name"];
                                                    $po_comment_upload_obj->url = $comment_upload["url"];
                                                    $po_comment_upload_obj->file_content_type = $comment_upload["file_content_type"];

                                                    $po_comment_upload_obj->save();
                                                }
                                            }

                                            foreach ($selected_items as $selected_item) {

                                                $purchase_order_items_obj = new purchase_order_items();

                                                $purchase_order_items_obj->item_name = $selected_item["description"];
                                                $purchase_order_items_obj->unit_price = $selected_item["unit_price"];
                                                $purchase_order_items_obj->qty = $selected_item["quantity"];
                                                $purchase_order_items_obj->po_id = $purchase_order_id;
                                                $purchase_order_items_obj->user_id = $po_details["creator_id"];
                                                $purchase_order_items_obj->budget_id = $selected_item["budget_id"];
                                                $purchase_order_items_obj->tax_id = $selected_item["tax_rate"]["id"];

                                                $purchase_order_items_obj->save();

                                            }

                                            if (count($po_files) > 0) {
                                                foreach ($po_files as $po_file) {
                                                    $po_file_obj = new purchase_order_files();
                                                    $po_file_obj->po_id = $purchase_order_id;
                                                    $po_file_obj->po_file_type = $po_file["file_content_type"];
                                                    $po_file_obj->file_name = $po_file["file_file_name"];
                                                    $po_file_obj->po_file_type = $po_file["url"];
                                                    $po_file_obj->user_id = $po_details["creator_id"];
                                                    $po_file_obj->save();
                                                }
                                            }

                                            foreach ($po_details["approver_requests"] as $approver) {

                                                $po_current_approvers_obj = new purchase_order_current_approvers();

                                                $po_current_approvers_obj->user_id = $approver["approver_id"];

                                                $po_current_approvers_obj->po_id = $purchase_order_id;

                                                $po_current_approvers_obj->approval_status = $approver["status"];

                                                $po_current_approvers_obj->save();

                                            }


                                            DB::commit();

                                        }
                                    }
                                }

                            }
                        }
                        else{
                            throw new \Exception("Page number exceeded");
                        }

                        $current_page = $current_page + 1;


                    }

                    return  response()->json(array("statusCode" => 200, "current_page" => $current_page));

                }
                catch (\GuzzleHttp\Exception\GuzzleException $e){
                   return response()->json(array("statusCode" => 300, "message" => $e->getMessage()));
                }


        }
        catch (\Exception $e){
            return response()->json(array("statusCode" => 300, "message" => $e->getMessage()));
        }
    }

    public function createUser(Request $request)
    {
        try{

            setAdminConnection();

            $employee_exists = DB::table("procurement_users")->where("email", $request->email)->count();

            if(count($employee_exists) < 1){
                DB::table("procurement_users")->insert(array(
                    "email" => $request->email,
                    "first_name" => $request->First_name,
                    "last_name" => $request->Last_name,
                    "phone_number" => $request->Phone_number,
                    "approval_limit" => $request->Approval_Limit,
                    "roles" => $request->Roles,
                    "department" => $request->Department
                ));
            }


            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getCompanyCurrencies()
    {

        ini_set('max_execution_time', 30000);
        setAdminConnection();

        $companies = DB::table("company")->get();


        $client = new \GuzzleHttp\Client();


        foreach ($companies as $company){

            if($company->id != 4){
                setTenantConnection($company->database_name);

                $headers = [
                    'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                    'app_company_id' => $company->id
                ];

                $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/currencies',
                    [
                        'headers' => $headers,
                    ]);


                $currencies = json_decode($response->getBody()->getContents(),true);

                if(!empty($currencies)){
                    foreach ($currencies as $currency){
                        $exhange_rate = new exchange_rates();
                        $exhange_rate->id = $currency["id"];
                        $exhange_rate->name = $currency["name"];
                        $exhange_rate->symbol = $currency["symbol"];
                        $exhange_rate->code = $currency["iso_code"];
                        $exhange_rate->exchange_rate = 1;

                        $exhange_rate->save();


                    }
                }
            }



        }

        return returnSuccessJson();


    }

    public function createDepartments()
    {

        ini_set('max_execution_time', 30000);
        setAdminConnection();

        $companies = DB::table("company")->get();


        $client = new \GuzzleHttp\Client();

        foreach ($companies as $company) {

            if ($company->id != 4) {
                setTenantConnection($company->database_name);

                $headers = [
                    'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                    'app_company_id' => $company->id
                ];

                $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/departments',
                    [
                        'headers' => $headers,
                    ]);

                $departments = json_decode($response->getBody()->getContents(),true);

                foreach ($departments as $department){
                    try{
                        DB::beginTransaction();

                        $department_name = $department["name"];
                        $dept_code = $department["name"];
                        $email_address = $department["email"];
                        $archived = $department["archived"];


                        //check if department already exists

                        $department_exists = department::where(["department_name" => strtoupper(trim($department_name))])->get()->count();

                        //create a new department

                        if($department_exists < 1){
                            $department_obj = new department();

                            $department_obj->id = $department["id"];
                            $department_obj->department_name = strtoupper(trim($department_name));
                            $department_obj->dept_code = $dept_code;
                            $department_obj->email_address = strtoupper(trim($email_address));
                            $department_obj->user_id = auth()->user()->id;

                            if($archived){
                                $department_obj->deleted_at = Carbon::now();
                            }

                            $department_obj->save();

                        }

                        DB::commit();


                    }
                    catch (\Exception $e){

                        DB::rollBack();

                        return response()->json(array("status_code" => 300,"message" => $e->getMessage()));
                    }
                }


            }

        }

        return returnSuccessJson();



    }

    public function createSuppliers()
    {

        ini_set('max_execution_time', 30000);
        setAdminConnection();

        $companies = DB::table("company")->get();


        $client = new \GuzzleHttp\Client();

        try{
            foreach ($companies as $company) {



                if ($company->id != 4) {
                    setTenantConnection($company->database_name);

                    $headers = [
                        'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                        'app_company_id' => $company->id,
                        'archived' => true
                    ];

                    $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/suppliers',
                        [
                            'headers' => $headers,
                        ]);

                    $suppliers = json_decode($response->getBody()->getContents(), true);

                    dd($suppliers);



                    foreach ($suppliers as $supplier){



                        //$departments = $supplier["department_ids"];

                        try{

                            //check if supplier does exist
                           /* $supplier_detail = suppliers::find($supplier["id"]);

                            if(!is_null($supplier_detail)){
                                if((bool)$supplier["archived"]){

                                    $supplier_detail->deleted_at = Carbon::now();
                                    $supplier_detail->save();

                                }
                            }*/

                            $suppliers_exists = suppliers::where(["supplier_name" => trim($supplier["name"])])->get()->count();



                            if($suppliers_exists < 1){

                                DB::beginTransaction();

                                $supplier_obj = new suppliers();
                                $supplier_obj->id = $supplier["id"];
                                $supplier_obj->supplier_name = $supplier["name"];
                                $supplier_obj->email_address = $supplier["email"];
                                $supplier_obj->phone_number = $supplier["phone_number"];
                                $supplier_obj->kra_pin = $supplier["tax_number"];
                                $supplier_obj->payment_details = $supplier["payment_details"];
                                $supplier_obj->user_id = auth()->user()->id;

                                $supplier_obj->save();

                                foreach ($supplier["department_ids"] as $department){

                                    $supplier_department_obj = new supplier_departments();

                                    $supplier_department_obj->supplier_id = $supplier["id"];
                                    $supplier_department_obj->department_id = $department;

                                    $supplier_department_obj->save();

                                }

                                DB::commit();


                            }

                        }
                        catch (\Exception $e){

                            //DB::rollback();

                            dd($e);



                        }
                    }
                }
            }
        }
        catch (\Exception $e){

            dd($e);
        }



        //return returnSuccessJson();
    }

    public function createBudgets()
    {

        ini_set('max_execution_time', 30000);
        setAdminConnection();

        $companies = DB::table("company")->get();


        $client = new \GuzzleHttp\Client();


            foreach ($companies as $company) {



                if ($company->id != 4) {
                    setTenantConnection($company->database_name);

                    $headers = [
                        'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                        'app_company_id' => $company->id
                    ];

                    $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/budgets',
                        [
                            'headers' => $headers,
                        ]);

                    $budgets = json_decode($response->getBody()->getContents(), true);

                    foreach ($budgets as $budget){
                        $budget_name = $budget["name"];
                        $budget_allocation = $budget["amount"];
                        $start_date = $budget["start_date"];
                        $end_date = $budget["end_date"];
                        $departments = $budget["department_ids"];
                        $cost_code = $budget["cost_code"];
                        $approvers = $budget["approver_ids"];
                        $archived = $budget["archived"];


                        try{


                            DB::beginTransaction();
                            //check if budget exists
                            //$department_exists = budget::where(["budget_name" => strtoupper(trim($budget_name))])->get()->count();


                                $budget_obj = new budget();
                                $budget_obj->id = $budget["id"];
                                $budget_obj->budget_name = $budget_name;
                                $budget_obj->allocation = $budget_allocation;
                                $budget_obj->start_date = $start_date;
                                $budget_obj->end_date = $end_date;
                                $budget_obj->user_id = auth()->user()->id;
                                $budget_obj->cost_code = $cost_code;
                                $budget_obj->budget_overrun = true;
                                $budget_obj->departmental_budget = count($departments) > 0  ? "yes" : "no";

                                if($archived){
                                    $budget_obj->deleted_at = Carbon::now();
                                }

                                $budget_obj->save();





                                if(count($departments) > 0 ){
                                    foreach ($departments as $department){
                                        department_budget::create(array(
                                            "department_id" => $department,
                                            "budget_id" => $budget["id"],
                                            "user_id" => auth()->user()->id
                                        ));
                                    }
                                }

                                if(count($approvers)  > 0 ){
                                    foreach ($approvers as $approver){
                                        budget_approvers::create(array(
                                            "approver_id" => $approver,
                                            "budget_id" => $budget["id"],
                                            "user_id" => auth()->user()->id
                                        ));
                                    }
                                }





                            DB::commit();


                        }
                        catch (\Exception $e){

                            DB::rollBack();

                            dd($e);

                        }
                    }
                }
            }

            return returnSuccessJson();


    }

    public function createTaxRate()
    {

        ini_set('max_execution_time', 30000);
        setAdminConnection();

        $companies = DB::table("company")->get();


        $client = new \GuzzleHttp\Client();


        foreach ($companies as $company) {


            if ($company->id != 4) {
                setTenantConnection($company->database_name);

                $headers = [
                    'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                    'app_company_id' => $company->id
                ];

                $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/tax_rates',
                    [
                        'headers' => $headers,
                    ]);

                $tax_rates = json_decode($response->getBody()->getContents(), true);

                foreach ($tax_rates as $tax_rate){
                    $tax_name = $tax_rate["name"];
                    $tax_val = $tax_rate["value"];

                    //check if exists

                    $tax_count = taxes::where(["name" => $tax_name, "value" => $tax_val])->get()->count();


                    if($tax_count < 1){
                        $tax_obj = new taxes();

                        $tax_obj->id = $tax_rate["id"];
                        $tax_obj->name = $tax_name;
                        $tax_obj->value = $tax_val;
                        $tax_obj->user_id = auth()->user()->id;

                        $tax_obj->save();



                    }
                }
            }
        }

        return returnSuccessJson();

    }

    public function createCompanySettings()
    {
        ini_set('max_execution_time', 300000);
        setAdminConnection();

        $companies = DB::table("company")->get();


        $client = new \GuzzleHttp\Client();


        foreach ($companies as $company) {

            if ($company->id != 4) {
                setTenantConnection($company->database_name);

                $headers = [
                    'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                    'app_company_id' => $company->id
                ];

                $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/companies/'.$company->id,
                    [
                        'headers' => $headers,
                    ]);

                $company_settings = json_decode($response->getBody()->getContents(), true);

                $exchange_rate = exchange_rates::find($company_settings["company_setting"]["currency_id"]);



                company_details::truncate();

                $company_details = new company_details();

                $company_details->company_name = $company_settings["name"];

                $company_details->default_currency = $exchange_rate->name;

                $company_details->save();

                budget_settings::truncate();

                $budget_setting = new budget_settings();

                $budget_setting->calculation = $company_settings["company_setting"]["gross_or_net"];
                $budget_setting->budget_overrun = $company_settings["company_setting"]["allow_budget_overruns"];
                $budget_setting->view_budget_remaining = $company_settings["company_setting"]["display_remaining_budget_amount"] ? "yes" : "no";

                $budget_setting->save();

                purchase_order_settings::truncate();

                $purchase_order_setting = new purchase_order_settings();

                $purchase_order_setting->approvers_required_login = $company_settings["company_setting"]["approvals_require_login"];

                $purchase_order_setting->save();


                //gross_or_net
            }
        }

        return returnSuccessJson();
    }

    public function getPendingBudgets()
    {

        ini_set('max_execution_time', 3000000000);

        setAdminConnection();

        $companies = DB::table("company")->get();


        //$client = new \GuzzleHttp\Client();


        foreach ($companies as $company){
            setTenantConnection($company->database_name);

            if($company->id != 4){
                $purchase_orders = purchase_order::all();

                foreach ($purchase_orders as $purchase_order){
                    $purchase_order_items = purchase_order_items::where("po_id", $purchase_order["id"])->get();

                    foreach ($purchase_order_items as $purchase_order_item){
                        $budget = budget::find($purchase_order_item->budget_id);

                        if(is_null($budget)){

                            setAdminConnection();
                            $pending_budget_exists = DB::table("pending_budgets")->where("budget_id", $purchase_order_item->budget_id)->count();


                            if($pending_budget_exists < 1){
                                DB::table("pending_budgets")->insert(
                                    array(
                                        "company_id" => $company->id,
                                        "budget_id" => $purchase_order_item->budget_id
                                    ));
                            }

                            setTenantConnection($company->database_name);


                        }



                    }
                }
            }
        }

        return returnSuccessJson();
    }

    public function addMissingBudgets()
    {

        try{
            setAdminConnection();

            $pending_budgets = DB::table("pending_budgets")->get();

            $client = new \GuzzleHttp\Client();

            foreach($pending_budgets as $pending_budget){

                echo $pending_budget->id."<br/>";


                $company = DB::table("company")->where("id", $pending_budget->company_id)->first();

                setTenantConnection($company->database_name);


                $headers = [
                    'authentication_token' => '75CSz2y8zM5t3kdFynxK',
                    'app_company_id' => $company->id
                ];

                $response = $client->request('GET', 'https://app.procurementexpress.com/api/v1/budgets/'.$pending_budget->budget_id,
                    [
                        'headers' => $headers,
                    ]);


                $budget = json_decode($response->getBody()->getContents(), true);

                $budget_name = $budget["name"];
                $budget_allocation = $budget["amount"];
                $start_date = $budget["start_date"];
                $end_date = $budget["end_date"];
                $departments = $budget["department_ids"];
                $cost_code = $budget["cost_code"];
                $approvers = $budget["approver_ids"];
                $archived = $budget["archived"];

                $budget_exists = budget::find($budget["id"]);

                if(is_null($budget_exists)){

                    DB::beginTransaction();

                    $budget_obj = new budget();
                    $budget_obj->id = $budget["id"];
                    $budget_obj->budget_name = $budget_name;
                    $budget_obj->allocation = $budget_allocation;
                    $budget_obj->start_date = $start_date;
                    $budget_obj->end_date = $end_date;
                    $budget_obj->user_id = auth()->user()->id;
                    $budget_obj->cost_code = $cost_code;
                    $budget_obj->budget_overrun = true;
                    $budget_obj->departmental_budget = count($departments) > 0  ? "yes" : "no";

                    if($archived){
                        $budget_obj->deleted_at = Carbon::now();
                    }

                    $budget_obj->save();

                    if(count($departments) > 0 ){
                        foreach ($departments as $department){
                            department_budget::create(array(
                                "department_id" => $department,
                                "budget_id" => $budget["id"],
                                "user_id" => auth()->user()->id
                            ));
                        }
                    }

                    if(count($approvers)  > 0 ){
                        foreach ($approvers as $approver){
                            budget_approvers::create(array(
                                "approver_id" => $approver,
                                "budget_id" => $budget["id"],
                                "user_id" => auth()->user()->id
                            ));
                        }
                    }

                    DB::commit();
                }

                setAdminConnection();

                DB::table("pending_budgets")->where("id", $pending_budget->id)->delete();


            }
        }
        catch (\GuzzleHttp\Exception\GuzzleException $e){
            dd($e->getMessage());
        }


        dd("ok");
    }

    public function addSpecificUser()
    {

        ini_set('max_execution_time', 3000000000);

        setAdminConnection();

        $companies = DB::table("company")->get();


        //$client = new \GuzzleHttp\Client();

        DB::table('users')->insert(
            array(

                "name" => "Collins Waswa",
                "phone" => "N/A",
                "email" => "c.waswa@centum.co.ke",
                "password" => bcrypt("waswa"),
                "enable_2fa" => "NO",
                "current_database" => "proc_two_rivers_lifestyle_centre_20200222052653",
                "status" => "active",
                "user_type" => "normal"
            )
        );

        $user_id = DB::getPdo()->lastInsertId();


        foreach ($companies as $company) {

            setTenantConnection($company->database_name);

            DB::beginTransaction();






            DB::table("user_accounts")->insert(array(
                "user_id" => $user_id,
                "company_id" => $company->id
            ));


            DB::table('users')->insert(
                array(
                    "id" => $user_id,
                    "name" => "Collins Waswa",
                    "phone_number" => "N/A",
                    "email" => "c.waswa@centum.co.ke",
                    "password" => bcrypt("waswa"),
                    "approval_limit" => 0,
                    "landing_page" => "Purchase Requests",
                    "status" => "active",
                    "user_type" => "normal"
                )
            );


            /*$user_obj = new User();
            $user_obj->id = $user_id;
            $user_obj->name = "Collins Waswa";
            $user_obj->email = "c.waswa@centum.co.ke";
            $user_obj->phone_number = "0";
            $user_obj->password = bcrypt("waswa");
            $user_obj->approval_limit = 0;
            $user_obj->landing_page = "Purchase Requests";

            $user_obj->save();*/

            $company_details_obj = new employee_company();

            $company_details_obj->parent_user_id = auth()->user()->id;
            $company_details_obj->employee_id = $user_id;


            $company_details_obj->save();

            $roles_obj = new SessionController();

            $user_role = new user_roles();

            $user_role->user_id = $user_id;
            $user_role->role = "company admin";

            $user_role->save();

            $roles_obj->createUserRights($user_id,"company admin");


            DB::commit();

        }

        return returnSuccessJson();



    }

    public function downloadFiles()
    {
        try{

            ini_set('max_execution_time', 300000000);


            //setAdminConnection();

            //$companies = DB::table("company")->get();

            $i = 0;

            setTenantConnection("proc_centum_business_solutions_20200222052659");

            $path = public_path('po_files/proc_centum_business_solutions_20200222052659');


            if(!File::isDirectory($path)){

                File::makeDirectory($path, 0777, true, true);

            }

            $po_files = purchase_order_files::all();

            foreach ($po_files as $po_file)
            {

                $directory_path = "/var/www/html/procinvent/public/po_files/proc_centum_business_solutions_20200222052659/".$po_file["file_name"];

                $command = "wget -O $directory_path '".$po_file["po_file_type"]."'";

                //echo $command."<br/>";

                exec($command);

                $i++;
            }


            echo $i."<br/>";

            dd("ok");
        }
        catch (\Exception $e){
            dd($e->getMessage());

        }
    }

    public function downloadFilesAutomated($company_db)
    {
        try{

            ini_set('max_execution_time', 300000000);


            //setAdminConnection();

            //$companies = DB::table("company")->get();

            $i = 0;

            setTenantConnection($company_db);

            $path = public_path('po_files/'.$company_db);


            if(!File::isDirectory($path)){

                File::makeDirectory($path, 0777, true, true);

            }

            $po_files = purchase_order_files::all();

            foreach ($po_files as $po_file)
            {

                $directory_path = "/var/www/html/procinvent/public/po_files/".$company_db."/".$po_file["file_name"];

                $command = "wget -O $directory_path '".$po_file["po_file_type"]."'";

                //echo $command."<br/>";

                exec($command);

                $i++;
            }

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());

        }
    }

}
