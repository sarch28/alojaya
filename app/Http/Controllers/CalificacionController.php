<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\Propiedad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalificacionController extends Controller
{
    public function store(Request $request, $propiedadId)
    {
        $request->validate([
            'puntuacion' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();

        Calificacion::updateOrCreate(
            ['user_id' => $user->id, 'propiedad_id' => $propiedadId],
            [
                'puntuacion' => $request->puntuacion,
                'comentario' => $request->comentario,
            ]
        );

        return redirect()->back()->with('success', 'Gracias por tu calificación.');
    }
}
