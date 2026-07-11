<x-layouts.app :title="'My prescriptions — FirePharmacy'">
    <div class="container-page py-8">
        <h1 class="text-2xl font-bold text-gray-900">My prescriptions</h1>

        @if ($prescriptions->isEmpty())
            <div class="mt-8 rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center">
                <p class="text-gray-500">No prescriptions uploaded yet. You'll upload one at checkout when buying prescription medicines.</p>
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-xl border border-gray-100 bg-white">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Uploaded</th>
                            <th class="px-4 py-3">Patient</th>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($prescriptions as $loRx)
                            <tr>
                                <td class="px-4 py-3 text-gray-700">{{ $loRx->created_at->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $loRx->sPatientName ?: '—' }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $loRx->Order?->sOrderNumber ?: '—' }}</td>
                                <td class="px-4 py-3"><x-badge :color="$loRx->sStatus->Color()">{{ $loRx->sStatus->Label() }}</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $prescriptions->links() }}</div>
        @endif
    </div>
</x-layouts.app>
