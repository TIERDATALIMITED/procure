<?php

namespace App\Http\Controllers;

use App\department;
use Illuminate\Http\Request;
use App\warehouses;
use App\Http\Controllers\Utils;
use Illuminate\Support\Facades\DB;

class WarehouseController extends Controller
{
    public function getWarehouses()
    {
        return view('warehouse');
    }

    public function createWarehouse()
    {
        return view('create_warehouse');
    }

    public function saveWarehouse(Request $request)
    {
        try{
            $warehouse_name = trim(strtoupper($request->warehouse_name));
            $warehouse_type = $request->warehouse_type;

            $warehouse_count = warehouses::where(["name" => $warehouse_name,"warehouse_type" => $warehouse_type,"user_id" => auth()->user()->id])->get()->count();


            if($warehouse_count > 0){

                throw new \Exception("Warehouse already exists.");

            }
            else{
                $warehouse_obj = new warehouses();

                $warehouse_obj->name = $warehouse_name;
                $warehouse_obj->warehouse_type = $warehouse_type;
                $warehouse_obj->user_id = auth()->user()->id;

                $warehouse_obj->save();

                return returnSuccessJson();

            }
        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }



    }

    public function getWarehousesJson(){
        return response()->json( warehouses::all());
    }

    public function deleteWarehouse(Request $request)
    {
        $warehouse_entry = warehouses::find($request->warehouse_id);

        $warehouse_entry->delete();

        return response()->json(array('statusCode' => 200));

    }

    public function editWarehouse($warehouse_id)
    {
        return view("edit_warehouse");
    }

    public function getWarehouseDetails($warehouse_id)
    {
        $warehouse = warehouses::find($warehouse_id);

        return response()->json(array("status_code" => 200,"details" => $warehouse));
    }

    public function getFreeMiniWarehouses()
    {

        $free_warehouses = warehouses::where(["warehouse_type" => "mini"])->get()->toArray();

        return response()->json($free_warehouses);
    }

    public function updateWarehouse(Request $request)
    {
        $warehouse_name = trim(strtoupper($request->warehouse_name));
        $warehouse_type = $request->warehouse_type;
        $warehouse_id = $request->id;



        $warehouse_count = warehouses::where(["name" => $warehouse_name,"warehouse_type" => $warehouse_type, "id" => $warehouse_id])->get()->count();

        if($warehouse_count < 1){

            try{

                DB::beginTransaction();

                $warehouse_obj = warehouses::find($warehouse_id);
                $warehouse_obj->name = $warehouse_name;
                $warehouse_obj->warehouse_type = $warehouse_type;
                $warehouse_obj->save();

                DB::commit();

                return response()->json(array("status_code" => 200));
            }
            catch (\Exception $e){
                return response()->json(array("status_code" => 300,"message" => $e));
            }


        }


    }
}
