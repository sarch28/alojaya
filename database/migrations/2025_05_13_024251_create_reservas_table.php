<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->decimal('total',10, 2);
            $table->string('estado');

            $table->foreignId('propiedad_id')->constrained('propiedad')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // <- aquí el cambio
            
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
