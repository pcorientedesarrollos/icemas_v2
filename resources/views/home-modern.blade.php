@extends('layouts.modern')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Panel de Control - Sistema de Servicios')

@section('content')
{{-- Filtro de periodo estilo Oaxaca Miel --}}
<div class="mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-tachometer-alt mr-3 text-primary-600"></i>
                    ¡Bienvenido, {{ Auth::user()->name }}!
                </h2>
                <p class="text-gray-600 mt-1">Panel de Administración - Sistema de Servicios ICEMAS</p>
            </div>

            {{-- Filtro de periodo --}}
                <div x-data="{
                    showFilters: false,
                    filtro: '{{ $filtro ?? 'mes_actual' }}',
                    mes: {{ $mes ?? now()->month }},
                    anio: {{ $anio ?? now()->year }},
                    get monthName() {
                        const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                        return months[this.mes - 1];
                    },
                    previousMonth() {
                        if (this.mes === 1) {
                            this.mes = 12;
                            this.anio--;
                        } else {
                            this.mes--;
                        }
                        this.applyFilter();
                    },
                    nextMonth() {
                        if (this.mes === 12) {
                            this.mes = 1;
                            this.anio++;
                        } else {
                            this.mes++;
                        }
                        this.applyFilter();
                    },
                    applyFilter() {
                        const form = document.getElementById('filtroForm');
                        document.querySelector('[name=mes]').value = this.mes;
                        document.querySelector('[name=anio]').value = this.anio;
                        document.querySelector('[name=filtro]').value = 'mes_especifico';
                        form.submit();
                    }
                }" class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center space-x-4">
                        <button
                            type="button"
                            @click="previousMonth()"
                            class="p-2 hover:bg-gray-100 rounded-lg transition-colors duration-200"
                        >
                            <i class="fas fa-chevron-left text-gray-600"></i>
                        </button>

                        <div class="text-center min-w-[200px]">
                            <div class="text-lg font-bold text-gray-900" x-text="monthName + ' ' + anio"></div>
                            <div class="text-xs text-gray-500">{{ $periodoTexto ?? 'Período actual' }}</div>
                        </div>

                        <button
                            type="button"
                            @click="nextMonth()"
                            class="p-2 hover:bg-gray-100 rounded-lg transition-colors duration-200"
                        >
                            <i class="fas fa-chevron-right text-gray-600"></i>
                        </button>

                        <button
                            @click="showFilters = !showFilters"
                            class="p-2 hover:bg-gray-100 rounded-lg transition-colors duration-200"
                        >
                            <i class="fas fa-filter text-gray-600"></i>
                        </button>
                    </div>

                    {{-- Filtros avanzados --}}
                    <div x-show="showFilters" x-transition class="mt-4 pt-4 border-t border-gray-200" style="display: none;">
                        <form id="filtroForm" action="{{ route('home') }}" method="GET">
                            <input type="hidden" name="filtro" value="mes_especifico">
                            <input type="hidden" name="mes" :value="mes">
                            <input type="hidden" name="anio" :value="anio">

                            <div class="flex space-x-2">
                                <button
                                    type="submit"
                                    onclick="document.querySelector('[name=filtro]').value='mes_actual'"
                                    class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200 text-sm"
                                >
                                    Mes Actual
                                </button>
                                <button
                                    type="submit"
                                    onclick="document.querySelector('[name=filtro]').value='todos'"
                                    class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200 text-sm"
                                >
                                    Ver Todos
                                </button>
                            </div>
                        </form>
                    </div>
            </div>
        </div>
    </div>
</div>
{{-- Métricas principales estilo Oaxaca Miel --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <x-tailwind.metric-card
                title="Total Servicios"
                :value="$servicios->count()"
                icon="fa-clipboard-list"
                color="blue"
                trend="up"
                trendValue="+12% vs mes anterior"
            />

            <x-tailwind.metric-card
                title="En Proceso"
                :value="$servicios->where('estado', 'En proceso')->count()"
                icon="fa-cog"
                color="orange"
            />

            <x-tailwind.metric-card
                title="Completados"
                :value="$servicios->where('estado', 'Completado')->count()"
                icon="fa-check-circle"
                color="green"
                trend="up"
                trendValue="+8%"
            />

            <!-- <x-tailwind.metric-card
                title="Pendientes"
                :value="$servicios->where('estado', 'Pendiente')->count()"
                icon="fa-clock"
                color="yellow"
            /> -->
                        <x-tailwind.metric-card
                title="Cancelados"
                :value="$servicios->where('estado', 'Cancelado')->count()"
                icon="fa-times-circle"
                color="red"
            />

</div>

{{-- Segunda fila de métricas --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <!-- <x-tailwind.metric-card
                title="Ingresos del Periodo"
                value="${{ number_format($servicios->sum('costo'), 2) }}"
                icon="fa-dollar-sign"
                color="green"
                trend="up"
                trendValue="+15%"
            />

            <x-tailwind.metric-card
                title="Clientes Activos"
                :value="$servicios->pluck('cliente_id')->unique()->count()"
                icon="fa-users"
                color="purple"
            />

            <x-tailwind.metric-card
                title="Equipos en Servicio"
                :value="$servicios->pluck('equipo_id')->unique()->count()"
                icon="fa-laptop"
                color="cyan"
            /> -->
</div>

{{-- Gráfico y tabla de servicios recientes --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Gráfico de distribución --}}
            <div class="lg:col-span-1">
                <x-tailwind.card title="Distribución por Estado">
                    <div class="space-y-4">
                        @php
                            $total = $servicios->count() ?: 1;
                            $estados = [
                                ['nombre' => 'Pendiente', 'count' => $servicios->where('estado', 'Pendiente')->count(), 'color' => 'yellow'],
                                ['nombre' => 'En Proceso', 'count' => $servicios->where('estado', 'En proceso')->count(), 'color' => 'blue'],
                                ['nombre' => 'Completado', 'count' => $servicios->where('estado', 'Completado')->count(), 'color' => 'green'],
                                ['nombre' => 'Cancelado', 'count' => $servicios->where('estado', 'Cancelado')->count(), 'color' => 'red'],
                            ];
                        @endphp

                        @foreach($estados as $estado)
                            @php
                                $porcentaje = $total > 0 ? round(($estado['count'] / $total) * 100) : 0;
                                $colorClasses = match($estado['color']) {
                                    'yellow' => 'bg-yellow-500',
                                    'blue' => 'bg-blue-500',
                                    'green' => 'bg-green-500',
                                    'red' => 'bg-red-500',
                                    default => 'bg-gray-500',
                                };
                            @endphp
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-sm font-medium text-gray-700">{{ $estado['nombre'] }}</span>
                                    <span class="text-sm font-bold text-gray-900">{{ $estado['count'] }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="{{ $colorClasses }} h-2 rounded-full transition-all duration-500" style="width: {{ $porcentaje }}%"></div>
                                </div>
                                <span class="text-xs text-gray-500">{{ $porcentaje }}%</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <button
                            onclick="openModal('crear-servicio')"
                            class="w-full px-4 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200 font-medium"
                        >
                            <i class="fas fa-plus mr-2"></i>
                            Nuevo Servicio
                        </button>
                    </div>
                </x-tailwind.card>
            </div>

            {{-- Tabla de servicios recientes --}}
            <div class="lg:col-span-2">
                <x-tailwind.card title="Servicios Recientes">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($servicios->take(10) as $servicio)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <x-tailwind.badge variant="primary">#{{ $servicio->id }}</x-tailwind.badge>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $servicio->cliente->nombre ?? 'N/A' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-700">{{ $servicio->equipo->tipo ?? 'N/A' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $badgeVariant = match($servicio->estado) {
                                                    'Completado' => 'success',
                                                    'En proceso' => 'info',
                                                    'Pendiente' => 'warning',
                                                    'Cancelado' => 'danger',
                                                    default => 'secondary',
                                                };
                                            @endphp
                                            <x-tailwind.badge :variant="$badgeVariant">
                                                {{ $servicio->estado }}
                                            </x-tailwind.badge>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ $servicio->fecha_servicio ? \Carbon\Carbon::parse($servicio->fecha_servicio)->format('d/m/Y') : 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <x-tailwind.dropdown>
                                                <x-slot name="trigger">
                                                    <button class="text-gray-600 hover:text-gray-900">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                </x-slot>

                                                <a href="{{ route('servicios.show', $servicio) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                                    <i class="fas fa-eye mr-2"></i> Ver
                                                </a>
                                                <a href="{{ route('servicios.edit', $servicio) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                                    <i class="fas fa-edit mr-2"></i> Editar
                                                </a>
                                            </x-tailwind.dropdown>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-3"></i>
                                            <p>No hay servicios registrados en este periodo</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($servicios->count() > 10)
                        <div class="mt-4 text-center">
                            <a href="{{ route('servicios.index') }}" class="text-primary-600 hover:text-primary-700 font-medium">
                                Ver todos los servicios →
                            </a>
                        </div>
                    @endif
                </x-tailwind.card>
            </div>
        </div>

{{-- Acciones rápidas --}}
<div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Acciones Rápidas</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <button
                    onclick="openModal('crear-servicio')"
                    class="p-6 bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100 text-left group"
                >
                    <div class="flex items-center space-x-4">
                        <div class="bg-blue-100 p-3 rounded-lg group-hover:bg-blue-200 transition-colors duration-200">
                            <i class="fas fa-plus text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Nuevo Servicio</div>
                            <div class="text-sm text-gray-500">Registrar servicio</div>
                        </div>
                    </div>
                </button>

                <a href="{{ route('clientes.index') }}" class="p-6 bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100 text-left group">
                    <div class="flex items-center space-x-4">
                        <div class="bg-green-100 p-3 rounded-lg group-hover:bg-green-200 transition-colors duration-200">
                            <i class="fas fa-users text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Ver Clientes</div>
                            <div class="text-sm text-gray-500">Gestionar clientes</div>
                        </div>
                    </div>
                </a>

                <a href="{{ route('equipos.index') }}" class="p-6 bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100 text-left group">
                    <div class="flex items-center space-x-4">
                        <div class="bg-purple-100 p-3 rounded-lg group-hover:bg-purple-200 transition-colors duration-200">
                            <i class="fas fa-laptop text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Equipos</div>
                            <div class="text-sm text-gray-500">Administrar equipos</div>
                        </div>
                    </div>
                </a>

                <a href="{{ route('servicios.index') }}" class="p-6 bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 border border-gray-100 text-left group">
                    <div class="flex items-center space-x-4">
                        <div class="bg-orange-100 p-3 rounded-lg group-hover:bg-orange-200 transition-colors duration-200">
                            <i class="fas fa-clipboard-list text-orange-600 text-xl"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">Todos los Servicios</div>
                            <div class="text-sm text-gray-500">Ver listado completo</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

{{-- Modal para crear servicio rápido --}}
<x-tailwind.modal name="crear-servicio" title="Crear Nuevo Servicio" size="lg">
    <form action="{{ route('servicios.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-tailwind.select
                label="Cliente"
                name="cliente_id"
                :options="[]"
                required
            />

            <x-tailwind.select
                label="Equipo"
                name="equipo_id"
                :options="[]"
                required
            />

            <x-tailwind.datepicker
                label="Fecha de Servicio"
                name="fecha_servicio"
                required
            />

            <x-tailwind.select
                label="Estado"
                name="estado"
                :options="[
                    'Pendiente' => 'Pendiente',
                    'En proceso' => 'En Proceso',
                    'Completado' => 'Completado',
                    'Cancelado' => 'Cancelado'
                ]"
                required
            />

            <div class="md:col-span-2">
                <x-tailwind.input
                    label="Descripción del Servicio"
                    name="descripcion"
                    placeholder="Descripción breve del servicio..."
                />
            </div>

            <x-tailwind.input
                label="Costo"
                name="costo"
                type="number"
                step="0.01"
                placeholder="0.00"
            />
        </div>

        <div class="flex justify-end space-x-3 mt-6">
            <x-tailwind.button variant="outline" type="button" onclick="closeModal('crear-servicio')">
                Cancelar
            </x-tailwind.button>
            <x-tailwind.button variant="primary" type="submit">
                <i class="fas fa-save mr-2"></i>
                Guardar Servicio
            </x-tailwind.button>
        </div>
    </form>
</x-tailwind.modal>
@endsection
