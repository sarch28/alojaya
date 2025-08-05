<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Pagos - {{ $usuario->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #fff;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #ccc;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .header img {
            width: 150px;
            margin-bottom: 10px;
        }

        h1 {
            margin: 0;
            font-size: 22px;
            color: #2c3e50;
        }

        .user-info {
            margin-bottom: 25px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background-color: #f8f9fa;
        }

        .user-info p {
            margin: 5px 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            font-size: 13px;
        }

        thead {
            background-color: #007bff;
            color: white;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 15px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #777;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo de AlojaYa">
        <h1>Comprobante de Pagos</h1>
    </div>

    <div class="user-info">
        <p><strong>Nombre:</strong> {{ $usuario->name }}</p>
        <p><strong>Email:</strong> {{ $usuario->email }}</p>
        <p><strong>Fecha de pago:</strong> {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    </div>

    @if($pagos->isEmpty())
        <p>No se encontraron pagos registrados para este usuario.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Propiedad</th>
                    <th>Desde</th>
                    <th>Hasta</th>
                    <th>Monto</th>
                    <th>ID Orden</th>
                    <th>Fecha de Pago</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pagos as $pago)
                    <tr>
                        <td>{{ $pago->propiedad->titulo ?? 'Propiedad eliminada' }}</td>
                        <td>{{ \Carbon\Carbon::parse($pago->fecha_inicio)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($pago->fecha_fin)->format('d/m/Y') }}</td>
                        <td>${{ number_format($pago->monto, 2) }} MXN</td>
                        <td>{{ $pago->paypal_order_id }}</td>
                        <td>{{ \Carbon\Carbon::parse($pago->created_at)->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="total">
            Total pagado: ${{ number_format($pagos->sum('monto'), 2) }} MXN
        </p>
    @endif

    <!--<div class="footer">
        © {{ date('Y') }} AlojaYa.<br>
        www.alojaya.com — contacto@alojaya.com
    </div>
    -->

</body>
</html>
