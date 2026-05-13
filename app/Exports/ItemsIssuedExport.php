<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace  App\Exports;


use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use App\inventory_items;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Http\Controllers\DepartmentController;
use App\User;
use App\department_inventory_issues;
use Carbon\Carbon;


class ItemsIssuedExport implements FromCollection, WithHeadings
{
    use Exportable;

    /**
     * ExternalRequisitionExport constructor.
     * @param $from_date
     * @param $to_date
     * @param $status
     * @param $irfs
     */
    public function __construct()
    {

    }


    public function collection()
    {

        $department_obj = new DepartmentController();

        $user = User::find(auth()->user()->id);
        $department_hod = $department_obj->getDepartmentHOD($user);

        $department_issues_arr = array();

        $department_issues = department_inventory_issues::leftJoin('users','department_inventory_issues.user_id','users.id')
            ->leftJoin('inventory_items','department_inventory_issues.item_id','inventory_items.id')
            ->select('item_name','product_code','quantity_issued','date_of_issue','name','issue_type','hospital_no')
            ->where(["department_id" => $department_hod[0]->id])
            ->get()->toArray();


        foreach ($department_issues as $department_issue){

            array_push($department_issues_arr, array(
                'Item name' => $department_issue["item_name"],
                'SKU' => $department_issue["product_code"],
                'Qty issued' => $department_issue["quantity_issued"],
                'Employee name' => $department_issue["name"],
                'Hospital No.' => $department_issue["hospital_no"],
                'Date of issue' => Carbon::parse($department_issue["date_of_issue"])->format('d M Y')
            ));
        }


        return collect($department_issues_arr);
    }

    public function headings(): array
    {
        return [
            'Item name',
            'SKU',
            'Qty issued',
            'Employee name',
            'Hospital No.',
            'Date of issue'
        ];
    }


}