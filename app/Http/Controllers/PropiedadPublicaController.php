<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Propiedad;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PropiedadPublicaController extends Controller
{
    // Mostrar listado de propiedades públicas con filtros
    public function index(Request $request)
    {
        $query = Propiedad::query();

        // Filtro por tipo
        if ($request->has('tipo') && !empty($request->tipo)) {
            $query->where('tipo', $request->tipo);
        }

        // Filtro por ubicación
        if ($request->has('ubicacion') && !empty($request->ubicacion)) {
            $query->where('ubicacion', 'like', '%' . $request->ubicacion . '%');
        }

        // ✅ Filtro por rango de precios
        if ($request->filled('precio_min')) {
            $query->where('precio', '>=', $request->precio_min);
        }

        if ($request->filled('precio_max')) {
            $query->where('precio', '<=', $request->precio_max);
        }

        // Obtener tipos únicos para el formulario
        $tipos = Propiedad::select('tipo')->distinct()->pluck('tipo');

        // Paginación con filtros persistentes
        $propiedades = $query->paginate(9)->withQueryString();

        return view('home', compact('propiedades', 'tipos'));
    }

    // Mostrar detalles de una propiedad y fechas ocupadas
    public function show($id)
    {
        $propiedad = Propiedad::with(['imagenes', 'servicios', 'calificaciones.user'])->findOrFail($id);

        // Obtener fechas ocupadas de reservas activas (no rechazadas)
        $fechasOcupadas = Reserva::where('propiedad_id', $id)
            ->where('estado', '!=', 'rechazada')
            ->get()
            ->flatMap(function ($reserva) {
                $fechas = [];
                $inicio = Carbon::parse($reserva->fecha_inicio);
                $fin = Carbon::parse($reserva->fecha_fin);
                while ($inicio <= $fin) {
                    $fechas[] = $inicio->format('Y-m-d');
                    $inicio->addDay();
                }
                return $fechas;
            });

        // Obtener calificación del usuario autenticado (si existe)
        $calificacionUsuario = null;
        if (Auth::check()) {
            $calificacionUsuario = $propiedad->calificaciones()
                ->where('user_id', Auth::id())
                ->first();
        }

        return view('propiedades.show', compact('propiedad', 'fechasOcupadas', 'calificacionUsuario'));
    }
}
