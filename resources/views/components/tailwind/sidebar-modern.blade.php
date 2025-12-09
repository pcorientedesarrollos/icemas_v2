@props([
    'collapsed' => false
])

<aside 
    class="bg-gradient-to-b from-gray-900 to-gray-800 text-white h-screen sticky top-0 transition-all duration-300 shadow-xl z-30"
    x-data="{ 
        collapsed: {{ $collapsed ? 'true' : 'false' }},
        activeMenu: null,
        init() {
            // Restaurar estado del localStorage
            if (localStorage.getItem('sidebarCollapsed')) {
                this.collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            }
        },
        toggleCollapse() {
            this.collapsed = !this.collapsed;
            localStorage.setItem('sidebarCollapsed', this.collapsed);
        },
        toggleMenu(menu) {
            this.activeMenu = this.activeMenu === menu ? null : menu;
        }
    }"
    :class="collapsed ? 'w-20' : 'w-64'"
>
    <!-- Header -->
    <div class="flex items-center justify-between p-4 border-b border-gray-700">
        <div class="flex items-center space-x-3" x-show="!collapsed">
            <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-tools text-xl"></i>
            </div>
            <div>
                <h1 class="font-bold text-lg">ICEMAS</h1>
                <p class="text-xs text-gray-400">Servicios</p>
            </div>
        </div>
        <div x-show="collapsed" class="mx-auto">
            <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-tools text-xl"></i>
            </div>
        </div>
        <button 
            @click="toggleCollapse()"
            class="p-2 rounded-lg hover:bg-gray-700 transition"
            :class="collapsed && 'hidden'"
        >
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4 px-2">
        <!-- Dashboard -->
        <a 
            href="{{ route('home') }}" 
            class="flex items-center px-3 py-3 mb-1 rounded-lg transition group {{ request()->is('/') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
        >
            <i class="fas fa-home text-lg w-6"></i>
            <span class="ml-3" x-show="!collapsed">Dashboard</span>
        </a>

        <!-- Divider -->
        <div class="my-4 border-t border-gray-700" x-show="!collapsed"></div>
        <div class="px-3 mb-2 text-xs font-semibold text-gray-500 uppercase" x-show="!collapsed">Gestión</div>

        <!-- Servicios -->
        <div>
            <a 
                href="{{ route('servicios.index') }}" 
                class="flex items-center justify-between px-3 py-3 mb-1 rounded-lg transition {{ request()->is('servicios*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
            >
                <div class="flex items-center">
                    <i class="fas fa-clipboard-list text-lg w-6"></i>
                    <span class="ml-3" x-show="!collapsed">Servicios</span>
                </div>
                <span class="px-2 py-1 text-xs bg-orange-500 rounded-full" x-show="!collapsed">5</span>
            </a>
        </div>

        <!-- Clientes -->
        <a 
            href="{{ route('clientes.index') }}" 
            class="flex items-center px-3 py-3 mb-1 rounded-lg transition {{ request()->is('clientes*') || request()->is('sucursales*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
        >
            <i class="fas fa-users text-lg w-6"></i>
            <span class="ml-3" x-show="!collapsed">Clientes</span>
        </a>

        <!-- Equipos -->
        <a 
            href="{{ route('equipos.index') }}" 
            class="flex items-center px-3 py-3 mb-1 rounded-lg transition {{ request()->is('equipos*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
        >
            <i class="fas fa-laptop text-lg w-6"></i>
            <span class="ml-3" x-show="!collapsed">Equipos</span>
        </a>

        <!-- Técnicos -->
        <a 
            href="{{ route('tecnicos.index') }}" 
            class="flex items-center px-3 py-3 mb-1 rounded-lg transition {{ request()->is('tecnicos*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
        >
            <i class="fas fa-user-cog text-lg w-6"></i>
            <span class="ml-3" x-show="!collapsed">Técnicos</span>
        </a>

        <!-- Divider -->
        <div class="my-4 border-t border-gray-700" x-show="!collapsed"></div>
        <div class="px-3 mb-2 text-xs font-semibold text-gray-500 uppercase" x-show="!collapsed">Catálogos</div>

        <!-- Catálogos Menu -->
        <div x-data="{ open: false }">
            <button 
                @click="open = !open"
                class="w-full flex items-center justify-between px-3 py-3 mb-1 rounded-lg transition text-gray-300 hover:bg-gray-700 hover:text-white"
                x-show="!collapsed"
            >
                <div class="flex items-center">
                    <i class="fas fa-folder text-lg w-6"></i>
                    <span class="ml-3">Catálogos</span>
                </div>
                <i class="fas fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
            </button>

            <!-- Submenu -->
            <div x-show="open && !collapsed" x-collapse class="ml-6 space-y-1">
                <a href="{{ route('tipos-equipo.index') }}" class="flex items-center px-3 py-2 rounded-lg text-sm text-gray-400 hover:bg-gray-700 hover:text-white transition">
                    <i class="fas fa-tag w-5"></i>
                    <span class="ml-2">Tipos de Equipo</span>
                </a>
                <a href="{{ route('marcas.index') }}" class="flex items-center px-3 py-2 rounded-lg text-sm text-gray-400 hover:bg-gray-700 hover:text-white transition">
                    <i class="fas fa-copyright w-5"></i>
                    <span class="ml-2">Marcas</span>
                </a>
                <a href="{{ route('tipos-servicio.index') }}" class="flex items-center px-3 py-2 rounded-lg text-sm text-gray-400 hover:bg-gray-700 hover:text-white transition">
                    <i class="fas fa-list w-5"></i>
                    <span class="ml-2">Tipos de Servicio</span>
                </a>
            </div>
        </div>

        <!-- Divider -->
        <div class="my-4 border-t border-gray-700" x-show="!collapsed"></div>

        <!-- Reportes -->
        <a 
            href="{{ route('reportes.index') }}" 
            class="flex items-center px-3 py-3 mb-1 rounded-lg transition {{ request()->is('reportes*') ? 'bg-primary-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
        >
            <i class="fas fa-chart-bar text-lg w-6"></i>
            <span class="ml-3" x-show="!collapsed">Reportes</span>
        </a>

        <!-- Configuración -->
        <div x-data="{ open: false }">
            <button 
                @click="open = !open"
                class="w-full flex items-center justify-between px-3 py-3 mb-1 rounded-lg transition text-gray-300 hover:bg-gray-700 hover:text-white"
                x-show="!collapsed"
            >
                <div class="flex items-center">
                    <i class="fas fa-cog text-lg w-6"></i>
                    <span class="ml-3">Configuración</span>
                </div>
                <i class="fas fa-chevron-down text-xs transition-transform" :class="{ 'rotate-180': open }"></i>
            </button>

            <!-- Submenu -->
            <div x-show="open && !collapsed" x-collapse class="ml-6 space-y-1">
                <a href="{{ route('users.index') }}" class="flex items-center px-3 py-2 rounded-lg text-sm text-gray-400 hover:bg-gray-700 hover:text-white transition">
                    <i class="fas fa-users-cog w-5"></i>
                    <span class="ml-2">Usuarios</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Collapse Button (when collapsed) -->
    <div class="p-4 border-t border-gray-700" x-show="collapsed">
        <button 
            @click="toggleCollapse()"
            class="w-full p-2 rounded-lg hover:bg-gray-700 transition"
        >
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</aside>
