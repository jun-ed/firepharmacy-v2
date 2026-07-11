<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} — FirePharmacy</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-full bg-gray-100 text-gray-900 antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="hidden w-60 flex-none flex-col border-r border-gray-200 bg-white lg:flex">
            <div class="flex h-16 items-center gap-2 border-b border-gray-100 px-5 font-bold text-primary-700">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-primary-600 text-white">Fx</span>
                Admin
            </div>
            @php($lsActive = 'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium bg-primary-50 text-primary-700')
            @php($lsIdle = 'flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100')
            <nav class="flex-1 space-y-1 p-3">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? $lsActive : $lsIdle }}">Dashboard</a>
                @if (Route::has('admin.prescriptions.index'))
                    @can('prescriptions.review')
                        <a href="{{ route('admin.prescriptions.index') }}" class="{{ request()->routeIs('admin.prescriptions.*') ? $lsActive : $lsIdle }}">Prescription queue</a>
                    @endcan
                @endif
                @if (Route::has('admin.orders.index'))
                    @can('orders.manage')
                        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? $lsActive : $lsIdle }}">Orders</a>
                    @endcan
                @endif
                @if (Route::has('admin.products.index'))
                    @can('products.manage')
                        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? $lsActive : $lsIdle }}">Products</a>
                    @endcan
                @endif
                @if (Route::has('admin.coupons.index'))
                    @can('coupons.manage')
                        <a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.*') ? $lsActive : $lsIdle }}">Coupons</a>
                    @endcan
                @endif
            </nav>
            <div class="border-t border-gray-100 p-3">
                <a href="{{ route('home') }}" class="{{ $lsIdle }}">← Back to store</a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="{{ $lsIdle }} w-full">Log out</button>
                </form>
            </div>
        </aside>

        <div class="flex flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-gray-200 bg-white px-6">
                <h1 class="text-lg font-semibold text-gray-900">{{ $header ?? 'Admin' }}</h1>
                <span class="text-sm text-gray-500">{{ auth()->user()->name }}</span>
            </header>

            @if (session('status') || session('error'))
                <div class="px-6 pt-4">
                    @if (session('status'))<div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>@endif
                    @if (session('error'))<div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>@endif
                </div>
            @endif

            <main class="flex-1 p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
