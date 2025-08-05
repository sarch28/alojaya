<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('propiedad', function (Blueprint $table) {
        $table->string('imagen_principal')->nullable()->after('ubicacion');
    });
}

public function down()
{
    Schema::table('propiedad', function (Blueprint $table) {
        $table->dropColumn('imagen_principal');
    });
}

};