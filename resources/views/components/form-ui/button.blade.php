@props([
    'type' => 'button',
    'variant' => 'primary'
])

@php
$base = "px-2 py-2 rounded-lg text-m font-medium transition focus:outline-none";

$styles = [
    'primary' => "bg-red-700 text-white hover:bg-red-900",
    'secondary' => "bg-gray-200 text-gray-800 hover:bg-gray-300",
    'danger' => "bg-red-600 text-white hover:bg-red-700",
];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $base.' '.$styles[$variant]]) }}>
    {{ $slot }}
</button>
