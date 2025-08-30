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
            $table->string('carid', 4);
            $table->string('shopname', 4);
            $table->string('shopdate', 10);
            $table->integer('carodometer')->unsigned();
            $table->string('carodometertype', 4);
            $table->string('expensestype', 4);
            $table->string('currency', 4);
            $table->decimal('expensescost', 15, 2);
            $table->text('expensesnote')->nullable();
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();            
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
