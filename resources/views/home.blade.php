@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(to right, #f8f9fa, #e9ecef);
    }

    .hero {
        background-image: url('/images/fondo.png');
        background-size: cover;
        background-position: center;
        padding: 100px 0;
        color: white;
        text-align: center;
        position: relative;
    }

    .hero::before {
        content: "";
        background-color: rgba(0, 0, 0, 0.4);
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
    }

    .hero h1,
    .hero p {
        position: relative;
        z-index: 1;
    }

    .hero h1 {
        font-size: 2.5rem;
        font-weight: bold;
    }

    .hero p {
        font-size: 1.2rem;
    }

    .search-bar {
        margin-top: -40px;
        position: relative;
        z-index: 2;
    }

    .property-card {
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .property-card:hover {
        transform: translateY(-5px);
    }

    .property-card img {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }

    .property-info {
        padding: 1rem;
        flex-grow: 1;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .property-price {
        font-weight: bold;
        color: #198754;
    }

    .property-footer {
        padding: 0.75rem 1rem;
        background-color: #f8f9fa;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.9rem;
    }

    .section-title {
        font-size: 1.5rem;
        margin-bottom: 1rem;
        color: #002244;
        font-weight: bold;
    }

    .footer {
        background-color: #0d1b2a;
        color: white;
        padding: 2rem 1rem;
    }

    .footer a:hover {
        color: white;
    }

    @media (max-width: 576px) {
        .hero h1 {
            font-size: 1.75rem;
        }

        .search-bar {
            flex-direction: column;
        }

        .search-bar .form-control,
        .search-bar .btn {
            width: 100% !important;
            margin-top: 0.5rem;
        }
    }
</style>

<div class="hero">
    <div class="container">
        <h1>Tu hogar ideal te Espera</h1>
        <p>Explora los mejores alojamientos al mejor precio</p>
    </div>
</div>

<div class="container search-bar d-flex justify-content-center gap-2 flex-wrap bg-white shadow p-3 rounded mb-5">
    <form action="{{ route('propiedades.index') }}" method="GET" class="d-flex flex-wrap gap-2 w-100 justify-content-center">
        <input type="text" name="ubicacion" class="form-control" placeholder="Ubicación" style="max-width: 200px;" value="{{ request('ubicacion') }}">

        <select name="tipo" class="form-control" style="max-width: 200px;">
            <option value="" {{ request('tipo') == '' ? 'selected' : '' }}>Tipo</option>
            @foreach($tipos as $tipo)
                <option value="{{ $tipo }}" {{ request('tipo') == $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
            @endforeach
        </select>

        <input type="number" name="precio_min" class="form-control" placeholder="Precio mínimo" style="max-width: 150px;" value="{{ request('precio_min') }}">
        <input type="number" name="precio_max" class="form-control" placeholder="Precio máximo" style="max-width: 150px;" value="{{ request('precio_max') }}">

        <button type="submit" class="btn btn-primary px-4">Buscar</button>
    </form>
</div>

<div class="container mb-5">
    <h2 class="section-title"><i class="fas fa-home me-2"></i>Propiedades Disponibles</h2>

    @if($propiedades->isEmpty())
        <div class="alert alert-warning">No se encontraron propiedades seleccionados.</div>
    @else
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach($propiedades as $propiedad)
                <div class="col d-flex">
                    <a href="{{ route('propiedades.show', $propiedad->id) }}" class="text-decoration-none text-dark w-100">
                        <div class="property-card">
                            {{-- Imagen dinámica --}}
                            @if($propiedad->imagen_principal)
                                <img src="{{ asset('storage/' . $propiedad->imagen_principal) }}" class="card-img-top" alt="{{ $propiedad->titulo }}">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:250px;">Sin imagen</div>
                            @endif

                            {{-- Info --}}
                            <div class="property-info">
                                <p class="text-muted mb-1"><i class="fas fa-map-marker-alt me-1"></i>{{ $propiedad->ubicacion }}</p>
                                <h5 class="fw-bold">{{ $propiedad->nombre }}</h5>
                                <p class="text-secondary">{{ Str::limit($propiedad->descripcion, 100) }}</p>
                                <p class="mb-0">Tipo: <strong>{{ $propiedad->tipo }}</strong></p>
                            </div>

                            {{-- Footer --}}
                            <div class="property-footer">
                                <span class="property-price">${{ number_format($propiedad->precio, 2) }} MXN</span>
                                <small>Por noche</small>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>

<footer class="footer mt-5">
    <div class="container">
        <div class="row">
            <!-- Columna izquierda -->
            <div class="col-md-6 mb-4">
                <h5 class="fw-bold">AlojaYa!</h5>
                <p>Tu mejor opción para encontrar alojamiento económico.</p>
                <p><i class="fas fa-envelope me-2" style="color: #A17DE3;"></i> alojaya@gmail.com</p>
                <p><i class="fas fa-phone me-2" style="color: #A17DE3;"></i> +52 961 173 6105</p>
            </div>

            <!-- Columna derecha -->
            <div class="col-md-6 mb-4">
                <h5 class="fw-bold">Ubicación</h5>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3762.654144246909!2d-92.09442188547625!3d16.90870188952408!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85f2eb9eaa9024c7%3A0x669138e453dde8ec!2sUniversidad%20Tecnol%C3%B3gica%20de%20la%20Selva!5e0!3m2!1ses-419!2smx!4v1699382120276!5m2!1ses-419!2smx" 
                    width="100%" height="180" style="border:0; border-radius: 8px;" 
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

        <!-- Línea inferior -->
        <div class="text-center pt-4 mt-4 border-top border-light">
            <small>© 2025 <strong>AlojaYa!</strong>. Todos los derechos reservados.</small>
        </div>
    </div>
</footer>

@endsection
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>