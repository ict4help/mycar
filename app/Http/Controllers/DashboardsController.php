<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CarGarage;
use App\Models\CarExpense;
use App\Models\CarService;
use DB;
use Auth;

class DashboardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $mycarsall = CarGarage::all();
        $servicescount = DB::table('car_services')->where('created_by', Auth()->user()->id)->count();
        $expensescount = DB::table('car_expenses')->where('created_by', Auth()->user()->id)->count();
        $shopscount = DB::table('car_shops')->where('created_by', Auth()->user()->id)->count();
        $locationscount = DB::table('car_locations')->where('created_by', Auth()->user()->id)->count();
        $totalpaidservices = DB::table('car_services')->where('created_by', Auth()->user()->id)->whereYear('servicedate', date('Y'))->whereMonth('servicedate', date('m'))->sum('servicecost');
        $totalpaidexpenses = DB::table('car_expenses')->where('created_by', Auth()->user()->id)->whereYear('shopdate', date('Y'))->whereMonth('shopdate', date('m'))->sum('expensescost');
        $totalpaid = $totalpaidservices + $totalpaidexpenses;
        $mycars = CarGarage::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();
        //dd($mycars);
        $pathregister = './logo/car_register_small.png';
        $pathservice = './logo/car_service_icon_small.png';
        $pathexpenses = './logo/euro_small.png';

        /*$mycars1 = CarGarage::select(DB::raw("COUNT(*) as count"), DB::raw("MONTHNAME(created_at) as month_name"))
                    ->whereYear('created_at', date('Y'))
                    ->groupBy(DB::raw("Month(created_at)"))
                    ->pluck('count', 'month_name');*/
        //$mycars1 = CarGarage::orderBy('id', 'desc')->count()->pluck('carname', 'carvin');
        $mycars0 = CarGarage::where('created_by', Auth()->user()->id)->select(DB::raw("COUNT(*) as count"), DB::raw('carname'))->groupBy('carname')->pluck('count', 'carname');
        $labels = $mycars0->keys();
        $data = $mycars0->values();

        $mycars1 = CarGarage::where('created_by', Auth()->user()->id)->select(DB::raw("COUNT(*) as count"), DB::raw('caryear'))->groupBy('caryear')->pluck('count', 'caryear');
        $labels1 = $mycars1->keys();
        $data1 = $mycars1->values();

        $mycars1 = CarGarage::where('created_by', Auth()->user()->id)->select(DB::raw("COUNT(*) as count"), DB::raw('cargarageodometer'))->groupBy('cargarageodometer')->pluck('count', 'cargarageodometer');
        $labels2 = $mycars1->keys();
        $data2 = $mycars1->values();

        $myDefaultCars = CarGarage::where('created_by', Auth()->user()->id)->where('make_default', 'YES')->orderBy('id', 'desc')->get();

        // Step 1: Get default car garage ID
        $defaultGarageId = DB::table('car_garages')->where('created_by', Auth::user()->id)->where('make_default', 'YES')->value('id');
        $latestCarGarageOdometer = DB::table('car_garages')->where('created_by', Auth::user()->id)->where('make_default', 'YES')->max('cargarageodometer');

        // Step 1: Get default car garage ID
        // $defaultGarageId = DB::table('car_garages')->where('created_by', Auth::user()->id)->where('make_default', 'YES')->value('id');
        // Step 2: Get max carodometer from car_expenses for that garage/car
        $latestCarServiceOdometer = 0;
        if ($defaultGarageId) {
            $latestCarServiceOdometer = CarService::where('carid', $defaultGarageId)->max('carodometer');
        }

        // Step 1: Get default car garage ID
        // $defaultGarageId = DB::table('car_garages')->where('created_by', Auth::user()->id)->where('make_default', 'YES')->value('id');
        // Step 2: Get max carodometer from car_expenses for that garage/car
        $latestCarExpenseOdometer = 0;
        if ($defaultGarageId) {
            $latestCarExpenseOdometer = CarExpense::where('carid', $defaultGarageId)->max('carodometer');
        }

        //dd($latestCarExpenseOdometer);


        return view('dashboard.index', compact('mycars', 'servicescount', 'expensescount', 'shopscount', 'locationscount', 'totalpaid', 'pathregister', 'pathservice', 'pathexpenses', 'labels', 'data', 'labels1', 'data1', 'labels2', 'data2', 'myDefaultCars'), ['odometerGarage' => $latestCarGarageOdometer ?? 0, 'odometerService' => $latestCarServiceOdometer ?? 0, 'odometerExpense' => $latestCarExpenseOdometer ?? 0,]);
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
