<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;
use App\Models\Propiedad;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller
{
    // 1. Guardar una nueva reserva
    public function store(Request $request, $propiedadId)
    {
        // Validación de fechas
        $request->validate([
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => ['required', 'date', 'after_or_equal:' . $request->fecha_inicio],
        ]);

        // Usuario debe estar autenticado
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Debes iniciar sesión para reservar.');
        }

        // Verificar conflictos de fechas
        $fechaInicio = $request->fecha_inicio;
        $fechaFin = $request->fecha_fin;

        $hayConflicto = Reserva::where('propiedad_id', $propiedadId)
            ->where(function ($query) use ($fechaInicio, $fechaFin) {
                $query->whereBetween('fecha_inicio', [$fechaInicio, $fechaFin])
                    ->orWhereBetween('fecha_fin', [$fechaInicio, $fechaFin])
                    ->orWhere(function ($q) use ($fechaInicio, $fechaFin) {
                        $q->where('fecha_inicio', '<=', $fechaInicio)
                          ->where('fecha_fin', '>=', $fechaFin);
                    });
            })
            ->exists();

        if ($hayConflicto) {
            return redirect()->back()->withInput()->withErrors(['Las fechas seleccionadas ya están ocupadas.']);
        }

        // Calcular total
        $propiedad = Propiedad::findOrFail($propiedadId);
        $dias = Carbon::parse($fechaInicio)->diffInDays(Carbon::parse($fechaFin));
        $total = $propiedad->precio * ($dias ?: 1); // Mínimo 1 día

        // Crear la reserva
        Reserva::create([
            'user_id' => Auth::id(),
            'propiedad_id' => $propiedadId,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'total' => $total,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('propiedades.show', $propiedadId)
            ->with('success', '¡Reserva realizada con éxito!');
    }

    // 2. Ver reservas del usuario autenticado
    public function misReservas()
    {
        $reservas = Reserva::where('user_id', Auth::id())->with('propiedad')->get();
        return view('reservas.mis_reservas', compact('reservas'));
    }

    // 3. Ver todas las reservas (solo admin)
    public function todasReservas()
    {
        if (Auth::user()->tipo !== 'admin') {
            abort(403, 'Acceso no autorizado');
        }

        $reservas = Reserva::with(['user', 'propiedad'])->get();
        return view('admin.reservas.index', compact('reservas'));
    }

    // 4. Actualizar el estado (aceptar o rechazar)
    public function actualizarReserva(Request $request, $id)
    {
        if (Auth::user()->tipo !== 'admin') {
            abort(403, 'Acceso no autorizado');
        }

        $reserva = Reserva::findOrFail($id);

        if ($request->accion === 'aceptar') {
            $reserva->estado = 'aceptada';
        } elseif ($request->accion === 'rechazar') {
            $reserva->estado = 'rechazada';
        }

        $reserva->save();

        return redirect()->route('admin.reservas.index')
            ->with('success', 'Reserva actualizada correctamente.');
    }
}
