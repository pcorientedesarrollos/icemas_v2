{{-- Componente Alert estático (solo Tailwind) - sin funcionalidad de cerrar --}}
@props([
    'variant' => 'info',
])

@php
    $config = match($variant) {
        'success' => [
            'bg' => 'bg-green-50',
            'border' => 'border-green-200',
            'text' => 'text-green-800',
            'icon' => 'fas fa-check-circle',
            'iconColor' => 'text-green-500',
        ],
        'danger' => [
            'bg' => 'bg-red-50',
            'border' => 'border-red-200',
            'text' => 'text-red-800',
            'icon' => 'fas fa-exclamation-circle',
            'iconColor' => 'text-red-500',
        ],
        'warning' => [
            'bg' => 'bg-yellow-50',
            'border' => 'border-yellow-200',
            'text' => 'text-yellow-800',
            'icon' => 'fas fa-exclamation-triangle',
            'iconColor' => 'text-yellow-500',
        ],
        default => [
            'bg' => 'bg-blue-50',
            'border' => 'border-blue-200',
            'text' => 'text-blue-800',
            'icon' => 'fas fa-info-circle',
            'iconColor' => 'text-blue-500',
        ],
    };
@endphp

<div class="{{ $config['bg'] }} {{ $config['border'] }} border-l-4 p-4 rounded-r-lg">
    <div class="flex items-center">
        <i class="{{ $config['icon'] }} {{ $config['iconColor'] }} mr-3"></i>
        <div class="{{ $config['text'] }} flex-1">
            {{ $slot }}
        </div>
    </div>
</div>
