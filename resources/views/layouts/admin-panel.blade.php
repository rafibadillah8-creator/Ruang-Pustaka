{{-- resources/views/layouts/admin-panel.blade.php --}}
{{-- Kerangka bersama semua halaman admin: header, tema terang/gelap, flash message, dan bottom nav. --}}
{{-- Dipakai dengan: @extends('layouts.admin-panel') + @section('title'), @section('active'), @section('content') --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Ruang Pustaka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --paper: #F5F2EA;
            --surface: #FBF9F4;
            --ink: #17211A;
            --muted: #6B7468;
            --line: #E2DDD0;
            --green: #1F4A24;
            --green-soft: #DCE8D6;
            --ochre: #B7791F;
            --ochre-soft: #F3E3C3;
        }
        html[data-theme="dark"] {
            --paper: #0F1511; --surface: #151C17; --ink: #E8ECE3; --muted: #8E998C; --line: #263029;
            --green: #8FC987; --green-soft: #1E2E20; --ochre: #E0A94A; --ochre-soft: #3A2D12;
        }
        html { color-scheme: light; }
        html[data-theme="dark"] { color-scheme: dark; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--paper); color: var(--ink); }
        .font-serif { font-family: 'Fraunces', Georgia, serif; }
        .num { font-variant-numeric: tabular-nums; }
        a:focus-visible, button:focus-visible, input:focus-visible { outline: 2px solid var(--ochre); outline-offset: 2px; }

        .rp-theme { width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center; color: var(--green); border: 1px solid var(--line); background: transparent; cursor: pointer; transition: background .2s, transform .25s; }
        .rp-theme:hover { background: var(--green-soft); transform: rotate(14deg); }
        .rp-theme .i-sun { display: none; }
        html[data-theme="dark"] .rp-theme .i-sun { display: block; }
        html[data-theme="dark"] .rp-theme .i-moon { display: none; }

        /* penanda kecil dengan titik (peran pengguna, status) */
        .ut-pill { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; }
        .ut-pill::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .ut-pill--user  { color: var(--green); }
        .ut-pill--admin { color: var(--ochre); }

        /* baris tabel */
        .rp-row { transition: background-color .15s; }
        .rp-row:hover { background: color-mix(in srgb, var(--green-soft) 45%, transparent); }

        @media (prefers-reduced-motion: reduce) { * { transition-duration: .01ms !important; animation: none !important; } }
    </style>
    @stack('styles')
    <script>
        (function () {
            try { document.documentElement.dataset.theme = localStorage.getItem('rp-theme') || 'light'; } catch (e) {}
        })();
    </script>
</head>
<body class="min-h-screen antialiased">

    <header class="sticky top-0 z-40 border-b border-[var(--line)] bg-[color-mix(in_srgb,var(--paper)_88%,transparent)] backdrop-blur-md">
        <div class="max-w-6xl mx-auto px-5 md:px-10 h-16 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-tunas.svg') }}" alt="" class="w-8 h-8 object-contain">
                <span class="font-serif font-bold text-[17px] text-[var(--green)]">Ruang Pustaka</span>
            </a>
            <div class="flex items-center gap-3">
                <p class="hidden sm:block text-xs text-[var(--muted)]">Halo, <span class="font-semibold text-[var(--ink)]">{{ Auth::user()->name ?? 'Admin' }}</span></p>
                <button type="button" id="rp-theme" class="rp-theme" aria-label="Ganti tema" title="Ganti tema">
                    <svg class="i-moon w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
                    <svg class="i-sun w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4"/></svg>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold px-3.5 py-1.5 rounded-full text-red-700 bg-red-50 hover:bg-red-100 transition">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-5 md:px-10 pt-10 pb-40 space-y-14">
        @if (session('success'))
            <div role="status" class="flex items-center gap-3 border border-[var(--green)] bg-[var(--green-soft)] text-[var(--green)] rounded-2xl px-4 py-3 text-sm font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>{{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials.admin-bottom-nav', ['active' => $__env->yieldContent('active') ?: 'dashboard'])

    <script>
        document.getElementById('rp-theme').addEventListener('click', function () {
            var r = document.documentElement, n = r.dataset.theme === 'dark' ? 'light' : 'dark';
            r.dataset.theme = n;
            try { localStorage.setItem('rp-theme', n); } catch (e) {}
        });
    </script>
    @stack('scripts')
</body>
</html>