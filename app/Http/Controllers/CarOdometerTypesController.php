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
        $carodometertypes = CarOdometerType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/carodometertype.index', compact('count', 'carodometertypes'));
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
        $carodometertype = CarOdometerType::mine()->findOrFail($id);

        return view('car/carodometertype.show', compact('carodometertype'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carodometertype = CarOdometerType::mine()->findOrFail($id);

        return view('car/carodometertype.edit', compact('carodometertype'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarOdometerType::mine()->findOrFail($id);
        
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
        $carodometertype = CarOdometerType::mine()->findOrFail($id);
        $carodometertype->delete();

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
            $entries = CarOdometerType::whereIn('id', Request::get('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
