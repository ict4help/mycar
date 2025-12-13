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
            $table->unsignedInteger('carodometertype');
            $table->decimal('carpurchaseprice', 15, 2);
            $table->unsignedInteger('currency');
            $table->unsignedInteger('carfueltype');
            $table->unsignedInteger('carfuelunit');
            $table->integer('cartankcapacity')->unsigned();
            $table->text('carnote')->nullable();
            $table->string('make_default', 3);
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
        Schema::dropIfExists('car_garages');
    }
};
