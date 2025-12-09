{{-- Componente Tabs con Alpine.js --}}
@props([
    'tabs' => [], // Array de tabs: ['tab1' => 'Label 1', 'tab2' => 'Label 2']
    'default' => null,
])

@php
    $default = $default ?? array_key_first($tabs);
@endphp

<div x-data="{ activeTab: '{{ $default }}' }">
    {{-- Tab Headers --}}
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            @foreach($tabs as $key => $label)
                <button
                    @click="activeTab = '{{ $key }}'"
                    :class="{
                        'border-primary-600 text-primary-600': activeTab === '{{ $key }}',
                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== '{{ $key }}'
                    }"
                    class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200"
                >
                    {{ $label }}
                </button>
            @endforeach
        </nav>
    </div>

    {{-- Tab Content --}}
    <div class="mt-6">
        {{ $slot }}
    </div>
</div>
