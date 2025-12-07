@props([
    'titulo',
    'href' => null, // Opcional para el enlace "Ver Todo"
    'icono' => false // Opcional para mostrar el icono de la luna
])

<div class="flex items-center justify-between mb-4 mt-8">
    <div class="flex items-center space-x-2">

        @if($icono)
            <svg class="w-6 h-6 text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
            </svg>
        @endif

        <h2 class="text-2xl font-bold text-gray-900">{{ $titulo }}</h2>
    </div>

    @if($href)
    <a href="{{ $href }}" class="text-sm font-medium text-gray-800 hover:text-black">
        Ver Todo &rarr;
    </a>
    @endif
</div>
