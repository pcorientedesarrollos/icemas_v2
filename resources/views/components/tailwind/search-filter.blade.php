@props([
    'placeholder' => 'Buscar...',
    'filters' => []
])

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6" x-data="{ showFilters: false }">
    <div class="flex flex-col md:flex-row gap-4">
        <!-- Search Input -->
        <div class="flex-1">
            <div class="relative">
                <input 
                    type="text" 
                    placeholder="{{ $placeholder }}"
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition"
                    x-model="search"
                >
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
        </div>

        <!-- Filter Toggle Button -->
        @if(count($filters) > 0)
            <button 
                @click="showFilters = !showFilters"
                class="inline-flex items-center px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition"
            >
                <i class="fas fa-filter mr-2"></i>
                Filtros
                <i class="fas fa-chevron-down ml-2 text-xs" :class="{ 'rotate-180': showFilters }"></i>
            </button>
        @endif

        <!-- Search Button -->
        <button class="inline-flex items-center px-6 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition font-medium">
            <i class="fas fa-search mr-2"></i>
            Buscar
        </button>
    </div>

    <!-- Filters Panel -->
    @if(count($filters) > 0)
        <div 
            x-show="showFilters"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="mt-4 pt-4 border-t border-gray-200"
            style="display: none;"
        >
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{ $slot }}
            </div>

            <!-- Clear Filters Button -->
            <div class="mt-4 flex justify-end">
                <button class="text-sm text-gray-600 hover:text-gray-900 transition">
                    <i class="fas fa-times-circle mr-1"></i>
                    Limpiar filtros
                </button>
            </div>
        </div>
    @endif
</div>
