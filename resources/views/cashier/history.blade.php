@extends('layouts.cashier')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#1E241E]">Riwayat Transaksi Lunas</h1>
            <p class="text-sm text-[#5A635A]">Daftar semua pesanan yang sudah dibayar via QRIS maupun dikonfirmasi tunai di kasir.</p>
        </div>
        <div class="rounded-2xl border border-[#E8E6DF] bg-white px-4 py-2.5 text-right shadow-xs">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-[#5A635A]">Total Hari Ini ({{ $todayCount }} transaksi)</p>
            <p class="text-lg font-extrabold text-[#2D5A27]">Rp{{ number_format($todayTotal, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-3xl border border-[#E8E6DF] bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E8E6DF] text-left text-sm">
                <thead class="bg-[#FAF8F5] text-xs font-bold uppercase tracking-wider text-[#5A635A]">
                    <tr>
                        <th class="px-4 py-3.5">Kode</th>
                        <th class="px-4 py-3.5">Meja</th>
                        <th class="px-4 py-3.5">Menu</th>
                        <th class="px-4 py-3.5">Metode</th>
                        <th class="px-4 py-3.5">Waktu Bayar</th>
                        <th class="px-4 py-3.5">Total</th>
                        <th class="px-4 py-3.5">Biaya Bahan</th>
                        <th class="px-4 py-3.5">Status Dapur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#FAF8F5]">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-3.5 font-mono text-xs font-bold text-[#2D5A27]">{{ $order->order_code }}</td>
                            <td class="px-4 py-3.5 font-semibold">{{ $order->table->name }}</td>
                            <td class="px-4 py-3.5">{{ $order->itemsSummary() }}</td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $order->payment_method === \App\Enums\PaymentMethod::Qris ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $order->payment_method?->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs text-[#5A635A]">{{ $order->paid_at?->format('d/m H:i:s') }}</td>
                            <td class="px-4 py-3.5 font-bold">{{ $order->formattedTotal() }}</td>
                            <td class="px-4 py-3.5 font-semibold text-[#2D5A27]">{{ $order->formattedIngredientCost() }}</td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-full bg-[#FAF8F5] px-2.5 py-1 text-xs font-bold text-[#2D5A27]">{{ $order->kitchen_status->label() }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-sm text-[#5A635A]">Belum ada transaksi lunas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="border-t border-[#E8E6DF] px-4 py-3">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
