@php
    $user = auth()->user();
    $isAdmin = $user?->role === 'admin';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-Katalog')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f6f3] font-sans text-slate-900 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('equipment.index') }}" class="flex items-center gap-3" aria-label="E-Katalog - Daftar peralatan">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#12372a] text-sm font-bold tracking-tight text-[#e3c97f] shadow-sm">EK</span>
                <span class="leading-tight">
                    <span class="block text-[15px] font-semibold text-slate-900">E-Katalog</span>
                    <span class="block text-xs text-slate-500">Inventaris peralatan</span>
                </span>
            </a>

            @auth
                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="flex items-center gap-2.5 rounded-full border border-slate-200 bg-slate-50 py-1 pl-1 pr-3">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-[#12372a] text-xs font-semibold text-white">
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <span class="hidden leading-tight sm:block">
                            <span class="block max-w-[140px] truncate text-sm font-semibold text-slate-800">{{ $user->name }}</span>
                            <span class="block text-[11px] font-medium uppercase tracking-wide text-slate-500">{{ $isAdmin ? 'Admin' : 'Viewer' }}</span>
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#1f5a43]/15">
                            Keluar
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-7 sm:px-6 sm:py-9 lg:px-8">
        @yield('content')
    </main>
</body>
</html>
