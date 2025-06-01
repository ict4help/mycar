<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Setting;
use App\Models\User;
use DB;
use Auth;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ids = DB::table('settings')->max('id');
        
        return redirect()->route('setting.edit', [$ids]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $setting = Setting::findOrFail($id);
        $users = User::orderBy('id', 'asc')->get();

        return view('settings.edit', compact('setting', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Setting::findOrFail($id);

        $request->app_name = Request::get('app_name');
        $request->app_email = Request::get('app_email');
        $request->app_link = Request::get('app_link');
        $request->paypaldonation = Request::get('paypaldonation');
        $request->policyterm = Request::get('policyterm');
        $request->registrationstatus = Request::get('registrationstatus');
        $request->descstatus = Request::get('descstatus');
        $request->docstatus = Request::get('docstatus');
        $request->googleanalytic = Request::get('googleanalytic');
        $request->googleanalyticstatus = Request::get('googleanalyticstatus');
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
    }
}
