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
        $carcurrencytypes = CarCurrencyType::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/carcurrencytype.index', compact('count', 'carcurrencytypes'));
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

        $request->symbol = Request::get('symbol');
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
        $carcurrencytype = CarCurrencyType::mine()->findOrFail($id);

        return view('car/carcurrencytype.show', compact('carcurrencytype'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carcurrencytype = CarCurrencyType::mine()->findOrFail($id);

        return view('car/carcurrencytype.edit', compact('carcurrencytype'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarCurrencyType::mine()->findOrFail($id);
        
        $request->symbol = Request::get('symbol');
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
        $carcurrencytype = CarCurrencyType::mine()->findOrFail($id);
        $carcurrencytype->delete();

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
            $entries = CarCurrencyType::whereIn('id', Request::get('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
