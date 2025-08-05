@extends('layouts.app')

@section('title', 'Mis Reservas')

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
        color: #007bff;
    }
</style>

<div class="container mt-5">
    <h1 class="titulo-principal">Mis Reservas</h1>

    @forelse($reservas as $reserva)
        <div class="card mb-4 shadow-sm border-0 rounded-3">
            <div class="card-body">
                <h5 class="card-title mb-3 text-primary">{{ $reserva->propiedad->titulo }}</h5>
                <div class="d-flex justify-content-between mb-2">
                    <div>
                        <strong>Desde:</strong> {{ $reserva->fecha_inicio }}<br>
                        <strong>Hasta:</strong> {{ $reserva->fecha_fin }}
                    </div>
                    <div class="text-end">
                        <strong>Total:</strong> ${{ number_format($reserva->total, 2) }}<br>
                        <strong>Estado:</strong>
                        <span class="badge 
                            {{ $reserva->estado == 'pendiente' ? 'bg-warning text-dark' : 
                                ($reserva->estado == 'confirmada' ? 'bg-success' : 
                                ($reserva->estado == 'cancelada' ? 'bg-danger' : 'bg-secondary')) }}">
                            {{ ucfirst($reserva->estado) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">No tienes reservas registradas.</div>
    @endforelse
</div>
@endsection
