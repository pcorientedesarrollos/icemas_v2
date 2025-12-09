@extends('layouts.modern')

@section('page-title', 'Usuarios')
@section('page-subtitle', 'Gestión de usuarios del sistema')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">Usuarios</h3>
                    <p class="text-gray-600 mt-1">{{ $users->total() }} usuarios registrados</p>
                </div>
                <a href="{{ route('users.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i> Nuevo Usuario
                </a>
            </div>
        </div>

        {{-- Tabla --}}
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Lista de Usuarios</h3>
            </div>

            <div class="p-6">
                @if($users->isEmpty())
                    <div class="text-center py-12">
                        <div
                            class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 text-gray-400 rounded-full mb-4">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <p class="text-gray-600">No hay usuarios registrados</p>
                        <a href="{{ route('users.create') }}"
                            class="inline-flex items-center mt-4 px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i> Agregar Primer Usuario
                        </a>
                    </div>
                @else
                    {{-- Tabla Desktop --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nombre</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Email</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Fecha de Registro</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($users as $user)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $user->id }}</td>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                            <div class="flex items-center">
                                                <div
                                                    class="bg-gradient-to-br from-primary-400 to-primary-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold text-sm mr-3">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                {{ $user->name }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            <i class="fas fa-envelope text-gray-400 mr-1"></i>
                                            {{ $user->email }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            <i class="fas fa-calendar text-gray-400 mr-1"></i>
                                            {{ $user->created_at ? $user->created_at->format('d/m/Y') : 'N/A' }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('users.edit', $user->id) }}"
                                                    class="text-yellow-600 hover:text-yellow-800 transition-colors" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Cards Mobile --}}
                    <div class="md:hidden space-y-4">
                        @foreach($users as $user)
                            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                                <div class="flex items-center mb-3">
                                    <div
                                        class="bg-gradient-to-br from-primary-400 to-primary-500 text-white rounded-full w-12 h-12 flex items-center justify-center font-bold text-lg mr-3">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 text-lg">{{ $user->name }}</p>
                                        <p class="text-sm text-gray-500">Usuario #{{ $user->id }}</p>
                                    </div>
                                </div>

                                <div class="space-y-2 text-sm mb-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-envelope text-gray-400 w-5"></i>
                                        <span class="text-gray-600">{{ $user->email }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar text-gray-400 w-5"></i>
                                        <span
                                            class="text-gray-600">{{ $user->created_at ? $user->created_at->format('d/m/Y') : 'N/A' }}</span>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-gray-200">
                                    <a href="{{ route('users.edit', $user->id) }}"
                                        class="w-full text-center px-3 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200 transition-colors text-sm inline-block">
                                        <i class="fas fa-edit"></i> Editar Usuario
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Paginación --}}
                    @if($users->hasPages())
                        <div class="mt-6 flex justify-center">
                            {{ $users->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
@endsection