<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('app_name', 45);
            $table->string('app_email', 45);
            $table->string('app_link', 100);
            $table->string('registrationstatus', 8);
            $table->string('descstatus', 8);
            $table->string('docstatus', 8);
            $table->string('maintenancestatus', 8);
            $table->string('timezone', 45);
            $table->string('licenseserverpath', 100);
            $table->string('license', 45);
            $table->string('cronjobartisancommand', 3);
            $table->string('appversion', 45);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('settings')->insert(
            array(
                [
                'app_name' => 'MyCar',
                'app_email' => 'admin@admin.com',
                'app_link' => 'https://mysite.local',
                'registrationstatus' => 'Disabled',
                'descstatus' => 'Enabled',
                'docstatus' => 'Enabled',
                'maintenancestatus' => 'Disabled',
                'timezone' => 'UTC',
                'licenseserverpath' => 'https://pms.allinsidemarket.eu',
                'license' => '0',
                'cronjobartisancommand' => 'NO',
                'appversion' => '2.1.0',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
