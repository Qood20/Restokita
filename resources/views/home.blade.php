<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resto Kita — Pemesanan QR Meja, Kasir & Dapur</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FFF0CE] text-[#073D2B] antialiased">
    <header class="border-b border-[#E9D4A6] bg-[#073D2B]/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}">
                <x-brand-logo light subtitle="Sistem Pemesanan Terpadu" />
            </a>
            <nav class="flex flex-wrap items-center justify-end gap-2 sm:gap-3">
                @auth
                    <a href="{{ route(auth()->user()->role->homeRoute()) }}" class="rounded-xl bg-[#FF5A0A] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#D94800]">
                        Buka Panel {{ auth()->user()->role->label() }}
                    </a>
                @else
                    <a href="{{ route('login', ['role' => 'cashier']) }}" class="rounded-xl border border-[#D7C18F] bg-white px-3.5 py-2 text-sm font-semibold text-[#D94800] transition hover:bg-[#FCE6B8]">
                        Login Kasir
                    </a>
                    <a href="{{ route('login', ['role' => 'kitchen']) }}" class="rounded-xl bg-[#FF5A0A] px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-[#D94800]">
                        Login Dapur
                    </a>
                    <a href="{{ route('login', ['role' => 'admin']) }}" class="rounded-xl border border-[#FF5A0A] bg-[#FCE6B8] px-3.5 py-2 text-sm font-semibold text-[#D94800] transition hover:bg-[#F4DDA8]">
                        Login Admin
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <section class="mb-10 rounded-3xl border border-[#E9D4A6] bg-[#073D2B] p-6 shadow-sm sm:p-8">
            <div class="grid gap-6 lg:grid-cols-2 lg:items-center">
                <div class="min-w-0 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FCE6B8] px-3 py-1 text-xs font-semibold text-[#FF5A0A]">
                        Alur Pemesanan Digital Resto Kita
                    </span>
                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Scan QR Meja, Pilih Menu & Pembayaran, Langsung Terhubung ke Kasir dan Dapur
                    </h1>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#FBE8BF] sm:text-base">
                        Setiap meja memiliki token QR unik dan aman. Pembayaran <strong>QRIS</strong> langsung masuk antrian dapur, sedangkan pembayaran <strong>Tunai di Kasir</strong> menunggu konfirmasi kasir sebelum masuk ke <em>Waiting List</em> dapur berdasarkan waktu pembayaran.
                    </p>
                </div>
                <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2">
                    <a href="#qr-meja" class="rounded-2xl border border-[#E9D4A6] bg-[#FFF0CE] p-4 transition hover:border-[#FF5A0A]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#74694F]">Role 1</p>
                        <p class="mt-1 font-bold text-[#073D2B]">Pengunjung / Meja</p>
                        <p class="mt-1 text-xs text-[#5D5B4B]">Scan QR meja &rarr; pilih menu & bayar</p>
                    </a>
                    <a href="{{ route('login', ['role' => 'cashier']) }}" class="rounded-2xl border border-[#D7C18F] bg-[#FCE6B8] p-4 transition hover:border-[#FF5A0A]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#FF5A0A]">Role 2</p>
                        <p class="mt-1 font-bold text-[#073D2B]">Kasir (POS)</p>
                        <p class="mt-1 text-xs text-[#5D5B4B]">Konfirmasi tunai & kelola QR meja</p>
                    </a>
                    <a href="{{ route('login', ['role' => 'kitchen']) }}" class="rounded-2xl border border-[#D94800] bg-[#FF5A0A] p-4 text-white transition hover:bg-[#D94800]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-amber-300">Role 3</p>
                        <p class="mt-1 font-bold">Dapur (KDS)</p>
                        <p class="mt-1 text-xs text-stone-300">Antrian masak urutan waktu bayar</p>
                    </a>
                    <a href="{{ route('login', ['role' => 'admin']) }}" class="rounded-2xl border border-[#D7C18F] bg-white p-4 transition hover:border-[#FF5A0A]">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#FF5A0A]">Role 4</p>
                        <p class="mt-1 font-bold text-[#073D2B]">Admin</p>
                        <p class="mt-1 text-xs text-[#5D5B4B]">Kelola meja, QR, menu, dan resep</p>
                    </a>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-3 border-t border-[#F2DFAF] pt-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                @foreach([
                    ['1', 'Scan QR Meja', 'Pengunjung scan QR unik di meja'],
                    ['2', 'Pilih Menu', 'Tambah makanan/minuman ke keranjang'],
                    ['3', 'Pilih Pembayaran', 'QRIS instan atau Tunai di Kasir'],
                    ['4', 'Konfirmasi', 'QRIS otomatis; Tunai dikonfirmasi kasir'],
                    ['5', 'Masuk Dapur', 'Antrian urut waktu pembayaran (FIFO)'],
                ] as [$num, $title, $desc])
                    <div class="flex items-start gap-3 rounded-2xl bg-[#FFF0CE] p-3.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#FF5A0A] text-xs font-bold text-white">{{ $num }}</span>
                        <div>
                            <p class="text-sm font-bold text-[#073D2B]">{{ $title }}</p>
                            <p class="mt-0.5 text-xs text-[#5D5B4B]">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="qr-meja">
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-[#073D2B]">Simulasi Scan Kode QR Meja</h2>
                    <p class="text-sm text-[#5D5B4B]">Scan QR menggunakan kamera ponsel atau klik tombol <strong>Buka Menu Meja</strong> untuk mencoba tampilan pengunjung.</p>
                </div>
                <span class="text-xs font-medium text-[#74694F]">Token QR dilindungi token acak 32 karakter per meja</span>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($tables as $entry)
                    @php($table = $entry['table'])
                    <div class="flex flex-col items-center rounded-3xl border border-[#E9D4A6] bg-white p-5 text-center shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="mb-3 flex w-full items-center justify-between">
                            <span class="rounded-full bg-[#FCE6B8] px-3 py-1 text-xs font-bold text-[#FF5A0A]">{{ $table->name }}</span>
                            <span class="text-xs text-[#74694F]">Kapasitas {{ $table->capacity }} orang</span>
                        </div>
                        <div class="rounded-2xl border border-[#F2DFAF] bg-white p-3">
                            {!! $entry['qr_svg'] !!}
                        </div>
                        <p class="mt-3 text-xs font-medium text-[#74694F]">Scan untuk memesan dari {{ $table->name }}</p>
                        <a href="{{ $entry['url'] }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-[#FF5A0A] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#D94800]">
                            Buka Menu {{ $table->name }}
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
</body>
</html>
