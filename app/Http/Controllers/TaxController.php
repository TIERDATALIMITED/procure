<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\taxes;
use App\Http\Controllers\Utils;

class TaxController extends Controller
{
    public function createTax()
    {
        return view('create_tax');
    }

    public function getAllTaxes()
    {
        return view('taxes');
    }

    public function saveTaxRate(Request $request)
    {
        $tax_name = $request->tax_name;
        $tax_val = $request->tax_val;

        //check if exists

        $tax_count = taxes::where(["name" => strtoupper($tax_name), "value" => $tax_val,"user_id" => auth()->user()->id])->get()->count();

        if($tax_count > 0){
            return back()->withErrors([
                "message" => "Tax rate already exists."
            ]);
        }
        else{
            $tax_obj = new taxes();

            $tax_obj->name = $tax_name;
            $tax_obj->value = $tax_val;
            $tax_obj->user_id = auth()->user()->id;

            $tax_obj->save();

            session()->flash("message","Success! New Tax rate created.");
            return redirect()->route("allTaxes");


        }

    }

    public function getTaxValue($tax_id)
    {
        $tax_entry = taxes::find($tax_id);

        return $tax_entry->value;
    }


    public function getArchivedTaxRates()
    {
        $taxes = taxes::onlyTrashed()->paginate(20);

        $response = [
            'pagination' => [
                'total' => $taxes->total(),
                'per_page' => $taxes->perPage(),
                'current_page' => $taxes->currentPage(),
                'last_page' => $taxes->lastPage(),
                'from' => $taxes->firstItem(),
                'to' => $taxes->lastItem()
            ],
            'data' => $taxes
        ];

        return response()->json($response);

    }

    public function getTaxRates()
    {
        $taxes = taxes::paginate(20);

        $response = [
            'pagination' => [
                'total' => $taxes->total(),
                'per_page' => $taxes->perPage(),
                'current_page' => $taxes->currentPage(),
                'last_page' => $taxes->lastPage(),
                'from' => $taxes->firstItem(),
                'to' => $taxes->lastItem()
            ],
            'data' => $taxes
        ];

        return response()->json($response);

    }

    public function getJsonTaxRates()
    {
        return taxes::all();
    }

    public function deleteTaxRate(Request $request)
    {
        try{
            taxes::find($request->tax_id)->delete();

            return returnSuccessJson();

        }
        catch (\Exception $e){
            return returnFailureJson($e->getMessage());
        }


    }
}
