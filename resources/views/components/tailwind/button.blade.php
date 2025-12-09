{{-- Componente Button Moderno con Tailwind --}}
@props([
    'variant' => 'primary', // primary, success, danger, warning, outline
    'type' => 'button',
    'size' => 'md', // sm, md, lg
])

@php
    $classes = match($variant) {
        'success' => 'btn-success-tw',
        'danger' => 'btn-danger-tw',
        'warning' => 'btn-warning-tw',
        'outline' => 'btn-outline-tw',
        default => 'btn-primary-tw',
    };

    $sizeClasses = match($size) {
        'sm' => '!py-1 !px-3 !text-sm',
        'lg' => '!py-3 !px-6 !text-lg',
        default => '',
    };
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge(['class' => $classes . ' ' . $sizeClasses]) }}
>
    {{ $slot }}
</button>
