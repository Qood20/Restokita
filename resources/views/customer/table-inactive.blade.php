@extends('layouts.customer')

@section('title', 'Meja Tidak Aktif')

@section('content')
    <div class="mx-auto max-w-md rounded-3xl border border-[#E8DDD1] bg-white p-8 text-center shadow-sm">
        <h1 class="text-xl font-bold text-[#2D211B]">{{ $table->name }} Sedang Tidak Aktif</h1>
        <p class="mt-2 text-sm text-[#6E5A4C]">Silakan hubungi kasir atau pramusaji untuk mengaktifkan meja atau memindahkan Anda ke meja yang tersedia.</p>
        <a href="{{ route('home') }}" class="mt-5 inline-flex rounded-xl bg-[#6B4423] px-5 py-2.5 text-sm font-semibold text-white">Kembali ke Beranda</a>
    </div>
@endsection
