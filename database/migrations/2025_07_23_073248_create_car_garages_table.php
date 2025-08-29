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
            $table->string('name', 45);
            $table->string('carvin', 45);
            $table->integer('caryear')->unsigned();
            $table->string('carpurchasedate', 10);
            $table->integer('cargarageodometer')->unsigned();
            $table->string('carodometertype', 4);
            $table->decimal('carpurchaseprice', 15, 2);
            $table->string('currency', 4);
            $table->string('carfueltype', 4);
            $table->string('carfuelunit', 4);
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
