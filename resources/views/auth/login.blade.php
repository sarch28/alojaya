{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<!-- Estilo de botón violeta -->
<style>
    .btn-primary {
        background-color: #A17DE3;
        border-color: #A17DE3;
    }

    .btn-primary:hover {
        background-color: #8d6dd0;
        border-color: #8d6dd0;
    }

    .btn-primary:focus,
    .btn-primary:active {
        box-shadow: 0 0 0 0.2rem rgba(161, 125, 227, 0.5);
    }
</style>

<!-- Fondo decorativo -->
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
                    <h3 class="text-white my-2">Iniciar sesión</h3>
                </div>

                <div class="card-body p-4">

                    {{-- Mensaje global de error --}}
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Errores de validación --}}
                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        {{-- Correo --}}
                        <div class="mb-3">
                            <label class="form-label" for="email">Correo electrónico</label>
                            <input  type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required autofocus
                                    class="form-control @error('email') is-invalid @enderror">

                            @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Contraseña --}}
                        <div class="mb-3">
                            <label class="form-label" for="password">Contraseña</label>
                            <input  type="password"
                                    id="password"
                                    name="password"
                                    required
                                    class="form-control @error('password') is-invalid @enderror">

                            @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Recuérdame --}}
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">Recuérdame</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                    </form>
                </div>

                <div class="card-footer text-center bg-light">
                    <p class="mb-0">¿No tienes una cuenta?<br>
                        <a href="{{ route('register') }}">Regístrate aquí</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
