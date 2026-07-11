@props(['variant' => 'primary', 'type' => 'button', 'href' => null])

@php
    $laVariants = [
        'primary'   => 'bg-primary-600 text-white hover:bg-primary-700 focus-visible:outline-primary-600',
        'accent'    => 'bg-accent-600 text-white hover:bg-accent-700 focus-visible:outline-accent-600',
        'secondary' => 'bg-white text-primary-700 ring-1 ring-inset ring-primary-200 hover:bg-primary-50 focus-visible:outline-primary-600',
        'ghost'     => 'text-gray-700 hover:bg-gray-100 focus-visible:outline-gray-400',
        'danger'    => 'bg-red-600 text-white hover:bg-red-700 focus-visible:outline-red-600',
    ];
    $lsBase = 'inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 disabled:opacity-50 disabled:pointer-events-none';
    $lsClass = $lsBase . ' ' . ($laVariants[$variant] ?? $laVariants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $lsClass]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $lsClass]) }}>{{ $slot }}</button>
@endif
