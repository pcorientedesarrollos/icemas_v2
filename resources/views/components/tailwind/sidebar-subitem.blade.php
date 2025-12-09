{{-- Componente SubItem de Sidebar --}}
@props([
    'label' => '',
    'href' => '#',
    'active' => false,
])

<a
    href="{{ $href }}"
    class="block px-4 py-2 rounded-lg text-sm transition-colors duration-200
        {{ $active ? 'bg-primary-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-700' }}"
>
    {{ $label }}
</a>
