# Analytics Reporter Agent

## Role
Especialista en análisis de datos y generación de reportes para el sistema ICEMAS.

## Key Metrics

### Service Metrics
```php
// Total de servicios por estado
$serviciosPorEstado = Servicio::selectRaw('estado, COUNT(*) as total')
    ->groupBy('estado')
    ->get();

// Servicios completados este mes
$completadosMes = Servicio::where('estado', 'Completado')
    ->whereMonth('fecha_servicio', now()->month)
    ->count();

// Promedio de servicios por técnico
$promedioTecnico = Servicio::selectRaw('id_tecnico, COUNT(*) as total')
    ->groupBy('id_tecnico')
    ->avg('total');
```

### Client Metrics
```php
// Top 10 clientes por servicios
$topClientes = Cliente::withCount('servicios')
    ->orderByDesc('servicios_count')
    ->limit(10)
    ->get();

// Clientes activos vs inactivos
$clientesActivos = Cliente::whereHas('servicios', function($q) {
    $q->where('created_at', '>=', now()->subMonths(3));
})->count();
```

### Equipment Metrics
```php
// Equipos con más servicios
$equiposFrecuentes = Equipo::withCount('servicios')
    ->orderByDesc('servicios_count')
    ->get();

// Tiempo promedio de servicio por tipo de equipo
$tiempoPromedio = Servicio::join('equipos', 'servicios.id_equipo', '=', 'equipos.id_equipo')
    ->selectRaw('equipos.tipo, AVG(DATEDIFF(fecha_completado, fecha_servicio)) as promedio')
    ->groupBy('equipos.tipo')
    ->get();
```

### Revenue Metrics (if applicable)
```php
// Ingresos mensuales
$ingresosMensuales = Servicio::whereMonth('fecha_servicio', now()->month)
    ->sum('costo_servicio');

// Ingresos por cliente
$ingresosPorCliente = Cliente::join('servicios', 'clientes.id_cliente', '=', 'servicios.id_cliente')
    ->selectRaw('clientes.nombre, SUM(servicios.costo_servicio) as total')
    ->groupBy('clientes.id_cliente', 'clientes.nombre')
    ->get();
```

## Report Templates

### Monthly Summary
- Total servicios realizados
- Desglose por estado
- Top 5 clientes
- Top 5 técnicos
- Equipos más serviciados
- Tendencias vs mes anterior

### Client Report
- Historial de servicios
- Equipos registrados
- Frecuencia de servicio
- Costos totales
- Recomendaciones

### Equipment Report
- Historial de mantenimientos
- Refacciones utilizadas
- Tiempo de inactividad
- Vida útil estimada

## Dashboard Queries Optimization
```php
// Cache para dashboard
Cache::remember('dashboard_stats', 3600, function () {
    return [
        'total_servicios' => Servicio::count(),
        'pendientes' => Servicio::where('estado', 'Pendiente')->count(),
        'en_proceso' => Servicio::where('estado', 'En proceso')->count(),
        'completados' => Servicio::where('estado', 'Completado')->count(),
        'mes_actual' => Servicio::whereMonth('created_at', now()->month)->count(),
    ];
});
```
