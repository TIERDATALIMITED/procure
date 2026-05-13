<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace  App\Exports;

use App\irf_requests;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use App\User;
use Carbon\Carbon;
use App\external_requisition_current_approvers;
use App\external_requisition_approval_list;
use Illuminate\Support\Arr;

class ExternalRequisitionExport implements FromCollection
{
    use Exportable;

    private $from_date;
    private $to_date;
    private $status;
    private $irfs;

    /**
     * ExternalRequisitionExport constructor.
     * @param $from_date
     * @param $to_date
     * @param $status
     * @param $irfs
     */
    public function __construct($from_date, $to_date, $status, $irfs)
    {
        $this->from_date = $from_date;
        $this->to_date = $to_date;
        $this->status = $status;
        $this->irfs = $irfs;
    }


    public function collection()
    {

        $irf_arr = array();
        $user = User::find(auth()->user()->id);

        $irfs = array();



        if(auth()->user()->can("View Overral IRF")){
            if($this->status == "all"){
                $irfs = irf_requests::join('users','users.id','=','irf_requests.from_user_id')
                    ->join('departments','departments.id','=','irf_requests.department_id')
                    ->select("irf_requests.id","irf_requests.status","irf_no","date_of_request","name","department_name","departments.id as department_id","from_user_id")
                    ->orderBy("irf_requests.created_at","desc")
                    ->whereIn("irf_requests.id",$this->irfs)
                    ->get();
            }
            else {
                $irfs = irf_requests::join('users', 'users.id', '=', 'irf_requests.from_user_id')
                    ->join('departments', 'departments.id', '=', 'irf_requests.department_id')
                    ->select("irf_requests.id", "irf_requests.status", "irf_no", "date_of_request", "name", "department_name", "departments.id as department_id","from_user_id")
                    ->orderBy("irf_requests.created_at", "desc")
                    ->where(["irf_requests.status" => $this->status])
                    ->whereIn("irf_requests.id",$this->irfs)
                    ->get();
            }
        }
        else{
            if($this->status == "all"){
                $irfs = irf_requests::join('users','users.id','=','irf_requests.from_user_id')
                    ->join('departments','departments.id','=','irf_requests.department_id')
                    ->select("irf_requests.id","irf_requests.status","irf_no","date_of_request","name","department_name","departments.id as department_id","from_user_id")
                    ->orderBy("irf_requests.created_at","desc")
                    ->where(['from_user_id' => auth()->user()->id])
                    ->get();
            }
            else{
                $irfs = irf_requests::join('users','users.id','=','irf_requests.from_user_id')
                    ->join('departments','departments.id','=','irf_requests.department_id')
                    ->select("irf_requests.id","irf_requests.status","irf_no","date_of_request","name","department_name","departments.id as department_id","from_user_id")
                    ->where(['from_user_id' => auth()->user()->id])
                    ->where(["irf_requests.status" => $this->status])
                    ->orderBy("irf_requests.created_at","desc")
                    ->get();
            }
        }


        if(auth()->user()->id == 1){
            if($this->status == "all"){
                $irfs = irf_requests::join('users','users.id','=','irf_requests.from_user_id')
                    ->join('departments','departments.id','=','irf_requests.department_id')
                    ->select("irf_requests.id","irf_requests.status","irf_no","date_of_request","name","department_name","departments.id as department_id","from_user_id")
                    ->orderBy("irf_requests.created_at","desc")
                    ->get();
            }
            else{
                $irfs = irf_requests::join('users','users.id','=','irf_requests.from_user_id')
                    ->join('departments','departments.id','=','irf_requests.department_id')
                    ->select("irf_requests.id","irf_requests.status","irf_no","date_of_request","name","department_name","departments.id as department_id","from_user_id")
                    ->where(["irf_requests.status" => $this->status])
                    ->orderBy("irf_requests.created_at","desc")
                    ->get();
            }
        }



        foreach ($irfs as $irf){

            $status =  $irf->status;

            if($irf->status == "pending"){
                $next_approver = $this->getNextApprover($irf->id);


                if(count($next_approver) > 0){
                    $user_next_approver = User::find($next_approver[0]->user_id);

                    $status = $status." - ".$user_next_approver->name;
                }


            }

            array_push($irf_arr, array(
                $status,
                $irf->irf_no,
                $irf->name,
                $irf->department_name,
                Carbon::parse($irf->date_of_request)->format('d M Y'),
            ));
        }


        return collect($irf_arr);
    }

    public function getNextApprover($irf_id)
    {

        try{
            $approvers = Arr::flatten(external_requisition_current_approvers::where(["irf_id" => $irf_id])->select("user_id")->get()->pluck("user_id")->toArray());


            $approved = Arr::flatten(external_requisition_approval_list::where(["irf_id" => $irf_id,"action_type" => "approved"])->select("user_id")->get()->pluck("user_id")->toArray());

            $collection = collect($approvers);

            $not_approved = $collection->diff($approved)->toArray();



            if(count($not_approved) > 0){
                $user_id = collect($not_approved)->first();

                return external_requisition_current_approvers::where(["user_id" => $user_id,"irf_id" => $irf_id])->get();
            }
            else{
                return array();
            }
        }
        catch (\Exception $e){
            return array();
        }




    }
}