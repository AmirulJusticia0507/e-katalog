@extends('layouts.app')

@section('title', ($equipment ? 'Ubah' : 'Tambah') . ' Peralatan | E-Katalog')

@section('content')
    <nav class="mb-5" aria-label="Navigasi halaman">
        <a href="{{ route('equipment.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-slate-900">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.832 10l3.938 3.71a.75.75 0 1 1-1.04 1.08l-4.5-4.25a.75.75 0 0 1 0-1.08l4.5-4.25a.75.75 0 0 1 1.06.02Z" clip-rule="evenodd" /></svg>
            Kembali ke daftar
        </a>
    </nav>

    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#9a7b32]">Inventaris</p>
        <h1 class="mt-1.5 text-2xl font-semibold tracking-tight sm:text-3xl">{{ $equipment ? 'Ubah Peralatan' : 'Tambah Peralatan' }}</h1>
        <p class="mt-2 text-sm text-slate-500">
            {{ $equipment ? 'Perbarui informasi peralatan. Kode boleh tetap sama selama belum dipakai peralatan lain.' : 'Lengkapi data peralatan baru. Kolom bertanda * wajib diisi.' }}
        </p>
    </div>

    <div class="max-w-3xl">
        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-semibold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $equipment ? route('equipment.update', $equipment) : route('equipment.store') }}"
              class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8"
              data-submit-once
              novalidate>
            @csrf
            @if ($equipment)
                @method('PUT')
            @endif

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="code" class="mb-2 block text-sm font-semibold text-slate-800">Kode <span class="text-red-600">*</span></label>
                    <input id="code" name="code" type="text" value="{{ old('code', $equipment?->code) }}" required maxlength="50" autocomplete="off" placeholder="Contoh: PC-001"
                           aria-describedby="code-help code-error"
                           class="h-12 w-full rounded-xl border bg-white px-4 font-mono text-sm uppercase outline-none transition placeholder:font-sans placeholder:normal-case placeholder:text-slate-400 focus:ring-4 {{ $errors->has('code') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-300 focus:border-[#1f5a43] focus:ring-[#1f5a43]/10' }}">
                    <p id="code-help" class="mt-1.5 text-xs text-slate-500">Kode unik peralatan, maksimal 50 karakter.</p>
                    @error('code')
                        <p id="code-error" class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-800">Nama <span class="text-red-600">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $equipment?->name) }}" required maxlength="255" autocomplete="off" placeholder="Contoh: Komputer Desktop Dell"
                           aria-describedby="name-error"
                           class="h-12 w-full rounded-xl border bg-white px-4 text-sm outline-none transition placeholder:text-slate-400 focus:ring-4 {{ $errors->has('name') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-300 focus:border-[#1f5a43] focus:ring-[#1f5a43]/10' }}">
                    @error('name')
                        <p id="name-error" class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="mb-2 block text-sm font-semibold text-slate-800">Kategori <span class="text-red-600">*</span></label>
                    <select id="category_id" name="category_id" required
                            aria-describedby="category-error"
                            class="h-12 w-full rounded-xl border bg-white px-4 text-sm outline-none transition focus:ring-4 {{ $errors->has('category_id') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-300 focus:border-[#1f5a43] focus:ring-[#1f5a43]/10' }}">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $equipment?->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p id="category-error" class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-semibold text-slate-800">Status <span class="text-red-600">*</span></label>
                    <select id="status" name="status" required
                            aria-describedby="status-error"
                            class="h-12 w-full rounded-xl border bg-white px-4 text-sm outline-none transition focus:ring-4 {{ $errors->has('status') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-300 focus:border-[#1f5a43] focus:ring-[#1f5a43]/10' }}">
                        <option value="aktif" @selected(old('status', $equipment?->status ?? 'aktif') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status', $equipment?->status) === 'nonaktif')>Nonaktif</option>
                    </select>
                    <p class="mt-1.5 text-xs text-slate-500">Nonaktifkan peralatan yang sedang tidak digunakan.</p>
                    @error('status')
                        <p id="status-error" class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('equipment.index') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-200">
                    Batal
                </a>
                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-[#12372a] px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f5a43] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#1f5a43]/25">
                    {{ $equipment ? 'Simpan Perubahan' : 'Tambah Peralatan' }}
                </button>
            </div>
        </form>
    </div>
@endsection
