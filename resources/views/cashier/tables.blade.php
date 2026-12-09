@extends('layouts.cashier')

@section('title', 'Manajemen QR Meja')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#073D2B]">QR Meja & Keamanan Token</h1>
            <p class="text-sm text-[#5D5B4B]">Setiap meja menggunakan token acak unik sehingga nomor meja tidak dapat dimanipulasi dari URL.</p>
        </div>
        <button type="button" onclick="window.print()" class="rounded-xl bg-[#FF5A0A] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#D94800]">
            Cetak Semua QR Meja
        </button>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($tables as $entry)
            @php($table = $entry['table'])
            <div class="flex flex-col justify-between rounded-3xl border border-[#E9D4A6] bg-white p-5 shadow-xs">
                <div>
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-[#073D2B]">{{ $table->name }}</h2>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $table->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                            {{ $table->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div class="mt-4 flex justify-center rounded-2xl border border-[#F2DFAF] bg-white p-3">
                        {!! $entry['qr_svg'] !!}
                    </div>

                    <p class="mt-3 truncate font-mono text-[11px] text-[#74694F]" title="{{ $table->qr_token }}">Token: {{ $table->qr_token }}</p>
                </div>

                <div class="mt-4 space-y-2 border-t border-[#F2DFAF] pt-3 print:hidden">
                    <a href="{{ $entry['url'] }}" target="_blank" class="block w-full rounded-xl bg-[#FFF0CE] py-2 text-center text-xs font-bold text-[#FF5A0A] hover:bg-[#F2DFAF]">
                        Buka Link Meja
                    </a>
                    <div class="grid grid-cols-2 gap-2">
                        <form method="POST" action="{{ route('cashier.tables.toggle', $table) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full rounded-xl border border-[#D7C18F] py-1.5 text-xs font-semibold text-[#5D5B4B] hover:bg-[#FFF0CE]">
                                {{ $table->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('cashier.tables.regenerate', $table) }}" onsubmit="return confirm('Buat ulang token QR? QR lama di meja tidak lagi berlaku.')">
                            @csrf
                            <button type="submit" class="w-full rounded-xl border border-amber-300 bg-amber-50 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-100">
                                Reset QR
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
