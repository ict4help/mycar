<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\CronJob;
use App\Models\CarService;

class RunCronJobsAlerts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:cronjob-alerts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $now = Carbon::now();

        foreach (CronJob::all() as $job) {

            $lastService = CarService::where('carid', $job->car_id)
                ->where('servicetype', $job->servicetype_id)
                ->orderByDesc('servicedate')
                ->first();

            if (!$lastService) continue;

            $serviceDate = Carbon::parse($lastService->servicedate);

            $nextDue = match ($job->period) {
                'daily' => $serviceDate->addDays($job->interval),
                'monthly' => $serviceDate->addMonths($job->interval),
                'yearly' => $serviceDate->addYears($job->interval),
            };

            $triggerDate = $nextDue->subDays($job->remindbefore_days);

            if ($now >= $triggerDate) {

                if ($job->lastrun_at && $job->lastrun_at >= $triggerDate) {
                    continue;
                }

                // 🔔 HERE: notify user
                \Log::info("Cronjob triggered for user {$job->created_by}");

                $job->update([
                    'lastrun_at' => $now
                ]);

                \Log::debug('-------------------------------------');
                \Log::debug(now() . ' - MyCar - CronJob Alert executed for userID: ' . $job->created_by);
                \Log::debug('-------------------------------------');
            }
        }
    }
}
