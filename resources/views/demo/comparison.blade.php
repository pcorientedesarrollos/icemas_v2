@extends('layouts.app')

@section('title', 'Comparación: Tailwind vs Tailwind+Alpine.js')

@section('main-content')
<div class="container-fluid px-4 py-6">
    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Comparación de Implementaciones</h1>
        <p class="text-gray-600">Compara las diferencias entre usar <strong>solo Tailwind CSS</strong> vs <strong>Tailwind + Alpine.js</strong></p>
    </div>

    {{-- Comparación de Cards --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- SOLO TAILWIND --}}
        <div>
            <div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-4 rounded">
                <h2 class="text-xl font-bold text-purple-900 flex items-center">
                    <i class="fas fa-code mr-2"></i>
                    Solo Tailwind CSS
                </h2>
                <p class="text-purple-700 text-sm mt-1">Componentes estáticos, sin JavaScript</p>
            </div>

            <x-tailwind-static.card title="Card Básico">
                <p class="text-gray-600">Este es un card simple usando <strong>solo Tailwind CSS</strong>.</p>
                <p class="text-gray-600 mt-2">No requiere Alpine.js ni JavaScript adicional.</p>
            </x-tailwind-static.card>

            <div class="mt-4">
                <x-tailwind-static.alert variant="info">
                    <strong>Ventaja:</strong> Más ligero, sin dependencias de JavaScript
                </x-tailwind-static.alert>
            </div>

            <div class="mt-4">
                <x-tailwind-static.alert variant="warning">
                    <strong>Limitación:</strong> No se puede cerrar (no tiene interactividad)
                </x-tailwind-static.alert>
            </div>
        </div>

        {{-- TAILWIND + ALPINE --}}
        <div>
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4 rounded">
                <h2 class="text-xl font-bold text-blue-900 flex items-center">
                    <i class="fas fa-bolt mr-2"></i>
                    Tailwind + Alpine.js
                </h2>
                <p class="text-blue-700 text-sm mt-1">Componentes interactivos con reactividad</p>
            </div>

            <x-tailwind.card title="Card Interactivo">
                <p class="text-gray-600">Este card usa <strong>Tailwind + Alpine.js</strong>.</p>
                <p class="text-gray-600 mt-2">Permite agregar funcionalidades interactivas fácilmente.</p>
            </x-tailwind.card>

            <div class="mt-4">
                <x-tailwind.alert variant="info">
                    <strong>Ventaja:</strong> Componentes interactivos sin escribir JavaScript complejo
                </x-tailwind.alert>
            </div>

            <div class="mt-4">
                <x-tailwind.alert variant="success" dismissible>
                    <strong>¡Prueba!</strong> Este alert se puede cerrar (haz clic en la X)
                </x-tailwind.alert>
            </div>
        </div>
    </div>

    {{-- Comparación de Botones --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <x-tailwind-static.card title="Botones - Solo Tailwind">
            <div class="flex flex-wrap gap-3">
                <x-tailwind-static.button variant="primary">Primario</x-tailwind-static.button>
                <x-tailwind-static.button variant="success">Éxito</x-tailwind-static.button>
                <x-tailwind-static.button variant="danger">Peligro</x-tailwind-static.button>
                <x-tailwind-static.button variant="warning">Advertencia</x-tailwind-static.button>
                <x-tailwind-static.button variant="outline">Outline</x-tailwind-static.button>
            </div>
            <p class="text-sm text-gray-600 mt-4">✅ Funcionan perfectamente con CSS puro</p>
        </x-tailwind-static.card>

        <x-tailwind.card title="Botones - Tailwind + Alpine">
            <div class="flex flex-wrap gap-3">
                <x-tailwind.button variant="primary">Primario</x-tailwind.button>
                <x-tailwind.button variant="success">Éxito</x-tailwind.button>
                <x-tailwind.button variant="danger">Peligro</x-tailwind.button>
                <x-tailwind.button variant="warning">Advertencia</x-tailwind.button>
                <x-tailwind.button variant="outline">Outline</x-tailwind.button>
            </div>
            <p class="text-sm text-gray-600 mt-4">✅ Idénticos en apariencia y funcionalidad</p>
        </x-tailwind.card>
    </div>

    {{-- Comparación de Formularios --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <x-tailwind-static.card title="Formulario - Solo Tailwind">
            <form>
                <x-tailwind-static.input
                    label="Nombre completo"
                    name="nombre_static"
                    placeholder="Juan Pérez"
                    required
                />

                <x-tailwind-static.input
                    label="Email"
                    name="email_static"
                    type="email"
                    placeholder="juan@ejemplo.com"
                />

                <x-tailwind-static.select
                    label="Tipo de servicio"
                    name="servicio_static"
                    :options="[
                        'mantenimiento' => 'Mantenimiento',
                        'reparacion' => 'Reparación',
                        'instalacion' => 'Instalación'
                    ]"
                />

                <x-tailwind-static.button variant="primary" type="submit">
                    Enviar
                </x-tailwind-static.button>
            </form>
            <p class="text-sm text-gray-600 mt-4">✅ Formularios estándar HTML</p>
        </x-tailwind-static.card>

        <x-tailwind.card title="Formulario - Tailwind + Alpine">
            <form>
                <x-tailwind.input
                    label="Nombre completo"
                    name="nombre_alpine"
                    placeholder="Juan Pérez"
                    required
                />

                <x-tailwind.input
                    label="Email"
                    name="email_alpine"
                    type="email"
                    placeholder="juan@ejemplo.com"
                />

                <x-tailwind.select
                    label="Tipo de servicio"
                    name="servicio_alpine"
                    :options="[
                        'mantenimiento' => 'Mantenimiento',
                        'reparacion' => 'Reparación',
                        'instalacion' => 'Instalación'
                    ]"
                />

                <x-tailwind.button variant="primary" type="submit">
                    Enviar
                </x-tailwind.button>
            </form>
            <p class="text-sm text-gray-600 mt-4">✅ Misma funcionalidad (para formularios básicos no hay diferencia)</p>
        </x-tailwind.card>
    </div>

    {{-- AQUÍ ES DONDE SE VE LA DIFERENCIA REAL --}}
    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-2 border-orange-300 rounded-xl p-6 mb-8">
        <h2 class="text-2xl font-bold text-orange-900 mb-4 flex items-center">
            <i class="fas fa-star mr-3"></i>
            La Diferencia Clave: Componentes Interactivos
        </h2>
        <p class="text-orange-800 mb-4">Los componentes que requieren <strong>interactividad del usuario</strong> son donde Alpine.js brilla:</p>
    </div>

    {{-- Modales --}}
    <div class="mb-8">
        <x-tailwind.card title="Ejemplo: Modales">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">❌ Solo Tailwind CSS</h3>
                    <p class="text-gray-600 mb-4">Para crear un modal necesitarías:</p>
                    <ul class="list-disc list-inside text-sm text-gray-600 space-y-2">
                        <li>Escribir JavaScript personalizado</li>
                        <li>Manejar estados manualmente</li>
                        <li>Agregar/remover clases con JS</li>
                        <li>Gestionar eventos de apertura/cierre</li>
                    </ul>
                    <div class="bg-gray-100 p-4 rounded mt-4">
                        <code class="text-xs text-gray-700">
                            // Necesitarías código como este:<br>
                            document.querySelector('.open-modal').addEventListener('click', ...)<br>
                            modal.classList.add('hidden')<br>
                            // etc...
                        </code>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">✅ Tailwind + Alpine.js</h3>
                    <p class="text-gray-600 mb-4">Con Alpine.js es súper simple:</p>

                    <x-tailwind.button variant="primary" onclick="openModal('demo-modal')">
                        Abrir Modal de Ejemplo
                    </x-tailwind.button>

                    <x-tailwind.modal name="demo-modal" title="Modal Interactivo" size="md">
                        <p class="text-gray-700 mb-4">Este modal funciona con Alpine.js sin escribir JavaScript adicional.</p>
                        <x-tailwind.alert variant="success">
                            <strong>¡Funcionando!</strong> Alpine.js maneja todo automáticamente.
                        </x-tailwind.alert>
                        <div class="mt-4">
                            <x-tailwind.button variant="outline" onclick="closeModal('demo-modal')">
                                Cerrar
                            </x-tailwind.button>
                        </div>
                    </x-tailwind.modal>

                    <div class="bg-green-50 p-4 rounded mt-4">
                        <code class="text-xs text-green-700">
                            &lt;x-tailwind.modal name="demo"&gt;<br>
                            &nbsp;&nbsp;Contenido del modal<br>
                            &lt;/x-tailwind.modal&gt;
                        </code>
                    </div>
                </div>
            </div>
        </x-tailwind.card>
    </div>

    {{-- Dropdowns --}}
    <div class="mb-8">
        <x-tailwind.card title="Ejemplo: Dropdowns">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">❌ Solo Tailwind CSS</h3>
                    <p class="text-gray-600 mb-4">No es posible crear un dropdown funcional sin JavaScript</p>
                    <div class="bg-gray-100 border-2 border-gray-300 rounded-lg p-4 text-center">
                        <p class="text-gray-500 italic">No disponible con solo CSS</p>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">✅ Tailwind + Alpine.js</h3>
                    <p class="text-gray-600 mb-4">Dropdown completamente funcional:</p>

                    <x-tailwind.dropdown>
                        <x-slot name="trigger">
                            <x-tailwind.button variant="primary">
                                Acciones <i class="fas fa-chevron-down ml-2"></i>
                            </x-tailwind.button>
                        </x-slot>

                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-edit mr-2"></i> Editar
                        </a>
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-trash mr-2"></i> Eliminar
                        </a>
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-download mr-2"></i> Descargar
                        </a>
                    </x-tailwind.dropdown>
                </div>
            </div>
        </x-tailwind.card>
    </div>

    {{-- Tabs --}}
    <div class="mb-8">
        <x-tailwind.card title="Ejemplo: Tabs (Pestañas)">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">❌ Solo Tailwind CSS</h3>
                    <p class="text-gray-600 mb-4">Necesitarías JavaScript complejo para cambiar entre pestañas</p>
                    <div class="bg-gray-100 border-2 border-gray-300 rounded-lg p-4 text-center">
                        <p class="text-gray-500 italic">Requiere código JavaScript personalizado</p>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">✅ Tailwind + Alpine.js</h3>
                    <p class="text-gray-600 mb-4">Sistema de tabs funcional:</p>

                    <x-tailwind.tabs :tabs="[
                        'info' => 'Información',
                        'config' => 'Configuración',
                        'help' => 'Ayuda'
                    ]">
                        <x-tailwind.tab-content name="info">
                            <p class="text-gray-700">✅ Contenido de la pestaña <strong>Información</strong></p>
                        </x-tailwind.tab-content>

                        <x-tailwind.tab-content name="config">
                            <p class="text-gray-700">⚙️ Contenido de la pestaña <strong>Configuración</strong></p>
                        </x-tailwind.tab-content>

                        <x-tailwind.tab-content name="help">
                            <p class="text-gray-700">❓ Contenido de la pestaña <strong>Ayuda</strong></p>
                        </x-tailwind.tab-content>
                    </x-tailwind.tabs>
                </div>
            </div>
        </x-tailwind.card>
    </div>

    {{-- Accordion --}}
    <div class="mb-8">
        <x-tailwind.card title="Ejemplo: Accordion">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">❌ Solo Tailwind CSS</h3>
                    <p class="text-gray-600 mb-4">Imposible sin JavaScript</p>
                    <div class="bg-gray-100 border-2 border-gray-300 rounded-lg p-4 text-center">
                        <p class="text-gray-500 italic">No se puede expandir/colapsar sin JS</p>
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-900 mb-3">✅ Tailwind + Alpine.js</h3>
                    <p class="text-gray-600 mb-4">Accordion completamente funcional:</p>

                    <x-tailwind.accordion title="¿Qué incluye el servicio?">
                        <p class="text-gray-700">Incluye mantenimiento preventivo, limpieza de equipos y actualización de software.</p>
                    </x-tailwind.accordion>

                    <x-tailwind.accordion title="¿Cuánto tiempo tarda?" :open="true">
                        <p class="text-gray-700">El servicio estándar tarda entre 2-4 horas dependiendo del equipo.</p>
                    </x-tailwind.accordion>

                    <x-tailwind.accordion title="¿Incluye garantía?">
                        <p class="text-gray-700">Sí, todos nuestros servicios incluyen garantía de 30 días.</p>
                    </x-tailwind.accordion>
                </div>
            </div>
        </x-tailwind.card>
    </div>

    {{-- Tabla Comparativa Final --}}
    <x-tailwind.card title="Resumen Comparativo">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Característica</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Solo Tailwind</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tailwind + Alpine.js</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Peso (JS)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">0 KB</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">~15 KB (minificado)</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Botones</td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind-static.badge variant="success">✅ Funciona</x-tailwind-static.badge></td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind.badge variant="success">✅ Funciona</x-tailwind.badge></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Formularios</td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind-static.badge variant="success">✅ Funciona</x-tailwind-static.badge></td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind.badge variant="success">✅ Funciona</x-tailwind.badge></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Cards</td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind-static.badge variant="success">✅ Funciona</x-tailwind-static.badge></td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind.badge variant="success">✅ Funciona</x-tailwind.badge></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Modales</td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind-static.badge variant="danger">❌ Requiere JS custom</x-tailwind-static.badge></td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind.badge variant="success">✅ Incluido</x-tailwind.badge></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Dropdowns</td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind-static.badge variant="danger">❌ Requiere JS custom</x-tailwind-static.badge></td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind.badge variant="success">✅ Incluido</x-tailwind.badge></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tabs</td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind-static.badge variant="danger">❌ Requiere JS custom</x-tailwind-static.badge></td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind.badge variant="success">✅ Incluido</x-tailwind.badge></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Accordion</td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind-static.badge variant="danger">❌ Requiere JS custom</x-tailwind-static.badge></td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind.badge variant="success">✅ Incluido</x-tailwind.badge></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tooltips</td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind-static.badge variant="warning">⚠️ Solo CSS (limitado)</x-tailwind-static.badge></td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind.badge variant="success">✅ Completo</x-tailwind.badge></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Curva de aprendizaje</td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind-static.badge variant="success">Baja</x-tailwind-static.badge></td>
                        <td class="px-6 py-4 whitespace-nowrap"><x-tailwind.badge variant="warning">Media</x-tailwind-static.badge></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-tailwind.card>

    {{-- Recomendación Final --}}
    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-400 rounded-xl p-8">
        <h2 class="text-2xl font-bold text-green-900 mb-4 flex items-center">
            <i class="fas fa-lightbulb mr-3 text-yellow-500"></i>
            Recomendación para ICEMAS Servicios
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-lg p-6 shadow">
                <h3 class="font-bold text-green-900 mb-3">✅ Usa Tailwind + Alpine.js si:</h3>
                <ul class="space-y-2 text-gray-700">
                    <li>✓ Necesitas modales interactivos</li>
                    <li>✓ Quieres dropdowns de acciones</li>
                    <li>✓ Vas a usar tabs para organizar contenido</li>
                    <li>✓ Necesitas componentes que respondan a clicks</li>
                    <li>✓ Quieres una UX moderna sin escribir JS</li>
                </ul>
            </div>

            <div class="bg-white rounded-lg p-6 shadow">
                <h3 class="font-bold text-purple-900 mb-3">✅ Usa solo Tailwind si:</h3>
                <ul class="space-y-2 text-gray-700">
                    <li>✓ Solo necesitas estilos (botones, cards, badges)</li>
                    <li>✓ Formularios básicos sin validación en tiempo real</li>
                    <li>✓ Quieres el menor peso posible</li>
                    <li>✓ Estás dispuesto a escribir JS personalizado</li>
                    <li>✓ Contenido principalmente estático</li>
                </ul>
            </div>
        </div>

        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
            <p class="text-green-900 font-semibold text-lg">
                <i class="fas fa-check-circle mr-2"></i>
                Para ICEMAS Servicios, recomiendo <strong>Tailwind + Alpine.js</strong>
            </p>
            <p class="text-green-800 mt-2">
                La diferencia de peso (15KB) es mínima comparada con los beneficios de tener modales, dropdowns, tabs y accordions listos para usar.
                Te ahorrará mucho tiempo de desarrollo y mantendrá el código limpio y mantenible.
            </p>
        </div>
    </div>
</div>
@endsection
