@props(['restaurante'])

<div class="bg-white rounded-lg shadow-md overflow-hidden group">

    <div class="relative h-48 bg-cover bg-center" style="background-image: url('{{ asset($restaurante->imagen_url) }}')">

        <x-boton-like :restaurante="$restaurante" />


    </div>

    <div class="p-4">
        <h3 class="text-lg font-bold text-gray-900 truncate">{{ $restaurante->nombre }}</h3>

        <div class="flex items-center mt-1 space-x-2 text-sm text-gray-600">
            <span>{{ $restaurante->tipo_comida }}</span>
            <span>·</span>
            <span>{{ $restaurante->rango_precio }}</span>
            <span>·</span>
            <span>{{ $restaurante->ciudad }}</span>
        </div>

        <x-horarios :horarios="['11:00 AM', '11:15 AM']" color="blue" />
    </div>
</div>
