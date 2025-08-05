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
        Schema::create('propiedad', function (Blueprint $table) {
            $table->id(); // ID autoincremental
            $table->string('titulo');
            $table->text('descripcion');
            $table->string('tipo');
            $table->string('ubicacion');
            $table->decimal('precio', 10, 2);
            $table->decimal('calificacion', 3, 2)->nullable(); // Por ejemplo: 4.5
            $table->integer('huespedes');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Relación con la tabla users
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propiedad');
    }
};
