@extends('layouts.app')

@section('title', 'Daftar Peralatan | E-Katalog')

@section('content')
    @php
        $isAdmin = auth()->user()->role === 'admin';
    @endphp

    <div id="flash-success" class="mb-5 {{ session('success') ? '' : 'hidden' }}">
        <output aria-live="polite" class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
            </svg>
            <span id="flash-success-text" class="flex-1 font-medium">{{ session('success') }}</span>
            <button type="button" data-dismiss-flash class="rounded-md p-0.5 text-emerald-700/70 transition hover:bg-emerald-100 hover:text-emerald-900" aria-label="Tutup pesan">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" /></svg>
            </button>
        </output>
    </div>

    <div id="flash-error" class="mb-5 hidden">
        <div role="alert" class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495ZM10 5a.75.75 0 0 1 .75.75v3.5a.75.75 0 0 1-1.5 0v-3.5A.75.75 0 0 1 10 5Zm0 9a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
            </svg>
            <span id="flash-error-text" class="flex-1 font-medium"></span>
            <button type="button" data-dismiss-flash class="rounded-md p-0.5 text-red-700/70 transition hover:bg-red-100 hover:text-red-900" aria-label="Tutup pesan">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" /></svg>
            </button>
        </div>
    </div>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#9a7b32]">Inventaris</p>
            <h1 class="mt-1.5 text-2xl font-semibold tracking-tight sm:text-3xl">Daftar Peralatan</h1>
            <p class="mt-2 text-sm text-slate-500">
                @if ($isAdmin)
                    Kelola data peralatan kantor: tambah, ubah, atau hapus sesuai kebutuhan.
                @else
                    Lihat daftar peralatan yang terdaftar. Anda masuk sebagai viewer.
                @endif
            </p>
        </div>
        @if ($isAdmin)
            <a href="{{ route('equipment.create') }}" class="inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-[#12372a] px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f5a43] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#1f5a43]/25">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" /></svg>
                Tambah Peralatan
            </a>
        @endif
    </div>

    <div id="summary" class="mb-5 hidden grid-cols-2 gap-3 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3.5 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Total peralatan</p>
            <p id="summary-total" class="mt-1 text-2xl font-semibold tabular-nums text-slate-900">0</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3.5 shadow-sm">
            <p class="flex items-center gap-1.5 text-xs font-medium text-slate-500"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Aktif</p>
            <p id="summary-active" class="mt-1 text-2xl font-semibold tabular-nums text-slate-900">0</p>
        </div>
        <div class="col-span-2 rounded-xl border border-slate-200 bg-white px-4 py-3.5 shadow-sm sm:col-span-1">
            <p class="flex items-center gap-1.5 text-xs font-medium text-slate-500"><span class="h-2 w-2 rounded-full bg-slate-400"></span> Nonaktif</p>
            <p id="summary-inactive" class="mt-1 text-2xl font-semibold tabular-nums text-slate-900">0</p>
        </div>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-label="Tabel daftar peralatan">
        {{-- Loading state --}}
        <div id="state-loading" class="p-6 sm:p-8" aria-live="polite">
            <p class="sr-only">Memuat data peralatan...</p>
            <div class="space-y-4">
                @foreach ([0, 1, 2, 3] as $row)
                    <div class="flex items-center gap-4">
                        <div class="h-8 w-24 animate-pulse rounded-lg bg-slate-100"></div>
                        <div class="h-4 flex-1 animate-pulse rounded bg-slate-100"></div>
                        <div class="hidden h-4 w-28 animate-pulse rounded bg-slate-100 sm:block"></div>
                        <div class="h-6 w-20 animate-pulse rounded-full bg-slate-100"></div>
                    </div>
                @endforeach
            </div>
            <p class="mt-6 text-center text-sm text-slate-500">Memuat data peralatan...</p>
        </div>

        {{-- Error state --}}
        <div id="state-error" class="hidden p-8 text-center sm:p-14" role="alert">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-red-50 text-red-600">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 9v4" /><path d="M12 17h.01" /><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                </svg>
            </div>
            <h2 class="mt-4 text-lg font-semibold text-slate-900">Data peralatan gagal dimuat</h2>
            <p id="state-error-message" class="mx-auto mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500">Terjadi kendala saat mengambil data. Periksa koneksi Anda, lalu coba lagi.</p>
            <button type="button" id="retry-button" class="mt-5 inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#1f5a43]/15">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M15.312 11.424a5.5 5.5 0 0 1-9.201 2.466l-.312-.311h2.433a.75.75 0 0 0 0-1.5H3.989a.75.75 0 0 0-.75.75v4.242a.75.75 0 0 0 1.5 0v-2.43l.31.31a7 7 0 0 0 11.712-3.138.75.75 0 0 0-1.449-.39Zm1.23-3.723a.75.75 0 0 0 .219-.53V2.929a.75.75 0 0 0-1.5 0V5.36l-.31-.31A7 7 0 0 0 3.239 8.188a.75.75 0 1 0 1.448.389A5.5 5.5 0 0 1 13.89 6.11l.311.31h-2.432a.75.75 0 0 0 0 1.5h4.243a.75.75 0 0 0 .53-.219Z" clip-rule="evenodd" /></svg>
                Coba Lagi
            </button>
        </div>

        {{-- Empty state --}}
        <div id="state-empty" class="hidden p-8 text-center sm:p-14">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-slate-100 text-slate-500">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" /><path d="m3.3 7 8.7 5 8.7-5" /><path d="M12 22V12" />
                </svg>
            </div>
            <h2 class="mt-4 text-lg font-semibold text-slate-900">Belum ada data peralatan</h2>
            <p class="mx-auto mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500">
                @if ($isAdmin)
                    Daftar peralatan masih kosong. Tambahkan peralatan pertama untuk mulai mengisi katalog.
                @else
                    Daftar peralatan masih kosong. Silakan hubungi admin untuk menambahkan data.
                @endif
            </p>
            @if ($isAdmin)
                <a href="{{ route('equipment.create') }}" class="mt-5 inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-[#12372a] px-4 text-sm font-semibold text-white transition hover:bg-[#1f5a43]">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" /></svg>
                    Tambah Peralatan Pertama
                </a>
            @endif
        </div>

        {{-- Desktop table --}}
        <div id="state-table" class="hidden">
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Kode</th>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Nama Peralatan</th>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Kategori</th>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Status</th>
                            @if ($isAdmin)
                                <th scope="col" class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody id="equipment-body" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>

            {{-- Mobile cards --}}
            <div id="equipment-cards" class="divide-y divide-slate-100 md:hidden"></div>
        </div>
    </section>

    {{-- Delete confirmation modal --}}
    @if ($isAdmin)
        <dialog id="delete-modal" class="fixed inset-0 z-50 m-0 h-full w-full max-h-none max-w-none items-center justify-center border-0 bg-transparent p-4 backdrop:bg-transparent open:flex" aria-labelledby="delete-modal-title">
            <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-close-modal></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <div class="flex items-start gap-4">
                    <div class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-red-50 text-red-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18" /><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" /><path d="M10 11v6" /><path d="M14 11v6" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 id="delete-modal-title" class="text-lg font-semibold text-slate-900">Hapus peralatan?</h2>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-500">
                            Peralatan <span id="delete-target" class="font-semibold text-slate-800"></span> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>
                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button" id="delete-cancel" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-200">
                        Batal
                    </button>
                    <button type="button" id="delete-confirm" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-red-600 px-4 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-red-200 disabled:cursor-not-allowed disabled:opacity-60">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </dialog>
    @endif

    <script>
        (() => {
            const isAdmin = @json($isAdmin);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            const states = {
                loading: document.getElementById('state-loading'),
                error: document.getElementById('state-error'),
                empty: document.getElementById('state-empty'),
                table: document.getElementById('state-table'),
            };
            const summary = document.getElementById('summary');
            const body = document.getElementById('equipment-body');
            const cards = document.getElementById('equipment-cards');
            const errorMessage = document.getElementById('state-error-message');
            const retryButton = document.getElementById('retry-button');

            let items = [];
            let pendingDelete = null;

            function escapeHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            }

            function showState(name) {
                Object.entries(states).forEach(([key, element]) => {
                    element.classList.toggle('hidden', key !== name);
                });
                summary.classList.toggle('hidden', name !== 'table');
                summary.classList.toggle('grid', name === 'table');
            }

            function showFlash(type, message) {
                const box = document.getElementById(type === 'success' ? 'flash-success' : 'flash-error');
                const text = document.getElementById(type === 'success' ? 'flash-success-text' : 'flash-error-text');
                text.textContent = message;
                box.classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function hideFlash(type) {
                document.getElementById(type === 'success' ? 'flash-success' : 'flash-error').classList.add('hidden');
            }

            document.querySelectorAll('[data-dismiss-flash]').forEach(button => {
                button.addEventListener('click', () => {
                    button.closest('[id^="flash-"]').classList.add('hidden');
                });
            });

            function statusBadge(status) {
                const active = status === 'aktif';
                return `<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ${active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/15' : 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/15'}">
                    <span class="h-1.5 w-1.5 rounded-full ${active ? 'bg-emerald-500' : 'bg-slate-400'}"></span>
                    ${active ? 'Aktif' : 'Nonaktif'}
                </span>`;
            }

            function actionButtons(item, extraClass = '') {
                if (!isAdmin) return '';
                return `<div class="flex items-center gap-2 ${extraClass}">
                    <a href="/equipment/${item.id}/edit" class="inline-flex h-8 items-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-200">Ubah</a>
                    <button type="button" data-delete-id="${item.id}" class="inline-flex h-8 items-center rounded-lg border border-red-200 bg-white px-3 text-xs font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-red-100">Hapus</button>
                </div>`;
            }

            function render() {
                const total = items.length;
                const active = items.filter(item => item.status === 'aktif').length;
                document.getElementById('summary-total').textContent = total;
                document.getElementById('summary-active').textContent = active;
                document.getElementById('summary-inactive').textContent = total - active;

                body.innerHTML = items.map(item => `
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="whitespace-nowrap px-5 py-4">
                            <span class="inline-flex rounded-md bg-slate-100 px-2 py-1 font-mono text-xs font-semibold text-slate-700">${escapeHtml(item.code)}</span>
                        </td>
                        <td class="px-5 py-4 font-medium text-slate-900">${escapeHtml(item.name)}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-slate-600">${escapeHtml(item.category)}</td>
                        <td class="whitespace-nowrap px-5 py-4">${statusBadge(item.status)}</td>
                        ${isAdmin ? `<td class="whitespace-nowrap px-5 py-4">${actionButtons(item, 'justify-end')}</td>` : ''}
                    </tr>
                `).join('');

                cards.innerHTML = items.map(item => `
                    <article class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-slate-700">${escapeHtml(item.code)}</span>
                                <h3 class="mt-2 font-semibold leading-snug text-slate-900">${escapeHtml(item.name)}</h3>
                                <p class="mt-1 text-sm text-slate-500">${escapeHtml(item.category)}</p>
                            </div>
                            <div class="shrink-0">${statusBadge(item.status)}</div>
                        </div>
                        ${isAdmin ? `<div class="mt-4 border-t border-slate-100 pt-3">${actionButtons(item, 'justify-end')}</div>` : ''}
                    </article>
                `).join('');

                document.querySelectorAll('[data-delete-id]').forEach(button => {
                    button.addEventListener('click', () => {
                        const item = items.find(entry => String(entry.id) === button.dataset.deleteId);
                        if (item) openDeleteModal(item);
                    });
                });
            }

            async function loadEquipment() {
                hideFlash('error');
                showState('loading');

                try {
                    const response = await fetch('/api/equipment', {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });

                    if (response.status === 401) {
                        window.location.href = '/login';
                        return;
                    }

                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}`);
                    }

                    const payload = await response.json();
                    items = Array.isArray(payload.data) ? payload.data : [];

                    if (items.length === 0) {
                        body.innerHTML = '';
                        cards.innerHTML = '';
                        showState('empty');
                        return;
                    }

                    render();
                    showState('table');
                } catch (exception) {
                    body.innerHTML = '';
                    cards.innerHTML = '';
                    errorMessage.textContent = 'Terjadi kendala saat mengambil data. Periksa koneksi Anda, lalu coba lagi.';
                    showState('error');
                }
            }

            retryButton.addEventListener('click', loadEquipment);

            // Delete confirmation modal
            const modal = document.getElementById('delete-modal');
            const modalTarget = document.getElementById('delete-target');
            const confirmButton = document.getElementById('delete-confirm');
            const cancelButton = document.getElementById('delete-cancel');
            let previousFocus = null;

            function openDeleteModal(item) {
                pendingDelete = item;
                previousFocus = document.activeElement;
                modalTarget.textContent = `${item.code} — ${item.name}`;
                modal.showModal();
                confirmButton.disabled = false;
                confirmButton.textContent = 'Ya, Hapus';
                document.body.style.overflow = 'hidden';
                cancelButton.focus();
            }

            function closeDeleteModal() {
                pendingDelete = null;
                if (modal.open) modal.close();
                document.body.style.overflow = '';
                previousFocus?.focus();
            }

            if (modal) {
                cancelButton.addEventListener('click', closeDeleteModal);
                modal.querySelectorAll('[data-close-modal]').forEach(element => element.addEventListener('click', closeDeleteModal));
                modal.addEventListener('cancel', event => {
                    event.preventDefault();
                    closeDeleteModal();
                });

                confirmButton.addEventListener('click', async () => {
                    if (!pendingDelete) return;

                    const item = pendingDelete;
                    confirmButton.disabled = true;
                    confirmButton.textContent = 'Menghapus...';

                    try {
                        const response = await fetch(`/equipment/${item.id}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            credentials: 'same-origin',
                        });

                        if (response.status === 401) {
                            window.location.href = '/login';
                            return;
                        }

                        if (response.status === 403) {
                            closeDeleteModal();
                            showFlash('error', 'Anda tidak memiliki izin untuk menghapus peralatan.');
                            return;
                        }

                        if (response.status === 419) {
                            closeDeleteModal();
                            showFlash('error', 'Sesi telah berakhir. Muat ulang halaman lalu coba lagi.');
                            return;
                        }

                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}`);
                        }

                        closeDeleteModal();
                        showFlash('success', `Peralatan "${item.name}" berhasil dihapus.`);
                        await loadEquipment();
                    } catch (exception) {
                        closeDeleteModal();
                        showFlash('error', 'Peralatan gagal dihapus. Silakan coba lagi.');
                    }
                });
            }

            loadEquipment();
        })();
    </script>
@endsection
