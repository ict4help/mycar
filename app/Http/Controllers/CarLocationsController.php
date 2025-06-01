<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Http\Requests\StoreCarLocationRequest;
use App\Http\Requests\UpdateCarLocationRequest;
use App\Models\CarLocation;
use DB;
use Auth;

class CarLocationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('car_locations')->count();
        $carlocations = CarLocation::all();
        $carlocations = CarLocation::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/carlocation.index', compact('carlocations', 'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('car/carlocation.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarLocationRequest $request)
    {
        //
        $request = new CarLocation;

        $request->location_name = Request::get('location_name');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Car_Location_Register_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $carlocation = CarLocation::findOrFail($id);

        return view('car/carlocation.show', compact('carlocation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carlocation = CarLocation::findOrFail($id);

        return view('car/carlocation.edit', compact('carlocation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarLocation::findOrFail($id);
        
        $request->location_name = Request::get('location_name');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Car_Location_Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $carlocation = CarLocation::findOrFail($id);
        $carlocation->delete();

        return redirect()->route('carlocation.index');
    }

    /**
     * Delete all selected Cars at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        if (Request::get('ids')) {
            $entries = CarLocation::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
