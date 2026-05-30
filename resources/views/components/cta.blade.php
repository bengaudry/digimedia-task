@props(['variant' => 'primary', 'href' => null])

@php
$styles = [
    'primary' => 'bg-gradient-to-b from-blue-600 to-blue-700 text-white',
    'secondary' => 'bg-blue-200 text-blue-900',
    'danger' => 'bg-gradient-to-b from-red-600 to-red-700 text-white',
];

$variantClass = $styles[$variant] ?? $styles['primary'];
@endphp

@if($href)
    <a {{ $attributes->merge(['href' => $href, 'class' => "select-none inline-block px-4 py-2 rounded-lg hover:opacity-80 transition-opacity $variantClass"]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => "select-none px-4 py-2 rounded-lg hover:opacity-80 transition-opacity $variantClass"]) }}>
        {{ $slot }}
    </button>
@endif
