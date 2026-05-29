@props([
    'href' => '#',
    'variant' => 'primary'
])

@php
$base = "inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium transition focus:outline-none";

$styles = [
    'primary' => "bg-red-700 text-white hover:bg-red-900",
    'secondary' => "bg-gray-500 text-gray-800 hover:bg-gray-300",
    'danger' => "bg-red-600 text-white hover:bg-red-700",
];
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => $base.' '.$styles[$variant]
    ]) }}
>
    {{ $slot }}
</a>
