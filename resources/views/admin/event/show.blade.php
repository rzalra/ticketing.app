<x-layouts.admin title="Detail Event">
    <div class="container mx-auto p-10">
        @if (session('success'))
            <div class="toast toast-bottom toast-center z-50">
                <div class="alert alert-success">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
            <script>
                setTimeout(() => {
                    document.querySelector('.toast')?.remove();
                }, 3000);
            </script>
        @endif

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-2xl mb-6">Detail Event</h2>

                <div class="space-y-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Judul Event</span>
                        </label>
                        <input type="text" class="input input-bordered w-full" value="{{ $event->judul }}" disabled />
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Deskripsi</span>
                        </label>
                        <textarea class="textarea textarea-bordered h-24 w-full" disabled>{{ $event->deskripsi }}</textarea>
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Tanggal & Waktu</span>
                        </label>
                        <input type="datetime-local" class="input input-bordered w-full" value="{{ $event->tanggal_waktu->format('Y-m-d\TH:i') }}" disabled />
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Lokasi</span>
                        </label>
                        <input type="text" class="input input-bordered w-full" value="{{ $event->lokasi }}" disabled />
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Kategori</span>
                        </label>
                        <input type="text" class="input input-bordered w-full" value="{{ $event->kategori?->nama ?? '-' }}" disabled />
                    </div>

                    @if ($event->gambar)
                        <div class="overflow-hidden rounded-lg max-w-sm mt-4">
                            <label class="label">
                                <span class="label-text font-semibold">Gambar Event</span>
                            </label>
                            <img src="{{ asset('images/events/' . $event->gambar) }}" alt="{{ $event->judul }}" class="w-full h-auto object-cover">
                        </div>
                    @endif

                    <div class="card-actions justify-end mt-6">
                        <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">Kembali</a>
                        <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-primary">Edit Event</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- List Ticket Section (Module 10) -->
        <div class="mt-10">
            <div class="flex items-center">
                <h1 class="text-3xl font-semibold mb-4">List Ticket</h1>
                <button onclick="add_ticket_modal.showModal()" class="btn btn-primary ml-auto">Tambah Ticket</button>
            </div>
            <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="w-1/3">Tipe</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $index => $ticket)
                            <tr>
                                <th>{{ $index + 1 }}</th>
                                <td class="capitalize">{{ $ticket->tipe }}</td>
                                <td>Rp {{ number_format($ticket->harga, 0, ',', '.') }}</td>
                                <td>{{ $ticket->stok }}</td>
                                <td class="flex gap-2">
                                    <button class="btn btn-sm btn-primary" onclick="openEditModal(this)" data-id="{{ $ticket->id }}" data-tipe="{{ $ticket->tipe }}" data-harga="{{ $ticket->harga }}" data-stok="{{ $ticket->stok }}">Edit</button>
                                    <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)" data-id="{{ $ticket->id }}">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada ticket tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Ticket Modal -->
    <dialog id="add_ticket_modal" class="modal">
        <form method="POST" action="{{ route('admin.tickets.store') }}" class="modal-box">
            @csrf
            <h3 class="text-lg font-bold mb-4">Tambah Ticket</h3>
            <input type="hidden" name="event_id" value="{{ $event->id }}">

            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text">Tipe Ticket</span>
                </label>
                <select name="tipe" class="select select-bordered w-full" required>
                    <option value="" disabled selected>Pilih Tipe Ticket</option>
                    @foreach ($ticketTypes as $ticketType)
                        <option value="{{ $ticketType->nama }}">{{ $ticketType->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text">Harga</span>
                </label>
                <input type="number" name="harga" placeholder="Contoh: 50000" class="input input-bordered w-full" required />
            </div>
            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text">Stok</span>
                </label>
                <input type="number" name="stok" placeholder="Contoh: 100" class="input input-bordered w-full" required />
            </div>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" type="button" onclick="add_ticket_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Edit Ticket Modal -->
    <dialog id="edit_ticket_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('PUT')
            <input type="hidden" name="ticket_id" id="edit_ticket_id">

            <h3 class="text-lg font-bold mb-4">Edit Ticket</h3>

            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text">Tipe Ticket</span>
                </label>
                <select name="tipe" id="edit_tipe" class="select select-bordered w-full" required>
                    <option value="" disabled>Pilih Tipe Ticket</option>
                    @foreach ($ticketTypes as $ticketType)
                        <option value="{{ $ticketType->nama }}">{{ $ticketType->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text">Harga</span>
                </label>
                <input type="number" name="harga" id="edit_harga" placeholder="Contoh: 50000" class="input input-bordered w-full" required />
            </div>
            <div class="form-control mb-4">
                <label class="label mb-2">
                    <span class="label-text">Stok</span>
                </label>
                <input type="number" name="stok" id="edit_stok" placeholder="Contoh: 100" class="input input-bordered w-full" required />
            </div>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" type="button" onclick="edit_ticket_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Delete Ticket Modal -->
    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')
            <input type="hidden" name="ticket_id" id="delete_ticket_id">
            <h3 class="text-lg font-bold mb-4">Hapus Ticket</h3>
            <p>Apakah Anda yakin ingin menghapus ticket ini?</p>
            <div class="modal-action">
                <button class="btn btn-error text-white" type="submit">Hapus</button>
                <button class="btn" type="button" onclick="delete_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openDeleteModal(button) {
            const id = button.dataset.id;
            const form = document.querySelector('#delete_modal form');
            document.getElementById('delete_ticket_id').value = id;
            form.action = `/admin/tickets/${id}`;
            delete_modal.showModal();
        }

        function openEditModal(button) {
            const id = button.dataset.id;
            const tipe = button.dataset.tipe;
            const harga = button.dataset.harga;
            const stok = button.dataset.stok;

            const form = document.querySelector('#edit_ticket_modal form');
            document.getElementById('edit_ticket_id').value = id;
            document.getElementById('edit_tipe').value = tipe;
            document.getElementById('edit_harga').value = harga;
            document.getElementById('edit_stok').value = stok;

            form.action = `/admin/tickets/${id}`;
            edit_ticket_modal.showModal();
        }
    </script>
</x-layouts.admin>
