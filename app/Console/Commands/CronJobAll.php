<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\File;
use App\Helpers\DatabaseBackupHelper;
use Illuminate\Support\Facades\Log;
use App\Models\Setting;
use App\Models\EmailLog;

class CronJobAll extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:cron-job-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run all the Cron Jobs at ones inclusive DB Backup';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $cronjobArtisanstatus = Setting::orderBy('id', 'desc')->value('cronjobartisancommand');
        $cron_email1 = Setting::orderBy('id', 'desc')->value('app_email');

        if ($cronjobArtisanstatus === 'YES') {
            \Artisan::call('run:updatecleanup');
            \Artisan::call('run:artisancommands');
            \Artisan::call('run:cronjob-alerts');

            $this->info('-------------------------------------');
            $this->info(now() . ' - All Cron executed...');
            $this->info('-------------------------------------');
            \Log::debug('-------------------------------------');
            \Log::debug(now() . ' - All Cron executed...');
            \Log::debug('-------------------------------------');
        }else{
            \Artisan::call('run:updatecleanup');

            $this->info('-------------------------------------');
            $this->info(now() . ' - All Cron executed - No Artisan Commands...');
            $this->info('-------------------------------------');
            \Log::debug('-------------------------------------');
            \Log::debug(now() . ' - All Cron executed - No Artisan Commands...');
            \Log::debug('-------------------------------------');
        }

        EmailLog::create([
            'to_email' => $cron_email1,
            'subject' => 'MyCar - CronJob All executed',
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        // ------------ DB BACKUP -----------------
        $mysqldumpPath = DatabaseBackupHelper::findMysqldumpPath();

        if (!$mysqldumpPath) {
            Log::error("mysqldump not found on this system.");
            $this->error("mysqldump not found. Backup aborted.");
            return 1;
        }

        Log::info("Using mysqldump located at: $mysqldumpPath");

        $db = [
            'host' => env('DB_HOST'),
            'port' => env('DB_PORT', 3306),
            'name' => env('DB_DATABASE'),
            'user' => env('DB_USERNAME'),
            'pass' => env('DB_PASSWORD'),
        ];

        // Backup file
        $path = storage_path('app/dbbackups');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        $outputPath = $path . '/backup.sql';

        // Escape safely
        $host     = $db['host'];
        $port     = $db['port'];
        $username = $db['user'];
        $password = $db['pass'];
        $database = $db['name'];

        // Build command
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // Windows must use cmd /c and quoted paths
            $fullCommand = 'cmd /c "' .
                '"' . $mysqldumpPath . '"' .
                " -h\"$host\" -P\"$port\" -u\"$username\" -p\"$password\" \"$database\"" .
                " > \"$outputPath\"" .
                '"';

            $logCommand = 'cmd /c "' .
                '"' . $mysqldumpPath . '"' .
                " -h\"$host\" -P\"$port\" -u\"$username\" -p\"********\" \"$database\"" .
                " > \"$outputPath\"" .
                '"';
        } else {
            // Linux / Mac
            $fullCommand =
                "\"$mysqldumpPath\" -h\"$host\" -P\"$port\" -u\"$username\" -p\"$password\" \"$database\" > \"$outputPath\"";

            $logCommand =
                "\"$mysqldumpPath\" -h\"$host\" -P\"$port\" -u\"$username\" -p\"********\" \"$database\" > \"$outputPath\"";
        }

        Log::debug("Executing backup command: $logCommand");

        $output = [];
        $result = 0;

        exec($fullCommand, $output, $result);

        // Log output for debugging
        Log::debug("Backup Output: " . implode("\n", $output));
        Log::debug("Backup Result Code: $result");

        if ($result !== 0) {
            Log::error("Backup failed.");
            $this->error("Backup failed.");
            return 1;
        }

        // Success
        $this->info("-------------------------------------");
        $this->info(now() . " - MyCar - DB Backup completed.");
        $this->info("-------------------------------------");

        Log::debug("-------------------------------------");
        Log::debug(now() . " - MyCar - DB Backup completed.");
        Log::debug("-------------------------------------");

        Mail::html("<h3>Cronjob Completed</h3><p>Your CronJob All executed successfully at <strong>" . now() . "</strong>.</p><p>This is an automated message.</p>", function ($message) use ($cron_email1) {$message->to($cron_email1)->subject('MyCar - CronJob All executed');});

        return 0;
    }
}
