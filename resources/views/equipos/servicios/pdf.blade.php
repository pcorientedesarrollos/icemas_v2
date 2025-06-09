
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Servicios del Equipo {{ $equipo->nombre }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header img {
            max-width: 100%;
            height: auto;
        }
        h1 {
            text-align: center;
            font-size: 16pt;
            margin: 20px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #f2f2f2;
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        td {
            border: 1px solid #ddd;
            padding: 6px;
            font-size: 9pt;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 8pt;
            color: #666;
        }
        .info-equipo {
            margin-bottom: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <div class="header">
            <img src="{{ public_path('storage/logos/membrete.png') }}" style="width: 100%; max-width: 700px;">
    </div>

    <h1>Historial de Servicios - Equipo: {{ $equipo->nombre }}</h1>

    <div class="info-equipo">
        <p><strong>Modelo:</strong> {{ $equipo->modelo }}</p>
        <p><strong>No. Serie:</strong> {{ $equipo->serie }}</p>
        <p><strong>Cliente:</strong> {{ $equipo->cliente->nombre ?? 'N/A' }}</p>
        <p><strong>Total servicios:</strong> {{ $servicios->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Fecha</th>
                <th>Técnico</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Detalle del trabajo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($servicios as $servicio)
                <tr>
                    <td>{{ $servicio->folio }}</td>
                    <td>{{ $servicio->fecha_servicio }}</td>
                    <td>{{ $servicio->tecnico->nombre ?? 'N/A' }}</td>
                    <td>{{ $servicio->tipoServicio->nombre ?? 'N/A' }}</td>
                    <td>{{ $servicio->estado }}</td>
                    <td>{{ $servicio->detalle_trabajo }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Reporte generado el {{ date('d/m/Y') }}</p>
        <p>ICEMAS Servicio Técnico Especializado</p>
    </div>
</body>
</html>