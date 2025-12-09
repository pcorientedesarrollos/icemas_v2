# Dashboard Moderno - Estilo Oaxaca Miel

## Vista Previa

Accede al dashboard moderno en: **http://localhost:8000/demo/dashboard**

---

## Componentes Creados

### 1. Metric Card (Tarjeta de Métrica)

Componente para mostrar métricas clave con íconos coloridos, estilo Oaxaca Miel.

**Ubicación**: `resources/views/components/tailwind/metric-card.blade.php`

#### Uso Básico:

```blade
<x-tailwind.metric-card
    title="Total Servicios"
    value="245"
    icon="fa-clipboard-list"
    color="blue"
/>
```

#### Con Tendencia:

```blade
<x-tailwind.metric-card
    title="Ingresos del Mes"
    value="$12,500"
    icon="fa-dollar-sign"
    color="green"
    trend="up"
    trendValue="+15% vs mes anterior"
/>
```

#### Parámetros:

| Parámetro | Tipo | Descripción | Valores |
|-----------|------|-------------|---------|
| `title` | string | Título de la métrica | Cualquier texto |
| `value` | string/number | Valor a mostrar | Número o texto |
| `icon` | string | Ícono de FontAwesome | `fa-*` |
| `color` | string | Color del ícono | `blue`, `green`, `orange`, `purple`, `red`, `yellow`, `cyan`, `pink` |
| `trend` | string | Dirección de la tendencia | `up`, `down`, `null` |
| `trendValue` | string | Texto de la tendencia | Ej: "+12%" |

#### Colores Disponibles:

```blade
{{-- Azul (predeterminado) --}}
<x-tailwind.metric-card color="blue" icon="fa-chart-line" />

{{-- Verde --}}
<x-tailwind.metric-card color="green" icon="fa-check-circle" />

{{-- Naranja --}}
<x-tailwind.metric-card color="orange" icon="fa-cog" />

{{-- Morado --}}
<x-tailwind.metric-card color="purple" icon="fa-users" />

{{-- Rojo --}}
<x-tailwind.metric-card color="red" icon="fa-times-circle" />

{{-- Amarillo --}}
<x-tailwind.metric-card color="yellow" icon="fa-clock" />

{{-- Cyan --}}
<x-tailwind.metric-card color="cyan" icon="fa-laptop" />

{{-- Rosa --}}
<x-tailwind.metric-card color="pink" icon="fa-heart" />
```

---

### 2. Sidebar Colapsable (Navegación Lateral)

Sidebar moderno con Alpine.js que se puede colapsar/expandir.

**Ubicación**: `resources/views/components/tailwind/sidebar.blade.php`

#### Uso:

```blade
<x-tailwind.sidebar>
    <x-tailwind.sidebar-item
        icon="fa-home"
        label="Dashboard"
        href="{{ route('home') }}"
        :active="request()->is('/')"
    />

    <x-tailwind.sidebar-item
        icon="fa-users"
        label="Clientes"
        href="{{ route('clientes.index') }}"
    />

    {{-- Item con submenu --}}
    <x-tailwind.sidebar-item
        icon="fa-cog"
        label="Configuración"
        hasSubmenu
        submenuId="config"
    >
        <x-tailwind.sidebar-subitem
            label="Usuarios"
            href="{{ route('usuarios.index') }}"
        />
        <x-tailwind.sidebar-subitem
            label="Roles"
            href="{{ route('roles.index') }}"
        />
    </x-tailwind.sidebar-item>

    {{-- Item con badge --}}
    <x-tailwind.sidebar-item
        icon="fa-bell"
        label="Notificaciones"
        href="{{ route('notificaciones.index') }}"
        badge="5"
    />
</x-tailwind.sidebar>
```

#### Características:

- ✅ Colapsa/expande con animaciones
- ✅ Íconos siempre visibles
- ✅ Submenus con Alpine.js
- ✅ Badges para notificaciones
- ✅ Estado activo resaltado
- ✅ Gradiente moderno

#### Ejemplo Completo en Layout:

```blade
{{-- layouts/dashboard.blade.php --}}
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <x-tailwind.sidebar>
        <x-tailwind.sidebar-item icon="fa-home" label="Dashboard" href="/" :active="true" />
        <x-tailwind.sidebar-item icon="fa-clipboard-list" label="Servicios" href="/servicios" />
        <x-tailwind.sidebar-item icon="fa-users" label="Clientes" href="/clientes" />
        <x-tailwind.sidebar-item icon="fa-laptop" label="Equipos" href="/equipos" />
    </x-tailwind.sidebar>

    {{-- Contenido principal --}}
    <div class="flex-1 bg-gray-50">
        @yield('content')
    </div>
</div>
```

---

### 3. Datepicker (Selector de Fecha)

Selector de fecha interactivo con Alpine.js, sin dependencias externas.

**Ubicación**: `resources/views/components/tailwind/datepicker.blade.php`

#### Uso Básico:

```blade
<x-tailwind.datepicker
    label="Fecha de Servicio"
    name="fecha_servicio"
    placeholder="Seleccionar fecha"
/>
```

#### Con Valor Predefinido:

```blade
<x-tailwind.datepicker
    label="Fecha de Nacimiento"
    name="fecha_nacimiento"
    value="2024-11-15"
/>
```

#### Parámetros:

| Parámetro | Tipo | Descripción |
|-----------|------|-------------|
| `label` | string | Etiqueta del campo |
| `name` | string | Nombre del input (para formulario) |
| `placeholder` | string | Texto cuando no hay fecha seleccionada |
| `value` | string | Fecha inicial (formato: YYYY-MM-DD) |

#### Características:

- ✅ Calendario interactivo con Alpine.js
- ✅ Navegación entre meses/años
- ✅ Botón "Hoy" para selección rápida
- ✅ Formato de fecha español (dd/MM/YYYY)
- ✅ Validación de formularios
- ✅ Sin dependencias externas (jQuery, Moment.js, etc.)

#### Ejemplo en Formulario:

```blade
<form action="{{ route('servicios.store') }}" method="POST">
    @csrf

    <x-tailwind.input
        label="Descripción"
        name="descripcion"
        required
    />

    <x-tailwind.datepicker
        label="Fecha del Servicio"
        name="fecha_servicio"
        value="{{ old('fecha_servicio', date('Y-m-d')) }}"
    />

    <x-tailwind.button variant="primary" type="submit">
        Guardar
    </x-tailwind.button>
</form>
```

---

## Dashboard Moderno - Vista Completa

### Estructura del Dashboard

El dashboard moderno (`home-modern.blade.php`) incluye:

1. **Header con Gradiente**
   - Saludo personalizado al usuario
   - Filtro de periodo estilo Oaxaca Miel
   - Navegación de meses (anterior/siguiente)

2. **Grid de Métricas Principales** (4 columnas)
   - Total Servicios
   - En Proceso
   - Completados
   - Pendientes

3. **Grid de Métricas Secundarias** (4 columnas)
   - Cancelados
   - Ingresos del Periodo
   - Clientes Activos
   - Equipos en Servicio

4. **Gráfico de Distribución**
   - Barras de progreso por estado
   - Porcentajes
   - Botón "Nuevo Servicio"

5. **Tabla de Servicios Recientes**
   - Últimos 10 servicios
   - Dropdowns de acciones
   - Badges de estado
   - Responsive

6. **Acciones Rápidas**
   - Cards clicables con íconos
   - Nuevo Servicio, Ver Clientes, Equipos, etc.

### Ejemplo de Uso:

**Ruta**: http://localhost:8000/demo/dashboard

El dashboard se alimenta del `HomeController` y utiliza los mismos datos que la vista actual, pero con un diseño moderno.

---

## Filtro de Periodo Estilo Oaxaca Miel

### Características:

```blade
{{-- Header con navegador de meses --}}
<div x-data="{
    mes: {{ now()->month }},
    anio: {{ now()->year }},
    previousMonth() { /* ... */ },
    nextMonth() { /* ... */ }
}">
    <button @click="previousMonth()">
        <i class="fas fa-chevron-left"></i>
    </button>

    <div x-text="monthName + ' ' + anio"></div>

    <button @click="nextMonth()">
        <i class="fas fa-chevron-right"></i>
    </button>
</div>
```

### Funcionalidades:

- ✅ Navegación con flechas (mes anterior/siguiente)
- ✅ Filtro desplegable (Mes Actual, Mes Específico, Ver Todos)
- ✅ Recarga automática al cambiar periodo
- ✅ Texto descriptivo del periodo actual

---

## Modal de Creación Rápida

### Ejemplo en el Dashboard:

```blade
{{-- Botón para abrir modal --}}
<button onclick="openModal('crear-servicio')">
    Nuevo Servicio
</button>

{{-- Modal --}}
<x-tailwind.modal name="crear-servicio" title="Crear Nuevo Servicio" size="lg">
    <form action="{{ route('servicios.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-2 gap-4">
            <x-tailwind.select label="Cliente" name="cliente_id" :options="[]" />
            <x-tailwind.select label="Equipo" name="equipo_id" :options="[]" />
            <x-tailwind.datepicker label="Fecha" name="fecha_servicio" />
            <x-tailwind.select label="Estado" name="estado" :options="[]" />
        </div>

        <div class="flex justify-end space-x-3 mt-6">
            <x-tailwind.button variant="outline" onclick="closeModal('crear-servicio')">
                Cancelar
            </x-tailwind.button>
            <x-tailwind.button variant="primary" type="submit">
                Guardar
            </x-tailwind.button>
        </div>
    </form>
</x-tailwind.modal>
```

---

## Paleta de Colores del Dashboard

### Colores Principales:

```css
/* Header */
bg-gradient-to-r from-primary-600 to-primary-700

/* Metric Cards - Íconos */
bg-blue-100, text-blue-600      /* Azul */
bg-green-100, text-green-600    /* Verde */
bg-orange-100, text-orange-600  /* Naranja */
bg-purple-100, text-purple-600  /* Morado */
bg-red-100, text-red-600        /* Rojo */
bg-yellow-100, text-yellow-600  /* Amarillo */
bg-cyan-100, text-cyan-600      /* Cyan */
bg-pink-100, text-pink-600      /* Rosa */

/* Estados de Servicio */
success: verde    → Completado
info: azul        → En Proceso
warning: amarillo → Pendiente
danger: rojo      → Cancelado
```

---

## Comparación: Dashboard Actual vs Dashboard Moderno

| Aspecto | Dashboard Actual | Dashboard Moderno |
|---------|------------------|-------------------|
| **Diseño** | AdminLTE (Bootstrap) | Tailwind CSS moderno |
| **Métricas** | Tablas simples | Cards coloridas con íconos |
| **Filtro** | Dropdown estático | Navegador de meses interactivo |
| **Gráficos** | Básico | Barras de progreso animadas |
| **Acciones** | Links tradicionales | Cards de acción rápida |
| **Responsive** | Limitado | Totalmente responsive |
| **Animaciones** | No | Transiciones suaves |
| **Modal** | No | Creación rápida de servicios |

---

## Instalación en tu Proyecto

### Opción 1: Reemplazar Dashboard Actual

```php
// routes/web.php
Route::get('/', [HomeController::class, 'index'])->name('home');
```

```php
// app/Http/Controllers/HomeController.php
public function index(Request $request) {
    // ... lógica existente ...
    return view('home-modern', compact('servicios', 'filtro', 'mes', 'anio', 'periodoTexto'));
}
```

### Opción 2: Coexistencia (Recomendado)

Mantén ambas vistas disponibles:

- Dashboard actual: http://localhost:8000/ (vista `home.blade.php`)
- Dashboard moderno: http://localhost:8000/demo/dashboard (vista `home-modern.blade.php`)

El `HomeController` ya detecta automáticamente qué vista usar:

```php
if (request()->is('demo/dashboard')) {
    return view('home-modern', compact(...));
}
return view('home', compact(...));
```

---

## Componentes Adicionales Disponibles

Además de los mencionados, tienes disponibles todos los componentes de la guía anterior:

- ✅ **Card** - Tarjetas de contenido
- ✅ **Button** - Botones con variantes
- ✅ **Input** - Campos de entrada
- ✅ **Select** - Selectores
- ✅ **Badge** - Etiquetas de estado
- ✅ **Alert** - Alertas dismissibles
- ✅ **Modal** - Diálogos modales
- ✅ **Dropdown** - Menús desplegables
- ✅ **Tabs** - Pestañas
- ✅ **Accordion** - Acordeones
- ✅ **Tooltip** - Tooltips

Ver: [TAILWIND-COMPONENTS.md](./TAILWIND-COMPONENTS.md)

---

## Próximos Pasos Sugeridos

1. **Personalizar Métricas**
   - Agregar métricas específicas de tu negocio
   - Conectar con datos reales

2. **Gráficos Avanzados**
   - Integrar Chart.js o ApexCharts
   - Gráficos de línea de tendencias
   - Gráficos de pastel

3. **Notificaciones en Tiempo Real**
   - Usar Laravel Echo + Pusher
   - Notificaciones de nuevos servicios

4. **Filtros Avanzados**
   - Por cliente
   - Por técnico
   - Por tipo de equipo
   - Por rango de fechas

5. **Exportar Datos**
   - PDF de estadísticas
   - Excel de servicios
   - Reportes automatizados

---

## Recursos

- **Dashboard Moderno**: http://localhost:8000/demo/dashboard
- **Demo de Componentes**: http://localhost:8000/demo/components
- **Comparación Tailwind**: http://localhost:8000/demo/comparison
- **Documentación Completa**: [TAILWIND-COMPONENTS.md](./TAILWIND-COMPONENTS.md)
- **Comparativa**: [TAILWIND-COMPARISON.md](./TAILWIND-COMPARISON.md)

---

## Soporte

¿Necesitas ayuda con los componentes?

1. Revisa la documentación: [TAILWIND-COMPONENTS.md](./TAILWIND-COMPONENTS.md)
2. Ve los ejemplos en: http://localhost:8000/demo/components
3. Inspecciona el código de `home-modern.blade.php` como referencia

---

*Dashboard moderno inspirado en Oaxaca Miel AUP*
*Última actualización: Noviembre 2024*
