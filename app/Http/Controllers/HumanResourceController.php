<?php

namespace App\Http\Controllers;

use App\desks;
use App\schedule_dates;
use App\schedule_days;
use App\schedules;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HumanResourceController extends Controller
{
    public function index()
    {
        return view("human_resource");
    }

    public function addDesk(Request $request)
    {
        try{

            $desk_exists = desks::where("desk_name", $request->desk_name)->count();

            if($desk_exists < 1){
                desks::create($request->all());

                return returnSuccessJson();
            }
            else{
                throw new \Exception("Desk with the same name already exists");
            }
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function deleteDesk(Request $request)
    {
        try{
            desks::where("id", $request->id)->delete();

            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getDesks()
    {
        return response()->json(desks::all());
    }

    public function getSchedulePage()
    {
        return view("create_schedule");
    }

    public function saveSchedule(Request $request)
    {
        try{


            $schedule = array(
                "user_id" => $request->user_id,
                "start_date" => $request->start_date,
                "end_date" => $request->end_date ,
                "desk_id" => $request->desk_id
            );

            $schedule_id = schedules::create($schedule)->id;

            $days = $request->days;

            foreach ($days as $day){
                $schedule_day_id = schedule_days::create(
                    array(
                        "schedule_id" => $schedule_id,
                        "day" => $day["name"]
                    ))->id;

                $startDate = Carbon::parse($request->start_date)->next($day["id"]);

                $endDate = Carbon::parse($request->end_date);

                for ($date = $startDate; $date->lte($endDate); $date->addWeek()){

                    schedule_dates::create(
                        array(
                            "shift_date" => $date->toDateString(),
                            "user_id" => $request->user_id,
                            "schedule_day_id" => $schedule_day_id
                        )

                    );

                }
            }



            return returnSuccessJson();
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }
    }

    public function getSchedules()
    {
        $schedules = schedules::join("desks","desks.id","schedules.desk_id")
                                ->join("users","users.id","schedules.user_id")
                                ->select("start_date","end_date","name","desk_name","schedules.id")
                                ->get();
        $schedules_arr = array();

        foreach($schedules as $schedule){
            $schedule_days = schedule_days::where("schedule_id", $schedule->id)->get()->toArray();

            array_push($schedules_arr, array(
                    "start_date" => Carbon::parse($schedule->start_date)->format("d M y"),
                    "end_date" => Carbon::parse($schedule->end_date)->format("d M y") ,
                    "name" => $schedule->name,
                    "desk_name" => $schedule->desk_name,
                    "id" => $schedule->id,
                    "days" => $schedule_days
                )
            );
        }

        return response()->json($schedules_arr);
    }

    public function getCalendarSchedules()
    {
        $schedule_dates = schedule_dates::join("users","users.id","schedule_dates.user_id")->select("name as title","shift_date as date")->get();

        return response()->json($schedule_dates);
    }

    public function deleteSchedule(Request $request)
    {
        try{

        }
        catch (\Exception $e){

        }

    }
}
