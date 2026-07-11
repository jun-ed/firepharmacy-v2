<x-layouts.app :title="$product->sName . ' — FirePharmacy'">
    <div class="container-page py-8">
        <nav class="text-xs text-gray-500">
            <a href="{{ route('home') }}" class="hover:underline">Home</a> /
            <a href="{{ route('catalog', ['category' => $product->nCategoryID]) }}" class="hover:underline">{{ $product->Category?->sName }}</a> /
            <span class="text-gray-700">{{ $product->sName }}</span>
        </nav>

        <div class="mt-6 grid gap-8 lg:grid-cols-2">
            {{-- Image --}}
            <div class="flex aspect-square items-center justify-center rounded-2xl border border-gray-100 bg-white">
                @if ($product->sMainImage)
                    <img src="{{ $product->sMainImage }}" alt="{{ $product->sName }}" class="h-full w-full rounded-2xl object-cover">
                @else
                    <svg class="h-24 w-24 text-gray-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M4 15l5-5 4 4 3-3 4 4"/></svg>
                @endif
            </div>

            {{-- Details --}}
            <div>
                @if ($product->bRequiresPrescription)
                    <div class="mb-3"><x-rx-badge /></div>
                @endif
                <h1 class="text-2xl font-bold text-gray-900">{{ $product->sName }}</h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $product->Manufacturer?->sName }} · {{ $product->sPackSize }}
                </p>

                <div class="mt-4 flex items-end gap-3">
                    <x-rupee :amount="$product->dSellingPrice" class="text-3xl font-bold text-gray-900" />
                    @if ($product->DiscountPercent() > 0)
                        <x-rupee :amount="$product->dMRP" class="text-base text-gray-400 line-through" />
                        <span class="rounded-md bg-accent-50 px-2 py-0.5 text-sm font-semibold text-accent-700">{{ $product->DiscountPercent() }}% off</span>
                    @endif
                </div>
                <p class="mt-1 text-xs text-gray-500">Inclusive of all taxes ({{ rtrim(rtrim(number_format((float)$product->dTaxRate,2),'0'),'.') }}% GST)</p>

                <dl class="mt-6 grid grid-cols-2 gap-y-3 rounded-xl border border-gray-100 bg-white p-4 text-sm">
                    <dt class="text-gray-500">Composition</dt><dd class="text-gray-900">{{ $product->sComposition ?: '—' }}</dd>
                    <dt class="text-gray-500">Dosage form</dt><dd class="text-gray-900">{{ $product->sDosageForm ?: '—' }}</dd>
                    <dt class="text-gray-500">Schedule</dt><dd class="text-gray-900">{{ $product->sDrugSchedule?->Label() }}</dd>
                    <dt class="text-gray-500">Availability</dt>
                    <dd>@if ($product->nStockQuantity > 0)<span class="text-green-700">In stock</span>@else<span class="text-red-600">Out of stock</span>@endif</dd>
                </dl>

                @if ($product->bRequiresPrescription)
                    <p class="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-inset ring-amber-200">
                        This medicine requires a valid prescription. You can add it to your cart now and upload your prescription at checkout — our pharmacist will verify it before dispatch.
                    </p>
                @endif

                <div class="mt-6 max-w-xs">
                    @if ($product->nStockQuantity > 0)
                        <form method="POST" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" name="nProductID" value="{{ $product->id }}">
                            <x-button type="submit" variant="primary" class="w-full py-3">Add to cart</x-button>
                        </form>
                    @else
                        <x-button variant="secondary" class="w-full" disabled>Out of stock</x-button>
                    @endif
                </div>

                @if ($product->sDescription)
                    <div class="mt-8">
                        <h2 class="text-sm font-semibold text-gray-900">Description</h2>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $product->sDescription }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if ($related->count())
            <section class="mt-14">
                <h2 class="text-lg font-bold text-gray-900">You may also like</h2>
                <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                    @foreach ($related as $loProduct)
                        <x-product-card :product="$loProduct" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
