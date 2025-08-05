<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
    $table->id();

    // ─── Claves foráneas existentes ───────────────────
    $table->foreignId('user_id')
          ->nullable()
          ->constrained('users')
          ->onDelete('set null');

    $table->foreignId('propiedad_id')
          ->nullable()
          ->constrained('propiedad')   // o 'propiedades' si es plural
          ->onDelete('set null');

    // ─── NUEVA clave foránea ──────────────────────────
    $table->foreignId('reserva_id')          // 👈🏼 NUEVO
          ->nullable()
          ->constrained('reservas')           // tabla reservas
          ->nullOnDelete();                   // equiv. a onDelete('set null')

    // ─── Datos de PayPal / importe ────────────────────
    $table->string('paypal_order_id')->nullable();
    $table->decimal('monto', 10, 2)->nullable();
    $table->date('fecha_inicio')->nullable();
    $table->date('fecha_fin')->nullable();

    $table->timestamps();   // 👈🏼 debe permanecer el último
});
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
