@extends('layouts.app')

@section('title', 'Mis Pagos')

@section('content')
<style>
    body, .card, .btn {
        font-family: Arial, sans-serif;
    }
    .titulo-principal {
        font-size: 2rem;
        font-weight: bold;
        text-align: center;
        margin-bottom: 2rem;
        color: #2c3e50;
    }
</style>

<div class="container mt-5">
    <h1 class="titulo-principal">Historial de Pagos</h1>

    @forelse($pagos as $pago)
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2 text-primary">{{ $pago->propiedad->titulo ?? 'Propiedad eliminada' }}</h5>
                <p class="mb-1"><strong>Fechas:</strong> {{ $pago->fecha_inicio }} a {{ $pago->fecha_fin }}</p>
                <p class="mb-1"><strong>Monto pagado:</strong> ${{ number_format($pago->monto, 2) }} MXN</p>
                <p class="mb-3"><small><strong>ID de orden PayPal:</strong> {{ $pago->paypal_order_id }}</small></p>

                {{-- BOTÓN PARA DESCARGAR COMPROBANTE --}}
                <a href="{{ route('pagos.comprobante', $pago->id) }}" target="_blank" class="btn btn-outline-primary">
                    <i class="fas fa-file-pdf"></i> Descargar comprobante PDF
                </a>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">No hay pagos registrados.</div>
    @endforelse
</div>
@endsection
