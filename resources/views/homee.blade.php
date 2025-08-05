@extends('layouts.app')

@section('title', 'Inicio - AlojaYa')

@section('content')

<style>
    /* Estilos modernos y atractivos */

    /* Fondo del banner de bienvenida */
    .header-banner {
        background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url('{{ asset('images/fondo.png') }}');
        height: 500px;
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: #fff;
        padding: 20px;
    }
    .header-banner h1 {
        font-family: 'Raleway', sans-serif;
        font-weight: 700;
        font-size: 3rem;
        margin-bottom: 10px;
    }
    .header-banner h1.display-5 {
        font-size: 2rem;
        font-weight: 600;
    }
    h3 {
        font-weight: 600;
        margin-top: 15px;
        color: #ff4d4d; /* rojo suave para el subtítulo */
    }

    /* Sección de filtros en caja moderna */
    .filters-container {
        background-color: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        max-width: 1000px;
        margin: -50px auto 30px auto;
    }

    /* Botón Buscar estilo moderno */
    .btn-buscar {
        background-color: #1a73e8;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        color: #fff;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .btn-buscar:hover {
        background-color: #0d5bf1;
    }

    /* Título de la sección de propiedades */
    h1.property-title {
        display: flex;
        align-items: center;
        font-size: 1.75rem;
        color: #1a73e8;
        font-weight: 700;
        margin-bottom: 30px;
    }
    h1.property-title i {
        margin-right: 10px;
        font-size: 1.5rem;
        color: #ff4d4d;
    }

    /* Grid de propiedades */
    .properties-grid {
        gap: 20px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    }

    /* Tarjetas de propiedades */
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: transform 0.2s;
        background-color: #fff;
    }
    .card:hover {
        transform: translateY(-3px);
    }
    .card-img-top {
        height: 250px;
        object-fit: cover;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }
    .card-body {
        padding: 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .card-title {
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
    }
    .property-location {
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    .property-price {
        font-size: 1.2rem;
        font-weight: bold;
        color: #2b7a78;
        margin-top: 10px;
    }
</style>
<!-- Banner de bienvenida -->
<div class="container-fluid p-0 mb-4">
    <div class="header-banner mb-4">
        <h1 class="display-4 fw-bold mb-2 text-center">Bienvenido a</h1>
        <h1 class="display-5 fw-bold text-warning mb-2 text-center">AlojaYa!</h1>
        <h3 class="fw-bold text-center">Encuentra tu lugar ideal para hospedarte</h3>
    </div>
</div>

<!-- Sección de filtros y búsqueda -->
<div class="container mb-5 d-flex justify-content-center">
    <div class="filters-container w-100">
        <form method="GET" action="{{ route('home') }}#resultados">
            <div class="row g-3 align-items-end">

                <!-- Tipo de propiedad -->
                <div class="col-md-4">
                    <label for="tipo" class="form-label fw-semibold">Tipo de propiedad</label>
                    <select name="tipo" id="tipo" class="form-select rounded-pill">
                        <option value="">Seleccione un tipo</option>
                        @foreach ($tipos as $tipo)
                            <option value="{{ $tipo }}" {{ request('tipo') == $tipo ? 'selected' : '' }}>{{ ucfirst($tipo) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Ubicación -->
                <div class="col-md-4">
                    <label for="ubicacion" class="form-label fw-semibold">Ubicación</label>
                    <input type="text" name="ubicacion" id="ubicacion" class="form-control rounded-pill" placeholder="Estado, ciudad, colonia..." value="{{ request('ubicacion') }}">
                </div>

                <!-- Botón Buscar -->
                <div class="col-md-4">
                    <button type="submit" class="btn btn-buscar w-100">Buscar</button>
                </div>

            </div>
        </form>
    </div>
</div>

<!-- Resultados de propiedades -->
<div id="resultados" class="container mb-5">
    <h1 class="property-title mb-4"><i class="fas fa-home"></i> Propiedades Disponibles</h1>

    @if($propiedades->isEmpty())
        <div class="alert alert-info text-center">
            No hay propiedades disponibles en este momento.
        </div>
    @else
        <div class="properties-grid">
            @foreach($propiedades as $propiedad)
                <div class="card h-100" style="border-radius:12px;">
                    <a href="{{ route('propiedades.show', $propiedad->id) }}" class="text-decoration-none text-dark">
                        @if($propiedad->imagen_principal)
                            <img src="{{ asset('storage/' . $propiedad->imagen_principal) }}" class="card-img-top" alt="{{ $propiedad->titulo }}">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:250px;">
                                Sin imagen
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title">{{ $propiedad->titulo }}</h5>
                                <p class="property-location"><i class="fas fa-map-marker-alt me-2"></i>{{ $propiedad->ubicacion }}</p>
                                <p class="card-text">{{ Str::limit($propiedad->descripcion, 100) }}</p>
                            </div>
                            <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                                <span class="property-price">${{ $propiedad->precio }} MXN</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
<!-- FOOTER -->
<footer class="bg-dark text-white mt-5">
    <div class="container py-4">
        <div class="row">
            <!-- Info -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">AlojaYa</h5>
                <p>Tu plataforma local para encontrar alojamiento.</p>
                <p><i class="fas fa-map-marker-alt me-2"></i>Ocosingo, Chiapas, México</p>
            </div>

            <!-- Enlaces -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Enlaces rápidos</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Inicio</a></li>
                    <li><a href="{{ route('propiedades.index') }}" class="text-white text-decoration-none">Propiedades</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Contacto</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Políticas de privacidad</a></li>
                </ul>
            </div>

            <!-- Contacto -->
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Contáctanos</h5>
                <p><i class="fas fa-envelope me-2"></i> alojaya.com</p>
                <p><i class="fas fa-phone me-2"></i> +52 961 163 7105</p>
                <p>
                    <a href="https://www.facebook.com/sara.cg.73664/" class="text-white me-2"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="https://www.instagram.com/sarchg2/" class="text-white me-2"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-whatsapp fa-lg"></i></a>
                </p>
            </div>
        </div>

        <hr class="border-secondary">
        <div class="text-center small">
            © {{ date('Y') }} AlojaYa. Todos los derechos reservados.
        </div>
    </div>
      
</footer>
@endsection