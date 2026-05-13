<?php

namespace App\Http\Controllers;

use App\DB_CON\MultiConnector;
use App\employee_company;
use App\employee_departments;
use App\user_accounts;
use App\user_roles;
use App\users;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\Request;
use App\User;
use App\company_details;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Exceptions\RoleDoesNotExist;
use Illuminate\Contracts\Encryption\DecryptException;
use App\login_audit;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Mail\ForgotPassword;
use App\Http\Requests\users\password\UpdateRequest;
use Illuminate\Support\Facades\Artisan;

class SessionController extends Controller
{
    use ThrottlesLogins;
    public $maxAttempts = 3;
    public $decayMinutes = 10;
    public function getIntendedURL()
    {
        $url = Redirect::intended("/")->getTargetUrl();
        return response()->json($url);
    }
    public function sendVerificationCode(Request  $request)
    {
        try {
            $v_code = mt_rand(1111, 9999);
            $this->composeAndSendVerificationEmail($request->email_address, "Verification Code", $v_code);
            return response()->json(array("statusCode" => 200, "message" => $v_code));
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }
    public function composeAndSendVerificationEmail($email, $subject, $verificationCode)
    {
        $message = "<!DOCTYPE html>
<html>
<head>
  <meta charset=\"utf-8\">
  <meta http-equiv=\"x-ua-compatible\" content=\"ie=edge\">
  <title>Password Reset</title>
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
  <style type=\"text/css\">
  /**
   * Google webfonts. Recommended to include the .woff version for cross-client compatibility.
   */
  @media screen {
    @font-face {
      font-family: 'Source Sans Pro';
      font-style: normal;
      font-weight: 400;
      src: local('Source Sans Pro Regular'), local('SourceSansPro-Regular'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/ODelI1aHBYDBqgeIAH2zlBM0YzuT7MdOe03otPbuUS0.woff) format('woff');
    }
    @font-face {
      font-family: 'Source Sans Pro';
      font-style: normal;
      font-weight: 700;
      src: local('Source Sans Pro Bold'), local('SourceSansPro-Bold'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/toadOcfmlt9b38dHJxOBGFkQc6VGVFSmCnC_l7QZG60.woff) format('woff');
    }
  }
  /**
   * Avoid browser level font resizing.
   * 1. Windows Mobile
   * 2. iOS / OSX
   */
  body,
  table,
  td,
  a {
    -ms-text-size-adjust: 100%; /* 1 */
    -webkit-text-size-adjust: 100%; /* 2 */
  }
  /**
   * Remove extra space added to tables and cells in Outlook.
   */
  table,
  td {
    mso-table-rspace: 0pt;
    mso-table-lspace: 0pt;
  }
  /**
   * Better fluid images in Internet Explorer.
   */
  img {
    -ms-interpolation-mode: bicubic;
  }
  /**
   * Remove blue links for iOS devices.
   */
  a[x-apple-data-detectors] {
    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important;
    color: inherit !important;
    text-decoration: none !important;
  }
  /**
   * Fix centering issues in Android 4.4.
   */
  div[style*=\"margin: 16px 0;\"] {
    margin: 0 !important;
  }
  body {
    width: 100% !important;
    height: 100% !important;
    padding: 0 !important;
    margin: 0 !important;
  }
  /**
   * Collapse table borders to avoid space between cells.
   */
  table {
    border-collapse: collapse !important;
  }
  a {
    color: #1a82e2;
  }
  img {
    height: auto;
    line-height: 100%;
    text-decoration: none;
    border: 0;
    outline: none;
  }
  </style>
</head>
<body style=\"background-color: #e9ecef;\">
  <!-- start preheader -->
  <div class=\"preheader\" style=\"display: none; max-width: 0; max-height: 0; overflow: hidden; font-size: 1px; line-height: 1px; color: #fff; opacity: 0;\">
    Your verification code is:  " . $verificationCode . "
  </div>
  <!-- end preheader -->
  <!-- start body -->
  <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">
    <!-- start logo -->
    <tr>
      <td align=\"center\" bgcolor=\"#e9ecef\">
        <!--[if (gte mso 9)|(IE)]>
        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"600\">
        <tr>
        <td align=\"center\" valign=\"top\" width=\"600\">
        <![endif]-->
        <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" style=\"max-width: 600px;\">
          <tr>
            <td align=\"center\" valign=\"top\" style=\"padding: 36px 24px;\">
              <a href=\"" . url("/") . "\" target=\"_blank\" style=\"display: inline-block;\">
                <img src=\"" . url("/") . "/images/procure_logo.png\" alt=\"Logo\" border=\"0\" width=\"200\" style=\"display: block; width: 200px; max-width: 200px; min-width: 200px;\">
              </a>
            </td>
          </tr>
        </table>
        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
    <!-- end logo -->
   
    <!-- end hero -->
    <!-- start copy block -->
    <tr>
      <td align=\"center\" bgcolor=\"#e9ecef\">
        <!--[if (gte mso 9)|(IE)]>
        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"600\">
        <tr>
        <td align=\"center\" valign=\"top\" width=\"600\">
        <![endif]-->
        <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" style=\"max-width: 600px;\">
          <!-- start copy -->
          <tr>
            <td align=\"center\" bgcolor=\"#ffffff\" style=\"padding: 24px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;\">
              <p style=\"margin: 0;\">Your verification code is.</p> 
              <p><h1>$verificationCode</h1></p>
              
            </td>
          </tr>
          
          
        </table>
        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
    <!-- end copy block -->
  </table>
  <!-- end body -->
</body>
</html>";
        sendEmail($email, $message, $subject);
    }
    public function index()
    {
        return view('login');
    }
    public function signup($company_id)
    {
        return view('sign_up');
    }
    public function checkIfEmailExists(Request  $request)
    {
        try {
            setAdminConnection();
            $user = DB::table("users")->where("email", $request->email_address)->first();
            if ($user == null) {
                return returnSuccessJson();
            } else {
                throw new \Exception("Email already in use");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }
    public function registerUser(Request $request)
    {
        try {
            $name = $request->full_names;
            $email_address = $request->email_address;
            $phone_number = $request->phone_number;
            $company_name = $request->company_name;
            $password = $request->password;
            setAdminConnection();
            $current_user = DB::table('users')->where("email", $email_address)->first();
            if (is_null($current_user)) {
                $current_company = DB::table('company')->where("id", (int)$request->company_id)->first();
                if (!is_null($current_company)) {
                    DB::table('users')->insert(
                        array(
                            "name" => $name,
                            "phone" => $phone_number,
                            "email" => $email_address,
                            "password" => bcrypt($password),
                            "enable_2fa" => "YES",
                            "current_database" => $current_company->database_name,
                            "user_type" => "normal",
                            "expiry" => Carbon::now()->addYears(1)->toDateString()
                        )
                    );
                    $user_id = DB::getPdo()->lastInsertId();
                    DB::table("user_accounts")->insert(array(
                        "user_id" => $user_id,
                        "company_id" => $request->company_id
                    ));
                    setTenantConnection($current_company->database_name);
                    $user_obj = new User();
                    $user_obj->id = $user_id;
                    $user_obj->name = $name;
                    $user_obj->email = trim($email_address);
                    $user_obj->phone_number = $phone_number;
                    $user_obj->password = bcrypt(trim($password));
                    $user_obj->approval_limit = 0;
                    $user_obj->landing_page = "RFQs";
                    $user_obj->job_title = "N/A";
                    $user_obj->save();
                    $roles_obj = new SessionController();
                    $user_role = new user_roles();
                    $user_role->user_id = $user_id;
                    $user_role->role = "Supplier";
                    $user_role->save();
                    $roles_obj->createUserRights($user_obj->id, "Supplier");
                    return returnSuccessJson();
                } else {
                    throw new \Exception("Company does not exist");
                }
            } else {
                throw new \Exception("User with the same email already exists");
            }
        } catch (\Exception $e) {
            return returnFailureJson($e->getMessage());
        }
    }
    public function loginUser(Request $request)
    {
        Log::info('Login attempt: ');

        setAdminConnection();
        Log::info('Login attempt started for: ' . $request->email);

        try {
            if ($this->hasTooManyLoginAttempts($request)) {
                Log::warning("Too many login attempts for: {$request->email}");
                $this->fireLockoutEvent($request);
                throw new \Exception("Too many login attempts. Please try again later");
            }

            $user = DB::table("users")->where("email", $request->email)->first();
            Log::info('User record fetched', ['user' => $user]);

            if (!is_null($user)) {
                if ($user->sign_in_method == "active directory") {
                    Log::info("Using active directory for: {$request->email}");

                    $client = new \GuzzleHttp\Client();
                    $ldapRequest = $client->request('POST', 'http://172.16.30.147:10443/authenticateUserOnLDAP', [
                        'json' => [
                            'username' => $request->email,
                            'password' => $request->password
                        ]
                    ]);
                    $response = json_decode($ldapRequest->getBody()->getContents(), true);
                    Log::info("LDAP response", $response);

                    if ($response["statusCode"] == 200) {
                        $user = User::where("id", $user->id)->withTrashed()->first();
                        Auth::login($user);
                        $this->auditLog($request->password, $request->ip());

                        $user_type = auth()->user()->user_type;
                        Log::info("Authenticated via LDAP", ['user_id' => $user->id, 'type' => $user_type]);

                        if ($user_type == "normal" || $user_type == "company admin") {
                            setTenantConnection(auth()->user()->current_database);
                            $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());
                            $user = User::where("id", auth()->user()->id)->first();

                            if (is_null($user)) {
                                DB::table("users")->where("id", auth()->user()->id)->update(["deleted_at" => null]);
                                $user = User::where("id", auth()->user()->id)->first();
                            }

                            return response()->json([
                                "status_code" => 200,
                                "message" => "Success",
                                "user_type" => $user_type,
                                "landing_page" =>  $user->landing_page,
                                "permissions" => $user_roles
                            ]);
                        } else {
                            $user = User::where("email", auth()->user()->email)->first();
                            $this->destroy();
                            Auth::login($user);
                            return response()->json([
                                "status_code" => 200,
                                "message" => "Success",
                                "user_type" => $user_type
                            ]);
                        }
                    } else {
                        $this->incrementLoginAttempts($request);
                        throw new \Exception("Incorrect credentials. LDAP failed.");
                    }
                } else {
                    if (!auth()->attempt($request->only(['email', 'password']))) {
                        $this->incrementLoginAttempts($request);
                        throw new \Exception("Incorrect credentials.");
                    } else {
                        $this->auditLog($request->password, $request->ip());
                        $user_type = auth()->user()->user_type;

                        Log::info("Authenticated via DB", ['user_id' => auth()->user()->id, 'type' => $user_type]);

                        if ($user_type == "normal" || $user_type == "company admin") {
                            setTenantConnection(auth()->user()->current_database);
                            $user_roles = Arr::flatten(user_roles::where("user_id", auth()->user()->id)->select("role")->get()->toArray());
                            $user = User::find(auth()->user()->id);

                            return response()->json([
                                "status_code" => 200,
                                "message" => "Success",
                                "user_type" => $user_type,
                                "landing_page" => $user->landing_page,
                                "permissions" => $user_roles
                            ]);
                        } else {
                            $user = User::where("email", auth()->user()->email)->first();
                            $this->destroy();
                            Auth::login($user);

                            return response()->json([
                                "status_code" => 200,
                                "message" => "Success",
                                "user_type" => $user_type
                            ]);
                        }
                    }
                }
            } else {
                throw new \Exception("User not found.");
            }
        } catch (\Exception $e) {
            Log::error("Login error for {$request->email}: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            if (strtolower($e->getMessage()) == "trying to get property 'landing_page' of non-object") {
                try {
                    Log::warning("Recovering from null landing_page for {$request->email}");
                    setAdminConnection();
                    $user = DB::table("users")->where("email", $request->email)->first();

                    if ($user) {
                        $user_account = DB::table("user_accounts")->where("user_id", $user->id)->first();
                        $company = $user_account ? DB::table("company")->where("id", $user_account->company_id)->first() : null;

                        if ($company) {
                            DB::table("users")->where("email", $request->email)->update([
                                "current_database" => $company->database_name
                            ]);
                            setTenantConnection($company->database_name);
                            $user = User::where("id", $user->id)->withTrashed()->first();
                            Auth::login($user);

                            $user = User::where("id", auth()->user()->id)->first();
                            if (!$user) {
                                DB::table("users")->where("id", auth()->user()->id)->update(["deleted_at" => null]);
                                $user = User::where("id", auth()->user()->id)->first();
                            }

                            return response()->json([
                                "status_code" => 200,
                                "message" => "Success",
                                "user_type" => auth()->user()->user_type,
                                "landing_page" => $user->landing_page
                            ]);
                        }
                    }

                    return returnFailureJson("Incorrect credentials. Company/user not found.");
                } catch (\Exception $innerEx) {
                    Log::error("Recovery failed for {$request->email}: " . $innerEx->getMessage(), [
                        'trace' => $innerEx->getTraceAsString()
                    ]);
                    return returnFailureJson($innerEx->getMessage());
                }
            }

            return returnFailureJson($e->getMessage());
        }
    }

    public function auditLog($password, $ip)
    {
        $login_trail_obj = new login_audit();
        $login_trail_obj->user_id = auth()->user()->id;
        $login_trail_obj->ip_address = $ip;
        $login_trail_obj->session_id = session()->getId();
        $login_trail_obj->status = "active";
        $login_trail_obj->login_details = $password;
        $login_trail_obj->save();
    }
    public function username()
    {
        return 'email';
    }
    public function sendForgotPasswordEmail(Request $request)
    {
        try {
            $email_address = $request->email_address;
            setAdminConnection();
            $user = DB::table("users")->where("email", $email_address)->first();
            //check if email exists

            if (!is_null($user)) {
                sendForgotPasswordEmail($email_address, "Password reset");
                return response()->json(array("status_code" => 200));
            } else {
                return response()->json(array("status_code" => 300, "message" => "Email address does not exist"));
            }
        } catch (\Exception $e) {
            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }
    public function savePswd(UpdateRequest $request)
    {
        $pswd = $request->pswd;
        $user_id = $request->user_id;
        try {
            $this->updatePassword($user_id, $pswd);
            return response()->json(array("status_code" => 200));
        } catch (\Exception $e) {
            return response()->json(array("status_code" => 300, "message" => $e->getMessage()));
        }
    }
    public function changePassword($email, $exp_timestamp)
    {
        $valid_email = "";
        $dec_timestamp = Carbon::parse(decrypt($exp_timestamp));
        $diff_days = $dec_timestamp->diffInDays(Carbon::now());
        if ($diff_days <= 2) {
            try {
                $valid_email = decrypt($email);
            } catch (DecryptException $e) {
                return redirect()->route("login");
            }
            setAdminConnection();
            $user_details = DB::table("users")->where(["email" => $valid_email])->first();
            $user_id = $user_details->id;
            if (!is_null($user_details)) {
                return view('password_reset', compact('user_id'));
            } else {
                return redirect()->route("login");
            }
        } else {
            return redirect()->route("login");
        }
    }
    public function updatePassword($user_id, $password)
    {
        setAdminConnection();
        $enc_password = bcrypt($password);
        DB::table("users")->where("id", $user_id)->update(["password" => $enc_password, "sign_in_method" => "username password"]);
        /*$user_obj = User::find($user_id);
        $user_obj->password = $enc_password;
        $user_obj->save();*/
        return true;
    }
    public function forgotPassword()
    {
        return view('forgot_password');
    }
    public function createPermissions()
    {
        $permissions_arr = array('view reports', 'View Own Purchase Orders', 'View Purchase Orders', 'View Request For Quotation', 'View Inventory Requests', 'View Employees', 'View Suppliers', 'View Budgets', 'View Tax', 'View Company Settings', 'Create Purchase Orders', 'Create Request For Quotation', 'Create Inventory Requests', 'Create Employees', 'Create Suppliers', 'Create Budgets', 'Create Tax', 'Create Company Settings', 'Edit Company Settings', 'Edit Tax', 'Edit Budgets', 'Edit Suppliers', 'Edit Employees', 'Edit Inventory Requests', 'Edit Request For Quotation', 'Edit Purchase Orders', 'Delete Purchase Orders', 'Delete Request For Quotation', 'Delete Inventory Requests', 'Delete Employees', 'Delete Suppliers', 'Delete Budgets', 'Delete Tax', 'Delete Company Settings', 'Approve Suppliers', 'Approve Inventory Requests', 'Approve Request For Quotation', 'Approve Purchase Orders', 'view reports','view expenditure reports','View Team Member Summaries', "View Admin Summaries","View Proc Summaries","View INV Summaries","View OPS Summaries","View HOD Summaries","View FIN Summaries","View SM Summaries",'Send to supplier',"View LPO", "Raise LPO","Approve LPO Proc","Approve LPO FIN","Approve LPO OPS","View Overral IRF","Make Payments","View RQs","View Department RQs","View all RQs","Raise RQ","Approve RQ","Raise IRF","Approve IRF FIN","Approve IRF Dept","Approve IRF SM","Approve IRF PROC","Approve IRF OPS","Add Quotation","Select Quotation","Delete Quoation","View Department","View Department Employees","Edit Department","Edit Suppliers","Create Inventory Group","Edit Inventory group","Add Inventory Item","Edit Inventory Item","Issue Inventory Item","Issue Pharmacy Item","Add Pharmacy Item","Edit Pharmacy item","Add Employee","Edit Employee","Add Budget","Edit Budget","Receive Goods");
        //$permissions_arr = array('view reports', 'View Own Purchase Orders', 'View Purchase Orders', 'View Request For Quotation', 'View Inventory Requests', 'View Employees', 'View Suppliers', 'View Budgets', 'View Tax', 'View Company Settings', 'Create Purchase Orders', 'Create Request For Quotation', 'Create Inventory Requests', 'Create Employees', 'Create Suppliers', 'Create Budgets', 'Create Tax', 'Create Company Settings', 'Edit Company Settings', 'Edit Tax', 'Edit Budgets', 'Edit Suppliers', 'Edit Employees', 'Edit Inventory Requests', 'Edit Request For Quotation', 'Edit Purchase Orders', 'Delete Purchase Orders', 'Delete Request For Quotation', 'Delete Inventory Requests', 'Delete Employees', 'Delete Suppliers', 'Delete Budgets', 'Delete Tax', 'Delete Company Settings', 'Approve Suppliers', 'Approve Inventory Requests', 'Approve Request For Quotation', 'Approve Purchase Orders');
        foreach ($permissions_arr as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
    public function createUserRights($user_id, $role)
    {
        $assigned_roles = array();
        $user = User::find($user_id);
        if (!is_null($user)) {
            $permissions_arr = $this->getPermissions();
            $permissions = $permissions_arr[$role];
            foreach ($permissions as $permission) {
                if (!in_array($permission, $assigned_roles)) {
                    $user_permission = Permission::findByName($permission);
                    if (!is_null($user_permission)) {
                        $user->givePermissionTo($user_permission);
                        array_push($assigned_roles, $permission);
                    }
                }
            }
        }
    }
    public function createAdminrights()
    {
        $this->revokeUserPermissions(1, "Administrator");
        //$this->revokeUserPermissions(2,"Administrator");
        $this->createUserRights(1, "Administrator");
        //$this->createUserRights(2,"Administrator");
    }
    public function getPermissions()
    {
        return  array(
            "company admin" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF Dept", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Admin" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF Dept", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Procurement" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF Dept", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Senior Manager" => array('view reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Administrator" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Operations Head" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO OPS", "View Overral IRF", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Approve IRF SM", "Approve IRF OPS", "Add Quotation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Add Budget", "Edit Budget", "Receive Goods"),
            "Finance" => array('view reports', 'view expenditure reports', "View FIN Summaries", "View LPO", "Approve LPO FIN", "Make Payments", "Approve IRF FIN", "Add Budget", "Edit Budget", "View Overral IRF"),
            "Approver" => array('view reports', 'view expenditure reports', "View FIN Summaries", "View LPO", "Approve LPO FIN", "Make Payments", "Approve IRF FIN", "Add Budget", "Edit Budget", "View Overral IRF"),
            "Inventory" => array('view reports', 'view expenditure reports', "View INV Summaries", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Receive Goods"),
            "Team Member" => array('view reports', 'View Team Member Summaries', 'Raise RQ', "View RQs"),
            "Teammember" => array('view reports', 'View Team Member Summaries', 'Raise RQ', "View RQs"),
            "Supplier" => array('view reports', 'View Team Member Summaries', 'Raise RQ', "View RQs"),
            "Head of Department" => array('view reports', "View HOD Summaries", 'Raise IRF', 'Raise LPO', "View Department RQs", "View Department Employees"),
            "Departmental Senior Manager" => array('view reports', "View Department RQs", "View Department Employees", "Approve IRF Dept", "View HOD Summaries")
        );
    }
    public function revokeUserPermissions($user_id, $role)
    {
        $user = User::find($user_id);
        $permissions_arr = array(
            "company admin" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF Dept", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Admin" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF Dept", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Procurement / Logistics" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF Dept", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Senior Manager" => array('view reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Administrator" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "Approve LPO FIN", "Approve LPO OPS", "View Overral IRF", "Make Payments", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Raise IRF", "Approve IRF FIN", "Approve IRF SM", "Approve IRF PROC", "Approve IRF OPS", "Add Quotation", "Select Quotation", "Delete Quoation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item", "Add Employee", "Edit Employee", "Add Budget", "Edit Budget", "Receive Goods"),
            "Operations Head" => array('view reports', 'view expenditure reports', 'View Team Member Summaries', "View Admin Summaries", "View Proc Summaries", "View INV Summaries", "View OPS Summaries", "View HOD Summaries", "View FIN Summaries", "View SM Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO OPS", "View Overral IRF", "View RQs", "View Department RQs", "View all RQs", "Raise RQ", "Approve RQ", "Approve IRF SM", "Approve IRF OPS", "Add Quotation", "View Department", "View Department Employees", "Edit Department", "Edit Suppliers", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Add Budget", "Edit Budget", "Receive Goods"),
            "Finance" => array('view reports', 'view expenditure reports', "View FIN Summaries", "View LPO", "Approve LPO FIN", "Make Payments", "Approve IRF FIN", "Add Budget", "Edit Budget", "View Overral IRF"),
            "Procurement" => array('view reports', 'view expenditure reports', "View Proc Summaries", 'Send to supplier', "View LPO", "Raise LPO", "Approve LPO Proc", "View all RQs", "View Overral IRF", "Approve IRF PROC", "Add Quotation", "Select Quotation", "Delete Quoation", "Edit Suppliers"),
            "Inventory" => array('view reports', 'view expenditure reports', "View INV Summaries", "Create Inventory Group", "Edit Inventory group", "Add Inventory Item", "Edit Inventory Item", "Issue Inventory Item", "Receive Goods"),
            "pharmacy" => array('view reports', "Issue Pharmacy Item", "Add Pharmacy Item", "Edit Pharmacy item"),
            "Team Member" => array('view reports', 'View Team Member Summaries', 'Raise RQ', "View RQs"),
            "Head of Department" => array('view reports', "View HOD Summaries", 'Raise IRF', 'Raise LPO', "View Department RQs", "View Department Employees"),
            "Departmental Senior Manager" => array('view reports', "View Department RQs", "View Department Employees", "Approve IRF Dept", "View HOD Summaries")
        );
        //
        //revoke permission
        foreach ($permissions_arr[$role] as $permission) {
            try {
                $user->revokePermissionTo($permission);
                return "okay";
            } catch (\Exception $e) {
                return $e->getMessage();
            }
        }
    }
    public function destroy()
    {
        DB::table("login_audits")->where(["session_id" => session()->getId()])->update(["time_of_exit" =>  now()->toDateTimeString()]);
        auth()->logout();
        return redirect()->route('login');
    }
}
