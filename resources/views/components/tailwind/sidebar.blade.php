{{-- Componente Sidebar colapsable con Alpine.js --}}
@props([
    'collapsed' => false,
])

<div
    x-data="{
        collapsed: {{ $collapsed ? 'true' : 'false' }},
        activeSubmenu: null,
        toggleSubmenu(menu) {
            this.activeSubmenu = this.activeSubmenu === menu ? null : menu;
        }
    }"
    :class="collapsed ? 'w-20' : 'w-64'"
    class="bg-gradient-to-b from-gray-900 to-gray-800 text-white min-h-screen transition-all duration-300 flex flex-col shadow-xl"
>
    {{-- Header con logo y toggle --}}
    <div class="p-6 border-b border-gray-700">
        <div class="flex items-center justify-between">
            <div x-show="!collapsed" x-transition class="flex items-center space-x-3">
                <div class="bg-primary-500 p-2 rounded-lg">
                    <i class="fas fa-tools text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg">ICEMAS</h1>
                    <p class="text-xs text-gray-400">Servicios</p>
                </div>
            </div>

            <div x-show="collapsed" x-transition class="mx-auto">
                <div class="bg-primary-500 p-2 rounded-lg">
                    <i class="fas fa-tools text-white text-xl"></i>
                </div>
            </div>

            <button
                @click="collapsed = !collapsed"
                class="p-2 hover:bg-gray-700 rounded-lg transition-colors duration-200"
                :class="collapsed && 'hidden'"
            >
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-4 py-6 overflow-y-auto">
        {{ $slot }}
    </nav>

    {{-- Footer con botón expandir (cuando está colapsado) --}}
    <div class="p-4 border-t border-gray-700">
        <button
            x-show="collapsed"
            @click="collapsed = false"
            class="w-full p-2 hover:bg-gray-700 rounded-lg transition-colors duration-200"
        >
            <i class="fas fa-chevron-right"></i>
        </button>

        <div x-show="!collapsed" x-transition class="text-xs text-gray-400 text-center">
            ICEMAS © {{ date('Y') }}
        </div>
    </div>
</div>
