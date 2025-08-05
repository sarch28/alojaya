@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')
<div class="container py-4">
    <h1>Editar Usuario</h1>

    <form action="{{ route('admin.usuarios.update', $usuario->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $usuario->name) }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $usuario->email) }}" required>
        </div>

        <div class="mb-3">
            <label>Tipo</label>
            <select name="tipo" class="form-control">
                <option value="" {{ $usuario->tipo == '' ? 'selected' : '' }}></option>
                <option value="user" {{ $usuario->tipo == 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ $usuario->tipo == 'admin' ? 'selected' : '' }}>Administrador</option>
            </select>
        </div>

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
