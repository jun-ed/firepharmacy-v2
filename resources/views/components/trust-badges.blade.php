@props(['compact' => false])

@php
    $laBadges = [
        ['title' => 'Licensed Pharmacy', 'desc' => 'Dispensed by registered pharmacists'],
        ['title' => '100% Genuine', 'desc' => 'Sourced from authorised distributors'],
        ['title' => 'Secure Payments', 'desc' => 'Encrypted checkout via Razorpay'],
        ['title' => 'Doorstep Delivery', 'desc' => 'Fast delivery across serviceable pincodes'],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'grid gap-4 ' . ($compact ? 'grid-cols-2 md:grid-cols-4' : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4')]) }}>
    @foreach ($laBadges as $la)
        <div class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-4">
            <span class="mt-0.5 inline-flex h-9 w-9 flex-none items-center justify-center rounded-lg bg-accent-50 text-accent-600">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 1.5l6.5 2.5v5c0 4.1-2.8 7.6-6.5 8.5C6.3 16.6 3.5 13.1 3.5 9V4L10 1.5zm3.2 6.1a1 1 0 00-1.4-1.4L9 8.99 8.2 8.2a1 1 0 10-1.4 1.4l1.5 1.5c.4.4 1 .4 1.4 0l3.5-3.5z" clip-rule="evenodd"/>
                </svg>
            </span>
            <div>
                <p class="text-sm font-semibold text-gray-900">{{ $la['title'] }}</p>
                @unless ($compact)
                    <p class="mt-0.5 text-xs text-gray-500">{{ $la['desc'] }}</p>
                @endunless
            </div>
        </div>
    @endforeach
</div>
