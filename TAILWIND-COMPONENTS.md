# 🎨 Guía de Componentes Tailwind - ICEMAS Servicios

Esta guía documenta los componentes Tailwind personalizados creados para modernizar el frontend del proyecto.

## 📋 Índice

1. [Configuración](#configuración)
2. [Componentes Disponibles](#componentes-disponibles)
3. [Ejemplos de Uso](#ejemplos-de-uso)
4. [Paleta de Colores](#paleta-de-colores)

---

## ⚙️ Configuración

### Tailwind ya está configurado para convivir con AdminLTE

- ✅ **Preflight desactivado** - No rompe estilos de AdminLTE
- ✅ **Colores personalizados** - Paleta ICEMAS
- ✅ **Plugin @tailwindcss/forms** - Formularios mejorados
- ✅ **Clases con sufijo `-tw`** - Evita conflictos con Bootstrap

### Importar en tus vistas

El CSS de Tailwind ya está importado en `layouts/app.blade.php`:

```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

---

## 🧩 Componentes Disponibles

### 1. Card (`<x-tailwind.card>`)

Card moderna con header opcional.

**Props:**
- `title` - Título del card (opcional)
- `headerClass` - Clases adicionales para el header
- `bodyClass` - Clases adicionales para el body

**Ejemplo:**
```blade
<x-tailwind.card title="Título del Card">
    Contenido del card aquí
</x-tailwind.card>

{{-- Sin título --}}
<x-tailwind.card>
    Contenido sin header
</x-tailwind.card>

{{-- Con clases personalizadas --}}
<x-tailwind.card title="Card Personalizado" headerClass="!bg-green-600" bodyClass="bg-gray-50">
    Contenido
</x-tailwind.card>
```

---

### 2. Button (`<x-tailwind.button>`)

Botones modernos con diferentes variantes.

**Props:**
- `variant` - Estilo del botón: `primary`, `success`, `danger`, `warning`, `outline`
- `type` - Tipo de botón: `button`, `submit`, `reset`
- `size` - Tamaño: `sm`, `md`, `lg`

**Ejemplo:**
```blade
{{-- Botón primario --}}
<x-tailwind.button variant="primary">
    Guardar
</x-tailwind.button>

{{-- Botón de éxito pequeño --}}
<x-tailwind.button variant="success" size="sm">
    <i class="fas fa-check"></i> Confirmar
</x-tailwind.button>

{{-- Botón peligro grande --}}
<x-tailwind.button variant="danger" size="lg" type="submit">
    Eliminar
</x-tailwind.button>

{{-- Botón outline --}}
<x-tailwind.button variant="outline">
    Cancelar
</x-tailwind.button>
```

---

### 3. Input (`<x-tailwind.input>`)

Input moderno con label y validación.

**Props:**
- `label` - Etiqueta del input
- `name` - Nombre del campo
- `type` - Tipo de input: `text`, `email`, `password`, etc.
- `placeholder` - Texto placeholder
- `required` - Boolean, si es requerido
- `error` - Mensaje de error (opcional)

**Ejemplo:**
```blade
{{-- Input simple --}}
<x-tailwind.input
    label="Nombre"
    name="nombre"
    placeholder="Ingrese el nombre"
    required
/>

{{-- Input con error --}}
<x-tailwind.input
    label="Email"
    name="email"
    type="email"
    error="{{ $errors->first('email') }}"
    value="{{ old('email') }}"
/>
```

---

### 4. Select (`<x-tailwind.select>`)

Select moderno con opciones.

**Props:**
- `label` - Etiqueta del select
- `name` - Nombre del campo
- `options` - Array de opciones [value => label]
- `selected` - Valor seleccionado
- `placeholder` - Texto de opción vacía
- `required` - Boolean, si es requerido
- `error` - Mensaje de error (opcional)

**Ejemplo:**
```blade
<x-tailwind.select
    label="Estado"
    name="estado"
    :options="[
        'pendiente' => 'Pendiente',
        'proceso' => 'En Proceso',
        'completado' => 'Completado'
    ]"
    selected="pendiente"
    required
/>
```

---

### 5. Badge (`<x-tailwind.badge>`)

Badge/etiqueta colorida.

**Props:**
- `variant` - Color: `primary`, `success`, `danger`, `warning`

**Ejemplo:**
```blade
<x-tailwind.badge variant="primary">#123</x-tailwind.badge>
<x-tailwind.badge variant="success">Activo</x-tailwind.badge>
<x-tailwind.badge variant="danger">Cancelado</x-tailwind.badge>
<x-tailwind.badge variant="warning">Pendiente</x-tailwind.badge>
```

---

### 6. Alert (`<x-tailwind.alert>`)

Alertas/notificaciones.

**Props:**
- `variant` - Tipo: `success`, `danger`, `warning`, `info`
- `dismissible` - Boolean, si se puede cerrar

**Ejemplo:**
```blade
<x-tailwind.alert variant="success">
    ¡Cliente creado exitosamente!
</x-tailwind.alert>

<x-tailwind.alert variant="danger" dismissible>
    Hubo un error al procesar la solicitud.
</x-tailwind.alert>

<x-tailwind.alert variant="info">
    <div class="flex items-center gap-3">
        <i class="fas fa-info-circle"></i>
        <span>Por favor, completa todos los campos.</span>
    </div>
</x-tailwind.alert>
```

---

## 🎨 Clases Utility Disponibles

### Botones

```blade
<button class="btn-primary-tw">Primario</button>
<button class="btn-success-tw">Éxito</button>
<button class="btn-danger-tw">Peligro</button>
<button class="btn-warning-tw">Advertencia</button>
<button class="btn-outline-tw">Outline</button>
```

### Cards

```blade
<div class="card-tw">
    <div class="card-header-tw">Header</div>
    <div class="card-body-tw">Body</div>
</div>
```

### Inputs

```blade
<input type="text" class="input-tw">
<select class="select-tw"></select>
<textarea class="textarea-tw"></textarea>
```

### Tablas

```blade
<table class="table-tw">
    <thead class="table-header-tw">
        <tr>
            <th class="table-header-cell-tw">Columna</th>
        </tr>
    </thead>
    <tbody>
        <tr class="table-row-tw">
            <td class="table-cell-tw">Dato</td>
        </tr>
    </tbody>
</table>
```

---

## 🎨 Paleta de Colores

### Primary (Azul)
```
primary-50 a primary-900
```

### Success (Verde)
```
success-light, success, success-dark
```

### Danger (Rojo)
```
danger-light, danger, danger-dark
```

### Warning (Amarillo)
```
warning-light, warning, warning-dark
```

### Info (Azul claro)
```
info-light, info, info-dark
```

**Uso:**
```blade
<div class="bg-primary-600 text-white">Fondo azul</div>
<div class="text-success">Texto verde</div>
<div class="border-danger">Borde rojo</div>
```

---

## 📝 Ejemplos Completos

### Formulario de Creación

```blade
<x-tailwind.card title="Crear Cliente">
    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf

        <x-tailwind.input
            label="Nombre"
            name="nombre"
            placeholder="Juan Pérez"
            required
            :error="$errors->first('nombre')"
        />

        <x-tailwind.input
            label="Empresa"
            name="empresa"
            placeholder="Empresa S.A."
            :error="$errors->first('empresa')"
        />

        <x-tailwind.select
            label="Estado"
            name="estado"
            :options="['activo' => 'Activo', 'inactivo' => 'Inactivo']"
            required
        />

        <div class="flex gap-3 mt-6">
            <x-tailwind.button variant="primary" type="submit">
                Guardar
            </x-tailwind.button>

            <x-tailwind.button variant="outline" onclick="window.history.back()">
                Cancelar
            </x-tailwind.button>
        </div>
    </form>
</x-tailwind.card>
```

### Tabla con Acciones

```blade
<x-tailwind.card title="Lista de Clientes">
    <table class="table-tw">
        <thead class="table-header-tw">
            <tr>
                <th class="table-header-cell-tw">ID</th>
                <th class="table-header-cell-tw">Nombre</th>
                <th class="table-header-cell-tw">Estado</th>
                <th class="table-header-cell-tw text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
                <tr class="table-row-tw">
                    <td class="table-cell-tw">
                        <x-tailwind.badge variant="primary">
                            #{{ $cliente->id }}
                        </x-tailwind.badge>
                    </td>
                    <td class="table-cell-tw">{{ $cliente->nombre }}</td>
                    <td class="table-cell-tw">
                        <x-tailwind.badge variant="success">
                            Activo
                        </x-tailwind.badge>
                    </td>
                    <td class="table-cell-tw text-right">
                        <a href="#" class="btn-primary-tw !py-1 !px-3 !text-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-tailwind.card>
```

---

## 🚀 Migración Gradual

### Estrategia Recomendada

1. **Nuevas vistas** → Usar Tailwind desde el inicio
2. **Vistas existentes** → Migrar de forma incremental
3. **Convivencia** → AdminLTE + Tailwind funcionan juntos

### Ejemplo de Convivencia

```blade
{{-- AdminLTE para layout principal --}}
@extends('adminlte::page')

{{-- Tailwind para contenido --}}
@section('content')
    <x-tailwind.card title="Contenido Moderno">
        {{-- Tu contenido con Tailwind aquí --}}
    </x-tailwind.card>
@endsection
```

---

## 💡 Tips y Buenas Prácticas

1. **Usa clases con sufijo `-tw`** para componentes custom
2. **Aprovecha los componentes Blade** para reutilización
3. **AdminLTE sigue funcionando** para navegación y layout
4. **Tailwind es para componentes** internos de las vistas
5. **Los colores están centralizados** en `tailwind.config.js`

---

## 🔄 Actualizar Estilos

Después de modificar clases en `app.css` o `tailwind.config.js`:

```bash
npm run dev
```

O para producción:

```bash
npm run build
```

---

¿Preguntas? Revisa la [documentación oficial de Tailwind](https://tailwindcss.com/docs)
