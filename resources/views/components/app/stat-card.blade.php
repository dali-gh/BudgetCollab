@props(['label', 'value', 'tone' => 'gray'])

@php
    $colors = [
        'green' => 'text-green-600',
        'red' => 'text-red-600',
        'blue' => 'text-blue-950',
        'gray' => 'text-gray-900',
    ];
@endphp

<div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <p class="text-sm font-medium text-gray-600">{{ $label }}</p>
    <p class="mt-2 text-3xl font-bold {{ $colors[$tone] ?? $colors['gray'] }}">{{ $value }}</p>
</div>
