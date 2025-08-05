@extends('layouts.app')
@section('title', $propiedad->titulo)

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<style>
    body {
        background: linear-gradient(to bottom right, #f5f7fa, #ececed);
        font-family: 'Poppins', sans-serif;
    }

    .img-propiedad {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .reserva-card, .calificacion-card {
        background: rgba(255, 255, 255, 0.75);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease-in-out;
    }

    .reserva-card:hover, .calificacion-card:hover {
        transform: scale(1.01);
    }

    .ventana-flotante {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        max-width: 400px;
        background: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        text-align: center;
        display: none;
    }

    .ventana-flotante.success { border-top: 6px solid #28a745; }
    .ventana-flotante.warning { border-top: 6px solid #ffc107; }

    .ventana-flotante .icono {
        font-size: 3rem;
        margin-bottom: 10px;
    }

    .ventana-flotante .cerrar {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 1.2rem;
        cursor: pointer;
        color: #999;
    }

    .opiniones-box {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        margin-top: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .opiniones-box strong {
        color: #6C63FF;
    }

    @media (max-width: 768px) {
        .img-propiedad { height: 300px; }
    }
</style>

<div class="container py-5">
    <div class="row g-4">
        <!-- IMAGENES -->
        <div class="col-md-6">
            @if($propiedad->imagenes->count())
                <div id="carousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($propiedad->imagenes as $i => $img)
                            <div class="carousel-item {{ $i == 0 ? 'active' : '' }}">
                                <img src="{{ asset('storage/'.$img->url) }}" class="img-propiedad">
                            </div>
                        @endforeach
                    </div>
                    @if($propiedad->imagenes->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>
            @endif

            <!-- CALIFICACIÓN -->
            @auth
                @if($calificacionUsuario)
                    <div class="alert alert-info mt-4">
                        Ya calificaste con <strong>{{ $calificacionUsuario->puntuacion }} ⭐</strong><br>
                        @if($calificacionUsuario->comentario)
                            <em>"{{ $calificacionUsuario->comentario }}"</em>
                        @endif
                    </div>
                @else
                    <div class="calificacion-card mt-4">
                        <h5 class="mb-3">Califica esta propiedad</h5>
                        <form action="{{ route('calificaciones.store', $propiedad->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label>Puntuación</label>
                                <select name="puntuacion" class="form-select" required>
                                    <option value="">Selecciona</option>
                                    @for($i=1; $i<=5; $i++)
                                        <option value="{{ $i }}">{{ $i }} ⭐</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Comentario (opcional)</label>
                                <textarea name="comentario" class="form-control" rows="3"></textarea>
                            </div>
                            <button class="btn btn-warning w-100">Enviar calificación</button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>

        <!-- INFO Y RESERVA -->
        <div class="col-md-6">
            <h1 class="mb-3">{{ $propiedad->titulo }}</h1>
            <p><i class="fas fa-map-marker-alt text-danger"></i> <strong>Ubicación:</strong> {{ $propiedad->ubicacion }}</p>
            <p><strong>Tipo:</strong> {{ ucfirst($propiedad->tipo) }}</p>
            <p><strong>Precio:</strong> ${{ number_format($propiedad->precio, 2) }} MXN / noche</p>
            <p><strong>Capacidad:</strong> {{ $propiedad->huespedes }} huéspedes</p>
            <p>{{ $propiedad->descripcion }}</p>

            @if($propiedad->servicios->count())
                <p><strong>Servicios incluidos:</strong></p>
                <ul>
                    @foreach($propiedad->servicios as $s)
                        <li>{{ $s->name }}</li>
                    @endforeach
                </ul>
            @endif

            @auth
                <div class="reserva-card mt-4">
                    <h4 class="mb-4"><i class="fa-solid fa-calendar-days me-2 text-primary"></i>Selecciona tus fechas</h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Fecha de entrada</label>
                            <input type="date" id="fecha_inicio" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de salida</label>
                            <input type="date" id="fecha_fin" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-between">
                        <span>Total a pagar:</span>
                        <strong id="total-pago">$0.00 MXN</strong>
                    </div>
                    <button id="btn-reservar" class="btn btn-primary mt-4 w-100">
                        <i class="fa-solid fa-bed me-2"></i>Reservar ahora
                    </button>
                    <div id="confirmacion-pago" class="mt-4" style="display: none;">
                        <h5><i class="fa-brands fa-paypal me-2 text-primary"></i>Confirma y paga ahora</h5>
                        <div id="paypal-button-container"></div>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <!-- OPINIONES -->
    @if($propiedad->calificaciones->count())
        <div class="mt-5">
            <h5>Opiniones de otros usuarios</h5>
            @foreach($propiedad->calificaciones as $c)
                <div class="opiniones-box mb-3">
                    <strong>{{ $c->user->name }}</strong> — {{ $c->puntuacion }} ⭐
                    <small class="text-muted">{{ $c->created_at->diffForHumans() }}</small>
                    @if($c->comentario)
                        <p class="mb-0 mt-2">"{{ $c->comentario }}"</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- VENTANAS FLOTANTES -->
<div class="ventana-flotante success" id="ventana-exito">
    <div class="cerrar" onclick="this.parentElement.style.display='none'">×</div>
    <div class="text-success icono"><i class="fas fa-check-circle"></i></div>
    <h4 class="fw-bold">¡Reserva confirmada!</h4>
    <p>Gracias por reservar con <strong>AlojaYa</strong>. Hemos recibido tu pago.</p>
</div>

<div class="ventana-flotante warning" id="ventana-fechas">
    <div class="cerrar" onclick="this.parentElement.style.display='none'">×</div>
    <div class="text-warning icono"><i class="fas fa-exclamation-triangle"></i></div>
    <h5>Selecciona fechas válidas</h5>
    <p>La fecha de salida debe ser posterior a la de entrada.</p>
</div>
@endsection

@push('scripts')
<script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&currency=MXN&locale=es_MX"></script>
<script>
const precioNoche = {{ $propiedad->precio }};
const fechaIni = document.getElementById('fecha_inicio');
const fechaFin = document.getElementById('fecha_fin');
const totalTxt = document.getElementById('total-pago');
const btnReserva = document.getElementById('btn-reservar');
const pasoPago = document.getElementById('confirmacion-pago');
const ventanaFechas = document.getElementById('ventana-fechas');
const ventanaExito = document.getElementById('ventana-exito');
let total = 0, fechasOK = false;

function calcTotal() {
    const d1 = new Date(fechaIni.value), d2 = new Date(fechaFin.value);
    if (d1 && d2 && d2 > d1) {
        const dias = (d2 - d1) / (1000 * 60 * 60 * 24);
        total = (dias * precioNoche).toFixed(2);
        totalTxt.textContent = `$${total} MXN`;
        fechasOK = true;
    } else {
        totalTxt.textContent = '$0.00 MXN';
        fechasOK = false;
    }
}
fechaIni.addEventListener('change', calcTotal);
fechaFin.addEventListener('change', calcTotal);

btnReserva.addEventListener('click', () => {
    if (!fechasOK) {
        ventanaFechas.style.display = 'block';
        return;
    }
    pasoPago.style.display = 'block';
    renderPayPal();
});

function renderPayPal() {
    document.getElementById('paypal-button-container').innerHTML = '';
    paypal.Buttons({
        createOrder: (_, actions) =>
            actions.order.create({
                purchase_units: [{ amount: { value: total } }],
                application_context: { shipping_preference: 'NO_SHIPPING' }
            }),
        onApprove: (_, actions) => actions.order.capture().then(det => {
            fetch("{{ route('paypal.store', $propiedad->id) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    orderID: det.id,
                    monto: total,
                    fecha_inicio: fechaIni.value,
                    fecha_fin: fechaFin.value
                })
            }).then(() => {
                ventanaExito.style.display = 'block';
                fechaIni.value = fechaFin.value = '';
                pasoPago.style.display = 'none';
                calcTotal();
            });
        })
    }).render('#paypal-button-container');
}
</script>
@endpush
