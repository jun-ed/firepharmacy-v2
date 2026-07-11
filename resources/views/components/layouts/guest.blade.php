<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-gray-50 text-gray-900 antialiased">
    <div class="flex flex-1 flex-col items-center justify-center px-4 py-12">
        <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2 text-xl font-bold text-primary-700">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-primary-600 text-white">Fx</span>
            FirePharmacy
        </a>

        <div class="w-full max-w-md rounded-2xl border border-gray-100 bg-white p-8 shadow-sm">
            {{ $slot }}
        </div>

        <p class="mt-6 text-xs text-gray-400">Licensed online pharmacy · Secure checkout</p>
    </div>
</body>
</html>
