<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imagenes_propiedad', function (Blueprint $table) {
            $table->id(); // PK
            $table->string('url');
            $table->foreignId('propiedad_id')->constrained('propiedad')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imagenes_propiedad');
    }
};
