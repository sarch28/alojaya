@extends('layouts.admin')

@section('title', 'Panel de Reservas')

@section('content')
<div class="container py-4">
    <h1 class="text-center mb-4" style="color:#6C63FF; font-weight:700;">Lista de Reservas</h1>


    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle table-bordered bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Propiedad</th>
                    <th>Usuario</th>
                    <th>Desde</th>
                    <th>Hasta</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Actualizar Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservas as $reserva)
                <tr>
                    <td>{{ $reserva->id }}</td>
                    <td>{{ $reserva->propiedad->titulo ?? 'Propiedad eliminada' }}</td>
                    <td>{{ $reserva->user->name ?? 'Usuario eliminado' }}</td>
                    <td>{{ $reserva->fecha_inicio }}</td>
                    <td>{{ $reserva->fecha_fin }}</td>
                    <td>${{ $reserva->total }}</td>
                    <td>
                        <span class="badge bg-info text-dark fw-semibold text-capitalize">{{ $reserva->estado }}</span>

                        @if($reserva->estado === 'cancelada' && $reserva->motivo_cancelacion)
                            <div class="mt-1 text-danger small">
                                <strong>Motivo:</strong> {{ $reserva->motivo_cancelacion }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.reservas.actualizarEstado', $reserva->id) }}" method="POST" class="d-grid gap-2">
                            @csrf
                            @method('PUT')

                            <select name="estado" class="form-select form-select-sm" onchange="mostrarCampoMotivo(this)">
                                <option disabled selected>-- Cambiar estado --</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="confirmada">Confirmada</option>
                                <option value="cancelada">Cancelada</option>
                            </select>

                            <!-- Campo motivo (oculto por defecto) -->
                            <input type="text" name="motivo_cancelacion" class="form-control form-control-sm mt-1 d-none" placeholder="Motivo de cancelación">

                            <button type="submit" class="btn btn-sm btn-success">Actualizar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

<!-- Script para mostrar campo de motivo -->
<script>
function mostrarCampoMotivo(selectElement) {
    const form = selectElement.closest('form');
    const inputMotivo = form.querySelector('input[name="motivo_cancelacion"]');

    if (selectElement.value === 'cancelada') {
        inputMotivo.classList.remove('d-none');
        inputMotivo.required = true;
    } else {
        inputMotivo.classList.add('d-none');
        inputMotivo.required = false;
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>