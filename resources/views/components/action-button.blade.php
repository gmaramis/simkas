@props([
    'type' => 'button',
    'color' => 'blue',
    'icon' => null,
    'onclick' => null,
    'class' => ''
])

@php
    $colors = [
        'blue' => 'bg-blue-500 hover:bg-blue-600',
        'green' => 'bg-green-500 hover:bg-green-600',
        'red' => 'bg-red-500 hover:bg-red-600',
        'yellow' => 'bg-yellow-500 hover:bg-yellow-600',
        'purple' => 'bg-purple-500 hover:bg-purple-600',
        'gray' => 'bg-gray-500 hover:bg-gray-600',
    ];
    
    $colorClass = $colors[$color] ?? $colors['blue'];
    $buttonClass = "text-white px-4 py-2 rounded-lg transition duration-300 flex items-center {$colorClass} {$class}";
@endphp

<button 
    type="{{ $type }}"
    @if($onclick) onclick="{{ $onclick }}" @endif
    class="{{ $buttonClass }}"
    {{ $attributes }}
>
    @if($icon)
        <i class="fas {{ $icon }} mr-2"></i>
    @endif
    {{ $slot }}
</button>

