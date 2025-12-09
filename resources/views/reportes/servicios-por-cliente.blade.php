@extends('layouts.modern')

@section('page-title', 'Reportes')
@section('page-subtitle', 'Generar reporte de servicios por cliente')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-8">
            <div class="flex items-center space-x-4">
                <div class="flex items-center justify-center w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl">
                    <i class="fas fa-chart-bar text-white text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">Reporte de Servicios</h2>
                    <p class="text-blue-100 text-sm mt-1">Genera un PDF con los servicios de un cliente específico</p>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="p-8">
            <form action="{{ route('reportes.servicios-por-cliente') }}" method="GET" class="space-y-6">
                <div>
                    <label for="cliente_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user-tie text-blue-600 mr-2"></i>
                        Seleccione un Cliente
                    </label>
                    <select name="cliente_id"
                            id="cliente_id"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            required>
                        <option value="">Seleccione un cliente...</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id_cliente }}" {{ request('cliente_id') == $cliente->id_cliente ? 'selected' : '' }}>
                                {{ $cliente->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-sm text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        El reporte incluirá todos los servicios asociados al cliente
                    </p>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="{{ route('servicios.index') }}"
                       class="inline-flex items-center px-5 py-3 text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all duration-200 font-medium">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Volver
                    </a>
                    <button type="submit"
                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 font-semibold">
                        <i class="fas fa-file-pdf mr-2"></i>
                        Generar Reporte PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Info Card --}}
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-6">
        <div class="flex items-start space-x-3">
            <i class="fas fa-lightbulb text-blue-600 text-xl mt-0.5"></i>
            <div>
                <h3 class="font-semibold text-blue-900 mb-2">¿Qué incluye este reporte?</h3>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li><i class="fas fa-check text-blue-600 mr-2"></i>Información completa del cliente</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i>Lista de todos sus servicios técnicos</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i>Detalles de equipos y sucursales</li>
                    <li><i class="fas fa-check text-blue-600 mr-2"></i>Fechas y estados de servicio</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
