<x-layouts.app :title="'Contact us — FirePharmacy'">
    <div class="container-page max-w-2xl py-10">
        <h1 class="text-2xl font-bold text-gray-900">Contact us</h1>
        <p class="mt-2 text-sm text-gray-600">Questions about an order or a medicine? Send us a message and our team will respond.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-4 rounded-xl border border-gray-100 bg-white p-6">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input name="sName" value="{{ old('sName') }}" required class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input name="sEmail" type="email" value="{{ old('sEmail') }}" required class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone <span class="text-gray-400">(optional)</span></label>
                    <input name="sPhone" value="{{ old('sPhone') }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Subject <span class="text-gray-400">(optional)</span></label>
                    <input name="sSubject" value="{{ old('sSubject') }}" class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Message</label>
                <textarea name="sMessage" rows="5" required class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">{{ old('sMessage') }}</textarea>
            </div>
            <x-button type="submit" variant="primary">Send message</x-button>
        </form>
    </div>
</x-layouts.app>
