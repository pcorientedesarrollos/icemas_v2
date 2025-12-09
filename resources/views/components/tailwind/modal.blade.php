{{-- Componente Modal con Alpine.js --}}
@props([
    'name' => 'modal',
    'title' => '',
    'size' => 'md', // sm, md, lg, xl
])

@php
    $sizeClasses = match($size) {
        'sm' => 'max-w-md',
        'lg' => 'max-w-4xl',
        'xl' => 'max-w-6xl',
        default => 'max-w-2xl',
    };
@endphp

<div
    x-data="{ show: false }"
    x-on:open-modal-{{ $name }}.window="show = true"
    x-on:close-modal-{{ $name }}.window="show = false"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    class="fixed inset-0 z-50 overflow-y-auto"
    style="display: none;"
>
    {{-- Backdrop --}}
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
        @click="show = false"
    ></div>

    {{-- Modal --}}
    <div class="flex min-h-full items-center justify-center p-4">
        <div
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative transform overflow-hidden rounded-lg bg-white shadow-xl transition-all w-full {{ $sizeClasses }}"
            @click.stop
        >
            {{-- Header --}}
            @if($title)
                <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-white">{{ $title }}</h3>
                    <button
                        type="button"
                        @click="show = false"
                        class="text-white hover:text-gray-200 transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            {{-- Body --}}
            <div class="px-6 py-4">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>

{{-- Script auxiliar para abrir/cerrar --}}
<script>
    function openModal(name) {
        window.dispatchEvent(new CustomEvent('open-modal-' + name));
    }

    function closeModal(name) {
        window.dispatchEvent(new CustomEvent('close-modal-' + name));
    }
</script>
