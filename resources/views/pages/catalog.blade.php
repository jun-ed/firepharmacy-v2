<x-layouts.app :title="'Shop — FirePharmacy'">
    <div class="container-page py-8">
        <h1 class="text-2xl font-bold text-gray-900">Shop medicines &amp; health products</h1>

        <div class="mt-6 grid gap-6 lg:grid-cols-[16rem_1fr]">
            {{-- Filters --}}
            <aside class="space-y-6">
                <form action="{{ route('catalog') }}" method="GET" class="space-y-5 rounded-xl border border-gray-100 bg-white p-4">
                    <input type="hidden" name="q" value="{{ $filters['q'] }}">

                    <div>
                        <p class="text-sm font-semibold text-gray-900">Type</p>
                        <div class="mt-2 space-y-1 text-sm">
                            <label class="flex items-center gap-2"><input type="radio" name="rx" value="" @checked($filters['rx'] === null) class="text-primary-600"> All</label>
                            <label class="flex items-center gap-2"><input type="radio" name="rx" value="0" @checked($filters['rx'] === '0') class="text-primary-600"> OTC (no prescription)</label>
                            <label class="flex items-center gap-2"><input type="radio" name="rx" value="1" @checked($filters['rx'] === '1') class="text-primary-600"> Prescription</label>
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-900">Category</p>
                        <select name="category" class="mt-2 w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                            <option value="">All categories</option>
                            @foreach ($categories as $loCategory)
                                <option value="{{ $loCategory->id }}" @selected($filters['category'] === $loCategory->id)>{{ $loCategory->sName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-900">Sort by</p>
                        <select name="sort" class="mt-2 w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                            <option value="popular" @selected($filters['sort'] === 'popular')>Popularity</option>
                            <option value="price_low" @selected($filters['sort'] === 'price_low')>Price: low to high</option>
                            <option value="price_high" @selected($filters['sort'] === 'price_high')>Price: high to low</option>
                        </select>
                    </div>

                    <x-button type="submit" variant="primary" class="w-full">Apply filters</x-button>
                    <a href="{{ route('catalog') }}" class="block text-center text-xs text-gray-500 hover:underline">Clear all</a>
                </form>
            </aside>

            {{-- Results --}}
            <div>
                @if ($filters['q'])
                    <p class="mb-4 text-sm text-gray-600">Results for “<span class="font-medium text-gray-900">{{ $filters['q'] }}</span>” — {{ $products->total() }} found</p>
                @endif

                @if ($products->count())
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        @foreach ($products as $loProduct)
                            <x-product-card :product="$loProduct" />
                        @endforeach
                    </div>
                    <div class="mt-8">{{ $products->links() }}</div>
                @else
                    <div class="rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center">
                        <p class="text-gray-500">No products match your filters.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
