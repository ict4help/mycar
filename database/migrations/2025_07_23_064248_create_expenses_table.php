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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('carid');
            $table->string('shopname');
            $table->string('shopdate');
            $table->integer('carodometer')->unsigned();
            $table->string('carodometertype');
            $table->string('expensestype');
            $table->string('currency');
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
        Schema::dropIfExists('expenses');
    }
};
