<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // ¡Importante!

return new class extends Migration
{
    public function up(): void
    {
        // Paso 1: Normalizar datos existentes (ejecuta solo si es necesario)
        DB::table('users')->whereNotIn('Type', ['admin', 'user'])->update(['Type' => 'user']);

        // Paso 2: Cambiar tipo de columna
        Schema::table('users', function (Blueprint $table) {
            $table->enum('Type', ['admin', 'user'])->default('user')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('Type')->change();
        });
    }
};