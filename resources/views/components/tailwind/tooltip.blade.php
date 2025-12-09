{{-- Componente Tooltip con Alpine.js --}}
@props([
    'text' => '',
    'position' => 'top', // top, bottom, left, right
])

@php
    $positionClasses = match($position) {
        'bottom' => 'top-full left-1/2 -translate-x-1/2 mt-2',
        'left' => 'right-full top-1/2 -translate-y-1/2 mr-2',
        'right' => 'left-full top-1/2 -translate-y-1/2 ml-2',
        default => 'bottom-full left-1/2 -translate-x-1/2 mb-2', // top
    };
@endphp

<div x-data="{ show: false }" class="relative inline-block">
    <div @mouseenter="show = true" @mouseleave="show = false">
        {{ $slot }}
    </div>

    <div
        x-show="show"
        x-transition
        class="absolute {{ $positionClasses }} z-50 px-3 py-2 text-sm text-white bg-gray-900 rounded-lg shadow-lg whitespace-nowrap"
        style="display: none;"
    >
        {{ $text }}
    </div>
</div>
