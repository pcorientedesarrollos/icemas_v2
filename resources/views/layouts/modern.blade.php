<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ICEMAS') - Sistema de Servicios</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    {{-- FontAwesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- Tailwind CSS + Alpine.js --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- SweetAlert2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-default/default.min.css">

    @stack('styles')

    <style>
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            font-weight: 300;
        }
    </style>
</head>
<body class="bg-gray-50 antialiased">
    <div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: true, mobileMenuOpen: false }">
        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'w-64' : 'w-20'"
            class="hidden lg:flex flex-col bg-white border-r border-gray-200 transition-all duration-300 shadow-sm"
        >
            {{-- Logo y Toggle --}}
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div x-show="sidebarOpen" x-transition class="flex items-center space-x-3">
                        <div class="bg-gradient-to-br from-orange-400 to-orange-500 p-2.5 rounded-xl shadow-md">
                            <i class="fas fa-tools text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="font-medium text-lg text-gray-800">ICEMAS</h1>
                            <p class="text-xs text-gray-500">Servicios Técnicos</p>
                        </div>
                    </div>

                    <div x-show="!sidebarOpen" x-transition class="mx-auto">
                        <div class="bg-gradient-to-br from-orange-400 to-orange-500 p-2.5 rounded-xl shadow-md">
                            <i class="fas fa-tools text-white text-lg"></i>
                        </div>
                    </div>

                    <button
                        @click="sidebarOpen = !sidebarOpen"
                        class="p-2 hover:bg-gray-100 rounded-lg transition-colors duration-200 text-gray-600"
                        x-show="sidebarOpen"
                    >
                        <i class="fas fa-bars text-sm"></i>
                    </button>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-6 overflow-y-auto">
                {{-- Dashboard --}}
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('/') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-line w-5 text-center"></i>
                    <span x-show="sidebarOpen" x-transition class="text-sm {{ request()->is('/') ? 'font-normal' : 'font-light' }}">Dashboard</span>
                </a>

                {{-- Servicios --}}
                <a href="{{ route('servicios.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('servicios*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-clipboard-list w-5 text-center"></i>
                    <span x-show="sidebarOpen" x-transition class="text-sm {{ request()->is('servicios*') ? 'font-normal' : 'font-light' }}">Servicios</span>
                </a>

                {{-- Clientes --}}
                <a href="{{ route('clientes.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('clientes*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-users w-5 text-center"></i>
                    <span x-show="sidebarOpen" x-transition class="text-sm {{ request()->is('clientes*') ? 'font-normal' : 'font-light' }}">Clientes</span>
                </a>

                {{-- Equipos --}}
                <a href="{{ route('equipos.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('equipos*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-laptop w-5 text-center"></i>
                    <span x-show="sidebarOpen" x-transition class="text-sm {{ request()->is('equipos*') ? 'font-normal' : 'font-light' }}">Equipos</span>
                </a>

                {{-- Técnicos --}}
                <a href="{{ route('tecnicos.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('tecnicos*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-user-cog w-5 text-center"></i>
                    <span x-show="sidebarOpen" x-transition class="text-sm {{ request()->is('tecnicos*') ? 'font-normal' : 'font-light' }}">Técnicos</span>
                </a>

                {{-- Reportes --}}
                <a href="{{ route('reportes.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('reportes*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-bar w-5 text-center"></i>
                    <span x-show="sidebarOpen" x-transition class="text-sm {{ request()->is('reportes*') ? 'font-normal' : 'font-light' }}">Reportes</span>
                </a>

                {{-- Divider --}}
                <div x-show="sidebarOpen" class="my-4 border-t border-gray-200"></div>

                {{-- Configuración --}}
                <div x-data="{ open: false }">
                    <button
                        @click="open = !open"
                        class="w-full flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                               {{ request()->is('tipos*') || request()->is('marcas*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}"
                    >
                        <i class="fas fa-cog w-5 text-center"></i>
                        <span x-show="sidebarOpen" x-transition class="flex-1 text-left text-sm {{ request()->is('tipos*') || request()->is('marcas*') ? 'font-normal' : 'font-light' }}">Configuración</span>
                        <i x-show="sidebarOpen" :class="open ? 'fa-chevron-up' : 'fa-chevron-down'" class="fas text-xs"></i>
                    </button>

                    {{-- Submenu --}}
                    <div x-show="open && sidebarOpen" x-transition class="ml-9 mt-1 space-y-1">
                        <a href="{{ route('tipos-servicio.index') }}"
                           class="block px-4 py-2.5 rounded-lg text-sm transition-colors duration-200
                                  {{ request()->is('tipos-servicio*') ? 'bg-orange-50 text-orange-600 font-normal' : 'text-gray-600 hover:text-gray-700 hover:bg-gray-50 font-light' }}">
                            Tipos de Servicio
                        </a>
                        <a href="{{ route('tipos-equipo.index') }}"
                           class="block px-4 py-2.5 rounded-lg text-sm transition-colors duration-200
                                  {{ request()->is('tipos-equipo*') ? 'bg-orange-50 text-orange-600 font-normal' : 'text-gray-600 hover:text-gray-700 hover:bg-gray-50 font-light' }}">
                            Tipos de Equipo
                        </a>
                        <a href="{{ route('marcas.index') }}"
                           class="block px-4 py-2.5 rounded-lg text-sm transition-colors duration-200
                                  {{ request()->is('marcas*') ? 'bg-orange-50 text-orange-600 font-normal' : 'text-gray-600 hover:text-gray-700 hover:bg-gray-50 font-light' }}">
                            Marcas
                        </a>
                    </div>
                </div>
            </nav>

            {{-- Footer con botón expandir --}}
            <div class="p-4 border-t border-gray-100">
                <button
                    x-show="!sidebarOpen"
                    @click="sidebarOpen = true"
                    class="w-full p-2 hover:bg-gray-100 rounded-lg transition-colors duration-200 text-gray-600"
                >
                    <i class="fas fa-chevron-right"></i>
                </button>

                <div x-show="sidebarOpen" x-transition class="text-xs text-gray-500 text-center font-medium">
                    ICEMAS © {{ date('Y') }}
                </div>
            </div>
        </aside>

        {{-- Mobile Sidebar Overlay --}}
        <div
            x-show="mobileMenuOpen"
            @click="mobileMenuOpen = false"
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-600 bg-opacity-75 lg:hidden z-40"
            style="display: none;"
        ></div>

        {{-- Mobile Sidebar --}}
        <aside
            x-show="mobileMenuOpen"
            @click.away="mobileMenuOpen = false"
            x-transition:enter="transition ease-in-out duration-300 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in-out duration-300 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 flex flex-col w-64 bg-white border-r border-gray-200 lg:hidden z-50"
            style="display: none;"
        >
            {{-- Contenido igual al sidebar desktop --}}
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-gradient-to-br from-orange-400 to-orange-500 p-2.5 rounded-xl shadow-md">
                            <i class="fas fa-tools text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="font-medium text-lg text-gray-800">ICEMAS</h1>
                            <p class="text-xs text-gray-500">Servicios Técnicos</p>
                        </div>
                    </div>
                    <button @click="mobileMenuOpen = false" class="p-2 hover:bg-gray-100 rounded-lg text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <nav class="flex-1 px-3 py-6 overflow-y-auto">
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('/') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-line w-5 text-center"></i>
                    <span class="text-sm {{ request()->is('/') ? 'font-normal' : 'font-light' }}">Dashboard</span>
                </a>
                <a href="{{ route('servicios.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('servicios*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-clipboard-list w-5 text-center"></i>
                    <span class="text-sm {{ request()->is('servicios*') ? 'font-normal' : 'font-light' }}">Servicios</span>
                </a>
                <a href="{{ route('clientes.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('clientes*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-users w-5 text-center"></i>
                    <span class="text-sm {{ request()->is('clientes*') ? 'font-normal' : 'font-light' }}">Clientes</span>
                </a>
                <a href="{{ route('equipos.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('equipos*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-laptop w-5 text-center"></i>
                    <span class="text-sm {{ request()->is('equipos*') ? 'font-normal' : 'font-light' }}">Equipos</span>
                </a>
                <a href="{{ route('tecnicos.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('tecnicos*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-user-cog w-5 text-center"></i>
                    <span class="text-sm {{ request()->is('tecnicos*') ? 'font-normal' : 'font-light' }}">Técnicos</span>
                </a>
                <a href="{{ route('reportes.index') }}"
                   class="flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all duration-200
                          {{ request()->is('reportes*') ? 'bg-orange-500 text-white' : 'text-gray-700 hover:bg-gray-50' }}">
                    <i class="fas fa-chart-bar w-5 text-center"></i>
                    <span class="text-sm {{ request()->is('reportes*') ? 'font-normal' : 'font-light' }}">Reportes</span>
                </a>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col overflow-hidden">
            {{-- Top Navigation Bar --}}
            <header class="bg-white shadow-sm z-10">
                <div class="flex items-center justify-between px-6 py-4">
                    {{-- Mobile Menu Button --}}
                    <button
                        @click="mobileMenuOpen = true"
                        class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200"
                    >
                        <i class="fas fa-bars text-gray-600 text-xl"></i>
                    </button>

                    {{-- Page Title --}}
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold text-gray-800">
                            @yield('page-title', 'Dashboard')
                        </h2>
                        <p class="text-sm text-gray-500 mt-0.5">
                            @yield('page-subtitle', 'Bienvenido al sistema ICEMAS')
                        </p>
                    </div>

                    {{-- User Menu --}}
                    <div x-data="{ userMenuOpen: false }" class="relative">
                        <button
                            @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center space-x-3 px-4 py-2 rounded-xl hover:bg-gray-50 transition-colors duration-200"
                        >
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">Administrador</p>
                            </div>
                            <div class="bg-gradient-to-br from-orange-400 to-orange-500 text-white rounded-full w-10 h-10 flex items-center justify-center font-semibold shadow-md">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div
                            x-show="userMenuOpen"
                            @click.away="userMenuOpen = false"
                            x-transition
                            class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 border border-gray-200"
                            style="display: none;"
                        >
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user mr-2"></i> Mi Perfil
                            </a>
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-cog mr-2"></i> Configuración
                            </a>
                            <div class="border-t border-gray-200 my-2"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Main Content Area --}}
            <main class="flex-1 overflow-y-auto bg-gray-50">
                <div class="container-fluid px-6 py-6">
                    {{-- Flash Messages --}}
                    @if(session('success'))
                        <x-tailwind.alert variant="success" dismissible class="mb-6">
                            {{ session('success') }}
                        </x-tailwind.alert>
                    @endif

                    @if(session('error'))
                        <x-tailwind.alert variant="danger" dismissible class="mb-6">
                            {{ session('error') }}
                        </x-tailwind.alert>
                    @endif

                    @if($errors->any())
                        <x-tailwind.alert variant="danger" dismissible class="mb-6">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </x-tailwind.alert>
                    @endif

                    {{-- Page Content --}}
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    {{-- SweetAlert2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Toast Messages --}}
    <script>
        @if(Session::has('toast_success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                icon: 'success',
                title: '{{ Session::get("toast_success") }}'
            });
        @endif

        @if(Session::has('toast_error'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                icon: 'error',
                title: '{{ Session::get("toast_error") }}'
            });
        @endif

        @if(Session::has('toast_warning'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                icon: 'warning',
                title: '{{ Session::get("toast_warning") }}'
            });
        @endif

        @if(Session::has('toast_info'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                icon: 'info',
                title: '{{ Session::get("toast_info") }}'
            });
        @endif
    </script>

    {{-- Global helper functions for modals --}}
    <script>
        function openModal(name) {
            window.dispatchEvent(new CustomEvent('open-modal', { detail: name }));
        }

        function closeModal(name) {
            window.dispatchEvent(new CustomEvent('close-modal', { detail: name }));
        }
    </script>

    @stack('scripts')
</body>
</html>
