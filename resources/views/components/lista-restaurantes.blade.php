@props([
    'restaurantes' => []
])

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">

    @foreach($restaurantes as $restaurante)
        <x-restaurante-card :restaurante="$restaurante" />
    @endforeach

</div>
