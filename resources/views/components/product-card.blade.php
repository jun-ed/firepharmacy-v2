@props(['product'])

@php $lnDiscount = $product->DiscountPercent(); @endphp

<div class="group flex flex-col overflow-hidden rounded-xl border border-gray-100 bg-white transition hover:border-primary-200 hover:shadow-sm">
    <a href="{{ route('products.show', $product->sSlug) }}" class="block">
        <div class="relative flex aspect-square items-center justify-center bg-gray-50">
            @if ($product->sMainImage)
                <img src="{{ $product->sMainImage }}" alt="{{ $product->sName }}" class="h-full w-full object-cover">
            @else
                <svg class="h-16 w-16 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    <rect x="3" y="3" width="18" height="18" rx="3" opacity=".2"/>
                </svg>
            @endif
            @if ($lnDiscount > 0)
                <span class="absolute left-2 top-2 rounded-md bg-accent-600 px-1.5 py-0.5 text-xs font-semibold text-white">{{ $lnDiscount }}% off</span>
            @endif
        </div>
    </a>

    <div class="flex flex-1 flex-col p-4">
        @if ($product->bRequiresPrescription)
            <div class="mb-2"><x-rx-badge /></div>
        @endif

        <a href="{{ route('products.show', $product->sSlug) }}" class="line-clamp-2 text-sm font-semibold text-gray-900 hover:text-primary-700">
            {{ $product->sName }}
        </a>
        <p class="mt-1 line-clamp-1 text-xs text-gray-500">{{ $product->sPackSize }}</p>

        <div class="mt-3 flex items-end gap-2">
            <x-rupee :amount="$product->dSellingPrice" class="text-base font-bold text-gray-900" />
            @if ($lnDiscount > 0)
                <x-rupee :amount="$product->dMRP" class="text-xs text-gray-400 line-through" />
            @endif
        </div>

        <div class="mt-4">
            @if ($product->nStockQuantity > 0)
                <form method="POST" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="nProductID" value="{{ $product->id }}">
                    <x-button type="submit" variant="primary" class="w-full">Add to cart</x-button>
                </form>
            @else
                <x-button variant="secondary" class="w-full" disabled>Out of stock</x-button>
            @endif
        </div>
    </div>
</div>
