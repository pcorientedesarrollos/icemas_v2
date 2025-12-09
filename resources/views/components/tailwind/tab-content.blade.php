{{-- Contenido de un Tab --}}
@props(['name'])

<div x-show="activeTab === '{{ $name }}'" style="display: none;">
    {{ $slot }}
</div>
