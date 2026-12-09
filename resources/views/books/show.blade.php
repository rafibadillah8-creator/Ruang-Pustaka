@extends('layouts.rp')

@section('title', $book->title . ' - Ruang Pustaka')
{{-- Halaman ini punya tema sendiri (token & mode gelap ada di blok styles di bawah) --}}
@section('own_skin', '1')
{{-- Tombol kembali sudah ada di dalam konten halaman ini --}}
@section('no_back', '1')
@section('body_class')selection:bg-gold-500 selection:text-ink-900 {{ Auth::check() && (Auth::user()->isAdmin() || Auth::user()->role === 'admin' || Auth::user()->email === 'rafibadillah8@gmail.com') ? 'pb-24' : '' }}@endsection

{{-- Sisi kanan header: sama persis dengan beranda (cari + tema + menu akun berfoto) --}}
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- [BARU] Terapkan tema tersimpan sebelum halaman tampil (cegah berkedip) --}}
    <script>(function(){try{var t=localStorage.getItem('rp-theme');if(!t)t=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';document.documentElement.dataset.theme=t}catch(e){}})()</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Midtrans Snap JS Script -->
    <script type="text/javascript"
            src="{{ \App\Services\MidtransGateway::snapJsUrl((bool) config('services.midtrans.is_production')) }}"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
@endpush

@push('styles')
    <style>
        /* ===== [BARU] Ruang Baca Malam: token, mode terang/gelap ===== */
        [x-cloak]{display:none!important}
        .font-serif{font-family:'Fraunces',Georgia,serif}
        .font-sans,body{font-family:'Plus Jakarta Sans',system-ui,sans-serif}
        a:focus-visible,button:focus-visible,input:focus-visible,textarea:focus-visible{outline:2px solid #4F8F46;outline-offset:3px}
        :root{--rp-bg:#F4F7F6;--rp-surface:#FFFFFF;--rp-surface2:#E2ECE9;--rp-ink:#1F2937;--rp-soft:#4B5563;--rp-line:#D5E1DC;--rp-nav:#1B3517;--rp-link:#2D5A27}
        html[data-theme="dark"]{--rp-bg:#0F1714;--rp-surface:#16211C;--rp-surface2:#1D2B25;--rp-ink:#E6EEEA;--rp-soft:#9DB0A8;--rp-line:#2A3B34;--rp-nav:#0B1510;--rp-link:#8FC987;color-scheme:dark}
        body.bg-parchment{background-color:var(--rp-bg);color:var(--rp-ink);transition:background-color .3s,color .3s;
         background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='2'/><feColorMatrix values='0 0 0 0 .4 0 0 0 0 .3 0 0 0 0 .2 0 0 0 .08 0'/></filter><rect width='100%' height='100%' filter='url(%23n)'/></svg>")}
        .rp-nav{background-image:none!important;background-color:var(--rp-nav)!important}

        /* tombol tema */
        .rp-theme{width:40px;height:40px;border-radius:50%;display:grid;place-items:center;color:#A9D6A1;border:1px solid rgba(143,201,135,.35);background:transparent;cursor:pointer;transition:background .2s,transform .2s}
        .rp-theme:hover{background:rgba(143,201,135,.15);transform:rotate(12deg)}
        .rp-theme .i-sun{display:none}
        html[data-theme="dark"] .rp-theme .i-sun{display:block}
        html[data-theme="dark"] .rp-theme .i-moon{display:none}

        /* sampul buku: berdiri tegak, ada engsel, kilau, dan tepi halaman */
        .rp-stage{position:relative;overflow:hidden;display:flex;justify-content:center;padding:64px 24px 76px;border-radius:28px;border:1px solid var(--rp-line);background:linear-gradient(160deg,#E3EEE0 0%,#F1F6F2 72%)}
        html[data-theme="dark"] .rp-stage{background:linear-gradient(160deg,#1D2B25 0%,#16211C 72%)}
        .rp-stage::before{content:"";position:absolute;right:-120px;top:-120px;width:320px;height:320px;border-radius:50%;border:1px solid rgba(45,90,39,.14);box-shadow:0 0 0 48px rgba(79,143,70,.05);pointer-events:none}
        .rp-stage-floor{position:absolute;left:50%;bottom:38px;width:78%;max-width:330px;height:28px;transform:translateX(-50%);background:radial-gradient(closest-side,rgba(16,40,28,.4),transparent);filter:blur(4px);pointer-events:none}
        .rp-book{position:relative;width:min(76%,290px);aspect-ratio:3/4;margin-right:10px;transition:transform .45s cubic-bezier(.2,.8,.2,1)}
        .rp-stage:hover .rp-book{transform:translateY(-6px)}
        .rp-book-cover{position:relative;z-index:2;width:100%;height:100%;overflow:hidden;border-radius:3px 10px 10px 3px;background:#223329;box-shadow:0 2px 4px rgba(0,0,0,.3),26px 36px 44px -22px rgba(16,40,28,.6)}
        .rp-book-cover img{display:block;width:100%;height:100%;object-fit:cover}
        .rp-book-gloss{position:absolute;inset:0;pointer-events:none;background:linear-gradient(115deg,rgba(255,255,255,.2) 0%,rgba(255,255,255,0) 40%)}
        .rp-book-hinge{position:absolute;left:0;top:0;bottom:0;width:26px;pointer-events:none;background:linear-gradient(90deg,rgba(0,0,0,.4) 0,rgba(255,255,255,.16) 5px,rgba(0,0,0,.22) 14px,rgba(0,0,0,.05) 18px,rgba(0,0,0,0) 26px)}
        .rp-book-pr{position:absolute;z-index:1;top:8px;bottom:-9px;right:-10px;width:14px;border-radius:0 6px 6px 0;background:repeating-linear-gradient(90deg,#FBF8F0 0,#FBF8F0 1.5px,#D9D0BB 1.5px,#D9D0BB 2.5px)}
        .rp-book-pb{position:absolute;z-index:1;left:10px;right:-8px;bottom:-9px;height:12px;border-radius:0 0 6px 4px;background:repeating-linear-gradient(0deg,#FBF8F0 0,#FBF8F0 1.5px,#D9D0BB 1.5px,#D9D0BB 2.5px)}
        .rp-book-fb{position:absolute;inset:0;display:flex;align-items:flex-end;padding:22px 20px;color:#fff;font:800 26px/1.1 'Fraunces',Georgia,serif;background:linear-gradient(160deg,#3F5B4A,#223329)}
        @media(prefers-reduced-motion:reduce){.rp-book{transition:none!important}}

        /* tombol kembali */
        .rp-back{display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:#2D5A27;text-decoration:none;transition:color .2s,transform .2s}
        .rp-back:hover{color:#234A1F;transform:translateX(-3px)}
        html[data-theme="dark"] .rp-back{color:#A9D6A1}
        html[data-theme="dark"] .rp-back:hover{color:#C9E8C3}

        @media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}

        /* mode gelap */
        html[data-theme="dark"] :is(main,nav) :is(.bg-white,.bg-white\/95,.bg-white\/80){background-color:var(--rp-surface)}
        html[data-theme="dark"] :is(main,nav) :is(.bg-stone-50,.bg-stone-100,.bg-wine-50,.bg-wine-50\/80,.bg-wine-50\/60){background-color:var(--rp-surface2)}
        html[data-theme="dark"] :is(main,nav) :is(.border-stone-100,.border-stone-200,.border-stone-300,.border-stone-200\/80,.border-wine-100,.border-wine-200,.border-wine-200\/60,.border-wine-200\/50){border-color:var(--rp-line)}
        html[data-theme="dark"] :is(main,nav) :is(.text-stone-900,.text-stone-800,.text-stone-700,.text-ink-900):not([class*="gold-"]){color:var(--rp-ink)}
        html[data-theme="dark"] :is(main,nav) :is(.text-stone-600,.text-stone-500,.text-stone-400,.text-stone-300){color:var(--rp-soft)}
        html[data-theme="dark"] :is(main,nav) .text-wine-800{color:var(--rp-link)}
        html[data-theme="dark"] main :is(.bg-emerald-50){background-color:rgba(63,91,74,.3)}
        html[data-theme="dark"] main :is(.bg-blue-50){background-color:rgba(70,95,130,.3)}
        html[data-theme="dark"] main :is(.text-emerald-800,.text-emerald-700,.text-emerald-600){color:#8DB39A}
        html[data-theme="dark"] main .text-blue-800{color:#9db8d9}
        html[data-theme="dark"] main :is(.border-emerald-200,.border-blue-200){border-color:var(--rp-line)}
        html[data-theme="dark"] :is(main,nav) .hover\:bg-wine-50:hover,html[data-theme="dark"] nav .hover\:bg-wine-50\/60:hover{background-color:var(--rp-surface2)}

        /* ===== [BARU] Redesain halaman detail buku (hero + ulasan berfilter) ===== */
        .bk-hero{position:relative;overflow:hidden;border-radius:32px;color:#F3F1E6;background:radial-gradient(120% 140% at 8% 0%,#2D5A27 0%,#1B3517 58%,#13270F 100%);box-shadow:0 30px 60px -36px rgba(16,40,28,.7)}
        html[data-theme="dark"] .bk-hero{background:radial-gradient(120% 140% at 8% 0%,#1D3A2A 0%,#12201A 60%,#0B1510 100%);border:1px solid var(--rp-line)}
        .bk-hero::before{content:"";position:absolute;right:-140px;top:-160px;width:420px;height:420px;border-radius:50%;border:1px solid rgba(169,214,161,.14);box-shadow:0 0 0 56px rgba(169,214,161,.05);pointer-events:none}
        .bk-hero :is(a,button,input):focus-visible{outline-color:#F2B84B}
        .bk-hero-in{position:relative;display:flex;flex-wrap:wrap;align-items:center;gap:clamp(28px,5vw,64px);padding:clamp(24px,5vw,56px)}
        .bk-cover-col{flex:0 0 auto;width:min(100%,300px);margin:0 auto}
        .bk-stage{position:relative;display:flex;justify-content:center;padding:8px 0 30px}
        .bk-stage .rp-book{width:min(80%,260px)}
        .bk-stage:hover .rp-book{transform:translateY(-6px)}
        .bk-stage-floor{position:absolute;left:50%;bottom:10px;width:78%;max-width:300px;height:28px;transform:translateX(-50%);background:radial-gradient(closest-side,rgba(0,0,0,.5),transparent);filter:blur(5px);pointer-events:none}
        .bk-info{flex:1 1 420px;min-width:0;display:flex;flex-direction:column;gap:16px}
        .bk-pills{display:flex;flex-wrap:wrap;gap:8px}
        .bk-pill{display:inline-flex;align-items:center;padding:5px 12px;border-radius:999px;font-size:12px;font-weight:600;color:#C9E8C3;background:rgba(169,214,161,.14);border:1px solid rgba(169,214,161,.28)}
        .bk-title{margin:0;font-family:'Fraunces',Georgia,serif;font-weight:800;font-size:clamp(32px,4.6vw,56px);line-height:1.05;letter-spacing:-.02em;color:#FBF8EE;text-wrap:balance}
        .bk-by{margin:0;font-size:15px;color:#C5D9C8}
        .bk-by strong{color:#fff;font-weight:600}
        .bk-rate{display:inline-flex;align-items:center;gap:8px;align-self:flex-start;font-size:14px;color:#C5D9C8;text-decoration:none}
        .bk-rate strong{color:#fff;font-weight:700}
        .bk-rate:hover span:last-child{text-decoration:underline}
        .bk-stars{display:inline-flex;gap:2px;color:#E8A317}
        .bk-stars .off{color:var(--rp-line)}
        .bk-hero .bk-stars .off{color:rgba(255,255,255,.28)}
        .bk-desc p{margin:0;max-width:62ch;font-size:15px;line-height:1.7;color:#D6E4D8}
        .bk-clamp{display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
        .bk-clamp.bk-open{display:block;-webkit-line-clamp:unset}
        .bk-more{margin-top:4px;padding:6px 0;background:none;border:0;color:#F2B84B;font-size:13px;font-weight:700;cursor:pointer}
        .bk-facts{display:flex;flex-wrap:wrap;gap:4px 0;margin:0;padding:0;list-style:none;font-size:13px;color:#B7CDBA}
        .bk-facts li+li::before{content:"\00b7";margin:0 10px;color:#7FA283}

        .bk-buy{display:flex;flex-direction:column;gap:14px;max-width:540px;padding:20px;border-radius:22px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.16);backdrop-filter:blur(6px)}
        .bk-price-row{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:12px}
        .bk-price-lab{display:block;font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:#B7CDBA}
        .bk-price{margin-top:2px;font-family:'Fraunces',Georgia,serif;font-size:clamp(30px,3.6vw,40px);font-weight:800;line-height:1.1;color:#FBF8EE}
        .bk-strike{margin-right:10px;font:500 16px 'Plus Jakarta Sans',system-ui,sans-serif;text-decoration:line-through;color:#B7CDBA}
        .bk-owned{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:999px;font-size:12px;font-weight:700;color:#A9E5A0;background:rgba(169,229,160,.12);border:1px solid rgba(169,229,160,.35)}
        .bk-actions{display:flex;gap:10px;align-items:stretch}
        .bk-cta{flex:1;display:flex;align-items:center;justify-content:center;gap:10px;min-height:54px;padding:0 20px;border:0;border-radius:16px;background:#F2B84B;color:#1B2A10;font:700 15px 'Plus Jakarta Sans',system-ui,sans-serif;text-decoration:none;cursor:pointer;box-shadow:0 12px 22px -14px rgba(242,184,75,.9);transition:transform .2s,background .2s}
        .bk-cta:hover{background:#F6C565;transform:translateY(-1px)}
        .bk-wish{flex:0 0 54px;width:54px;min-height:54px;display:grid;place-items:center;padding:0;border-radius:16px;border:1px solid rgba(255,255,255,.28);background:transparent;color:#EDEBDD;cursor:pointer;transition:background .2s}
        .bk-wish:hover{background:rgba(255,255,255,.1)}
        .bk-wish.on{color:#FF8A8A;border-color:rgba(255,138,138,.5)}
        .bk-wish.on svg{fill:currentColor}
        .bk-vtoggle{display:inline-flex;align-items:center;gap:8px;padding:4px 0;background:none;border:0;color:#C9E8C3;font-size:13px;font-weight:600;cursor:pointer}
        .bk-vtoggle:hover{text-decoration:underline;text-underline-offset:3px}
        .bk-vrow{display:flex;gap:8px;margin-top:10px}
        .bk-vin{flex:1;min-width:0;height:46px;padding:0 14px;border-radius:12px;border:1px solid rgba(255,255,255,.24);background:rgba(0,0,0,.24);color:#fff;font:14px 'Plus Jakarta Sans',system-ui,sans-serif}
        .bk-vin::placeholder{color:#A8C0AC}
        .bk-vbtn{display:inline-flex;align-items:center;gap:6px;height:46px;padding:0 18px;border-radius:12px;border:1px solid rgba(242,184,75,.65);background:transparent;color:#F2B84B;font-size:13px;font-weight:700;cursor:pointer}
        .bk-vbtn:disabled{opacity:.6;cursor:not-allowed}
        .bk-vok{margin:8px 0 0;font-size:13px;font-weight:600;color:#A9E5A0}
        .bk-trust{display:flex;align-items:center;gap:8px;margin:0;font-size:12.5px;color:#B7CDBA}

        .bk-rev{margin-top:clamp(40px,6vw,72px);scroll-margin-top:96px}
        .bk-rev-h{margin:0 0 24px;font-family:'Fraunces',Georgia,serif;font-size:clamp(26px,3vw,34px);font-weight:800;letter-spacing:-.01em;color:var(--rp-ink)}
        .bk-rev-grid{display:flex;flex-wrap:wrap;align-items:flex-start;gap:24px}
        .bk-sum{flex:1 1 300px;max-width:380px;padding:24px;border-radius:24px;background:var(--rp-surface);border:1px solid var(--rp-line)}
        .bk-score{display:flex;align-items:center;gap:16px;margin-bottom:18px}
        .bk-score-n{font-family:'Fraunces',Georgia,serif;font-size:56px;font-weight:800;line-height:1;color:var(--rp-ink)}
        .bk-score-sub{margin:4px 0 0;font-size:13px;color:var(--rp-soft)}
        .bk-bars{display:flex;flex-direction:column;gap:2px}
        .bk-bar{display:flex;align-items:center;gap:10px;width:100%;padding:7px 8px;border:0;border-radius:10px;background:none;color:var(--rp-soft);font-size:13px;font-weight:600;cursor:pointer;text-align:left}
        .bk-bar:hover,.bk-bar.on{background:var(--rp-surface2);color:var(--rp-ink)}
        .bk-bar svg{flex:none;color:#E8A317}
        .bk-bar-t{flex:1;height:8px;border-radius:99px;background:var(--rp-surface2);overflow:hidden}
        .bk-bar:hover .bk-bar-t,.bk-bar.on .bk-bar-t{background:var(--rp-line)}
        .bk-bar-f{display:block;height:100%;border-radius:99px;background:#E8A317}
        .bk-bar-n{min-width:22px;text-align:right;font-variant-numeric:tabular-nums}
        .bk-main{flex:2.2 1 440px;min-width:0;display:flex;flex-direction:column;gap:16px}
        .bk-chips{display:flex;flex-wrap:wrap;gap:8px}
        .bk-chip{display:inline-flex;align-items:center;gap:6px;height:42px;padding:0 16px;border-radius:999px;border:1px solid var(--rp-line);background:var(--rp-surface);color:var(--rp-ink);font-size:13px;font-weight:600;cursor:pointer;transition:border-color .2s,background .2s}
        .bk-chip svg{color:#E8A317}
        .bk-chip:hover{border-color:var(--rp-link)}
        .bk-chip.on{background:#2D5A27;border-color:#2D5A27;color:#fff}
        html[data-theme="dark"] .bk-chip.on{background:#8FC987;border-color:#8FC987;color:#0B1510}
        .bk-list{display:flex;flex-direction:column;gap:12px}
        .bk-card{padding:18px 20px;border-radius:20px;background:var(--rp-surface);border:1px solid var(--rp-line)}
        .bk-rv-top{display:flex;align-items:center;gap:12px}
        .bk-av{position:relative;overflow:hidden;flex:none;width:40px;height:40px;display:grid;place-items:center;border-radius:50%;background:var(--rp-surface2);color:var(--rp-link);font-size:13px;font-weight:700}
        .bk-av-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
        .bk-rv-who{flex:1;min-width:0}
        .bk-rv-name{display:block;font-size:14px;font-weight:700;color:var(--rp-ink)}
        .bk-rv-time{display:block;font-size:12px;color:var(--rp-soft)}
        .bk-del{display:grid;place-items:center;width:36px;height:36px;border:0;border-radius:10px;background:none;color:var(--rp-soft);cursor:pointer}
        .bk-del:hover{color:#E5484D;background:var(--rp-surface2)}
        .bk-rv-text{margin:12px 0 0;font-size:14px;line-height:1.65;color:var(--rp-ink)}
        .bk-empty{padding:32px 20px;border-radius:20px;border:1px dashed var(--rp-line);text-align:center;font-size:14px;color:var(--rp-soft)}
        .bk-empty p{margin:0 0 8px}
        .bk-link{padding:6px 0;background:none;border:0;color:var(--rp-link);font-size:13px;font-weight:700;cursor:pointer;text-decoration:underline;text-underline-offset:3px}
        .bk-moreb{align-self:center;height:44px;padding:0 22px;border-radius:999px;border:1px solid var(--rp-line);background:var(--rp-surface);color:var(--rp-ink);font-size:13px;font-weight:700;cursor:pointer}
        .bk-moreb:hover{border-color:var(--rp-link)}
        .bk-form{display:flex;flex-direction:column;gap:12px}
        .bk-form-lab{font-size:14px;font-weight:700;color:var(--rp-ink)}
        .bk-ta{width:100%;min-height:88px;resize:vertical;padding:12px 14px;border-radius:14px;border:1px solid var(--rp-line);background:var(--rp-bg);color:var(--rp-ink);font:14px/1.5 'Plus Jakarta Sans',system-ui,sans-serif}
        .bk-form-foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px}
        .bk-rate-in{display:flex;align-items:center}
        .bk-star-btn{width:44px;height:44px;display:grid;place-items:center;padding:0;background:none;border:0;color:var(--rp-line);cursor:pointer}
        .bk-star-btn.bk-on{color:#E8A317}
        .bk-send{height:44px;padding:0 22px;border:0;border-radius:12px;background:#2D5A27;color:#fff;font-size:13px;font-weight:700;cursor:pointer}
        .bk-send:hover{background:#234A1F}
        .bk-send:disabled{opacity:.7;cursor:wait}
        html[data-theme="dark"] .bk-send{background:#8FC987;color:#0B1510}
        .bk-review-loading{position:fixed;inset:0;z-index:200;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,20,.68);backdrop-filter:blur(3px)}
        .bk-review-loading-card{display:flex;align-items:center;gap:14px;width:100%;max-width:380px;padding:22px;border:1px solid var(--rp-line);border-radius:18px;background:var(--rp-surface);color:var(--rp-ink);box-shadow:0 20px 50px rgba(0,0,0,.25)}

        /* ===== Fitur tambahan pada .bk-hero (statistik, bagikan, pratinjau) ===== */
        .bk-stats-glass{display:inline-flex;flex-wrap:wrap;align-items:center;gap:14px;padding:10px 16px;border-radius:14px;background:rgba(255,255,255,.08);border:1px solid rgba(169,214,161,.22);font-size:13px;color:#E6EEEA;align-self:flex-start}
        .bk-stats-glass-item{display:inline-flex;align-items:center;gap:6px;font-weight:600}
        .bk-stats-glass-sep{width:1px;height:14px;background:rgba(169,214,161,.28)}
        .bk-share-btn{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.18);color:#F3F1E6;font-size:12px;font-weight:600;cursor:pointer;transition:background .15s}
        .bk-share-btn:hover{background:rgba(255,255,255,.18)}
        .bk-pub-btn{background:none;border:0;padding:0;color:#F2B84B;font:inherit;font-weight:600;cursor:pointer;text-decoration:underline;text-underline-offset:3px}
        .bk-pub-btn:hover{color:#FDE68A}
        .bk-preview-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:48px;padding:0 18px;border-radius:14px;border:1px solid rgba(169,214,161,.38);background:rgba(255,255,255,.1);color:#FBF8EE;font-size:14px;font-weight:700;cursor:pointer;transition:background .15s,border-color .15s}
        .bk-preview-btn:hover{background:rgba(255,255,255,.18);border-color:#A9D6A1}
        .rp-pv-overlay{position:fixed;inset:0;z-index:120;background:rgba(15,23,20,.78);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;padding:16px}
        .rp-pv-box{width:100%;max-width:860px;max-height:92vh;display:flex;flex-direction:column;background:var(--rp-surface);color:var(--rp-ink);border:1px solid var(--rp-line);border-radius:20px;overflow:hidden;box-shadow:0 25px 50px -12px rgba(0,0,0,.5)}
        .rp-pv-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 20px;border-bottom:1px solid var(--rp-line);background:var(--rp-surface)}
        .rp-pv-body{flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;align-items:center;gap:14px;background:var(--rp-bg)}
        .rp-pv-canvas{max-width:100%;height:auto;border-radius:10px;box-shadow:0 10px 25px -10px rgba(0,0,0,.25);background:#fff}
        .rp-pv-foot{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:12px 20px;border-top:1px solid var(--rp-line);background:var(--rp-surface)}
    </style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-16">

            <!-- Tombol Kembali (seragam dengan halaman lain) -->
            <div class="mb-8">
                <a href="{{ url('/') }}" class="rp-back">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda
                </a>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-2xl text-sm font-medium flex items-center gap-3" x-data="{ show: true }" x-show="show" x-transition>
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                    <button @click="show = false" class="ml-auto text-emerald-400 hover:text-emerald-600">&times;</button>
                </div>
            @endif
            @if(session('info'))
                <div class="mb-6 bg-blue-50 border border-blue-200 text-blue-800 px-5 py-3.5 rounded-2xl text-sm font-medium flex items-center gap-3" x-data="{ show: true }" x-show="show" x-transition>
                    <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('info') }}
                    <button @click="show = false" class="ml-auto text-blue-400 hover:text-blue-600">&times;</button>
                </div>
            @endif

            @php
                // ----- Data tampilan halaman detail -----
                $reviews     = $book->reviews()->with('user')->latest()->get();
                $ratings     = $reviews->map(fn ($r) => max(1, min(5, (int) ($r->rating ?? 5))))->values();
                $reviewCount = $ratings->count();
                // Ulasan milik user yang sedang login (satu user = satu ulasan per buku)
                $myReview = Auth::check() ? $reviews->firstWhere('user_id', Auth::id()) : null;
                $myRating = $myReview ? max(1, min(5, (int) ($myReview->rating ?? 5))) : 5;
                $avgRating   = $reviewCount ? round($ratings->avg(), 1) : 0;
                $ratingCounts = [];
                foreach ([5, 4, 3, 2, 1] as $n) {
                    $ratingCounts[$n] = $ratings->filter(fn ($x) => $x === $n)->count();
                }
                $inWishlist = Auth::check() && $book->wishlistedBy->contains(Auth::id());
                $descText   = trim((string) $book->description);
                $descLong   = mb_strlen($descText) > 220;
                $starPath   = 'M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z';

                // Foto profil pengguna (tabel user_photos, disajikan lewat route profile.photo.show).
                // Hanya ambil updated_at (bukan isi gambar) untuk versi URL; tanpa foto = tampilkan inisial.
                $photoVer = \App\Models\UserPhoto::whereIn('user_id', $reviews->pluck('user_id')->filter()->unique()->all())
                    ->pluck('updated_at', 'user_id');
                $avatarOf = function ($uid) use ($photoVer) {
                    if (!$uid || !isset($photoVer[$uid])) { return null; }
                    $v  = $photoVer[$uid];
                    $ts = $v instanceof \DateTimeInterface ? $v->getTimestamp() : strtotime((string) $v);
                    return route('profile.photo.show', ['id' => $uid, 'v' => $ts]);
                };

                // Total halaman (tampil jika kolomnya ada di tabel books)
                $pgAttrs = $book->getAttributes();
                $totalPages = null;
                foreach (['total_pages', 'page_count', 'pages_count', 'jumlah_halaman', 'pages', 'halaman'] as $pk) {
                    if (isset($pgAttrs[$pk]) && is_numeric($pgAttrs[$pk])) { $totalPages = (int) $pgAttrs[$pk]; break; }
                }
            @endphp

            <!-- ===== HERO: sampul + info + aksi beli ===== -->
            <section class="bk-hero" x-data="{
                shareCopied: false,
                shareError: false,
                async copyBookLink() {
                    let copied = false;

                    try {
                        if (navigator.clipboard && window.isSecureContext) {
                            try {
                                await navigator.clipboard.writeText(window.location.href);
                                copied = true;
                            } catch (error) {
                                copied = false;
                            }
                        }

                        if (!copied) {
                            const textarea = document.createElement('textarea');
                            textarea.value = window.location.href;
                            textarea.setAttribute('readonly', '');
                            textarea.style.position = 'fixed';
                            textarea.style.opacity = '0';
                            document.body.appendChild(textarea);
                            try {
                                textarea.select();
                                copied = document.execCommand('copy');
                            } finally {
                                textarea.remove();
                            }
                        }
                    } catch (error) {
                        copied = false;
                    }

                    this.shareCopied = copied;
                    this.shareError = !copied;
                    window.setTimeout(() => {
                        this.shareCopied = false;
                        this.shareError = false;
                    }, 2000);
                }
            }">
                <div class="bk-hero-in">

                    <!-- Sampul -->
                    <div class="bk-cover-col">
                        <div class="bk-stage">
                            <span class="bk-stage-floor" aria-hidden="true"></span>
                            <div class="rp-book">
                                <span class="rp-book-pr" aria-hidden="true"></span>
                                <span class="rp-book-pb" aria-hidden="true"></span>
                                <div class="rp-book-cover">
                                    @if($book->cover_image && $book->cover_image !== 'default_cover.jpg')
                                        <img src="{{ $book->cover_url }}" alt="Sampul {{ $book->title }}">
                                    @else
                                        <div class="rp-book-fb"><span>{{ $book->title }}</span></div>
                                    @endif
                                    <span class="rp-book-gloss" aria-hidden="true"></span>
                                    <span class="rp-book-hinge" aria-hidden="true"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="bk-info">
                        @if($book->categories->isNotEmpty())
                        <div class="bk-pills">
                            @foreach($book->categories as $cat)
                                <span class="bk-pill">{{ $cat->name }}</span>
                            @endforeach
                        </div>
                        @endif

                        <h1 class="bk-title">{{ $book->title }}</h1>

                        <p class="bk-by">
                            oleh <strong>{{ $book->author }}</strong>@if($book->publisher)<span aria-hidden="true"> &middot; </span><form action="{{ route('books.filterPublisher') }}" method="POST" style="display:inline">@csrf<input type="hidden" name="publisher" value="{{ $book->publisher }}"><button type="submit" class="bk-pub-btn">{{ $book->publisher }}</button></form>@endif
                        </p>

                        <div class="flex flex-wrap items-center gap-3">
                            <a href="#ulasan" class="bk-rate" aria-label="Lihat ulasan pembaca">
                                <span class="bk-stars" aria-hidden="true">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="{{ $i <= round($avgRating) ? '' : 'off' }}" width="16" height="16" viewBox="0 0 20 20" fill="currentColor"><path d="{{ $starPath }}"/></svg>
                                    @endfor
                                </span>
                                @if($reviewCount)
                                    <strong>{{ number_format($avgRating, 1, ',', '.') }}</strong>
                                    <span>&middot; {{ $reviewCount }} ulasan</span>
                                @else
                                    <span>Belum ada ulasan</span>
                                @endif
                            </a>

                            <button type="button" class="bk-share-btn" @click="copyBookLink()" :aria-live="shareError ? 'assertive' : 'polite'">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                                <span x-text="shareCopied ? 'Tautan Disalin!' : (shareError ? 'Gagal menyalin' : 'Bagikan')">Bagikan</span>
                            </button>
                        </div>

                        <!-- Bar statistik ringkas: ukuran file, format, jumlah dilihat -->
                        <div class="bk-stats-glass">
                            <span class="bk-stats-glass-item">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                                {{ $fileSizeLabel ?? 'PDF' }}
                            </span>
                            <span class="bk-stats-glass-sep" aria-hidden="true"></span>
                            <span class="bk-stats-glass-item">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                ebook
                            </span>
                            <span class="bk-stats-glass-sep" aria-hidden="true"></span>
                            <span class="bk-stats-glass-item">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                {{ number_format($book->views_count ?? 0, 0, ',', '.') }} Dilihat
                            </span>
                        </div>

                        @if($descText !== '')
                        <div class="bk-desc" x-data="{ open: false }">
                            <p class="{{ $descLong ? 'bk-clamp' : '' }}" :class="{ 'bk-open': open }">{!! nl2br(e($book->description)) !!}</p>
                            @if($descLong)
                                <button type="button" class="bk-more" @click="open = !open" x-text="open ? 'Tutup' : 'Baca selengkapnya'">Baca selengkapnya</button>
                            @endif
                        </div>
                        @endif

                        <ul class="bk-facts">
                            <li>E-Book digital</li>
                            @if($totalPages)<li>{{ number_format($totalPages, 0, ',', '.') }} halaman</li>@endif
                            <li>Akses selamanya</li>
                        </ul>

                        <!-- Kartu harga & aksi -->
                        <div class="bk-buy">
                            <div class="bk-price-row">
                                <div>
                                    <span class="bk-price-lab">Harga</span>
                                    @if($book->price == 0)
                                        <div class="bk-price">Gratis</div>
                                    @else
                                        <div class="bk-price" id="display-price">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                                    @endif
                                </div>
                                @if($isPurchased)
                                    <span class="bk-owned">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $book->price == 0 ? 'Sudah Dimiliki' : 'Sudah Dibeli' }}
                                    </span>
                                @endif
                            </div>

                            <div class="bk-actions">
                                @if($isPurchased)
                                    <a href="{{ route('books.read', $book->url_key) }}" class="bk-cta">
                                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                        Baca Buku Sekarang
                                    </a>
                                @else
                                    @auth
                                      @if($book->price == 0)
                                        <!-- Klaim Buku Gratis (dengan konfirmasi, tanpa payment gateway) -->
                                        <div x-data="{ confirmOpen: false, loading: false }" style="flex:1;display:flex">
                                            <button type="button" @click="confirmOpen = true" class="bk-cta">
                                                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/></svg>
                                                Dapatkan Buku Gratis
                                            </button>

                                            {{-- Dialog dipindah ke <body> (x-teleport) dan ukuran kuncinya pakai inline style,
                                                 supaya tidak melebar walau ada class Tailwind yang belum ter-compile. --}}
                                            <template x-teleport="body">
                                                <div x-cloak x-show="confirmOpen" x-transition.opacity
                                                     style="position:fixed;inset:0;z-index:100;background:rgba(0,0,0,.5);overflow-y:auto"
                                                     @keydown.escape.window="confirmOpen = false">
                                                  {{-- Pemusatan ada di wrapper ini: x-show menghapus display inline di elemen atasnya --}}
                                                  <div style="display:flex;align-items:center;justify-content:center;min-height:100%;padding:16px;box-sizing:border-box">
                                                    <div @click.outside="confirmOpen = false"
                                                         style="width:100%;max-width:384px;box-sizing:border-box;background:var(--rp-surface,#fff);color:var(--rp-ink,#1F2937);border:1px solid var(--rp-line,#D5E1DC);border-radius:16px;padding:24px;box-shadow:0 25px 50px -12px rgba(0,0,0,.4)">
                                                        <h4 class="font-serif" style="margin:0 0 8px;font-size:18px;font-weight:700">Dapatkan buku ini?</h4>
                                                        <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:var(--rp-soft,#4B5563)">
                                                            <strong style="color:var(--rp-ink,#1F2937)">{{ $book->title }}</strong> akan ditambahkan ke Daftar Buku Saya. Kamu bisa membacanya setelah ini.
                                                        </p>
                                                        <form action="{{ route('books.claim', $book->id) }}" method="POST" style="display:flex;gap:8px;margin:0" @submit="loading = true">
                                                            @csrf
                                                            <button type="button" @click="confirmOpen = false"
                                                                    style="flex:1;padding:10px 12px;border-radius:12px;border:1px solid var(--rp-line,#D5E1DC);background:transparent;color:var(--rp-ink,#1F2937);font-size:14px;font-weight:600;cursor:pointer">
                                                                Batal
                                                            </button>
                                                            <button type="submit" :disabled="loading"
                                                                    style="flex:1;padding:10px 12px;border-radius:12px;border:0;background:#2D5A27;color:#fff;font-size:14px;font-weight:700;cursor:pointer"
                                                                    :style="loading ? 'opacity:.6;cursor:not-allowed' : ''">
                                                                <span x-text="loading ? 'Memproses...' : 'Ya, Dapatkan'"></span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                  </div>
                                                </div>
                                            </template>
                                        </div>
                                      @else
                                        <!-- Tombol Bayar (id & data-* dipakai js/book-payment.js) -->
                                        <button id="pay-button"
                                                type="button"
                                                data-book-id="{{ $book->id }}"
                                                data-csrf-token="{{ csrf_token() }}"
                                                data-pending-order-id="{{ $pendingPaymentOrderId ?? '' }}"
                                                class="bk-cta">
                                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                            {{ $pendingPaymentOrderId ? 'Periksa Status Pembayaran' : 'Beli & Bayar Sekarang' }}
                                        </button>
                                      @endif
                                    @else
                                        <a href="{{ route('login') }}" class="bk-cta">
                                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                            {{ $book->price == 0 ? 'Login untuk Mendapatkan Buku' : 'Login untuk Membeli Buku' }}
                                        </a>
                                    @endauth
                                @endif

                                @if(!$isPurchased)
                                    <button type="button" onclick="openBookPreview()" class="bk-preview-btn">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        Preview Buku
                                    </button>
                                @endif

                                @auth
                                    <!-- Wishlist: tombol ikon di samping CTA -->
                                    <form action="{{ route('wishlist.toggle', $book->id) }}" method="POST" style="display:flex;margin:0">
                                        @csrf
                                        <button type="submit" class="bk-wish {{ $inWishlist ? 'on' : '' }}"
                                                aria-label="{{ $inWishlist ? 'Hapus dari Wishlist' : 'Tambahkan ke Wishlist' }}"
                                                title="{{ $inWishlist ? 'Hapus dari Wishlist' : 'Tambahkan ke Wishlist' }}">
                                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                        </button>
                                    </form>
                                @endauth
                            </div>

                            @if(!$isPurchased && $book->price != 0)
                                @auth
                                <!-- Voucher: disembunyikan sampai dibutuhkan -->
                                <div x-data="{ voucherCode: '', voucherApplied: false, discountedPrice: null, discountLabel: '', applyingVoucher: false, open: false }">
                                    <button type="button" class="bk-vtoggle" @click="open = !open" :aria-expanded="open.toString()" aria-controls="bk-voucher-panel">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M3 5v6.586a1 1 0 00.293.707l8.414 8.414a2 2 0 002.828 0l5.172-5.172a2 2 0 000-2.828L11.293 3.707A1 1 0 0010.586 3.4H5a2 2 0 00-2 2z"/></svg>
                                        Punya kode voucher?
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" style="transition:transform .2s" :style="open ? 'transform:rotate(180deg)' : ''"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                    <div id="bk-voucher-panel" x-cloak x-show="open" x-transition>
                                        <div class="bk-vrow">
                                            <input type="text" x-model="voucherCode" placeholder="Masukkan kode voucher" aria-label="Kode voucher"
                                                   class="bk-vin" id="voucher_code_input" :disabled="voucherApplied">
                                            <button type="button" @click="
                                                if (!voucherCode.trim()) return;
                                                applyingVoucher = true;
                                                fetch('{{ route('voucher.apply') }}', {
                                                    method: 'POST',
                                                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                                                    body: JSON.stringify({ code: voucherCode, book_id: {{ $book->id }}, price: {{ $book->price }} })
                                                })
                                                .then(r => r.json())
                                                .then(data => {
                                                    applyingVoucher = false;
                                                    if (data.success) {
                                                        voucherApplied = true;
                                                        discountedPrice = data.final_price;
                                                        discountLabel = data.discount_label || '';
                                                        window.rpVoucher = { code: voucherCode.trim().toUpperCase(), final: Number(data.final_price) };
                                                        document.getElementById('display-price').innerHTML = '<span class=\'bk-strike\'>Rp {{ number_format($book->price, 0, ',', '.') }}</span>Rp ' + new Intl.NumberFormat('id-ID').format(data.final_price);
                                                    } else {
                                                        rpAlert(data.message || 'Voucher tidak valid.', 'error');
                                                    }
                                                })
                                                .catch(() => { applyingVoucher = false; rpAlert('Gagal memverifikasi voucher.', 'error'); });
                                            "
                                            class="bk-vbtn" :disabled="voucherApplied || applyingVoucher">
                                                <template x-if="applyingVoucher">
                                                    <svg width="16" height="16" class="animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
                                                </template>
                                                <span x-text="voucherApplied ? 'Terpakai' : 'Terapkan'">Terapkan</span>
                                            </button>
                                        </div>
                                        <template x-if="voucherApplied">
                                            <p class="bk-vok">Voucher berhasil diterapkan! <span x-text="discountLabel"></span></p>
                                        </template>
                                    </div>
                                </div>
                                @endauth
                            @endif

                            @if(!$isPurchased)
                            <p class="bk-trust">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                {{ $book->price == 0 ? 'Gratis, cukup konfirmasi. Bisa dibaca di browser & HP.' : 'Pembayaran aman via Midtrans. Bisa dibaca di browser & HP.' }}
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <!-- ===== ULASAN PEMBACA (bisa difilter bintang 1-5) ===== -->
            <section id="ulasan" class="bk-rev"
                x-data="{
                    f: 0, limit: 5, rs: {!! json_encode($ratings) !!},
                    set(n) { this.f = n; this.limit = 5; },
                    vis() { let o = []; for (let i = 0; i < this.rs.length && o.length < this.limit; i++) { if (this.f === 0 || this.rs[i] === this.f) o.push(i); } return o; },
                    total() { return this.f === 0 ? this.rs.length : this.rs.filter(x => x === this.f).length; }
                }">
                <h2 class="bk-rev-h">Ulasan Pembaca</h2>

                <div class="bk-rev-grid">

                    <!-- Ringkasan rating -->
                    <aside class="bk-sum">
                        @if($reviewCount)
                            <div class="bk-score">
                                <span class="bk-score-n">{{ number_format($avgRating, 1, ',', '.') }}</span>
                                <div>
                                    <div class="bk-stars" aria-hidden="true">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="{{ $i <= round($avgRating) ? '' : 'off' }}" width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path d="{{ $starPath }}"/></svg>
                                        @endfor
                                    </div>
                                    <p class="bk-score-sub">dari {{ $reviewCount }} ulasan</p>
                                </div>
                            </div>
                            <div class="bk-bars" role="group" aria-label="Filter ulasan menurut bintang">
                                @foreach([5, 4, 3, 2, 1] as $n)
                                    <button type="button" class="bk-bar" :class="{ 'on': f === {{ $n }} }"
                                            :aria-pressed="(f === {{ $n }}).toString()"
                                            @click="set(f === {{ $n }} ? 0 : {{ $n }})"
                                            aria-label="Tampilkan {{ $ratingCounts[$n] }} ulasan bintang {{ $n }}">
                                        <span style="min-width:10px">{{ $n }}</span>
                                        <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="{{ $starPath }}"/></svg>
                                        <span class="bk-bar-t"><span class="bk-bar-f" style="width:{{ round($ratingCounts[$n] / $reviewCount * 100) }}%"></span></span>
                                        <span class="bk-bar-n">{{ $ratingCounts[$n] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @else
                            <p class="bk-score-sub" style="margin:0">Belum ada rating untuk buku ini.</p>
                        @endif
                    </aside>

                    <!-- Form + daftar ulasan -->
                    <div class="bk-main">

                        @auth
                            @if($isPurchased)
                            <form action="{{ route('reviews.store', $book->id) }}" method="POST" class="bk-card bk-form"
                                  x-data="{
                                      reviewSubmitting: false,
                                      showSlowLoading: false,
                                      reviewLoadingTimer: null,
                                      startReviewSubmit() {
                                          if (this.reviewSubmitting) return;
                                          this.reviewSubmitting = true;
                                          this.reviewLoadingTimer = window.setTimeout(() => {
                                              this.showSlowLoading = true;
                                          }, 15000);
                                      }
                                  }"
                                  @submit="if (reviewSubmitting) $event.preventDefault(); else startReviewSubmit()">
                                @csrf
                                <label for="bk-comment" class="bk-form-lab">{{ $myReview ? 'Ulasanmu (bisa kamu ubah)' : 'Tulis ulasanmu' }}</label>
                                <textarea id="bk-comment" name="comment" rows="3" required placeholder="Ceritakan pengalamanmu membaca buku ini..." class="bk-ta">{{ old('comment', $myReview->comment ?? '') }}</textarea>
                                <div class="bk-form-foot">
                                    <div class="bk-rate-in" x-data="{ rating: {{ (int) old('rating', $myRating) }} }" role="group" aria-label="Beri bintang">
                                        <input type="hidden" name="rating" :value="rating">
                                        <template x-for="star in 5" :key="star">
                                            <button type="button" @click="rating = star" :aria-label="star + ' bintang'" class="bk-star-btn" :class="{ 'bk-on': star <= rating }">
                                                <svg width="26" height="26" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="{{ $starPath }}"/></svg>
                                            </button>
                                        </template>
                                    </div>
                                    <button type="submit" class="bk-send" :disabled="reviewSubmitting" :aria-busy="reviewSubmitting.toString()">
                                        <span x-text="reviewSubmitting ? 'Mengirim...' : '{{ $myReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}'">{{ $myReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}</span>
                                    </button>
                                </div>
                                <div x-cloak x-show="showSlowLoading" x-transition class="bk-review-loading">
                                    <div class="bk-review-loading-card" role="status" aria-live="polite" aria-atomic="true">
                                        <svg class="animate-spin h-7 w-7 shrink-0 text-emerald-700" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                        </svg>
                                        <span>Ulasan sedang dikirim. Mohon tunggu dan jangan tutup halaman.</span>
                                    </div>
                                </div>
                            </form>
                            @endif
                        @endauth

                        @if($reviewCount)
                            <!-- Filter bintang -->
                            <div class="bk-chips" role="group" aria-label="Filter ulasan">
                                <button type="button" class="bk-chip" :class="{ 'on': f === 0 }" :aria-pressed="(f === 0).toString()" @click="set(0)">
                                    Semua <span>{{ $reviewCount }}</span>
                                </button>
                                @foreach([5, 4, 3, 2, 1] as $n)
                                    <button type="button" class="bk-chip" :class="{ 'on': f === {{ $n }} }" :aria-pressed="(f === {{ $n }}).toString()" @click="set({{ $n }})">
                                        {{ $n }}
                                        <svg width="14" height="14" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="{{ $starPath }}"/></svg>
                                        <span>{{ $ratingCounts[$n] }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <!-- Daftar ulasan -->
                            <div class="bk-list" aria-live="polite">
                                @foreach($reviews as $review)
                                    @php $rv = $ratings[$loop->index]; @endphp
                                    <article class="bk-card" x-cloak x-show="vis().includes({{ $loop->index }})">
                                        <div class="bk-rv-top">
                                            @php $avatar = $avatarOf($review->user_id); @endphp
                                            <div class="bk-av" aria-hidden="true">
                                                <span>{{ strtoupper(substr($review->user->name ?? 'U', 0, 2)) }}</span>
                                                @if($avatar)
                                                    <img src="{{ $avatar }}" alt="" loading="lazy" class="bk-av-img" onerror="this.remove()">
                                                @endif
                                            </div>
                                            <div class="bk-rv-who">
                                                <span class="bk-rv-name">{{ $review->user->name ?? 'Pengguna' }}</span>
                                                <span class="bk-rv-time">{{ $review->created_at->diffForHumans() }}</span>
                                            </div>
                                            <span class="bk-stars" role="img" aria-label="{{ $rv }} dari 5 bintang">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="{{ $i <= $rv ? '' : 'off' }}" width="16" height="16" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="{{ $starPath }}"/></svg>
                                                @endfor
                                            </span>
                                            @if(Auth::check() && (Auth::id() == $review->user_id || Auth::user()->email === 'rafibadillah8@gmail.com'))
                                            <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" id="del-review-form-{{ $review->id }}" style="margin:0">
                                                @csrf @method('DELETE')
                                                <button type="button" class="bk-del" aria-label="Hapus ulasan" onclick="rpConfirm('Hapus ulasan ini?', function(){ document.getElementById('del-review-form-{{ $review->id }}').submit(); }, {title:'Hapus Ulasan', danger:true})">
                                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                        <p class="bk-rv-text">{{ $review->comment ?? $review->content }}</p>
                                    </article>
                                @endforeach

                                <!-- Kosong untuk filter yang dipilih -->
                                <div class="bk-empty" x-cloak x-show="total() === 0">
                                    <p>Belum ada ulasan dengan bintang <strong x-text="f"></strong>.</p>
                                    <button type="button" class="bk-link" @click="set(0)">Lihat semua ulasan</button>
                                </div>

                                <button type="button" class="bk-moreb" x-cloak x-show="total() > limit" @click="limit += 5">Tampilkan lebih banyak</button>
                            </div>
                        @else
                            <div class="bk-empty">
                                <p>Belum ada ulasan untuk buku ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            @if(isset($recommendedBooks) && $recommendedBooks->isNotEmpty())
            <!-- ===== BUKU YANG MUNGKIN KAMU SUKA (Kompak) ===== -->
            <section class="mt-8 rounded-2xl border p-5 sm:p-6" style="background:var(--rp-surface);border-color:var(--rp-line)">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <h2 class="font-serif text-lg font-extrabold" style="color:var(--rp-ink);margin:0">Buku yang Mungkin Kamu Suka</h2>
                    <a href="{{ route('books.index') }}" class="text-xs font-bold shrink-0" style="color:var(--rp-link);text-decoration:none">Lihat Semua →</a>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(175px,1fr));gap:20px">
                    @foreach($recommendedBooks as $rec)
                        <a href="{{ route('books.show', $rec->url_key) }}"
                           class="group flex flex-col rounded-xl overflow-hidden border transition-transform duration-200 hover:-translate-y-0.5"
                           style="background:var(--rp-bg);border-color:var(--rp-line);text-decoration:none">
                            <div style="width:100%;height:220px;flex-shrink:0;overflow:hidden;background:var(--rp-surface2)">
                                @if($rec->cover_image && $rec->cover_image !== 'default_cover.jpg')
                                    <img src="{{ $rec->cover_url }}" alt="Sampul {{ $rec->title }}"
                                         style="width:100%;height:100%;object-fit:cover;display:block" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-end p-2.5 text-white font-serif font-bold text-xs" style="background:linear-gradient(160deg,#3F5B4A,#223329)">
                                        <span class="line-clamp-3">{{ $rec->title }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-2.5 flex-1 flex flex-col justify-between gap-1.5">
                                <div>
                                    <h3 class="text-xs font-bold line-clamp-2 leading-snug" style="color:var(--rp-ink);margin:0">{{ $rec->title }}</h3>
                                    <p class="text-[11px] mt-0.5 truncate" style="color:var(--rp-soft);margin:2px 0 0">{{ $rec->author }}</p>
                                </div>
                                <div class="pt-1.5 flex items-center justify-between gap-1" style="border-top:1px solid var(--rp-line)">
                                    @if($rec->price == 0)
                                        <span class="text-[11px] font-bold px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700">Gratis</span>
                                    @else
                                        <span class="text-[11px] font-extrabold" style="color:var(--rp-ink)">Rp {{ number_format($rec->price, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if($recommendedBooks->hasPages())
                    <div class="mt-6">
                        {{ $recommendedBooks->links() }}
                    </div>
                @endif
            </section>
            @endif

</div>

    @if(Auth::check() && (Auth::user()->isAdmin() || Auth::user()->role === 'admin' || Auth::user()->email === 'rafibadillah8@gmail.com'))
        @include('partials.admin-bottom-nav')
    @endif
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
    @auth
    @if(!$isPurchased &&$book->price > 0)
    <script src="{{ asset('js/book-payment.js') }}?v={{ filemtime(public_path('js/book-payment.js')) }}"></script>
    @endif
    @endauth
    {{-- Voucher 100%: tahan klik tombol bayar, tampilkan popup konfirmasi, lalu klaim tanpa Midtrans --}}
    @auth
    @if(!$isPurchased && $book->price > 0)
    <script>
    document.addEventListener('click', function (e) {
        var btn = e.target.closest && e.target.closest('#pay-button');
        if (!btn || !window.rpVoucher || window.rpVoucher.final > 0) { return; }
        e.preventDefault(); e.stopImmediatePropagation();
        if (btn.dataset.busy) { return; }
        rpConfirm('Voucher ' + window.rpVoucher.code + ' membuat buku ini gratis. Tambahkan "{{ addslashes($book->title) }}" ke Daftar Buku Saya?', function () {
            btn.dataset.busy = '1';
            fetch('{{ route('payment.claimVoucher', $book->id) }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ voucher_code: window.rpVoucher.code })
            }).then(function (r) { return r.json(); }).then(function (d) {
                if (d.success) { location.href = d.redirect; }
                else { delete btn.dataset.busy; rpAlert(d.message || 'Voucher tidak dapat dipakai.', 'error'); }
            }).catch(function () { delete btn.dataset.busy; rpAlert('Gagal memproses. Coba lagi.', 'error'); });
        }, { title: 'Dapatkan buku gratis?' });
    }, true);
    </script>
    @endif
    @endauth
    {{-- [BARU] Tombol tema terang/gelap --}}
    <script>
        document.getElementById('rp-theme')?.addEventListener('click', function () {
            var r = document.documentElement, n = r.dataset.theme === 'dark' ? 'light' : 'dark';
            r.dataset.theme = n;
            try { localStorage.setItem('rp-theme', n); } catch (e) {}
        });
    </script>
    @if(!$isPurchased)
    <!-- Modal Pratinjau E-Book (Halaman 1-4) -->
    <div id="rp-preview-modal" class="rp-pv-overlay" style="display:none" role="dialog" aria-modal="true" aria-labelledby="rp-pv-title">
        <div class="rp-pv-box">
            <div class="rp-pv-head">
                <div>
                    <h3 id="rp-pv-title" class="font-serif" style="margin:0;font-size:17px;font-weight:700">Pratinjau: {{ $book->title }}</h3>
                    <p id="rp-pv-sub" style="margin:2px 0 0;font-size:12px;color:var(--rp-soft)">Memuat halaman...</p>
                </div>
                <button type="button" onclick="closeBookPreview()" aria-label="Tutup pratinjau"
                        style="width:36px;height:36px;border-radius:10px;border:1px solid var(--rp-line);background:transparent;color:var(--rp-ink);font-size:18px;cursor:pointer;display:grid;place-items:center">&times;</button>
            </div>
            <div class="rp-pv-body" id="rp-pv-body">
                <div id="rp-pv-loading" style="padding:48px 16px;font-size:14px;color:var(--rp-soft)">Memuat pratinjau e-book...</div>
                <canvas id="rp-pv-canvas" class="rp-pv-canvas" style="display:none"></canvas>
                <div id="rp-pv-lock" style="display:none;width:100%;max-width:640px;padding:18px 20px;border-radius:14px;border:1px dashed var(--rp-link);background:var(--rp-surface);text-align:center;font-size:13px">
                    <strong style="display:block;margin-bottom:4px;font-size:14px;color:var(--rp-ink)">Batas Pratinjau (4 Halaman Pertama)</strong>
                    <p style="margin:0 0 12px;color:var(--rp-soft)">{{ $book->price == 0 ? 'Klaim buku ini secara gratis' : 'Beli e-book ini' }} untuk membaca seluruh halaman tanpa batas.</p>
                    <button type="button" onclick="closeBookPreview(); document.querySelector('.bk-buy')?.scrollIntoView({ behavior: 'smooth', block: 'center' });"
                            style="height:38px;padding:0 18px;border-radius:10px;border:0;background:#2D5A27;color:#fff;font-size:13px;font-weight:700;cursor:pointer">
                        {{ $book->price == 0 ? 'Klaim E-Book Sekarang' : 'Beli E-Book Sekarang' }}
                    </button>
                </div>
            </div>
            <div class="rp-pv-foot">
                <div style="display:flex;align-items:center;gap:8px">
                    <button type="button" id="rp-pv-prev" onclick="changePreviewPage(-1)"
                            style="height:36px;padding:0 14px;border-radius:10px;border:1px solid var(--rp-line);background:var(--rp-bg);color:var(--rp-ink);font-size:13px;font-weight:600;cursor:pointer">← Sebelumnya</button>
                    <span id="rp-pv-page" style="font-size:13px;font-weight:700;min-width:110px;text-align:center">Hal. 1 / 4</span>
                    <button type="button" id="rp-pv-next" onclick="changePreviewPage(1)"
                            style="height:36px;padding:0 14px;border-radius:10px;border:1px solid var(--rp-line);background:var(--rp-bg);color:var(--rp-ink);font-size:13px;font-weight:600;cursor:pointer">Berikutnya →</button>
                </div>
                <button type="button" onclick="closeBookPreview()"
                        style="height:36px;padding:0 16px;border-radius:10px;border:0;background:#2D5A27;color:#fff;font-size:13px;font-weight:700;cursor:pointer">Tutup</button>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        (function () {
            var pdfDoc = null;
            var currentPage = 1;
            var maxPreviewPages = 4;
            var rendering = false;
            var previewUrl = @json(route('books.previewPdf', $book->id));

            window.openBookPreview = function () {
                var modal = document.getElementById('rp-preview-modal');
                if (!modal) return;
                modal.style.display = 'flex';
                document.body.style.overflow = 'hidden';

                if (pdfDoc) {
                    renderPreviewPage(currentPage);
                    return;
                }

                if (typeof pdfjsLib === 'undefined') {
                    document.getElementById('rp-pv-loading').textContent = 'Gagal memuat penampil PDF.';
                    return;
                }

                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                pdfjsLib.getDocument(previewUrl).promise.then(function (doc) {
                    pdfDoc = doc;
                    maxPreviewPages = Math.min(4, doc.numPages);
                    document.getElementById('rp-pv-sub').textContent = 'Menampilkan halaman 1–' + maxPreviewPages + ' dari total ' + doc.numPages + ' halaman';
                    renderPreviewPage(1);
                }).catch(function () {
                    document.getElementById('rp-pv-loading').textContent = 'Pratinjau tidak tersedia untuk buku ini.';
                });
            };

            window.closeBookPreview = function () {
                var modal = document.getElementById('rp-preview-modal');
                if (modal) modal.style.display = 'none';
                document.body.style.overflow = '';
            };

            window.changePreviewPage = function (delta) {
                if (!pdfDoc || rendering) return;
                var next = currentPage + delta;
                if (next < 1 || next > maxPreviewPages) return;
                renderPreviewPage(next);
            };

            function renderPreviewPage(num) {
                rendering = true;
                currentPage = num;
                var canvas = document.getElementById('rp-pv-canvas');
                var loading = document.getElementById('rp-pv-loading');
                var lock = document.getElementById('rp-pv-lock');
                var ctx = canvas.getContext('2d');

                document.getElementById('rp-pv-page').textContent = 'Hal. ' + num + ' / ' + maxPreviewPages;
                document.getElementById('rp-pv-prev').disabled = (num <= 1);
                document.getElementById('rp-pv-next').disabled = (num >= maxPreviewPages);
                lock.style.display = (num >= maxPreviewPages) ? 'block' : 'none';

                pdfDoc.getPage(num).then(function (page) {
                    var viewport = page.getViewport({ scale: 1.35 });
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;
                    return page.render({ canvasContext: ctx, viewport: viewport }).promise;
                }).then(function () {
                    loading.style.display = 'none';
                    canvas.style.display = 'block';
                    rendering = false;
                }).catch(function () {
                    rendering = false;
                });
            }

            document.getElementById('rp-preview-modal')?.addEventListener('click', function (e) {
                if (e.target === this) closeBookPreview();
            });
        })();
    </script>
    @endif
    @include('partials.rp-modal')
@endpush