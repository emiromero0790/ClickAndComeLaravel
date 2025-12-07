<div class="relative">
    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
        </svg>
    </span>

    <input
        wire:model.live.debounce.300ms="search"
        class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pl-10 text-lg w-full"
        type="text"
        placeholder="Buscar restaurantes..."
        autocomplete="off"
    >

    @if(strlen($search) >= 2)
        <div class="absolute z-50 mt-1 w-full bg-white shadow-lg rounded-md border border-gray-200 overflow-hidden">
            @if(count($resultados) > 0)
                <ul>
                    @foreach($resultados as $restaurante)
                        <li class="border-b border-gray-100 last:border-0">
                            <a href="{{ route('restaurantes.show', $restaurante->id) }}" class="block px-4 py-3 hover:bg-gray-50 transition ease-in-out duration-150 flex items-center">
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $restaurante->nombre }}</div>
                                    <div class="text-xs text-gray-500">{{ $restaurante->tipo_comida ?? 'Restaurante' }}</div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="px-4 py-3 text-sm text-gray-500">
                    No se encontraron resultados para "{{ $search }}"
                </div>
            @endif
        </div>
    @endif
</div>
