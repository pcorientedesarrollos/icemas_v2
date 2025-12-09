{{-- Componente Dropdown con Alpine.js --}}
@props([
    'align' => 'right', // left, right
    'width' => 'w-48',
])

@php
    $alignmentClasses = match($align) {
        'left' => 'left-0',
        default => 'right-0',
    };
@endphp

<div x-data="{ open: false }" @click.away="open = false" class="relative inline-block text-left">
    {{-- Trigger --}}
    <div @click="open = !open">
        {{ $trigger }}
    </div>

    {{-- Dropdown Menu --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute {{ $alignmentClasses }} z-50 mt-2 {{ $width }} origin-top-right rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
        style="display: none;"
    >
        <div class="py-1">
            {{ $slot }}
        </div>
    </div>
</div>
