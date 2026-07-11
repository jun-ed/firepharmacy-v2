<x-layouts.app :title="'My orders — FirePharmacy'">
    <div class="container-page py-8">
        <h1 class="text-2xl font-bold text-gray-900">My orders</h1>

        @if ($orders->isEmpty())
            <div class="mt-8 rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center">
                <p class="text-gray-500">You haven't placed any orders yet.</p>
                <x-button :href="route('catalog')" variant="primary" class="mt-4">Start shopping</x-button>
            </div>
        @else
            <div class="mt-6 space-y-4">
                @foreach ($orders as $loOrder)
                    <div class="rounded-xl border border-gray-100 bg-white p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $loOrder->sOrderNumber }}</p>
                                <p class="text-xs text-gray-500">{{ $loOrder->created_at->format('d M Y, g:i A') }} · {{ $loOrder->Items->count() }} item(s)</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-badge :color="$loOrder->sOrderStatus->Color()">{{ $loOrder->sOrderStatus->Label() }}</x-badge>
                                <x-rupee :amount="$loOrder->dTotal" class="text-sm font-semibold text-gray-900" />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
</x-layouts.app>
