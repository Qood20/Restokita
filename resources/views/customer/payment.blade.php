@extends('layouts.customer')

@section('title', 'Metode Pembayaran — ' . $order->order_code)

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('customer.menu', $table) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#FF5A0A] hover:underline">
            &larr; Kembali ke Menu
        </a>

        <div class="mt-4 rounded-3xl border border-[#E9D4A6] bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#F2DFAF] pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#74694F]">Ringkasan Pesanan</p>
                    <h1 class="mt-0.5 text-2xl font-bold text-[#073D2B]">Pilih Metode Pembayaran</h1>
                </div>
                <span class="rounded-xl bg-[#FFF0CE] px-3 py-1.5 font-mono text-xs font-bold text-[#FF5A0A]">{{ $order->order_code }}</span>
            </div>

            <div class="mt-4 space-y-2.5 rounded-2xl bg-[#FFF0CE] p-4">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-[#073D2B]"><strong>{{ $item->quantity }}x</strong> {{ $item->item_name }}</span>
                        <span class="font-semibold text-[#FF5A0A]">{{ $item->formattedSubtotal() }}</span>
                    </div>
                @endforeach
                @if($order->customer_note)
                    <p class="border-t border-[#E9D4A6] pt-2 text-xs text-[#5D5B4B]">Catatan: {{ $order->customer_note }}</p>
                @endif
                <div class="flex items-center justify-between border-t border-[#E9D4A6] pt-3">
                    <span class="text-sm font-bold text-[#073D2B]">Total Tagihan</span>
                    <span class="text-xl font-extrabold text-[#FF5A0A]">{{ $order->formattedTotal() }}</span>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                {{-- Option 1: QRIS --}}
                <button
                    type="button"
                    onclick="showQrisModal()"
                    class="group flex flex-col items-center rounded-3xl border-2 border-[#E9D4A6] bg-white p-6 text-center transition hover:border-[#FF5A0A] hover:bg-[#FFF0CE]"
                >
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#FCE6B8] text-[#FF5A0A] transition group-hover:bg-[#FF5A0A] group-hover:text-white">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-9 w-9">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <path d="M14 14h3v3h-3zM17 17h4v4h-4zM14 20h2"/>
                        </svg>
                    </span>
                    <span class="mt-4 text-lg font-bold text-[#073D2B]">QRIS</span>
                    <span class="mt-1 text-xs leading-relaxed text-[#5D5B4B]">Bayar langsung via e-wallet/m-banking. Pesanan langsung masuk ke dapur.</span>
                </button>

                {{-- Option 2: Bayar di Kasir --}}
                <form method="POST" action="{{ route('customer.payment.process', ['table' => $table, 'order' => $order]) }}" class="h-full">
                    @csrf
                    <input type="hidden" name="payment_method" value="cash">
                    <button
                        type="submit"
                        class="group flex h-full w-full flex-col items-center rounded-3xl border-2 border-[#E9D4A6] bg-white p-6 text-center transition hover:border-[#FF5A0A] hover:bg-[#FFF0CE]"
                    >
                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#FCE6B8] text-[#FF5A0A] transition group-hover:bg-[#FF5A0A] group-hover:text-white">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-9 w-9">
                                <rect x="2" y="6" width="20" height="12" rx="2"/>
                                <circle cx="12" cy="12" r="2.5"/>
                                <path d="M6 12h.01M18 12h.01"/>
                            </svg>
                        </span>
                        <span class="mt-4 text-lg font-bold text-[#073D2B]">Bayar di Kasir</span>
                        <span class="mt-1 text-xs leading-relaxed text-[#5D5B4B]">Bayar tunai di meja kasir. Pesanan masuk waiting list dapur setelah dikonfirmasi kasir.</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- QRIS Simulation Modal --}}
    <div id="qris-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-sm rounded-3xl bg-white p-6 text-center shadow-2xl">
            <div class="flex items-center justify-between">
                <span class="rounded-full bg-[#FCE6B8] px-3 py-1 text-xs font-bold text-[#FF5A0A]">Pembayaran QRIS</span>
                <button type="button" onclick="hideQrisModal()" class="text-xs font-semibold text-[#6B5E48] hover:text-[#073D2B]">Tutup</button>
            </div>

            <p class="mt-4 text-sm font-semibold text-[#073D2B]">Scan QRIS Resto Kita</p>
            <p class="text-xs text-[#6B5E48]">Total: <strong class="text-[#FF5A0A]">{{ $order->formattedTotal() }}</strong></p>

            <div class="mx-auto mt-4 inline-block rounded-2xl border border-[#E9D4A6] bg-white p-3 shadow-sm">
                {!! $qrisSvg !!}
            </div>

            <p class="mt-3 text-xs text-[#5D5B4B]">Setelah selesai memindai QRIS, tekan tombol konfirmasi di bawah ini.</p>

            <form method="POST" action="{{ route('customer.payment.process', ['table' => $table, 'order' => $order]) }}" class="mt-4">
                @csrf
                <input type="hidden" name="payment_method" value="qris">
                <button type="submit" class="w-full rounded-2xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                    Konfirmasi Pembayaran QRIS
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function showQrisModal() {
        const modal = document.getElementById('qris-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function hideQrisModal() {
        const modal = document.getElementById('qris-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
