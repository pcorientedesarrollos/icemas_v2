@props([
    'items' => []
])

<nav class="flex px-6 py-4 bg-white border-b border-gray-200" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-600 transition">
                <i class="fas fa-home mr-2"></i>
                Inicio
            </a>
        </li>
        
        @foreach($items as $index => $item)
            <li>
                <div class="flex items-center">
                    <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                    @if(isset($item['url']) && $index < count($items) - 1)
                        <a href="{{ $item['url'] }}" class="text-sm font-medium text-gray-700 hover:text-primary-600 transition">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="text-sm font-medium text-gray-500">
                            {{ $item['label'] }}
                        </span>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</nav>
