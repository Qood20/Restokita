@extends('layouts.customer')

@section('title', 'Menu ' . $table->name)

@section('header-actions')
    @if($recentOrder && $recentOrder->kitchen_status !== \App\Enums\KitchenStatus::Completed && $recentOrder->kitchen_status !== \App\Enums\KitchenStatus::Cancelled)
        <a href="{{ route('customer.status', ['table' => $table, 'order' => $recentOrder]) }}" class="rounded-full bg-[#6B4423] px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#4E3018]">
            Status Pesanan ({{ $recentOrder->order_code }})
        </a>
    @endif
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-7 lg:grid-cols-12">
        {{-- Menu Section --}}
        <section class="lg:col-span-8">
            <div class="mb-5 rounded-3xl border border-[#E8DDD1] bg-gradient-to-r from-[#5C3A21] to-[#835431] p-5 text-white shadow-sm sm:p-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-200">Selamat Datang di Resto Kita</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">Menu Kami</h1>
                <p class="mt-1 text-sm text-amber-100/90">Pilih hidangan favorit untuk <strong>{{ $table->name }}</strong>, lalu lanjutkan ke pembayaran QRIS atau Kasir.</p>
            </div>

            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Kategori Menu">
                    <button type="button" data-filter="all" class="filter-tab rounded-full bg-[#6B4423] px-4 py-2 text-xs font-bold text-white transition">Semua</button>
                    <button type="button" data-filter="makanan" class="filter-tab rounded-full border border-[#DFD1C3] bg-white px-4 py-2 text-xs font-bold text-[#6E5A4C] transition hover:bg-[#F5EDE4]">Makanan</button>
                    <button type="button" data-filter="minuman" class="filter-tab rounded-full border border-[#DFD1C3] bg-white px-4 py-2 text-xs font-bold text-[#6E5A4C] transition hover:bg-[#F5EDE4]">Minuman</button>
                </div>

                <div class="relative w-full sm:w-60">
                    <input
                        id="menu-search"
                        type="search"
                        placeholder="Cari menu..."
                        class="w-full rounded-full border border-[#DFD1C3] bg-white py-2 pl-4 pr-3 text-sm text-[#2D211B] placeholder:text-[#A38F80] focus:border-[#6B4423] focus:outline-none"
                    >
                </div>
            </div>

            <div id="menu-grid" class="grid grid-cols-1 gap-4 pb-24 sm:grid-cols-2 lg:pb-6">
                @foreach($menuItems as $item)
                    <article
                        class="menu-card flex flex-col overflow-hidden rounded-3xl border border-[#E8DDD1] bg-white shadow-sm transition hover:shadow-md"
                        data-id="{{ $item->id }}"
                        data-name="{{ strtolower($item->name) }}"
                        data-title="{{ $item->name }}"
                        data-price="{{ $item->price }}"
                        data-category="{{ $item->category->value }}"
                    >
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-[#F5EDE4]">
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-full w-full object-cover">
                            <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-bold text-[#6B4423] backdrop-blur">
                                {{ $item->category->label() }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-4">
                            <div>
                                <h2 class="text-base font-bold text-[#2D211B]">{{ $item->name }}</h2>
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-[#7C6657]">{{ $item->description }}</p>
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-2">
                                <span class="text-base font-extrabold text-[#6B4423]">{{ $item->formattedPrice() }}</span>

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        onclick="updateCart({{ $item->id }}, -1)"
                                        class="qty-minus hidden h-8 w-8 items-center justify-center rounded-full border border-[#DFD1C3] bg-[#FAF7F4] text-base font-bold text-[#6B4423] transition hover:bg-[#EFE4D8]"
                                        aria-label="Kurangi {{ $item->name }}"
                                    >&minus;</button>
                                    <span class="qty-badge hidden min-w-[1.5rem] text-center text-sm font-bold text-[#2D211B]">0</span>
                                    <button
                                        type="button"
                                        onclick="updateCart({{ $item->id }}, 1)"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#6B4423] text-base font-bold text-white shadow-sm transition hover:bg-[#4E3018]"
                                        aria-label="Tambah {{ $item->name }}"
                                    >+</button>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Desktop Cart Panel --}}
        <aside class="hidden lg:col-span-4 lg:block">
            <div class="sticky top-24 rounded-3xl border border-[#E8DDD1] bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between border-b border-[#EFE6DC] pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-[#2D211B]">Keranjang Pesanan</h2>
                        <p class="text-xs text-[#7C6657]">{{ $table->name }} &bull; Pesan langsung tanpa antre</p>
                    </div>
                    <span id="desktop-item-count" class="rounded-full bg-[#F5EDE4] px-2.5 py-1 text-xs font-bold text-[#6B4423]">0 item</span>
                </div>

                <div id="desktop-cart-empty" class="py-10 text-center">
                    <p class="text-sm font-medium text-[#8C7565]">Belum ada menu dipilih.</p>
                    <p class="mt-1 text-xs text-[#A38F80]">Tekan tombol <strong>+</strong> pada menu untuk menambahkan ke keranjang.</p>
                </div>

                <div id="desktop-cart-list" class="hidden max-h-72 space-y-3 overflow-y-auto py-4"></div>

                <form id="order-form" method="POST" action="{{ route('customer.orders.store', $table) }}" class="mt-2 border-t border-[#EFE6DC] pt-4">
                    @csrf
                    <div id="form-hidden-inputs"></div>

                    <label for="customer_note" class="block text-xs font-semibold text-[#6E5A4C]">Catatan Pesanan (Opsional)</label>
                    <input
                        id="customer_note"
                        name="customer_note"
                        type="text"
                        maxlength="255"
                        placeholder="Contoh: tidak pedas, es sedikit..."
                        class="mt-1.5 w-full rounded-xl border border-[#DFD1C3] bg-[#FAF7F4] px-3 py-2 text-xs text-[#2D211B] focus:border-[#6B4423] focus:outline-none"
                    >

                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-sm font-medium text-[#6E5A4C]">Total Pembayaran</span>
                        <span id="desktop-cart-total" class="text-xl font-extrabold text-[#2D211B]">Rp0</span>
                    </div>

                    <button
                        id="desktop-submit-btn"
                        type="submit"
                        disabled
                        class="mt-4 w-full rounded-2xl bg-[#6B4423] px-4 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#4E3018] disabled:cursor-not-allowed disabled:bg-[#CBB9A8]"
                    >
                        Pesan Sekarang
                    </button>
                </form>
            </div>
        </aside>
    </div>

    {{-- Mobile Floating Cart Bar --}}
    <div id="mobile-cart-bar" class="fixed inset-x-0 bottom-0 z-40 hidden border-t border-[#E8DDD1] bg-white/95 p-3.5 shadow-xl backdrop-blur lg:hidden">
        <div class="mx-auto flex max-w-xl items-center justify-between gap-3">
            <div>
                <p id="mobile-item-count" class="text-xs font-semibold text-[#7C6657]">0 item dipilih</p>
                <p id="mobile-cart-total" class="text-lg font-extrabold text-[#2D211B]">Rp0</p>
            </div>
            <button
                type="button"
                onclick="openMobileCheckout()"
                class="rounded-2xl bg-[#6B4423] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#4E3018]"
            >
                Lihat Keranjang & Pesan
            </button>
        </div>
    </div>

    {{-- Mobile Cart Modal --}}
    <div id="mobile-cart-modal" class="fixed inset-0 z-50 hidden items-end justify-center bg-black/50 lg:hidden">
        <div class="w-full max-w-xl rounded-t-3xl bg-white p-5 shadow-2xl">
            <div class="flex items-center justify-between border-b border-[#EFE6DC] pb-3">
                <h2 class="text-lg font-bold text-[#2D211B]">Keranjang {{ $table->name }}</h2>
                <button type="button" onclick="closeMobileCheckout()" class="rounded-full bg-[#FAF7F4] px-3 py-1 text-xs font-bold text-[#6E5A4C]">Tutup</button>
            </div>
            <div id="mobile-cart-list" class="max-h-64 space-y-3 overflow-y-auto py-4"></div>
            <div class="border-t border-[#EFE6DC] pt-3">
                <label for="mobile_note" class="block text-xs font-semibold text-[#6E5A4C]">Catatan Pesanan (Opsional)</label>
                <input id="mobile_note" type="text" maxlength="255" placeholder="Contoh: sambal dipisah..." class="mt-1 w-full rounded-xl border border-[#DFD1C3] bg-[#FAF7F4] px-3 py-2 text-xs text-[#2D211B]">
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-sm font-medium text-[#6E5A4C]">Total</span>
                    <span id="mobile-modal-total" class="text-lg font-extrabold text-[#2D211B]">Rp0</span>
                </div>
                <button type="button" onclick="submitMobileOrder()" class="mt-3 w-full rounded-2xl bg-[#6B4423] px-4 py-3.5 text-sm font-bold text-white">
                    Pesan Sekarang
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const menuCatalog = {{ \Illuminate\Support\Js::from($menuCatalog) }};

    const cart = {};
    let activeCategory = 'all';

    function formatRupiah(amount) {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function updateCart(menuId, delta) {
        const nextQty = (cart[menuId] || 0) + delta;
        if (nextQty <= 0) {
            delete cart[menuId];
        } else {
            cart[menuId] = Math.min(nextQty, 50);
        }
        renderCart();
    }

    function renderCart() {
        let totalQty = 0;
        let totalPrice = 0;
        const entries = Object.entries(cart);

        entries.forEach(([id, qty]) => {
            const item = menuCatalog[id];
            if (item) {
                totalQty += qty;
                totalPrice += item.price * qty;
            }
        });

        document.querySelectorAll('.menu-card').forEach((card) => {
            const id = card.dataset.id;
            const qty = cart[id] || 0;
            const minusBtn = card.querySelector('.qty-minus');
            const qtyBadge = card.querySelector('.qty-badge');
            if (qty > 0) {
                minusBtn.classList.remove('hidden');
                minusBtn.classList.add('inline-flex');
                qtyBadge.classList.remove('hidden');
                qtyBadge.textContent = qty;
            } else {
                minusBtn.classList.add('hidden');
                minusBtn.classList.remove('inline-flex');
                qtyBadge.classList.add('hidden');
            }
        });

        const desktopEmpty = document.getElementById('desktop-cart-empty');
        const desktopList = document.getElementById('desktop-cart-list');
        const desktopCount = document.getElementById('desktop-item-count');
        const desktopTotal = document.getElementById('desktop-cart-total');
        const desktopSubmit = document.getElementById('desktop-submit-btn');
        const hiddenInputs = document.getElementById('form-hidden-inputs');

        const mobileBar = document.getElementById('mobile-cart-bar');
        const mobileCount = document.getElementById('mobile-item-count');
        const mobileTotal = document.getElementById('mobile-cart-total');
        const mobileList = document.getElementById('mobile-cart-list');
        const mobileModalTotal = document.getElementById('mobile-modal-total');

        desktopCount.textContent = totalQty + ' item';
        desktopTotal.textContent = formatRupiah(totalPrice);
        mobileCount.textContent = totalQty + ' item dipilih';
        mobileTotal.textContent = formatRupiah(totalPrice);
        mobileModalTotal.textContent = formatRupiah(totalPrice);

        hiddenInputs.innerHTML = '';

        if (entries.length === 0) {
            desktopEmpty.classList.remove('hidden');
            desktopList.classList.add('hidden');
            desktopList.innerHTML = '';
            mobileList.innerHTML = '';
            desktopSubmit.disabled = true;
            mobileBar.classList.add('hidden');
            closeMobileCheckout();
            return;
        }

        desktopEmpty.classList.add('hidden');
        desktopList.classList.remove('hidden');
        desktopSubmit.disabled = false;
        mobileBar.classList.remove('hidden');

        let html = '';
        entries.forEach(([id, qty], index) => {
            const item = menuCatalog[id];
            if (!item) return;

            html += `
                <div class="flex items-center justify-between gap-2 rounded-2xl bg-[#FAF7F4] px-3 py-2.5">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-[#2D211B]">${item.name}</p>
                        <p class="text-xs text-[#7C6657]">${qty} x ${formatRupiah(item.price)}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold text-[#6B4423]">${formatRupiah(item.price * qty)}</span>
                        <button type="button" onclick="updateCart(${item.id}, -1)" class="h-6 w-6 rounded-full border border-[#DFD1C3] bg-white text-xs font-bold text-[#6B4423]">&minus;</button>
                        <button type="button" onclick="updateCart(${item.id}, 1)" class="h-6 w-6 rounded-full bg-[#6B4423] text-xs font-bold text-white">+</button>
                    </div>
                </div>
            `;

            hiddenInputs.insertAdjacentHTML('beforeend', `
                <input type="hidden" name="items[${index}][menu_item_id]" value="${item.id}">
                <input type="hidden" name="items[${index}][quantity]" value="${qty}">
            `);
        });

        desktopList.innerHTML = html;
        mobileList.innerHTML = html;
    }

    function applyMenuFilter() {
        const query = document.getElementById('menu-search').value.trim().toLowerCase();
        document.querySelectorAll('.menu-card').forEach((card) => {
            const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesQuery = query === '' || card.dataset.name.includes(query);
            card.classList.toggle('hidden', !(matchesCategory && matchesQuery));
        });
    }

    document.querySelectorAll('.filter-tab').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.filter;
            document.querySelectorAll('.filter-tab').forEach((tab) => {
                const isActive = tab === btn;
                tab.classList.toggle('bg-[#6B4423]', isActive);
                tab.classList.toggle('text-white', isActive);
                tab.classList.toggle('border', !isActive);
                tab.classList.toggle('border-[#DFD1C3]', !isActive);
                tab.classList.toggle('bg-white', !isActive);
                tab.classList.toggle('text-[#6E5A4C]', !isActive);
            });
            applyMenuFilter();
        });
    });

    document.getElementById('menu-search').addEventListener('input', applyMenuFilter);

    function openMobileCheckout() {
        const modal = document.getElementById('mobile-cart-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeMobileCheckout() {
        const modal = document.getElementById('mobile-cart-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function submitMobileOrder() {
        const mobileNote = document.getElementById('mobile_note').value;
        document.getElementById('customer_note').value = mobileNote;
        document.getElementById('order-form').submit();
    }
</script>
@endpush
