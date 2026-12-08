@extends('layouts.admin')

@section('title', 'Menu & Resep Bahan')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Menu & Resep Bahan</h1>
            <p class="mt-1 text-sm text-[#6E5A4C]">Biaya bahan diisi untuk takaran satu porsi, maksimal empat bahan per menu.</p>
        </div>
        <a href="{{ route('admin.menu-items.create') }}" class="rounded-xl bg-[#6B4423] px-4 py-2.5 text-center text-sm font-bold text-white transition hover:bg-[#4E3018]">
            Tambah Menu
        </a>
    </div>

    <div class="mt-6 space-y-4">
        @forelse($menuItems as $menuItem)
            <article class="rounded-3xl border border-[#E8DDD1] bg-white p-5 shadow-xs">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-bold">{{ $menuItem->name }}</h2>
                            <span class="rounded-full bg-[#F5EDE4] px-2.5 py-1 text-[11px] font-bold text-[#6B4423]">{{ $menuItem->category->label() }}</span>
                            <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $menuItem->is_available ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                {{ $menuItem->is_available ? 'Tersedia' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-[#6E5A4C]">{{ $menuItem->description ?: 'Tidak ada deskripsi.' }}</p>
                        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm">
                            <span>Harga jual: <strong>{{ $menuItem->formattedPrice() }}</strong></span>
                            <span>Biaya bahan/porsi: <strong>{{ $menuItem->formattedRecipeCostPerPortion() }}</strong></span>
                        </div>

                        @if($menuItem->ingredients->isNotEmpty())
                            <ul class="mt-3 space-y-1 text-xs text-[#6E5A4C]">
                                @foreach($menuItem->ingredients as $ingredient)
                                    <li>
                                        {{ $ingredient->name }} — {{ rtrim(rtrim($ingredient->amount, '0'), '.') }} {{ $ingredient->unit }},
                                        Rp{{ number_format($ingredient->cost_per_portion, 0, ',', '.') }} per porsi
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="mt-3 rounded-xl bg-amber-50 px-3 py-2 text-xs font-medium text-amber-800">
                                Resep belum diisi. Biaya bahan untuk pesanan menu ini belum dapat dihitung.
                            </p>
                        @endif
                    </div>

                    <div class="flex shrink-0 flex-wrap gap-2">
                        <a href="{{ route('admin.menu-items.edit', $menuItem) }}" class="rounded-xl border border-[#DFD1C3] px-3 py-2 text-xs font-bold text-[#6B4423] hover:bg-[#FAF7F4]">
                            Edit Menu & Resep
                        </a>
                        <form method="POST" action="{{ route('admin.menu-items.toggle', $menuItem) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-xl border border-[#DFD1C3] px-3 py-2 text-xs font-bold text-[#6E5A4C] hover:bg-[#FAF7F4]">
                                {{ $menuItem->is_available ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-[#DFD1C3] bg-white p-10 text-center text-sm text-[#6E5A4C]">
                Belum ada menu. Tambahkan menu pertama untuk mulai mengelola resep dan biayanya.
            </div>
        @endforelse
    </div>
@endsection
