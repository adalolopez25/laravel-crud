@props([
    'color' => 'blue',
    'size' => 'md',
])

@php
    // diccionario de tamaños
    $sizes = [
        'sm' => 'px-2 py-1 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-lg',
    ];

    $colors = [
        'blue' => 'bg-blue-400 hover:bg-blue-600 cursor-pointer transition-all duration-300',
        'red' => 'bg-red-400 hover:bg-red-600 cursor-pointer transition-all duration-300'
    ];

    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $colorClass = $colors[$color] ?? $colors['blue']
@endphp

<button
    {{ $attributes->merge([
        'type' => 'submit',
        'class' => " $sizeClass $colorClass font-semibold transition-all  px-4 py-2 rounded text-white bg-$color-500 hover:bg-$color-600",
    ]) }}>
    {{ $slot }}
</button>

