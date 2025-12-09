@props([
    'variant' => 'inline', // inline, overlay, button
    'size' => 'md' // sm, md, lg
])

@php
    $sizeClasses = [
        'sm' => 'w-4 h-4',
        'md' => 'w-8 h-8',
        'lg' => 'w-12 h-12'
    ];
    $spinnerSize = $sizeClasses[$size] ?? $sizeClasses['md'];
@endphp

@if($variant === 'overlay')
    <!-- Full Screen Overlay Spinner -->
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 shadow-xl">
            <div class="flex flex-col items-center space-y-4">
                <div class="animate-spin rounded-full {{ $spinnerSize }} border-4 border-primary-200 border-t-primary-600"></div>
                <p class="text-gray-700 font-medium">Cargando...</p>
            </div>
        </div>
    </div>
@elseif($variant === 'button')
    <!-- Button Spinner -->
    <div class="animate-spin rounded-full {{ $spinnerSize }} border-2 border-white/30 border-t-white"></div>
@else
    <!-- Inline Spinner -->
    <div class="flex items-center justify-center py-8">
        <div class="animate-spin rounded-full {{ $spinnerSize }} border-4 border-primary-200 border-t-primary-600"></div>
    </div>
@endif
