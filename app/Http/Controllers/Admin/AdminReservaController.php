<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reserva;
use Illuminate\Support\Facades\Auth;

class AdminReservaController extends Controller
{
    /**
     * Muestra todas las reservas (solo para administradores).
     */
    public function index()
    {
        // Solo permite el acceso si el usuario es admin
        if (!Auth::check() || Auth::user()->tipo !== 'admin') {
            return redirect('/'); // redirige al home sin mostrar error
        }

        // Trae las reservas con relaciones
        $reservas = Reserva::with(['propiedad', 'user'])->latest()->get();

        return view('admin.reservas.index', compact('reservas'));
    }

    /**
     * Actualiza el estado de una reserva (solo admin).
     */
    public function actualizarEstado(Request $request, $id)
{
    if (!Auth::check() || Auth::user()->tipo !== 'admin') {
        return redirect('/');
    }

    $request->validate([
        'estado' => 'required|string',
        'motivo_cancelacion' => 'nullable|string|max:255',
    ]);

    $reserva = Reserva::findOrFail($id);
    $reserva->estado = $request->estado;

    // Si el estado es cancelada, guarda el motivo
    if ($request->estado === 'cancelada') {
        $reserva->motivo_cancelacion = $request->motivo_cancelacion;
    } else {
        $reserva->motivo_cancelacion = null; // Limpia si se cambia a otro estado
    }

    $reserva->save();

    return redirect()->route('admin.reservas.index')->with('success', 'Estado actualizado correctamente.');
}

}
