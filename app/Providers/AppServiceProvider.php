<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Carbon\Carbon;
use App\Models\CronJob;
use App\Models\CarService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        // Only try if the settings table exists (prevents error during migrations)
        $timezone = null;

        if (!file_exists(storage_path('installed.lock'))) {
            config(['session.driver' => 'file']); //By default the session is saved on DB, but since the DB has no sessions table created yes, we push the session to be save on file only on install process, then will switch back to DB by itself.
        }

        // Check if the app is installed before touching the DB
        if (file_exists(storage_path('installed.lock'))) {
            try {
                if (Schema::hasTable('settings')) {
                    $timezone = DB::table('settings')->orderBy('id', 'desc')->value('timezone');
                }
            } catch (\Exception $e) {
                // Optional: log the error or handle silently
                $timezone = null;
            }
        }

        // Pass $statusAlert to Navigation Bar        
        View::composer('*', function ($view) {
            $statusAlert = 0;
            $now = Carbon::now();

            if (auth()->check()) {
                $cronjobs = CronJob::where('created_by', auth()->id())->get();

                foreach ($cronjobs as $job) {

                    // Last service for this car and service type
                    $lastService = CarService::where('carid', $job->car_id)
                        ->where('servicetype', $job->servicetype_id)
                        ->orderByDesc('servicedate')
                        ->first();

                    if (!$lastService) continue;

                    $serviceDate = Carbon::parse($lastService->servicedate);
                    $period = strtolower($job->period); // 'daily', 'monthly', 'yearly'

                    // Next due date
                    $nextDue = match ($period) {
                        'day' => $serviceDate->copy()->addDays($job->interval),
                        'monthy' => $serviceDate->copy()->addMonths($job->interval),
                        'year' => $serviceDate->copy()->addYears($job->interval),
                    };

                    // Trigger reminder
                    $triggerDate = $nextDue->copy()->subDays($job->remindbefore_days);

                    // Check if now is within reminder window
                    if ($now >= $triggerDate && $now <= $nextDue) {
                        $statusAlert++;
                    }
                }
            }

            // Share with all views
            $view->with('statusAlert', $statusAlert);
        });
    }
}
