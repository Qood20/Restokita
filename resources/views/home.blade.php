<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resto Kita — Pemesanan QR Meja, Kasir & Dapur</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF7F4] text-[#2D211B] antialiased">
    <header class="border-b border-[#E8DDD1] bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}">
                <x-brand-logo subtitle="Sistem Pemesanan Terpadu" />
            </a>
            <nav class="flex flex-wrap items-center justify-end gap-2 sm:gap-3">
                @auth
                    <a href="{{ route(auth()->user()->role->homeRoute()) }}" class="rounded-xl bg-[#6B4423] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#4E3018]">
                        Buka Panel {{ auth()->user()->role->label() }}
                    </a>
                @else
                    <a href="{{ route('login', ['role' => 'cashier']) }}" class="rounded-xl border border-[#DFD1C3] bg-white px-3.5 py-2 text-sm font-semibold text-[#4E3018] transition hover:bg-[#F5EDE4]">
                        Login Kasir
                    </a>
                    <a href="{{ route('login', ['role' => 'kitchen']) }}" class="rounded-xl bg-[#2D211B] px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-[#1E1511]">
                        Login Dapur
                    </a>
                    <a href="{{ route('login', ['role' => 'admin']) }}" class="rounded-xl border border-[#6B4423] bg-[#F5EDE4] px-3.5 py-2 text-sm font-semibold text-[#4E3018] transition hover:bg-[#EFE4D8]">
                        Login Admin
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <section class="mb-10 rounded-3xl border border-[#E8DDD1] bg-white p-6 shadow-sm sm:p-8">
            <div class="grid gap-6 lg:grid-cols-2 lg:items-center">
                <div class="min-w-0 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F5EDE4] px-3 py-1 text-xs font-semibold text-[#6B4423]">
                        Alur Pemesanan Digital Resto Kita
                    </span>
                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-[#2D211B] sm:text-3xl">
                        Scan QR Meja, Pilih Menu & Pembayaran, Langsung Terhubung ke Kasir dan Dapur
                    </h1>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#6E5A4C] sm:text-base">
                        Setiap meja memiliki token QR unik dan aman. Pembayaran <strong>QRIS</strong> langsung masuk antrian dapur, sedangkan pembayaran <strong>Tunai di Kasir</strong> menunggu konfirmasi kasir sebelum masuk ke <em>Waiting List</em> dapur berdasarkan waktu pembayaran.
                    </p>
                </div>
                <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">
                    <a href="#qr-meja" class="rounded-2xl border border-[#E8DDD1] bg-[#FAF7F4] p-4 transition hover:border-[#6B4423]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#8C7565]">Role 1</p>
                        <p class="mt-1 font-bold text-[#2D211B]">Pengunjung / Meja</p>
                        <p class="mt-1 text-xs text-[#6E5A4C]">Scan QR meja &rarr; pilih menu & bayar</p>
                    </a>
                    <a href="{{ route('login', ['role' => 'cashier']) }}" class="rounded-2xl border border-[#D8C7B6] bg-[#F5EDE4] p-4 transition hover:border-[#6B4423]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#6B4423]">Role 2</p>
                        <p class="mt-1 font-bold text-[#2D211B]">Kasir (POS)</p>
                        <p class="mt-1 text-xs text-[#6E5A4C]">Konfirmasi tunai & kelola QR meja</p>
                    </a>
                    <a href="{{ route('login', ['role' => 'kitchen']) }}" class="rounded-2xl border border-[#3B2E28] bg-[#2D211B] p-4 text-white transition hover:bg-[#1E1511]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">Role 3</p>
                        <p class="mt-1 font-bold">Dapur (KDS)</p>
                        <p class="mt-1 text-xs text-stone-300">Antrian masak urutan waktu bayar</p>
                    </a>
                    <a href="{{ route('login', ['role' => 'admin']) }}" class="rounded-2xl border border-[#D8C7B6] bg-white p-4 transition hover:border-[#6B4423]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#6B4423]">Role 4</p>
                        <p class="mt-1 font-bold text-[#2D211B]">Admin</p>
                        <p class="mt-1 text-xs text-[#6E5A4C]">Kelola meja, QR, menu, dan resep</p>
                    </a>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-3 border-t border-[#EFE6DC] pt-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                @foreach([
                    ['1', 'Scan QR Meja', 'Pengunjung scan QR unik di meja'],
                    ['2', 'Pilih Menu', 'Tambah makanan/minuman ke keranjang'],
                    ['3', 'Pilih Pembayaran', 'QRIS instan atau Tunai di Kasir'],
                    ['4', 'Konfirmasi', 'QRIS otomatis; Tunai dikonfirmasi kasir'],
                    ['5', 'Masuk Dapur', 'Antrian urut waktu pembayaran (FIFO)'],
                ] as [$num, $title, $desc])
                    <div class="flex items-start gap-3 rounded-2xl bg-[#FAF7F4] p-3.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#6B4423] text-xs font-bold text-white">{{ $num }}</span>
                        <div>
                            <p class="text-sm font-bold text-[#2D211B]">{{ $title }}</p>
                            <p class="mt-0.5 text-xs text-[#6E5A4C]">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="qr-meja">
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-[#2D211B]">Simulasi Scan Kode QR Meja</h2>
                    <p class="text-sm text-[#6E5A4C]">Scan QR menggunakan kamera ponsel atau klik tombol <strong>Buka Menu Meja</strong> untuk mencoba tampilan pengunjung.</p>
                </div>
                <span class="text-xs font-medium text-[#8C7565]">Token QR dilindungi token acak 32 karakter per meja</span>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($tables as $entry)
                    @php($table = $entry['table'])
                    <div class="flex flex-col items-center rounded-3xl border border-[#E8DDD1] bg-white p-5 text-center shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="mb-3 flex w-full items-center justify-between">
                            <span class="rounded-full bg-[#F5EDE4] px-3 py-1 text-xs font-bold text-[#6B4423]">{{ $table->name }}</span>
                            <span class="text-xs text-[#8C7565]">Kapasitas {{ $table->capacity }} orang</span>
                        </div>
                        <div class="rounded-2xl border border-[#EFE6DC] bg-white p-3">
                            {!! $entry['qr_svg'] !!}
                        </div>
                        <p class="mt-3 text-xs font-medium text-[#8C7565]">Scan untuk memesan dari {{ $table->name }}</p>
                        <a href="{{ $entry['url'] }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-[#6B4423] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#4E3018]">
                            Buka Menu {{ $table->name }}
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>
