<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pago;
use App\Models\Reserva;
use Barryvdh\DomPDF\Facade\Pdf;


class PagoController extends Controller
{
    /* =====  REGISTRA EL PAGO  ===== */
    public function store(Request $request, $propiedadId)
    {
        $user = Auth::user();

        // ① Validar datos
        $data = $request->validate([
            'orderID'      => 'required|string',
            'monto'        => 'required|numeric',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin'    => 'required|date|after:fecha_inicio',
        ]);

        // ② Crear reserva primero
        $reserva = Reserva::create([
            'user_id'      => $user->id,
            'propiedad_id' => $propiedadId,
            'fecha_inicio' => $data['fecha_inicio'],
            'fecha_fin'    => $data['fecha_fin'],
            'total'        => $data['monto'],
            'estado'       => 'pagado',
        ]);

        // ③ Crear el pago relacionado
        Pago::create([
            'user_id'        => $user->id,
            'propiedad_id'   => $propiedadId,
            'reserva_id'     => $reserva->id,
            'paypal_order_id'=> $data['orderID'],
            'monto'          => $data['monto'],
            'fecha_inicio'   => $data['fecha_inicio'],
            'fecha_fin'      => $data['fecha_fin'],
        ]);

        return response()->json(['success' => true]);
    }

    /* =====  LISTA DE PAGOS DEL USUARIO  ===== */
    public function misPagos()
{
    $user = Auth::user();

    $pagos = Pago::with('propiedad')
                ->where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->get();

    return view('pagos.mis_pagos', compact('pagos'));
}
public function comprobante($pagoId)
{
    $pago = Pago::with('propiedad', 'user')->findOrFail($pagoId);

    $pdf = Pdf::loadView('pagos.comprobante', compact('pago'));
    return $pdf->download('comprobante_pago_' . $pago->id . '.pdf');
}
}
