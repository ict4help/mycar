<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarCurrencyType;
use DB;
use Auth;

class CarCurrencyTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('currencies')->count();
        $carcurrencytypes = CarCurrencyType::all();
        $carcurrencytypes = CarCurrencyType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/carcurrencytype.index', compact('carcurrencytypes', 'count'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('car/carcurrencytype.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new CarCurrencyType;

        $request->currencyname = Request::get('currencyname');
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
        $carcurrencytypes = CarCurrencyType::findOrFail($id);

        return view('car/carcurrencytype.show', compact('carcurrencytypes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carcurrencytypes = CarCurrencyType::findOrFail($id);

        return view('car/carcurrencytype.edit', compact('carcurrencytypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarCurrencyType::findOrFail($id);
        
        $request->currencyname = Request::get('currencyname');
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
        $carcurrencytypes = CarCurrencyType::findOrFail($id);
        $carcurrencytypes->delete();

        /*return redirect()->route('carcurrencytype.index');*/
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
            $entries = CarCurrencyType::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
