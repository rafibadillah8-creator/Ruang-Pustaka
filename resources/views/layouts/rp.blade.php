<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ruang Pustaka')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Tema bersama Ruang Baca Malam (terang/gelap).
         Halaman yang sudah punya tema sendiri (mis. welcome) cukup menulis @section('own_skin', '1') --}}
    @hasSection('own_skin')
    @else
        @include('partials.rp-skin')
    @endif

    <style>[x-cloak] { display: none !important }</style>
    <style>.rp-back { color: var(--rp-link, #2D5A27) } .rp-back:hover { text-decoration: underline }</style>
    <style>
    /* Fade antar halaman (Chrome/Edge/Safari terbaru) */
    @view-transition { navigation: auto; }
    #bs-nav { view-transition-name: rp-nav; } /* navbar tetap diam, hanya isi halaman yang berganti */
    ::view-transition-old(root) { animation: 180ms ease-in both rp-fade-out; }
    ::view-transition-new(root) { animation: 280ms ease-out both rp-fade-in; }
    @keyframes rp-fade-in  { from { opacity: 0 } }
    @keyframes rp-fade-out { to   { opacity: 0 } }

    /* Cadangan untuk browser yang belum mendukung: fade-in saja */
    @supports not (view-transition-name: x) {
        main { animation: rp-fade-in .3s ease-out both; }
    }

    @media (prefers-reduced-motion: reduce) {
        ::view-transition-group(*), ::view-transition-old(*), ::view-transition-new(*) { animation: none !important }
        main { animation: none !important }
    }
</style>
    {{-- Avatar foto profil di navbar (dipakai menu akun) --}}
    <style>
        .rp-av { width: 32px; height: 32px; flex: none; border-radius: 50%; object-fit: cover; border: 2px solid rgba(169, 214, 161, .55); display: grid; place-items: center; background: #2D5A27; color: #fff; font: 700 13px Georgia, serif }
    </style>

    {{-- Tambahan <head> per halaman --}}
    @stack('head')
    {{-- CSS tambahan per halaman --}}
    @stack('styles')
</head>
<body class="bg-parchment text-ink-900 font-sans antialiased min-h-screen flex flex-col justify-between @yield('body_class')">

    <div>
        <!-- Navbar -->
        <nav id="bs-nav" class="border-b border-wine-900 bg-gradient-to-r from-wine-900 via-ink-900 to-wine-900 px-4 sm:px-8 py-3.5 flex justify-between items-center sticky top-0 z-50">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg sm:text-xl font-bold text-gold-400 hover:text-gold-500 transition">
                <img src="{{ asset('images/logo-tunas.svg') }}" alt="Logo Ruang Pustaka" class="h-10 w-10 object-contain">
                <span class="font-serif">Ruang Pustaka</span>
            </a>

            {{-- Sisi kanan navbar: halaman bisa menimpa lewat @section('nav_right').
                 Kalau tidak diisi, tampil menu akun (foto profil + dropdown). --}}
            @hasSection('nav_right')
                @yield('nav_right')
            @else
                @auth
                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="relative flex items-center pl-2 border-l border-wine-800/50" x-data="{ open: false }"
                        @click.outside="open = false" @keydown.escape.window="open = false">
                        <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="menu"
                            aria-label="Menu akun"
                            class="flex items-center gap-2 text-xs sm:text-sm font-medium text-wine-100 hover:text-gold-400 px-3 py-2 rounded-xl hover:bg-wine-800/60 transition-colors">
                            @php $navFoto = Auth::user()->foto_url; @endphp
                            @if ($navFoto)
                                <img src="{{ $navFoto }}" alt="Foto profil {{ Auth::user()->name }}" class="rp-av" width="32" height="32">
                            @else
                                <span class="rp-av" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                            @endif
                            <span class="hidden sm:inline">Helo, <b class="text-gold-400">{{ Auth::user()->name }}</b></span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-cloak x-show="open" x-transition role="menu" aria-label="Menu akun"
                            class="absolute right-0 top-full mt-2 w-56 bg-ink-900 border border-wine-800 rounded-2xl shadow-2xl py-2 z-50">
                            <a role="menuitem" href="{{ route('profile.edit') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-wine-100 hover:text-gold-400 hover:bg-wine-800/60 transition-colors">
                                <svg class="w-4 h-4 shrink-0 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profil
                            </a>
                            @if (!Auth::user()->isAdmin())
                            <a role="menuitem" href="{{ route('books.myBooks') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-wine-100 hover:text-gold-400 hover:bg-wine-800/60 transition-colors">
                                <svg class="w-4 h-4 shrink-0 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                Daftar Buku Saya
                            </a>
                            <a role="menuitem" href="{{ route('wishlist.index') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-wine-100 hover:text-gold-400 hover:bg-wine-800/60 transition-colors">
                                <svg class="w-4 h-4 shrink-0 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                Wishlist
                            </a>
                            @endif
                            <hr class="border-wine-800/80 my-1.5">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button role="menuitem" type="submit"
                                    class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-red-300 hover:text-red-100 hover:bg-red-900/40 transition-colors">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
            @endif
        </nav>

        {{-- Tombol kembali: kiri, di bawah navbar. Matikan per halaman dengan @section('no_back', '1') --}}
        @hasSection('no_back')
        @else
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-6">
                <a href="{{ route('home') }}" class="rp-back inline-flex items-center gap-2 text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        @endif

        <!-- Konten halaman -->
        <main>
            @yield('content')
        </main>
    </div>

     <!-- Footer -->
    <footer class="border-t border-wine-900 bg-gradient-to-r from-wine-900 via-ink-900 to-wine-900 mt-16 py-6 text-center text-xs text-wine-200">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-2 font-semibold text-wine-50">
                <img src="{{ asset('images/logo-tunas.svg') }}" alt="Logo Ruang Pustaka" class="h-7 w-7 object-contain">
                Ruang Pustaka
            </div>
            <p>&copy; {{ date('Y') }} Ruang Pustaka. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    @stack('scripts')

    {{-- Pop-up selamat datang (hanya muncul di halaman utama) --}}
    @if(request()->is('/'))
        @include('partials.welcome-modal')
    @endif
</body>
</html>