<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarService;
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
        $relations = [ 'currency' => DB::table('currencies')->where('created_by', Auth()->user()->id)->pluck('currencyname', 'id')/*->prepend('Please select', ''),*/ ];
        $relations1 = [ 'carid' => DB::table('car_garages')->where('created_by', Auth()->user()->id)->pluck('carname', 'id')];
        /*$relations1 = [ 'carid' => DB::table('car_garages')->selectRaw('CONCAT (carname, " - ", carmodel) as columns, carname')->orderByRaw("CAST(carname as UNSIGNED) ASC")->pluck('columns', 'carname')];*/
        $relations2 = [ 'servicetype' => DB::table('car_services_types')->where('created_by', Auth()->user()->id)->pluck('servicestypename', 'id')/*->prepend('Please select', ''),*/ ];
        $relations3 = [ 'carodometertype' => DB::table('car_odometer_types')->where('created_by', Auth()->user()->id)->pluck('car_odometer_types_name', 'id')/*->prepend('Please select', ''),*/ ];
        $relations4 = [ 'servicename' => DB::table('car_shops')->where('created_by', Auth()->user()->id)->pluck('shop_name', 'id')/*->prepend('Please select', ''),*/ ];

        return view('car/carservice.create', $relations + $relations1 + $relations2 + $relations3 + $relations4);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new CarService;

        $request->carid = Request::get('carid');
        $request->servicename = Request::get('servicename');
        $request->servicedate = Request::get('servicedate');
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
        $carservice = CarService::findOrFail($id);

        return view('car/carservice.show', compact('carservice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carservice = CarService::findOrFail($id);

        $relations = [ 'currency' => DB::table('currencies')->where('created_by', Auth()->user()->id)->pluck('currencyname', 'id')/*->prepend('Please select', ''),*/ ];
        $relations1 = [ 'carid' => DB::table('car_garages')->where('created_by', Auth()->user()->id)->pluck('carname', 'id')];
        /*$relations1 = [ 'carid' => DB::table('car_garages')->selectRaw('CONCAT (carname, " - ", carmodel) as columns, carname')->orderByRaw("CAST(carname as UNSIGNED) ASC")->pluck('columns', 'carname')];*/
        $relations2 = [ 'servicetype' => DB::table('car_services_types')->where('created_by', Auth()->user()->id)->pluck('servicestypename', 'id')/*->prepend('Please select', ''),*/ ];
        $relations3 = [ 'carodometertype' => DB::table('car_odometer_types')->where('created_by', Auth()->user()->id)->pluck('car_odometer_types_name', 'id')/*->prepend('Please select', ''),*/ ];
        $relations4 = [ 'servicename' => DB::table('car_shops')->where('created_by', Auth()->user()->id)->pluck('shop_name', 'id')/*->prepend('Please select', ''),*/ ];

        return view('car/carservice.edit', compact('carservice'),  $relations + $relations1 + $relations2 + $relations3 + $relations4);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarService::findOrFail($id);
        
        $request->carid = Request::get('carid');
        $request->servicename = Request::get('servicename');
        $request->servicedate = Request::get('servicedate');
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
        $carservice = CarService::findOrFail($id);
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
            $entries = CarService::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
