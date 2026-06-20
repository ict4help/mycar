<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\CronJob;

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
        $now = Carbon::now();

        foreach (CronJob::all() as $job) {

            $nextRunAt = Carbon::parse($job->nextrun_at);

            $triggerDate = $nextRunAt->copy()->subDays($job->remindbefore_days);

            /*
            |--------------------------------------------------------------------------
            | 1. IF NOT YET IN REMINDER WINDOW → skip
            |--------------------------------------------------------------------------
            */
            if ($now->lt($triggerDate)) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | 2. IF DUE DATE IS REACHED → ADVANCE CYCLE FIRST
            |--------------------------------------------------------------------------
            */
            // if ($now >= $nextRunAt) {
            if ($now->gte($nextRunAt)) {

                $job->update([
                    'nextrun_at' => match ($job->period) {
                        'day'   => $nextRunAt->copy()->addDays($job->interval),
                        'month' => $nextRunAt->copy()->addMonths($job->interval),
                        'year'  => $nextRunAt->copy()->addYears($job->interval),
                        default => throw new \Exception("Unknown period"),
                    },
                    'lastrun_at' => $now,
                ]);

                continue; // IMPORTANT: stop processing old cycle
            }

            /*
            |--------------------------------------------------------------------------
            | 3. INSIDE REMINDER WINDOW → send email
            |--------------------------------------------------------------------------
            */
            $remindInterval = 1;

            $lastRunAt = $job->lastrun_at
                ? Carbon::parse($job->lastrun_at)
                : $triggerDate->copy()->subDay();

            if ($now->lt($lastRunAt->copy()->addDays($remindInterval))) {
                continue;
            }

            \Log::debug('-------------------------------------');
            \Log::debug(now() . ' - MyCar - CronJob Alert executed for userID: ' . $job->created_by);
            \Log::debug(now() . ' - MyCar - CronJob Alert executed for Service Type Name: ' . $job->serviceType->name);
            \Log::debug('-------------------------------------');

            $url = route('cronjob.show', $job->id);
            $email = $job->userCreated->email;

            // SEND EMAIL
            Mail::html(
                "<h3>MyCar Alert Notification</h3>
                <p><strong>Alert Active</strong></p>
                <p>Due date: {$nextRunAt->format('Y-m-d')}</p>
                <p><a href='{$url}'>" . $job->serviceType->name . "</a></p>
                <p>Sent at " . now() . "</p>",
                function ($message) use ($email) {
                    $message->to($email)
                        ->subject('MyCar - Alert Reminder');
                }
            );

            $job->update([
                'lastrun_at' => now(),
            ]);
        }
    }
}
