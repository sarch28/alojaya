@extends('layouts.app') 

@section('title', 'Registro')

@section('content')
<!-- Fondo decorativo que ocupa toda la pantalla -->
<!-- Fondo decorativo que ocupa toda la pantalla -->

<style>
    .btn-primary {
        background-color: #A17DE3;
        border-color: #A17DE3;
    }

    .btn-primary:hover {
        background-color: #8d6dd0; /* un poco más oscuro al hacer hover */
        border-color: #8d6dd0;
    }

    .btn-primary:focus,
    .btn-primary:active {
        box-shadow: 0 0 0 0.2rem rgba(161, 125, 227, 0.5);
    }
</style>

<div style="
    position: fixed; 
    top:0; left:0; 
    width:100%; height:100%; 
    background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1500&q=80'); 
    background-size: cover; 
    background-position: center; 
    z-index: -2;">
</div>

<!-- Capa oscura encima del fondo -->
<div style="
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
    z-index: -1;">
</div>


<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh">
    <div class="row w-100">
        <div class="col-lg-4 col-md-6 mx-auto">
            <div class="card shadow-lg rounded-3" style="background-color: rgba(255,255,255,0.95);">

                <div class="card-header text-center" style="background:#A17DE3">
                    <h3 class="text-white my-2">Registrarse</h3>
                </div>

                <div class="card-body p-4">

                    {{-- ⚠️ mensaje global --}}
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- ⚠️ errores de validación --}}
                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre completo</label>
                            <input type="text" class="form-control" id="name" name="name" required value="{{ old('name') }}">
                            @error('name')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" required value="{{ old('email') }}">
                            @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Contraseña --}}
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Confirmar contraseña --}}
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            @error('password_confirmation')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Botón --}}
                        <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                    </form>
                </div>

                <div class="card-footer text-center bg-light">
                    <p class="mb-0">¿Ya tienes una cuenta?<br>
                        <a href="{{ route('login') }}">Inicia sesión</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
