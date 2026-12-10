@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-[#5A635A]">Kelola meja, kode QR, menu, dan biaya resep bahan.</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('admin.tables.index') }}" class="rounded-2xl border border-[#E8E6DF] bg-white p-5 shadow-xs transition hover:border-[#2D5A27]">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#5A635A]">Meja Terdaftar</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $tableCount }}</p>
            <p class="mt-1 text-xs text-[#2D5A27]">Tambah meja dan QR otomatis</p>
        </a>
        <a href="{{ route('admin.menu-items.index') }}" class="rounded-2xl border border-[#E8E6DF] bg-white p-5 shadow-xs transition hover:border-[#2D5A27]">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#5A635A]">Menu</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $menuCount }}</p>
            <p class="mt-1 text-xs text-[#2D5A27]">Kelola harga jual dan resep</p>
        </a>
        <a href="{{ route('admin.menu-items.index') }}" class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-xs transition hover:border-amber-400">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-800">Resep Belum Diisi</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-900">{{ $incompleteRecipeCount }}</p>
            <p class="mt-1 text-xs text-amber-800">Isi resep agar biaya pesanan bisa dihitung</p>
        </a>
        <a href="{{ route('admin.orders.history') }}" class="rounded-2xl border border-[#E8E6DF] bg-white p-5 shadow-xs transition hover:border-[#2D5A27]">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#5A635A]">Pesanan Tercatat</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $orderCount }}</p>
            <p class="mt-1 text-xs text-[#2D5A27]">Lihat riwayat dan biaya bahan</p>
        </a>
    </div>

    <section class="mt-6 rounded-3xl border border-[#E8E6DF] bg-white p-6">
        <h2 class="text-lg font-bold">Mulai kelola restoran</h2>
        <p class="mt-1 text-sm text-[#5A635A]">Biaya resep adalah biaya untuk takaran satu porsi. Setiap menu maksimal memiliki empat bahan.</p>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('admin.tables.index') }}" class="rounded-xl bg-[#2D5A27] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#1E241E]">
                Kelola Meja & QR
            </a>
            <a href="{{ route('admin.menu-items.create') }}" class="rounded-xl border border-[#E8E6DF] bg-[#FAF8F5] px-4 py-2.5 text-sm font-bold text-[#2D5A27] transition hover:bg-[#E8E6DF]">
                Tambah Menu
            </a>
        </div>
    </section>
@endsection
