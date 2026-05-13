<?php

namespace App\Http\Controllers;

use App\budget;
use App\budget_approvers;
use App\company_details;
use App\employee_departments;
use App\Exports\EmployeesExport;
use App\irf_approval_matrix;
use App\purchase_order_current_approvers;
use App\purchase_order_settings;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\User;
use App\employee_company;
use App\Http\Controllers\Utils;
use App\user_roles;
use App\department_employees;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use mysql_xdevapi\Exception;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Redirect;

class EmployeesController extends Controller
{
    public function checkEmployeeEmailAddress(Request $request)
    {
        setAdminConnection();
        $user_details = "";
        $user_exists_on_master = DB::table('users')->where("email", $request->email)->count();
        $current_user = DB::table('users')->where("email", auth()->user()->email)->first();
        if ($user_exists_on_master > 0) {
            $user_details = DB::table('users')->where("email", $request->email)->first();
        }
        setTenantConnection($current_user->current_database);
        return response()->json(array("status_code" => $user_exists_on_master > 0 ? 200 : 300, "userDetails" => $user_details));
    }
    public function exportEmployees()
    {
        return (new EmployeesExport())->download('employees_export.xlsx');
    }
    public function updateAccountExpiry(Request $request)
    {
        try {
            setAdminConnection();
            DB::table("users")->where("email", $request->email)->update(["expiry" => $request->expiry]);
            $current_user = DB::table('users')->where("email", auth()->user()->email)->first();
            setTenantConnection($current_user->current_database);
            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getUserPermissions()
    {
        setAdminConnection();
        $super_user = DB::table("users")->where("email", "=", auth()->user()->email)->first();
        $current_company = DB::table("company")->where("database_name", $super_user->current_database)->first();
        $modules = Arr::flatten(Arr::pluck(DB::table("modules")->where("account_id", $current_company->account_id)->select("module")->get()->toArray(), "module"));
        setTenantConnection($super_user->current_database);
        $user = User::find(auth()->user()->id);
        $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());
        $view_landing_page = false;
        if ($user->landing_page == "Dashboard") {
            $view_landing_page = true;
        }
        return response()->json(array("email" => auth()->user()->email, "permissions" =>  $user_roles, "view_landing_page" => $view_landing_page, "user_type" => $super_user->user_type, "modules" => $modules));
    }
    public function index()
    {
        return view('employees');
    }
    public function createEmployee()
    {
        return view('create_employee');
    }
    public function getApprovers()
    {
        $approvers = User::where("approver", "yes")->get()->toArray();
        return response()->json($approvers);
    }
    public function getUsersByRole($role)
    {
        $users = user_roles::join("users", "users.id", "user_roles.user_id")->select("users.id", "name")->distinct("user_id")->where("role", $role)->get()->toArray();
        return response()->json($users);
    }

    public function saveEmployee(Request $request)
    {
        info("Here");

        $first_name = $request->first_name;
        $last_name = $request->last_name;
        $email_address = $request->email_address;
        $phone_number = $request->phone_number;
        $password = $request->password;
        $roles = $request->roles;
        $departments = $request->departments;
        $landing_page = $request->landing_page;
        $approval_limit = $request->approval_limit;
        $job_title = $request->job_title;
        $sign_in_method = $request->authentication_method;

        info($sign_in_method);
        info($request->all());
        

        try {
            $email_count = User::where(["email" => trim(strtoupper($email_address))])->get()->count();
            if ($email_count > 0) {
                throw new \Exception("Email address already exists.");
            }
            DB::beginTransaction();
            setAdminConnection();
            //create user on parent DB
            $current_user = DB::table('users')->where("email", auth()->user()->email)->first();
            $user_exists_on_master = DB::table('users')->where("email", $email_address)->count();
            $company_details = DB::table("company")->where("database_name", $current_user->current_database)->first();
            if ($user_exists_on_master < 1) {
                DB::table('users')->insert(
                    array(
                        "name" => $first_name . " " . $last_name,
                        "phone" => $request->phone_number,
                        "email" => $email_address,
                        "password" => bcrypt($password),
                        "enable_2fa" => "YES",
                        "current_database" => $current_user->current_database,
                        "user_type" => "normal",
                        "sign_in_method" => $sign_in_method,
                        "expiry" => Carbon::now()->toDateString(),
                        
                    )
                );
                $user_id = DB::getPdo()->lastInsertId();
                if (!is_null($company_details)) {
                    DB::table("user_accounts")->insert(array(
                        "user_id" => $user_id,
                        "company_id" => $company_details->id
                    ));
                }
            } else {
                $user_exists_on_master = DB::table('users')->where("email", $email_address)->first();
                DB::table("user_accounts")->insert(array(
                    "user_id" => $user_exists_on_master->id,
                    "company_id" => $company_details->id
                ));
                $existing_user = DB::table('users')->where("email", $email_address)->first();
                $user_id = $existing_user->id;
            }
            setTenantConnection($current_user->current_database);
            $user_exists_on_local_database = User::where("email", trim($email_address))->first();
            if (is_null($user_exists_on_local_database)) {
                $user_obj = new User();
                $user_obj->id = $user_id;
                $user_obj->name = trim($first_name) . ' ' . trim($last_name);
                $user_obj->email = trim($email_address);
                $user_obj->phone_number = $phone_number;
                $user_obj->password = bcrypt(trim($password));
                $user_obj->approval_limit = $approval_limit;
                $user_obj->landing_page = $landing_page;
                $user_obj->job_title = $job_title;
                if (in_array("Approver", $roles)) {
                    $user_obj->approver = "yes";
                }
                $user_obj->save();
                $company_details_obj = new employee_company();
                $company_details_obj->parent_user_id = auth()->user()->id;
                $company_details_obj->employee_id = $user_obj->id;
                $company_details_obj->save();
                $roles_obj = new SessionController();
                foreach ($roles as $role) {
                    $user_role = new user_roles();
                    $user_role->user_id = $user_obj->id;
                    $user_role->role = $role;
                    $user_role->save();
                    $roles_obj->createUserRights($user_obj->id, $role);
                }
                foreach ($departments as $department) {
                    employee_departments::create(
                        array(
                            "user_id" => $user_obj->id,
                            "department_id" => $department
                        )
                    );
                }
                DB::commit();                
                return returnSuccessJson();
            } else {
                throw new \Exception("Employee with the same email address already exists.");
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return returnFailureJson($e->getMessage());
        }
    }

    public function adminSaveLicensedUser(Request $request)
    {
        // get company id from session
        $company_id = session('company_id');
        $email_address = $request->email_address;

        // check if the user already has a license in another company
        setAdminConnection();
        $user_exists_on_master = DB::table('users')->where("email", $email_address)->first();
        $user_id = $user_exists_on_master->id;

        $existing_license = DB::table('licensed_users')->where("user_id", $user_id)->first();
        if (!is_null($existing_license)) {
            throw new \Exception("User already has a license in another company.");
        }

        // save user id and company id to licensed_users table
        try {
            DB::table("licensed_users")->insert(array(
                "user_id" => $user_id,
                "company_id" => $company_id
            ));
            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }

    public function getAdminLicensedUsersPaginated()
    {
        // get company id from session
        $company_id = session('company_id');
        setAdminConnection();
        // get all user_id from licensed_users table where company_id = $company_id
        $user_exists_on_master = DB::table(
            'licensed_users'
        )->where("company_id", $company_id)->get()->toArray();
        // use the user_ids gotten from licensed_users table to get user details from master database
        $user_ids = Arr::flatten(Arr::pluck($user_exists_on_master, "user_id"));
        $users = DB::table("users")->whereIn("id", $user_ids)->paginate(20);
        $users_arr = array();
        foreach ($users as $user) {
            $users_details = array();
            $users_details["id"] = $user->id;
            $users_details["full_name"] = $user->name;
            $users_details["email_address"] = $user->email;
            $users_details["phone_number"] = $user->phone;
            $users_details["status"] = $user->status;
            $users_details["created_at"] = $user->created_at;
            $users_details["expiry"] = $user->expiry; 
            $users_details["user_type"] = $user->user_type;        
            $users_arr[] = $users_details;
        }
        $response = [
            'pagination' => [
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem()
            ],
            'data' => $users_arr
        ];
        return response()->json($response);

    }


    public function getActiveUsersfromCurrentCompany()
    {
        // Get company id from session
        $company_id = session('company_id');
        
        // Get current_database from company_id
        $company = DB::table("proc_main_db.company")->where("id", $company_id)->first();
        setTenantConnection($company->database_name);
        
        $users_arr = array();
        
        // Fetch all users without pagination
        $users = User::orderBy("name", "asc")->get();
        
        foreach ($users as $user) {
            setAdminConnection();
            $overall_user = User::find($user->id);
            $current_user = User::find(auth()->user()->id);
            setTenantConnection($current_user->current_database);
            
            $users_details = array();
            $users_details["full_name"] = $user->name;
            $users_details["email"] = $user->email;
            $users_arr[] = $users_details;
        }
        
        $response = [
            'data' => $users_arr
        ];
        
        return response()->json($response);
    }


    // public function getActiveUsersfromCurrentCompany()
    // {
    //     // get company id from session
    //     $company_id = session('company_id');
    //     //get current_database from company_id
    //     $company = DB::table("proc_main_db.company")->where("id", $company_id)->first();
    //     setTenantConnection($company->database_name);
    //     $users_arr = array();
    //     $users = User::orderBy("name", "asc")->paginate(20);
    //     foreach ($users as $user) {
    //         setAdminConnection();
    //         $overall_user = User::find($user->id);
    //         $current_user = User::find(auth()->user()->id);
    //         setTenantConnection($current_user->current_database);
    //         $users_details = array();
    //         $users_details["full_name"] = $user->name;
    //         $users_details["email"] = $user->email;
    //         $users_arr[] = $users_details;
    //     }
    //     $response = [
    //         'pagination' => [
    //             'total' => $users->total(),
    //             'per_page' => $users->perPage(),
    //             'current_page' => $users->currentPage(),
    //             'last_page' => $users->lastPage(),
    //             'from' => $users->firstItem(),
    //             'to' => $users->lastItem()
    //         ],
    //         'data' => $users_arr
    //     ];
    //     return response()->json($response);

    // }


    public function createUserPermissions($user_id)
    {
        $roles_obj = new SessionController();
        $user_role = new user_roles();
        $user_role->user_id = $user_id;
        $user_role->role = "company admin";
        $user_role->save();
        $roles_obj->createUserRights($user_id, "company admin");
    }
    public function getCompanyApprovers()
    {
        return response()->json(User::where("approver", "yes")->get()->toArray());
    }
    public function getEmployees()
    {
        $users_arr = array();
        $users = User::all();
        foreach ($users as $user) {
            $users_details = array();
            $users_details["id"] = $user->id;
            $users_details["full_name"] = $user->name;
            $users_details["email_address"] = $user->email;
            $users_details["phone_number"] = $user->phone_number;
            //get roles
            $roles = user_roles::where(["user_id" => $user->id])->get()->toArray();
            if (count($roles) > 0) {
                $users_details["roles"] = $roles;
            } else {
                $users_details["roles"] = array();
            }
            //get department

            $department = department_employees::where(["department_employees.employee_id" => $user->id])
                ->join('departments', 'departments.id', '=', 'department_employees.department_id')
                ->select('department_name')
                ->get();
            if (count($department) > 0) {
                $users_details["department"] = $department[0]->department_name;
            } else {
                $users_details["department"] = "No Department assigned";
            }
            $users_arr[] = $users_details;
        }
        return response()->json($users_arr);
    }
    public function getAllUsers()
    {
        return response()->json(User::all());
    }

    public function getAllUsersByAccount()
    {
        $all_users_arr = array();
        $all_users = DB::table("proc_main_db.users")->get();

        foreach ($all_users as $user){
            $user_details = array();
            $user_details["id"] = $user->id;
            $user_details["name"] = $user->name;
            $user_details["email"] = $user->email;
            $user_details["phone"] = $user->phone;
            $user_details["expiry"] = $user->expiry;

            $companies = DB::table("proc_main_db.user_accounts")
                ->join("proc_main_db.company", "company.id", "=", "user_accounts.company_id")
                ->where("user_accounts.user_id", $user->id)
                ->pluck("company.name")
                ->unique()
                ->toArray();
            $user_details["companies"] = implode(", ", $companies);
            $all_users_arr[] = $user_details;
        }
        return response()->json($all_users_arr);



        // foreach ($all_users as $user) {
        //     $all_users_arr[] = array(
        //         "id" => $user->id,
        //         "name" => $user->name,
        //         "email" => $user->email,
        //         "phone_number" => $user->phone,
        //         "expiry" => $user->expiry
        //     );
        // }
        // return response()->json($all_users_arr);
    }

    // function to archive a user from all the companies that he/she is associated with. a user can be associated with multiple companies

    public function archiveUserFromAllCompanies($user_id)
    {
        try {
            // $user = DB::table("proc_main_db.users")->where("id", $user_id)->first();
            $user_accounts = DB::table("proc_main_db.user_accounts")->where("user_id", $user_id)->get();
            foreach ($user_accounts as $user_account){
                $company = DB::table("proc_main_db.company")->where("id", $user_account->company_id)->first();
                setTenantConnection($company->database_name);
                $user_obj = User::find($user_id);
                $user_obj->delete();
            }
            setAdminConnection();
            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }



    public function getAdminAllUsers()
    {
        $all_users = User::all();
        return view("company_admin.users", compact("all_users"));
    }




    public function getArchivedEmployees()
    {
        $users_arr = array();
        $users = User::onlyTrashed()->orderBy("name", "asc")->paginate(20);
        foreach ($users as $user) {
            $users_details = array();
            $users_details["id"] = $user->id;
            $users_details["full_name"] = $user->name;
            $users_details["email_address"] = $user->email;
            $users_details["phone_number"] = $user->phone_number;
            $users_details["approval_limit"] = $user->approval_limit;
            $users_details["roles"] = user_roles::where(["user_id" => $user->id])->get()->toArray();
            $users_details["departments"] = employee_departments::join("departments", "departments.id", "employee_departments.department_id")->groupBy("employee_departments.department_id")->where(["employee_departments.user_id" => $user->id])->select("department_name")->get()->toArray();
            $users_arr[] = $users_details;
        }
        $response = [
            'pagination' => [
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem()
            ],
            'data' => $users_arr
        ];
        return response()->json($response);
    }


    public function getArchivedEmployeesAdmin()
    {
        $company_id = session('company_id'); 
        $company = DB::table("proc_main_db.company")->where("id", $company_id)->first();
        setTenantConnection($company->database_name);
        $users_arr = array();
        $users = User::onlyTrashed()->orderBy("name", "asc")->paginate(20);
        foreach ($users as $user) {
            $users_details = array();
            $users_details["id"] = $user->id;
            $users_details["full_name"] = $user->name;
            $users_details["email_address"] = $user->email;
            $users_details["phone_number"] = $user->phone_number;
            $users_details["approval_limit"] = $user->approval_limit;
            $users_details["roles"] = user_roles::where(["user_id" => $user->id])->get()->toArray();
            $users_details["departments"] = employee_departments::join("departments", "departments.id", "employee_departments.department_id")->groupBy("employee_departments.department_id")->where(["employee_departments.user_id" => $user->id])->select("department_name")->get()->toArray();
            $users_arr[] = $users_details;
        }
        $response = [
            'pagination' => [
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem()
            ],
            'data' => $users_arr
        ];
        return response()->json($response);        
    }




    public function getEmployeesPaginated()
    {
        $users_arr = array();
        $users = User::orderBy("name", "asc")->paginate(20);
        foreach ($users as $user) {
            setAdminConnection();
            $overall_user = User::find($user->id);
            $current_user = User::find(auth()->user()->id);
            setTenantConnection($current_user->current_database);
            $users_details = array();
            $users_details["id"] = $user->id;
            $users_details["full_name"] = $user->name;
            $users_details["email_address"] = $user->email;
            $users_details["phone_number"] = $user->phone_number;
            $users_details["approval_limit"] = $user->approval_limit;
            $users_details["sign_in_method"] = !is_null($overall_user) ? $overall_user->sign_in_method : "username password";
            $users_details["roles"] = user_roles::where(["user_id" => $user->id])->get()->toArray();
            $users_details["departments"] = employee_departments::join("departments", "departments.id", "employee_departments.department_id")->where("employee_departments.user_id", $user->id)->groupBy("employee_departments.department_id")->select("department_name")->get()->toArray();
            $users_arr[] = $users_details;
        }
        $response = [
            'pagination' => [
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem()
            ],
            'data' => $users_arr
        ];
        return response()->json($response);
    }

    public function getEmployeesAdminPage($company_id)
    {
        session(['company_id' => $company_id]);
        // get company name from company id
        $company = DB::table("proc_main_db.company")->where("id", $company_id)->first();
        $company_name = $company->name;
        return view("company_admin.company_employees", compact("company_name"));
    }

    public function getEmployeesAdmin(){
        //use company id to get database name
        $company_id = session('company_id');        
        $company = DB::table("proc_main_db.company")->where("id", $company_id)->first();
        setTenantConnection($company->database_name);
        $users_arr = array();
        $users = User::orderBy("name", "asc")->paginate(20);
        foreach ($users as $user) {
            setAdminConnection();
            $overall_user = User::find($user->id);
            $current_user = User::find(auth()->user()->id);
            setTenantConnection($current_user->current_database);
            $users_details = array();
            $users_details["id"] = $user->id;
            $users_details["full_name"] = $user->name;
            $users_details["email_address"] = $user->email;
            $users_details["phone_number"] = $user->phone_number;
            $users_details["approval_limit"] = $user->approval_limit;
            $users_details["sign_in_method"] = !is_null($overall_user) ? $overall_user->sign_in_method : "username password";
            $users_details["roles"] = user_roles::where(["user_id" => $user->id])->get()->toArray();
            $users_details["departments"] = employee_departments::join("departments", "departments.id", "employee_departments.department_id")->where("employee_departments.user_id", $user->id)->groupBy("employee_departments.department_id")->select("department_name")->get()->toArray();
            $users_arr[] = $users_details;
        }
        $response = [
            'pagination' => [
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem()
            ],
            'data' => $users_arr
        ];
        return response()->json($response);

    }

    public function createAdminLicensedUser()
    {
        // get company id from session
        $company_id = session('company_id');
        // get company name from company id
        $company = DB::table("proc_main_db.company")->where("id", $company_id)->first();
        $company_name = $company->name;
        return view("company_admin.admin_create_licensed_user", compact("company_name"));
    }

    public function searchEmployee($keyword)
    {
        $users_arr = array();
        $users = User::where('name', 'like', '%' . $keyword . '%')->paginate(20);
        foreach ($users as $user) {
            $users_details = array();
            $users_details["id"] = $user->id;
            $users_details["full_name"] = $user->name;
            $users_details["email_address"] = $user->email;
            $users_details["phone_number"] = $user->phone_number;
            $users_details["departments"] = employee_departments::join("departments", "departments.id", "employee_departments.department_id")->where("employee_departments.user_id", $user->id)->groupBy("employee_departments.department_id")->select("department_name")->get()->toArray();
            //get roles
            $roles = user_roles::where(["user_id" => $user->id])->get()->toArray();
            if (count($roles) > 0) {
                $users_details["roles"] = $roles;
            } else {
                $users_details["roles"] = array();
            }
            //get department

            $department = department_employees::where(["department_employees.employee_id" => $user->id])
                ->join('departments', 'departments.id', '=', 'department_employees.department_id')
                ->select('department_name')
                ->get();
            if (count($department) > 0) {
                $users_details["department"] = $department[0]->department_name;
            } else {
                $users_details["department"] = "No Department assigned";
            }
            $users_arr[] = $users_details;
        }
        $response = [
            'pagination' => [
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem()
            ],
            'data' => $users_arr
        ];
        return response()->json($response);
    }
    public function getDepartmentEmployees()
    {
        //check if logged in user is an hod

        $user = User::find(auth()->user()->id);
        $department_obj = new DepartmentController();
        $department_hod_exists = $department_obj->getDepartmentHOD($user);
        if (count($department_hod_exists) > 0) {
            //get department employees

            $department_employees = $department_obj->getDepartmentEmployees($department_hod_exists[0]->id);
            return response()->json($department_employees);
        } else {
            return response()->json(array());
        }
    }
    public function deleteEmployee(Request $request)
    {
        try {
            //DB::beginTransaction();
            //check if employee exists as a budget approver

            $user_roles = Arr::flatten(Arr::pluck(DB::table("user_roles")->where(["user_id" => $request->user_id])->get()->toArray(), "role"));
            if (in_array("Approver", $user_roles)) {
                budget_approvers::where("approver_id", $request->user_id)->delete();
            }
            //remove from current approval

            purchase_order_current_approvers::where(["user_id" => $request->user_id, "approval_status" => "pending"])->delete();
            //delete user
            User::find($request->user_id)->delete();
            //remove user account
            setAdminConnection();
            $current_user = DB::table('users')->where("email", auth()->user()->email)->first();
            if (!is_null($current_user)) {
                $company_details = DB::table("company")->where("database_name", $current_user->current_database)->first();
                if (!is_null($company_details)) {
                    $accounts = DB::table("user_accounts")->where(["user_id" => $request->user_id, "company_id" => $company_details->id])->get()->toArray();
                    if (count($accounts) > 0) {
                        DB::table("user_accounts")->where(["user_id" => $request->user_id, "company_id" => $company_details->id])->delete();
                    }
                }
            }
            setTenantConnection($current_user->current_database);
            //delete roles
            /* $roles = user_roles::where(["user_id" => $request->user_id])->get();
            if(count($roles) > 0){
                foreach ($roles as $role){
                    $role_temp = user_roles::find($role->id);
                    $role_temp->delete();
                }
                DB::table("model_has_permissions")->where(["model_id" => $request->user_id])->delete();
            }*/
            //delete employee company relationship
            /*$employee_company = employee_company::where(["employee_id" => $request->user_id])->get();
            if(count($employee_company) > 0){
                $employee_company_temp = employee_company::find($employee_company[0]->id);
                $employee_company_temp->delete();
            }*/
            //delete from department employee

            /*$department_employee = department_employees::where(["employee_id" => $request->user_id])->get();
            if(count($department_employee) > 0){
                $department_employee_temp = department_employees::find($department_employee[0]->id);
                $department_employee_temp->delete();
            }*/
            //DB::commit();
            return returnSuccessJson();
        } catch (\Exception $e) {
            //DB::rollback();
            return returnFailureJson($e->getMessage());
        }
    }
    public function getUnAssignedEmployees()
    {
        return User::whereNotIn("id", department_employees::all()->pluck('employee_id')->toArray())
            ->get()
            ->toArray();
    }
    public function editEmployee($user_id)
    {
        $employee = User::withTrashed()->find($user_id);
        return view("edit_employee", compact("employee"));
    }
    public function deleteEmployeeEsignature($user_id)
    {
        try {
            $user_obj = User::find($user_id);
            $user_obj->e_signature = "";
            $user_obj->save();
            return returnSuccessJson();
        } catch (\Exception $exception) {
            return returnFailureJson($exception->getMessage());
        }
    }
    public function getEmployeeDetails($user_id)
    {
        $employee_arr = array();
        $employee = User::withTrashed()->find($user_id);
        $employee_arr["roles"]  = Arr::flatten(user_roles::where("user_id", $user_id)->select("role")->get()->toArray());
        $employee_departments = Arr::flatten(employee_departments::where("user_id", $user_id)->select("department_id")->get()->toArray());
        $employee_arr["departments"]  = $employee_departments;
        $name_arr = explode(" ", $employee->name);
        setAdminConnection();
        $overall_user = User::find($user_id);
        $current_user = User::find(auth()->user()->id);
        setTenantConnection($current_user->current_database);
        $employee_arr["first_name"] = $name_arr[0];
        $employee_arr["last_name"] = $name_arr[1];
        $employee_arr["email_address"] = $employee->email;
        $employee_arr["user_id"] = $employee->id;
        $employee_arr["phone_number"] = $employee->phone_number;
        $employee_arr["landing_page"] = $employee->landing_page;
        $employee_arr["sign_in_method"] = $overall_user->sign_in_method;
        $employee_arr["e_signature"] = $employee->e_signature;
        $employee_arr["job_title"] = $employee->job_title;
        $employee_arr["department_type"] = count($employee_departments) > 0 ? "specific" : "all";
        $employee_arr["approval_limit"] = is_null($employee->approval_limit) ? 0 : $employee->approval_limit;
        return response()->json($employee_arr);
    }
    public function updateEmployee(Request $request)
    {
        $first_name = $request->first_name;
        $last_name = $request->last_name;
        $phone_number = $request->phone_number;
        $email_address = $request->email_address;
        $landing_page = $request->landing_page;
        $roles = $request->roles;
        $departments = $request->departments;
        $user_id = $request->user_id;
        $approval_limit = $request->approval_limit;
        $e_signature = $request->e_signature;
        $job_title = $request->job_title;
        try {
            DB::beginTransaction();
            $email_count = User::where("email", trim($email_address))
                ->where("id", "!=", $user_id)
                ->get()->count();
            if ($email_count > 0) {
                // return back with errors
                throw new \Exception("Email address used by a different user.");
            } else {
                $user_roles = Arr::flatten(Arr::pluck(DB::table("user_roles")->where(["user_id" => $request->user_id])->get()->toArray(), "role"));
                if (in_array("Approver", $user_roles) && in_array("Approver", $roles)) {
                    budget_approvers::where("approver_id", $request->user_id)->delete();
                }
                //delete roles
                DB::table("user_roles")->where(["user_id" => $user_id])->delete();
                $purchase_order_settings = purchase_order_settings::first();
                foreach ($roles as $role) {
                    $user_role = new user_roles();
                    $user_role->user_id = $user_id;
                    $user_role->role = $role;
                    $user_role->save();
                    if ($role == "Approver") {
                        if (!is_null($purchase_order_settings) && $purchase_order_settings->budget_approvers == "yes") {
                            //get all budgets
                            $budgets = budget::all();
                            foreach ($budgets as $budget) {
                                //check if user already exists for this budget
                                $user_exists_in_budget = budget_approvers::where(["approver_id" => $user_id, "budget_id" => $budget["id"]])->first();
                                if (is_null($user_exists_in_budget)) {
                                    budget_approvers::create(array(
                                        "approver_id" => $user_id,
                                        "budget_id" => $budget["id"],
                                        "user_id" => auth()->user()->id
                                    ));
                                }
                            }
                        }
                    }
                }
                $user_obj = User::withTrashed()->find($user_id);
                $user_obj->name = trim($first_name) . ' ' . trim($last_name);
                $user_obj->email = trim($email_address);
                $user_obj->approval_limit = $approval_limit;
                $user_obj->landing_page = $landing_page;
                $user_obj->phone_number = $phone_number;
                $user_obj->e_signature = $e_signature;
                $user_obj->job_title = $job_title;
                if (in_array("Approver", $roles)) {
                    $user_obj->approver = "yes";
                } else {
                    $user_obj->approver = "no";
                    purchase_order_current_approvers::where("user_id", $user_id)->where("approval_status", "pending")->delete();
                }
                $user_obj->save();
                $session_obj = new SessionController();
                $user_obj->syncPermissions([]);
                $permissions_name = array();
                $permissions =  Role::findByName($role)->permissions;
                foreach ($permissions as $permission) {
                    //permission exists
                    //check if permission exists
                    $model_has_permission = DB::table("model_has_permissions")->where(["model_id" => $user_id, "permission_id" => $permission->id])->first();
                    if (is_null($model_has_permission)) {
                        DB::table("model_has_permissions")->insert(array(
                            "model_id" => $user_id,
                            "permission_id" => $permission->id,
                            "model_type" => 'App\User'
                        ));
                    }
                    //$user->givePermissionTo($permission->name);
                    array_push($permissions_name, $permission->name);
                }
                DB::table("employee_departments")->where(["user_id" => $user_id])->delete();
                foreach ($departments as $department) {
                    employee_departments::create(
                        array(
                            "user_id" => $user_obj->id,
                            "department_id" => $department
                        )
                    );
                }
                DB::commit();
                setAdminConnection();
                $user = DB::table("users")->where("id", auth()->user()->id)->first();
                DB::table("users")->where("id", $user_id)->update(
                    array(
                        "name" => trim($first_name) . ' ' . trim($last_name),
                        "email" => $email_address,
                        "sign_in_method" => $request->sign_in_method,
                        "phone" => $phone_number
                    )
                );
                setTenantConnection($user->current_database);
                return returnSuccessJson();
            }
        } catch (\Exception $e) {
            DB::rollback();
            return returnFailureJson($e->getMessage());
        }
    }
    public function revokePermissions($user, $permissions)
    {
        foreach ($permissions as $permission) {
            $user->revokePermissionTo($permission);
        }
        return true;
    }
    public function getIRFApprovers()
    {
        $irf_approvers_arr = array();
        $irf_approvers = User::leftJoin('user_roles', 'users.id', 'user_roles.user_id')
            ->where(["approver" => "yes", "aproves_irf" => "yes"])->select('name', 'users.id', 'role')->get()->toArray();
        $i = 1;
        foreach ($irf_approvers as $irf_approver) {
            array_push(
                $irf_approvers_arr,
                array(
                    "name" => $irf_approver["name"],
                    "id" => $irf_approver["id"],
                    "role" => $irf_approver["role"]
                )
            );
            $i++;
        }
        return response()->json($irf_approvers_arr);
    }
    public function getPOApprovers()
    {
        $po_approvers_arr = array();
        $po_approvers = User::leftJoin('user_roles', 'users.id', 'user_roles.user_id')
            ->where(["approver" => "yes", "approves_po" => "yes"])->select('name', 'users.id', 'role')->get()->toArray();
        $i = 1;
        foreach ($po_approvers as $po_approver) {
            array_push(
                $po_approvers_arr,
                array(
                    "name" => $po_approver["name"],
                    "id" => $po_approver["id"],
                    "role" => $po_approver["role"]
                )
            );
            $i++;
        }
        return response()->json($po_approvers_arr);
    }
    public function resetEmployeePassword(Request $request)
    {
        try {
            $pswd = \Illuminate\Support\Str::random("8");
            $user = User::find($request->id);
            $user->password = bcrypt(trim($pswd));
            $user->save();
            setAdminConnection();
            $user = DB::table("users")->where("id", $request->id)->first();
            DB::table("users")->where("id", $request->id)->update(array(
                "password" => bcrypt(trim($pswd))
            ));
            setTenantConnection($user->current_database);
            sendForgotPasswordEmail($request->email_address, "Password Reset");
            return returnSuccessJson();
            //send email
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }


    public function resetEmployeePasswordAdmin(Request $request)
    {
        try {
            $company_id = session('company_id');
            $company = DB::table("proc_main_db.company")->where("id", $company_id)->first();
            setTenantConnection($company->database_name);
            $pswd = \Illuminate\Support\Str::random("8");
            $user = User::find($request->id);
            $user->password = bcrypt(trim($pswd));
            $user->save();
            setAdminConnection();
            $user = DB::table("users")->where("id", $request->id)->first();
            DB::table("users")->where("id", $request->id)->update(array(
                "password" => bcrypt(trim($pswd))
            ));
            // get curret_database from company_id
            $company = DB::table("proc_main_db.company")->where("id", $company_id)->first();
            setTenantConnection($company->database_name);
            sendForgotPasswordEmail($request->email_address, "Password Reset");
            return returnSuccessJson();
        }
        catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }





    public function restoreUser(Request $request)
    {
        try {
            User::withTrashed()->find($request->id)->restore();
            log('1111');
            // get logged in user's company_id
            setAdminConnection();
            $user_id = $request->id;
            // get company id from current database
            $company_id = DB::table('company')->where('database_name', Auth::user()->current_database)->first()->id;

            $existing_user_account = DB::table('user_accounts')->where('user_id', $request->id)->where('company_id', $company_id)->first();
            if (is_null($existing_user_account)) {
                // Create new record in user_accounts table
                DB::table('user_accounts')->insert([
                    'user_id' => $user_id,
                    'company_id' => $company_id
                ]);
            } 
            return returnSuccessJson();
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }
    public function sendPasswordResetEmail($to_email, $subject)
    {
    }
}
