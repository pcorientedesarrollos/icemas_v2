{{-- Componente Item de Sidebar --}}
@props([
    'icon' => 'fa-circle',
    'label' => '',
    'href' => '#',
    'active' => false,
    'badge' => null,
    'hasSubmenu' => false,
    'submenuId' => null,
])

<div>
    @if($hasSubmenu)
        {{-- Item con submenu --}}
        <button
            @click="toggleSubmenu('{{ $submenuId }}')"
            class="w-full flex items-center justify-between px-4 py-3 rounded-lg transition-all duration-200 group
                {{ $active ? 'bg-primary-600 text-white' : 'hover:bg-gray-700 text-gray-300' }}"
        >
            <div class="flex items-center space-x-3">
                <i class="fas {{ $icon }} w-5 text-center"></i>
                <span x-show="!$parent.collapsed" x-transition class="font-medium">{{ $label }}</span>
            </div>
            <i x-show="!$parent.collapsed" :class="activeSubmenu === '{{ $submenuId }}' ? 'fa-chevron-up' : 'fa-chevron-down'" class="fas text-xs"></i>
        </button>

        {{-- Submenu --}}
        <div
            x-show="activeSubmenu === '{{ $submenuId }}' && !$parent.collapsed"
            x-transition
            class="ml-8 mt-2 space-y-1"
        >
            {{ $slot }}
        </div>
    @else
        {{-- Item simple --}}
        <a
            href="{{ $href }}"
            class="flex items-center justify-between px-4 py-3 rounded-lg transition-all duration-200 group
                {{ $active ? 'bg-primary-600 text-white' : 'hover:bg-gray-700 text-gray-300' }}"
        >
            <div class="flex items-center space-x-3">
                <i class="fas {{ $icon }} w-5 text-center"></i>
                <span x-show="!$parent.collapsed" x-transition class="font-medium">{{ $label }}</span>
            </div>

            @if($badge)
                <span x-show="!$parent.collapsed" x-transition class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                    {{ $badge }}
                </span>
            @endif
        </a>
    @endif
</div>
