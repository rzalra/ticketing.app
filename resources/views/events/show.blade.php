<x-layouts.app :title="$event->judul . ' - BengTix'">
    <section class="max-w-7xl mx-auto py-12 px-6">
        <nav class="mb-6">
            <div class="breadcrumbs text-sm">
                <ul>
                    <li><a href="{{ route('home') }}" class="link link-neutral">Beranda</a></li>
                    <li><a href="{{ route('home') }}" class="link link-neutral">Event</a></li>
                    <li>{{ $event->judul }}</li>
                </ul>
            </div>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left / Main Area -->
            <div class="lg:col-span-2 space-y-6">
                <div class="card bg-base-100 shadow">
                    <figure>
                        <img
                            src="{{ $event->gambar ? asset('images/events/' . $event->gambar) : 'https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp' }}"
                            alt="{{ $event->judul }}"
                            class="w-full h-96 object-cover"
                            onerror="this.src='https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp'"
                        />
                    </figure>
                    <div class="card-body">
                        <div class="flex justify-between items-start gap-4 flex-wrap">
                            <div>
                                <h1 class="text-3xl font-extrabold">{{ $event->judul }}</h1>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ \Carbon\Carbon::parse($event->tanggal_waktu)->locale('id')->translatedFormat('d F Y, H:i') }}
                                    • 📍 {{ $event->lokasi }}
                                </p>
                                <div class="mt-3 flex items-center gap-2">
                                    <span class="badge badge-primary">{{ $event->kategori?->nama ?? 'Umum' }}</span>
                                    <span class="text-xs text-gray-500">Penyelenggara: {{ $event->user?->name ?? 'Organizer' }}</span>
                                </div>
                            </div>
                        </div>

                        <p class="mt-4 text-gray-700 leading-relaxed">{{ $event->deskripsi }}</p>

                        <div class="divider"></div>

                        <h3 class="text-xl font-bold mb-4">Pilih Tiket</h3>

                        <div class="space-y-4">
                            @forelse ($event->tikets as $tiket)
                                <div class="card card-side bg-base-100 border border-gray-200 p-4 items-center justify-between flex-wrap gap-4">
                                    <div class="flex-1 min-w-[200px]">
                                        <h4 class="font-bold text-lg capitalize">{{ $tiket->tipe }}</h4>
                                        <p class="text-sm text-gray-500">Stok tersedia: <span id="stock-{{ $tiket->id }}">{{ $tiket->stok }}</span></p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            Subtotal: <span id="subtotal-{{ $tiket->id }}" class="font-semibold text-gray-700">Rp 0</span>
                                        </p>
                                    </div>

                                    <div class="text-right flex items-center gap-4 flex-wrap">
                                        <div class="text-lg font-bold text-blue-900">
                                            Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <button type="button" class="btn btn-sm btn-outline" data-action="dec" data-id="{{ $tiket->id }}" {{ $tiket->stok <= 0 ? 'disabled' : '' }}>-</button>
                                            <input
                                                id="qty-{{ $tiket->id }}"
                                                type="number"
                                                min="0"
                                                max="{{ $tiket->stok }}"
                                                value="0"
                                                class="input input-bordered input-sm w-16 text-center"
                                                data-id="{{ $tiket->id }}"
                                                {{ $tiket->stok <= 0 ? 'disabled' : '' }}
                                            />
                                            <button type="button" class="btn btn-sm btn-outline" data-action="inc" data-id="{{ $tiket->id }}" {{ $tiket->stok <= 0 ? 'disabled' : '' }}>+</button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-info">Tiket belum tersedia untuk acara ini.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column / Order Summary -->
            <aside class="lg:col-span-1">
                <div class="card bg-base-100 sticky top-24 p-6 shadow">
                    <h4 class="font-bold text-lg">Ringkasan Pesanan</h4>

                    <div class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Item Terpilih</span>
                            <span id="summaryItems">0</span>
                        </div>
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span id="summaryTotal" class="text-blue-900">Rp 0</span>
                        </div>
                    </div>

                    <div class="divider my-3"></div>

                    <div id="selectedList" class="space-y-2 text-sm text-gray-600 min-h-[40px]">
                        <p class="text-gray-400">Belum ada tiket dipilih</p>
                    </div>

                    @auth
                        <button id="checkoutButton" class="btn btn-primary !bg-blue-900 text-white btn-block mt-6" onclick="openCheckout()" disabled>
                            Checkout
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-block mt-6 text-white">
                            Login untuk Checkout
                        </a>
                    @endauth
                </div>
            </aside>
        </div>

        <!-- Checkout Modal -->
        <dialog id="checkout_modal" class="modal">
            <div class="modal-box">
                <h3 class="font-bold text-lg">Konfirmasi Pembelian</h3>
                <div class="mt-4 space-y-2 text-sm">
                    <div id="modalItems">
                        <p class="text-gray-500">Belum ada item.</p>
                    </div>
                    <div class="divider"></div>
                    <div class="flex justify-between font-bold">
                        <span>Total Pembayaran</span>
                        <span id="modalTotal" class="text-blue-900">Rp 0</span>
                    </div>
                </div>
                <div class="modal-action">
                    <button type="button" class="btn" onclick="checkout_modal.close()">Tutup</button>
                    <button type="button" id="confirmCheckout" class="btn btn-primary !bg-blue-900 text-white">Konfirmasi</button>
                </div>
            </div>
        </dialog>
    </section>

    <script>
        (function () {
            const formatRupiah = (value) => {
                return 'Rp ' + Number(value).toLocaleString('id-ID');
            };

            const tickets = {
                @foreach ($event->tikets as $tiket)
                    {{ $tiket->id }}: {
                        id: {{ $tiket->id }},
                        price: {{ (int) $tiket->harga }},
                        stock: {{ (int) $tiket->stok }},
                        tipe: @json(ucfirst($tiket->tipe))
                    },
                @endforeach
            };

            const summaryItemsEl = document.getElementById('summaryItems');
            const summaryTotalEl = document.getElementById('summaryTotal');
            const selectedListEl = document.getElementById('selectedList');
            const checkoutButton = document.getElementById('checkoutButton');

            function updateTicketSubtotal(id) {
                const input = document.getElementById('qty-' + id);
                const subtotalEl = document.getElementById('subtotal-' + id);
                if (!input || !subtotalEl) return;

                const qty = Math.max(0, Math.min(tickets[id].stock, parseInt(input.value || 0, 10)));
                input.value = qty;
                subtotalEl.textContent = formatRupiah(qty * tickets[id].price);
            }

            function updateSummary() {
                let totalQty = 0;
                let totalPrice = 0;
                let html = '';

                Object.values(tickets).forEach((t) => {
                    const input = document.getElementById('qty-' + t.id);
                    if (!input) return;
                    const qty = parseInt(input.value || 0, 10);
                    if (qty > 0) {
                        totalQty += qty;
                        const sub = qty * t.price;
                        totalPrice += sub;
                        html += `<div class="flex justify-between"><span>${t.tipe} x ${qty}</span><span>${formatRupiah(sub)}</span></div>`;
                    }
                });

                summaryItemsEl.textContent = totalQty;
                summaryTotalEl.textContent = formatRupiah(totalPrice);
                selectedListEl.innerHTML = html || '<p class="text-gray-400">Belum ada tiket dipilih</p>';

                if (checkoutButton) {
                    checkoutButton.disabled = totalQty === 0;
                }
            }

            document.querySelectorAll('[data-action="inc"]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    const input = document.getElementById('qty-' + id);
                    const max = tickets[id].stock;
                    const current = parseInt(input.value || 0, 10);
                    if (current < max) {
                        input.value = current + 1;
                        updateTicketSubtotal(id);
                        updateSummary();
                    }
                });
            });

            document.querySelectorAll('[data-action="dec"]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    const input = document.getElementById('qty-' + id);
                    const current = parseInt(input.value || 0, 10);
                    if (current > 0) {
                        input.value = current - 1;
                        updateTicketSubtotal(id);
                        updateSummary();
                    }
                });
            });

            document.querySelectorAll('input[id^="qty-"]').forEach((input) => {
                input.addEventListener('change', () => {
                    const id = input.dataset.id;
                    updateTicketSubtotal(id);
                    updateSummary();
                });
            });

            window.openCheckout = function () {
                const modalItems = document.getElementById('modalItems');
                const modalTotal = document.getElementById('modalTotal');

                let itemsHtml = '';
                let total = 0;
                Object.values(tickets).forEach((t) => {
                    const input = document.getElementById('qty-' + t.id);
                    const qty = Number(input ? input.value : 0);
                    if (qty > 0) {
                        const sub = qty * t.price;
                        total += sub;
                        itemsHtml += `<div class="flex justify-between"><span>${t.tipe} x ${qty}</span><span>${formatRupiah(sub)}</span></div>`;
                    }
                });

                modalItems.innerHTML = itemsHtml || '<p class="text-gray-500">Belum ada item.</p>';
                modalTotal.textContent = formatRupiah(total);

                const modal = document.getElementById('checkout_modal');
                if (typeof modal.showModal === 'function') {
                    modal.showModal();
                }
            };

            const confirmBtn = document.getElementById('confirmCheckout');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', async () => {
                    confirmBtn.setAttribute('disabled', 'disabled');
                    confirmBtn.textContent = 'Memproses...';

                    const items = [];
                    Object.values(tickets).forEach((t) => {
                        const qty = Number(document.getElementById('qty-' + t.id)?.value || 0);
                        if (qty > 0) {
                            items.push({ tiket_id: t.id, jumlah: qty });
                        }
                    });

                    if (items.length === 0) {
                        alert('Tidak ada tiket dipilih');
                        confirmBtn.removeAttribute('disabled');
                        confirmBtn.textContent = 'Konfirmasi';
                        return;
                    }

                    try {
                        const res = await fetch("{{ route('orders.store') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ event_id: {{ $event->id }}, items })
                        });

                        const data = await res.json();
                        if (!res.ok) {
                            throw new Error(data.message || 'Gagal membuat pesanan');
                        }

                        window.location.href = data.redirect || "{{ route('orders.index') }}";
                    } catch (err) {
                        alert(err.message || 'Terjadi kesalahan saat memproses pesanan');
                        confirmBtn.removeAttribute('disabled');
                        confirmBtn.textContent = 'Konfirmasi';
                    }
                });
            }

            updateSummary();
        })();
    </script>
</x-layouts.app>
