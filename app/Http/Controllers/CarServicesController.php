<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarGarage;
use App\Models\CarDoc;
use App\Models\CarService;
use App\Models\CarServiceType;
use App\Models\CarExpense;
use App\Models\CarShop;
use App\Models\CarExpenseType;
use App\Models\CarOdometerType;
use App\Models\CarFuelType;
use App\Models\CarFuelUnit;
use App\Models\CarCurrencyType;
use DB;
use Auth;

class CarServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('car_services')->where('created_by', Auth()->user()->id)->count();
        $carservices = CarService::all();
        $carservices = CarService::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->take(5)->get();

        return view('car/carservice.index', compact('carservices', 'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $carids = CarGarage::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $shopnames = CarShop::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $carodometertypes = CarOdometerType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $servicetypes = CarServiceType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $currencies = CarCurrencyType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();

        return view('car/carservice.create', compact('carids', 'shopnames', 'carodometertypes', 'servicetypes', 'currencies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new CarService;

        $request->carid = Request::get('carid');
        $request->shopname = Request::get('shopname');
        $request->servicedate = Request::get('servicedate');
        $request->expiredate = Request::get('expiredate');
        $request->carodometer = Request::get('carodometer');
        $request->carodometertype = Request::get('carodometertype');
        $request->servicetype = Request::get('servicetype');
        $request->currency = Request::get('currency');
        $request->servicecost = Request::get('servicecost');
        $request->servicenote = Request::get('servicenote');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Car_Service_Register_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $carservice = CarService::mine()->findOrFail($id);

        return view('car/carservice.show', compact('carservice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carservice = CarService::mine()->findOrFail($id);

        $carids = CarGarage::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $shopnames = CarShop::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $carodometertypes = CarOdometerType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $servicetypes = CarServiceType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $currencies = CarCurrencyType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();

        return view('car/carservice.edit', compact('carservice', 'carids', 'shopnames', 'carodometertypes', 'servicetypes', 'currencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarService::mine()->findOrFail($id);
        
        $request->carid = Request::get('carid');
        $request->shopname = Request::get('shopname');
        $request->servicedate = Request::get('servicedate');
        $request->expiredate = Request::get('expiredate');
        $request->carodometer = Request::get('carodometer');
        $request->carodometertype = Request::get('carodometertype');
        $request->servicetype = Request::get('servicetype');
        $request->currency = Request::get('currency');
        $request->servicecost = Request::get('servicecost');
        $request->servicenote = Request::get('servicenote');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Car_Service_Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $carservice = CarService::mine()->findOrFail($id);
        $carservice->delete();

        return redirect()->route('carservice.index');
    }

    /**
     * Delete all selected Cars at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        if (Request::get('ids')) {
            $entries = CarService::whereIn('id', Request::get('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
