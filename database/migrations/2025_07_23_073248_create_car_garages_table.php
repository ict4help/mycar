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
        Schema::create('car_garages', function (Blueprint $table) {
            $table->id();
            $table->string('carname');
            $table->string('carvin');
            $table->integer('caryear')->unsigned();
            $table->string('carpurchasedate');
            $table->integer('cargarageodometer')->unsigned();
            $table->string('carodometertype');
            $table->decimal('carpurchaseprice', 15, 2);
            $table->string('currency');
            $table->string('carfueltype');
            $table->string('carfuelunit');
            $table->integer('cartankcapacity')->unsigned();
            $table->text('carnote')->nullable();
            $table->string('make_default', 3);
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
        Schema::dropIfExists('car_garages');
    }
};
