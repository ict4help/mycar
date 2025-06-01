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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('userstate');
            $table->string('status');
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('userlicense');
            $table->string('language')->nullable(); // nullable so we can fallback
            $table->string('password');
            $table->string('created_by');
            $table->string('updated_by');
            $table->rememberToken();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('users')->insert(
            array(
                [
                'name' => 'Admin',
                'role' => 'Admin',
                'userstate' => 'C',
                'status' => 'Enabled',
                'email' => 'admin@admin.com',
                'password' => '$2y$12$4JqIW4q8DFoEoBVyAFo2jO2RcojWK4gfR93NeInXmatXRl2k9Yp4K', //admin123456
                'created_by' => '1',
                ],
                [
                'name' => 'User',
                'role' => 'User',
                'userstate' => 'C',
                'status' => 'Enabled',
                'email' => 'user@admin.com',
                'password' => '$2y$12$Lkt9QD7MOOHsNfRG4GOPIObHfNppOMp9siHrAkPv9tD.X/KX/BXwy', //user123456
                'created_by' => '1',
                ],
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
