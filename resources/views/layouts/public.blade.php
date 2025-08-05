<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '¡AlojaYa!')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        body {
            background-color: #f4f6f8;
            font-family: 'Raleway', sans-serif;
        }
        .logo-img {
            height: 55px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/log.png') }}" alt="Logo" class="logo-img">
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item me-2"><span class="nav-link">Hola, {{ auth()->user()->name }}</span></li>
                        @if(auth()->user()->tipo === 'admin')
                            <li class="nav-item me-2"><a class="nav-link" href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
                        @endif
                        <li class="nav-item me-2">
                            <a class="nav-link" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</a>
                            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">
                                @csrf
                            </form>
                        </li>
                    @else
                         <li class="nav-item me-3">
            <a class="nav-link" href="{{ route('login') }}"><i class="fas fa-user"></i> Iniciar Sesión</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Registrarse</a>
          </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container my-4">
        @yield('content')
    </div>
</body>
</html>
