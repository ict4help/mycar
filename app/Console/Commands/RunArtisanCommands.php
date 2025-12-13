<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Setting;
use App\Models\EmailLog;

class RunArtisanCommands extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:artisancommands';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run Artisan Commands for View, Language, Config, Cache, Dump-Autoload, Route clear';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $cronjobstatus = Setting::orderBy('id', 'desc')->value('cronjobartisancommand');
        $cron_email1 = Setting::orderBy('id', 'desc')->value('app_email');
        // dd($cron_email1);

        if ($cronjobstatus === 'YES') {

            \Artisan::call('cache:clear');
            \Artisan::call('cache:forget available_locales');
            \Artisan::call('config:clear');
            \Artisan::call('view:clear');
            \Artisan::call('route:clear');
            shell_exec('composer dump-autoload');
            \Artisan::call('optimize:clear');
            // \Artisan::call('key:generate');

            $this->info('Cron executed...');
            \Log::debug('Cron executed...');

        }else{
            $this->info('Cron not executed...');
            \Log::debug('Cron not executed...');
        }

        EmailLog::create([
            'to_email' => $cron_email1,
            'subject' => 'MyCar - CronJob Artisan Commands executed',
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        $this->info('-------------------------------------');
        $this->info(now() . ' - MyCar - CronJob Artisan Commands executed.');
        $this->info('-------------------------------------');
        \Log::debug('-------------------------------------');
        \Log::debug(now() . ' - MyCar - CronJob Artisan Commands executed.');
        \Log::debug('-------------------------------------');

        Mail::html("<h3>Cronjob Completed</h3><p>Your CronJob Artisan Commands executed successfully at <strong>" . now() . "</strong>.</p><p>This is an automated message.</p>", function ($message) use ($cron_email1) {$message->to($cron_email1)->subject('MyCar - CronJob Artisan Commands executed');});
    }
}
