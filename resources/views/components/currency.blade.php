@props(['amount', 'showSymbol' => true, 'class' => ''])

@php
    $formatted = number_format((float)$amount, 0, ',', '.');
@endphp

<span class="{{ $class }}">
    @if($showSymbol)
        Rp {{ $formatted }}
    @else
        {{ $formatted }}
    @endif
</span>

