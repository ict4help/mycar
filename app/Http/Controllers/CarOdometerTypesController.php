<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarOdometerType;
use DB;
use Auth;

class CarOdometerTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('car_odometer_types')->count();
        $carodometertypes = CarOdometerType::all();
        $carodometertypes = CarOdometerType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/carodometertype.index', compact('carodometertypes', 'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('car/carodometertype.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new CarOdometerType;

        $request->car_odometer_types_name = Request::get('car_odometer_types_name');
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
        $carodometertypes = CarOdometerType::findOrFail($id);

        return view('car/carodometertype.show', compact('carodometertypes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carodometertypes = CarOdometerType::findOrFail($id);

        return view('car/carodometertype.edit', compact('carodometertypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarOdometerType::findOrFail($id);
        
        $request->car_odometer_types_name = Request::get('car_odometer_types_name');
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
        $carodometertypes = CarOdometerType::findOrFail($id);
        $carodometertypes->delete();

        /*return redirect()->route('carodometertype.index');*/
        return redirect()->back()->with('success', __('general.Deleted_Successfully')); //we use this for the modal in Type
    }

    /**
     * Delete all selected Cars at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        if (Request::get('ids')) {
            $entries = CarOdometerType::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
