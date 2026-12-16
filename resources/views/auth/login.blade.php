<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | E-Katalog</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f6f3] font-sans text-slate-900 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
        <section class="relative hidden overflow-hidden bg-[#12372a] lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="absolute inset-0 opacity-25" style="background-image: radial-gradient(circle at 20% 20%, #e3c97f 0 2px, transparent 3px); background-size: 30px 30px;"></div>
            <div class="absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-[#1f5a43] opacity-60 blur-2xl"></div>

            <div class="relative flex items-center gap-3 text-white">
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-[#e3c97f] font-bold text-[#12372a]">EK</span>
                <span class="text-xl font-semibold">E-Katalog</span>
            </div>

            <div class="relative max-w-xl text-white">
                <p class="mb-4 text-xs font-semibold uppercase tracking-[0.2em] text-[#e3c97f]">Inventaris digital</p>
                <h1 class="text-4xl font-semibold leading-tight xl:text-5xl">Kelola peralatan dengan catatan yang tertata.</h1>
                <p class="mt-5 max-w-md text-base leading-relaxed text-emerald-50/80">Satu tempat untuk mencatat, memperbarui, dan memantau status seluruh peralatan kantor.</p>
            </div>

            <div class="relative grid grid-cols-3 gap-3 text-white">
                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-semibold text-[#e3c97f]">Admin</p>
                    <p class="mt-1 text-xs leading-relaxed text-emerald-50/70">Kelola data peralatan</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-semibold text-[#e3c97f]">Viewer</p>
                    <p class="mt-1 text-xs leading-relaxed text-emerald-50/70">Lihat daftar peralatan</p>
                </div>
                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <p class="text-sm font-semibold text-[#e3c97f]">API</p>
                    <p class="mt-1 text-xs leading-relaxed text-emerald-50/70">Data JSON terautentikasi</p>
                </div>
            </div>
        </section>

        <section class="flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#12372a] text-sm font-bold text-[#e3c97f]">EK</span>
                    <span class="text-lg font-semibold">E-Katalog</span>
                </div>

                <div class="mb-8">
                    <p class="text-sm font-semibold text-[#9a7b32]">Selamat datang kembali</p>
                    <h1 class="mt-1.5 text-3xl font-semibold tracking-tight">Masuk ke E-Katalog</h1>
                    <p class="mt-2 text-sm text-slate-500">Gunakan akun yang terdaftar untuk melanjutkan.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-800">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@ekatalog.test"
                            @class([
                                'h-12 w-full rounded-xl border bg-white px-4 text-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('email'),
                                'border-slate-300 focus:border-[#1f5a43] focus:ring-[#1f5a43]/10' => ! $errors->has('email'),
                            ])>
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-800">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan password"
                            @class([
                                'h-12 w-full rounded-xl border bg-white px-4 text-sm outline-none transition placeholder:text-slate-400 focus:ring-4',
                                'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('password'),
                                'border-slate-300 focus:border-[#1f5a43] focus:ring-[#1f5a43]/10' => ! $errors->has('password'),
                            ])>
                    </div>
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 accent-[#1f5a43]">
                        Ingat saya
                    </label>
                    <button type="submit" class="inline-flex h-12 w-full items-center justify-center rounded-xl bg-[#12372a] text-sm font-semibold text-white shadow-sm transition hover:bg-[#1f5a43] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#1f5a43]/25">
                        Masuk
                    </button>
                </form>

                <div class="mt-8 rounded-xl border border-slate-200 bg-white p-4 text-xs text-slate-600">
                    <p class="font-semibold text-slate-800">Akun demo</p>
                    <div class="mt-2 space-y-1.5">
                        <p class="flex items-center justify-between gap-3">
                            <span class="font-medium text-slate-700">Admin</span>
                            <span class="font-mono text-[11px] text-slate-600">admin@ekatalog.test / password</span>
                        </p>
                        <p class="flex items-center justify-between gap-3">
                            <span class="font-medium text-slate-700">Viewer</span>
                            <span class="font-mono text-[11px] text-slate-600">viewer@ekatalog.test / password</span>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
