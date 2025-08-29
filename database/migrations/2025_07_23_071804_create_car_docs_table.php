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
        Schema::create('car_docs', function (Blueprint $table) {
            $table->id();
            $table->string('carid', 4)->nullable();
            $table->string('car_selection', 1)->nullable();
            $table->string('carpath', 45)->nullable();
            $table->string('carpicture', 45)->nullable();
            $table->string('cardocument', 45)->nullable();
            $table->string('created_by', 4)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_docs');
    }
};
