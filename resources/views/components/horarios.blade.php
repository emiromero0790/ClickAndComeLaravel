@props([
    'horarios' => [],
    'color' => 'blue' 
])

@php
    $colorClasses = [
        'blue' => 'bg-blue-600 hover:bg-blue-700 text-white',
        'red' => 'bg-red-600 hover:bg-red-700 text-white',
    ][$color] ?? 'bg-gray-600 hover:bg-gray-700 text-white';
@endphp

<div class="flex flex-wrap gap-2 mt-4">
    @foreach($horarios as $hora)
    <a href="#" class="px-4 py-2 text-xs font-bold rounded-md transition {{ $colorClasses }}">
        {{ $hora }}
    </a>
    @endforeach
</div>
