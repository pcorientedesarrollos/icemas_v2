@extends('layouts.app')

@section('main-content')
<div class="container-fluid px-4 py-6">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-2">🎨 Demo de Componentes Tailwind + Alpine.js</h1>
        <p class="text-gray-600">Todos los componentes modernos disponibles para ICEMAS-Servicios</p>
    </div>

    {{-- SECCIÓN 1: BOTONES --}}
    <x-tailwind.card title="🔘 Botones" class="mb-6">
        <div class="space-y-4">
            <div>
                <h4 class="font-semibold text-gray-700 mb-3">Variantes</h4>
                <div class="flex flex-wrap gap-3">
                    <x-tailwind.button variant="primary">Primary</x-tailwind.button>
                    <x-tailwind.button variant="success">Success</x-tailwind.button>
                    <x-tailwind.button variant="danger">Danger</x-tailwind.button>
                    <x-tailwind.button variant="warning">Warning</x-tailwind.button>
                    <x-tailwind.button variant="outline">Outline</x-tailwind.button>
                </div>
            </div>

            <div>
                <h4 class="font-semibold text-gray-700 mb-3">Tamaños</h4>
                <div class="flex flex-wrap items-center gap-3">
                    <x-tailwind.button variant="primary" size="sm">Pequeño</x-tailwind.button>
                    <x-tailwind.button variant="primary" size="md">Mediano</x-tailwind.button>
                    <x-tailwind.button variant="primary" size="lg">Grande</x-tailwind.button>
                </div>
            </div>

            <div>
                <h4 class="font-semibold text-gray-700 mb-3">Con Iconos</h4>
                <div class="flex flex-wrap gap-3">
                    <x-tailwind.button variant="primary">
                        <i class="fas fa-save mr-2"></i> Guardar
                    </x-tailwind.button>
                    <x-tailwind.button variant="danger">
                        <i class="fas fa-trash mr-2"></i> Eliminar
                    </x-tailwind.button>
                    <x-tailwind.button variant="success">
                        <i class="fas fa-check mr-2"></i> Confirmar
                    </x-tailwind.button>
                </div>
            </div>
        </div>
    </x-tailwind.card>

    {{-- SECCIÓN 2: FORMULARIOS --}}
    <x-tailwind.card title="📝 Formularios" class="mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-tailwind.input
                label="Nombre Completo"
                name="nombre"
                placeholder="Juan Pérez"
                required
            />

            <x-tailwind.input
                label="Email"
                name="email"
                type="email"
                placeholder="ejemplo@icemas.com"
            />

            <x-tailwind.select
                label="Estado"
                name="estado"
                :options="[
                    'pendiente' => 'Pendiente',
                    'proceso' => 'En Proceso',
                    'completado' => 'Completado',
                    'cancelado' => 'Cancelado'
                ]"
                required
            />

            <x-tailwind.select
                label="Prioridad"
                name="prioridad"
                :options="[
                    'baja' => 'Baja',
                    'media' => 'Media',
                    'alta' => 'Alta'
                ]"
                selected="media"
            />
        </div>
    </x-tailwind.card>

    {{-- SECCIÓN 3: BADGES --}}
    <x-tailwind.card title="🏷️ Badges" class="mb-6">
        <div class="flex flex-wrap gap-3">
            <x-tailwind.badge variant="primary">#12345</x-tailwind.badge>
            <x-tailwind.badge variant="success">Activo</x-tailwind.badge>
            <x-tailwind.badge variant="danger">Cancelado</x-tailwind.badge>
            <x-tailwind.badge variant="warning">Pendiente</x-tailwind.badge>
            <x-tailwind.badge variant="primary">ID: 789</x-tailwind.badge>
            <x-tailwind.badge variant="success">✓ Verificado</x-tailwind.badge>
        </div>
    </x-tailwind.card>

    {{-- SECCIÓN 4: ALERTS --}}
    <x-tailwind.card title="⚠️ Alertas" class="mb-6">
        <div class="space-y-4">
            <x-tailwind.alert variant="success">
                <strong>¡Éxito!</strong> El registro se guardó correctamente.
            </x-tailwind.alert>

            <x-tailwind.alert variant="danger" dismissible>
                <strong>Error:</strong> No se pudo procesar la solicitud. Por favor, intenta nuevamente.
            </x-tailwind.alert>

            <x-tailwind.alert variant="warning">
                <strong>Advertencia:</strong> Algunos campos requieren atención.
            </x-tailwind.alert>

            <x-tailwind.alert variant="info">
                <div class="flex items-center gap-3">
                    <i class="fas fa-info-circle text-xl"></i>
                    <span><strong>Información:</strong> Recuerda completar todos los campos obligatorios.</span>
                </div>
            </x-tailwind.alert>
        </div>
    </x-tailwind.card>

    {{-- SECCIÓN 5: MODAL --}}
    <x-tailwind.card title="🪟 Modal" class="mb-6">
        <div class="space-y-4">
            <p class="text-gray-600">Haz clic en los botones para abrir diferentes modales:</p>
            <div class="flex flex-wrap gap-3">
                <x-tailwind.button variant="primary" onclick="openModal('demo-small')">
                    Modal Pequeño
                </x-tailwind.button>
                <x-tailwind.button variant="success" onclick="openModal('demo-medium')">
                    Modal Mediano
                </x-tailwind.button>
                <x-tailwind.button variant="danger" onclick="openModal('demo-large')">
                    Modal Grande
                </x-tailwind.button>
            </div>
        </div>
    </x-tailwind.card>

    {{-- Modales de Demo --}}
    <x-tailwind.modal name="demo-small" title="Modal Pequeño" size="sm">
        <p class="text-gray-600">Este es un modal pequeño. Ideal para confirmaciones rápidas.</p>
        <div class="mt-4 flex gap-3">
            <x-tailwind.button variant="primary" onclick="closeModal('demo-small')">
                Aceptar
            </x-tailwind.button>
            <x-tailwind.button variant="outline" onclick="closeModal('demo-small')">
                Cancelar
            </x-tailwind.button>
        </div>
    </x-tailwind.modal>

    <x-tailwind.modal name="demo-medium" title="Formulario en Modal" size="md">
        <form class="space-y-4">
            <x-tailwind.input label="Nombre" name="modal_nombre" required />
            <x-tailwind.input label="Email" name="modal_email" type="email" />
            <x-tailwind.select
                label="Categoría"
                name="modal_categoria"
                :options="['opcion1' => 'Opción 1', 'opcion2' => 'Opción 2']"
            />
            <div class="flex gap-3 justify-end">
                <x-tailwind.button variant="primary" type="submit">
                    Guardar
                </x-tailwind.button>
                <x-tailwind.button variant="outline" onclick="closeModal('demo-medium')">
                    Cancelar
                </x-tailwind.button>
            </div>
        </form>
    </x-tailwind.modal>

    <x-tailwind.modal name="demo-large" title="Modal Grande con Contenido" size="lg">
        <div class="prose max-w-none">
            <h3>Contenido del Modal Grande</h3>
            <p>Este modal es ideal para mostrar mucho contenido, tablas, o formularios complejos.</p>
            <ul>
                <li>Puede contener listas</li>
                <li>Tablas de datos</li>
                <li>Gráficos</li>
                <li>Formularios extensos</li>
            </ul>
        </div>
        <div class="mt-6">
            <x-tailwind.button variant="primary" onclick="closeModal('demo-large')">
                Cerrar
            </x-tailwind.button>
        </div>
    </x-tailwind.modal>

    {{-- SECCIÓN 6: TABS --}}
    <x-tailwind.card title="📑 Tabs" class="mb-6">
        <x-tailwind.tabs :tabs="[
            'tab1' => '📊 Estadísticas',
            'tab2' => '📝 Detalles',
            'tab3' => '⚙️ Configuración'
        ]" default="tab1">
            <x-tailwind.tab-content name="tab1">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <h4 class="text-blue-900 font-semibold mb-2">Total Servicios</h4>
                        <p class="text-3xl font-bold text-blue-600">1,234</p>
                    </div>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <h4 class="text-green-900 font-semibold mb-2">Completados</h4>
                        <p class="text-3xl font-bold text-green-600">987</p>
                    </div>
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-6">
                        <h4 class="text-orange-900 font-semibold mb-2">Pendientes</h4>
                        <p class="text-3xl font-bold text-orange-600">247</p>
                    </div>
                </div>
            </x-tailwind.tab-content>

            <x-tailwind.tab-content name="tab2">
                <div class="space-y-4">
                    <p class="text-gray-600">Aquí puedes mostrar detalles adicionales...</p>
                    <x-tailwind.alert variant="info">
                        Este es el contenido del segundo tab
                    </x-tailwind.alert>
                </div>
            </x-tailwind.tab-content>

            <x-tailwind.tab-content name="tab3">
                <form class="space-y-4 max-w-md">
                    <x-tailwind.input label="Nombre de la empresa" name="empresa" />
                    <x-tailwind.select
                        label="Zona horaria"
                        name="timezone"
                        :options="['utc' => 'UTC', 'cst' => 'CST', 'est' => 'EST']"
                    />
                    <x-tailwind.button variant="primary" type="submit">
                        Guardar Configuración
                    </x-tailwind.button>
                </form>
            </x-tailwind.tab-content>
        </x-tailwind.tabs>
    </x-tailwind.card>

    {{-- SECCIÓN 7: ACCORDION --}}
    <x-tailwind.card title="📚 Accordion" class="mb-6">
        <div class="space-y-2">
            <x-tailwind.accordion title="¿Qué es ICEMAS?" :open="true">
                <p class="text-gray-600">ICEMAS es una empresa especializada en servicios técnicos de equipos industriales, con presencia en múltiples sectores.</p>
            </x-tailwind.accordion>

            <x-tailwind.accordion title="¿Cómo registrar un servicio?">
                <ol class="list-decimal list-inside text-gray-600 space-y-2">
                    <li>Accede al módulo de Servicios</li>
                    <li>Haz clic en "Nuevo Servicio"</li>
                    <li>Completa el formulario</li>
                    <li>Guarda los cambios</li>
                </ol>
            </x-tailwind.accordion>

            <x-tailwind.accordion title="¿Dónde veo los reportes?">
                <p class="text-gray-600">Los reportes están disponibles en la sección "Reportes" del menú principal. Puedes filtrar por cliente, fecha y tipo de servicio.</p>
            </x-tailwind.accordion>
        </div>
    </x-tailwind.card>

    {{-- SECCIÓN 8: DROPDOWN --}}
    <x-tailwind.card title="📋 Dropdown" class="mb-6">
        <div class="flex gap-4">
            <x-tailwind.dropdown>
                <x-slot name="trigger">
                    <x-tailwind.button variant="primary">
                        Acciones <i class="fas fa-chevron-down ml-2"></i>
                    </x-tailwind.button>
                </x-slot>

                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-edit mr-2"></i> Editar
                </a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-eye mr-2"></i> Ver detalles
                </a>
                <hr class="my-1">
                <a href="#" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                    <i class="fas fa-trash mr-2"></i> Eliminar
                </a>
            </x-tailwind.dropdown>

            <x-tailwind.dropdown align="left">
                <x-slot name="trigger">
                    <x-tailwind.button variant="success">
                        Exportar <i class="fas fa-download ml-2"></i>
                    </x-tailwind.button>
                </x-slot>

                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-file-pdf mr-2 text-red-500"></i> PDF
                </a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-file-excel mr-2 text-green-500"></i> Excel
                </a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-file-csv mr-2 text-blue-500"></i> CSV
                </a>
            </x-tailwind.dropdown>
        </div>
    </x-tailwind.card>

    {{-- SECCIÓN 9: TOOLTIP --}}
    <x-tailwind.card title="💬 Tooltip" class="mb-6">
        <div class="flex flex-wrap gap-4">
            <x-tailwind.tooltip text="Tooltip arriba" position="top">
                <x-tailwind.button variant="primary">Hover arriba</x-tailwind.button>
            </x-tailwind.tooltip>

            <x-tailwind.tooltip text="Tooltip abajo" position="bottom">
                <x-tailwind.button variant="success">Hover abajo</x-tailwind.button>
            </x-tailwind.tooltip>

            <x-tailwind.tooltip text="Tooltip izquierda" position="left">
                <x-tailwind.button variant="warning">Hover izquierda</x-tailwind.button>
            </x-tailwind.tooltip>

            <x-tailwind.tooltip text="Tooltip derecha" position="right">
                <x-tailwind.button variant="danger">Hover derecha</x-tailwind.button>
            </x-tailwind.tooltip>
        </div>
    </x-tailwind.card>

    {{-- SECCIÓN 10: TABLA --}}
    <x-tailwind.card title="📊 Tabla Moderna" class="mb-6">
        <div class="overflow-x-auto">
            <table class="table-tw">
                <thead class="table-header-tw">
                    <tr>
                        <th class="table-header-cell-tw">ID</th>
                        <th class="table-header-cell-tw">Cliente</th>
                        <th class="table-header-cell-tw">Servicio</th>
                        <th class="table-header-cell-tw">Estado</th>
                        <th class="table-header-cell-tw">Fecha</th>
                        <th class="table-header-cell-tw text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr class="table-row-tw">
                        <td class="table-cell-tw">
                            <x-tailwind.badge variant="primary">#001</x-tailwind.badge>
                        </td>
                        <td class="table-cell-tw font-medium">Empresa ABC</td>
                        <td class="table-cell-tw">Mantenimiento preventivo</td>
                        <td class="table-cell-tw">
                            <x-tailwind.badge variant="success">Completado</x-tailwind.badge>
                        </td>
                        <td class="table-cell-tw">2024-11-15</td>
                        <td class="table-cell-tw text-right">
                            <div class="flex justify-end gap-2">
                                <button class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="text-yellow-600 hover:text-yellow-800">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr class="table-row-tw">
                        <td class="table-cell-tw">
                            <x-tailwind.badge variant="primary">#002</x-tailwind.badge>
                        </td>
                        <td class="table-cell-tw font-medium">Empresa XYZ</td>
                        <td class="table-cell-tw">Reparación de equipo</td>
                        <td class="table-cell-tw">
                            <x-tailwind.badge variant="warning">Pendiente</x-tailwind.badge>
                        </td>
                        <td class="table-cell-tw">2024-11-16</td>
                        <td class="table-cell-tw text-right">
                            <div class="flex justify-end gap-2">
                                <button class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="text-yellow-600 hover:text-yellow-800">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-tailwind.card>

    {{-- Footer --}}
    <div class="mt-12 p-6 bg-gradient-to-r from-primary-600 to-primary-700 rounded-lg text-white">
        <h3 class="text-2xl font-bold mb-2">🎉 ¡Todos los componentes listos!</h3>
        <p class="mb-4">Ahora puedes usar estos componentes en cualquier vista de ICEMAS-Servicios</p>
        <div class="flex gap-3">
            <a href="{{ url('/') }}" class="bg-white text-primary-600 px-6 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                Volver al Dashboard
            </a>
            <a href="{{ asset('TAILWIND-COMPONENTS.md') }}" target="_blank" class="border-2 border-white px-6 py-2 rounded-lg font-semibold hover:bg-white hover:text-primary-600 transition-colors">
                Ver Documentación
            </a>
        </div>
    </div>
</div>
@endsection
