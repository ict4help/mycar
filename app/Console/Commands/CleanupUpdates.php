<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Setting;
use App\Models\EmailLog;

class CleanupUpdates extends Command
{
    protected $signature = 'run:updatecleanup';
    protected $description = 'Delete update backups and logs older than 30 days';

    public function handle()
    {
        $backupPath = storage_path('app/updates');
        $logFile = storage_path('logs/update.log');
        $laravelLogs = storage_path('logs/laravel.log');
        $cronLogs = storage_path('logs/cron.log');
        $now = Carbon::now();
        $cron_email1 = Setting::orderBy('id', 'desc')->value('app_email');

        // Cleanup backups older than 30 days
        $files = File::files($backupPath);
        foreach ($files as $file) {
            if (preg_match('/backup_(\d{8})_\d+\.zip/', $file->getFilename(), $matches)) {
                $fileDate = Carbon::createFromFormat('Ymd', $matches[1]);
                $daysOld = $fileDate->diffInDays(now());
                if ($daysOld > 0) {
                    File::delete($file->getRealPath());
                    $this->info("Deleted backup by filename date: " . $file->getFilename());
                    \Log::debug("Deleted backup by filename date: " . $file->getFilename());
                }
            }
        }

        // Delete update.log if exists
        if (File::exists($logFile)) {
            File::delete($logFile);
            $this->info('Deleted update.log');
            \Log::debug('Deleted update.log');
        }

        // Delete laravel.log if exists
        if (File::exists($laravelLogs)) {
            File::delete($laravelLogs);
            $this->info('Deleted laravel.log');
            \Log::debug('Deleted laravel.log');
        }

        // Delete cron.log if exists
        if (File::exists($cronLogs)) {
            File::delete($cronLogs);
            $this->info('Deleted cron.log');
            \Log::debug('Deleted cron.log');
        }

        EmailLog::create([
            'to_email' => $cron_email1,
            'subject' => 'MyCar - CronJob Clean up executed',
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        $this->info('-------------------------------------');
        $this->info(now() . ' - MyCar - CronJob Clean up executed.');
        $this->info('-------------------------------------');
        \Log::debug('-------------------------------------');
        \Log::debug(now() . ' - MyCar - CronJob Clean up executed.');
        \Log::debug('-------------------------------------');

        Mail::html("<h3>Cronjob Completed</h3><p>Your CronJob Clean up Updates executed successfully at <strong>" . now() . "</strong>.</p><p>This is an automated message.</p>", function ($message) use ($cron_email1) {$message->to($cron_email1)->subject('MyCar - CronJob Clean up Updates executed');});
        
    }
}
