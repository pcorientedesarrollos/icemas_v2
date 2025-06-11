
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Equipo: {{ $equipo->nombre }}</title>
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
        width: 100%;
    }
    .info-equipo table {
        width: 100%;
        margin-bottom: 10px;
        background-color: #f9f9f9;
    }
    .info-equipo td {
        width: 50%;
        padding: 8px;
        vertical-align: top;
    }
    .info-equipo p {
        margin: 5px 0;
    }
    </style>
</head>
<body>
    <div class="header">
            <img src="{{ public_path('storage/logos/membrete.png') }}" style="width: 100%; max-width: 700px;">
    </div>

        <div class="info-equipo">
            <table>
                <tr>
                    <td>
                        <p><strong>Modelo:</strong> {{ $equipo->modelo }}</p>
                        <p><strong>No. Serie:</strong> {{ $equipo->serie }}</p>
                        <p><strong>Marca:</strong> {{ $equipo->marca->nombre ?? 'N/A' }}</p>
                    </td>
                    <td>
                        <p><strong>Cliente:</strong> {{ $equipo->cliente->nombre ?? 'N/A' }}</p>
                        <p><strong>Sucursal:</strong> {{ $equipo->sucursal->nombre ?? 'N/A' }}</p>
                        <p><strong>Total servicios:</strong> {{ $servicios->count() }}</p>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: right;">
                        <p>Reporte generado el {{ date('d/m/Y') }}</p>
                    </td>
                </tr>
            </table>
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

 {{--    <div class="footer">
        <p>Reporte generado el {{ date('d/m/Y') }}</p>
    </div> --}}
</body>
</html>
