<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Detalles del Servicio</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 5px;
        }
        .container {
            width: 100%;
            margin-top: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            margin-top: 0px;
            padding-top: 0:
        }
        .row::after {
            content: "";
            clear: both;
            display: table;
        }
        .col-50 {
            width: 48%;
            float: left;
            margin-right: 2%;
        }
        .col {
            width: 100%;
            float: left;
        }
        .card {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        .badge {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            page-break-inside: avoid;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 5px;
            vertical-align: top;
        }

    .page-break {
        page-break-before: always;
    }

    .photos-section {
        padding: 20px;
    }

    .photo-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        padding: 20px;
    }

    .photo-item {
        text-align: center;
    }

    .photo-item img {
        max-width: 100%;
        height: auto;
        border: 1px solid #ddd;
    }
        p {
            margin: 5px 0;
        }
        @media print {
            .page-break {
                page-break-before: always;
            }
        }
        card table td {
    vertical-align: middle;
    padding: 10px;
}

..card table td {
    vertical-align: top;
}

.card table td img {
    display: block;
    margin: 0 auto;
    border-bottom: 1px solid #000;
}

/* Asegurar que las firmas tengan el mismo espacio vertical */
.card table td div {
    min-height: 120px;
    position: relative;
}

/* Ajustes para impresión */
@media print {
    .card table td img {
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
}
    </style>
    <div class="header">
            <img src="{{ public_path('storage/logos/membrete.png') }}" style="width: 100%; max-width: 700px;">
            <h3>Orden de Servicio</h3>
        </div>
</head>
<body>
    <div class="container">


        <div class="card">
            <table>
                <tr>
                    <td width="50%"><strong>Folio:</strong> {{ $servicio->folio }}</td>
                    <td width="50%"><strong>Tipo de Servicio:</strong> {{ $servicio->tipoServicio ? $servicio->tipoServicio->nombre : 'N/A' }}</td>
                </tr>
            </table>
        </div>

        <div class="card">
            <table>
                <tr>
                    <td width="50%">
                        <p><strong>Cliente:</strong> {{ $servicio->cliente->nombre }}</p>
                        <p><strong>Sucursal:</strong> {{ $servicio->sucursal->nombre }}</p>
                        <p><strong>Domicilio:</strong> {{ $servicio->sucursal->direccion }}</p>
                        <p><strong>Reporte:</strong> </p>
                        <p><strong>Puesto:</strong> </p>
                    </td>
                    <td width="50%">
                        <p><strong>Concluido:</strong></p>
                        <label class="checkbox">
                            <input type="checkbox" {{ $servicio->estado == "Completado" ? 'checked' : '' }}> Sí
                            <input type="checkbox" {{ $servicio->estado != "Completado" ? 'checked' : '' }}> No
                        </label>
                        <p><strong>Fecha de Inicio:</strong> {{ $servicio->fecha_servicio }}</p>
                        <p><strong>Fecha de Finalización:</strong> {{ $servicio->fecha_finalizacion }}</p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="card">
            <table>
                <tr>
                    <td><strong>Falla Reportada:</strong> {{ $servicio->tipo }}</td>
                </tr>
            </table>
        </div>
        <div class="card">
            <table>
                <tr>
                    <td><strong>Equipo:</strong> {{ $servicio->equipo->nombre }}</td>
                </tr>
                    <td><strong>Marca:</strong> {{ $servicio->equipo->marca->nombre }}</td>
                </tr>
                <tr>
                    <td><strong>Modelo:</strong> {{ $servicio->equipo ? $servicio->equipo->modelo : "No asignado" }}</td>
                </tr>
                <tr>
                    <td><strong>Serie:</strong> {{ $servicio->equipo ? $servicio->equipo->serie : "S/N" }}</td>
                </tr>
            </table>
        </div>

        <!-- <div class="card">

            <p><strong>Estado:</strong>
                <span class="badge badge-{{ $servicio->estado == 'Completado' ? 'success' : 'danger' }}">
                    {{ $servicio->estado }}
                </span>
            </p>
        </div> -->
        <div class="card">
            <table>
                <tr>
                    <td><strong>Trabajo Realizado:</strong> {{ $servicio->descripcion }}</td>
                </tr>
            </table>
        </div>
        <div class="card">
            <table>
                <tr>
                    <td><strong>Observaciones:</strong>  {{ $servicio->detalle_trabajo }}</td>
                </tr>
            </table>
        </div>
        <div class="card" align="center">
    <table>
        <tr>
            <td width="50%">
            <div align="center">
                    <strong>Técnico Responsable:</strong>
                    <div style="height: 100px; display: flex; align-items: flex-end; justify-content: center;">
                        @if($servicio->tecnico && $servicio->tecnico->firma)
                            <img src="{{ public_path('storage/firmas_tecnicos/' . $servicio->tecnico->firma) }}" 
                                style="max-width: 200px; height: 80px; object-fit: contain;">
                        @else
                            <p style="margin: 0; margin-top: 80px">_________________________</p>
                        @endif
                    </div>
                    <p><strong>{{ $firma->id != 3 ? $firma->name : $servicio->tecnico->nombre }}</strong></p>
                </div>
            </td>
            <td width="50%">
            <div align="center">
                    <strong>Firma del Cliente:</strong>
                    <div style="height: 100px; display: flex; align-items: flex-end; justify-content: center;">
                        @if($servicio->firma)
                            <img src="{{ public_path('storage/firmas/' . $servicio->firma) }}" 
                                style="max-width: 200px; height: 80px; object-fit: contain;">
                        @else
                            <p style="margin: 0;">_________________________</p>
                        @endif
                    </div>
                    <p><strong>Cliente</strong></p>
                </div>
            </td>
        </tr>
    </table>
</div>
    </div>
    @if($servicio->fotos->count() > 0)
    <!-- Nueva página para fotos -->
    <div class="page-break"></div>

    <div class="photos-section">
        <h3 class="text-center">SOPORTE FOTOGRÁFICO</h3>

        <div class="photo-grid">
            @if($servicio->fotos->count() > 0)
                @foreach($servicio->fotos as $foto)
                    <div class="photo-item">
                        <img src="{{ public_path('storage/'.str_replace('public/', '', $foto->imagen)) }}" width="400" alt="Foto">


                    </div>
                @endforeach
            @else
                {{-- <p class="text-center">No hay fotos disponibles para este servicio.</p> --}}
            @endif
        </div>
    </div>
    @endif

</div>
</body>
</html>

