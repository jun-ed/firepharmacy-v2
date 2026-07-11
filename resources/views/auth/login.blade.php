<x-layouts.guest :title="'Log in — FirePharmacy'">
    <h1 class="text-xl font-bold text-gray-900">Welcome back</h1>
    <p class="mt-1 text-sm text-gray-500">Log in to your FirePharmacy account.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 w-full rounded-lg border-gray-300 text-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-primary-600"> Remember me
        </label>
        <x-button type="submit" variant="primary" class="w-full py-3">Log in</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        New to FirePharmacy?
        <a href="{{ route('register') }}" class="font-medium text-primary-700 hover:underline">Create an account</a>
    </p>
</x-layouts.guest>
