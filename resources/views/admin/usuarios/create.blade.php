@extends('layouts.admin')

@section('title', 'Crear Usuario')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm border-0 rounded-4 p-4 mx-auto" style="max-width: 800px;">  
        <h2 class="text-center mb-4">Crear nuevo Usuario</h2>  

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.usuarios.store') }}" enctype="multipart/form-data" class="card p-4 shadow-sm rounded-4">
            @csrf

            <div class="row g-3">  
                <div class="col-12">
                    <label for="name" class="form-label fw-semibold">Nombre</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="password" class="form-label fw-semibold">Contraseña</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="password_confirmation" class="form-label fw-semibold">Confirmar Contraseña</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    <small class="form-text text-muted">Asegúrate de que ambas contraseñas coincidan.</small>
                </div>

                <div class="col-12">
                    <label for="tipo" class="form-label fw-semibold">Tipo de Usuario</label>
                    <select class="form-select @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required>
                        <option value="user" {{ old('tipo') == 'user' ? 'selected' : '' }}>Usuario</option>
                        <option value="admin" {{ old('tipo') == 'admin' ? 'selected' : '' }}>Administrador</option>
                    </select>
                    @error('tipo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between gap-2 mt-4">
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary w-50">Cancelar</a>
                    <button type="submit" class="btn btn-primary w-50">Guardar Usuario</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
