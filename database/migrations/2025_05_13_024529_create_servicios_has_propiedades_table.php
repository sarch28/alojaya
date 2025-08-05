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
        Schema::create('servicios_has_propiedades', function (Blueprint $table) {
            $table->unsignedBigInteger('servicios_id');
            $table->unsignedBigInteger('propiedad_id');

            //llave primaria
            $table->primary(['servicios_id', 'propiedad_id']);

            $table->foreign('servicios_id')->references('id')->on('servicios')->onDelete('cascade');
            $table->foreign('propiedad_id')->references('id')->on('propiedad')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicios_has_propiedades');
    }
};
