<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dapur KDS') — Resto Kita</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#161210] text-[#FAF4ED] antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        {{-- High-Contrast Dark KDS Sidebar --}}
        <aside class="flex w-full shrink-0 flex-col justify-between border-b border-[#332924] bg-[#211B18] px-5 py-6 lg:w-64 lg:border-b-0 lg:border-r">
            <div>
                <div class="flex items-center justify-between border-b border-[#332924] pb-5">
                    <x-brand-logo light subtitle="Kitchen Display · Dapur" />
                </div>

                <nav class="mt-6 space-y-1.5" aria-label="Navigasi Dapur">
                    <a
                        href="{{ route('kitchen.index') }}"
                        class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('kitchen.index') ? 'bg-amber-500 text-[#1A1512]' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span>Daftar Pesanan</span>
                    </a>
                    <a
                        href="{{ route('kitchen.history') }}"
                        class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('kitchen.history') ? 'bg-amber-500 text-[#1A1512]' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span>Riwayat Selesai</span>
                    </a>
                </nav>
            </div>

            <div class="mt-6 border-t border-[#332924] pt-4">
                <div class="mb-3 rounded-xl bg-[#161210] px-3 py-2.5">
                    <p class="text-xs font-bold text-amber-400">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-stone-400">Role: {{ auth()->user()->role->label() }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="flex-1 rounded-xl border border-[#3E322C] px-3 py-2 text-center text-xs font-semibold text-stone-300 transition hover:bg-white/10">
                        Portal QR
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-[#332924] px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-600">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- KDS Main Board --}}
        <main class="flex-1 p-5 sm:p-8">
            @if(session('success'))
                <div class="mb-5 rounded-2xl border border-emerald-500/30 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-2xl border border-red-500/30 bg-red-500/15 px-4 py-3 text-sm font-medium text-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
