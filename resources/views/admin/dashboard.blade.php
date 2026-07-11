<x-layouts.admin :title="'Dashboard'" :header="'Dashboard'">
    {{-- KPIs --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        @php($laCards = [
            ['label' => 'Total orders', 'value' => $kpis['orders_total']],
            ['label' => 'Orders today', 'value' => $kpis['orders_today']],
            ['label' => 'Revenue (paid)', 'value' => '₹'.number_format($kpis['revenue'], 0)],
            ['label' => 'Rx pending review', 'value' => $kpis['rx_pending'], 'accent' => true],
            ['label' => 'Products', 'value' => $kpis['products']],
            ['label' => 'Low stock', 'value' => $kpis['low_stock']],
        ])
        @foreach ($laCards as $la)
            <div class="rounded-xl border border-gray-100 bg-white p-4">
                <p class="text-xs font-medium text-gray-500">{{ $la['label'] }}</p>
                <p class="mt-1 text-2xl font-bold {{ ($la['accent'] ?? false) && $la['value'] > 0 ? 'text-amber-600' : 'text-gray-900' }}">{{ $la['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- Recent orders --}}
        <div class="rounded-xl border border-gray-100 bg-white">
            <div class="border-b border-gray-100 px-5 py-3 text-sm font-semibold text-gray-900">Recent orders</div>
            <div class="divide-y divide-gray-100">
                @forelse ($recentOrders as $loOrder)
                    <div class="flex items-center justify-between px-5 py-3 text-sm">
                        <div>
                            <p class="font-medium text-gray-900">{{ $loOrder->sOrderNumber }}</p>
                            <p class="text-xs text-gray-500">{{ $loOrder->User?->name }} · {{ $loOrder->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-badge :color="$loOrder->sOrderStatus->Color()">{{ $loOrder->sOrderStatus->Label() }}</x-badge>
                            <x-rupee :amount="$loOrder->dTotal" class="font-semibold text-gray-900" />
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-gray-400">No orders yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Pending prescriptions --}}
        <div class="rounded-xl border border-gray-100 bg-white">
            <div class="border-b border-gray-100 px-5 py-3 text-sm font-semibold text-gray-900">Prescriptions awaiting review</div>
            <div class="divide-y divide-gray-100">
                @forelse ($pendingRx as $loRx)
                    <div class="flex items-center justify-between px-5 py-3 text-sm">
                        <div>
                            <p class="font-medium text-gray-900">{{ $loRx->sPatientName ?: $loRx->User?->name }}</p>
                            <p class="text-xs text-gray-500">Uploaded {{ $loRx->created_at->diffForHumans() }}</p>
                        </div>
                        <x-badge color="amber">Pending</x-badge>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-gray-400">No prescriptions pending. 🎉</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.admin>
