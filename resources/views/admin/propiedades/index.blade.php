@extends('layouts.admin')

@section('title', 'Propiedades')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fb;
    }

    .form-control {
        padding: 8px 12px;
        border: 1px solid #ccc;
        font-size: 14px;
        border-radius: 8px;
    }

    .form-control:focus {
        outline: none;
        border-color: #A17DE3;
        box-shadow: 0 0 0 3px rgba(161, 125, 227, 0.3);
    }

    .btn-purple {
        background-color: #A17DE3;
        color: white;
        font-weight: 500;
        border-radius: 8px;
    }

    .btn-purple:hover {
        background-color: #8d6de0;
    }

    .btn-secondary {
        background-color: #6c757d;
        border: none;
        color: white;
        border-radius: 8px;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    .btn-warning {
        background-color: #f0ad4e;
        border: none;
        color: white;
        font-weight: 500;
        border-radius: 6px;
    }

    .btn-warning:hover {
        background-color: #ec971f;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
        color: white;
        font-weight: 500;
        border-radius: 6px;
    }

    .btn-danger:hover {
        background-color: #c82333;
    }

    .table thead {
        background-color: #343a40;
        color: white;
    }

    .card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        padding: 2rem;
    }

    .filtro-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
    }

    /* Modal personalizado */
    .modal-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        background: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .modal-content {
        background: white;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        width: 400px;
        max-width: 90%;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        animation: zoomIn 0.3s ease-in-out;
    }

    .modal-icon.danger {
        background-color: #f8d7da;
        color: #dc3545;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        margin: 0 auto 10px;
        font-size: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    @keyframes zoomIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <h1 class="text-center mb-4" style="color:#6C63FF; font-weight:700;">Lista de Propiedades</h1>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
    @endif

    <form method="GET" action="{{ route('admin.propiedades.index') }}" class="row g-3 mb-4 bg-white p-3 rounded shadow-sm">
        <div class="row g-3">
            <div class="col-md-4">
                <input type="text" name="titulo" value="{{ request('titulo') }}" placeholder="Buscar por título..." class="form-control">
            </div>
            <div class="col-md-4">
                <input type="text" name="ubicacion" value="{{ request('ubicacion') }}" placeholder="Buscar por ubicación..." class="form-control">
            </div>
            <div class="col-md-1">
            <button type="submit" class="btn btn-primary w-200">Buscar</button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('admin.propiedades.index') }}" class="btn btn-secondary">Limpiar</a>
            </div>

        </div>
    </form>

    <div class="d-flex justify-content-between mb-4">
        <a href="{{ route('admin.propiedades.create') }}" class="btn btn-primary">Agregar Propiedad</a>
    </div>

    <div class="table-responsive shadow rounded bg-white">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Precio</th>
                    <th>Ubicación</th>
                    <th>Huéspedes</th>
                    <th>Tipo</th>
                    <th>Imagen</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($propiedades as $propiedad)
                <tr>
                    <td>{{ $propiedad->id }}</td>
                    <td>{{ $propiedad->titulo }}</td>
                    <td class="fw-bold">${{ number_format($propiedad->precio, 2, ',', '.') }}</td>
                    <td>{{ $propiedad->ubicacion }}</td>
                    <td>{{ $propiedad->huespedes }}</td>
                    <td>{{ $propiedad->tipo }}</td>
                    <td>
                        @if($propiedad->imagen_principal)
                        <img src="{{ asset('storage/' . $propiedad->imagen_principal) }}" class="img-thumbnail" width="80" height="80" style="object-fit: cover;">
                        @else
                        <span class="text-muted">No imagen</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.propiedades.edit', $propiedad->id) }}" class="btn btn-sm btn-warning me-2">Editar</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="mostrarModal({{ $propiedad->id }})">Eliminar</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No hay propiedades buscadas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $propiedades->links() }}
    </div>
</div>

<!-- Formulario oculto para enviar DELETE -->
<form id="formEliminar" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Modal de confirmación de eliminación -->
<div id="deleteModal" class="modal-overlay">
    <div class="modal-box">
        <div class="mb-3">
            <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 2.5rem;"></i>
        </div>
        <h5 class="text-dark fw-bold mb-2">¿Estás seguro de eliminar este usuario?</h5>

        <form id="deleteForm" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="button" class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button type="submit" class="btn btn-danger px-4">Eliminar</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function mostrarModal(id) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        form.action = '/admin/propiedades/' + id;
        modal.style.display = 'flex';
    }

    function cerrarModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }

    // Cierra el modal al hacer clic fuera
    window.addEventListener('click', function(e) {
        const modal = document.getElementById('deleteModal');
        const content = document.querySelector('.modal-box');
        if (e.target === modal) {
            cerrarModal();
        }
    });
</script>


<!-- Estilos del modal -->
<style>
.modal-overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100vw; height: 100vh;
    background: rgba(0, 0, 0, 0.4);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.modal-box {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 20px;
    width: 90%;
    max-width: 300px; /* TAMAÑO AJUSTADO AQUÍ */
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    text-align: center;
    animation: fadeInScale 0.3s ease;
}

.modal-icon.danger {
    background-color: #fff3cd;
    color: #ffc107;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    font-size: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.2);
}

.modal-title {
    font-size: 18px;
    margin-bottom: 8px;
}

.modal-text {
    font-size: 13px;
    margin-bottom: 18px;
}


@keyframes fadeInScale {
    from {
        transform: scale(0.8);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection

