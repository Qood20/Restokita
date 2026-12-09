@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-[#5D5B4B]">Kelola meja, kode QR, menu, dan biaya resep bahan.</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('admin.tables.index') }}" class="rounded-2xl border border-[#E9D4A6] bg-white p-5 shadow-xs transition hover:border-[#FF5A0A]">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#74694F]">Meja Terdaftar</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $tableCount }}</p>
            <p class="mt-1 text-xs text-[#FF5A0A]">Tambah meja dan QR otomatis</p>
        </a>
        <a href="{{ route('admin.menu-items.index') }}" class="rounded-2xl border border-[#E9D4A6] bg-white p-5 shadow-xs transition hover:border-[#FF5A0A]">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#74694F]">Menu</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $menuCount }}</p>
            <p class="mt-1 text-xs text-[#FF5A0A]">Kelola harga jual dan resep</p>
        </a>
        <a href="{{ route('admin.menu-items.index') }}" class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-xs transition hover:border-amber-400">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-800">Resep Belum Diisi</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-900">{{ $incompleteRecipeCount }}</p>
            <p class="mt-1 text-xs text-amber-800">Isi resep agar biaya pesanan bisa dihitung</p>
        </a>
        <a href="{{ route('admin.orders.history') }}" class="rounded-2xl border border-[#E9D4A6] bg-white p-5 shadow-xs transition hover:border-[#FF5A0A]">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#74694F]">Pesanan Tercatat</p>
            <p class="mt-2 text-3xl font-extrabold">{{ $orderCount }}</p>
            <p class="mt-1 text-xs text-[#FF5A0A]">Lihat riwayat dan biaya bahan</p>
        </a>
    </div>

    <section class="mt-6 rounded-3xl border border-[#E9D4A6] bg-white p-6">
        <h2 class="text-lg font-bold">Mulai kelola restoran</h2>
        <p class="mt-1 text-sm text-[#5D5B4B]">Biaya resep adalah biaya untuk takaran satu porsi. Setiap menu maksimal memiliki empat bahan.</p>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('admin.tables.index') }}" class="rounded-xl bg-[#FF5A0A] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#D94800]">
                Kelola Meja & QR
            </a>
            <a href="{{ route('admin.menu-items.create') }}" class="rounded-xl border border-[#D7C18F] bg-[#FFF0CE] px-4 py-2.5 text-sm font-bold text-[#FF5A0A] transition hover:bg-[#F2DFAF]">
                Tambah Menu
            </a>
        </div>
    </section>
@endsection
