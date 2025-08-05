@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
<div class="container py-4">
    <h1 class="text-center mb-4" style="color:#6C63FF; font-weight:700;">Usuarios Registrados</h1>

    {{-- Alertas de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    {{-- Filtros --}}
    <form method="GET" action="{{ route('admin.usuarios.index') }}" class="row g-3 mb-4 bg-white p-3 rounded shadow-sm">
        <div class="col-md-3">
            <input type="text" name="nombre" class="form-control" placeholder="Buscar por nombre" value="{{ request('nombre') }}">
        </div>
        <div class="col-md-3">
            <input type="text" name="email" class="form-control" placeholder="Buscar por email" value="{{ request('email') }}">
        </div>
        <div class="col-md-3">
            <select name="tipo" class="form-select">
                <option value="">Todos los tipos</option>
                <option value="admin" {{ request('tipo') == 'admin' ? 'selected' : '' }}>Administrador</option>
                <option value="user" {{ request('tipo') == 'user' ? 'selected' : '' }}>User</option>
            </select>
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-primary w-200">Buscar</button>
        </div>
        <div class="col-md-1">
            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>

    <div class="d-flex justify-content-between mb-4">
            <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">Crear Usuarios</a>
    </div>

    {{-- Tabla de usuarios --}}
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-hover align-middle table-bordered bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                    <th>Reporte de Pagos</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->id }}</td>
                        <td>{{ $usuario->name }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>{{ ucfirst($usuario->tipo) }}</td>
                        <td>
                            <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" class="btn btn-sm btn-warning">Editar</a>
                            <button class="btn btn-sm btn-danger" onclick="mostrarModal('{{ route('admin.usuarios.destroy', $usuario->id) }}')">Eliminar</button>
                        </td>
                        <td>
                            @if ($usuario->pagos->count())
                                <a href="{{ route('admin.reportes.pagos.cliente.pdf', $usuario->id) }}" class="btn btn-info btn-sm">
                                    Generar Reporte
                                </a>
                            @else
                                <span class="badge bg-secondary">Sin pagos</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Paginación --}}
        <div class="mt-3">
            {{ $usuarios->links() }}
        </div>
    </div>
</div>

{{-- Modal personalizado igual al de propiedades --}}
<div id="modal-eliminar" class="position-fixed top-0 start-0 w-100 h-100 d-none justify-content-center align-items-center" style="z-index: 9999; background-color: rgba(0, 0, 0, 0.5);">
    <div class="modal-contenido bg-white p-4 rounded-4 shadow-lg text-center">
        <div class="mb-3">
            <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 2.5rem;"></i>
        </div>
        <h5 class="text-dark fw-bold mb-2">¿Estás seguro de eliminar este usuario?</h5>
        <form id="form-eliminar" method="POST">
            @csrf
            @method('DELETE')
            <div class="d-flex justify-content-center gap-2 mt-4">
                <button type="button" onclick="cerrarModal()" class="btn btn-secondary px-4">Cancelar</button>
                <button type="submit" class="btn btn-danger px-4">Eliminar</button>
            </div>
        </form>
    </div>
</div>

<style>
    .modal-contenido {
        max-width: 300px; /* Puedes cambiar a 280px o 320px si quieres más pequeño o más grande */
        width: 100%;
    }
</style>

</div>
@endsection

@section('scripts')
<script>
    function mostrarModal(url) {
        const modal = document.getElementById('modal-eliminar');
        const form = document.getElementById('form-eliminar');
        form.action = url;
        modal.classList.remove('d-none');
        modal.classList.add('d-flex');
    }

    function cerrarModal() {
        const modal = document.getElementById('modal-eliminar');
        modal.classList.remove('d-flex');
        modal.classList.add('d-none');
    }
</script>
@endsection
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>