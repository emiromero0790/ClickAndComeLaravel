<button
    type="button"
    onclick="window.dispatchEvent(new CustomEvent('open-modal', { detail: {
        nombre: '{{ $restaurante->nombre }}',
        tipo: '{{ $restaurante->tipo_comida }}',
        rango: '{{ $restaurante->rango_precio }}',
        ciudad: '{{ $restaurante->ciudad }}',
        direccion: '{{ $restaurante->direccion ?? 'Dirección no disponible' }}',
        descripcion: '{{ $restaurante->descripcion ?? 'Sin descripción' }}',
        imagen: '{{ asset($restaurante->imagen_url) }}'
    }}))"
    title="Ver detalles"
    aria-label="Ver detalles del restaurante"
    class="p-2 rounded-full bg-white shadow hover:shadow-md transition focus:outline-none"
>
    <svg class="w-5 h-5 text-gray-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
        <circle cx="12" cy="5.5" r="1.5" fill="currentColor"></circle>
        <circle cx="12" cy="12" r="1.5" fill="currentColor"></circle>
        <circle cx="12" cy="18.5" r="1.5" fill="currentColor"></circle>
    </svg>
</button>
