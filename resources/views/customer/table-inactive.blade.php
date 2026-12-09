@extends('layouts.customer')

@section('title', 'Meja Tidak Aktif')

@section('content')
    <div class="mx-auto max-w-md rounded-3xl border border-[#E9D4A6] bg-white p-8 text-center shadow-sm">
        <h1 class="text-xl font-bold text-[#073D2B]">{{ $table->name }} Sedang Tidak Aktif</h1>
        <p class="mt-2 text-sm text-[#5D5B4B]">Silakan hubungi kasir atau pramusaji untuk mengaktifkan meja atau memindahkan Anda ke meja yang tersedia.</p>
        <a href="{{ route('home') }}" class="mt-5 inline-flex rounded-xl bg-[#FF5A0A] px-5 py-2.5 text-sm font-semibold text-white">Kembali ke Beranda</a>
    </div>
@endsection
