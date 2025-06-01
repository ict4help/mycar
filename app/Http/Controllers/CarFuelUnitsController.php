<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarFuelUnit;
use DB;
use Auth;

class CarFuelUnitsController extends Controller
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
        $request = new CarFuelUnit;

        $request->fuelunitname = Request::get('fuelunitname');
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
        $request = CarFuelUnit::findOrFail($id);
        
        $request->fuelunitname = Request::get('fuelunitname');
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
        $carfuelunits = CarFuelUnit::findOrFail($id);
        $carfuelunits->delete();

        return redirect()->back()->with('success', __('general.Deleted_Successfully')); //we use this for the modal in Type
    }
}
