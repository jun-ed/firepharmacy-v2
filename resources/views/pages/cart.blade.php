<x-layouts.app :title="'Your cart — FirePharmacy'">
    <div class="container-page py-8">
        <h1 class="text-2xl font-bold text-gray-900">Your cart</h1>

        @if ($items->isEmpty())
            <div class="mt-8 rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center">
                <p class="text-gray-500">Your cart is empty.</p>
                <x-button :href="route('catalog')" variant="primary" class="mt-4">Browse products</x-button>
            </div>
        @else
            <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_20rem]">
                {{-- Line items --}}
                <div class="divide-y divide-gray-100 rounded-xl border border-gray-100 bg-white">
                    @foreach ($items as $loItem)
                        @php($loProduct = $loItem->Product)
                        <div class="flex gap-4 p-4">
                            <div class="flex h-20 w-20 flex-none items-center justify-center rounded-lg bg-gray-50">
                                <svg class="h-8 w-8 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
                            </div>
                            <div class="flex flex-1 flex-col">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <a href="{{ route('products.show', $loProduct->sSlug) }}" class="text-sm font-semibold text-gray-900 hover:text-primary-700">{{ $loProduct->sName }}</a>
                                        <p class="text-xs text-gray-500">{{ $loProduct->sPackSize }}</p>
                                        @if ($loProduct->bRequiresPrescription)<div class="mt-1"><x-rx-badge /></div>@endif
                                    </div>
                                    <x-rupee :amount="$loItem->LineTotal()" class="text-sm font-semibold text-gray-900" />
                                </div>
                                <div class="mt-3 flex items-center gap-3">
                                    <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-2">
                                        @csrf
                                        <input type="hidden" name="nProductID" value="{{ $loProduct->id }}">
                                        <input type="number" name="nQuantity" value="{{ $loItem->nQuantity }}" min="0" max="99"
                                               class="w-20 rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                                        <button class="text-xs font-medium text-primary-700 hover:underline">Update</button>
                                    </form>
                                    <form method="POST" action="{{ route('cart.remove') }}">
                                        @csrf
                                        <input type="hidden" name="nProductID" value="{{ $loProduct->id }}">
                                        <button class="text-xs font-medium text-red-600 hover:underline">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Summary --}}
                <aside class="h-fit rounded-xl border border-gray-100 bg-white p-5">
                    <h2 class="text-sm font-semibold text-gray-900">Order summary</h2>
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd class="font-medium text-gray-900"><x-rupee :amount="$subtotal" /></dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Delivery</dt><dd class="text-gray-500">Calculated at checkout</dd></div>
                    </dl>
                    @if ($requiresRx)
                        <p class="mt-4 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-800 ring-1 ring-inset ring-amber-200">
                            Your cart contains prescription items. You'll upload a prescription at checkout for pharmacist review.
                        </p>
                    @endif
                    <div class="mt-5">
                        @if (Route::has('checkout'))
                            <x-button href="{{ route('checkout') }}" variant="primary" class="w-full py-3">Proceed to checkout</x-button>
                        @else
                            <x-button variant="primary" class="w-full py-3" disabled>Checkout (coming soon)</x-button>
                        @endif
                    </div>
                    <a href="{{ route('catalog') }}" class="mt-3 block text-center text-xs text-gray-500 hover:underline">Continue shopping</a>
                </aside>
            </div>
        @endif
    </div>
</x-layouts.app>
