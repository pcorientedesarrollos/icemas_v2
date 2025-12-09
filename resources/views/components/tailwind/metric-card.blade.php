{{-- Componente Metric Card estilo Oaxaca Miel --}}
@props([
    'title' => '',
    'value' => '0',
    'icon' => 'fa-chart-line',
    'color' => 'blue', // blue, green, orange, purple, red, yellow, cyan, pink
    'trend' => null, // 'up', 'down', null
    'trendValue' => null,
])

@php
    $colorClasses = match($color) {
        'green' => ['bg' => 'bg-green-100', 'text' => 'text-green-600', 'border' => 'border-green-200'],
        'orange' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-600', 'border' => 'border-orange-200'],
        'purple' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'border' => 'border-purple-200'],
        'red' => ['bg' => 'bg-red-100', 'text' => 'text-red-600', 'border' => 'border-red-200'],
        'yellow' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-600', 'border' => 'border-yellow-200'],
        'cyan' => ['bg' => 'bg-cyan-100', 'text' => 'text-cyan-600', 'border' => 'border-cyan-200'],
        'pink' => ['bg' => 'bg-pink-100', 'text' => 'text-pink-600', 'border' => 'border-pink-200'],
        default => ['bg' => 'bg-blue-100', 'text' => 'text-blue-600', 'border' => 'border-blue-200'],
    };
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 p-6 border border-gray-100']) }}>
    <div class="flex items-center justify-between">
        <div class="flex-1">
            <p class="text-sm font-medium text-gray-600 mb-1">{{ $title }}</p>
            <h3 class="text-3xl font-bold text-gray-900">{{ $value }}</h3>

            @if($trend)
                <div class="mt-2 flex items-center">
                    @if($trend === 'up')
                        <i class="fas fa-arrow-up text-green-500 text-xs mr-1"></i>
                        <span class="text-xs text-green-600 font-medium">{{ $trendValue }}</span>
                    @else
                        <i class="fas fa-arrow-down text-red-500 text-xs mr-1"></i>
                        <span class="text-xs text-red-600 font-medium">{{ $trendValue }}</span>
                    @endif
                </div>
            @endif
        </div>

        <div class="{{ $colorClasses['bg'] }} p-4 rounded-full">
            <i class="fas {{ $icon }} {{ $colorClasses['text'] }} text-2xl"></i>
        </div>
    </div>
</div>
