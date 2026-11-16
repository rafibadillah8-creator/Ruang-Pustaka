{{-- resources/views/admin/users.blade.php --}}
@extends('layouts.rp')

@section('title', 'Ruang Pustaka - Pengguna Admin')
@section('own_skin', '1')
@section('no_back', '1')

{{-- Sisi kanan header: Dropdown profil admin (Profil & Logout) --}}
@section('nav_right')
    <div class="flex items-center gap-2 sm:gap-3">
        <button type="button" id="rp-theme" class="rp-theme" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
            <svg class="i-moon w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z" />
            </svg>
            <svg class="i-sun w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="4" />
                <path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4" />
            </svg>
        </button>

        @auth
            <div class="relative flex items-center pl-2 border-l border-wine-800/50" x-data="{ open: false }"
                @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="menu"
                    aria-label="Menu akun"
                    class="flex items-center gap-2 text-xs sm:text-sm font-medium text-wine-100 hover:text-gold-400 px-3 py-2 rounded-xl hover:bg-wine-800/60 transition-colors cursor-pointer">
                    @php $navFoto = Auth::user()->foto_url; @endphp
                    @if ($navFoto)
                        <img src="{{ $navFoto }}" alt="Foto profil {{ Auth::user()->name }}" class="rp-av" width="32" height="32">
                    @else
                        <span class="rp-av" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                    @endif
                    <span class="hidden sm:inline">Halo, <b class="text-gold-400">{{ Auth::user()->name }}</b></span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-cloak x-show="open" x-transition role="menu" aria-label="Menu akun"
                    class="absolute right-0 top-full mt-2 w-52 bg-ink-900 border border-wine-800 rounded-2xl shadow-2xl py-2 z-50">
                    <a role="menuitem" href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-wine-100 hover:text-gold-400 hover:bg-wine-800/60 transition-colors">
                        <svg class="w-4 h-4 shrink-0 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil
                    </a>
                    <hr class="border-wine-800/80 my-1.5">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button role="menuitem" type="submit"
                            class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-red-300 hover:text-red-100 hover:bg-red-900/40 transition-colors cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
@endsection

@push('head')
    <script>(function () { try { var t = localStorage.getItem('rp-theme'); if (!t) t = 'light'; document.documentElement.dataset.theme = t } catch (e) { } })()</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
@endpush

@push('styles')
<style>
    [x-cloak] { display: none !important }
    .font-serif { font-family: 'Fraunces', Georgia, serif }
    .font-sans, body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif }
    body {
        background-image: radial-gradient(900px 500px at 100% 0, rgba(45, 90, 39, .10), transparent 60%), radial-gradient(700px 500px at 0 40%, rgba(111, 127, 94, .08), transparent 60%);
        overflow-x: hidden;
    }
    a:focus-visible, button:focus-visible, input:focus-visible { outline: 2px solid #4F8F46; outline-offset: 3px }
    html, body { scrollbar-width: none; -ms-overflow-style: none; }
    html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; }

    .rp-theme { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; color: #A9D6A1; border: 1px solid rgba(143, 201, 135, .35); background: transparent; cursor: pointer; transition: background .2s, transform .2s }
    .rp-theme:hover { background: rgba(143, 201, 135, .15); transform: rotate(12deg) }
    .rp-theme .i-sun { display: none }
    html[data-theme="dark"] .rp-theme .i-sun { display: block }
    html[data-theme="dark"] .rp-theme .i-moon { display: none }
    .rp-av { width: 32px; height: 32px; flex: none; border-radius: 50%; object-fit: cover; border: 2px solid rgba(169, 214, 161, .55); display: grid; place-items: center; background: #2D5A27; color: #fff; font: 700 13px 'Fraunces', Georgia, serif }

    :root { --rp-bg: #F4F7F6; --rp-surface: #FFFFFF; --rp-surface2: #E2ECE9; --rp-ink: #1F2937; --rp-soft: #4B5563; --rp-line: #D5E1DC; --rp-link: #2D5A27; --ochre: #C28E38; }
    html[data-theme="dark"] { --rp-bg: #0F1714; --rp-surface: #16211C; --rp-surface2: #1D2B25; --rp-ink: #E6EEEA; --rp-soft: #9DB0A8; --rp-line: #2A3B34; --rp-link: #8FC987; color-scheme: dark }

    body.bg-parchment {
        background-color: var(--rp-bg); color: var(--rp-ink); transition: background-color .3s, color .3s;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-28 space-y-8">
    <section aria-labelledby="users-title">
        <p class="text-[11px] uppercase tracking-[.18em] text-[var(--rp-soft)] font-semibold">Pengguna</p>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mt-2">
            <div>
                <h1 id="users-title" class="font-serif text-3xl sm:text-4xl md:text-5xl font-extrabold leading-[1.05] text-[var(--rp-ink)]">Pengguna terdaftar</h1>
                <p class="text-sm text-[var(--rp-soft)] mt-2 num">
                    {{ number_format($total) }} akun
                    @if ($q !== '') · {{ number_format($users->total()) }} cocok dengan “{{ $q }}” @endif
                </p>
            </div>

            <form method="GET" action="{{ route('admin.users.index') }}" role="search" class="flex items-center gap-2">
                <label for="q" class="sr-only">Cari pengguna</label>
                <input id="q" name="q" value="{{ $q }}" type="search" placeholder="Cari nama atau email"
                       class="w-full sm:w-64 rounded-full border border-[var(--rp-line)] bg-[var(--rp-surface)] px-4 py-2 text-sm text-[var(--rp-ink)] placeholder:text-[var(--rp-soft)] focus:outline-none focus:border-[var(--rp-link)]">
                <button type="submit" class="rounded-full bg-[var(--rp-ink)] text-[var(--rp-surface)] px-4 py-2 text-xs font-semibold hover:opacity-90 transition cursor-pointer">Cari</button>
                @if ($q !== '')
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-[var(--rp-soft)] hover:text-[var(--rp-ink)] transition">Reset</a>
                @endif
            </form>
        </div>

        <div class="mt-8 bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl p-6 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="text-[11px] uppercase tracking-[.12em] text-[var(--rp-soft)] border-b border-[var(--rp-line)]">
                            <th scope="col" class="py-3 pr-4 font-semibold">Nama</th>
                            <th scope="col" class="py-3 pr-4 font-semibold hidden sm:table-cell">Email</th>
                            <th scope="col" class="py-3 pr-4 font-semibold hidden md:table-cell">Bergabung</th>
                            <th scope="col" class="py-3 font-semibold text-right">Peran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--rp-line)]">
                        @forelse ($users as $u)
                            @php
                                $initials = collect(explode(' ', trim($u->name)))->take(2)
                                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('');
                                $isAdmin = method_exists($u, 'isAdmin') && $u->isAdmin();
                            @endphp
                            <tr class="hover:bg-[var(--rp-surface2)]/50 transition">
                                <td class="py-3.5 pr-4">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 shrink-0 rounded-full grid place-items-center text-[11px] font-bold bg-[var(--rp-surface2)] text-[var(--rp-link)]">{{ $initials }}</span>
                                        <div class="min-w-0">
                                            <p class="font-semibold truncate text-[var(--rp-ink)]">{{ $u->name }}</p>
                                            <p class="text-xs text-[var(--rp-soft)] truncate sm:hidden">{{ $u->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 pr-4 text-[var(--rp-soft)] hidden sm:table-cell">{{ $u->email }}</td>
                                <td class="py-3.5 pr-4 text-[var(--rp-soft)] num hidden md:table-cell">{{ optional($u->created_at)->translatedFormat('d M Y') }}</td>
                                <td class="py-3.5 text-right">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $isAdmin ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $isAdmin ? 'Admin' : 'Pengguna' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-12 text-center text-[var(--rp-soft)]">
                                {{ $q !== '' ? 'Tidak ada pengguna yang cocok.' : 'Belum ada pengguna.' }}
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                @include('partials.admin-pager', ['paginator' => $users])
            </div>
        </div>
    </section>
</div>

{{-- Navbar bawah admin: satu sumber di partials/admin-bottom-nav.blade.php (tab aktif otomatis dari route) --}}
@include('partials.admin-bottom-nav')
@endsection

@push('scripts')
<script>
    document.getElementById('rp-theme')?.addEventListener('click', function () {
        var r = document.documentElement, n = r.dataset.theme === 'dark' ? 'light' : 'dark';
        r.dataset.theme = n;
        try { localStorage.setItem('rp-theme', n); } catch (e) { }
    });
</script>
@endpush