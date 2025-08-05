<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>@yield('title','¡AlojaYa!')</title>

    {{-- Bootstrap y fuentes --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@500;700&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link rel="icon" href="{{ asset('images/logo.ico') }}" />

    {{-- Estilos globales --}}
    <style>
        body {
            font-family: 'Raleway', sans-serif;
            background: linear-gradient(to bottom, #ffffff, #f0f0f5);
            color: #333;
        }

        .navbar-aloja {
            background: #002244;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            z-index: 1030;
            position: relative;
        }

        .navbar-aloja .nav-link {
            font-weight: 600;
            color: #fff !important;
            transition: 0.3s;
        }

        .navbar-aloja .nav-link:hover,
        .navbar-aloja .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .dropdown-item i {
            width: 18px;
        }

        .dropdown-menu {
            background-color: #ffffff;
            border-radius: 8px;
            border: 1px solid #ddd;
            min-width: 180px;
            z-index: 1055;
        }

        .dropdown-menu .dropdown-item {
            color: #333;
            font-weight: 500;
        }

        .dropdown-menu .dropdown-item:hover {
            background-color: #f0f0f5;
            color: #004080;
        }

        .navbar,
        .navbar .container {
            overflow: visible !important;
        }

        footer {
            margin-top: auto;
        }
    </style>

    @stack('head')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-aloja">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center text-white fw-bold fs-4" href="{{ route('home') }}">
            <i class="fas fa-house me-2"></i> AlojaYa!
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div id="navbarMain" class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-center gap-3 flex-row flex-wrap">
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://maps.app.goo.gl/UsGoBQPTvo5dW9KfA" target="_blank">
                            <i class="fas fa-map-marker-alt me-1"></i>Ubicación
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('reservas.mis') }}">Mis reservas</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pagos.mis_pagos') }}">Mis pagos</a></li>
                    @if(auth()->user()->tipo === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-cog me-1"></i>Panel Admin
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1 fa-lg"></i>{{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item text-danger" href="#"
                                   onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                   <i class="fas fa-sign-out-alt me-2"></i>Cerrar sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                @endauth

                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registrarse</a></li>
                @endguest
            </ul>
        </div>
    </div>

    {{-- Formulario logout oculto --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</nav>

{{-- CONTENIDO PRINCIPAL --}}
<main style="min-height: 60vh">@yield('content')</main>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

</body>
</html>
