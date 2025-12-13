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
        Schema::create('car_expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('carid');
            $table->unsignedInteger('shopname');
            $table->string('shopdate', 10);
            $table->unsignedInteger('carodometer');
            $table->unsignedInteger('carodometertype');
            $table->unsignedInteger('expensestype');
            $table->decimal('expensesqty', 15, 2);
            $table->string('tankfull', 3);
            $table->unsignedInteger('currency');
            $table->decimal('expensescost', 15, 2);
            $table->text('expensesnote')->nullable();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_expenses');
    }
};
