<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarFuelType;
use App\Models\CarGarage;
use App\Models\CarExpenseType;
use DB;
use Auth;

class CarFuelTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new CarFuelType;

        $request->name = Request::get('name');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarFuelType::mine()->findOrFail($id);
        
        $request->name = Request::get('name');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $carfueltype = CarFuelType::mine()->findOrFail($id);

        // We get the id of the record based on the Expense fuel name
        $cargaragefueltypeid = CarGarage::where('carfueltype', $carfueltype->id)->value('id');
        // dd($cargaragefueltypeid);

        if ($cargaragefueltypeid > 0) {
            // If record exist means the CarGarage has the default fuel name and should be deleted until is changed
            return redirect()->back()->with('error', __('general.Delete_Fuel_Default_CarGarage'));
        }else{
            
            // We check the record where is the same fueltype in CarExpensesType then delete it
            $expensetypes = CarExpenseType::where('fueltypecode', $carfueltype->id)->get();

            foreach ($expensetypes as $expensetype) {
                $expensetype = CarExpenseType::findOrFail($expensetype->id);
                //dd($expensetype->id);
                $expensetype->delete();
            }

            $carfueltype->delete();

            /*return redirect()->route('carfueltype.index');*/
            return redirect()->back()->with('success', __('general.Deleted_Successfully'));
        }
    }
}
