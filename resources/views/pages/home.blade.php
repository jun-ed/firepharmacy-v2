<x-layouts.app :title="'FirePharmacy'">
    {{-- Hero --}}
    <section class="bg-gradient-to-br from-primary-700 to-primary-900 text-white">
        <div class="container-page grid gap-8 py-14 lg:grid-cols-2 lg:items-center lg:py-20">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium ring-1 ring-inset ring-white/20">
                    Licensed online pharmacy
                </span>
                <h1 class="mt-4 text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl">
                    Genuine medicines, delivered to your door
                </h1>
                <p class="mt-4 max-w-lg text-primary-100">
                    Order prescription and over-the-counter medicines from a licensed pharmacy.
                    Upload your prescription and our pharmacists take care of the rest.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button :href="route('catalog')" variant="accent" class="px-6 py-3">Shop medicines</x-button>
                    <x-button :href="route('catalog', ['rx' => 1])" variant="secondary" class="bg-white/10 text-white ring-white/30 hover:bg-white/20 px-6 py-3">Upload prescription</x-button>
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="rounded-2xl bg-white/10 p-6 ring-1 ring-white/20 backdrop-blur">
                    <x-trust-badges compact />
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="container-page py-12">
        <div class="flex items-end justify-between">
            <h2 class="text-xl font-bold text-gray-900">Shop by category</h2>
            <a href="{{ route('catalog') }}" class="text-sm font-medium text-primary-700 hover:underline">View all</a>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($categories as $loCategory)
                <a href="{{ route('catalog', ['category' => $loCategory->id]) }}"
                   class="flex items-center gap-3 rounded-xl border border-gray-100 bg-white p-4 transition hover:border-primary-200 hover:shadow-sm">
                    <span class="inline-flex h-10 w-10 flex-none items-center justify-center rounded-lg bg-primary-50 text-primary-600 font-semibold">
                        {{ Str::substr($loCategory->sName, 0, 1) }}
                    </span>
                    <span class="text-sm font-medium text-gray-800">{{ $loCategory->sName }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Featured --}}
    <section class="container-page pb-12">
        <h2 class="text-xl font-bold text-gray-900">Popular right now</h2>
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($featured as $loProduct)
                <x-product-card :product="$loProduct" />
            @endforeach
        </div>
    </section>
</x-layouts.app>
