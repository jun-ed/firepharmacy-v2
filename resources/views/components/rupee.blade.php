@props(['amount' => 0])

<span {{ $attributes }}>₹{{ number_format((float) $amount, 2) }}</span>
