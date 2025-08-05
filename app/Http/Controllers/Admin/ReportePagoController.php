<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pago;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportePagoController extends Controller
{
    public function vistaCliente()
    {
        $usuarios = User::has('pagos')->get();
        return view('admin.reportes.vista-cliente', compact('usuarios'));
    }

    public function generarClientePDF($userId)
{
    $usuario = User::findOrFail($userId);
    $pagos = Pago::where('user_id', $userId)->with('propiedad')->get();

    $pdf = Pdf::loadView('admin.reportes.pdf-cliente', compact('usuario', 'pagos'));

    if (request()->has('descargar')) {
        return $pdf->download('reporte_pagos_' . $usuario->name . '.pdf');
    }

    return $pdf->stream('reporte_pagos_' . $usuario->name . '.pdf');
}
}

