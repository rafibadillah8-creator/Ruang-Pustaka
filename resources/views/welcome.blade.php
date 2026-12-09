@extends('layouts.rp')

@section('title', 'Ruang Pustaka - Perpustakaan & Arsip Digital')
{{-- welcome punya tema sendiri, jadi partials.rp-skin tidak dipasang --}}
@section('own_skin', '1')
@section('no_back', '1')

{{-- Sisi kanan header (header & footer-nya sendiri diambil dari layouts/rp.blade.php) --}}
@section('nav_right')
    <div class="flex items-center gap-2 sm:gap-3">
        
        <!-- Search Bar dengan Autocomplete (Konsisten dengan halaman detail buku) -->
        <div class="hidden md:block w-full max-w-lg z-50" style="position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%);" x-data="bookSearch()">
            <div class="relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input
                    type="text"
                    x-model="query"
                    @input.debounce.300ms="search()"
                    @focus="open = query.length > 0"
                    @click.outside="open = false"
                    placeholder="Cari judul, penulis, atau kategori..."
                    class="w-full bg-white/95 border border-wine-800/20 focus:bg-white focus:border-gold-400 rounded-2xl pl-10 pr-4 py-2.5 text-xs text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-gold-400/30 transition shadow-inner"
                >
                <div x-cloak x-show="open" x-transition
                     class="absolute mt-2 w-full bg-white rounded-2xl shadow-2xl border border-stone-200 overflow-hidden z-50">
                    <template x-if="loading">
                        <p class="px-4 py-3 text-xs text-stone-400">Mencari...</p>
                    </template>
                    <template x-if="!loading && results.length === 0">
                        <p class="px-4 py-3 text-xs text-stone-400">Tidak ada hasil untuk "<span x-text="query" class="font-semibold text-stone-600"></span>"</p>
                    </template>
                    <template x-for="r in results" :key="r.id">
                        <a :href="r.url"
                           class="flex items-center gap-3 px-4 py-3 hover:bg-wine-50/60 transition-colors border-b border-stone-100 last:border-none">
                            <img :src="r.cover" :alt="r.title" class="h-11 w-8 rounded-lg object-cover shrink-0 bg-stone-100 border border-stone-200 shadow-xs">
                            <span class="text-xs min-w-0">
                                <span class="block font-bold text-stone-900 truncate" x-text="r.title"></span>
                                <span class="block text-[11px] text-stone-500 truncate mt-0.5" x-text="r.author"></span>
                            </span>
                        </a>
                    </template>
                </div>
            </div>
        </div>

        <!-- Tombol Tema -->
        <button type="button" id="rp-theme" class="rp-theme" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
            <svg class="i-moon w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
            <svg class="i-sun w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4"/></svg>
        </button>

        @guest
            <a href="{{ route('login') }}"
                class="text-xs sm:text-sm font-semibold text-wine-100 hover:text-gold-400 px-3.5 py-2 transition">Log in</a>
            <a href="{{ route('register') }}"
                class="text-xs sm:text-sm font-bold bg-wine-700 hover:bg-wine-800 text-white px-4 py-2 rounded-xl transition shadow-md hover:shadow-lg">Register</a>
        @endguest

        @auth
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
        @endauth
    </div>
@endsection

@push('head')
    <script>(function () { try { var t = localStorage.getItem('rp-theme'); if (!t) t = 'light'; document.documentElement.dataset.theme = t } catch (e) { } })()</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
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

    .rp-hero::after { content: ""; position: absolute; inset: 0; pointer-events: none; z-index: 5; background-image: radial-gradient(rgba(255, 255, 255, .07) 1px, transparent 1px); background-size: 3px 3px; opacity: .55 }
    .rp-rise>* { animation: rpIn .7s cubic-bezier(.2, .7, .2, 1) both }
    .rp-rise>:nth-child(2) { animation-delay: .1s }
    .rp-rise>:nth-child(3) { animation-delay: .2s }
    .rp-rise>:nth-child(4) { animation-delay: .3s }
    @keyframes rpIn { from { opacity: 0; transform: translateY(14px) } }

    .rp-theme { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; color: #A9D6A1; border: 1px solid rgba(143, 201, 135, .35); background: transparent; cursor: pointer; transition: background .2s, transform .2s }
    .rp-theme:hover { background: rgba(143, 201, 135, .15); transform: rotate(12deg) }
    .rp-theme .i-sun { display: none }
    html[data-theme="dark"] .rp-theme .i-sun { display: block }
    html[data-theme="dark"] .rp-theme .i-moon { display: none }
    .rp-av { width: 32px; height: 32px; flex: none; border-radius: 50%; object-fit: cover; border: 2px solid rgba(169, 214, 161, .55); display: grid; place-items: center; background: #2D5A27; color: #fff; font: 700 13px 'Fraunces', Georgia, serif }

    .rp-book { transform: perspective(900px) rotateX(var(--rx, 4deg)) rotateY(var(--ry, -12deg)); transform-style: preserve-3d; transition: transform .25s ease-out }
    .rp-card { transition: transform .3s cubic-bezier(.2, .7, .2, 1), box-shadow .3s, border-color .3s }
    .rp-card:hover { transform: translateY(-4px); border-color: #4F8F46; box-shadow: 0 22px 34px -22px rgba(16, 40, 28, .55) }
    .rp-cover { transform-origin: left center; transition: transform .35s cubic-bezier(.2, .7, .2, 1), box-shadow .35s; box-shadow: 0 10px 18px -12px rgba(16, 40, 28, .6) }
    .rp-cover::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 9px; z-index: 2; pointer-events: none; background: linear-gradient(90deg, rgba(0, 0, 0, .28), rgba(255, 255, 255, .14)) }
    .rp-card:hover .rp-cover { transform: perspective(700px) rotateY(-12deg); box-shadow: 12px 18px 24px -14px rgba(16, 40, 28, .55) }

    .rp-hero { border-radius: 2rem !important; overflow: hidden; }
    .rp-hero::before { content: ""; position: absolute; right: -130px; top: -130px; width: 420px; height: 420px; border-radius: 50%; border: 1px solid rgba(143, 201, 135, .2); box-shadow: 0 0 0 60px rgba(143, 201, 135, .04), 0 0 0 120px rgba(143, 201, 135, .025); pointer-events: none; z-index: 1 }
    .rp-hero .bg-gold-500 { border-radius: 999px !important }
    .rp-hero [class*="bg-black/30"] { border-radius: 999px !important }

    .rp-feats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px }
    .rp-feat { display: flex; gap: 14px; align-items: flex-start; background: #FFFFFF; border: 1px solid #D5E1DC; border-radius: 22px; padding: 18px 20px; transition: transform .3s, border-color .3s, box-shadow .3s }
    .rp-feat:hover { transform: translateY(-3px); border-color: #4F8F46; box-shadow: 0 18px 30px -22px rgba(16, 40, 28, .5) }
    .rp-feat>span { flex: none; width: 44px; height: 44px; border-radius: 14px; background: #E2ECE9; display: grid; place-items: center; font-size: 20px }
    .rp-feat b { display: block; font-family: 'Fraunces', Georgia, serif; font-size: 17px; line-height: 1.25; color: #1F2937 }
    .rp-feat p { font-size: 13px; color: #566170; margin-top: 4px }

    .rp-chip { transition: transform .2s, background .2s, color .2s, border-color .2s }
    .rp-chip:hover { background: #1B3517; color: #EEF4F0; border-color: #1B3517; transform: translateY(-2px) }
    .rp-bar { width: 26px; height: 4px; border-radius: 99px; background: linear-gradient(90deg, #2D5A27, #A9D6A1) }
    .rp-bar-g { background: linear-gradient(90deg, #6F7F5E, #A9B88F) }
    .rp-all { padding: 7px 16px; border: 1px solid #D5E1DC; border-radius: 999px; background: #FFFFFF; transition: .2s }
    .rp-all:hover { border-color: #2D5A27; background: #E2ECE9; text-decoration: none !important }
    .rp-price { background: #E2ECE9; border-radius: 999px; padding: 4px 12px }
    .rp-card .rp-buy { border-radius: 999px !important; transition: transform .2s, background .2s }
    .rp-card:hover .rp-buy { transform: scale(1.08) }
    .rp-rec { background: linear-gradient(135deg, rgba(111, 127, 94, .14), rgba(255, 252, 245, .9)); border: 1px solid #D5E1DC; border-radius: 2rem }
    .rp-trust { border-radius: 2rem !important; border-color: #D5E1DC !important }
    .rp-foot { border-radius: 2.5rem 2.5rem 0 0 }

    @media(max-width:768px) { .rp-feats { grid-template-columns: 1fr } }
    @media(prefers-reduced-motion:reduce) { *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important } }

    :root { --rp-bg: #F4F7F6; --rp-surface: #FFFFFF; --rp-surface2: #E2ECE9; --rp-ink: #1F2937; --rp-soft: #4B5563; --rp-line: #D5E1DC; --rp-nav: #1B3517; --rp-link: #2D5A27 }
    html[data-theme="dark"] { --rp-bg: #0F1714; --rp-surface: #16211C; --rp-surface2: #1D2B25; --rp-ink: #E6EEEA; --rp-soft: #9DB0A8; --rp-line: #2A3B34; --rp-nav: #0B1510; --rp-link: #8FC987; color-scheme: dark }

    body.bg-parchment {
        background-color: var(--rp-bg); color: var(--rp-ink); transition: background-color .3s, color .3s;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='2'/><feColorMatrix values='0 0 0 0 .4 0 0 0 0 .3 0 0 0 0 .2 0 0 0 .08 0'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>")
    }

    .rp-resume { display: flex; align-items: center; gap: 14px; max-width: 440px; margin: 6px auto 0; padding: 14px 16px; border-radius: 18px; background: rgba(0, 0, 0, .28); border: 1px solid rgba(255, 255, 255, .12); text-align: left; text-decoration: none; transition: transform .2s }
    .rp-resume:hover { transform: translateY(-2px) }
    .rp-resume i { display: block; height: 5px; border-radius: 9px; background: rgba(255, 255, 255, .2); overflow: hidden; margin: 6px 0 0 }
    .rp-resume i b { display: block; height: 100%; background: #A9D6A1 }
    @media(min-width:768px) { .rp-resume { margin-left: 0 } }

    html[data-theme="dark"] :is(main, nav, .rp-content) :is(.bg-white, .bg-white\/95):not(.rp-hero *) { background-color: var(--rp-surface) }
    html[data-theme="dark"] :is(main, nav, .rp-content) :is(.bg-stone-50, .bg-stone-100, .bg-wine-50):not(.rp-hero *) { background-color: var(--rp-surface2) }
    html[data-theme="dark"] :is(main, nav, .rp-content) :is(.border-stone-100, .border-stone-200, .border-stone-300, .border-stone-200\/80):not(.rp-hero *) { border-color: var(--rp-line) }
    html[data-theme="dark"] :is(main, nav, .rp-content) :is(.text-stone-900, .text-stone-800, .text-stone-700, .text-ink-900):not(.rp-hero *):not(.bg-gold-500):not(.bg-gold-400) { color: var(--rp-ink) }
    html[data-theme="dark"] :is(main, nav, .rp-content) :is(.text-stone-600, .text-stone-500, .text-stone-400, .text-stone-300):not(.rp-hero *) { color: var(--rp-soft) }
    html[data-theme="dark"] :is(main, nav, .rp-content) .text-wine-800:not(.rp-hero *) { color: var(--rp-link) }
    html[data-theme="dark"] .rp-feat { background: var(--rp-surface); border-color: var(--rp-line) }
    html[data-theme="dark"] .rp-feat b { color: var(--rp-ink) }
    html[data-theme="dark"] .rp-feat p { color: var(--rp-soft) }
    html[data-theme="dark"] .rp-feat>span { background: var(--rp-surface2) }
    html[data-theme="dark"] .rp-all { background: var(--rp-surface); border-color: var(--rp-line) }
    html[data-theme="dark"] .rp-all:hover { background: var(--rp-surface2) }
    html[data-theme="dark"] .rp-price { background: var(--rp-surface2) }
    html[data-theme="dark"] .rp-rec { background: linear-gradient(135deg, rgba(111, 127, 94, .18), var(--rp-surface)); border-color: var(--rp-line) }
    html[data-theme="dark"] .rp-trust { border-color: var(--rp-line) !important }

    .rp-card:hover { transform: none; box-shadow: none; border-color: transparent }
    .rp-niche { position: relative; display: block; height: 262px; text-decoration: none; -webkit-tap-highlight-color: transparent }
    .rp-arch { position: absolute; z-index: 0; inset: 34px 0 0 0; overflow: hidden; border-radius: 50% 50% 20px 20px / 92px 92px 20px 20px; background: radial-gradient(120% 80% at 50% 28%, color-mix(in srgb, var(--tint) 12%, #E8F3E5) 0%, color-mix(in srgb, var(--tint) 34%, var(--rp-surface)) 72%); border: 1px solid color-mix(in srgb, var(--tint) 40%, var(--rp-line)) }
    html[data-theme="dark"] .rp-arch { background: radial-gradient(120% 80% at 50% 28%, color-mix(in srgb, var(--tint) 30%, #1B3517) 0%, color-mix(in srgb, var(--tint) 22%, var(--rp-surface)) 72%) }
    .rp-arch::before { content: ""; position: absolute; left: 50%; top: -10%; width: 130%; height: 70%; transform: translateX(-50%); background: radial-gradient(closest-side, rgba(143, 201, 135, .6), transparent); opacity: .3; transition: opacity .5s }
    .rp-card:hover .rp-arch::before, .rp-niche:focus-visible .rp-arch::before { opacity: 1 }
    .rp-ledge { position: absolute; z-index: 1; left: 1px; right: 1px; bottom: 1px; height: 28px; border-radius: 0 0 19px 19px; background: linear-gradient(180deg, #4F8F46, #234A1F); box-shadow: inset 0 2px 0 rgba(255, 255, 255, .2) }
    .rp-niche::after { content: ""; position: absolute; z-index: 2; left: 50%; bottom: 22px; width: 58%; height: 14px; transform: translateX(-50%); background: radial-gradient(closest-side, rgba(16, 40, 28, .5), transparent); transition: transform .45s, opacity .45s; pointer-events: none }
    .rp-card:hover .rp-niche::after { transform: translateX(-50%) scale(.75); opacity: .5 }
    .rp-niche .rp-cover { display: block; position: absolute; z-index: 3; left: 50%; bottom: 28px; width: 66%; aspect-ratio: 3/4; transform: translateX(-50%); transform-origin: 50% 100%; overflow: hidden; border-radius: 3px 7px 7px 3px; background: var(--tint); box-shadow: 0 14px 18px -12px rgba(16, 40, 28, .7); transition: transform .45s cubic-bezier(.2, .8, .2, 1), box-shadow .35s }
    .rp-niche .rp-cover img { width: 100%; height: 100%; object-fit: cover; display: block }
    .rp-card:hover .rp-niche .rp-cover { transform: perspective(700px) translateX(-50%) translateY(-12px) rotateY(-9deg); box-shadow: 10px 22px 24px -14px rgba(16, 40, 28, .65) }
    .rp-fb { position: absolute; inset: 0; display: flex; align-items: flex-end; padding: 12px 10px; color: #fff; font: 700 14px/1.15 'Fraunces', Georgia, serif; background: linear-gradient(160deg, var(--tint), color-mix(in srgb, var(--tint) 55%, #000)) }
    .rp-rib { position: absolute; z-index: 4; top: 0; right: 16px; width: 22px; height: 46px; padding-top: 8px; display: grid; place-items: start center; font-style: normal; font-size: 12px; font-weight: 700; color: #fff; background: #3F5B4A; clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 82%, 0 100%) }
    .rp-meta { display: flex; flex-direction: column; flex: 1; padding: 12px 4px 0 }
    .rp-title { font-size: 15px; font-weight: 700; line-height: 1.25; min-height: 2.5em; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-decoration: none; transition: color .2s }
    .rp-card .rp-title:hover { color: var(--rp-link) }
    .rp-by { font-size: 12px; margin: 4px 0 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis }
    .rp-foot { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: auto; padding-top: 12px }
    .rp-free { background: #DDE8DD; color: #2f5a3c }
    html[data-theme="dark"] .rp-price.rp-free { background: rgba(63, 91, 74, .4); color: #9dc2aa }

    .rp-modal { border: 0; padding: 0; margin: auto; width: min(860px, calc(100% - 24px)); max-height: calc(100dvh - 24px); background: var(--rp-surface); color: var(--rp-ink); border-radius: 26px; box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .65); overflow: hidden }
    .rp-modal::backdrop { background: rgba(11, 21, 16, .72); backdrop-filter: blur(3px) }
    .rp-modal[open] { animation: rpPop .28s cubic-bezier(.2, .8, .2, 1) }
    .rp-modal[open]::backdrop { animation: rpFade .25s ease-out }
    @keyframes rpPop { from { opacity: 0; transform: translateY(14px) scale(.96) } }
    @keyframes rpFade { from { opacity: 0 } }
    .rp-m-x { position: absolute; top: 14px; right: 14px; z-index: 3; width: 40px; height: 40px; border-radius: 50%; border: 1px solid var(--rp-line); background: var(--rp-surface); color: var(--rp-ink); font-size: 22px; line-height: 1; cursor: pointer; transition: transform .2s, background .2s }
    .rp-m-x:hover { transform: rotate(90deg); background: var(--rp-surface2) }
    .rp-m-body { display: grid; grid-template-columns: 250px 1fr; gap: 28px; padding: 30px; max-height: calc(100dvh - 24px); overflow: auto }
    .rp-m-cover { align-self: start; perspective: 800px }
    .rp-m-cover .cv { position: relative; aspect-ratio: 3/4; border-radius: 4px 10px 10px 4px; overflow: hidden; background: linear-gradient(160deg, #3F5B4A, #223329); box-shadow: 0 18px 30px -14px rgba(16, 40, 28, .65); transform: rotateY(-10deg); transition: transform .5s cubic-bezier(.2, .8, .2, 1) }
    .rp-m-cover .cv:hover { transform: rotateY(-2deg) }
    .rp-m-cover .cv::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 9px; z-index: 2; pointer-events: none; background: linear-gradient(90deg, rgba(0, 0, 0, .28), rgba(255, 255, 255, .14)) }
    .rp-m-cover .cv img { width: 100%; height: 100%; object-fit: cover; display: block }
    .rp-m-cover .fb { position: absolute; inset: 0; display: flex; align-items: flex-end; padding: 18px 16px; color: #fff; font: 700 20px/1.15 'Fraunces', Georgia, serif }
    .rp-m-cats { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; padding-right: 48px }
    .rp-m-cats span { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 999px; background: var(--rp-surface2); border: 1px solid var(--rp-line) }
    .rp-m-info h2 { font: 700 clamp(24px, 3.4vw, 32px)/1.12 'Fraunces', Georgia, serif; margin: 0; padding-right: 40px }
    .rp-m-author { margin: 8px 0 0; color: var(--rp-soft); font-size: 14px; white-space: pre-line }
    .rp-m-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin: 20px 0 }
    .rp-m-stats div { background: var(--rp-surface2); border-radius: 14px; padding: 11px 14px }
    .rp-m-stats small { display: block; font-size: 11px; color: var(--rp-soft) }
    .rp-m-stats b { font-size: 15px }
    .rp-m-desc { font-size: 14px; line-height: 1.75; color: var(--rp-soft); margin: 0 0 22px; max-height: 9.5em; overflow: auto }
    .rp-m-actions { display: flex; gap: 10px; flex-wrap: wrap }
    .rp-m-cta { display: inline-flex; align-items: center; justify-content: center; min-height: 46px; padding: 0 24px; border-radius: 999px; font-weight: 700; font-size: 14px; text-decoration: none; color: #FFFFFF; background: linear-gradient(90deg, #2D5A27, #3F7D37); transition: transform .2s, box-shadow .2s }
    .rp-m-cta:hover { transform: translateY(-2px); box-shadow: 0 12px 22px -12px rgba(45, 90, 39, .8) }
    .rp-m-sec { min-height: 46px; padding: 0 20px; border-radius: 999px; border: 1px solid var(--rp-line); background: none; color: var(--rp-ink); font-weight: 600; font-size: 14px; cursor: pointer }
    @media(max-width:640px) {
        .rp-m-body { grid-template-columns: 1fr; gap: 18px; padding: 22px 18px }
        .rp-m-cover { width: 150px; margin: 0 auto }
        .rp-m-stats b { font-size: 13px }
    }

    :root { --rp-bg: #F4F7F6; --rp-surface: #FFFFFF; --rp-surface2: #E2ECE9; --rp-line: #D5E1DC; --rp-nav: #FFFFFF; --rp-gold: #2D5A27; --rp-card: #FFFFFF }
    html[data-theme="dark"] { --rp-card: #16211C }
    html:not([data-theme="dark"]) body.bg-parchment { background-image: none }

    .rp-hero { box-shadow: 0 34px 60px -42px rgba(16, 40, 28, .45) !important; border-color: var(--rp-line) !important }
    .rp-hero.rp-has-svg::before { display: none }
    .rp-s1 { --s1-ink: #1F2937; --s1-soft: #4B5563; --s1-line: #D5E1DC; --s1-stat1: #234A1F; --s1-stat2: #4F8F46; background: radial-gradient(560px 340px at 76% 66%, rgba(79, 143, 70, .20), transparent 70%), linear-gradient(180deg, #fff, #fff) }
    html[data-theme="dark"] .rp-s1 { --s1-ink: #EEF4F0; --s1-soft: #B9CCC3; --s1-line: rgba(255, 255, 255, .14); --s1-stat1: #8FC987; --s1-stat2: #A9D6A1; background: radial-gradient(560px 340px at 76% 66%, rgba(79, 143, 70, .16), transparent 70%), linear-gradient(135deg, #1B3517, #142B12 55%, #0F2410) }
    .rp-s1-h { color: var(--s1-ink) }
    .rp-s1-p { color: var(--s1-soft) }
    .rp-s1-stat1 { color: var(--s1-stat1) }
    .rp-s1-stat2 { color: var(--s1-stat2) }
    .rp-s1-badge { background: #E2ECE9; color: #2D5A27; border: 1px solid #C5D9D1 }
    html[data-theme="dark"] .rp-s1-badge { background: rgba(79, 143, 70, .14); color: #A9D6A1; border-color: rgba(79, 143, 70, .35) }
    .rp-cta { background: linear-gradient(90deg, #2D5A27, #3F7D37); color: #FFFFFF; box-shadow: 0 12px 22px -14px rgba(45, 90, 39, .85); transition: transform .2s, box-shadow .2s; cursor: pointer }
    .rp-cta:hover { transform: translateY(-2px); box-shadow: 0 18px 26px -14px rgba(45, 90, 39, .9) }
    .rp-info { background: var(--rp-surface2); border: 1px solid var(--s1-line); color: var(--s1-soft) }
    html[data-theme="dark"] .rp-info { background: rgba(0, 0, 0, .28) }
    .rp-info svg { color: #4F8F46 }
    .rp-trustrow { color: var(--s1-soft) }
    .rp-trustrow li { display: flex; align-items: center; gap: 8px }
    .rp-trustrow svg { color: #2D5A27; flex: none }
    html[data-theme="dark"] .rp-trustrow svg { color: #A9D6A1 }
    .rp-s1 .rp-resume { background: var(--rp-surface2); border-color: var(--s1-line) }
    html[data-theme="dark"] .rp-s1 .rp-resume { background: rgba(0, 0, 0, .28) }
    .rp-s1 .rp-resume .text-wine-200 { color: var(--s1-soft) }
    .rp-s1 .rp-resume .text-white { color: var(--s1-ink) }
    .rp-s1 .rp-resume .text-gold-400 { color: #2D5A27 }
    html[data-theme="dark"] .rp-s1 .rp-resume .text-gold-400 { color: #A9D6A1 }
    .rp-s1 .rp-resume i { background: rgba(16, 40, 28, .10) }
    html[data-theme="dark"] .rp-s1 .rp-resume i { background: rgba(255, 255, 255, .18) }
    .rp-s1 .rp-resume i b { background: #4F8F46 }

    /* ===== Latar SVG Banner 1 (Mercusuar - AI Studio) ===== */
    .rp-bg-layer { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden }
    .rp-bg-layer .rp-ms-svg { position: absolute; inset: 0; width: 100%; height: 100%; display: block }
    .rp-bg-layer #ms-switcher { display: none !important }
    .rp-ms-svg .ms-time-layer { opacity: 0; pointer-events: none; transition: opacity .65s ease }
    .rp-bg-scrim { position: absolute; inset: 0; z-index: 1; pointer-events: none; transition: background .45s ease }

    /* Mode Siang (eksplisit atau auto saat tema terang) */
    .rp-s1[data-hero-bg="siang"] #ms-siang,
    html:not([data-theme="dark"]) .rp-s1[data-hero-bg="auto"] #ms-siang { opacity: 1 }
    .rp-s1[data-hero-bg="siang"],
    html:not([data-theme="dark"]) .rp-s1[data-hero-bg="auto"] {
        --s1-ink: #1F2937; --s1-soft: #374151; --s1-line: rgba(31, 41, 55, .14); --s1-stat1: #234A1F; --s1-stat2: #3F7D37;
    }
    .rp-s1[data-hero-bg="siang"] .rp-bg-scrim,
    html:not([data-theme="dark"]) .rp-s1[data-hero-bg="auto"] .rp-bg-scrim {
        background: linear-gradient(90deg, rgba(244, 248, 250, .92) 0%, rgba(244, 248, 250, .78) 44%, rgba(244, 248, 250, .14) 74%, transparent 100%);
    }
    @media(max-width:767px) {
        .rp-s1[data-hero-bg="siang"] .rp-bg-scrim,
        html:not([data-theme="dark"]) .rp-s1[data-hero-bg="auto"] .rp-bg-scrim {
            background: linear-gradient(180deg, rgba(244, 248, 250, .92) 0%, rgba(244, 248, 250, .82) 66%, rgba(244, 248, 250, .38) 100%);
        }
    }
    .rp-s1[data-hero-bg="siang"] .rp-s1-badge,
    html:not([data-theme="dark"]) .rp-s1[data-hero-bg="auto"] .rp-s1-badge {
        background: rgba(226, 236, 233, .92); color: #2D5A27; border-color: #B8CFC6;
    }
    .rp-s1[data-hero-bg="siang"] .rp-info,
    html:not([data-theme="dark"]) .rp-s1[data-hero-bg="auto"] .rp-info {
        background: rgba(255, 255, 255, .86); color: #374151; border-color: #C8D8D2;
    }
    .rp-s1[data-hero-bg="siang"] .rp-trustrow svg,
    html:not([data-theme="dark"]) .rp-s1[data-hero-bg="auto"] .rp-trustrow svg { color: #2D5A27 }

    /* Mode Sore (Senja) */
    .rp-s1[data-hero-bg="sore"] #ms-sore { opacity: 1 }
    .rp-s1[data-hero-bg="sore"] {
        --s1-ink: #FFF7F0; --s1-soft: #F2D8C8; --s1-line: rgba(255, 224, 194, .25); --s1-stat1: #FFD17E; --s1-stat2: #A9D6A1;
    }
    .rp-s1[data-hero-bg="sore"] .rp-bg-scrim {
        background: linear-gradient(90deg, rgba(28, 16, 28, .86) 0%, rgba(36, 20, 32, .64) 46%, rgba(36, 20, 32, .14) 75%, transparent 100%);
    }
    @media(max-width:767px) {
        .rp-s1[data-hero-bg="sore"] .rp-bg-scrim {
            background: linear-gradient(180deg, rgba(28, 16, 28, .88) 0%, rgba(36, 20, 32, .72) 68%, rgba(36, 20, 32, .42) 100%);
        }
    }
    .rp-s1[data-hero-bg="sore"] .rp-s1-badge { background: rgba(242, 165, 107, .20); color: #FFD17E; border-color: rgba(255, 209, 126, .45) }
    .rp-s1[data-hero-bg="sore"] .rp-info { background: rgba(18, 10, 18, .48); color: #F2D8C8; border-color: rgba(255, 224, 194, .22) }
    .rp-s1[data-hero-bg="sore"] .rp-info svg,
    .rp-s1[data-hero-bg="sore"] .rp-trustrow svg { color: #FFD17E }
    .rp-s1[data-hero-bg="sore"] .rp-resume { background: rgba(18, 10, 18, .48) }
    .rp-s1[data-hero-bg="sore"] .rp-resume .text-gold-400 { color: #FFD17E }

    /* Mode Malam (eksplisit atau auto saat tema gelap) */
    .rp-s1[data-hero-bg="malam"] #ms-malam,
    html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] #ms-malam { opacity: 1 }
    .rp-s1[data-hero-bg="malam"],
    html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] {
        --s1-ink: #EEF4F0; --s1-soft: #C2D4CE; --s1-line: rgba(255, 255, 255, .18); --s1-stat1: #8FC987; --s1-stat2: #A9D6A1;
    }
    .rp-s1[data-hero-bg="malam"] .rp-bg-scrim,
    html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] .rp-bg-scrim {
        background: linear-gradient(90deg, rgba(5, 9, 20, .84) 0%, rgba(5, 9, 20, .58) 46%, rgba(5, 9, 20, .12) 75%, transparent 100%);
    }
    @media(max-width:767px) {
        .rp-s1[data-hero-bg="malam"] .rp-bg-scrim,
        html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] .rp-bg-scrim {
            background: linear-gradient(180deg, rgba(5, 9, 20, .86) 0%, rgba(5, 9, 20, .70) 68%, rgba(5, 9, 20, .40) 100%);
        }
    }
    .rp-s1[data-hero-bg="malam"] .rp-s1-badge,
    html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] .rp-s1-badge {
        background: rgba(79, 143, 70, .22); color: #A9D6A1; border-color: rgba(143, 201, 135, .42);
    }
    .rp-s1[data-hero-bg="malam"] .rp-info,
    html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] .rp-info {
        background: rgba(7, 15, 24, .52); color: #C2D4CE; border-color: rgba(255, 255, 255, .16);
    }
    .rp-s1[data-hero-bg="malam"] .rp-info svg,
    .rp-s1[data-hero-bg="malam"] .rp-trustrow svg,
    html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] .rp-info svg,
    html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] .rp-trustrow svg { color: #A9D6A1 }
    .rp-s1[data-hero-bg="malam"] .rp-resume,
    html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] .rp-resume { background: rgba(7, 15, 24, .52) }
    .rp-s1[data-hero-bg="malam"] .rp-resume .text-gold-400,
    html[data-theme="dark"] .rp-s1[data-hero-bg="auto"] .rp-resume .text-gold-400 { color: #A9D6A1 }

    /* ===== Latar SVG Banner 2 (Voucher - Hutan & Sungai) ===== */
    .rp-bg-layer .rp-vp-svg { position: absolute; inset: 0; width: 100%; height: 100%; display: block }
    .rp-vp-svg .vp-time-layer { opacity: 0; pointer-events: none; transition: opacity .65s ease }
    .rp-vslide[data-v-bg="siang"] #vp-siang,
    html:not([data-theme="dark"]) .rp-vslide[data-v-bg="auto"] #vp-siang { opacity: 1 }
    .rp-vslide[data-v-bg="sore"] #vp-sore { opacity: 1 }
    .rp-vslide[data-v-bg="malam"] #vp-malam,
    html[data-theme="dark"] .rp-vslide[data-v-bg="auto"] #vp-malam { opacity: 1 }

    .rp-vslide:not([data-v-bg="none"]) { --s1-ink: #EEF4F0; --s1-soft: #D3E3DC }
    .rp-vslide[data-v-bg="siang"] .rp-bg-scrim,
    html:not([data-theme="dark"]) .rp-vslide[data-v-bg="auto"] .rp-bg-scrim {
        background: linear-gradient(90deg, rgba(13, 28, 23, .84) 0%, rgba(13, 28, 23, .52) 48%, rgba(13, 28, 23, .10) 100%);
    }
    .rp-vslide[data-v-bg="sore"] { --s1-ink: #FFF7F0; --s1-soft: #F2D8C8 }
    .rp-vslide[data-v-bg="sore"] .rp-bg-scrim {
        background: linear-gradient(90deg, rgba(28, 16, 24, .84) 0%, rgba(28, 16, 24, .52) 48%, rgba(28, 16, 24, .10) 100%);
    }
    .rp-vslide[data-v-bg="sore"] .rp-s1-badge { background: rgba(242, 165, 107, .22); color: #FFD17E; border-color: rgba(255, 209, 126, .45) }
    .rp-vslide[data-v-bg="malam"] .rp-bg-scrim,
    html[data-theme="dark"] .rp-vslide[data-v-bg="auto"] .rp-bg-scrim {
        background: linear-gradient(90deg, rgba(5, 13, 18, .82) 0%, rgba(5, 13, 18, .48) 48%, rgba(5, 13, 18, .10) 100%);
    }
    .rp-vslide:not([data-v-bg="none"]):not([data-v-bg="sore"]) .rp-s1-badge {
        background: rgba(79, 143, 70, .24); color: #B6E8CE; border-color: rgba(156, 216, 193, .45);
    }
    .rp-vslide:not([data-v-bg="none"]) .rp-vc { background: rgba(11, 24, 19, .70); border-color: #8FC987; backdrop-filter: blur(8px) }
    .rp-vslide:not([data-v-bg="none"]) .rp-vc-ico { background: rgba(143, 201, 135, .18); color: #B6E8CE }
    .rp-vslide:not([data-v-bg="none"]) .rp-vc-label,
    .rp-vslide:not([data-v-bg="none"]) .rp-vc-exp { color: #D3E3DC }
    .rp-vslide:not([data-v-bg="none"]) .rp-vc-code { color: #E6F5E8; background: rgba(143, 201, 135, .18); border-color: rgba(143, 201, 135, .4) }
    .rp-vslide:not([data-v-bg="none"]) .rp-vc-all { background: rgba(11, 24, 19, .55); color: #B6E8CE; border-color: #8FC987 }
    .rp-vslide:not([data-v-bg="none"]) .rp-vc-all:hover { background: #8FC987; color: #0F1714 }

    /* Kartu voucher bergaya tiket presisi (pengganti border putus-putus monoton) */
    .rp-vticket { position: relative; max-width: 470px; width: 100%; border-radius: 18px; overflow: hidden; background: rgba(11, 24, 19, .74); border: 1px solid rgba(182, 232, 206, .30); box-shadow: 0 20px 36px -18px rgba(0, 0, 0, .55), inset 0 1px 0 rgba(255, 255, 255, .08); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px) }
    .rp-vslide[data-v-bg="sore"] .rp-vticket { background: rgba(28, 16, 24, .76); border-color: rgba(255, 209, 126, .32) }
    .rp-vslide[data-v-bg="none"] .rp-vticket { background: #fff; border-color: #C5D9D1; box-shadow: 0 14px 28px -18px rgba(16, 40, 28, .35) }
    html[data-theme="dark"] .rp-vslide[data-v-bg="none"] .rp-vticket { background: rgba(0, 0, 0, .42); border-color: rgba(143, 201, 135, .38) }

    .rp-vt-main { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 14px 18px }
    .rp-vt-left { display: flex; align-items: center; gap: 12px; min-width: 0 }
    .rp-vt-ico { flex: none; width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; background: rgba(182, 232, 206, .16); color: #B6E8CE; border: 1px solid rgba(182, 232, 206, .25) }
    .rp-vslide[data-v-bg="sore"] .rp-vt-ico { background: rgba(255, 209, 126, .16); color: #FFD17E; border-color: rgba(255, 209, 126, .28) }
    .rp-vslide[data-v-bg="none"] .rp-vt-ico { background: #E2ECE9; color: #2D5A27; border-color: #C5D9D1 }
    html[data-theme="dark"] .rp-vslide[data-v-bg="none"] .rp-vt-ico { background: rgba(143, 201, 135, .15); color: #A9D6A1; border-color: rgba(143, 201, 135, .3) }

    .rp-vt-lbl { display: block; font-size: 10.5px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #C5DBD2 }
    .rp-vslide[data-v-bg="sore"] .rp-vt-lbl { color: #F0D2BF }
    .rp-vslide[data-v-bg="none"] .rp-vt-lbl { color: #4B5563 }
    html[data-theme="dark"] .rp-vslide[data-v-bg="none"] .rp-vt-lbl { color: #C9D8D0 }

    .rp-vt-coderow { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-top: 5px }
    .rp-vt-code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 16px; font-weight: 800; letter-spacing: .09em; color: #F2FBF7; background: rgba(255, 255, 255, .10); border: 1px solid rgba(182, 232, 206, .32); padding: 4px 11px; border-radius: 9px; user-select: text; -webkit-user-select: text; cursor: text }
    .rp-vslide[data-v-bg="sore"] .rp-vt-code { border-color: rgba(255, 209, 126, .35) }
    .rp-vslide[data-v-bg="none"] .rp-vt-code { color: #14391D; background: #E4F4E7; border-color: #B9D9BE }
    html[data-theme="dark"] .rp-vslide[data-v-bg="none"] .rp-vt-code { color: #E6F5E8; background: rgba(143, 201, 135, .18); border-color: rgba(143, 201, 135, .4) }

    .rp-vt-copy { display: inline-flex; align-items: center; gap: 5px; background: #2D5A27; color: #fff; font-weight: 700; font-size: 12px; padding: 6px 12px; border-radius: 9px; cursor: pointer; border: 1px solid rgba(182, 232, 206, .35); transition: background .2s, transform .15s }
    .rp-vt-copy:hover { background: #3F7D37; transform: translateY(-1px) }
    .rp-vslide[data-v-bg="sore"] .rp-vt-copy { background: #B8613C; border-color: rgba(255, 209, 126, .4) }
    .rp-vslide[data-v-bg="sore"] .rp-vt-copy:hover { background: #C96E47 }

    .rp-vt-disc { flex: none; padding: 5px 12px; border-radius: 999px; font-size: 10.5px; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; background: #B6E8CE; color: #0E241C; box-shadow: 0 4px 12px -4px rgba(0, 0, 0, .35) }
    .rp-vslide[data-v-bg="sore"] .rp-vt-disc { background: #FFD17E; color: #261419 }

    .rp-vt-tear { position: relative; border-top: 1px dashed rgba(255, 255, 255, .20); padding: 9px 18px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; background: rgba(0, 0, 0, .18) }
    .rp-vt-tear::before, .rp-vt-tear::after { content: ""; position: absolute; top: -7px; width: 13px; height: 13px; border-radius: 50%; background: rgba(13, 28, 23, .92); border: 1px solid rgba(182, 232, 206, .28) }
    .rp-vt-tear::before { left: -7px }
    .rp-vt-tear::after { right: -7px }
    .rp-vslide[data-v-bg="sore"] .rp-vt-tear::before, .rp-vslide[data-v-bg="sore"] .rp-vt-tear::after { background: rgba(28, 16, 24, .92); border-color: rgba(255, 209, 126, .28) }
    .rp-vslide[data-v-bg="none"] .rp-vt-tear { border-top-color: #D5E1DC; background: #F4F7F6 }
    .rp-vslide[data-v-bg="none"] .rp-vt-tear::before, .rp-vslide[data-v-bg="none"] .rp-vt-tear::after { background: #fff; border-color: #C5D9D1 }

    .rp-vt-exp { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; color: #D3E3DC }
    .rp-vslide[data-v-bg="sore"] .rp-vt-exp { color: #F0D2BF }
    .rp-vslide[data-v-bg="none"] .rp-vt-exp { color: #3B4A42 }
    .rp-vt-hint { font-size: 11px; color: rgba(211, 227, 220, .72) }
    .rp-vslide[data-v-bg="sore"] .rp-vt-hint { color: rgba(240, 210, 191, .75) }
    .rp-vslide[data-v-bg="none"] .rp-vt-hint { color: #6B7280 }

    @media(max-width:520px) {
        .rp-vt-main { flex-direction: column; align-items: flex-start }
    }

    /* ===== Grid Penerbit (di bawah e-book) ===== */
    .rp-pubs { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 14px }
    @media (max-width: 1024px) { .rp-pubs { grid-template-columns: repeat(3, minmax(0, 1fr)) } }
    @media (max-width: 560px) { .rp-pubs { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px } }
    .rp-pub-card {
        position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;
        width: 100%; min-height: 74px; padding: 12px 14px; border: 0; border-radius: 14px;
        color: #FFFFFF; font: 700 13px/1.3 "Plus Jakarta Sans", system-ui, sans-serif; text-align: center;
        text-decoration: none; cursor: pointer; background: var(--pub-bg);
        box-shadow: 0 10px 20px -14px rgba(15, 23, 42, .45); transition: transform .2s ease, box-shadow .2s ease;
    }
    .rp-pub-card::before, .rp-pub-card::after {
        content: ""; position: absolute; pointer-events: none; border-radius: 50%; background: rgba(255, 255, 255, .11);
    }
    .rp-pub-card::before { width: 130%; height: 68px; left: -28%; bottom: -44px }
    .rp-pub-card::after { width: 120%; height: 64px; right: -30%; bottom: -46px; background: rgba(255, 255, 255, .07) }
    .rp-pub-card:hover { transform: translateY(-3px); box-shadow: 0 16px 26px -14px rgba(15, 23, 42, .55) }
    .rp-pub-card span { position: relative; z-index: 1; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden }
    .rp-pubmodal-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px }
    @media (max-width: 640px) { .rp-pubmodal-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) } }

    .rp-stage { position: relative; width: 100%; height: 100%; transform: perspective(1000px) rotateX(calc(var(--rx, 0deg)*.35)) rotateY(calc(var(--ry, 0deg)*.35)); transform-style: preserve-3d; transition: transform .25s ease-out }
    .rp-sh { position: absolute; left: -14px; right: -14px; bottom: 20px; height: 14px; border-radius: 8px; background: linear-gradient(180deg, #EAF1EE, #CFDCD6); box-shadow: 0 26px 26px -16px rgba(16, 40, 28, .38) }
    html[data-theme="dark"] .rp-sh { background: linear-gradient(180deg, #2B3D36, #1F2E28); box-shadow: 0 26px 26px -16px rgba(0, 0, 0, .7) }
    .rp-hbook { position: absolute; bottom: 34px; display: block; background: var(--tint, #3F5B4A); border-radius: 3px 9px 9px 3px; box-shadow: 0 32px 34px -20px rgba(16, 40, 28, .6); transition: transform .4s cubic-bezier(.2, .7, .2, 1), box-shadow .4s; cursor: pointer }
    .rp-hbook img { display: block; width: 100%; height: 100%; object-fit: cover; border-radius: inherit }
    .rp-hbook::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 11px; z-index: 2; pointer-events: none; border-radius: 3px 0 0 3px; background: linear-gradient(90deg, rgba(0, 0, 0, .32), rgba(255, 255, 255, .16)) }
    .rp-hbook::after { content: ""; position: absolute; right: -7px; top: 4px; bottom: -3px; width: 8px; border-radius: 0 3px 3px 0; background: linear-gradient(90deg, #CBD8D2, #EDF3F0) }
    .rp-hbook:hover { transform: translateY(-10px); box-shadow: 0 44px 40px -22px rgba(16, 40, 28, .55) }
    .rp-hb1 { left: 22px; width: 196px; height: 282px }
    .rp-hb2 { left: 250px; width: 154px; height: 226px }
    .rp-hb-logo { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; background: #fff; border: 1px solid var(--rp-line); color: #1F2937; cursor: default }
    .rp-hb-logo:hover { transform: none }
    .rp-hb-logoimg { width: 72px !important; height: 72px !important; object-fit: contain !important; border-radius: 0 !important }
    .rp-hb-logo b { font-size: 17px; text-align: center; line-height: 1.15 }

    main section h2.font-serif[data-g] { position: relative; isolation: isolate }
    main section h2.font-serif[data-g]::before { content: attr(data-g); position: absolute; left: -2px; top: -.55em; font-size: 1.9em; font-weight: 800; line-height: 1; white-space: nowrap; color: var(--rp-ink); opacity: .045; pointer-events: none; z-index: -1; max-width: 90vw; overflow: hidden }
    html[data-theme="dark"] .rp-content h2, html[data-theme="dark"] .rp-content h3 { color: var(--rp-ink) }

    .rp-vc-exp.absolute { padding: 4px 12px; border-radius: 999px; background: rgba(255, 255, 255, .88); color: #1F3A2A; box-shadow: 0 2px 8px rgba(0, 0, 0, .15) }
    html[data-theme="dark"] .rp-vc-exp.absolute { background: rgba(11, 21, 16, .82); color: #E6F5E8; border: 1px solid rgba(143, 201, 135, .35); backdrop-filter: blur(6px) }

    .rp-all { border-radius: 8px; border: 0; background: #fff; color: var(--rp-gold); box-shadow: 0 10px 24px -14px rgba(16, 40, 28, .45); padding: 9px 18px; cursor: pointer }
    .rp-all:hover { background: #E2ECE9; color: #234A1F }
    html[data-theme="dark"] .rp-all { background: var(--rp-surface); color: #8FC987; box-shadow: none; border: 1px solid var(--rp-line) }

    .rp-cats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 70px 28px; padding-top: 56px }
    .rp-cat { position: relative; display: flex; align-items: center; min-height: 116px; padding: 0 26px; border-radius: 14px; background: var(--rp-card); box-shadow: 0 22px 34px -26px rgba(16, 40, 28, .5); text-decoration: none; color: var(--rp-ink); transition: box-shadow .3s, background .3s; cursor: pointer }
    .rp-cat:hover { box-shadow: 0 30px 40px -24px rgba(16, 40, 28, .55) }
    .rp-cat-name b { display: block; font-size: 20px; font-weight: 700; line-height: 1.2 }
    .rp-cat-name small { display: block; margin-top: 4px; font-size: 12px; color: var(--rp-soft) }
    .rp-cat-books { position: absolute; right: 30px; bottom: 0; display: flex; align-items: flex-end }
    .rp-cat-books img, .rp-cat-books i { display: block; object-fit: cover; border-radius: 3px 6px 6px 3px; background: var(--c); box-shadow: 0 14px 18px -10px rgba(16, 40, 28, .55); transition: transform .35s cubic-bezier(.2, .7, .2, 1) }
    .rp-cat-books img:nth-child(1), .rp-cat-books i { width: 104px; height: 150px; position: relative; z-index: 3 }
    .rp-cat-books img:nth-child(2) { width: 84px; height: 128px; margin-left: -16px; position: relative; z-index: 2 }
    .rp-cat-books img:nth-child(3) { width: 70px; height: 110px; margin-left: -14px; position: relative; z-index: 1 }
    .rp-cat:hover .rp-cat-books img:nth-child(1) { transform: translateY(-6px) }
    .rp-cat:hover .rp-cat-books img:nth-child(2) { transform: translateY(-4px) }
    .rp-cat:hover .rp-cat-books img:nth-child(3) { transform: translateY(-2px) }
    @media(max-width:760px) { .rp-cats { grid-template-columns: 1fr } }

    .rp-niche { height: auto; padding-bottom: 6px }
    .rp-arch, .rp-ledge { display: none }
    .rp-niche::after { content: ""; position: absolute; z-index: 0; left: 50%; bottom: -6px; width: 78%; height: 26px; transform: translateX(-50%); background: radial-gradient(closest-side, color-mix(in srgb, var(--tint) 60%, transparent), transparent); filter: blur(7px); opacity: .75; pointer-events: none; transition: opacity .4s, transform .4s }
    .rp-card:hover .rp-niche::after { transform: translateX(-50%) scale(1.1); opacity: 1 }
    .rp-niche .rp-cover { position: relative; z-index: 3; left: auto; bottom: auto; width: 88%; margin: 0 auto; aspect-ratio: 3/4; transform: none; transform-origin: 50% 100%; border-radius: 3px 8px 8px 3px; box-shadow: 0 20px 24px -16px color-mix(in srgb, var(--tint) 75%, #000) }
    .rp-card:hover .rp-niche .rp-cover { transform: translateY(-6px); box-shadow: 0 30px 30px -18px color-mix(in srgb, var(--tint) 80%, #000) }
    .rp-niche .rp-rib { right: 14% }
    .rp-meta { padding: 16px 4px 0 }
    .rp-price { background: none; border-radius: 0; padding: 0; color: var(--rp-gold); font-size: 15px }
    html[data-theme="dark"] .rp-price { background: none; color: #8FC987 }
    .rp-price.rp-free { background: #DDE8DD; color: #2f5a3c; border-radius: 999px; padding: 3px 11px }
    .rp-rec { background: var(--rp-card); border: 1px solid var(--rp-line); box-shadow: 0 26px 40px -34px rgba(16, 40, 28, .5) }
    html[data-theme="dark"] .rp-rec { background: linear-gradient(135deg, rgba(111, 127, 94, .18), var(--rp-surface)) }
    .rp-trust { box-shadow: 0 26px 40px -34px rgba(16, 40, 28, .5) !important }
    .rp-chip { cursor: pointer }
    @media(max-width:768px) { .rp-hero { border-radius: 1.5rem !important } }

    .rp-vc { display: flex; align-items: center; gap: 14px; max-width: 32rem; padding: 14px 18px; border-radius: 18px; background: #fff; border: 1.5px dashed #2D5A27; box-shadow: 0 10px 24px -16px rgba(16, 40, 28, .4) }
    .rp-vc-ico { flex: none; display: grid; place-items: center; width: 44px; height: 44px; border-radius: 12px; background: #E2ECE9; color: #2D5A27 }
    .rp-vc-label { display: block; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #3B4A42 }
    .rp-vc-row { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-top: 6px }
    .rp-vc-code { font-family: ui-monospace, monospace; font-size: 17px; font-weight: 800; letter-spacing: .1em; color: #14391D; background: #E4F4E7; border: 1px solid #B9D9BE; padding: 4px 12px; border-radius: 10px }
    .rp-vc-copy { background: #2D5A27; color: #fff; font-weight: 700; font-size: 12px; padding: 6px 12px; border-radius: 8px; cursor: pointer; transition: background .2s }
    .rp-vc-copy:hover { background: #234A1F }
    .rp-vc-exp { font-size: 12px; font-weight: 600; color: #3B4A42 }
    html[data-theme="dark"] .rp-vc { background: rgba(0, 0, 0, .35); border-color: #8FC987 }
    html[data-theme="dark"] .rp-vc-ico { background: rgba(143, 201, 135, .15); color: #A9D6A1 }
    html[data-theme="dark"] .rp-vc-label, html[data-theme="dark"] .rp-vc-exp { color: #C9D8D0 }
    html[data-theme="dark"] .rp-vc-code { color: #E6F5E8; background: rgba(143, 201, 135, .18); border-color: rgba(143, 201, 135, .4) }
    .rp-vc-all { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; padding: 9px 16px; border-radius: 999px; font-size: 13px; font-weight: 700; color: #2D5A27; background: #fff; border: 1px solid #2D5A27; cursor: pointer; transition: background .2s, color .2s }
    .rp-vc-all:hover { background: #2D5A27; color: #fff }
    html[data-theme="dark"] .rp-vc-all { background: transparent; color: #A9D6A1; border-color: #8FC987 }
    html[data-theme="dark"] .rp-vc-all:hover { background: #8FC987; color: #0F1714 }
    .rp-vmodal { width: min(520px, calc(100% - 24px)) }
    .rp-vm-body { padding: 28px 24px 24px; max-height: calc(100dvh - 24px); overflow: auto }
    .rp-vm-body h2 { font-size: 24px; font-weight: 700; margin: 0; padding-right: 44px }
    .rp-vm-sub { margin: 6px 0 18px; font-size: 13px; color: var(--rp-soft) }
    .rp-vm-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 12px }
    .rp-vm-list .rp-vc { max-width: none }
    @media(min-width:640px) { .rp-s1.rp-vslide { padding-left: 5.5rem; padding-right: 5.5rem } }

    .rp-card { padding: 12px; background: var(--rp-card); border: 1px solid var(--rp-line); border-radius: 14px; transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease }
    .rp-card:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--rp-link) 55%, var(--rp-line)); box-shadow: 0 12px 24px -18px rgba(16, 40, 28, .45) }
    .rp-card .rp-niche { height: auto; padding: 0 }
    .rp-card .rp-niche::after, .rp-card .rp-cover::before { display: none }
    .rp-card .rp-niche .rp-cover, .rp-card:hover .rp-niche .rp-cover, .rp-card:hover .rp-cover { width: 100%; margin: 0; aspect-ratio: 3/4; transform: none; border-radius: 8px; box-shadow: 0 1px 4px rgba(0, 0, 0, .14) }
    .rp-card .rp-niche .rp-rib { top: 8px; right: 8px; width: 22px; height: 22px; padding: 0; place-items: center; border-radius: 50%; clip-path: none; background: #2D5A27; box-shadow: 0 1px 4px rgba(0, 0, 0, .3) }
    .rp-card .rp-meta { padding: 12px 0 0 }
    .rp-card .rp-title { font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif; font-size: 13.5px; font-weight: 600; line-height: 1.35; min-height: 2.7em }
    .rp-card .rp-by { font-size: 12px; margin: 4px 0 12px; color: var(--rp-soft) }
    .rp-card .rp-foot { border-radius: 0; border-top: 1px solid var(--rp-line); padding-top: 10px }
    .rp-card .rp-price { font-size: 13px; font-weight: 700 }
    .rp-card .rp-buy { padding: 6px 12px !important; border-radius: 8px !important; background: transparent !important; border: 1px solid var(--rp-line) !important; color: var(--rp-ink) !important; box-shadow: none !important; font-size: 12px; font-weight: 600; line-height: 1.2 }
    .rp-card .rp-buy:hover { background: var(--rp-surface2) !important; border-color: var(--rp-link) !important }
    .rp-card:hover .rp-buy { transform: none }

    #rp-modal.rp-bd { width: min(480px, calc(100% - 24px)); border-radius: 16px; border: 1px solid var(--rp-line) }
    #rp-modal.rp-bd[open] { display: flex; flex-direction: column }
    .rp-bd-h { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-bottom: 1px solid var(--rp-line) }
    .rp-bd-ht { font-size: 15px; font-weight: 600 }
    .rp-bd-x { display: grid; place-items: center; width: 32px; height: 32px; border: 0; border-radius: 8px; background: none; color: var(--rp-soft); cursor: pointer; transition: background .2s, color .2s }
    .rp-bd-x:hover { background: var(--rp-surface2); color: var(--rp-ink) }
    .rp-bd-body { flex: 1; min-height: 0; overflow-y: auto; padding: 20px }
    .rp-bd-cover { position: relative; width: 168px; aspect-ratio: 3/4; margin: 0 auto 20px; overflow: hidden; border-radius: 4px; background: linear-gradient(160deg, #3F7D37, #234A1F); box-shadow: 0 0 0 1px rgba(0, 0, 0, .08), 0 8px 18px -10px rgba(0, 0, 0, .4) }
    .rp-bd-cover img { width: 100%; height: 100%; object-fit: cover; display: block }
    .rp-bd-cover .fb { position: absolute; inset: 0; display: flex; align-items: flex-end; padding: 14px 12px; color: #fff; font: 700 16px/1.2 'Fraunces', Georgia, serif }
    .rp-bd-title { margin: 0 0 18px; font-size: 17px; font-weight: 700; line-height: 1.35; color: var(--rp-ink) }
    .rp-bd-sec { margin-bottom: 20px }
    .rp-bd-sec h3 { margin: 0 0 8px; font-size: 11px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--rp-soft) }
    .rp-bd-sec p { margin: 0; font-size: 14px; line-height: 1.65; color: var(--rp-ink); white-space: pre-line }
    .rp-bd-row { display: flex; justify-content: space-between; gap: 16px; padding: 11px 0; border-bottom: 1px solid var(--rp-line); font-size: 13px }
    .rp-bd-row dt { flex: none; color: var(--rp-soft) }
    .rp-bd-row dd { margin: 0; text-align: right; font-weight: 600; color: var(--rp-ink) }
    .rp-bd-f { padding: 14px 20px 18px; border-top: 1px solid var(--rp-line) }
    .rp-bd-price { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 12px; font-size: 13px; color: var(--rp-soft) }
    .rp-bd-price b { font-size: 18px; font-weight: 700; color: var(--rp-link) }
    .rp-bd-cta { display: flex; align-items: center; justify-content: center; min-height: 44px; border-radius: 10px; background: #2D5A27; color: #fff; font-size: 14px; font-weight: 700; text-decoration: none; transition: background .2s }
    .rp-bd-cta:hover { background: #234A1F }
    .rp-bd a:focus-visible, .rp-bd button:focus-visible { outline: 2px solid var(--rp-link); outline-offset: 2px }

    /* ===== Rak kategori: Linen Spines ===== */
    .rp-rak { display: flex; flex-direction: column; gap: 28px; width: 100%; max-width: 896px; margin: 0 auto }
    .rp-rak-books { display: flex; align-items: flex-end; justify-content: safe center; gap: 20px; padding: 40px 16px 0; overflow-x: auto; overflow-y: hidden; scrollbar-width: none }
    .rp-rak-books::-webkit-scrollbar { display: none }
    .rp-ls { flex: none; display: block; text-decoration: none; border-radius: 2px }
    .rp-ls:focus-visible { outline: 2px solid var(--rp-link); outline-offset: 2px }
    .rp-ls-book { position: relative; display: flex; transition: transform .3s cubic-bezier(.16, 1, .3, 1) }
    .rp-ls:hover .rp-ls-book, .rp-ls:focus-visible .rp-ls-book { transform: translateY(-12px) }
    .rp-ls-cap { position: absolute; left: 4px; right: 4px; z-index: 0; background: repeating-linear-gradient(90deg, var(--foil) 0 2px, var(--dark) 2px 4px) }
    .rp-ls-cap.is-top { top: -4px; height: 5px; border-radius: 2px 2px 0 0; opacity: .9 }
    .rp-ls-cap.is-bottom { bottom: -3px; height: 4px; border-radius: 0 0 2px 2px; opacity: .85 }
    .rp-ls-face {
        position: relative; z-index: 1; width: 100%; height: 100%; box-sizing: border-box; overflow: hidden; border-radius: 2px;
        display: flex; flex-direction: column; align-items: center; padding: 16px 6px;
        background-color: var(--cloth); color: var(--foil);
        background-image: repeating-linear-gradient(0deg, rgba(255, 255, 255, .07) 0 1px, transparent 1px 3px), repeating-linear-gradient(90deg, rgba(0, 0, 0, .10) 0 1px, transparent 1px 3px);
        box-shadow: 0 10px 18px -8px rgba(17, 19, 21, .35), inset 4px 0 6px -3px rgba(255, 255, 255, .14), inset -5px 0 8px -3px rgba(0, 0, 0, .3);
        transition: box-shadow .3s;
    }
    .rp-ls:hover .rp-ls-face { box-shadow: 0 20px 30px -10px rgba(17, 19, 21, .45), inset 4px 0 6px -3px rgba(255, 255, 255, .18), inset -5px 0 8px -3px rgba(0, 0, 0, .35) }
    .rp-ls-hinge { position: absolute; top: 0; bottom: 0; width: 1px; background: rgba(0, 0, 0, .25) }
    .rp-ls-hinge.is-left { left: 5px; box-shadow: 1px 0 0 rgba(255, 255, 255, .12) }
    .rp-ls-hinge.is-right { right: 5px; box-shadow: -1px 0 0 rgba(255, 255, 255, .08) }
    .rp-ls-bands { flex: none; align-self: stretch; display: flex; flex-direction: column; gap: 6px; padding: 4px 6px 0 }
    .rp-ls-bands.is-low { padding-top: 0; margin-bottom: 8px }
    .rp-ls-bands i { display: block; height: 3px; border-radius: 999px; background: var(--dark); box-shadow: 0 1px 0 rgba(255, 255, 255, .18), 0 -1px 1px rgba(0, 0, 0, .3) }
    .rp-ls-vol { flex: none; margin-top: 8px; font-family: 'Fraunces', Georgia, serif; font-size: 11px; letter-spacing: .2em; opacity: .8 }
    .rp-ls-mid { flex: 1; min-height: 0; margin: 8px 0; display: flex; align-items: center; justify-content: center }
    .rp-ls-title { max-height: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; writing-mode: vertical-rl; transform: rotate(180deg); font-family: 'Fraunces', Georgia, serif; font-size: 17px; font-weight: 600; line-height: 1.1; letter-spacing: .025em; text-shadow: 0 1px 1px rgba(0, 0, 0, .45) }
    .rp-ls-tag { flex: none; width: 80%; padding: 4px; text-align: center; border-radius: 1px; border: 1px solid rgba(0, 0, 0, .18); background: #F4EFE4; color: #1C1917; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; line-height: 1.25 }
    .rp-ls-tag small { display: block; font-size: 9px; letter-spacing: -.02em; color: #78716C }
    .rp-ls-tag b { display: block; font-size: 11px; font-weight: 600 }
    .rp-ls-pages { flex: none; align-self: center; width: 10px; height: calc(100% - 8px); margin-left: -10px; opacity: 0; border-radius: 0 1px 1px 0; background: repeating-linear-gradient(90deg, #F5EFE0 0 1px, #DDD3BD 1px 2px); box-shadow: inset 2px 0 4px rgba(0, 0, 0, .18); transition: opacity .3s, margin .3s }
    .rp-ls:hover .rp-ls-pages, .rp-ls:focus-visible .rp-ls-pages { margin-left: -1px; opacity: 1 }
    .rp-ls-shadow { display: block; width: 92%; height: 4px; margin: 2px auto 0; border-radius: 999px; background: rgba(0, 0, 0, .25); filter: blur(2px); opacity: .75; transition: width .3s, opacity .3s }
    .rp-ls:hover .rp-ls-shadow, .rp-ls:focus-visible .rp-ls-shadow { width: 75%; opacity: .4 }
    .rp-rak-plank { height: 16px; border-radius: 0 0 4px 4px; background: #D8CFC2; border-top: 1px solid #C4B8A7; box-shadow: inset 0 2px 0 rgba(255, 255, 255, .4), 0 8px 20px -6px rgba(0, 0, 0, .18) }
    html[data-theme="dark"] .rp-rak-plank { background: #2A2622; border-top-color: #3D3731; box-shadow: inset 0 2px 0 rgba(255, 255, 255, .1), 0 8px 20px -6px rgba(0, 0, 0, .5) }
    .rp-rak-note { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 4px 16px; margin-top: -16px; padding: 0 4px; font-size: 12px; color: var(--rp-soft) }
    .rp-rak-note span:last-child { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace }
    @media (max-width: 640px) { .rp-rak-books { gap: 12px } }
    @media (prefers-reduced-motion: reduce) { .rp-ls-book, .rp-ls-pages, .rp-ls-shadow { transition: none } }
</style>
@endpush

@section('content')

@php $home = \App\Models\SiteSetting::home(); @endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-8">

    @php
        $vouchers = collect($activeVouchers ?? ($activeVoucher ? [$activeVoucher] : []))->values();
        $activeVoucher = $vouchers->first();
        $heroBg = $home['hero_banner_theme'] ?? 'auto';
        $voucherBg = $home['voucher_banner_theme'] ?? 'auto';
        $hasBannerSvg = ($heroBg !== 'none') || ($activeVoucher && $voucherBg !== 'none');
    @endphp

    <div class="relative overflow-hidden rp-hero {{ $hasBannerSvg ? 'rp-has-svg' : '' }} rounded-3xl shadow-xl shadow-wine-950/20 border border-wine-900/10"
        x-data="{
             activeSlide: 0,
             totalSlides: {{ $activeVoucher ? 2 : 1 }},
             autoplayInterval: null,
             copiedVoucher: false,
             touchStartX: 0,
             touchEndX: 0,
             copyVoucherCode(code) {
                 var done = () => {
                     this.copiedVoucher = true;
                     setTimeout(() => { this.copiedVoucher = false; }, 2000);
                 };
                 if (navigator.clipboard && window.isSecureContext) {
                     navigator.clipboard.writeText(code).then(done).catch(() => {
                         this.fallbackCopy(code);
                         done();
                     });
                 } else {
                     this.fallbackCopy(code);
                     done();
                 }
             },
             fallbackCopy(text) {
                 var ta = document.createElement('textarea');
                 ta.value = text;
                 ta.setAttribute('readonly', '');
                 ta.style.position = 'fixed';
                 ta.style.opacity = '0';
                 document.body.appendChild(ta);
                 ta.select();
                 try { document.execCommand('copy'); } catch (e) {}
                 document.body.removeChild(ta);
             },
             init() {
                 this.startAutoplay();
             },
             startAutoplay() {
                 this.stopAutoplay();
                 this.autoplayInterval = setInterval(() => {
                     this.nextSlide();
                 }, 6000);
             },
             stopAutoplay() {
                 if (this.autoplayInterval) clearInterval(this.autoplayInterval);
             },
             nextSlide() {
                 this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
             },
             prevSlide() {
                 this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
             },
             handleTouchStart(e) {
                 this.stopAutoplay();
                 this.touchStartX = e.changedTouches[0].screenX;
             },
             handleTouchEnd(e) {
                 this.touchEndX = e.changedTouches[0].screenX;
                 this.handleSwipe();
                 this.startAutoplay();
             },
             handleSwipe() {
                 if (this.touchEndX < this.touchStartX - 40) {
                     this.nextSlide();
                 }
                 if (this.touchEndX > this.touchStartX + 40) {
                     this.prevSlide();
                 }
             }
         }" @mouseenter="stopAutoplay()" @mouseleave="startAutoplay()" @touchstart="handleTouchStart($event)"
        @touchend="handleTouchEnd($event)">

        @if($activeVoucher)
            <button @click="prevSlide()"
                class="absolute left-4 top-1/2 -translate-y-1/2 z-40 bg-black/60 hover:bg-gold-500 hover:text-stone-900 text-gold-400 backdrop-blur-md p-3 rounded-full transition-all duration-300 flex items-center justify-center cursor-pointer shadow-xl border border-white/20 active:scale-95"
                aria-label="Sebelumnya">
                <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button @click="nextSlide()"
                class="absolute right-4 top-1/2 -translate-y-1/2 z-40 bg-black/60 hover:bg-gold-500 hover:text-stone-900 text-gold-400 backdrop-blur-md p-3 rounded-full transition-all duration-300 flex items-center justify-center cursor-pointer shadow-xl border border-white/20 active:scale-95"
                aria-label="Berikutnya">
                <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        @endif

        <div class="relative w-full flex transition-transform duration-700 ease-out"
            :style="`transform: translateX(-${activeSlide * 100}%)`">

            <!-- SLIDE 1 -->
            @php
                $heroTints = ['#2D5A27', '#3F7D37', '#6F7F5E', '#4F8F46', '#234A1F', '#3E6B38', '#5C6B7A'];
                $heroBooks = collect($popularBooks ?? [])->filter(function ($b) {
                    $c = data_get($b, 'cover_image');
                    return $c && $c !== 'default_cover.jpg';
                })->take(2)->values();
            @endphp
            <div
                class="rp-s1 w-full shrink-0 p-7 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8 relative overflow-hidden"
                data-hero-bg="{{ $heroBg }}">
                @if($heroBg !== 'none')
                    <div class="rp-bg-layer" aria-hidden="true">
                        @include('partials.banner-mercusuar-svg')
                        <div class="rp-bg-scrim"></div>
                    </div>
                @endif
                <div class="rp-rise relative z-10 max-w-xl text-center md:text-left space-y-4">
                    <span
                        class="rp-s1-badge inline-flex items-center gap-1.5 text-xs font-semibold px-3.5 py-1.5 rounded-full">
                        {{ $home['hero_badge'] }}
                    </span>
                    <h1
                        class="rp-s1-h font-serif text-4xl sm:text-5xl md:text-6xl font-extrabold tracking-tight leading-[1.05] text-balance">
                        {{ $home['hero_title'] }}
                    </h1>
                    <p class="rp-s1-p text-xs sm:text-sm leading-relaxed">
                        {!! \App\Models\SiteSetting::bold($home['hero_text'], 'rp-s1-h font-semibold') !!}
                    </p>

                    <!-- Statistik Akurat dari Database -->
                    <div class="grid grid-cols-2 gap-6 pt-2">
                        <div>
                            <span class="rp-s1-stat1 block text-3xl font-black font-serif">{{ $totalBooks ?? 0 }}+</span>
                            <span class="rp-s1-p text-xs sm:text-sm mt-0.5 block">Koleksi E-Book</span>
                        </div>
                        <div>
                            <span class="rp-s1-stat2 block text-3xl font-black font-serif">{{ $totalUsers ?? 0 }}+</span>
                            <span class="rp-s1-p text-xs sm:text-sm mt-0.5 block">Pengguna Aktif</span>
                        </div>
                    </div>

                    <div class="pt-4 flex flex-col sm:flex-row items-center gap-4">
                        <a href="{{ Auth::check() ? route('books.index') : route('login') }}"
                            class="rp-cta font-bold text-sm px-6 py-3 rounded-2xl transition flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                            {{ $home['hero_cta'] }}
                        </a>
                        <div
                            class="rp-info inline-flex items-center gap-2.5 px-4 py-2.5 rounded-2xl text-[10px] sm:text-xs text-left">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ $home['hero_info'] }}</span>
                        </div>
                    </div>

                    <ul
                        class="rp-trustrow flex flex-wrap items-center justify-center md:justify-start gap-x-6 gap-y-2 pt-2 text-xs font-medium">
                        <li>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Pembayaran aman via Midtrans
                        </li>
                        <li>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Baca langsung di browser
                        </li>
                    </ul>

                    @isset($continueReading)
                        <a href="{{ route('books.show', $continueReading->url_key ?? $continueReading->id) }}" class="rp-resume">
                            <span class="min-w-0 flex-1">
                                <span class="block text-[11px] text-wine-200">Lanjutkan membaca</span>
                                <span
                                    class="block font-serif font-bold text-white truncate">{{ $continueReading->title }}</span>
                                <i><b style="width: {{ (int) ($continueReading->progress ?? 0) }}%"></b></i>
                            </span>
                            <span class="text-xs font-bold text-gold-400">Lanjut</span>
                        </a>
                    @endisset
                </div>

                <div class="relative z-10 shrink-0 hidden md:flex items-end justify-center w-[440px] h-[330px]">
                    <div id="rp-book" class="rp-book rp-stage">
                        <span class="rp-sh" aria-hidden="true"></span>
                        @forelse($heroBooks as $hb)
                            @php
                                $hbId = data_get($hb, 'id', 1);
                                $hbKey = (is_object($hb) && !empty($hb->slug)) ? $hb->slug : (is_array($hb) ? ($hb['slug'] ?? $hbId) : $hbId);
                                $hbUrl = Auth::check() ? route('books.show', $hbKey) : route('login');
                                $hbTitle = data_get($hb, 'title', 'Judul Buku');
                            @endphp
                            <a href="{{ $hbUrl }}" class="rp-hbook {{ $loop->first ? 'rp-hb1' : 'rp-hb2' }}"
                                style="--tint: {{ $heroTints[((int) $hbId) % count($heroTints)] }}"
                                title="{{ $hbTitle }}">
                                <img src="{{ data_get($hb, 'cover_url') }}" alt="Sampul {{ $hbTitle }}" loading="lazy">
                            </a>
                        @empty
                            <span class="rp-hbook rp-hb1 rp-hb-logo">
                                <img src="{{ asset('images/logo-tunas.svg') }}" alt="Logo Ruang Pustaka"
                                    class="rp-hb-logoimg">
                                <b class="font-serif">Ruang<br>Pustaka</b>
                            </span>
                        @endforelse
                    </div>
                </div>
            </div>

            @if($activeVoucher)
                @php
                    $discountLabel = $activeVoucher->type === 'percentage'
                        ? number_format($activeVoucher->value, 0) . '%'
                        : 'Rp ' . number_format($activeVoucher->value, 0, ',', '.');
                @endphp

                <!-- SLIDE 2: Voucher -->
                <div class="rp-s1 rp-vslide w-full shrink-0 p-7 sm:p-12 relative overflow-hidden flex flex-col justify-between"
                    data-v-bg="{{ $voucherBg }}">
                    @if($voucherBg !== 'none')
                        <div class="rp-bg-layer" aria-hidden="true">
                            @include('partials.banner-voucher-svg')
                            <div class="rp-bg-scrim"></div>
                        </div>
                    @else
                        <div class="absolute -top-16 -right-16 w-80 h-80 rounded-full border border-emerald-600/10 dark:border-emerald-400/10 pointer-events-none hidden sm:block"></div>
                        <div class="absolute -top-32 -right-32 w-[28rem] h-[28rem] rounded-full border border-emerald-600/10 dark:border-emerald-400/10 pointer-events-none hidden sm:block"></div>
                        <div class="absolute -top-48 -right-48 w-[36rem] h-[36rem] rounded-full border border-emerald-600/10 dark:border-emerald-400/10 pointer-events-none hidden sm:block"></div>
                    @endif

                    <div class="relative z-10 flex-1 flex flex-col justify-center">
                        <div class="max-w-xl space-y-3.5">
                            <div
                                class="rp-s1-badge inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide">
                                <span class="flex h-2 w-2 rounded-full bg-emerald-600 dark:bg-gold-500 animate-pulse"></span>
                                <span>{{ $home['voucher_badge'] }}</span>
                            </div>

                            <h1
                                class="rp-s1-h font-serif text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight leading-[1.15]">
                                {{ $home['voucher_title'] }}
                            </h1>

                            <p class="rp-s1-p text-xs sm:text-sm leading-relaxed max-w-lg">
                                {{ $home['voucher_text'] }}
                            </p>

                            <div class="rp-vticket">
                                <div class="rp-vt-main">
                                    <div class="rp-vt-left">
                                        <div class="rp-vt-ico" aria-hidden="true">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <span class="rp-vt-lbl">Kode Voucher E-Book</span>
                                            <div class="rp-vt-coderow">
                                                <span class="rp-vt-code">{{ $activeVoucher->code }}</span>
                                                <button type="button" class="rp-vt-copy select-none"
                                                    @click="copyVoucherCode(@js($activeVoucher->code))">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                    </svg>
                                                    <span x-text="copiedVoucher ? 'Tersalin!' : 'Salin'"></span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="rp-vt-disc select-none">DISKON {{ $discountLabel }}</span>
                                </div>
                                <div class="rp-vt-tear">
                                    <span class="rp-vt-exp">
                                        <svg class="w-3.5 h-3.5 shrink-0 opacity-80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        Berlaku hingga {{ $activeVoucher->expires_at ? $activeVoucher->expires_at->translatedFormat('d M Y') : 'tanpa batas waktu' }}
                                    </span>
                                    <span class="rp-vt-hint">Klik salin atau blok kode</span>
                                </div>
                            </div>

                            @if($vouchers->count() > 1)
                                <button type="button" class="rp-vc-all select-none" onclick="rpOpenVouchers()">
                                    Lihat semua voucher ({{ $vouchers->count() }})
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <div class="absolute bottom-4 left-0 right-0 z-20 flex justify-center items-center space-x-2">
            <button @click="activeSlide = 0; stopAutoplay(); startAutoplay();"
                :class="activeSlide === 0 ? 'bg-gold-400 w-7' : 'bg-white/40 w-2.5 hover:bg-white/70'"
                class="h-2.5 rounded-full transition-all duration-300 cursor-pointer shadow-sm"
                aria-label="Slide 1">
            </button>
            @if($activeVoucher)
                <button @click="activeSlide = 1; stopAutoplay(); startAutoplay();"
                    :class="activeSlide === 1 ? 'bg-gold-400 w-7' : 'bg-white/40 w-2.5 hover:bg-white/70'"
                    class="h-2.5 rounded-full transition-all duration-300 cursor-pointer shadow-sm"
                    aria-label="Slide 2">
                </button>
            @endif
        </div>
    </div>

</div>

<div class="rp-content max-w-7xl mx-auto mt-12 px-4 sm:px-6 pb-16 space-y-12">
    @php
        $safeCategories = $categories ?? [];
        // [warna kain, warna gelap, warna foil, tinggi, lebar]
        $rakStyles = [
            ['#7A3B2E', '#52261D', '#EBCB8B', 300, 66],
            ['#1F4E5A', '#12343D', '#E3D3A8', 284, 60],
            ['#2F4A34', '#1D3022', '#E8CF94', 316, 70],
            ['#2B3555', '#1A2138', '#D9C48F', 296, 64],
            ['#8A6A2F', '#5E471D', '#FBF0D2', 324, 68],
            ['#4A2338', '#301524', '#E6C690', 288, 62],
            ['#3B4045', '#25292D', '#D8C9A3', 308, 66],
            ['#5B6240', '#3D422A', '#F1E2B6', 292, 60],
        ];
        $rakRoman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];
        $rakCats = collect($safeCategories)->filter(function ($c) {
            $b = is_array($c) ? ($c['books'] ?? []) : ($c->books ?? []);
            return count($b) > 0;
        })->values();
    @endphp
    @if($rakCats->count() > 0)
        <section class="space-y-6" aria-labelledby="rp-cat-title">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2.5">
                    <div class="rp-bar"></div>
                    <h2 id="rp-cat-title"
                        class="font-serif text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900">
                        Jelajahi Buku Berdasarkan Kategori</h2>
                </div>
            </div>
            <div class="rp-rak">
                @foreach($rakCats->chunk(8) as $rowIndex => $rakRow)
                    <div class="rp-rak-row">
                        <div class="rp-rak-books">
                            @foreach($rakRow as $category)
                                @php
                                    $catBooks = is_array($category) ? ($category['books'] ?? []) : ($category->books ?? []);
                                    $catId = is_array($category) ? ($category['id'] ?? 1) : $category->id;
                                    $catSlug = is_array($category) ? ($category['slug'] ?? $catId) : ($category->slug ?? $category->id);
                                    $catName = is_array($category) ? ($category['name'] ?? 'Kategori') : $category->name;
                                    $i = ($rowIndex * 8) + $loop->index;
                                    [$cloth, $dark, $foil, $spineH, $spineW] = $rakStyles[$i % 8];
                                    $volume = $rakRoman[$i % 8];
                                    $callNo = mb_strtoupper(mb_substr($catName, 0, 3)) . '.' . str_pad($i + 1, 2, '0', STR_PAD_LEFT);
                                    $catUrl = Auth::check() ? route('books.index', ['category' => $catSlug]) : route('login');
                                @endphp
                                <a href="{{ $catUrl }}" class="rp-ls"
                                    style="--cloth: {{ $cloth }}; --dark: {{ $dark }}; --foil: {{ $foil }}"
                                    title="{{ $catName }}"
                                    aria-label="Buka kategori {{ $catName }} ({{ count($catBooks) }} ebook)">
                                    <span class="rp-ls-book" style="height: {{ $spineH }}px; width: {{ $spineW }}px">
                                        <span class="rp-ls-cap is-top" aria-hidden="true"></span>
                                        <span class="rp-ls-face">
                                            <span class="rp-ls-hinge is-left" aria-hidden="true"></span>
                                            <span class="rp-ls-hinge is-right" aria-hidden="true"></span>
                                            <span class="rp-ls-bands" aria-hidden="true"><i></i><i></i></span>
                                            <span class="rp-ls-vol">{{ $volume }}</span>
                                            <span class="rp-ls-mid"><span class="rp-ls-title">{{ $catName }}</span></span>
                                            <span class="rp-ls-bands is-low" aria-hidden="true"><i></i></span>
                                            <span class="rp-ls-tag">
                                                <small>{{ $callNo }}</small>
                                                <b>{{ count($catBooks) }} JLD</b>
                                            </span>
                                        </span>
                                        <span class="rp-ls-pages" aria-hidden="true"></span>
                                        <span class="rp-ls-cap is-bottom" aria-hidden="true"></span>
                                    </span>
                                    <span class="rp-ls-shadow" aria-hidden="true"></span>
                                </a>
                            @endforeach
                        </div>
                        <div class="rp-rak-plank" aria-hidden="true"></div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @php
        $ownedIds = isset($purchasedBookIds) ? (array) $purchasedBookIds : [];
        $bookCatMap = [];
        foreach (($categories ?? []) as $c) {
            $cn = is_array($c) ? ($c['name'] ?? '') : ($c->name ?? '');
            $cb = is_array($c) ? ($c['books'] ?? []) : ($c->books ?? []);
            foreach ($cb as $cbk) {
                $cid = data_get($cbk, 'id');
                if ($cid !== null && $cn !== '') {
                    $bookCatMap[$cid][] = $cn;
                }
            }
        }
        $tints = ['#2D5A27', '#3F7D37', '#6F7F5E', '#4F8F46', '#234A1F', '#3E6B38', '#5C6B7A'];
        $renderBookCard = function ($book) use ($ownedIds, $tints, $bookCatMap) {
            $targetKey = (is_object($book) && !empty($book->slug)) ? $book->slug : data_get($book, 'id', 1);
            $targetUrl = Auth::check() ? route('books.show', $targetKey) : route('login');
            $attrs = is_array($book) ? $book : (method_exists($book, 'getAttributes') ? $book->getAttributes() : (array) $book);
            $pages = null;
            foreach (['total_pages', 'page_count', 'pages_count', 'jumlah_halaman', 'pages', 'halaman'] as $pk) {
                if (isset($attrs[$pk]) && is_numeric($attrs[$pk])) {
                    $pages = (int) $attrs[$pk];
                    break;
                }
            }
            $bid = data_get($book, 'id', 1);
            $owned = in_array($bid, $ownedIds);
            $cats = [];
            if (is_object($book) && method_exists($book, 'relationLoaded') && $book->relationLoaded('categories')) {
                $cats = $book->categories->pluck('name')->take(3)->all();
            }
            if (empty($cats) && isset($bookCatMap[$bid])) {
                $cats = array_slice(array_values(array_unique($bookCatMap[$bid])), 0, 3);
            }
            $lang = null;
            foreach (['language', 'bahasa', 'lang'] as $lk) {
                if (!empty($attrs[$lk]) && is_string($attrs[$lk])) {
                    $lang = $attrs[$lk];
                    break;
                }
            }
            $coverFile = data_get($book, 'cover_image');
            $hasCover = $coverFile && $coverFile !== 'default_cover.jpg';
            $coverSrc = $hasCover ? data_get($book, 'cover_url') : null;
            $price = (float) data_get($book, 'price', 0);
            $payload = [
                'title' => data_get($book, 'title', 'Judul Buku'),
                'author' => data_get($book, 'author', 'Penulis Tidak Diketahui'),
                'publisher' => data_get($book, 'publisher'),
                'price' => $price,
                'pages' => $pages,
                'desc' => \Illuminate\Support\Str::limit(strip_tags((string) data_get($book, 'description', '')), 1500),
                'cover' => $coverSrc,
                'cats' => $cats,
                'lang' => $lang,
                'owned' => $owned,
                'url' => $owned ? route('books.read', $bid) : $targetUrl,
                'cta' => $owned ? 'Baca Buku' : (Auth::check() ? 'Lihat Detail & Beli' : 'Masuk untuk Membeli'),
            ];

            $title = e(data_get($book, 'title', 'Judul Buku'));
            $author = e(data_get($book, 'author', 'Penulis Tidak Diketahui'));
            $tint = $tints[((int) $bid) % count($tints)];
            $coverHtml = $hasCover
                ? '<img src="' . e($coverSrc) . '" alt="Sampul ' . $title . '" loading="lazy" class="w-full h-full object-cover">'
                : '<span class="rp-fb">' . $title . '</span>';
            $priceHtml = $price > 0
                ? '<span class="rp-price font-extrabold text-xs sm:text-sm">Rp ' . number_format($price, 0, ',', '.') . '</span>'
                : '<span class="rp-price rp-free font-extrabold text-xs sm:text-sm">Gratis</span>';
            $ribbon = $owned ? '<i class="rp-rib" aria-label="Sudah dimiliki">&#10003;</i>' : '';

            return '<div class="rp-card w-[180px] sm:w-[200px] shrink-0 flex flex-col group/card" style="--tint:' . $tint . '" data-book="' . e(json_encode($payload, JSON_UNESCAPED_UNICODE)) . '">'
                . '<a href="' . $targetUrl . '" class="rp-niche" aria-label="' . $title . '">'
                . '<span class="rp-arch" aria-hidden="true"></span>'
                . '<span class="rp-ledge" aria-hidden="true"></span>'
                . '<span class="rp-cover">' . $coverHtml . '</span>'
                . $ribbon
                . '</a>'
                . '<div class="rp-meta">'
                . '<a href="' . $targetUrl . '" class="rp-title font-serif text-stone-900 block" title="' . $title . '">' . $title . '</a>'
                . '<p class="rp-by text-stone-500">' . $author . '</p>'
                . '<div class="rp-foot">' . $priceHtml
                . '<a href="' . $targetUrl . '" class="rp-buy transition flex items-center justify-center" title="Lihat detail buku">' . ($owned ? 'Baca' : 'Detail') . '</a>'
                . '</div>'
                . '</div>'
                . '</div>';
        };
    @endphp

    <!-- ==================== 1. BUKU POPULER ==================== -->
    <section class="space-y-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-2.5">
                <div class="rp-bar"></div>
                <h2 class="font-serif text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900">Buku
                    Populer</h2>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    @if(strtolower(Auth::user()->role ?? '') === 'admin' || (isset(Auth::user()->is_admin) && Auth::user()->is_admin))
                        <a href="{{ route('books.create') }}"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-semibold transition flex items-center gap-1.5 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                            Tambah Buku
                        </a>
                    @endif
                @endauth

                <a href="{{ Auth::check() ? route('books.index') : route('login') }}"
                    class="rp-all text-xs sm:text-sm font-semibold text-wine-800 flex items-center gap-1">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        @php
            $popBooks = $popularBooks ?? [];
        @endphp
        <div class="relative group/slider">
            @if(count($popBooks) > 4)
                <button onclick="scrollSlider('slider-popular', 'left')"
                    class="absolute -left-3 top-1/2 -translate-y-1/2 z-20 bg-white/95 backdrop-blur border border-stone-200 shadow-xl p-2.5 rounded-full hover:bg-white text-stone-700 transition hidden group-hover/slider:flex items-center justify-center cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button onclick="scrollSlider('slider-popular', 'right')"
                    class="absolute -right-3 top-1/2 -translate-y-1/2 z-20 bg-white/95 backdrop-blur border border-stone-200 shadow-xl p-2.5 rounded-full hover:bg-white text-stone-700 transition hidden group-hover/slider:flex items-center justify-center cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            @endif

            <div id="slider-popular" class="flex gap-5 overflow-x-auto scroll-smooth no-scrollbar py-2 px-1">
                @forelse($popBooks as $book)
                    {!! $renderBookCard($book) !!}
                @empty
                    <div
                        class="w-full py-12 text-center bg-white rounded-3xl border border-dashed border-stone-300 text-stone-400 text-xs">
                        Belum ada buku populer saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ==================== REKOMENDASI UNTUKMU ==================== -->
    @php
        $recBooks = $recommendedBooks ?? [];
    @endphp
    @if(count($recBooks) > 0)
        <section class="rp-rec space-y-4 p-6 sm:p-10">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="rp-bar"></div>
                    <div>
                        <h2 class="font-serif text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900">
                            Rekomendasi Untukmu</h2>
                        <p class="text-xs text-stone-500">Dipilih berdasarkan minat pembaca lain</p>
                    </div>
                </div>
            </div>

            <div class="relative group/slider">
                @if(count($recBooks) > 4)
                    <button onclick="scrollSlider('slider-recommended', 'left')"
                        class="absolute -left-3 top-1/2 -translate-y-1/2 z-20 bg-white/95 backdrop-blur border border-stone-200 shadow-xl p-2.5 rounded-full hover:bg-white text-stone-700 transition hidden group-hover/slider:flex items-center justify-center cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button onclick="scrollSlider('slider-recommended', 'right')"
                        class="absolute -right-3 top-1/2 -translate-y-1/2 z-20 bg-white/95 backdrop-blur border border-stone-200 shadow-xl p-2.5 rounded-full hover:bg-white text-stone-700 transition hidden group-hover/slider:flex items-center justify-center cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                @endif

                <div id="slider-recommended" class="flex gap-5 overflow-x-auto scroll-smooth no-scrollbar py-2 px-1">
                    @foreach($recBooks as $book)
                        {!! $renderBookCard($book) !!}
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ==================== 2. BUKU BARU (< 24 JAM) ==================== -->
    @php
        $nBooks = $newBooks ?? [];
    @endphp
    @if(count($nBooks) > 0)
        <section class="space-y-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2.5">
                    <div class="rp-bar rp-bar-g"></div>
                    <h2 class="font-serif text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900">Buku Baru
                    </h2>
                    <span
                        class="bg-emerald-100 text-emerald-800 border border-emerald-300 text-[10px] font-extrabold px-3 py-0.5 rounded-full">&lt;
                        24 Jam</span>
                </div>
                <a href="{{ Auth::check() ? route('books.index') : route('login') }}"
                    class="rp-all text-xs sm:text-sm font-semibold text-wine-800 flex items-center gap-1">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="relative group/slider">
                @if(count($nBooks) > 4)
                    <button onclick="scrollSlider('slider-new', 'left')"
                        class="absolute -left-3 top-1/2 -translate-y-1/2 z-20 bg-white/95 backdrop-blur border border-stone-200 shadow-xl p-2.5 rounded-full hover:bg-white text-stone-700 transition hidden group-hover/slider:flex items-center justify-center cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button onclick="scrollSlider('slider-new', 'right')"
                        class="absolute -right-3 top-1/2 -translate-y-1/2 z-20 bg-white/95 backdrop-blur border border-stone-200 shadow-xl p-2.5 rounded-full hover:bg-white text-stone-700 transition hidden group-hover/slider:flex items-center justify-center cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                @endif

                <div id="slider-new" class="flex gap-5 overflow-x-auto scroll-smooth no-scrollbar py-2 px-1">
                    @foreach($nBooks as $book)
                        {!! $renderBookCard($book) !!}
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ==================== PENERBIT ==================== -->
    @php
        $pubList = collect($publishers ?? [])->filter()->values();
        $pubPalettes = [
            'linear-gradient(135deg, #F59E0B, #FBBF24)',
            'linear-gradient(135deg, #2DD4BF, #5EEAD4)',
            'linear-gradient(135deg, #5B8DEF, #7BA7F7)',
            'linear-gradient(135deg, #6366F1, #8B5CF6)',
            'linear-gradient(135deg, #F43F5E, #FB7185)',
            'linear-gradient(135deg, #3B82F6, #60A5FA)',
            'linear-gradient(135deg, #38BDF8, #7DD3FC)',
            'linear-gradient(135deg, #1E3A5F, #334E73)',
            'linear-gradient(135deg, #FDBA74, #FED7AA)',
            'linear-gradient(135deg, #84CC16, #A3E635)',
            'linear-gradient(135deg, #06B6D4, #22D3EE)',
        ];
        $pubVisible = $pubList->take(11);
    @endphp
    @if($pubList->count() > 0)
        <section class="space-y-4" aria-labelledby="rp-pub-title">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2.5">
                    <div class="rp-bar"></div>
                    <h2 id="rp-pub-title"
                        class="font-serif text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900">
                        Penerbit</h2>
                </div>
            </div>

            <div class="rp-pubs">
                @foreach($pubVisible as $idx => $pubName)
                    <form method="POST" action="{{ route('books.filterPublisher') }}" class="m-0">
                        @csrf
                        <input type="hidden" name="publisher" value="{{ $pubName }}">
                        <button type="submit" class="rp-pub-card"
                            style="--pub-bg: {{ $pubPalettes[$idx % count($pubPalettes)] }}"
                            title="Lihat buku dari penerbit {{ $pubName }}">
                            <span>{{ $pubName }}</span>
                        </button>
                    </form>
                @endforeach

                @if($pubList->count() > 11)
                    <button type="button" class="rp-pub-card"
                        style="--pub-bg: linear-gradient(135deg, #FB923C, #F97316)"
                        onclick="document.getElementById('rp-pubmodal')?.showModal()">
                        <span>Selengkapnya &rarr;</span>
                    </button>
                @else
                    <a href="{{ route('books.index', ['reset' => 1]) }}" class="rp-pub-card"
                        style="--pub-bg: linear-gradient(135deg, #FB923C, #F97316)">
                        <span>Selengkapnya &rarr;</span>
                    </a>
                @endif
            </div>
        </section>

        @if($pubList->count() > 11)
            <dialog class="rp-modal rp-vmodal" id="rp-pubmodal" aria-labelledby="rp-pm-title">
                <button type="button" class="rp-m-x" onclick="document.getElementById('rp-pubmodal').close()"
                    aria-label="Tutup">&times;</button>
                <div class="rp-vm-body">
                    <h2 id="rp-pm-title" class="font-serif">Semua Penerbit</h2>
                    <p class="rp-vm-sub">Pilih penerbit untuk melihat koleksi e-book terkait.</p>
                    <div class="rp-pubmodal-grid">
                        @foreach($pubList as $idx => $pubName)
                            <form method="POST" action="{{ route('books.filterPublisher') }}" class="m-0">
                                @csrf
                                <input type="hidden" name="publisher" value="{{ $pubName }}">
                                <button type="submit" class="rp-pub-card"
                                    style="--pub-bg: {{ $pubPalettes[$idx % count($pubPalettes)] }}">
                                    <span>{{ $pubName }}</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </dialog>
        @endif
    @endif

    <!-- ==================== TESTIMONI / TRUST SECTION ==================== -->
    <section class="rp-trust mt-16 bg-white border p-8 sm:p-12 shadow-sm relative overflow-hidden">
        <div
            class="absolute top-0 right-0 -mt-16 -mr-16 w-64 h-64 bg-wine-50 rounded-full blur-3xl pointer-events-none">
        </div>
        <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <div
                    class="inline-flex items-center gap-2 bg-wine-50 text-wine-800 px-3 py-1.5 rounded-full text-xs font-bold mb-4 border border-wine-100">
                    <span class="w-2 h-2 rounded-full bg-wine-600"></span>
                    {{ $home['trust_badge'] }}
                </div>
                <h2 class="font-serif text-2xl sm:text-3xl font-bold text-ink-900 leading-tight mb-4">
                    {{ $home['trust_title'] }}
                </h2>
                <p class="text-sm text-stone-500 leading-relaxed">
                    {{ $home['trust_text'] }}
                </p>
            </div>

            <div class="space-y-4 relative">
                @php
                    // Ulasan milik akun yang sedang login (kalau ada) selalu tampil paling atas,
                    // lalu disusul ulasan bintang 5 terbaru dari pengguna lain. Total tetap 2 kartu.
                    $dynamicTestimonials = collect();
                    if (class_exists(\App\Models\Review::class)) {
                        $myTesti = Auth::check()
                            ? \App\Models\Review::with('user')->where('user_id', Auth::id())->where('rating', 5)->latest()->first()
                            : null;
                        $otherTesti = \App\Models\Review::with('user')
                            ->where('rating', 5)
                            ->when($myTesti, fn ($q) => $q->where('id', '!=', $myTesti->id)->where('user_id', '!=', Auth::id()))
                            ->latest()
                            ->take($myTesti ? 1 : 2)
                            ->get();
                        $dynamicTestimonials = $myTesti ? collect([$myTesti])->merge($otherTesti) : $otherTesti;
                    }
                @endphp

                @php
                    // Versi foto (updated_at) per pengulas; kalau tidak ada barisnya, tampil inisial saja
                    $testiPhotoVer = class_exists(\App\Models\UserPhoto::class)
                        ? \App\Models\UserPhoto::whereIn('user_id', $dynamicTestimonials->pluck('user_id')->filter()->unique()->all())->pluck('updated_at', 'user_id')
                        : collect();
                @endphp

                @forelse($dynamicTestimonials as $index => $testi)
                    @php
                        $isDark = $index % 2 !== 0;
                        $boxClass = $isDark 
                            ? 'bg-wine-900 text-white p-5 rounded-2xl shadow-xl relative z-20 transform md:translate-x-4 hover:-translate-y-1 transition duration-300' 
                            : 'bg-stone-50 p-5 rounded-2xl border border-stone-200 shadow-sm relative z-10 transform md:-translate-x-8 hover:-translate-y-1 transition duration-300';
                        $textClass = $isDark ? 'text-wine-50' : 'text-stone-700';
                        $nameClass = $isDark ? 'text-white' : 'text-ink-900';
                        $roleClass = $isDark ? 'text-wine-300' : 'text-stone-500';
                        $avatarBg = $isDark ? 'bg-gold-400 text-ink-900' : 'bg-wine-200 text-wine-800';
                        
                        $userName = $testi->user->name ?? 'Pengguna Ruang Pustaka';
                        // Foto profil pengulas diambil langsung dari database
                        $fotoRecord = class_exists(\App\Models\UserPhoto::class)
                            ? \App\Models\UserPhoto::where('user_id', $testi->user_id)->first()
                            : null;
                        $fotoSrc = null;
                        if ($fotoRecord) {
                            $rawPhoto = $fotoRecord->path ?: ($fotoRecord->data ?? null);
                            if ($rawPhoto) {
                                $rawPhoto = preg_replace('#^data:[^;]+;base64,#', '', (string) $rawPhoto);
                                $fotoSrc = 'data:image/jpeg;base64,' . $rawPhoto;
                            }
                        }
                        $initials = collect(explode(' ', $userName))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('');
                    @endphp

                    <div class="{{ $boxClass }}">
                        <div class="flex items-center gap-1 mb-3">
                            @for($i = 0; $i < $testi->rating; $i++)
                                <svg class="w-4 h-4 text-gold-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-xs sm:text-sm {{ $textClass }} italic mb-4">"{{ $testi->comment }}"</p>
                        <div class="flex items-center gap-3">
                            <div class="relative overflow-hidden w-8 h-8 {{ $avatarBg }} rounded-full flex items-center justify-center font-bold text-xs shrink-0">
                                @if($fotoSrc)
                                    <img src="{{ $fotoSrc }}" alt="Foto {{ $userName }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span aria-hidden="true">{{ $initials }}</span>
                                @endif
                            </div>
                            <div>
                                <span class="block text-xs font-bold {{ $nameClass }}">{{ $userName }}</span>
                                <span class="block text-[10px] {{ $roleClass }}">Pembaca E-Book</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-stone-50 p-6 rounded-2xl border border-stone-200 text-center text-stone-500 text-xs">
                        Belum ada ulasan bintang 5 saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

</div>

@if($vouchers->count() > 1)
    <dialog class="rp-modal rp-vmodal" id="rp-vmodal" aria-labelledby="rp-vm-title">
        <button type="button" class="rp-m-x" onclick="document.getElementById('rp-vmodal').close()"
            aria-label="Tutup">&times;</button>
        <div class="rp-vm-body">
            <h2 id="rp-vm-title" class="font-serif">Semua Voucher E-Book</h2>
            <p class="rp-vm-sub">Salin kodenya, lalu masukkan saat pembayaran.</p>

            <ul class="rp-vm-list">
                @foreach($vouchers as $v)
                    @php
                        $vLabel = $v->type === 'percentage'
                            ? 'Diskon ' . number_format($v->value, 0) . '%'
                            : 'Diskon Rp ' . number_format($v->value, 0, ',', '.');
                    @endphp
                    <li class="rp-vc">
                        <div class="rp-vc-ico">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>
                        </div>
                        <div>
                            <span class="rp-vc-label">{{ $vLabel }} E-Book</span>
                            <div class="rp-vc-row">
                                <span class="rp-vc-code">{{ $v->code }}</span>
                                <button type="button" class="rp-vc-copy" data-code="{{ $v->code }}">Salin</button>
                            </div>
                            <span class="rp-vc-exp">
                                Berlaku hingga
                                {{ $v->expires_at ? $v->expires_at->translatedFormat('d M Y') : 'tanpa batas waktu' }}
                            </span>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </dialog>
@endif

<dialog class="rp-modal rp-bd" id="rp-modal" aria-labelledby="rp-m-title">
    <header class="rp-bd-h">
        <span class="rp-bd-ht">Detail Buku</span>
        <button type="button" class="rp-bd-x" id="rp-m-x" aria-label="Tutup detail buku">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" aria-hidden="true">
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </header>
    <div class="rp-bd-body" id="rp-m-body">
        <div class="rp-bd-cover" id="rp-m-cv"></div>
        <h2 class="rp-bd-title" id="rp-m-title"></h2>
        <section class="rp-bd-sec" id="rp-m-syn">
            <h3>Sinopsis</h3>
            <p id="rp-m-desc"></p>
        </section>
        <section class="rp-bd-sec">
            <h3>Informasi Buku</h3>
            <dl class="rp-bd-info" id="rp-m-info"></dl>
        </section>
    </div>
    <footer class="rp-bd-f">
        <div class="rp-bd-price"><span id="rp-m-pl">Harga</span><b id="rp-m-price"></b></div>
        <a class="rp-bd-cta" id="rp-m-cta" href="#"></a>
    </footer>
</dialog>

@endsection

@push('scripts')
<script>
    function bookSearch() {
        return {
            query: '',
            open: false,
            results: [],
            loading: false,
            async search() {
                if (!this.query) { this.open = false; this.results = []; return; }
                this.loading = true;
                try {
                    const res = await fetch(`/books/search-suggestions?q=${encodeURIComponent(this.query)}`);
                    this.results = await res.json();
                } catch (e) {
                    this.results = [];
                } finally {
                    this.loading = false;
                    this.open = true;
                }
            }
        }
    }
</script>
<script>
    document.getElementById('rp-theme')?.addEventListener('click', function () {
        var r = document.documentElement, n = r.dataset.theme === 'dark' ? 'light' : 'dark';
        r.dataset.theme = n;
        try { localStorage.setItem('rp-theme', n); } catch (e) { }
    });
</script>
<script>
    function scrollSlider(elementId, direction) {
        const container = document.getElementById(elementId);
        if (!container) return;
        const scrollAmount = 300;
        container.scrollBy({
            left: direction === 'left' ? -scrollAmount : scrollAmount,
            behavior: 'smooth'
        });
    }
</script>

<script>
    (function () {
        const bk = document.getElementById('rp-book');
        if (bk) {
            const st = bk.parentElement;
            st.addEventListener('pointermove', e => {
                const r = st.getBoundingClientRect();
                bk.style.setProperty('--ry', (((e.clientX - r.left) / r.width - .5) * 30) + 'deg');
                bk.style.setProperty('--rx', (-((e.clientY - r.top) / r.height - .5) * 22) + 'deg');
            });
            st.addEventListener('pointerleave', () => { bk.style.removeProperty('--ry'); bk.style.removeProperty('--rx'); });
        }
    })();
</script>

<script>
    (function () {
        var dlg = document.getElementById('rp-modal');
        if (!dlg || !dlg.showModal) return;
        var $ = function (id) { return document.getElementById(id); };
        var fmt = function (n) { return new Intl.NumberFormat('id-ID').format(n); };

        function row(dl, k, v) {
            var r = document.createElement('div'); r.className = 'rp-bd-row';
            var dt = document.createElement('dt'); dt.textContent = k;
            var dd = document.createElement('dd'); dd.textContent = v;
            r.appendChild(dt); r.appendChild(dd); dl.appendChild(r);
        }

        function fill(b) {
            $('rp-m-title').textContent = b.title;
            var d = $('rp-m-desc'); d.textContent = b.desc || '';
            $('rp-m-syn').style.display = b.desc ? '' : 'none';

            var info = $('rp-m-info'); info.innerHTML = '';
            row(info, 'Penulis', b.author);
            if (b.publisher) row(info, 'Penerbit', b.publisher);
            if (b.cats && b.cats.length) row(info, 'Kategori', b.cats.join(', '));
            if (b.pages) row(info, 'Jumlah Halaman', fmt(b.pages));
            if (b.lang) row(info, 'Bahasa', b.lang);
            row(info, 'Format', 'E-Book Digital');

            if (b.owned) { $('rp-m-pl').textContent = 'Status'; $('rp-m-price').textContent = 'Sudah dimiliki'; }
            else { $('rp-m-pl').textContent = 'Harga'; $('rp-m-price').textContent = b.price > 0 ? 'Rp ' + fmt(b.price) : 'Gratis'; }

            var cv = $('rp-m-cv'); cv.innerHTML = '';
            if (b.cover) { var im = new Image(); im.src = b.cover; im.alt = 'Sampul ' + b.title; cv.appendChild(im); }
            else { var f = document.createElement('div'); f.className = 'fb'; f.textContent = b.title; cv.appendChild(f); }

            var cta = $('rp-m-cta'); cta.href = b.url; cta.textContent = b.cta;
            $('rp-m-body').scrollTop = 0;
        }

        var lastCard = null;
        document.addEventListener('click', function (e) {
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
            var card = e.target.closest('.rp-card[data-book]');
            if (!card) return;
            var b; try { b = JSON.parse(card.dataset.book); } catch (x) { return; }
            e.preventDefault();
            lastCard = card; fill(b);
            document.documentElement.style.overflow = 'hidden';
            dlg.showModal();
        });

        function close() { dlg.close(); }
        $('rp-m-x').addEventListener('click', close);
        dlg.addEventListener('click', function (e) { if (e.target === dlg) close(); });
        dlg.addEventListener('close', function () {
            document.documentElement.style.overflow = '';
            var a = lastCard && lastCard.querySelector('a'); if (a) a.focus({ preventScroll: true });
        });
    })();
</script>

<script>
    function rpOpenVouchers() {
        var d = document.getElementById('rp-vmodal');
        if (!d) return;
        document.documentElement.style.overflow = 'hidden';
        d.showModal();
    }
    (function () {
        var d = document.getElementById('rp-vmodal');
        if (!d) return;
        d.addEventListener('close', function () { document.documentElement.style.overflow = ''; });
        d.addEventListener('click', function (e) {
            if (e.target === d) d.close();
            var btn = e.target.closest('.rp-vc-copy');
            if (!btn) return;
            navigator.clipboard.writeText(btn.dataset.code).then(function () {
                btn.textContent = 'Tersalin ✓';
                setTimeout(function () { btn.textContent = 'Salin'; }, 1800);
            });
        });
    })();
</script>
@endpush