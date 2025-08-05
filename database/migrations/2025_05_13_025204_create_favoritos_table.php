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
        Schema::create('favoritos', function (Blueprint $table) {
        $table->primary(['user_id', 'propiedad_id']); // Clave primaria compuesta (evita duplicados)
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Integridad referencial
        $table->foreignId('propiedad_id')->constrained('propiedad')->cascadeOnDelete(); // Integridad referencial
        $table->timestamps(); // created_at y updated_at (¡necesarios para attach/detach!)
        
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};
