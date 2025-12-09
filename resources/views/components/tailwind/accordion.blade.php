{{-- Componente Accordion con Alpine.js --}}
@props([
    'title' => '',
    'open' => false,
])

<div x-data="{ open: {{ $open ? 'true' : 'false' }} }" class="border border-gray-200 rounded-lg mb-2">
    {{-- Header --}}
    <button
        @click="open = !open"
        class="w-full px-6 py-4 flex justify-between items-center hover:bg-gray-50 transition-colors duration-200"
    >
        <span class="text-lg font-semibold text-gray-900">{{ $title }}</span>
        <svg
            :class="{ 'rotate-180': open }"
            class="w-5 h-5 text-gray-500 transition-transform duration-200"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    {{-- Content --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 max-h-0"
        x-transition:enter-end="opacity-100 max-h-screen"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 max-h-screen"
        x-transition:leave-end="opacity-0 max-h-0"
        class="px-6 pb-4"
        style="display: none;"
    >
        {{ $slot }}
    </div>
</div>
