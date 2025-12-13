<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarExpenseType;
use App\Models\CarFuelType;
use App\Models\CarGarage;
use DB;
use Auth;

class CarExpenseTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('car_expenses_types')->count();
        $carexpensetypes = CarExpenseType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/carexpensetype.index', compact('count', 'carexpensetypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('car/carexpensetype.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new CarExpenseType;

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
        $carexpensetype = CarExpenseType::mine()->findOrFail($id);

        return view('car/carexpensetype.show', compact('carexpensetype'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carexpensetype = CarExpenseType::mine()->findOrFail($id);

        return view('car/carexpensetype.edit', compact('carexpensetype'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarExpenseType::mine()->findOrFail($id);
        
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
        $carexpensetype = CarExpenseType::mine()->findOrFail($id);

        // We get the name of fuel based on Expenses and FuelType Models
        $carfueltypeid = CarFuelType::where('id', $carexpensetype->fueltypecode)->value('id');

        // We get the id of the record based on the Expense fuel name
        $cargaragefueltypeid = CarGarage::where('carfueltype', $carfueltypeid)->value('id');
        // dd($cargaragefueltypeid);

        if ($cargaragefueltypeid > 0) {

            // If record exist means the CarGarage has the default fuel id and should be chnaged before delete it
            return redirect()->back()->with('error', __('general.Delete_Fuel_Default_CarGarage'));
        }else{
            $carexpensetype->delete();

            /*return redirect()->route('carexpensetype.index');*/
            return redirect()->back()->with('success', __('general.Deleted_Successfully')); //we use this for the modal in Type
        }        
    }

    /**
     * Delete all selected Cars at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        /*if (Request::get('ids')) {
            $entries = CarExpenseType::whereIn('id', Request::get('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }*/
    }
}
