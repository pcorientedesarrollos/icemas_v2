{{-- Componente Card Moderno con Tailwind --}}
@props([
    'title' => null,
    'headerClass' => '',
    'bodyClass' => '',
])

<div {{ $attributes->merge(['class' => 'card-tw']) }}>
    @if($title)
        <div class="card-header-tw {{ $headerClass }}">
            {{ $title }}
        </div>
    @endif

    <div class="card-body-tw {{ $bodyClass }}">
        {{ $slot }}
    </div>
</div>
