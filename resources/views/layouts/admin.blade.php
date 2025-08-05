<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>@yield('title', 'Panel Admin - AlojaYa')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <style>
        /* Fuente moderna y suaves bordes */
        body {
            margin: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            display: flex;
            height: 100vh;
            background-color: #f0f2f5;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: linear-gradient( #0d1b2a); /* color más bonito y combinado   #4B00FF */
            padding-top: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
            transition: background 0.3s;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 15px;
        }

        /* Logo */
        .logo-img {
            width: 120px;
            margin-bottom: 30px;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
        }

        /* Enlaces del menú */
        .sidebar a {
            width: 100%;
            padding: 15px 20px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: background 0.2s, transform 0.2s;
        }

        /* Hover en los enlaces */
        .sidebar a:hover {
            background-color: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }

        /* Iconos (opcional) */
        .sidebar a i {
            margin-right: 10px;
        }

        /* Contenedor principal */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Barra de navegación superior */
        nav {
            background-color: #fff;
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-bottom-left-radius: 8px;
        }

        /* Texto de bienvenida y botón de cerrar sesión */
        nav div {
            font-weight: 600;
            font-size: 1.1em;
        }

        /* Enlace cerrar sesión con estilo más moderno */
        nav a {
            color: #e74c3c;
            font-weight: 600;
            text-decoration: none;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* Contenido principal */
        main {
            padding: 25px;
            flex: 1;
            overflow-y: auto;
        }

        /* Añadido un poco de espaciado y fuente mejorada */
        @import url('https://fonts.googleapis.com/css2?family=Raleway&display=swap');

        body, nav, main {
            font-family: 'Raleway', sans-serif;
        }
    </style>
</head>
<body>
    <div class="sidebar">
    <!-- Avatar de Usuario -->
    <div class="text-center mt-3 mb-3">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Avatar" class="rounded-circle shadow" width="70" height="70">

        <div class="text-white mt-2 fw-bold">{{ Auth::user()->name }}</div>
        <small class="text-white-50">Admin</small>
    </div>

    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-house-fill"></i> Inicio
    </a>
    <a href="{{ route('admin.propiedades.index') }}">
        <i class="bi bi-building"></i> Propiedades
    </a>
    <a href="{{ route('admin.reservas.index') }}">
        <i class="bi bi-calendar-check"></i> Reservas
    </a>
    <a href="{{ route('admin.usuarios.index') }}">
        <i class="bi bi-people"></i> Usuarios
    </a>
</div>

    <div class="main-content">
        <nav>
            <div>Bienvenido, {{ Auth::user()->name }}</div>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">
                @csrf
            </form>
        </nav>
        <main>
            @yield('content')
        </main>
    </div>

    <!-- Iconos de Bootstrap Icons (opcional) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    @yield('scripts')
</body>
</html>