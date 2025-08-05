<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Propiedad;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\PropiedadPublicaController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PropiedadController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminReservaController;
use App\Http\Controllers\Admin\ReportePagoController;
use App\Http\Controllers\PaypalController;

/*
|--------------------------------------------------------------------------
| Páginas públicas
|--------------------------------------------------------------------------
*/
Route::get('/', [PropiedadPublicaController::class, 'index'])->name('home');
Route::get('/propiedades', [PropiedadPublicaController::class, 'index'])->name('propiedades.index');
Route::get('/propiedades/{id}', [PropiedadPublicaController::class, 'show'])->name('propiedades.show');

/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Redirección según tipo de usuario
Route::get('/redirect', function () {
    if (Auth::check() && Auth::user()->tipo === 'admin') {
        return redirect()->route('admin.reservas.index');
    }
    return redirect()->route('home');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| Usuario autenticado
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Reservas
    Route::get('/mis-reservas', [ReservaController::class, 'misReservas'])->name('reservas.mis');
    Route::post('/reservar/{id}', [ReservaController::class, 'store'])->name('reservas.store');
    
    // Calificaciones
    Route::post('/propiedades/{id}/calificar', [CalificacionController::class, 'store'])->name('calificaciones.store');

    // Pago con PayPal
    Route::get('/pagar/{propiedad}', function (Propiedad $propiedad) {
        return view('paypal', compact('propiedad'));
    })->name('paypal.pagar');

    Route::post('/paypal/pago/{propiedad}', [PagoController::class, 'store'])->name('paypal.store');

    // Perfil
    Route::get('/profile/edit', function () {
        return view('profile.edit');
    })->name('profile.edit');
});

/*
|--------------------------------------------------------------------------
| Panel de administración (solo admin)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Reservas
    Route::get('/reservas', [AdminReservaController::class, 'index'])->name('reservas.index');
    Route::put('/reservas/{id}/actualizar-estado', [AdminReservaController::class, 'actualizarEstado'])->name('reservas.actualizarEstado');

    // Usuarios
Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
Route::get('/usuarios/create', [UserController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/{id}/edit', [UserController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/{id}', [UserController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('usuarios.destroy');


    // Propiedades
    Route::resource('propiedades', PropiedadController::class)->except(['show']);
    Route::delete('propiedades/imagen/{id}', [PropiedadController::class, 'deleteImagen'])->name('propiedades.deleteImagen');

    // Reportes de pagos
    Route::get('/reportes/pagos/clientes', [ReportePagoController::class, 'vistaCliente'])->name('reportes.pagos.clientes');
    Route::get('/reportes/pagos/clientes/{id}/pdf', [ReportePagoController::class, 'generarClientePDF'])->name('reportes.pagos.cliente.pdf');
});

/*
|--------------------------------------------------------------------------
| Ruta general para reservas (por si la usas en vista)
|--------------------------------------------------------------------------
*/
Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index'); // Si tienes vista de todas (opcional)

Route::get('/mis-reservas', [ReservaController::class, 'misReservas'])->name('reservas.mis');

Route::post('/paypal/{propiedad}', [PaypalController::class, 'store'])->name('paypal.store')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/mis-pagos', [App\Http\Controllers\PagoController::class, 'misPagos'])->name('pagos.mis_pagos');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/mis-pagos', [PagoController::class, 'misPagos'])->name('pagos.misPagos');
});

Route::get('/mis-pagos', [PagoController::class, 'misPagos'])->name('pagos.mis_pagos');

Route::get('/mis-pagos/{pago}/comprobante', [PagoController::class, 'comprobante'])->name('pagos.comprobante');


Route::middleware('auth')->group(function () {
    // ... otras rutas ...

    Route::get('/mis-pagos', [PagoController::class, 'misPagos'])->name('pagos.mis_pagos');
    Route::get('/comprobante/{id}', [PagoController::class, 'comprobante'])->name('pagos.comprobante');
});

// RUTA PARA MOSTRAR EL MODAL DE ELIMINACIÓN
Route::post('/admin/propiedades/eliminar-modal/{id}', [App\Http\Controllers\Admin\PropiedadController::class, 'showDeleteModal'])->name('admin.propiedades.showDeleteModal');
Route::delete('/admin/propiedades/{id}', [PropiedadController::class, 'destroy'])->name('admin.propiedades.destroy');
// En routes/web.php
Route::get('/admin/usuarios', [UserController::class, 'index'])->name('admin.usuarios.index');
