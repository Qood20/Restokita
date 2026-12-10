<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kasir POS') — Resto Kita</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FFF1CE] text-[#1E241E] antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        {{-- Espresso POS Sidebar --}}
        <aside class="flex w-full shrink-0 flex-col justify-between bg-[#1E241E] px-5 py-6 text-white lg:w-64">
            <div>
                <div class="flex items-center justify-between border-b border-white/10 pb-5">
                    <x-brand-logo light subtitle="Point of Sale · Kasir" />
                </div>

                <nav class="mt-6 space-y-1.5" aria-label="Navigasi Kasir">
                    <a
                        href="{{ route('cashier.index') }}"
                        class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('cashier.index') && request('filter') !== 'pending' ? 'bg-[#2D5A27] text-white' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span>Pesanan Masuk</span>
                    </a>
                    <a
                        href="{{ route('cashier.index', ['filter' => 'pending']) }}"
                        class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('cashier.index') && request('filter') === 'pending' ? 'bg-[#2D5A27] text-white' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span>Konfirmasi Pembayaran</span>
                    </a>
                    <a
                        href="{{ route('cashier.history') }}"
                        class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('cashier.history') ? 'bg-[#2D5A27] text-white' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span>Riwayat Transaksi</span>
                    </a>
                    <a
                        href="{{ route('cashier.tables') }}"
                        class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('cashier.tables') ? 'bg-[#2D5A27] text-white' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}"
                    >
                        <span>QR Meja & Keamanan</span>
                    </a>
                </nav>
            </div>

            <div class="mt-6 border-t border-white/10 pt-4">
                <div class="mb-3 rounded-xl bg-white/5 px-3 py-2.5">
                    <p class="text-xs font-bold text-[#FAF8F5]">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-stone-300">Role: {{ auth()->user()->role->label() }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="flex-1 rounded-xl border border-white/15 px-3 py-2 text-center text-xs font-semibold text-stone-200 transition hover:bg-white/10">
                        Portal QR
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-white/10 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-500/80">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main POS Workspace --}}
        <main class="flex-1 p-5 sm:p-8">
            @if(session('success'))
                <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
