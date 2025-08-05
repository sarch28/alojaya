<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pago</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            color: #333;
            background-color: #fff;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #eaeaea;
            margin-bottom: 30px;
        }
        .header img {
            max-height: 80px;
            margin-bottom: 10px;
        }
        h1 {
            margin: 0;
            font-size: 24px;
            color: #2c3e50;
        }
        .section {
            margin-bottom: 25px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 180px;
        }
        .box {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo Alojaya">
        <h1>Comprobante de Pago</h1>
    </div>

    <div class="box">
        <div class="section">
            <span class="label">Cliente:</span> {{ $pago->user->name }}
        </div>
        <div class="section">
            <span class="label">Correo electrónico:</span> {{ $pago->user->email }}
        </div>
        <div class="section">
            <span class="label">Propiedad:</span> {{ $pago->propiedad->titulo ?? 'Propiedad eliminada' }}
        </div>
        <div class="section">
            <span class="label">Fechas reservadas:</span> {{ $pago->fecha_inicio }} a {{ $pago->fecha_fin }}
        </div>
        <div class="section">
            <span class="label">Monto total:</span> ${{ number_format($pago->monto, 2) }} MXN
        </div>
        <div class="section">
            <span class="label">ID de orden PayPal:</span> {{ $pago->paypal_order_id }}
        </div>
        <div class="section">
            <span class="label">Fecha de emisión:</span> {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="footer">
        Gracias por utilizar AlojaYa. <!--Este comprobante valida tu pago exitoso realizado a través de la plataforma.-->
    </div>

</body>
</html>
