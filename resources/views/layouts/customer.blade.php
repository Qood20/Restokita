<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pemesanan Meja') — Resto Kita</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FFF1CE] text-[#1E241E] antialiased">
    <header class="sticky top-0 z-30 border-b border-[#376A31] bg-[#2D5A27]/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('customer.menu', $table) }}">
                <x-brand-logo light subtitle="Pemesanan Meja Mandiri" />
            </a>
            <div class="flex items-center gap-2.5">
                @yield('header-actions')
                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E8E6DF] bg-[#FAF8F5] px-3.5 py-1.5 text-xs font-bold text-[#2D5A27] sm:text-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    {{ $table->name }}
                </span>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:py-8">
        @if($errors->any())
            <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
