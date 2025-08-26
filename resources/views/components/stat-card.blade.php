@props(['icon', 'color' => 'blue', 'value' => '-', 'label' => ''])

@php
    $colors = [
        'blue' => 'text-blue-600 bg-blue-50',
        'green' => 'text-green-600 bg-green-50',
        'yellow' => 'text-yellow-600 bg-yellow-50',
        'red' => 'text-red-600 bg-red-50',
    ];
@endphp

<div class="bg-white rounded-xl shadow-md p-6 flex items-center gap-4 {{ $colors[$color] }}">
    <div class="p-3 rounded-full bg-opacity-20 {{ $colors[$color] }}">
        <x-dynamic-component :component="'heroicon-o-' . $icon" class="w-6 h-6" />
    </div>
    <div>
        <h2 class="text-xl font-bold text-gray-900">{{ $value }}</h2>
        <p class="text-gray-500 text-sm">{{ $label }}</p>
    </div>
</div>
