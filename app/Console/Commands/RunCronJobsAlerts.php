<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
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

            $period = strtolower($job->period); // 'daily', 'monthly', 'yearly'

            $nextDue = match ($period) {
                'daily' => $serviceDate->copy()->addDays($job->interval),
                'monthly' => $serviceDate->copy()->addMonths($job->interval),
                'yearly' => $serviceDate->copy()->addYears($job->interval),
            };

            // When to start reminding
            $triggerDate = $nextDue->copy()->subDays($job->remindbefore_days);

            // Is now within reminder window?
            if ($now >= $triggerDate && $now <= $nextDue) {

                // How often to remind (days)
                $remindInterval = 1; // could be configurable if needed

                // Compute next reminder based purely on now() and remindInterval
                $lastReminder = $job->lastrun_at ? Carbon::parse($job->lastrun_at) : $triggerDate->copy()->subDays($remindInterval);
                $nextReminder = $lastReminder->copy()->addDays($remindInterval);

                // Skip if next reminder is not yet reached
                if ($now < $nextReminder) continue;

                // 🔔 Notify user
                \Log::info("Cronjob triggered for user {$job->created_by}");

                $job->update([
                    'lastrun_at' => $now
                ]);

                $cron_email = $job->userCreated->email;

                \Log::debug('-------------------------------------');
                \Log::debug(now() . ' - MyCar - CronJob Alert executed for userID: ' . $job->created_by);
                \Log::debug(now() . ' - MyCar - CronJob Alert executed for Service Type Name: ' . $job->serviceType->name);
                \Log::debug('-------------------------------------');

                Mail::html(
                    "<h3>Cronjob Completed</h3>
                    <p>Your CronJob Alert executed successfully at <strong>" . now() . "</strong>.</p>
                    <p><strong>Check the Alert - " . $job->serviceType->name . " - and take action</strong></p>
                    <p>This is an automated message.</p>",
                    function ($message) use ($cron_email) {
                        $message->to($cron_email)->subject('MyCar - CronJob Alert executed');
                    }
                );
            }
        }
    }
}
