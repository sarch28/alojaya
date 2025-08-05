@extends('layouts.app')

@section('title', 'Reporte por Cliente')

@section('content')
<style>
    body {
        font-family: Arial, sans-serif;
    }
    .titulo-reporte {
        font-size: 28px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 25px;
        text-align: center;
    }
    .table th {
        background-color: #007bff;
        color: white;
        text-align: center;
        vertical-align: middle;
    }
    .table td {
        vertical-align: middle;
    }
    .btn-descargar {
        font-weight: bold;
        font-size: 14px;
    }
</style>

<div class="container mt-5">
    <h2 class="titulo-reporte">Reporte de Pagos por Cliente</h2>

    @if ($usuarios->count())
        <div class="table-responsive">
            <table class="table table-bordered shadow-sm">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Total de Pagos</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td class="text-center">{{ $usuario->pagos->count() }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.reportes.pagos.cliente.pdf', $usuario->id) }}?descargar=true" class="btn btn-sm btn-success btn-descargar">
                                    Descargar PDF <i class="fa fa-download"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-info text-center">No hay usuarios con pagos registrados aún.</div>
    @endif
</div>
@endsection
