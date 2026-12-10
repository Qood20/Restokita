<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resto Kita — Pemesanan QR Meja, Kasir & Dapur</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FFF1CE] text-[#1E241E] antialiased selection:bg-[#E3982B]/30">
    <header class="relative overflow-hidden border-b border-white/10 bg-gradient-to-r from-[#1E241E] via-[#2D5A27] to-[#1E241E] shadow-lg shadow-[#1E241E]/15">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}">
                <x-brand-logo light subtitle="Sistem Pemesanan Terpadu" />
            </a>
            <nav class="flex flex-wrap items-center justify-end gap-2 sm:gap-3">
                @auth
                    <a href="{{ route(auth()->user()->role->homeRoute()) }}" class="inline-flex items-center gap-2 rounded-full border border-white/70 bg-white px-4 py-2.5 text-sm font-bold text-[#1E241E] shadow-md shadow-black/10 transition duration-200 hover:-translate-y-0.5 hover:bg-[#FFF1CE]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 text-[#2D5A27]" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 13.5 12 5l8 8.5M6.5 11v8h11v-8M10 19v-5h4v5"/></svg>
                        Buka Panel {{ auth()->user()->role->label() }}
                    </a>
                @else
                    <a href="{{ route('login', ['role' => 'cashier']) }}" class="inline-flex items-center gap-2 rounded-full border border-white/70 bg-white px-3.5 py-2.5 text-xs font-bold text-[#1E241E] shadow-md shadow-black/10 transition duration-200 hover:-translate-y-0.5 hover:bg-[#FFF1CE] sm:text-sm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 text-[#2D5A27]" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20m6-10a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm7-5h4m-2-2v4"/></svg>
                        Login Kasir
                    </a>
                    <a href="{{ route('login', ['role' => 'kitchen']) }}" class="inline-flex items-center gap-2 rounded-full border border-white/70 bg-white px-3.5 py-2.5 text-xs font-bold text-[#1E241E] shadow-md shadow-black/10 transition duration-200 hover:-translate-y-0.5 hover:bg-[#FFF1CE] sm:text-sm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 text-[#2D5A27]" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 20h12M7 20v-3a5 5 0 0 1 10 0v3M9 10a3 3 0 1 1 6 0M12 3v2m-7 2 1.5 1M19 7l-1.5 1"/></svg>
                        Login Dapur
                    </a>
                    <a href="{{ route('login', ['role' => 'admin']) }}" class="inline-flex items-center gap-2 rounded-full border border-[#E3982B]/70 bg-[#E3982B] px-3.5 py-2.5 text-xs font-bold text-[#1E241E] shadow-md shadow-[#1E241E]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#F5B942] sm:text-sm">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm0-5v2m0 13v2m9-8h-2m-14 0H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64"/></svg>
                        Login Admin
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <section class="relative isolate mb-10 overflow-hidden rounded-[2rem] border border-white/15 bg-gradient-to-br from-[#1E5B30] via-[#2D5A27] to-[#123D25] p-6 shadow-2xl shadow-[#1E241E]/20 sm:p-8 lg:p-10">
            <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#E3982B]/20 blur-3xl"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-[#42A45A]/20 blur-3xl"></div>
            <div class="relative z-10">
            <div class="grid gap-7 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                <div class="min-w-0 max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#F5B942]/60 bg-[#E3982B] px-4 py-1.5 text-xs font-bold text-[#1E241E] shadow-sm shadow-black/10">
                        <span class="h-2 w-2 rounded-full bg-[#1E5B30] ring-2 ring-white/60"></span>
                        Alur Pemesanan Digital Resto Kita
                    </span>
                    <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-white sm:text-4xl xl:text-[2.75rem]">
                        Scan QR Meja, Pilih Menu & Pembayaran,
                        <span class="mt-1 block bg-gradient-to-r from-[#FFF1CE] via-white to-[#F5B942] bg-clip-text text-transparent">Langsung Terhubung ke Kasir dan Dapur</span>
                    </h1>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-white/85 sm:text-base">
                        Setiap meja memiliki token QR unik dan aman. Pembayaran <strong>QRIS</strong> langsung masuk antrian dapur, sedangkan pembayaran <strong>Tunai di Kasir</strong> menunggu konfirmasi kasir sebelum masuk ke <em>Waiting List</em> dapur berdasarkan waktu pembayaran.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white/90 backdrop-blur">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#56D364] shadow-[0_0_10px_#56D364]"></span>
                            QRIS real-time
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white/90 backdrop-blur">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#F5B942] shadow-[0_0_10px_#F5B942]"></span>
                            Antrian dapur FIFO
                        </span>
                    </div>
                </div>
                <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">
                    <a href="#qr-meja" class="group flex min-h-28 items-center gap-3 rounded-2xl border border-white/80 bg-[#F0FDF4] p-4 shadow-lg shadow-black/10 transition duration-200 hover:-translate-y-1 hover:shadow-xl">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#DCFCE7] text-[#16803C] transition group-hover:scale-105">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 20v-1.5a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4V20m6-9a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm6-6.5a3.5 3.5 0 0 1 0 6.8M17 14.5a4 4 0 0 1 3 4V20"/></svg>
                        </span>
                        <span>
                            <span class="block text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#16803C]">Role 1</span>
                            <span class="mt-0.5 block font-bold text-[#1E241E]">Pengunjung / Meja</span>
                            <span class="mt-1 block text-xs text-[#5A635A]">Scan QR, pilih menu & bayar</span>
                        </span>
                    </a>
                    <a href="{{ route('login', ['role' => 'cashier']) }}" class="group flex min-h-28 items-center gap-3 rounded-2xl border border-white/80 bg-[#FFFBEB] p-4 shadow-lg shadow-black/10 transition duration-200 hover:-translate-y-1 hover:shadow-xl">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#FEF3C7] text-[#B7791F] transition group-hover:scale-105">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10h16v10H4zM7 10V6h10v4m-9 4h3m-3 3h7M3 20h18M8 6V4h8v2"/></svg>
                        </span>
                        <span>
                            <span class="block text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#9A6700]">Role 2</span>
                            <span class="mt-0.5 block font-bold text-[#1E241E]">Kasir (POS)</span>
                            <span class="mt-1 block text-xs text-[#5A635A]">Konfirmasi tunai & kelola QR</span>
                        </span>
                    </a>
                    <a href="{{ route('login', ['role' => 'kitchen']) }}" class="group flex min-h-28 items-center gap-3 rounded-2xl border border-white/80 bg-[#FFF5F5] p-4 shadow-lg shadow-black/10 transition duration-200 hover:-translate-y-1 hover:shadow-xl">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#FEE2E2] text-[#B42318] transition group-hover:scale-105">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13a7 7 0 0 1 14 0M4 13h16v3H4zm2 3v3h12v-3M12 3v2m-6 2L4.5 5.5m15 0L17 7"/></svg>
                        </span>
                        <span>
                            <span class="block text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#B42318]">Role 3</span>
                            <span class="mt-0.5 block font-bold text-[#1E241E]">Dapur (KDS)</span>
                            <span class="mt-1 block text-xs text-[#5A635A]">Antrian otomatis berdasarkan waktu</span>
                        </span>
                    </a>
                    <a href="{{ route('login', ['role' => 'admin']) }}" class="group flex min-h-28 items-center gap-3 rounded-2xl border border-white/80 bg-[#EFF6FF] p-4 shadow-lg shadow-black/10 transition duration-200 hover:-translate-y-1 hover:shadow-xl">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#DBEAFE] text-[#1769AA] transition group-hover:scale-105">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-6 w-6" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-3-9 2-2 2 2 3-4"/></svg>
                        </span>
                        <span>
                            <span class="block text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#1769AA]">Role 4</span>
                            <span class="mt-0.5 block font-bold text-[#1E241E]">Admin</span>
                            <span class="mt-1 block text-xs text-[#5A635A]">Kelola meja, menu & resep</span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-3 border-t border-white/20 pt-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                @foreach([
                    ['1', 'Scan QR Meja', 'Pengunjung scan QR unik di meja'],
                    ['2', 'Pilih Menu', 'Tambah makanan/minuman ke keranjang'],
                    ['3', 'Pilih Pembayaran', 'QRIS instan atau Tunai di Kasir'],
                    ['4', 'Konfirmasi', 'QRIS otomatis; Tunai dikonfirmasi kasir'],
                    ['5', 'Masuk Dapur', 'Antrian urut waktu pembayaran (FIFO)'],
                ] as [$num, $title, $desc])
                    <div class="flex items-start gap-3 rounded-2xl border border-white/80 bg-white/95 p-3.5 shadow-md shadow-[#102A18]/10 backdrop-blur transition hover:-translate-y-0.5 hover:shadow-lg">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#E3982B] text-xs font-extrabold text-[#1E241E] shadow-sm shadow-[#1E241E]/10">{{ $num }}</span>
                        <div>
                            <p class="text-sm font-bold text-[#1E241E]">{{ $title }}</p>
                            <p class="mt-0.5 text-xs text-[#5A635A]">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            </div>
        </section>

        <section id="qr-meja" class="relative">
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#2D5A27] to-[#376A31] text-white shadow-lg shadow-[#2D5A27]/20">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zm4 0h2v6h-2zm-4 4h2v2h-2z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-xl font-extrabold tracking-tight text-[#1E241E] sm:text-2xl">Simulasi Scan Kode QR Meja</h2>
                        <p class="mt-1 text-sm text-[#5A635A]">Scan QR menggunakan kamera ponsel atau klik tombol <strong>Buka Menu Meja</strong> untuk mencoba tampilan pengunjung.</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-2 self-start rounded-full border border-[#E8E6DF] bg-white/80 px-3.5 py-2 text-xs font-semibold text-[#5A635A] shadow-sm backdrop-blur sm:self-auto">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4 text-[#2D5A27]" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3 5 6v5c0 4.5 2.8 7.8 7 10 4.2-2.2 7-5.5 7-10V6l-7-3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/></svg>
                    Token QR acak 32 karakter per meja
                </span>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($tables as $entry)
                    @php($table = $entry['table'])
                    <div class="group flex flex-col items-center rounded-3xl border border-[#E8E6DF] bg-white p-5 text-center shadow-lg shadow-[#1E241E]/5 transition duration-300 hover:-translate-y-1 hover:border-[#2D5A27]/30 hover:shadow-xl hover:shadow-[#2D5A27]/10">
                        <div class="mb-3 flex w-full items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-[#2D5A27] px-3 py-1.5 text-xs font-extrabold text-white shadow-sm shadow-[#2D5A27]/20">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-3.5 w-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v3H4zm2 3v9m12-9v9M4 18h16M8 12h8"/></svg>
                                {{ $table->name }}
                            </span>
                            <span class="rounded-full bg-[#FFF1CE] px-2.5 py-1 text-[11px] font-semibold text-[#5A635A]">Kapasitas {{ $table->capacity }}</span>
                        </div>
                        <div class="rounded-2xl border border-[#E8E6DF] bg-[#FFFDF8] p-3 shadow-inner transition group-hover:border-[#2D5A27]/25">
                            {!! $entry['qr_svg'] !!}
                        </div>
                        <p class="mt-3 text-xs font-medium text-[#5A635A]">Scan untuk memesan dari {{ $table->name }}</p>
                        <a href="{{ $entry['url'] }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#2D5A27] to-[#376A31] px-4 py-3 text-sm font-bold text-white shadow-md shadow-[#2D5A27]/20 transition duration-200 hover:-translate-y-0.5 hover:from-[#1E241E] hover:to-[#2D5A27] hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E3982B] focus-visible:ring-offset-2">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-4 w-4" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            Buka Menu {{ $table->name }}
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>
