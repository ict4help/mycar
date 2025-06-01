<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarCurrencyType;
use App\Models\CarExpenseType;
use App\Models\CarServiceType;
use App\Models\CarOdometerType;
use App\Models\CarFuelType;
use App\Models\CarFuelUnit;
use DB;
use Auth;

class TypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $carcurrencytypes = CarCurrencyType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();
        $carexpensetypes = CarExpenseType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();
        $carservicetypes = CarServiceType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();
        $carodometertypes = CarOdometerType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();
        $carfueltypes = CarFuelType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();
        $carfuelunits = CarFuelUnit::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/type.index', compact('carcurrencytypes', 'carexpensetypes', 'carservicetypes', 'carodometertypes', 'carfueltypes', 'carfuelunits'));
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
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
