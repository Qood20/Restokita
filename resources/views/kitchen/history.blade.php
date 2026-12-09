@extends('layouts.kitchen')

@section('title', 'Riwayat Pesanan Dapur')

@section('content')
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-white">Riwayat Pesanan Selesai</h1>
        <p class="mt-1 text-sm text-stone-400">Daftar pesanan yang telah selesai dimasak dan diantarkan ke meja.</p>
    </div>

    <div class="mt-6 overflow-hidden rounded-3xl border border-[#104C36] bg-[#083A2B] shadow-xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#104C36] text-left text-sm">
                <thead class="bg-[#062F21] text-xs font-bold uppercase tracking-wider text-stone-400">
                    <tr>
                        <th class="px-4 py-4">Kode</th>
                        <th class="px-4 py-4">Meja</th>
                        <th class="px-4 py-4">Menu</th>
                        <th class="px-4 py-4">Metode</th>
                        <th class="px-4 py-4">Waktu Bayar</th>
                        <th class="px-4 py-4">Waktu Selesai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#0E412F]">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-3.5 font-mono text-xs font-bold text-amber-300">{{ $order->order_code }}</td>
                            <td class="px-4 py-3.5 font-semibold text-white">{{ $order->table->name }}</td>
                            <td class="px-4 py-3.5 text-stone-200">{{ $order->itemsSummary() }}</td>
                            <td class="px-4 py-3.5 text-xs font-semibold text-stone-300">{{ $order->payment_method?->label() }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs text-stone-300">{{ $order->paid_at?->format('d/m H:i:s') }}</td>
                            <td class="px-4 py-3.5 font-mono text-xs text-emerald-300">{{ $order->completed_at?->format('d/m H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-stone-400">Belum ada pesanan selesai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="border-t border-[#104C36] px-4 py-3">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
