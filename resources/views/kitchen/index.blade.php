@extends('layouts.kitchen')

@section('title', 'Daftar Pesanan Dapur')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-white">Daftar Pesanan (Urutan Waktu Pembayaran)</h1>
            <p class="mt-1 text-sm text-stone-400">Hanya pesanan yang sudah lunas (QRIS atau Tunai terkonfirmasi kasir) yang masuk ke antrian dapur.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <span id="kds-clock" class="rounded-xl border border-[#332924] bg-[#211B18] px-3.5 py-1.5 font-mono text-xs font-bold text-amber-300">--:--:--</span>
            <span class="inline-flex items-center gap-2 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-1.5 text-xs font-semibold text-emerald-300">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                Live Antrian
            </span>
        </div>
    </div>

    {{-- Kitchen Queue Table --}}
    <div class="mt-6 overflow-hidden rounded-3xl border border-[#332924] bg-[#211B18] shadow-xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#332924] text-left text-sm">
                <thead class="bg-[#1A1512] text-xs font-bold uppercase tracking-wider text-stone-400">
                    <tr>
                        <th class="px-4 py-4">No</th>
                        <th class="px-4 py-4">Meja</th>
                        <th class="px-4 py-4">Menu Pesanan</th>
                        <th class="px-4 py-4">Metode</th>
                        <th class="px-4 py-4">Waktu Bayar</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4 text-right">Aksi Dapur</th>
                    </tr>
                </thead>
                <tbody id="kitchen-queue-body" class="divide-y divide-[#2E2520]">
                    @forelse($orders as $index => $order)
                        @php
                            $statusBadge = match ($order->kitchen_status) {
                                \App\Enums\KitchenStatus::WaitingList => 'bg-amber-400/20 text-amber-300 ring-1 ring-amber-400/40',
                                \App\Enums\KitchenStatus::Processing => 'bg-sky-400/20 text-sky-300 ring-1 ring-sky-400/40',
                                \App\Enums\KitchenStatus::Ready => 'bg-emerald-400/20 text-emerald-300 ring-1 ring-emerald-400/40',
                                default => 'bg-stone-700 text-stone-300',
                            };
                            $actionStyle = match ($order->kitchen_status) {
                                \App\Enums\KitchenStatus::WaitingList => 'bg-amber-500 text-[#1A1512] hover:bg-amber-400',
                                \App\Enums\KitchenStatus::Processing => 'bg-emerald-500 text-[#1A1512] hover:bg-emerald-400',
                                \App\Enums\KitchenStatus::Ready => 'bg-stone-200 text-[#1A1512] hover:bg-white',
                                default => 'bg-stone-600 text-white',
                            };
                        @endphp
                        <tr class="transition hover:bg-[#2A221E]">
                            <td class="px-4 py-4">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#161210] font-mono text-sm font-extrabold text-amber-300">
                                    #{{ $index + 1 }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-xl bg-[#332924] px-3 py-1.5 text-xs font-bold text-white">{{ $order->table->name }}</span>
                                <span class="mt-1 block font-mono text-[11px] text-stone-400">{{ $order->order_code }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <ul class="space-y-1">
                                    @foreach($order->items as $item)
                                        <li class="text-sm font-semibold text-[#FAF4ED]">
                                            <span class="font-mono text-amber-300">{{ $item->quantity }}x</span> {{ $item->item_name }}
                                        </li>
                                    @endforeach
                                </ul>
                                @if($order->customer_note)
                                    <p class="mt-1.5 inline-block rounded-lg bg-amber-500/15 px-2.5 py-1 text-xs font-medium text-amber-200">
                                        Catatan: {{ $order->customer_note }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $order->payment_method === \App\Enums\PaymentMethod::Qris ? 'bg-sky-500/20 text-sky-300' : 'bg-amber-500/20 text-amber-300' }}">
                                    {{ $order->payment_method?->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-4 font-mono text-sm font-bold text-stone-200">
                                {{ $order->paid_at?->format('H:i:s') }}
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusBadge }}">
                                    {{ $order->kitchen_status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                @if($order->kitchen_status->nextActionLabel())
                                    <form method="POST" action="{{ route('kitchen.orders.advance', $order) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl px-4 py-2.5 text-xs font-extrabold shadow-sm transition {{ $actionStyle }}">
                                            {{ $order->kitchen_status->nextActionLabel() }}
                                        </button>
                                    </form>
                                @elseif($order->kitchen_status === \App\Enums\KitchenStatus::Ready)
                                    <span class="text-xs font-semibold text-amber-300">Menunggu konfirmasi kasir apakah sudah diantar.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-14 text-center text-sm text-stone-400">
                                Belum ada pesanan lunas di antrian dapur saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Bottom 3-Stage Visual Pipeline matching Reference Image --}}
    <section class="mt-6 rounded-3xl border border-[#332924] bg-[#211B18] p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="flex items-center justify-between rounded-2xl border border-amber-400/25 bg-[#1A1512] p-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-400/15 text-amber-300">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                            <circle cx="12" cy="12" r="9"/>
                            <polyline points="12 7 12 12 15 14"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Tahap 1</p>
                        <p class="text-sm font-bold text-white">Waiting List (Menunggu)</p>
                    </div>
                </div>
                <span id="count-waiting-list" class="font-mono text-2xl font-extrabold text-amber-300">{{ $counts['waiting_list'] }}</span>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-sky-400/25 bg-[#1A1512] p-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-sky-400/15 text-sky-300">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6">
                            <path d="M12 2v4M4.93 4.93l2.83 2.83M2 12h4M19.07 4.93l-2.83 2.83M22 12h-4"/>
                            <circle cx="12" cy="14" r="5"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Tahap 2</p>
                        <p class="text-sm font-bold text-white">Diproses (Dimasak)</p>
                    </div>
                </div>
                <span id="count-processing" class="font-mono text-2xl font-extrabold text-sky-300">{{ $counts['processing'] }}</span>
            </div>

            <div class="flex items-center justify-between rounded-2xl border border-emerald-400/25 bg-[#1A1512] p-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-400/15 text-emerald-300">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" class="h-6 w-6">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Tahap 3</p>
                        <p class="text-sm font-bold text-white">Siap Diantar</p>
                    </div>
                </div>
                <span id="count-ready" class="font-mono text-2xl font-extrabold text-emerald-300">{{ $counts['ready'] }}</span>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const kdsFeedUrl = @json(route('kitchen.feed'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function updateClock() {
        const now = new Date();
        document.getElementById('kds-clock').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
    }
    updateClock();
    setInterval(updateClock, 1000);

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    async function refreshKitchenFeed() {
        try {
            const response = await fetch(kdsFeedUrl, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) return;
            const data = await response.json();

            document.getElementById('count-waiting-list').textContent = data.counts.waiting_list;
            document.getElementById('count-processing').textContent = data.counts.processing;
            document.getElementById('count-ready').textContent = data.counts.ready;

            const tbody = document.getElementById('kitchen-queue-body');
            if (data.orders.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="px-4 py-14 text-center text-sm text-stone-400">Belum ada pesanan lunas di antrian dapur saat ini.</td></tr>';
                return;
            }

            tbody.innerHTML = data.orders.map((order) => {
                const statusBadge = {
                    waiting_list: 'bg-amber-400/20 text-amber-300 ring-1 ring-amber-400/40',
                    processing: 'bg-sky-400/20 text-sky-300 ring-1 ring-sky-400/40',
                    ready: 'bg-emerald-400/20 text-emerald-300 ring-1 ring-emerald-400/40',
                }[order.kitchen_status] || 'bg-stone-700 text-stone-300';

                const actionStyle = {
                    waiting_list: 'bg-amber-500 text-[#1A1512] hover:bg-amber-400',
                    processing: 'bg-emerald-500 text-[#1A1512] hover:bg-emerald-400',
                    ready: 'bg-stone-200 text-[#1A1512] hover:bg-white',
                }[order.kitchen_status] || 'bg-stone-600 text-white';

                const methodBadge = order.payment_method === 'qris'
                    ? 'bg-sky-500/20 text-sky-300'
                    : 'bg-amber-500/20 text-amber-300';

                const itemsHtml = order.items.map((item) =>
                    `<li class="text-sm font-semibold text-[#FAF4ED]"><span class="font-mono text-amber-300">${item.quantity}x</span> ${escapeHtml(item.name)}</li>`
                ).join('');

                const noteHtml = order.customer_note
                    ? `<p class="mt-1.5 inline-block rounded-lg bg-amber-500/15 px-2.5 py-1 text-xs font-medium text-amber-200">Catatan: ${escapeHtml(order.customer_note)}</p>`
                    : '';

                const actionHtml = order.next_action_label
                    ? `<form method="POST" action="${order.advance_url}">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <button type="submit" class="rounded-xl px-4 py-2.5 text-xs font-extrabold shadow-sm transition ${actionStyle}">${escapeHtml(order.next_action_label)}</button>
                       </form>`
                    : order.kitchen_status === 'ready'
                        ? '<span class="text-xs font-semibold text-amber-300">Menunggu konfirmasi kasir apakah sudah diantar.</span>'
                        : '';

                return `
                    <tr class="transition hover:bg-[#2A221E]">
                        <td class="px-4 py-4">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-[#161210] font-mono text-sm font-extrabold text-amber-300">#${order.queue_number}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="inline-flex rounded-xl bg-[#332924] px-3 py-1.5 text-xs font-bold text-white">${escapeHtml(order.table_name)}</span>
                            <span class="mt-1 block font-mono text-[11px] text-stone-400">${escapeHtml(order.order_code)}</span>
                        </td>
                        <td class="px-4 py-4"><ul class="space-y-1">${itemsHtml}</ul>${noteHtml}</td>
                        <td class="px-4 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold ${methodBadge}">${escapeHtml(order.payment_method_label)}</span></td>
                        <td class="px-4 py-4 font-mono text-sm font-bold text-stone-200">${escapeHtml(order.paid_time)}</td>
                        <td class="px-4 py-4"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold ${statusBadge}">${escapeHtml(order.kitchen_status_label)}</span></td>
                        <td class="px-4 py-4 text-right">${actionHtml}</td>
                    </tr>
                `;
            }).join('');
        } catch (e) {
            // Retry on next cycle
        }
    }

    setInterval(refreshKitchenFeed, 4000);
</script>
@endpush
