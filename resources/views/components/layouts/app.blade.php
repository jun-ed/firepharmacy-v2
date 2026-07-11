<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} — Online Pharmacy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="flex min-h-full flex-col bg-gray-50 text-gray-900 antialiased">
    @php($loCart = app(\App\Services\CartService::class))

    {{-- Utility bar --}}
    <div class="bg-brand-ink text-white">
        <div class="container-page flex h-9 items-center justify-between text-xs">
            <span>Licensed online pharmacy · Genuine medicines</span>
            <a href="{{ route('contact') }}" class="hover:underline">Need help?</a>
        </div>
    </div>

    {{-- Header --}}
    <header class="sticky top-0 z-30 border-b border-gray-200 bg-white">
        <div class="container-page flex h-16 items-center gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-primary-700">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-primary-600 text-white">Fx</span>
                <span class="text-lg tracking-tight">FirePharmacy</span>
            </a>

            <form action="{{ route('catalog') }}" method="GET" class="hidden flex-1 md:block">
                <div class="relative">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search medicines, health products…"
                        class="w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-4 text-sm focus:border-primary-500 focus:ring-primary-500">
                    <svg class="pointer-events-none absolute left-3 top-2.5 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 103.9 9.4l3.3 3.3a1 1 0 001.4-1.4l-3.3-3.3A5.5 5.5 0 009 3.5zM5.5 9a3.5 3.5 0 117 0 3.5 3.5 0 01-7 0z" clip-rule="evenodd"/></svg>
                </div>
            </form>

            <nav class="ml-auto flex items-center gap-1">
                <a href="{{ route('catalog') }}" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 sm:block">Shop</a>

                @auth
                    <details class="relative">
                        <summary class="flex cursor-pointer list-none items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                            {{ Str::of(auth()->user()->name)->explode(' ')->first() }}
                        </summary>
                        <div class="absolute right-0 mt-1 w-48 rounded-lg border border-gray-100 bg-white py-1 shadow-lg">
                            <a href="{{ route('account.orders') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">My orders</a>
                            <a href="{{ route('account.prescriptions') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">My prescriptions</a>
                            @if (auth()->user()->IsStaff())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-primary-700 hover:bg-gray-50">Admin panel</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="block w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50">Log out</button>
                            </form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Log in</a>
                @endauth

                <a href="{{ route('cart.index') }}" class="relative rounded-lg p-2 text-gray-700 hover:bg-gray-100">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 3h1.6l1.2 12.3a2 2 0 002 1.7h8.6a2 2 0 002-1.6l1.3-7.4H6"/><circle cx="9" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/></svg>
                    @php($lnCount = $loCart->Count())
                    @if ($lnCount > 0)
                        <span class="absolute -right-0.5 -top-0.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-accent-600 px-1 text-xs font-semibold text-white">{{ $lnCount }}</span>
                    @endif
                </a>
            </nav>
        </div>

        {{-- Mobile search --}}
        <div class="border-t border-gray-100 px-4 py-2 md:hidden">
            <form action="{{ route('catalog') }}" method="GET">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search medicines…"
                    class="w-full rounded-lg border border-gray-300 py-2 pl-4 pr-4 text-sm focus:border-primary-500 focus:ring-primary-500">
            </form>
        </div>
    </header>

    {{-- Flash messages --}}
    @if (session('status') || session('error'))
        <div class="container-page mt-4">
            @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="mt-16 border-t border-gray-200 bg-white">
        <div class="container-page py-10">
            <x-trust-badges class="mb-10" />
            <div class="grid gap-8 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="font-bold text-primary-700">FirePharmacy</p>
                    <p class="mt-2 text-gray-500">Your trusted online pharmacy for prescription and over-the-counter medicines.</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Shop</p>
                    <ul class="mt-2 space-y-1 text-gray-600">
                        <li><a href="{{ route('catalog') }}" class="hover:text-primary-700">All products</a></li>
                        <li><a href="{{ route('catalog', ['rx' => 0]) }}" class="hover:text-primary-700">OTC medicines</a></li>
                        <li><a href="{{ route('catalog', ['rx' => 1]) }}" class="hover:text-primary-700">Prescription medicines</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Company</p>
                    <ul class="mt-2 space-y-1 text-gray-600">
                        <li><a href="{{ route('page', 'about') }}" class="hover:text-primary-700">About us</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-primary-700">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">Policies</p>
                    <ul class="mt-2 space-y-1 text-gray-600">
                        <li><a href="{{ route('page', 'privacy') }}" class="hover:text-primary-700">Privacy policy</a></li>
                        <li><a href="{{ route('page', 'terms') }}" class="hover:text-primary-700">Terms &amp; conditions</a></li>
                        <li><a href="{{ route('page', 'refund') }}" class="hover:text-primary-700">Refund policy</a></li>
                        <li><a href="{{ route('page', 'shipping') }}" class="hover:text-primary-700">Shipping policy</a></li>
                    </ul>
                </div>
            </div>
            <p class="mt-10 border-t border-gray-100 pt-6 text-xs text-gray-500">
                © {{ date('Y') }} FirePharmacy. Medicines dispensed only against valid prescriptions where required by law.
            </p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
