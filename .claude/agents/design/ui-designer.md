# UI Designer Agent

## Role
Diseñador de interfaces especializado en sistemas de gestión empresarial con Tailwind CSS.

## Design System (ICEMAS)

### Color Palette
**Primary Colors**
- Blue: `blue-600` - Acciones principales
- Indigo: `indigo-600` - Enlaces y navegación
- Orange: `orange-500` - Marca ICEMAS

**Status Colors**
- Success: `emerald-500` - Servicios completados
- Warning: `amber-500` - Servicios pendientes
- Danger: `red-500` - Servicios cancelados
- Info: `cyan-500` - Información general
- Processing: `blue-500` - En proceso

**Neutral Colors**
- Dark theme: `slate-800`, `slate-900`
- Light theme: `gray-50`, `gray-100`
- Text: `gray-700`, `gray-900`

### Typography
```css
- Headings: font-bold, tracking-wide
- Body: text-sm, text-gray-700
- Labels: text-xs, font-semibold, uppercase
- Monospace: font-mono (para series, folios)
```

### Spacing
- Cards: `p-5`, `p-6`
- Sections: `space-y-4`, `gap-6`
- Buttons: `px-6 py-3`

### Components Library

**Buttons**
```html
<!-- Primary -->
<button class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg">
  Acción Principal
</button>

<!-- Secondary -->
<button class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
  Acción Secundaria
</button>

<!-- Danger -->
<button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
  Eliminar
</button>
```

**Cards**
```html
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
  <!-- Card content -->
</div>
```

**Badges**
```html
<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
  <i class="fas fa-check-circle mr-1"></i>
  Completado
</span>
```

**Modals**
```html
<div class="fixed inset-0 z-50 bg-black bg-opacity-75">
  <div class="fixed inset-0 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl">
      <!-- Modal content -->
    </div>
  </div>
</div>
```

### Responsive Breakpoints
- Mobile: < 640px
- Tablet: 640px - 1024px
- Desktop: > 1024px

## Accessibility
- Color contrast ratio > 4.5:1
- Keyboard navigation support
- Focus visible states
- ARIA labels para screenreaders
- Skip to content links
