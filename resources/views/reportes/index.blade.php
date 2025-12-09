@extends('layouts.modern')

@section('page-title', 'Reportes')
@section('page-subtitle', 'Generación de reportes del sistema')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Reportes Disponibles</h3>
                    <p class="text-gray-600 mt-1">Selecciona el tipo de reporte que deseas generar</p>
                </div>
                <div class="bg-primary-100 text-primary-600 p-4 rounded-lg">
                    <i class="fas fa-chart-bar text-3xl"></i>
                </div>
            </div>
        </div>

        {{-- Reportes Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Reporte: Servicios por Cliente --}}
            <a href="{{ route('reportes.servicios-por-cliente') }}"
                class="bg-white rounded-lg shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="bg-blue-100 text-blue-600 p-3 rounded-lg group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                            <i class="fas fa-user-chart text-2xl"></i>
                        </div>
                        <i
                            class="fas fa-arrow-right text-gray-400 group-hover:text-primary-600 group-hover:translate-x-1 transition-all duration-300"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Servicios por Cliente</h4>
                    <p class="text-gray-600 text-sm">Genera un reporte PDF con todos los servicios de un cliente específico
                    </p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs font-medium text-primary-600 uppercase tracking-wide">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </span>
                    </div>
                </div>
            </a>

            {{-- Placeholder para futuros reportes --}}
            <div class="bg-white rounded-lg shadow-sm overflow-hidden opacity-50 cursor-not-allowed">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-green-100 text-green-600 p-3 rounded-lg">
                            <i class="fas fa-calendar-alt text-2xl"></i>
                        </div>
                        <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-semibold">
                            Próximamente
                        </span>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Servicios por Fecha</h4>
                    <p class="text-gray-600 text-sm">Reporte de servicios realizados en un rango de fechas</p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm overflow-hidden opacity-50 cursor-not-allowed">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-orange-100 text-orange-600 p-3 rounded-lg">
                            <i class="fas fa-laptop text-2xl"></i>
                        </div>
                        <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-semibold">
                            Próximamente
                        </span>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Servicios por Equipo</h4>
                    <p class="text-gray-600 text-sm">Historial completo de servicios por equipo</p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm overflow-hidden opacity-50 cursor-not-allowed">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-purple-100 text-purple-600 p-3 rounded-lg">
                            <i class="fas fa-user-cog text-2xl"></i>
                        </div>
                        <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-semibold">
                            Próximamente
                        </span>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Servicios por Técnico</h4>
                    <p class="text-gray-600 text-sm">Reporte de productividad por técnico</p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm overflow-hidden opacity-50 cursor-not-allowed">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-red-100 text-red-600 p-3 rounded-lg">
                            <i class="fas fa-chart-pie text-2xl"></i>
                        </div>
                        <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-semibold">
                            Próximamente
                        </span>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Estadísticas Generales</h4>
                    <p class="text-gray-600 text-sm">Dashboard con estadísticas y métricas del sistema</p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">
                            <i class="fas fa-file-excel mr-1"></i> Excel
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm overflow-hidden opacity-50 cursor-not-allowed">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="bg-cyan-100 text-cyan-600 p-3 rounded-lg">
                            <i class="fas fa-building text-2xl"></i>
                        </div>
                        <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-semibold">
                            Próximamente
                        </span>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Servicios por Sucursal</h4>
                    <p class="text-gray-600 text-sm">Reporte consolidado por sucursal del cliente</p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">
                            <i class="fas fa-file-pdf mr-1"></i> PDF
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Información adicional --}}
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-start space-x-3">
                <div class="bg-blue-500 text-white p-2 rounded-lg mt-1">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-blue-900 mb-1">Acerca de los reportes</h4>
                    <p class="text-blue-800 text-sm">
                        Los reportes se generan en formato PDF y pueden descargarse directamente.
                        Asegúrate de seleccionar los filtros adecuados antes de generar el reporte.
                        Los reportes marcados como "Próximamente" estarán disponibles en futuras actualizaciones.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection