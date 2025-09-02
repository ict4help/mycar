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
            $table->string('name', 45)->unique();
            $table->string('role', 10);
            $table->string('userstate', 4);
            $table->string('status', 8);
            $table->string('email', 45)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('userlicense', 10);
            $table->string('language', 4);
            $table->string('password', 100);
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();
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
                'userlicense' => '0',
                'language' => 'en',
                'password' => Hash::make('admin123456'),
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'name' => 'User',
                'role' => 'User',
                'userstate' => 'NC',
                'status' => 'Enabled',
                'email' => 'user@admin.com',
                'userlicense' => '0',
                'language' => 'en',
                'password' => Hash::make('user123456'),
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
        Schema::dropIfExists('users');
    }
};
