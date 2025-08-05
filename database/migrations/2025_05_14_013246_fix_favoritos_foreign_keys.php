<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void  //  Método actualizado con tipo de retorno void
    {
        Schema::table('favoritos', function (Blueprint $table) {
            // Eliminar las claves foráneas existentes (si las hay)
            $table->dropForeign(['user_id']);
            $table->dropForeign(['propiedad_id']);
            
            // Agregar las correctas con nombres explícitos
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('cascade');
                  
            $table->foreign('propiedad_id')
                  ->references('id')->on('propiedad') //  ¡Nombre exacto!
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void  //Método actualizado con tipo de retorno void
    {
        Schema::table('favoritos', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['propiedad_id']);
        });
    }
};