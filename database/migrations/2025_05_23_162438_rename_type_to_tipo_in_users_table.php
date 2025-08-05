<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Opción 1: Solución más segura con SQL directo
        if (Schema::hasColumn('users', 'tipo')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('tipo');
            });
        }

        DB::statement("ALTER TABLE users CHANGE Type tipo ENUM('admin', 'user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users CHANGE tipo Type ENUM('admin', 'user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user'");
    }
};