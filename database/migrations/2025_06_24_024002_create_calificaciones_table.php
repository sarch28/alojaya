<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('propiedad_id')->constrained('propiedad')->onDelete('cascade');
            $table->tinyInteger('puntuacion'); // del 1 al 5
            $table->text('comentario')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'propiedad_id']); // evita que califiquen 2 veces la misma propiedad
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calificaciones');
    }
};
