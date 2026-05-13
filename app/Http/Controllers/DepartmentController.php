<?php

namespace App\Http\Controllers;

use App\department_budget;
use App\department_employees;
use App\employee_departments;
use App\external_requisition_approval_order;
use App\external_requisition_matrix;
use App\po_approval_order;
use App\po_requisition_matrix;
use Illuminate\Http\Request;
use App\department;
use App\Http\Controllers\Utils;
use Illuminate\Support\Facades\DB;
use App\User;
use Illuminate\Support\Arr;

class DepartmentController extends Controller
{


    public function createDepartment()
    {
        return view('create_department');
    }

    public function getAllDepartments()
    {
        return view('departments');
    }

    public function saveDepartment(Request $request)
    {

        try{
            DB::beginTransaction();

            $department_name = $request->department_name;
            $dept_code = $request->dept_code;
            $email_address = $request->email_address;
            $department_head = $request->department_head;
            $employees = $request->department_employees;
            //$warehouse = $request->warehouse;
            //$irf_approvals = $request->irf_approvals;
            //$po_approvals = $request->po_approvals;

            //check if department already exists

            $department_exists = department::where(["department_name" => strtoupper(trim($department_name)), "email_address" => strtoupper(trim($email_address))])->get()->count();

            //create a new department
            if($department_exists > 0){

                throw new \Exception("Department with the same name and email already exists.");
            }
            else{
                $department_obj = new department();

                $department_obj->department_name = strtoupper(trim($department_name));
                $department_obj->dept_code = $dept_code;
                $department_obj->email_address = strtoupper(trim($email_address));
                $department_obj->department_head_id = $department_head;
                //$department_obj->warehouse_id = $warehouse;
                $department_obj->user_id = auth()->user()->id;

                $department_obj->save();

                //save employees


                $department_employee_obj = new department_employees();

                $department_employee_obj->department_id = $department_obj->id;
                $department_employee_obj->user_id = auth()->user()->id;
                $department_employee_obj->employee_id = $department_head;

                $department_employee_obj->save();

                foreach ($employees as $employee){
                    $department_employee_obj = new department_employees();

                    $department_employee_obj->department_id = $department_obj->id;
                    $department_employee_obj->user_id = auth()->user()->id;
                    $department_employee_obj->employee_id = $employee;


                    $department_employee_obj->save();

                }


                /*if(count($irf_approvals) > 0){
                    $external_requisition_matrix_obj = new external_requisition_matrix();
                    $external_requisition_matrix_obj->number_of_approvers = count($irf_approvals);
                    $external_requisition_matrix_obj->department_id = $department_obj->id;

                    $external_requisition_matrix_obj->save();



                    $irf_approval_order = 1;

                    foreach ($irf_approvals as $irf_approval){

                        $external_requisition_approval_orders_obj = new external_requisition_approval_order();

                        $external_requisition_approval_orders_obj->user_id = $irf_approval["id"];
                        $external_requisition_approval_orders_obj->order = $irf_approval_order;
                        $external_requisition_approval_orders_obj->external_requisition_matrix_id = $external_requisition_matrix_obj->id;

                        $external_requisition_approval_orders_obj->save();

                        $irf_approval_order++;
                    }
                }


                if(count($po_approvals) > 0){
                    $po_matrix_obj = new po_requisition_matrix();
                    $po_matrix_obj->number_of_approvers = count($po_approvals);
                    $po_matrix_obj->department_id = $department_obj->id;

                    $po_matrix_obj->save();



                    $po_approval_order = 1;

                    foreach ($po_approvals as $po_approval){

                        $po_approval_orders_obj = new po_approval_order();

                        $po_approval_orders_obj->user_id = $po_approval["id"];
                        $po_approval_orders_obj->order = $po_approval_order;
                        $po_approval_orders_obj->po_matrix_id = $external_requisition_matrix_obj->id;

                        $po_approval_orders_obj->save();

                        $po_approval_order++;
                    }
                } */



            }

            DB::commit();

            return response()->json(array("status_code" => 200));
        }
        catch (\Exception $e){

            DB::rollBack();

            return response()->json(array("status_code" => 300,"message" => $e->getMessage()));
        }


    }


    public function updateDepartment(Request $request)
    {

        try{

            DB::beginTransaction();

            $department_details = $request->details;
            $department_employees = $request->department_employees;
            $department_budgets = $request->department_budgets;

            $department = department::find($department_details["department_id"]);
            $department->department_name = $department_details["department_name"];
            $department->email_address = $department_details["email_address"];
            $department->save();


            employee_departments::where("department_id", $department_details["department_id"])->delete();

            foreach ($department_employees as $employee){

                $department_employee_obj = new employee_departments();

                $department_employee_obj->department_id = $department_details["department_id"];
                $department_employee_obj->user_id = $employee;
                $department_employee_obj->save();

            }

            department_budget::where("department_id", $department_details["department_id"])->delete();

            foreach ($department_budgets as $department_budget){

                $department_budget_obj = new department_budget();

                $department_budget_obj->department_id =  $department_details["department_id"];
                $department_budget_obj->budget_id = $department_budget;
                $department_budget_obj->user_id = auth()->user()->id;

                $department_budget_obj->save();
            }


            DB::commit();

            return response()->json(array("status_code" => 200));



        }
        catch (\Exception $e){

            DB::rollBack();

            return response()->json(array("status_code" => 300,"message" => $e->getMessage()));
        }







    }

    public function removeDepartmentEmployee($employee_id)
    {

    }


    public function getAllDepartmentsJson()
    {


        $departments_arr = array();

        $departments = department::select('department_name','dept_code','email_address','departments.id')
            ->get();



        if(count($departments) > 0){

            foreach ($departments as $department){
                $department_details = array();


                $department_details["department_id"] = $department->id;
                $department_details["department_name"] = $department->department_name;
                $department_details["dept_code"] = $department->dept_code;
                $department_details["email_address"] = $department->email_address;

                $department_details["department_employees"] =  $this->getDepartmentEmployees($department->id);


                array_push($departments_arr, $department_details);



            }


        }

        return response()->json($departments_arr);
    }

    public function getEmployeeDepartments()
    {
        $department_ids = Arr::flatten(employee_departments::where("user_id", auth()->user()->id)->select("department_id")->get()->toArray());

        $departments = department::whereIn("id", $department_ids)->select("id as department_id", "department_name")->get();

        return response()->json($departments);
    }

    public function searchDepartment($keyword)
    {
        $departments_arr = array();

        $departments = department::select('department_name','dept_code','email_address','departments.id','department_head_id')
            ->where('department_name', 'like', '%' . $keyword.'%')
            ->paginate(10);

        if(count($departments) > 0){

            foreach ($departments as $department){
                $department_details = array();


                if($department->department_head_id > 0){
                    $department_head = User::where("id",$department->department_head_id)->get();

                    $department_details["department_head"] = $department_head[0]["name"];

                }
                else{

                    $department_details["department_head"] = "Not Assigned";

                }


                $department_details["department_id"] = $department->id;
                $department_details["department_name"] = $department->department_name;
                $department_details["dept_code"] = $department->dept_code;
                $department_details["email_address"] = $department->email_address;



                $department_details["department_employees"] = $this->getDepartmentEmployees($department->id);

                array_push($departments_arr, $department_details);

            }


        }

        $response = [
            'pagination' => [
                'total' => $departments->total(),
                'per_page' => $departments->perPage(),
                'current_page' => $departments->currentPage(),
                'last_page' => $departments->lastPage(),
                'from' => $departments->firstItem(),
                'to' => $departments->lastItem()
            ],
            'data' => $departments_arr
        ];


        return response()->json($response);
    }

    public function getAllDepartmentsPaginated()
    {
        $departments_arr = array();

        $departments = department::select('department_name','dept_code','email_address','departments.id','department_head_id')
            ->paginate(20);


        if(count($departments) > 0){

            foreach ($departments as $department){
                $department_details = array();

                $department_details["department_id"] = $department->id;
                $department_details["department_name"] = $department->department_name;
                $department_details["dept_code"] = $department->dept_code;
                $department_details["email_address"] = $department->email_address;


                $department_details["department_employees"] = $this->getDepartmentEmployees($department->id);

                array_push($departments_arr, $department_details);

            }


        }

        $response = [
            'pagination' => [
                'total' => $departments->total(),
                'per_page' => $departments->perPage(),
                'current_page' => $departments->currentPage(),
                'last_page' => $departments->lastPage(),
                'from' => $departments->firstItem(),
                'to' => $departments->lastItem()
            ],
            'data' => $departments_arr
        ];


        return response()->json($response);
    }

    public function getArchivedDepartmentsPaginated()
    {
        $departments_arr = array();

        $departments = department::select('department_name','dept_code','email_address','departments.id','department_head_id')->onlyTrashed()
            ->paginate(20);


        if(count($departments) > 0){

            foreach ($departments as $department){
                $department_details = array();

                $department_details["department_id"] = $department->id;
                $department_details["department_name"] = $department->department_name;
                $department_details["dept_code"] = $department->dept_code;
                $department_details["email_address"] = $department->email_address;


                $department_details["department_employees"] = $this->getDepartmentEmployees($department->id);

                array_push($departments_arr, $department_details);

            }


        }

        $response = [
            'pagination' => [
                'total' => $departments->total(),
                'per_page' => $departments->perPage(),
                'current_page' => $departments->currentPage(),
                'last_page' => $departments->lastPage(),
                'from' => $departments->firstItem(),
                'to' => $departments->lastItem()
            ],
            'data' => $departments_arr
        ];


        return response()->json($response);
    }

    public function getDepartmentEmployees($department_id)
    {
        return department_employees::join('users','users.id','=','department_employees.employee_id')
            ->select('name','users.id')
            ->groupBy('users.id')
            ->where(["department_id" => $department_id])->get()->toArray();
    }

    public function deleteDepartment(Request $request)
    {

        DB::beginTransaction();

        try {

            $department = department::find($request->department_id);

            $department->delete();


            department_employees::where(["department_id" => $request->department_id])->delete();


            DB::commit();

            return response()->json(array("statusCode" => 200));

        }
        catch (\Exception $e){
            DB::rollback();

            return response()->json(array("statusCode" => 300, "message" => $e->getMessage()));

        }

    }

    public function getHoDId($user_id)
    {
        $department_employee = department_employees::where(["employee_id" => $user_id])->get();

        if(count($department_employee) < 1){
            throw new \Exception("Head of department does not exist yet");
        }
        else{

            $department_id = department_employees::where(["employee_id" => $user_id])->pluck("department_id");

            $department = department::find($department_id[0]);
            return $department->department_head_id;
        }

    }

    public function getDepartmentHOD($user)
    {
        return department::where(["department_head_id" => $user->id])->get();

    }

    public function editDepartment($department_id)
    {

        $department = department::find($department_id);

        try{
            if($department->department_name != ""){

                return view('edit_department',compact('department'));

            }
            else{
                return back()->withErrors([
                    "message" => "Department not found."
                ]);
            }
        }
        catch (\Exception $e){
            return back()->withErrors([
                "message" => "Department not found."
            ]);
        }


    }

    public function getDepartmentDetails($department_id)
    {
        $department_details = array();

        $department = department::select('department_name','dept_code','email_address','departments.id','department_head_id','warehouse_id')
            ->where('departments.id',$department_id)
            ->first();


        if(!is_null($department)){

            $department_details["details"]["department_id"] = $department->id;
            $department_details["details"]["department_name"] = $department->department_name;
            $department_details["details"]["email_address"] = $department->email_address;

            $department_details["department_employees"] = Arr::flatten(employee_departments::select('user_id')
                ->where(["department_id" => $department->id])->get()->toArray());

            $department_details["department_budgets"] = Arr::flatten(department_budget::where("department_id", $department->id)->select("budget_id")->get()->toArray());


        }
        else{
            $department_details["status_code"] = 300;

        }

        return response()->json($department_details);
    }

}
