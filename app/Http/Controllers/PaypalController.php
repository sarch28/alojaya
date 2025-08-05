<?php
// App\Http\Controllers\PaypalController.php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Reserva;
use App\Models\Propiedad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaypalController extends Controller
{
    public function store(Request $request, $propiedadId)
    {
        $user = Auth::user();

        // Validar datos
        $data = $request->validate([
            'orderID'      => 'required|string',
            'monto'        => 'required|numeric',
            'fecha_inicio' => 'required|date',
            'fecha_fin'    => 'required|date|after:fecha_inicio',
        ]);

        // 1. Crear reserva en tu tabla 'reservas'
        $reserva = Reserva::create([
            'user_id'      => $user->id,
            'propiedad_id' => $propiedadId,
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin'    => $data['fecha_fin'],
            'total'        => $data['monto'],
            'estado'       => 'pagado',
        ]);

        // 2. Crear pago relacionado con esa reserva
        Pago::create([
            'user_id'        => $user->id,
            'propiedad_id'   => $propiedadId,
            'reserva_id'     => $reserva->id, // RELACIÓN correcta
            'paypal_order_id'=> $data['orderID'],
            'monto'          => $data['monto'],
            'fecha_inicio'   => $data['fecha_inicio'],
            'fecha_fin'      => $data['fecha_fin'],
        ]);

        // 3. Enviar respuesta a JavaScript
        return response()->json(['success' => true]);
    }
}
