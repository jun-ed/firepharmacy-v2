@props(['color' => 'gray'])

@php
    $laColors = [
        'gray'   => 'bg-gray-100 text-gray-700 ring-gray-200',
        'blue'   => 'bg-primary-50 text-primary-700 ring-primary-200',
        'teal'   => 'bg-accent-50 text-accent-700 ring-accent-200',
        'green'  => 'bg-green-50 text-green-700 ring-green-200',
        'amber'  => 'bg-amber-50 text-amber-700 ring-amber-200',
        'red'    => 'bg-red-50 text-red-700 ring-red-200',
    ];
    $lsClass = $laColors[$color] ?? $laColors['gray'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset $lsClass"]) }}>
    {{ $slot }}
</span>
