<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Orden de Servicio - {{ $servicio->folio }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            padding: 15px;
            line-height: 1.4;
        }

        .page {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }

        /* Header con Logo */
        .header-logo {
            text-align: center;
            margin-bottom: 20px;
            padding: 0;
            border: none;
            background-color: transparent;
        }

        .header-logo img {
            max-width: 500px;
            height: auto;
        }

        /* Título principal */
        .main-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Contenedor de dos columnas */
        .two-columns {
            display: table;
            width: 100%;
            margin-bottom: 12px;
        }

        .column-left {
            display: table-cell;
            width: 48%;
            padding-right: 2%;
        }

        .column-right {
            display: table-cell;
            width: 48%;
            padding-left: 2%;
        }

        /* Tarjetas con bordes redondeados */
        .card {
            border: none;
            padding: 15px 0;
            margin-bottom: 0;
            background-color: transparent;
        }

        .card-title {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 12px;
            color: #1f2937;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding-bottom: 8px;
            border-bottom: 2px solid #3b82f6;
        }

        .card-content {
            font-size: 11px;
            line-height: 1.8;
            color: #374151;
        }

        .info-row {
            margin-bottom: 8px;
            display: table;
            width: 100%;
        }

        .info-label {
            font-weight: 600;
            display: table-cell;
            width: 140px;
            color: #4b5563;
        }

        .info-value {
            display: table-cell;
            color: #1f2937;
        }

        /* Sección de firmas */
        .signatures {
            display: table;
            width: 100%;
            margin-top: 60px;
            margin-bottom: 20px;
        }

        .signature-box {
            display: table-cell;
            width: 48%;
            text-align: center;
            vertical-align: bottom;
        }

        .signature-box:first-child {
            padding-right: 2%;
        }

        .signature-box:last-child {
            padding-left: 2%;
        }

        .signature-line {
            border-top: 2px solid #1f2937;
            margin-bottom: 10px;
            margin-top: 20px;
            min-height: 70px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-top: 10px;
        }

        .signature-image {
            max-width: 180px;
            max-height: 60px;
        }

        .signature-label {
            font-weight: 600;
            font-size: 11px;
            margin-top: 8px;
            color: #1f2937;
        }

        .signature-name {
            font-size: 10px;
            font-weight: normal;
            margin-top: 4px;
            color: #6b7280;
        }

        /* Página de fotos */
        .page-break {
            page-break-before: always;
        }

        .photos-section {
            padding-top: 20px;
        }

        .photos-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .photo-grid {
            width: 100%;
        }

        .photo-row {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .photo-cell {
            display: table-cell;
            width: 48%;
            text-align: center;
            padding: 5px;
        }

        .photo-cell:first-child {
            padding-right: 10px;
        }

        .photo-cell:last-child {
            padding-left: 10px;
        }

        .photo-item {
            border: 1px solid #d1d5db;
            padding: 5px;
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .photo-item img {
            max-width: 100%;
            height: auto;
            max-height: 300px;
        }

        .no-photos {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
        }
    </style>
</head>
<body>
    <div class="page">
        {{-- Header con Logo --}}
        <div style="text-align: center; margin-bottom: 15px; padding: 15px 0; border-bottom: 3px solid #1e40af;">
            <h2 style="color: #1e40af; font-size: 20px; margin: 0; font-weight: bold; letter-spacing: 1px;">ICEMAS EQUIPOS S.A. DE C.V.</h2>
        </div>

        {{-- Título principal --}}
        <h1 class="main-title">Orden de Servicio</h1>

        {{-- Sección de Información del Cliente y Folio --}}
        <div class="two-columns">
            <div class="column-left">
                <div class="card">
                    <div class="card-title">Información del Cliente</div>
                    <div class="card-content">
                        <div class="info-row">
                            <span class="info-label">Cliente</span>
                            <span class="info-value">{{ $servicio->cliente->nombre ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Sucursal</span>
                            <span class="info-value">{{ $servicio->sucursal->nombre ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Domicilio</span>
                            <span class="info-value">{{ $servicio->sucursal->direccion ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="column-right">
                <div class="card">
                    <div class="card-title">Datos del Servicio</div>
                    <div class="card-content">
                        <div class="info-row">
                            <span class="info-label">Folio</span>
                            <span class="info-value">{{ $servicio->folio }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Fecha</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($servicio->fecha_servicio)->format('d/m/Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Estado</span>
                            <span class="info-value">{{ $servicio->estado }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Tipo</span>
                            <span class="info-value">{{ $servicio->tipoServicio->nombre ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Información del Equipo --}}
        <div class="card">
            <div class="card-title">Información del Equipo</div>
            <div class="card-content">
                <div class="info-row">
                    <span class="info-label">Equipo</span>
                    <span class="info-value">{{ $servicio->equipo->nombre ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Marca</span>
                    <span class="info-value">{{ $servicio->equipo->marca->nombre ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Modelo</span>
                    <span class="info-value">{{ $servicio->equipo->modelo ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. Serie</span>
                    <span class="info-value">{{ $servicio->equipo->serie ?? 'S/N' }}</span>
                </div>
            </div>
        </div>

        {{-- Trabajo Realizado --}}
        <div class="card">
            <div class="card-title">Trabajo Realizado</div>
            <div class="card-content">
                {{ $servicio->descripcion ?? 'No especificado' }}
            </div>
        </div>

        {{-- Observaciones --}}
        <div class="card">
            <div class="card-title">Observaciones</div>
            <div class="card-content">
                {{ $servicio->detalle_trabajo ?? 'Sin observaciones' }}
            </div>
        </div>

        {{-- Sección de Firmas --}}
        <div class="signatures">
            <div class="signature-box">
                <div >
                    @if($servicio->tecnico && $servicio->tecnico->firma)
                        @php
                            $firmaPath = storage_path('app/public/firmas/' . $servicio->tecnico->firma);
                        @endphp
                        @if(file_exists($firmaPath))
                            <img src="{{ $firmaPath }}"
                                 alt="Firma Técnico"
                                 class="signature-image">
                        @endif
                    @endif
                </div>
                <div class="signature-label">Técnico Responsable</div>
                <div class="signature-name">{{ $firma->id != 3 ? $firma->name : ($servicio->tecnico->nombre ?? 'N/A') }}</div>
            </div>
            <div class="signature-box">
                <div >
                    @if($servicio->firma)
                        @php
                            $firmaClientePath = storage_path('app/public/firmas/' . $servicio->firma);
                        @endphp
                        @if(file_exists($firmaClientePath))
                            <img src="{{ $firmaClientePath }}"
                                 alt="Firma Cliente"
                                 class="signature-image">
                        @endif
                    @endif
                </div>
                <div class="signature-label">Firma del Cliente</div>
                <div class="signature-name">{{ $servicio->cliente->nombre ?? '' }}</div>
            </div>
        </div>
    </div>

    {{-- Página de Soporte Fotográfico --}}
    @if($servicio->fotos && $servicio->fotos->count() > 0)
        <div class="page-break"></div>
        <div class="page photos-section">
            <h2 class="photos-title">Soporte Fotográfico</h2>
            <div class="photo-grid">
                @php
                    $fotos = $servicio->fotos->chunk(2);
                @endphp
                @foreach($fotos as $fotoRow)
                    <div class="photo-row">
                        @foreach($fotoRow as $foto)
                            <div class="photo-cell">
                                <div class="photo-item">
                                    @php
                                        // Las fotos están guardadas en public/ directamente
                                        $imagenPath = $foto->imagen;

                                        // Intentar diferentes rutas posibles
                                        if (str_starts_with($imagenPath, 'public/')) {
                                            $fotoPath = public_path(str_replace('public/', '', $imagenPath));
                                        } elseif (str_starts_with($imagenPath, 'fotos_servicio/')) {
                                            $fotoPath = public_path($imagenPath);
                                        } else {
                                            $fotoPath = public_path($imagenPath);
                                        }
                                    @endphp
                                    @if(file_exists($fotoPath))
                                        <img src="{{ $fotoPath }}"
                                             alt="Evidencia fotográfica"
                                             style="max-width: 100%; height: auto;">
                                    @else
                                        <div style="padding: 20px; text-align: center; color: #999;">
                                            Imagen no disponible
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        @if($fotoRow->count() == 1)
                            <div class="photo-cell"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</body>
</html>