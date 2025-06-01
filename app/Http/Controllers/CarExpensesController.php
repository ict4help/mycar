<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\CarExpense;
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
        $count = DB::table('car_expenses')->where('created_by', Auth()->user()->id)->count();
        $carexpenses = CarExpense::all();
        $carexpenses = CarExpense::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();
        $expensesicon = './logo/expenses.png';
        $caraccessories = './logo/car_accessories.png';
        $carinsurance = './logo/car_insurance.png';

        return view('car/carexpense.index', compact('carexpenses', 'count', 'expensesicon', 'caraccessories', 'carinsurance'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $relations = [ 'currency' => DB::table('currencies')->where('created_by', Auth()->user()->id)->pluck('currencyname', 'id')/*->prepend('Please select', ''),*/ ];
        $relations1 = [ 'carid' => DB::table('car_garages')->where('created_by', Auth()->user()->id)->pluck('carname', 'id')];
        $relations2 = [ 'expensestype' => DB::table('car_expenses_types')->where('created_by', Auth()->user()->id)->pluck('expensestypename', 'id')/*->prepend('Please select', ''),*/ ];
        $relations3 = [ 'carodometertype' => DB::table('car_odometer_types')->where('created_by', Auth()->user()->id)->pluck('car_odometer_types_name', 'id')/*->prepend('Please select', ''),*/ ];
        $relations4 = [ 'shopname' => DB::table('car_shops')->where('created_by', Auth()->user()->id)->pluck('shop_name', 'id')/*->prepend('Please select', ''),*/ ];

        return view('car/carexpense.create', $relations + $relations1 + $relations2 + $relations3 + $relations4);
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
        //DB::table('car_shops')->insert(['shop_name' => $request->shopname, 'user_id' => $request->created_by]);

        $request->save();

        //DB::table('car_shops')->insert(['shop_name' => $request->shopname, 'user_id' => $request->created_by]);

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
        $relations = [ 'currency' => DB::table('currencies')->where('created_by', Auth()->user()->id)->pluck('currencyname', 'id')/*->prepend('Please select', ''),*/ ];
        $relations1 = [ 'carid' => DB::table('car_garages')->where('created_by', Auth()->user()->id)->pluck('carname', 'id')];
        $relations2 = [ 'expensestype' => DB::table('car_expenses_types')->where('created_by', Auth()->user()->id)->pluck('expensestypename', 'id')/*->prepend('Please select', ''),*/ ];
        $relations3 = [ 'carodometertype' => DB::table('car_odometer_types')->where('created_by', Auth()->user()->id)->pluck('car_odometer_types_name', 'id')/*->prepend('Please select', ''),*/ ];
        $relations4 = [ 'shopname' => DB::table('car_shops')->where('created_by', Auth()->user()->id)->pluck('shop_name', 'id')/*->prepend('Please select', ''),*/ ];

        return view('car/carexpense.edit', compact('carexpense') + $relations + $relations1 + $relations2 + $relations3 + $relations4);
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
