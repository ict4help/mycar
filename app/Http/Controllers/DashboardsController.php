<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CarGarage;
use App\Models\CarExpense;
use App\Models\CarService;
use App\Models\CarShop;
use App\Models\CarLocation;
use Carbon\Carbon;
use Illuminate\Support\Collection;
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
        $servicescount = CarService::where('created_by', Auth()->user()->id)->count();
        $expensescount = CarExpense::where('created_by', Auth()->user()->id)->count();
        $shopscount = CarShop::where('created_by', Auth()->user()->id)->count();
        $locationscount = CarLocation::where('created_by', Auth()->user()->id)->count();
        $totalpaidservices = CarService::where('created_by', Auth()->user()->id)->whereYear('servicedate', date('Y'))->whereMonth('servicedate', date('m'))->sum('servicecost');
        $totalpaidexpenses = CarExpense::where('created_by', Auth()->user()->id)->whereYear('shopdate', date('Y'))->whereMonth('shopdate', date('m'))->sum('expensescost');
        $totalpaid = $totalpaidservices + $totalpaidexpenses;
        $mycars = CarGarage::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();
        // dd($totalpaidservices);

        $mycars0 = CarGarage::where('created_by', Auth()->user()->id)->select(DB::raw("COUNT(*) as count"), DB::raw('name'))->groupBy('name')->pluck('count', 'name');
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
        $defaultGarageId = CarGarage::where('created_by', Auth::user()->id)->where('make_default', 'YES')->value('id');
        $latestCarGarageOdometer = CarGarage::where('created_by', Auth::user()->id)->where('make_default', 'YES')->max('cargarageodometer');

        // Step 1: Get default car garage ID
        // $defaultGarageId = CarGarage::where('created_by', Auth::user()->id)->where('make_default', 'YES')->value('id');
        // Step 2: Get max carodometer from car_expenses for that garage/car
        $latestCarServiceOdometer = 0;
        if ($defaultGarageId) {
            $latestCarServiceOdometer = CarService::where('carid', $defaultGarageId)->max('carodometer');
        }

        // Step 1: Get default car garage ID
        // $defaultGarageId = CarGarage::where('created_by', Auth::user()->id)->where('make_default', 'YES')->value('id');
        // Step 2: Get max carodometer from car_expenses for that garage/car
        $latestCarExpenseOdometer = 0;
        if ($defaultGarageId) {
            $latestCarExpenseOdometer = CarExpense::where('carid', $defaultGarageId)->max('carodometer');
        }

        // Generate last 6 months keys for Expenses
        $months = collect();
        $current = Carbon::now()->startOfMonth();
        for ($i = 5; $i >= 0; $i--) {
            $months->push($current->copy()->subMonthsNoOverflow($i)->format('Y-m'));
        }

        // 1. Get real data from DB for Expenses
        $rawExpenses = CarExpense::where('created_by', Auth()->user()->id)->selectRaw("DATE_FORMAT(shopdate, '%Y-%m') as month, SUM(expensescost) as expensescost")
            ->whereBetween('shopdate', [$months->first() . '-01', $months->last() . '-31'])
            // ->where('status', 'Paid')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('expensescost', 'month');

        // Fill in missing months with 0 totals
        $expenseslastsixmonths = $months->map(function ($month) use ($rawExpenses) {
            return [
                'month' => $month,
                'expensescost' => (float) ($rawExpenses[$month] ?? 0),
            ];
        });

        // Generate last 6 months keys for Odometer
        $months = collect();
        $current = Carbon::now()->startOfMonth();
        for ($i = 5; $i >= 0; $i--) {
            $months->push($current->copy()->subMonthsNoOverflow($i)->format('Y-m'));
        }

        // 1. Get real data from DB for Expenses
        $rawOdometer = CarExpense::where('created_by', Auth()->user()->id)->selectRaw("DATE_FORMAT(shopdate, '%Y-%m') as month, MAX(carodometer) as carodometer")
            ->whereBetween('shopdate', [$months->first() . '-01', $months->last() . '-31'])
            // ->where('status', 'Paid')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('carodometer', 'month');

        // Fill in missing months with 0 totals
        $odometerlastsixmonths = $months->map(function ($month) use ($rawOdometer) {
            return [
                'month' => $month,
                'carodometer' => (float) ($rawOdometer[$month] ?? 0),
            ];
        });

        // dd($expenseslastsixmonths);

        return view('dashboard.index', compact('mycars', 'servicescount', 'expensescount', 'shopscount', 'locationscount', 'totalpaid', 'labels', 'data', 'labels1', 'data1', 'labels2', 'data2', 'myDefaultCars', 'expenseslastsixmonths', 'odometerlastsixmonths'), ['odometerGarage' => $latestCarGarageOdometer ?? 0, 'odometerService' => $latestCarServiceOdometer ?? 0, 'odometerExpense' => $latestCarExpenseOdometer ?? 0,]);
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
