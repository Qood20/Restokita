@extends('layouts.admin')

@section('title', 'Meja & QR')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Meja & Kode QR</h1>
            <p class="mt-1 text-sm text-[#6E5A4C]">Nomor meja dan token QR dibuat saat meja baru disimpan.</p>
        </div>
        <button type="button" onclick="window.print()" class="rounded-xl bg-[#6B4423] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#4E3018] print:hidden">
            Cetak Semua QR
        </button>
    </div>

    <form method="POST" action="{{ route('admin.tables.store') }}" class="mt-6 grid grid-cols-1 gap-4 rounded-3xl border border-[#E8DDD1] bg-white p-5 shadow-xs sm:grid-cols-[1fr_1fr_auto] sm:items-end">
        @csrf
        <div>
            <label for="table_number" class="block text-xs font-semibold uppercase tracking-wider text-[#6E5A4C]">Nomor Meja</label>
            <input id="table_number" name="table_number" type="number" min="1" max="65535" value="{{ old('table_number') }}" required class="mt-1.5 w-full rounded-xl border border-[#DFD1C3] bg-white px-3 py-2.5 text-sm focus:border-[#6B4423] focus:outline-none">
        </div>
        <div>
            <label for="capacity" class="block text-xs font-semibold uppercase tracking-wider text-[#6E5A4C]">Kapasitas Orang</label>
            <input id="capacity" name="capacity" type="number" min="1" max="255" value="{{ old('capacity', 4) }}" required class="mt-1.5 w-full rounded-xl border border-[#DFD1C3] bg-white px-3 py-2.5 text-sm focus:border-[#6B4423] focus:outline-none">
        </div>
        <button type="submit" class="rounded-xl bg-[#2D211B] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#1E1511]">
            Tambah Meja & QR
        </button>
    </form>

    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($tables as $entry)
            @php($table = $entry['table'])
            <article class="flex flex-col justify-between rounded-3xl border border-[#E8DDD1] bg-white p-5 shadow-xs">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-lg font-bold">{{ $table->name }}</h2>
                        <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $table->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                            {{ $table->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-[#6E5A4C]">Kapasitas {{ $table->capacity }} orang</p>
                    <div class="mt-4 flex justify-center rounded-2xl border border-[#EFE6DC] bg-white p-3">
                        {!! $entry['qr_svg'] !!}
                    </div>
                    <p class="mt-3 truncate font-mono text-[11px] text-[#8C7565]" title="{{ $table->qr_token }}">Token: {{ $table->qr_token }}</p>
                </div>

                <div class="mt-4 space-y-2 border-t border-[#EFE6DC] pt-3 print:hidden">
                    <a href="{{ $entry['url'] }}" target="_blank" rel="noopener" class="block w-full rounded-xl bg-[#FAF7F4] py-2 text-center text-xs font-bold text-[#6B4423] hover:bg-[#EFE6DC]">
                        Buka Link Meja
                    </a>
                    <div class="grid grid-cols-2 gap-2">
                        <form method="POST" action="{{ route('cashier.tables.toggle', $table) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full rounded-xl border border-[#DFD1C3] py-1.5 text-xs font-semibold text-[#6E5A4C] hover:bg-[#FAF7F4]">
                                {{ $table->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('cashier.tables.regenerate', $table) }}" onsubmit="return confirm('Buat ulang token QR? QR lama tidak lagi berlaku.')">
                            @csrf
                            <button type="submit" class="w-full rounded-xl border border-amber-300 bg-amber-50 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-100">
                                Reset QR
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-[#DFD1C3] bg-white p-8 text-center text-sm text-[#6E5A4C] sm:col-span-2 lg:col-span-3 xl:col-span-4">
                Belum ada meja. Tambahkan nomor meja di atas.
            </div>
        @endforelse
    </div>
@endsection
