<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CronJob;
use App\Models\CarServiceType;
use App\Models\CarGarage;

class CronJobsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cronjobs = CronJob::mine()->get();

        return view('cronjob.index', compact('cronjobs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $serviceTypes = CarServiceType::all();
        $cars = CarGarage::mine()->get();

        return view('cronjob.create', compact('serviceTypes', 'cars'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        /*CronJob::create([
            'car_id' => $request->car_id,
            'servicetype_id' => $request->servicetype_id,
            'period' => $request->period,
            'interval' => $request->interval,
            'remindbefore_days' => $request->remindbefore_days,
            'created_by' => auth()->id(),
        ]);*/

        CronJob::create($request->all());

        return redirect()->route('cronjob.index')->with('success', 'Saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $cronjob = CronJob::findOrFail($id);
        $serviceTypes = CarServiceType::all();
        $cars = CarGarage::mine()->get();

        return view('cronjob.show', compact('cronjob', 'serviceTypes', 'cars'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $cronjob = CronJob::findOrFail($id);
        $serviceTypes = CarServiceType::all();
        $cars = CarGarage::mine()->get();

        return view('cronjob.edit', compact('cronjob', 'serviceTypes', 'cars'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $cronjob = CronJob::findOrFail($id);

        $cronjob->update($request->all());

        return redirect()->route('cronjob.index')->with('success', 'Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        CronJob::destroy($id);
        
        return back()->with('success', 'Deleted');
    }
}
