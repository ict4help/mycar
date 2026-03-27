<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Services\FuelConsumptionService;
use App\Models\CarGarage;
use App\Models\CarExpense;
use App\Models\CarService;
use App\Models\CarShop;
use App\Models\CarLocation;
use App\Models\CarCurrencyType;
use App\Models\CarFuelType;
use App\Models\CarFuelUnit;
use Carbon\Carbon;
use DB;
use Auth;

class DashboardsController extends Controller
{
    protected $fuelService;

    public function __construct(FuelConsumptionService $fuelService)
    {
        $this->fuelService = $fuelService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /** BASIC COUNTS */
        $servicescount  = CarService::mine()->count();
        $expensescount  = CarExpense::mine()->count();
        $shopscount     = CarShop::mine()->count();
        $locationscount = CarLocation::mine()->count();

        /** MONTHLY TOTALS */
        $totalpaidservices = CarService::mine()
            ->whereYear('servicedate', now()->year)
            ->whereMonth('servicedate', now()->month)
            ->sum('servicecost');

        $totalpaidexpenses = CarExpense::mine()
            ->whereYear('shopdate', now()->year)
            ->whereMonth('shopdate', now()->month)
            ->sum('expensescost');

        $totalpaid1 = $totalpaidservices + $totalpaidexpenses;
        $totalpaid = number_format($totalpaid1, 2);

        /** CAR LISTS */
        $mycars = CarGarage::mine()->orderByDesc('id')->get();

        /** CHART DATA */
        $carsByName = CarGarage::mine()
            ->selectRaw("COUNT(*) as count, name")
            ->groupBy('name')
            ->pluck('count', 'name');

        $labels = $carsByName->keys();
        $data   = $carsByName->values();

        $carsByYear = CarGarage::mine()
            ->selectRaw("COUNT(*) as count, caryear")
            ->groupBy('caryear')
            ->pluck('count', 'caryear');

        $labels1 = $carsByYear->keys();
        $data1   = $carsByYear->values();

        $carsByOdometer = CarGarage::mine()
            ->selectRaw("COUNT(*) as count, cargarageodometer")
            ->groupBy('cargarageodometer')
            ->pluck('count', 'cargarageodometer');

        $labels2 = $carsByOdometer->keys();
        $data2   = $carsByOdometer->values();

        /** DEFAULT CAR + ODOMETER INFO */
        $defaultGarageId = CarGarage::mine()->default()->value('id');

        $myDefaultCars   = CarGarage::mine()->default()->get();

        $odometerGarage  = CarGarage::mine()->default()->max('cargarageodometer');
        $odometerService = $defaultGarageId ? CarService::where('carid', $defaultGarageId)->max('carodometer') : 0;
        $odometerExpense = $defaultGarageId ? CarExpense::where('carid', $defaultGarageId)->max('carodometer') : 0;

        /** Get Currency */
        $currencyid = CarGarage::mine()->default()->value('currency');
        $currencySymbol = CarCurrencyType::where('id', $currencyid)->value('symbol');
        // dd($currencySymbol);

        /** LAST 6 MONTHS GENERATOR */
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $months->push(now()->copy()->startOfMonth()->subMonths($i)->format('Y-m'));
        }

        /** EXPENSES LAST 6 MONTHS */
        $rawExpenses = CarExpense::mine()
            ->selectRaw("DATE_FORMAT(shopdate, '%Y-%m') as month, SUM(expensescost) as total")
            ->whereBetween('shopdate', [$months->first() . '-01', $months->last() . '-31'])
            ->groupBy('month')
            ->pluck('total', 'month');

        $expenseslastsixmonths = $months->map(fn($m) => [
            'month' => $m,
            'expensescost' => (float)($rawExpenses[$m] ?? 0),
        ]);

        /** ODOMETER LAST 6 MONTHS */
        $rawOdometer = CarExpense::mine()
            ->selectRaw("DATE_FORMAT(shopdate, '%Y-%m') as month, MAX(carodometer) as max_odometer")
            ->whereBetween('shopdate', [$months->first() . '-01', $months->last() . '-31'])
            ->groupBy('month')
            ->pluck('max_odometer', 'month');

        $odometerlastsixmonths = $months->map(fn($m) => [
            'month' => $m,
            'carodometer' => (float)($rawOdometer[$m] ?? 0),
        ]);

        /** GET DEFAULT CAR FUEL CONSUMPTION */
        $fuelService = new FuelConsumptionService();
        $fuelConsumption = $fuelService->calculateForDefaultCar();

        /** ----------------------------------------------------
         * RETURN VIEW
         * -------------------------------------------------- */
        return view('dashboard.index', compact('mycars', 'servicescount', 'expensescount', 'shopscount', 'locationscount', 'totalpaidservices', 'totalpaidexpenses', 'totalpaid', 'labels', 'data', 'labels1', 'data1', 'labels2', 'data2', 'myDefaultCars', 'currencySymbol', 'expenseslastsixmonths', 'odometerlastsixmonths', 'fuelConsumption'), ['odometerGarage'  => $odometerGarage ?? 0, 'odometerService' => $odometerService ?? 0, 'odometerExpense' => $odometerExpense ?? 0,]);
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
