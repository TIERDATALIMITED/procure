<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace  App\Exports;

use App\budget;
use App\irf_requests;
use App\po_taxes;
use App\purchase_order;
use App\purchase_order_approval_list;
use App\purchase_order_current_approvers;
use App\purchase_order_items;
use App\taxes;
use App\user_roles;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use App\User;
use Illuminate\Support\Arr;



class EmployeesExport implements FromCollection
{
    use Exportable;



    /**
     * Purchase Order constructor.
     * @param $budget
     * @param $supplier
     * @param $status
     * @param $requester
     * @param $duration
     * @param $payment_status
     * @param $delivery_status
     */
    public function __construct()
    {

    }


    public function collection()
    {
        $users = User::orderBy("name","asc")->get();

        $users_arr = array();

        foreach ($users as $user){

            setAdminConnection();

            $main_user = DB::table("users")->where("email", $user->email)->first();

            $last_login = DB::table("login_audits")->where("user_id", $user->id)->orderBy("created_at", "desc")->limit(1)->first();
            // info($main_user);

            setTenantConnection($main_user->current_database);

            $roles = Arr::flatten( user_roles::where(["user_id" => $user->id])->select("role")->get()->toArray());

            array_push($users_arr, array(
                "Date created" => $user->created_at,
                "Name" => $user->name,
                "Email" => $user->email,
                "Status" => $main_user->status,
                "Last Login Date" => is_null($last_login) ? "Not logged in" : $last_login->created_at,
                "Role" => implode(",", !empty($roles) ? $roles : array())
            ));

        }



        return collect($users_arr);
    }

    public function headings(): array
    {
        return [
            'Date created',
            'Name',
            'Email',
            'Status',
            'Last Login Date',
            'Role',
        ];
    }
}