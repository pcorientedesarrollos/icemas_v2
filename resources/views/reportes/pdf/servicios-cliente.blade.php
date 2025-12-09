<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Servicios</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .cliente-info {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .completado {
            color: green;
        }
        .pendiente {
            color: orange;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
            <img src="{{ public_path('storage/logos/membrete.png') }}" style="width: 100%; max-width: 700px;">

        <h2>Reporte de Servicios por Cliente</h2>
        <h3>Fecha: {{ date('d/m/Y') }}</h3>
    </div>

    <div class="cliente-info">
        <p><strong>Cliente:</strong> {{ $cliente->nombre }}</p>
        <p><strong>RFC:</strong> {{ $cliente->rfc }}</p>
        <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Sucursal</th>
                <th>Equipo</th>
                <th>Tipo de Servicio</th>
                <th>Técnico</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($servicios as $servicio)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($servicio->fecha_servicio)->format('d/m/Y') }}</td>
                    <td>{{ $servicio->sucursal->nombre ?? 'N/A' }}</td>
                    <td>{{ $servicio->equipo->nombre ?? 'N/A' }}</td>
                    <td>{{ $servicio->tipoServicio->nombre ?? 'N/A' }}</td>
                    <td>{{ $servicio->tecnico->nombre ?? 'N/A' }}</td>
                    <td class="{{ $servicio->estado == 'Completado' ? 'completado' : 'pendiente' }}">
                        {{ $servicio->estado }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Reporte generado el {{ date('d/m/Y') }}</p>
    </div>
</body>
</html>
