{{-- Componente Badge Moderno con Tailwind --}}
@props([
    'variant' => 'primary', // primary, success, danger, warning
])

@php
    $classes = match($variant) {
        'success' => 'badge-success-tw',
        'danger' => 'badge-danger-tw',
        'warning' => 'badge-warning-tw',
        default => 'badge-primary-tw',
    };
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
