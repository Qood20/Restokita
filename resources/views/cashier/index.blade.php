@extends('layouts.cashier')

@section('title', 'Pesanan Masuk Kasir')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#2D211B]">Pesanan Masuk</h1>
            <p class="text-sm text-[#6E5A4C]">Pantau pembayaran QRIS langsung & konfirmasi pembayaran tunai di kasir.</p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full border border-[#DFD1C3] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#6E5A4C]">
            <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
            Sinkronisasi Otomatis Aktif
        </span>
    </div>

    {{-- Summary Strip --}}
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-amber-200 bg-white p-4 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Menunggu Konfirmasi Tunai</p>
            <p id="stat-pending-cash" class="mt-1.5 text-2xl font-extrabold text-amber-700">{{ $stats['pending_cash_count'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#E8DDD1] bg-white p-4 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C7565]">QRIS Lunas Hari Ini</p>
            <p id="stat-qris-paid" class="mt-1.5 text-2xl font-extrabold text-[#2D211B]">{{ $stats['qris_paid_today'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#E8DDD1] bg-white p-4 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C7565]">Tunai Terkonfirmasi</p>
            <p id="stat-cash-paid" class="mt-1.5 text-2xl font-extrabold text-[#2D211B]">{{ $stats['cash_paid_today'] }}</p>
        </div>
        <div class="rounded-2xl border border-[#E8DDD1] bg-white p-4 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#8C7565]">Omzet Lunas Hari Ini</p>
            <p id="stat-today-revenue" class="mt-1.5 text-2xl font-extrabold text-[#6B4423]">{{ $stats['today_revenue_formatted'] }}</p>
        </div>
    </div>

    <div
        id="ready-delivery-alert"
        class="mt-5 rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900"
        @if($readyForDeliveryOrders->isEmpty()) hidden @endif
    >
        <p class="font-bold">Pesanan siap diantar</p>
        <ul id="ready-delivery-list" class="mt-1 list-inside list-disc">
            @foreach($readyForDeliveryOrders as $readyOrder)
                <li>Pesanan {{ $readyOrder->table->name }} ({{ $readyOrder->order_code }}) siap diantar.</li>
            @endforeach
        </ul>
        <p class="mt-1 text-xs">Tandai selesai pada pesanan setelah makanan benar-benar diantar.</p>
    </div>

    {{-- Filter Tabs --}}
    <div class="mt-6 flex flex-wrap gap-2 border-b border-[#E5D8CA] pb-3">
        @foreach([
            'all' => 'Semua Pesanan',
            'qris' => 'QRIS (Langsung)',
            'cash' => 'Tunai (dari Kasir)',
            'pending' => 'Menunggu Konfirmasi',
        ] as $key => $label)
            <a
                href="{{ route('cashier.index', ['filter' => $key]) }}"
                class="rounded-xl px-4 py-2 text-xs font-bold transition {{ $filter === $key ? 'bg-[#6B4423] text-white shadow-xs' : 'bg-white text-[#6E5A4C] hover:bg-[#EFE6DC]' }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Cashier Confirmation Reminder Banner --}}
    <div class="mt-5 flex flex-col gap-2 rounded-2xl border border-amber-300/70 bg-amber-50 px-4 py-3 text-sm text-amber-900 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-2.5">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-500 text-xs font-bold text-white">!</span>
            <span>Untuk pesanan <strong>tunai</strong>, silakan klik <strong>Konfirmasi</strong> setelah pelanggan membayar di kasir agar masuk ke <em>Waiting List</em> dapur.</span>
        </div>
    </div>

    {{-- Orders Ledger Table --}}
    <div class="mt-5 overflow-hidden rounded-3xl border border-[#E8DDD1] bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#EFE6DC] text-left text-sm">
                <thead class="bg-[#FAF7F4] text-xs font-bold uppercase tracking-wider text-[#7C6657]">
                    <tr>
                        <th class="px-4 py-3.5">No</th>
                        <th class="px-4 py-3.5">Meja & Kode</th>
                        <th class="px-4 py-3.5">Menu Pesanan</th>
                        <th class="px-4 py-3.5">Waktu</th>
                        <th class="px-4 py-3.5">Metode</th>
                        <th class="px-4 py-3.5">Total</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="cashier-orders-body" class="divide-y divide-[#F3ECE4]">
                    @forelse($orders as $index => $order)
                        @php($isPendingCash = $order->payment_method === \App\Enums\PaymentMethod::Cash && $order->payment_status === \App\Enums\PaymentStatus::Pending)
                        @php($isReadyForDelivery = $order->kitchen_status === \App\Enums\KitchenStatus::Ready)
                        <tr class="{{ $isPendingCash ? 'bg-amber-50/70' : ($isReadyForDelivery ? 'bg-emerald-50/70' : 'bg-white') }} transition hover:bg-[#FAF7F4]">
                            <td class="px-4 py-3.5 font-semibold text-[#6E5A4C]">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-lg bg-[#F5EDE4] px-2.5 py-1 text-xs font-bold text-[#6B4423]">{{ $order->table->name }}</span>
                                <span class="mt-1 block font-mono text-[11px] text-[#8C7565]">{{ $order->order_code }}</span>
                            </td>
                            <td class="px-4 py-3.5 font-medium text-[#2D211B]">
                                {{ $order->itemsSummary() }}
                                @if($order->customer_note)
                                    <span class="mt-0.5 block text-xs text-[#8C7565]">Catatan: {{ $order->customer_note }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs text-[#6E5A4C]">
                                {{ ($order->paid_at ?? $order->ordered_at)->format('H:i') }}
                                <span class="block text-[10px] text-[#9B8576]">{{ $order->paid_at ? 'Bayar' : 'Pesan' }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $order->payment_method === \App\Enums\PaymentMethod::Qris ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $order->payment_method?->label() ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-bold text-[#2D211B]">
                                {{ $order->formattedTotal() }}
                                <span class="mt-1 block text-[11px] font-medium text-[#8C7565]">Biaya bahan: {{ $order->formattedIngredientCost() }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($isPendingCash)
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">Menunggu Konfirmasi</span>
                                @elseif($isReadyForDelivery)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800">Siap Diantar</span>
                                @else
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800">{{ $order->kitchen_status->label() }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                @if($isPendingCash)
                                    <div class="inline-flex items-center gap-2">
                                        <form method="POST" action="{{ route('cashier.orders.confirm', $order) }}">
                                            @csrf
                                            <button type="submit" class="rounded-xl bg-[#6B4423] px-3.5 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-[#4E3018]">
                                                Konfirmasi
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('cashier.orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan tunai ini?')">
                                            @csrf
                                            <button type="submit" class="rounded-xl border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                                Batal
                                            </button>
                                        </form>
                                    </div>
                                @elseif($isReadyForDelivery)
                                    <form method="POST" action="{{ route('cashier.orders.complete-delivery', $order) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-emerald-800">
                                            Selesai Diantar
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-semibold text-emerald-700">Lunas & Masuk Dapur</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-sm text-[#8C7565]">
                                Belum ada pesanan masuk pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const feedUrl = @json(route('cashier.feed', ['filter' => $filter]));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const readyDeliveryAlert = document.getElementById('ready-delivery-alert');
    const readyDeliveryList = document.getElementById('ready-delivery-list');

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    async function refreshCashierFeed() {
        try {
            const response = await fetch(feedUrl, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) return;
            const data = await response.json();

            document.getElementById('stat-pending-cash').textContent = data.stats.pending_cash_count;
            document.getElementById('stat-qris-paid').textContent = data.stats.qris_paid_today;
            document.getElementById('stat-cash-paid').textContent = data.stats.cash_paid_today;
            document.getElementById('stat-today-revenue').textContent = data.stats.today_revenue_formatted;

            readyDeliveryAlert.hidden = data.ready_for_delivery_orders.length === 0;
            readyDeliveryList.innerHTML = data.ready_for_delivery_orders.map((order) =>
                `<li>Pesanan ${escapeHtml(order.table_name)} (${escapeHtml(order.order_code)}) siap diantar.</li>`
            ).join('');

            const tbody = document.getElementById('cashier-orders-body');
            if (data.orders.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="px-4 py-12 text-center text-sm text-[#8C7565]">Belum ada pesanan masuk pada filter ini.</td></tr>';
                return;
            }

            tbody.innerHTML = data.orders.map((order, idx) => {
                const isPendingCash = order.payment_method === 'cash' && order.payment_status === 'pending';
                const isReadyForDelivery = order.kitchen_status === 'ready';
                const rowBg = isPendingCash ? 'bg-amber-50/70' : (isReadyForDelivery ? 'bg-emerald-50/70' : 'bg-white');
                const methodBadge = order.payment_method === 'qris'
                    ? 'bg-sky-100 text-sky-800'
                    : 'bg-amber-100 text-amber-800';
                const statusBadge = isPendingCash
                    ? '<span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">Menunggu Konfirmasi</span>'
                    : `<span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800">${escapeHtml(order.kitchen_status_label)}</span>`;
                const actionHtml = isPendingCash
                    ? `<div class="inline-flex items-center gap-2">
                        <form method="POST" action="${order.confirm_url}">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <button type="submit" class="rounded-xl bg-[#6B4423] px-3.5 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-[#4E3018]">Konfirmasi</button>
                        </form>
                        <form method="POST" action="${order.cancel_url}">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <button type="submit" class="rounded-xl border border-red-200 bg-white px-2.5 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">Batal</button>
                        </form>
                       </div>`
                    : isReadyForDelivery
                        ? `<form method="POST" action="${order.complete_delivery_url}">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <button type="submit" class="rounded-xl bg-emerald-700 px-3.5 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-emerald-800">Selesai Diantar</button>
                           </form>`
                        : '<span class="text-xs font-semibold text-emerald-700">Lunas & Masuk Dapur</span>';

                const noteHtml = order.customer_note
                    ? `<span class="mt-0.5 block text-xs text-[#8C7565]">Catatan: ${escapeHtml(order.customer_note)}</span>`
                    : '';

                return `
                    <tr class="${rowBg} transition hover:bg-[#FAF7F4]">
                        <td class="px-4 py-3.5 font-semibold text-[#6E5A4C]">${idx + 1}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex rounded-lg bg-[#F5EDE4] px-2.5 py-1 text-xs font-bold text-[#6B4423]">${escapeHtml(order.table_name)}</span>
                            <span class="mt-1 block font-mono text-[11px] text-[#8C7565]">${escapeHtml(order.order_code)}</span>
                        </td>
                        <td class="px-4 py-3.5 font-medium text-[#2D211B]">${escapeHtml(order.items_summary)}${noteHtml}</td>
                        <td class="px-4 py-3.5 font-mono text-xs text-[#6E5A4C]">
                            ${escapeHtml(order.paid_time || order.ordered_time)}
                            <span class="block text-[10px] text-[#9B8576]">${order.paid_time ? 'Bayar' : 'Pesan'}</span>
                        </td>
                        <td class="px-4 py-3.5"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold ${methodBadge}">${escapeHtml(order.payment_method_label)}</span></td>
                        <td class="px-4 py-3.5 font-bold text-[#2D211B]">
                            ${escapeHtml(order.total_formatted)}
                            <span class="mt-1 block text-[11px] font-medium text-[#8C7565]">Biaya bahan: ${escapeHtml(order.ingredient_cost_formatted)}</span>
                        </td>
                        <td class="px-4 py-3.5">${statusBadge}</td>
                        <td class="px-4 py-3.5 text-right">${actionHtml}</td>
                    </tr>
                `;
            }).join('');
        } catch (e) {
            // Retry on next cycle
        }
    }

    setInterval(refreshCashierFeed, 4000);
</script>
@endpush
