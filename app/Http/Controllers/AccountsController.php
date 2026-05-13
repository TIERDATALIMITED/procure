<?php


namespace App\Http\Controllers;

use App\accounts;
use App\company;
use App\company_details;
use App\purchase_order_files;
use App\User;
use App\user_roles;
use Carbon\Carbon;
use DemeterChain\C;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use mysql_xdevapi\Session;
use Psy\Util\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;


class AccountsController extends Controller
{

    public function createRole()
    {
        return view("create_role");
    }

    public function getEditRolePage($role_id)
    {
        return view("edit_role");
    }

    public function getRoleAndPermissions($roleId)
    {

        // $role = Role::findById($roleId)->first();
        $role = Role::findById($roleId);
        $permissions = Role::findById($roleId)->permissions->toArray();

        if (count($permissions) > 0) {
            $permissions = Arr::pluck($permissions, 'name');
        }

        return response()->json(["permissions" => $permissions, "role_name" => $role->name]);

    }

    public function getRoles()
    {
        $roles = DB::table('roles')->select("name", "roles.id")->get()->toArray();

        return response()->json($roles);
    }

    public function addRole(Request $request)
    {

        try {

            $role = $request->role;
            $permissions = $request->permissions;

            DB::beginTransaction();

            if (!in_array($role, Arr::flatten(Role::select("name")->get()->toArray()))) {
                $role = Role::create(['name' => $role]);
            } else {
                $role = Role::findByName($role);
            }


            $role->syncPermissions($permissions);


            DB::commit();

            return returnSuccessJson();

        } catch (\Exception $e) {
            DB::rollBack();
            return returnFailureJson($e->getMessage());

        }

    }

    public function editRole(Request $request)
    {
        $role = $request->role;
        $permissions = $request->permissions;

        try {
            DB::beginTransaction();

            if (!in_array($role, Arr::flatten(Role::select("name")->get()->toArray()))) {
                $role = Role::create(['name' => $role]);
            } else {
                $role = Role::findByName($role);
            }


            $role->syncPermissions($permissions);


            DB::commit();

            return returnSuccessJson();

        } catch (\Exception $e) {
            DB::rollBack();
            return returnFailureJson($e->getMessage());

        }

    }

    public function deleteAllPermissions()
    {
        setAdminConnection();

        $companies = DB::table("company")->get();

        foreach ($companies as $company) {

            setTenantConnection($company->database_name);

            try {
                Permission::query()->delete();
            } catch (\Exception $e) {
                continue;
            }
        }



    }


    public function createAllPermissions()
    {
        setAdminConnection();

        $companies = DB::table("company")->get();


        foreach ($companies as $company) {

            setTenantConnection($company->database_name);

            try {
                $permissions = array(
                    "View Purchase Orders",
                    "View Own Purchase Orders",
                    "Create Purchase Orders",
                    "Edit Purchase Orders",
                    "Delete Purchase Orders",
                    "Approve Purchase Orders",
                    "View Request For Quotation",
                    "View Own Request For Quotation",
                    "Create Request For Quotation",
                    "Edit Request For Quotation",
                    "Delete Request For Quotation",
                    "Approve Request For Quotation",
                    "View Inventory Requests",
                    "View Own Inventory Requests",
                    "Create Inventory Requests",
                    "Edit Inventory Requests",
                    "Delete Inventory Requests",
                    "Approve Inventory Requests",
                    "View Employees",
                    "Create Employees",
                    "Edit Employees",
                    "Delete Employees",
                    "Employees",
                    "View Suppliers",
                    "Create Suppliers",
                    "Edit Suppliers",
                    "Delete Suppliers",
                    "Approve Suppliers",
                    "View Budgets",
                    "Create Budgets",
                    "Edit Budgets",
                    "Delete Budgets",
                    "View Tax",
                    "Create Tax",
                    "Edit Tax",
                    "Delete Tax",
                    "View Company Settings",
                    "Create Company Settings",
                    "Edit Company Settings",
                    "Delete Company Settings"
                );

                foreach ($permissions as $permission) {
                    Permission::create([
                        'name' => $permission,
                        'created_at' => "2019-03-30 20:00:43",
                        'updated_at' => "2019-03-30 20:00:43"
                    ]);
                }
            } catch (\Exception $e) {
                dd($e->getMessage());
                continue;
            }
        }



    }

    public function getAccounts()
    {
        $accounts_arr = array();
        $accounts = accounts::all();

        foreach ($accounts as $account) {
            $modules = Arr::flatten(Arr::pluck(DB::table("modules")->where("account_id", $account["id"])->select("module")->get()->toArray(), "module"));

            array_push(
                $accounts_arr,
                array(
                    "id" => $account["id"],
                    "name" => $account["name"],
                    "phone_number" => $account["phone_number"],
                    "email_address" => $account["email_address"],
                    "status" => $account["status"],
                    "expiry_date" => $account["expiry_date"],
                    "company_name" => $account["company_name"],
                    "no_of_licences" => $account["no_of_licences"],
                    "smtp_email_provider" => $account["smtp_email_provider"],
                    "smtp_host" => $account["smtp_host"],
                    "smtp_port" => $account["smtp_port"],
                    "smtp_email" => $account["smtp_email"],
                    "smtp_password" => $account["smtp_password"],
                    "modules" => $modules
                )
            );
        }
        return response()->json($accounts_arr);
    }

    public function getCompaniesPage($account_id)
    {
        $account = accounts::find($account_id);

        $company_name = $account->company_name;

        return view("admin.companies", compact("company_name"));
    }

    public function getCompaniesByAccount($account_id)
    {
        $companies_arr = array();

        $companies = DB::table("company")->where("account_id", $account_id)->get();

        foreach ($companies as $company) {
            setTenantConnection($company->database_name);

            $working_directory = "/var/www/html/procinvent/public/po_files/" . $company->database_name;

            $po_files_count = purchase_order_files::count();

            array_push(
                $companies_arr,
                array(
                    "po_files_count" => $po_files_count,
                    "database_name" => $company->database_name,
                    "name" => $company->name,
                    "account_id" => $company->account_id,
                    "id" => $company->id,
                    "status" => $company->status,
                    "files_downloaded" => str_replace("\n", "", shell_exec("cd " . $working_directory . " && ls -F |grep -v / | wc -l"))
                )
            );
        }



        return response()->json($companies_arr);
    }


    public function saveAccount(Request $request)
    {

        try {

            //check if account exists
            $account_exists = accounts::where(["email_address" => $request->email_address])->count();

            if ($account_exists < 1) {

                //check if company with the same name exits
                $company_exists = DB::table('company')->where("name", $request->company_name)->count();

                if ($company_exists < 1) {
                    $today = Carbon::now();

                    $database_name = "proc_" . strtolower(str_replace(" ", "_", $request->company_name)) . "_";
                    $database_name .= $today->format("Ymdhis");

                    DB::beginTransaction();

                    //account details
                    $account_id = accounts::create(
                        array(
                            "name" => $request->name,
                            "phone_number" => $request->phone_number,
                            "email_address" => $request->email_address,
                            "expiry_date" => $request->expiry_date,
                            "no_of_licences" => $request->no_of_licences,
                            "company_name" => $request->company_name,
                            "smtp_email_provider" => $request->smtp_email_provider,
                            "smtp_host" => $request->smtp_host,
                            "smtp_port" => $request->smtp_port,
                            "smtp_email" => $request->smtp_email,
                            "smtp_password" => $request->smtp_password
                        )
                    )->id;

                    $modules = $request->modules;

                    foreach ($modules as $module) {
                        DB::table("modules")->insert(
                            array(
                                "module" => $module,
                                "account_id" => $account_id
                            )
                        );
                    }
                    //company details

                    DB::table('company')->insert(
                        array(
                            "database_name" => $database_name,
                            "name" => $request->company_name,
                            "account_id" => $account_id,

                        )
                    );

                    $company_id = DB::getPdo()->lastInsertId();


                    DB::table("users")->where("email", "=", auth()->user()->email)->update(["current_database" => $database_name]);



                    $pswd = \Illuminate\Support\Str::random("8");


                    //add to user account
                    DB::table('users')->insert(
                        array(
                            "name" => $request->name,
                            "phone" => $request->phone_number,
                            "email" => $request->email_address,
                            "password" => bcrypt($pswd),
                            "enable_2fa" => "YES",
                            "current_database" => $database_name,
                            "user_type" => "company admin",
                            "sign_in_method" => $request->sign_in_method
                        )
                    );

                    $user_id = DB::getPdo()->lastInsertId();

                    DB::table('user_accounts')->insert(
                        array(
                            "user_id" => $user_id,
                            "company_id" => $company_id
                        )
                    );


                    //create new database
                    $this->setupCompanyDatabase($database_name);

                    DB::commit();

                    setTenantConnection($database_name);

                    $session_controller = new SessionController();
                    $session_controller->createPermissions();

                    $user_obj = new User();
                    $user_obj->id = $user_id;
                    $user_obj->name = $request->name;
                    $user_obj->email = $request->email_address;
                    $user_obj->phone_number = $request->phone_number;
                    $user_obj->password = bcrypt(trim($pswd));
                    $user_obj->approver = "yes";
                    $user_obj->approval_limit = 0;

                    $user_obj->save();

                    $user_role = new user_roles();

                    $user_role->user_id = $user_id;
                    $user_role->role = "company admin";

                    $user_role->save();

                    $session_controller->createUserRights($user_id, "company admin");

                    setAdminConnection();

                    //sendMessage($request->phone_number, "Your new password is ".$pswd);

                    $to_email = $request->email_address;
                    $subject = "Account credentials";
                    $message = "Hello, <br/> Welcome to Procinvent. <br/><br/> Your account credentials are: <br/> Email: " . $request->email_address . " Password: " . $pswd . " <br/><br/> <b>N/B: Please remember to change your password</b>";

                    sendEmail($to_email, $message, $subject);

                    return returnSuccessJson();
                } else {
                    throw new \Exception("Company with the same name already exists");
                }


            } else {
                throw new \Exception("Account with the same email address already in use");
            }
        } catch (\Exception $e) {
            //DB::rollBack();
            return returnFailureJson($e->getMessage());
        }

    }

    public function updateAccount(Request $request)
    {
        try {
            setAdminConnection();

            $account = accounts::find($request->id);

            $account->name = $request->name;
            $account->phone_number = $request->phone_number;
            $account->expiry_date = $request->expiry_date;
            $account->status = $request->status;
            $account->company_name = $request->company_name;
            $account->no_of_licences = $request->no_of_licences;
            $account->sign_in_method = $request->sign_in_method;
            $account->smtp_email_provider = $request->smtp_email_provider;
            $account->smtp_host = $request->smtp_host;
            $account->smtp_port = $request->smtp_port;
            $account->smtp_email = $request->smtp_email;
            $account->smtp_password = $request->smtp_password;

            $account->save();


            DB::table("modules")->where("account_id", $request->id)->delete();

            $modules = $request->modules;

            foreach ($modules as $module) {
                DB::table("modules")->insert(
                    array(
                        "module" => $module,
                        "account_id" => $request->id
                    )
                );
            }

            $companies = Arr::flatten(Arr::pluck(DB::table("company")->where("account_id", $request->id)->select("id")->get()->toArray(), "id"));

            $user_ids = Arr::flatten(Arr::pluck(DB::table("user_accounts")->whereIn("company_id", $companies)->select("user_id")->get()->toArray(), "user_id"));

            DB::table("users")->whereIn("id", $user_ids)->update(array("sign_in_method" => $request->sign_in_method));

            return returnSuccessJson();

        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function setupCompanyDatabase($database_name)
    {

        //run database migration
        DB::statement("CREATE DATABASE " . $database_name);

        setTenantConnection($database_name);


        Artisan::call('migrate', array('--path' => 'database/migrations', '--force' => true));

        //Artisan::call('migrate', array('--path' => 'database/migrations', '--force' => false));
    }

    public function getUserCompanies()
    {



        setAdminConnection();

        $companies_arr = array();

        // $companies = DB::table("user_accounts")->join("company","company.id","user_accounts.company_id")->select("name","company.id","database_name")->groupBy("company.id")->where("account_status","active")->where("user_id", auth()->user()->id)->get();
        $companies = DB::table("user_accounts")
            ->join("company", "company.id", "user_accounts.company_id")
            ->select("name", "company.id", "database_name")
            ->where("account_status", "active")
            ->where("user_id", auth()->user()->id)
            ->get();

        /*foreach($companies as $company){
            setTenantConnection($company->database_name);

            $user = User::find(auth()->user()->id);

            $notifications = $user->unreadNotifications;


            array_push($companies_arr, array(
                "name" => $company->name,
                "id" => $company->id,
                "notification_count" => is_null($notifications) ? 0 : count($notifications)
            ));


        }*/

        setAdminConnection();


        $current_user = DB::table("users")->where("id", auth()->user()->id)->first();

        setTenantConnection($current_user->current_database);

        //$user = User::find(auth()->user()->id);

        //$roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());

        /*if(in_array("company admin", $roles)){
            array_push($companies, array(
                "id" => 0,
                "name" => "Create new company"
            ));
        }*/

        return response()->json($companies);
    }



    public function changeEntityAdmin($company_id)
    {


        DB::beginTransaction();

        setAdminConnection();

        $company = DB::table("company")->where("id", "=", $company_id)->first();

        $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

        DB::table("users")->where("email", "=", auth()->user()->email)->update(["current_database" => $company->database_name]);

        DB::commit();

        setTenantConnection($company->database_name);

        $user = User::where("email", $user->email)->first();

        if (is_null($user)) {
            DB::table("users")->where("id", auth()->user()->id)->update(["deleted_at" => null]);

            $user = User::where("id", auth()->user()->id)->first();
        }


        Artisan::call('cache:clear');

        auth()->logout();

        Auth::login($user);



        return redirect('allPurchaseOrders/');

    }

    public function getCurrentCompany()
    {
        setAdminConnection();

        $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

        $company = DB::table("company")->where("database_name", "=", $user->current_database)->select("id", "name", "account_id")->first();

        setTenantConnection($user->current_database);

        return response()->json($company);
    }

    public function createNewCompany(Request $request)
    {

        try {
            setAdminConnection();

            $user_account = DB::table("user_accounts")->where("user_id", auth()->user()->id)->first();

            if (!is_null($user_account)) {
                $company_details = DB::table("company")->where("id", $user_account->company_id)->first();

                if (!is_null($company_details)) {
                    $today = Carbon::now();

                    $database_name = "proc_" . strtolower(str_replace(" ", "_", str_replace("-", "", $request->company_name))) . "_";
                    $database_name .= $today->format("Ymdhis");

                    DB::table('company')->insert(
                        array(
                            "database_name" => $database_name,
                            "name" => $request->company_name,
                            "account_id" => $company_details->account_id
                        )
                    );

                    $company_id = DB::getPdo()->lastInsertId();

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

                    $roles = ['Admin', 'Finance', 'Team Member', 'Approver'];

                    foreach ($roles as $role) {
                        Role::create(['name' => $role]);
                    }

                    $company_details = new company_details();

                    $company_details->company_name = $request->company_name;
                    $company_details->save();


                    $session_controller->createUserRights(auth()->user()->id, "company admin");


                    return response()->json(array("status_code" => 200, "company_id" => $company_id));

                } else {
                    throw new \Exception("An error occurred. Pleas try again.");
                }
            } else {
                throw new \Exception("User account does not exist");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }

    }

    public function getAccountExpiryDetailsByEmail($email)
    {

        setAdminConnection();

        $user = User::where("email", $email)->first();

        if (!is_null($user)) {


            $expiry_date = Carbon::parse($user->expiry);
            $today = Carbon::now();

            if ($expiry_date->gt($today)) {
                return response()->json(array("statusCode" => 200, "message" => 1));
            } else {
                return response()->json(array("statusCode" => 200, "message" => 0));
            }



        } else {
            return response()->json(array("statusCode" => 300, "message" => "An error occurred. Please try again later"));
        }

    }

    public function getAccountExpiryDetails()
    {


        $expiry = auth()->user()->expiry;
        //$company = json_decode(, true) ;

        $expiry_date = Carbon::parse($expiry);
        $today = Carbon::now();
        $days = $expiry_date->diffInDays($today);

        return response()->json(array("days" => $days));

    }

    public function runExpiryCron()
    {
        setAdminConnection();

        //$companies = Arr::flatten(Arr::pluck(DB::table("company")->whereIn("id",)->select("id")->get()->toArray(), "id"));

        //$users = array(40303, 16698, 40302, 41818, 23987, 41786);
        // vipingo
        //$users = array(41809, 41827, 14048,18110, 17500, 41853, 20580);
        //$users = array(17730, 16742, 36917, 41812);
        // athena $users = array(12548,16697, 25608, 16700, 16743, 41800, 33918, 35562, 35680, 18370, 16701, 38082, 20095, 16707, 41796, 16706, 17249, 41822);

        $companies = [9161];

        foreach ($companies as $company) {

            $users = DB::table("user_accounts")->where("company_id", $company)->select("user_id")->get();

            foreach ($users as $user) {
                //DB::table("users")->where("id","=",$user->user_id)->update(array("expiry" => "2021-05-31")) ;
                DB::table("users")->where("id", "=", $user->user_id)->update(array("expiry" => "2023-03-30"));
            }

        }


        return returnSuccessJson();

    }

}
