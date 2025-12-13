<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Http\Requests\StoreCarShopRequest;
use App\Http\Requests\UpdateCarShopRequest;
use App\Models\CarShop;
use App\Models\CarLocation;
use DB;
use Auth;

class CarShopsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = CarShop::where('created_by', Auth()->user()->id)->count();
        $carshops = CarShop::where('created_by', Auth()->user()->id)->orderBy('id', 'desc')->get();

        return view('car/carshop.index', compact('count', 'carshops'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $locationnames = CarLocation::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();

        return view('car/carshop.create', compact('locationnames'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new CarShop;

        $request->name = Request::get('name');
        $request->locationname = Request::get('locationname');
        $request->created_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Car_Shop_Register_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $carshop = CarShop::mine()->findOrFail($id);

        return view('car/carshop.show', compact('carshop'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $carshop = CarShop::mine()->findOrFail($id);
        $locationnames = CarLocation::where('created_by', Auth()->user()->id)->orderBy('name', 'asc')->get();

        return view('car/carshop.edit', compact('carshop', 'locationnames'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CarShop::mine()->findOrFail($id);
        
        $request->name = Request::get('name');
        $request->locationname = Request::get('locationname');
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Car_Shop_Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $carshop = CarShop::mine()->findOrFail($id);
        $carshop->delete();

        return redirect()->route('carshop.index');
    }

    /**
     * Delete all selected Cars at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        if (Request::get('ids')) {
            $entries = CarShop::whereIn('id', Request::get('ids'))->get();

            foreach ($entries as $entry) {
                $entry->delete();
            }
        }
    }
}
