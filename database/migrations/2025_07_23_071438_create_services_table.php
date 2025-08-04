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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('carid');
            $table->string('servicename');
            $table->string('servicedate');
            $table->integer('carodometer')->unsigned();
            $table->string('carodometertype');
            $table->string('servicetype');
            $table->string('currency');
            $table->decimal('servicecost', 15, 2);
            $table->text('servicenote')->nullable();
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
        Schema::dropIfExists('services');
    }
};
