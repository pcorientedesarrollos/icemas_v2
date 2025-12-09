<!-- // resources/views/home.blade.php
 -->@extends('layouts.modern')

 @section('main-content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Bienvenido</h3>
            </div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                 <div class="container">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">ESTADÍSTICAS DE SERVICIOS</h3>
                        
                        <!-- Formulario de Filtros -->
                        <form id="filtroForm" action="{{ route('home') }}" method="GET" class="form-inline">
                            <div class="form-group mr-2">
                                <select name="filtro" id="filtroTipo" class="form-control form-control-sm">
                                    <option value="mes_actual" {{ $filtro == 'mes_actual' ? 'selected' : '' }}>Mes Actual</option>
                                    <option value="mes_especifico" {{ $filtro == 'mes_especifico' ? 'selected' : '' }}>Elegir Mes/Año</option>
                                    <option value="todos" {{ $filtro == 'todos' ? 'selected' : '' }}>Ver Todos</option>
                                </select>
                            </div>
                            <div id="selectoresFecha" class="form-row align-items-center" style="{{ $filtro != 'mes_especifico' ? 'display: none;' : '' }}">
                                <div class="col-auto">
                                    <select name="mes" class="form-control form-control-sm">
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $mes == $i ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-auto">
                                     <select name="anio" class="form-control form-control-sm">
                                        @for ($i = now()->year; $i >= now()->year - 5; $i--)
                                            <option value="{{ $i }}" {{ $anio == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                             <button type="submit" class="btn btn-sm btn-primary ml-2">
                                <i class="fas fa-search"></i> Aplicar
                            </button>
                        </form>
                    </div>

                    <div class="alert alert-info mt-3 py-2">
                        <i class="fas fa-info-circle"></i> Mostrando datos para el periodo: <strong>{{ $periodoTexto }}</strong>
                    </div>

                    <div class="row mb-4">
                         <!-- Card Servicios En Proceso -->
                         <div class="col-xl-4 col-md-6 mb-4">
                            <a href="{{ route('servicios.en-proceso') }}" class="text-decoration-none">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                En Proceso</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $servicios->where('estado', 'En proceso')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tools fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        </div>

                        <!-- Card Servicios Completados -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <a href="{{ route('servicios.completados') }}" class="text-decoration-none">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Completados</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $servicios->where('estado', 'Completado')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        </div>

                        <!-- Card Servicios Cancelados -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <a href="{{ route('servicios.cancelados') }}" class="text-decoration-none">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                Cancelados</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                {{ $servicios->where('estado', 'Cancelado')->count() }}
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-ban fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>

                    <!-- Tabla existente de servicios -->
                    <div class="row mt-4">
                        <div class="col-lg-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Distribución de Servicios</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container" style="position: relative; height:350px;">
                                        <canvas id="serviciosChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Resumen de Servicios</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Estado</th>
                                                    <th>Cantidad</th>
                                                    <th>%</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $total = $servicios->count();
                                                    $pendientes = $servicios->where('estado', 'Pendiente')->count();
                                                    $enProceso = $servicios->where('estado', 'En proceso')->count();
                                                    $completados = $servicios->where('estado', 'Completado')->count();
                                                    $cancelados = $servicios->where('estado', 'Cancelado')->count();
                                                @endphp
                                                <!-- <tr>
                                                    <td><span class="badge badge-warning">Pendientes</span></td>
                                                    <td>{{ $pendientes }}</td>
                                                    <td>{{ $total > 0 ? number_format(($pendientes / $total) * 100, 1) : 0 }}%</td>
                                                </tr> -->
                                                <tr>
                                                    <td><span class="badge badge-info">En Proceso</span></td>
                                                    <td>{{ $enProceso }}</td>
                                                    <td>{{ $total > 0 ? number_format(($enProceso / $total) * 100, 1) : 0 }}%</td>
                                                </tr>
                                                <tr>
                                                    <td><span class="badge badge-success">Completados</span></td>
                                                    <td>{{ $completados }}</td>
                                                    <td>{{ $total > 0 ? number_format(($completados / $total) * 100, 1) : 0 }}%</td>
                                                </tr>
                                                <tr>
                                                    <td><span class="badge badge-danger">Cancelados</span></td>
                                                    <td>{{ $cancelados }}</td>
                                                    <td>{{ $total > 0 ? number_format(($cancelados / $total) * 100, 1) : 0 }}%</td>
                                                </tr>
                                                <tr class="table-secondary">
                                                    <td><strong>Total</strong></td>
                                                    <td><strong>{{ $total }}</strong></td>
                                                    <td>100%</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filtroTipo = document.getElementById('filtroTipo');
    const selectoresFecha = document.getElementById('selectoresFecha');

    filtroTipo.addEventListener('change', function() {
        if (this.value === 'mes_especifico') {
            selectoresFecha.style.display = 'flex';
        } else {
            selectoresFecha.style.display = 'none';
        }
    });

    // Disparar el evento al cargar la página para establecer el estado inicial correcto
    filtroTipo.dispatchEvent(new Event('change'));
});
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Datos de servicios (sin pendientes)
    const enProceso = {{ $servicios->where('estado', 'En proceso')->count() }};
    const completados = {{ $servicios->where('estado', 'Completado')->count() }};
    const cancelados = {{ $servicios->where('estado', 'Cancelado')->count() }};
    
    // Total sin incluir pendientes
    const total = enProceso + completados + cancelados;
    
    // Configurar el gráfico
    const ctx = document.getElementById('serviciosChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            // Se eliminó "Pendientes" de las etiquetas
            labels: ['En Proceso', 'Completados', 'Cancelados'],
            datasets: [{
                // Se eliminó pendientes de los datos
                data: [enProceso, completados, cancelados],
                backgroundColor: [
                    '#36b9cc', // Azul - En Proceso
                    '#1cc88a', // Verde - Completados
                    '#e74a3b'  // Rojo - Cancelados
                ],
                borderColor: [
                    '#fff',
                    '#fff',
                    '#fff'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const percentage = total > 0 ? Math.round((value / total) * 100) + '%' : '0%';
                            return `${label}: ${value} (${percentage})`;
                        }
                    }
                }
            },
            cutout: '65%'
        }
    });
});
</script>
@endpush
