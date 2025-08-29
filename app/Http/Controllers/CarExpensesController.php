<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarGarage;
use App\Models\CarExpense;
use App\Models\CarShop;
use App\Models\CarExpenseType;
use App\Models\CarOdometerType;
use App\Models\CarCurrencyType;
use DB;
use Auth;

class CarExpensesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = CarExpense::where('created_by', Auth()->user()->id)->count();
        $carexpenses = CarExpense::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/carexpense.index', compact('count', 'carexpenses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //        
        $carids = CarGarage::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $shopnames = CarShop::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $expensestypes = CarExpenseType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $carodometertypes = CarOdometerType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $currencies = CarCurrencyType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();

        return view('car/carexpense.create', compact('carids', 'shopnames', 'carodometertypes', 'expensestypes', 'currencies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new CarExpense;

        $request->carid = Request::get('carid');
        $request->shopname = Request::get('shopname');
        $request->shopdate = Request::get('shopdate');
        $request->carodometer = Request::get('carodometer');
        $request->carodometertype = Request::get('carodometertype');
        $request->expensestype = Request::get('expensestype');
        $request->currency = Request::get('currency');
        $request->expensescost = Request::get('expensescost');
        $request->expensesnote = Request::get('expensesnote');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Car_Expense_Register_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $carexpense = CarExpense::findOrFail($id);

        return view('car/carexpense.show', compact('carexpense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carexpense = CarExpense::findOrFail($id);
        $carids = CarGarage::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $shopnames = CarShop::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $expensestypes = CarExpenseType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $carodometertypes = CarOdometerType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();
        $currencies = CarCurrencyType::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();

        return view('car/carexpense.edit', compact('carexpense', 'carids', 'shopnames', 'carodometertypes', 'expensestypes', 'currencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarExpense::findOrFail($id);
        
        $request->carid = Request::get('carid');
        $request->shopname = Request::get('shopname');
        $request->shopdate = Request::get('shopdate');
        $request->carodometer = Request::get('carodometer');
        $request->carodometertype = Request::get('carodometertype');
        $request->expensestype = Request::get('expensestype');
        $request->currency = Request::get('currency');
        $request->expensescost = Request::get('expensescost');
        $request->expensesnote = Request::get('expensesnote');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Car_Expense_Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $carexpense = CarExpense::findOrFail($id);
        $carexpense->delete();

        return redirect()->route('carexpense.index');
    }

    /**
     * Delete all selected Cars at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        if (Request::get('ids')) {
            $entries = CarExpense::whereIn('id', $request->input('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
