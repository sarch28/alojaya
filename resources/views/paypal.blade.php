<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pagar propiedad - {{ $propiedad->titulo }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SDK de PayPal -->
    <!--<script src="https://www.paypal.com/sdk/js?client-id={{ config('app.paypal_client_id') }}&currency=MXN"></script>-->
    <script src="https://www.paypal.com/sdk/js?client-id={{ config('services.paypal.client_id') }}&currency=MXN&locale=es_MX"></script>


    <style>
        body { font-family: sans-serif; padding: 20px; }
        .paypal-card {
            max-width: 600px;
            margin: auto;
            border: 1px solid #ccc;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="paypal-card">
        <h2>Pagar propiedad: <strong>{{ $propiedad->titulo }}</strong></h2>
        <p>Ubicación: {{ $propiedad->ubicacion }}</p>
        <p><strong>Total a pagar:</strong> ${{ number_format($propiedad->precio, 2) }} MXN</p>

        <div id="paypal-button-container"></div>
    </div>

    <script>
        paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        description: "Pago por propiedad: {{ $propiedad->titulo }}",
                        amount: {
                            value: '{{ $propiedad->precio }}' // precio de la propiedad
                        }
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    alert('✅ Pago completado por: ' + details.payer.name.given_name);
                    window.location.href = "{{ route('propiedades.show', $propiedad->id) }}";
                });
            },
            onError: function(err) {
                console.error(err);
                alert('❌ Ocurrió un error con el pago.');
            }
        }).render('#paypal-button-container');
    </script>
</body>
</html>
