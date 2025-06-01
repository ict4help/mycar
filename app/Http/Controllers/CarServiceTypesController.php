<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarServiceType;
use DB;
use Auth;

class CarServiceTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('car_services_types')->count();
        $carservicetypes = CarServiceType::all();
        $carservicetypes = CarServiceType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/carservicetype.index', compact('carservicetypes', 'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('car/carservicetype.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new CarServiceType;

        $request->servicestypename = Request::get('servicestypename');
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
        $carservicetypes = CarServiceType::findOrFail($id);

        return view('car/carservicetype.show', compact('carservicetypes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carservicetypes = CarServiceType::findOrFail($id);

        return view('car/carservicetype.edit', compact('carservicetypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarServiceType::findOrFail($id);
        
        $request->servicestypename = Request::get('servicestypename');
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
        $carservicetypes = CarServiceType::findOrFail($id);
        $carservicetypes->delete();

        /*return redirect()->route('carservicetype.index');*/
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
            $entries = CarServiceType::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
