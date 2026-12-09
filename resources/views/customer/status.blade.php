@extends('layouts.customer')

@section('title', 'Status Pesanan — ' . $order->order_code)

@section('content')
    @php
        $isPaid = $order->payment_status === \App\Enums\PaymentStatus::Paid;
        $isCashPending = $order->payment_method === \App\Enums\PaymentMethod::Cash && $order->payment_status === \App\Enums\PaymentStatus::Pending;
    @endphp

    <div class="mx-auto max-w-2xl space-y-5">
        {{-- Notification Card matching Main Flow 4a / 4b --}}
        <div id="status-banner" class="rounded-3xl border p-6 text-center shadow-sm {{ $isPaid ? 'border-emerald-200 bg-white' : 'border-amber-200 bg-white' }}">
            <div id="banner-icon" class="mx-auto flex h-16 w-16 items-center justify-center rounded-full {{ $isPaid ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" class="h-8 w-8">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>

            <h1 id="banner-title" class="mt-4 text-xl font-bold text-[#073D2B] sm:text-2xl">
                @if($isPaid)
                    Pembayaran Berhasil!
                @elseif($isCashPending)
                    Menunggu Pembayaran di Kasir
                @else
                    Status Pesanan {{ $order->order_code }}
                @endif
            </h1>

            <p id="banner-desc" class="mt-2 text-sm text-[#5D5B4B]">
                @if($isPaid)
                    Pesanan akan segera diantar sesuai urutan waktu pembayaran.
                @elseif($isCashPending)
                    Pesanan akan diproses dan masuk ke waiting list dapur setelah pembayaran tunai dikonfirmasi di kasir.
                @else
                    Pesanan Anda sedang dipantau secara otomatis.
                @endif
            </p>

            @if($isCashPending)
                <div id="cash-code-box" class="mx-auto mt-4 max-w-xs rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-800">Tunjukkan ke Kasir</p>
                    <p class="mt-0.5 font-mono text-lg font-extrabold text-[#073D2B]">{{ $order->order_code }}</p>
                    <p class="text-xs font-bold text-[#FF5A0A]">{{ $order->formattedTotal() }}</p>
                </div>
            @endif

            @if($paymentNotification)
                <button
                    type="button"
                    onclick="document.getElementById('order-tracker').scrollIntoView({ behavior: 'smooth' })"
                    class="mt-5 inline-flex items-center justify-center rounded-2xl bg-[#FF5A0A] px-8 py-2.5 text-sm font-bold text-white transition hover:bg-[#D94800]"
                >
                    {{ $paymentNotification === 'qris' ? 'Oke' : 'Baik' }}
                </button>
            @endif
        </div>

        {{-- Live Tracker Card --}}
        <div id="order-tracker" class="rounded-3xl border border-[#E9D4A6] bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#F2DFAF] pb-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#74694F]">Pemantauan Dapur Real-Time</p>
                    <h2 class="text-lg font-bold text-[#073D2B]">{{ $order->order_code }} &bull; {{ $table->name }}</h2>
                </div>
                <div class="flex items-center gap-2">
                    <span id="live-queue-badge" class="{{ $queuePosition ? '' : 'hidden' }} rounded-full bg-[#FF5A0A] px-3.5 py-1 text-xs font-bold text-white">
                        Antrian Dapur #<span id="live-queue-number">{{ $queuePosition }}</span>
                    </span>
                    <span id="live-status-pill" class="rounded-full px-3.5 py-1 text-xs font-bold {{ $isPaid ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $order->kitchen_status->label() }}
                    </span>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @php
                    $stages = [
                        'awaiting_payment' => 'Pembayaran',
                        'waiting_list' => 'Waiting List',
                        'processing' => 'Diproses',
                        'ready' => 'Siap Diantar',
                    ];
                @endphp
                @foreach($stages as $key => $label)
                    <div data-stage="{{ $key }}" class="stage-step rounded-2xl border border-[#E9D4A6] bg-[#FFF0CE] p-3 text-center">
                        <p class="text-xs font-bold text-[#5D5B4B]">{{ $label }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 space-y-2 rounded-2xl bg-[#FFF0CE] p-4">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between text-sm">
                        <span><strong>{{ $item->quantity }}x</strong> {{ $item->item_name }}</span>
                        <span class="font-semibold text-[#FF5A0A]">{{ $item->formattedSubtotal() }}</span>
                    </div>
                @endforeach
                <div class="flex items-center justify-between border-t border-[#E9D4A6] pt-2.5 text-sm font-bold">
                    <span>Metode: <span id="live-method">{{ $order->payment_method?->label() ?? '-' }}</span></span>
                    <span>Total: {{ $order->formattedTotal() }}</span>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 text-xs text-[#74694F]">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                    Status diperbarui otomatis
                </span>
                <a href="{{ route('customer.menu', $table) }}" class="rounded-xl border border-[#D7C18F] bg-white px-4 py-2 text-xs font-bold text-[#FF5A0A] transition hover:bg-[#FCE6B8]">
                    Pesan Tambahan
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const statusJsonUrl = @json(route('customer.status.json', ['table' => $table, 'order' => $order]));
    const stageOrder = ['awaiting_payment', 'waiting_list', 'processing', 'ready', 'completed'];

    function highlightStages(currentStage) {
        const currentIndex = stageOrder.indexOf(currentStage);
        document.querySelectorAll('.stage-step').forEach((el) => {
            const idx = stageOrder.indexOf(el.dataset.stage);
            el.classList.remove('border-[#FF5A0A]', 'bg-[#FF5A0A]', 'text-white', 'border-emerald-500', 'bg-emerald-50');
            const label = el.querySelector('p');
            label.classList.remove('text-white', 'text-emerald-800', 'text-[#5D5B4B]');

            if (idx < currentIndex) {
                el.classList.add('border-emerald-500', 'bg-emerald-50');
                label.classList.add('text-emerald-800');
            } else if (idx === currentIndex) {
                el.classList.add('border-[#FF5A0A]', 'bg-[#FF5A0A]');
                label.classList.add('text-white');
            } else {
                label.classList.add('text-[#5D5B4B]');
            }
        });
    }

    highlightStages(@json($order->kitchen_status->value));

    async function pollOrderStatus() {
        try {
            const response = await fetch(statusJsonUrl, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) return;
            const data = await response.json();

            document.getElementById('live-status-pill').textContent = data.kitchen_status_label;
            if (data.payment_method_label) {
                document.getElementById('live-method').textContent = data.payment_method_label;
            }

            const queueBadge = document.getElementById('live-queue-badge');
            const queueNum = document.getElementById('live-queue-number');
            if (data.queue_position) {
                queueNum.textContent = data.queue_position;
                queueBadge.classList.remove('hidden');
            } else {
                queueBadge.classList.add('hidden');
            }

            if (data.payment_status === 'paid') {
                document.getElementById('banner-title').textContent = 'Pembayaran Berhasil!';
                document.getElementById('banner-desc').textContent = data.kitchen_status === 'ready'
                    ? 'Pesanan Anda sudah siap dan akan segera diantar ke meja!'
                    : 'Pesanan Anda berada di antrian dapur sesuai waktu pembayaran (' + (data.paid_at || '') + ').';

                const icon = document.getElementById('banner-icon');
                icon.classList.remove('bg-amber-100', 'text-amber-600');
                icon.classList.add('bg-emerald-100', 'text-emerald-600');

                const pill = document.getElementById('live-status-pill');
                pill.classList.remove('bg-amber-100', 'text-amber-800');
                pill.classList.add('bg-emerald-100', 'text-emerald-800');

                const cashBox = document.getElementById('cash-code-box');
                if (cashBox) cashBox.classList.add('hidden');
            }

            highlightStages(data.kitchen_status);
        } catch (e) {
            // Silent retry on transient network hiccup
        }
    }

    setInterval(pollOrderStatus, 4000);
</script>
@endpush
