<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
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
        /*// Get IDs of services already linked to CronJobs
        $cronServiceIds = CronJob::pluck('service_id')->toArray();

        // Only get services not already in CronJobs
        $services = CarService::mine()
            ->whereNotIn('id', $cronServiceIds)
            ->get();*/

        $servicetypes = CarServiceType::mine()->get();

        $cars = CarGarage::mine()->get();

        return view('cronjob.create', compact('servicetypes', 'cars'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $baseDate = Carbon::parse($request->startdate);

        $nextRunAt = match (strtolower($request->period)) {
            'day'   => $baseDate->copy()->addDays($request->interval),
            'month' => $baseDate->copy()->addMonths($request->interval),
            'year'  => $baseDate->copy()->addYears($request->interval),
            default => throw new \Exception("Unknown period: {$request->period}"),
        };
        
        CronJob::create([
            'car_id' => $request->car_id,
            'servicetype_id' => $request->servicetype_id,
            'startdate' => $request->startdate,
            'period' => $request->period,
            'interval' => $request->interval,
            'remindbefore_days' => $request->remindbefore_days,
            'nextrun_at' => $nextRunAt,
            'created_by' => auth()->id(),
        ]);

        // CronJob::create($request->all());

        return redirect()->route('cronjob.index')->with('success', 'Saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $cronjob = CronJob::mine()->findOrFail($id);
        $servicetypes = CarServiceType::mine()->get();
        $cars = CarGarage::mine()->get();

        return view('cronjob.show', compact('cronjob', 'servicetypes', 'cars'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cronjob = CronJob::mine()->findOrFail($id);

        /*// Get IDs of services already linked to other CronJobs, excluding this one
        $cronServiceIds = CronJob::where('id', '!=', $cronjob->id)
            ->pluck('service_id')
            ->toArray();

        // Only get services not already in other CronJobs, plus the one linked to this CronJob
        $services = CarService::mine()
            ->whereNotIn('id', $cronServiceIds)
            ->orWhere('id', $cronjob->service_id)
            ->get();*/

        $servicetypes = CarServiceType::mine()->get();

        $cars = CarGarage::mine()->get();

        return view('cronjob.edit', compact('cronjob', 'servicetypes', 'cars'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $cronjob = CronJob::findOrFail($id);

        $baseDate = Carbon::parse($request->startdate);

        // Due to the hereunder error
        // Carbon\Carbon::rawAddUnit(): Argument #3 ($value) must be of type int|float, string given
        // We make the interval int even in DB is int but Carbon return as sttring
        // ...because Carbon normally accepts numeric strings in many cases
        $interval = (int) $request->interval;

        $newNextRunAt = match (strtolower($request->period)) {
            'day'   => $baseDate->copy()->addDays($interval),
            'month' => $baseDate->copy()->addMonths($interval),
            'year'  => $baseDate->copy()->addYears($interval),
            default => throw new \Exception("Unknown period: {$request->period}"),
        };

        // dd($newNextRunAt);

        $cronjob->update([
            'car_id' => $request->car_id,
            'startdate' => $request->startdate,
            'period' => $request->period,
            'interval' => $request->interval,
            'remindbefore_days' => $request->remindbefore_days,
            'nextrun_at' => $newNextRunAt,
        ]);

        // $cronjob->update($request->all());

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
