<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog & Jelajah Buku - Ruang Pustaka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
    {{-- Tema bersama Ruang Baca Malam (terang/gelap) --}}
    @include('partials.rp-skin')
</head>
<body class="bg-parchment text-ink-900 font-sans min-h-screen flex flex-col relative antialiased">

    @php
        $isAdminView = Auth::check() && (Auth::user()->isAdmin() || Auth::user()->role === 'admin' || Auth::user()->email === 'rafibadillah8@gmail.com');
    @endphp

    <!-- Header / Navbar -->
    <nav class="border-b border-wine-900 bg-gradient-to-r from-wine-900 via-ink-900 to-wine-900 px-4 sm:px-8 py-3.5 flex justify-between items-center sticky top-0 z-40">
        <div class="flex items-center gap-3">
            @unless($isAdminView)
            <a href="{{ url('/') }}" title="Kembali ke Beranda" class="p-2 text-wine-200 hover:text-gold-400 hover:bg-wine-800/60 rounded-full transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            @endunless

            <a href="{{ url('/') }}" class="text-lg sm:text-xl font-bold text-gold-400 hover:text-gold-500 flex items-center gap-2.5 transition">
                <img src="{{ asset('images/logo-tunas.svg') }}" alt="Logo Ruang Pustaka" class="h-10 w-10 object-contain">
                <span class="font-serif">Ruang Pustaka</span>
            </a>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <!-- Tombol Tema -->
            <button type="button" id="rp-theme" class="rp-theme" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
                <svg class="i-moon w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
                <svg class="i-sun w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4"/></svg>
            </button>

            @if($isAdminView)
                @include('partials.admin-nav-right', ['showTheme' => false])
            @elseif(Auth::check())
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
            @else
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="text-xs sm:text-sm font-semibold text-wine-100 hover:text-gold-400 px-3.5 py-2 transition">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="text-xs sm:text-sm font-bold bg-wine-700 hover:bg-wine-800 text-white px-4 py-2 rounded-xl transition shadow-md hover:shadow-lg">
                        Register
                    </a>
                </div>
            @endif
        </div>
    </nav>

    <!-- Content Utama -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-6 pt-6 pb-10 space-y-8">

        <!-- Hero Banner Digital Library -->
        <section class="bg-gradient-to-br from-wine-900 via-ink-900 to-wine-950 rounded-3xl p-8 md:p-12 text-wine-100 flex flex-col md:flex-row items-center justify-between gap-8 shadow-2xl relative overflow-hidden border border-wine-800">
            <div class="space-y-4 max-w-xl z-10">
                <span class="bg-gold-500/20 text-gold-400 text-xs font-bold uppercase tracking-widest px-3.5 py-1.5 rounded-full border border-gold-500/30 inline-block">
                    Temukan Bacaan Favoritmu
                </span>
                <h1 class="font-serif text-3xl md:text-5xl font-bold text-white leading-tight">
                    Find the book you like the most
                </h1>
                <p class="text-wine-200 text-sm leading-relaxed">
                    Jelajahi koleksi komik, novel, sejarah, dan arsip digital. Cari berdasarkan judul, penulis, atau gunakan filter kategori.
                </p>
            </div>

            <div class="hidden lg:flex items-center gap-4 bg-ink-900/60 backdrop-blur-md border border-wine-800/80 p-5 rounded-2xl z-10">
                <!-- [GEMINI] FITUR KOLEKSI BUKU AKURAT -->
                <!-- Menampilkan total semua buku di database, bukan hanya hasil filter -->
                <div class="text-center px-3">
                    <span class="block text-2xl font-bold text-gold-400">{{ \App\Models\Book::count() }}+</span>
                    <span class="text-[11px] text-wine-200 uppercase tracking-wider">Koleksi</span>
                </div>
                <div class="h-10 w-px bg-wine-800"></div>
                <!-- [GEMINI] FITUR RATING BUKU AKURAT -->
                <!-- Mengambil rata-rata rating dari tabel reviews, default ke 4.8 jika belum ada -->
                <div class="text-center px-3">
                    <span class="block text-2xl font-bold text-emerald-400">{{ number_format(\App\Models\Review::avg('rating') ?? 4.8, 1) }}</span>
                    <span class="text-[11px] text-wine-200 uppercase tracking-wider">Rating</span>
                </div>
            </div>
        </section>

        <!-- Form Pencarian & Filter Bar -->
        <form id="searchForm" method="GET" action="{{ route('books.index') }}" class="flex flex-col md:flex-row gap-3 items-center">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @elseif(request('category_id'))
                <input type="hidden" name="category" value="{{ $selectedCategory ? $selectedCategory->slug : request('category_id') }}">
            @endif
            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif

            <!-- Kotak Input Pencarian -->
            <div class="relative flex-1 w-full">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul buku, penulis, deskripsi..." class="w-full pl-10 pr-4 py-3 bg-white border border-stone-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-wine-600 text-xs text-stone-800 placeholder-stone-400 shadow-sm transition">
                <svg class="w-4 h-4 text-wine-600 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>

            <!-- Tombol Filter Modal -->
            <button type="button" onclick="openFilterModal()" class="w-full md:w-auto bg-white border border-stone-300 text-stone-800 px-4 py-3 rounded-2xl font-semibold text-xs hover:bg-stone-50 transition flex items-center justify-center gap-2 shadow-sm cursor-pointer shrink-0 relative">
                <svg class="w-4 h-4 text-wine-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                <span>Filter</span>
                @if(request('category') || request('category_id') || (request('sort') && request('sort') !== 'latest'))
                    <span class="w-2 h-2 bg-wine-700 rounded-full"></span>
                @endif
            </button>

            <!-- Tombol Cari -->
            <button type="submit" class="w-full md:w-auto bg-wine-700 hover:bg-wine-800 text-white px-6 py-3 rounded-2xl font-semibold text-xs transition flex items-center justify-center gap-2 shadow-sm cursor-pointer shrink-0">
                Cari
            </button>
        </form>

        <div class="flex justify-between items-center pt-2 border-t border-wine-200/50">
            @php
                $activeCategory = $selectedCategory ?? (
                    request()->filled('category')
                        ? collect($categories ?? [])->firstWhere('slug', request('category'))
                        : (request()->filled('category_id') ? collect($categories ?? [])->firstWhere('id', (int) request('category_id')) : null)
                );
            @endphp
            <h2 class="text-xs font-bold text-wine-900/70 uppercase tracking-wider">
                @if(!empty($selectedPublisher))
                    Penerbit: {{ $selectedPublisher }}
                @elseif($activeCategory)
                    Kategori: {{ $activeCategory->name }}
                @else
                    Semua Buku
                @endif
                <span class="text-wine-900 font-normal">({{ method_exists($books, 'total') ? $books->total() : count($books) }} buku ditemukan)</span>
            </h2>
            
            @if(!empty($selectedPublisher) || collect(['search', 'category', 'category_id', 'sort'])->contains(fn ($k) => request()->filled($k)))
                <a href="{{ route('books.index', ['reset' => 1]) }}" class="text-xs text-wine-700 hover:underline font-semibold">
                    Hapus Filter &times;
                </a>
            @endif
        </div>

        <!-- Grid Buku: kartu sama dengan beranda -->
        <div class="rp-grid">
            @forelse($books as $book)
                @php
    $ownedIds = $ownedIds ?? [];
    $bookCatMap = [];
    $fluid = true;
    $tints = ['#2D5A27', '#3F7D37', '#6F7F5E', '#4F8F46', '#234A1F', '#3E6B38', '#5C6B7A'];

    $targetKey = (is_object($book) && !empty($book->slug)) ? $book->slug : data_get($book, 'id', 1);
    $targetUrl = Auth::check() ? route('books.show', $targetKey) : route('login');

    // data untuk pop-up detail buku (tanpa memicu query tambahan)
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
    // cover_url (accessor Book) menangani cover di database ('db'), link luar, dan file lama di storage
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

    $title = data_get($book, 'title', 'Judul Buku');
    $author = data_get($book, 'author', 'Penulis Tidak Diketahui');
    $tint = $tints[((int) $bid) % count($tints)];
@endphp
<div class="rp-card {{ $fluid ? 'w-full' : 'w-[180px] sm:w-[200px]' }} shrink-0 flex flex-col group/card"
    style="--tint:{{ $tint }}" data-book="{{ json_encode($payload, JSON_UNESCAPED_UNICODE) }}">
    <a href="{{ $targetUrl }}" class="rp-niche" aria-label="{{ $title }}">
        <span class="rp-arch" aria-hidden="true"></span>
        <span class="rp-ledge" aria-hidden="true"></span>
        <span class="rp-cover">
            @if($hasCover)
                <img src="{{ $coverSrc }}" alt="Sampul {{ $title }}" loading="lazy" class="w-full h-full object-cover">
            @else
                <span class="rp-fb">{{ $title }}</span>
            @endif
        </span>
        @if($owned)<i class="rp-rib" aria-label="Sudah dimiliki">&#10003;</i>@endif
    </a>
    <div class="rp-meta">
        <a href="{{ $targetUrl }}" class="rp-title font-serif text-stone-900 block" title="{{ $title }}">{{ $title }}</a>
        <p class="rp-by text-stone-500">{{ $author }}</p>
        <div class="rp-foot">
            @if($price > 0)
                <span class="rp-price font-extrabold text-xs sm:text-sm">Rp {{ number_format($price, 0, ',', '.') }}</span>
            @else
                <span class="rp-price rp-free font-extrabold text-xs sm:text-sm">Gratis</span>
            @endif
            <a href="{{ $targetUrl }}" class="rp-buy transition flex items-center justify-center"
                title="Lihat detail buku">{{ $owned ? 'Baca' : 'Detail' }}</a>
        </div>
    </div>
</div>
            @empty
                <div class="col-span-full text-center py-12 text-stone-400 text-xs bg-white rounded-3xl border border-stone-200">
                    Buku tidak ditemukan untuk kriteria ini.
                </div>
            @endforelse
        </div>

        @if(method_exists($books, 'links'))
            <div class="mt-6">
                {{ $books->appends(request()->query())->links() }}
            </div>
        @endif
    </main>

    <!-- MODAL FILTER -->
    <div id="filterModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-stone-900/40 backdrop-blur-xs transition-opacity">
        <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden flex flex-col max-h-[85vh] animate-in fade-in zoom-in-95 duration-200">
            <form method="GET" action="{{ route('books.index') }}" class="flex flex-col h-full overflow-hidden">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="p-5 border-b border-stone-100 flex items-center justify-between shrink-0">
                    <h3 class="text-base font-bold text-stone-900">Filter Pencarian</h3>
                    <button type="button" onclick="closeFilterModal()" class="text-stone-400 hover:text-stone-600 p-1 rounded-full hover:bg-stone-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="px-5 py-2.5 bg-stone-50/80 border-b border-stone-100 flex items-center justify-between text-xs shrink-0">
                    <span class="text-stone-500 font-medium">
                        {{ method_exists($books, 'total') ? $books->total() : count($books) }} buku ditemukan
                    </span>
                    <a href="{{ route('books.index') }}" class="text-wine-700 font-semibold hover:underline">
                        Hapus Semua
                    </a>
                </div>

                <div class="p-5 overflow-y-auto space-y-6 flex-1 text-xs">
                    @if(isset($categories) && count($categories) > 0)
                        @php
                            $currCatVal = request('category', '');
                            if (!$currCatVal && request('category_id') && isset($activeCategory)) {
                                $currCatVal = $activeCategory->slug;
                            }
                        @endphp
                        <div>
                            <h4 class="font-bold text-stone-400 mb-3 uppercase tracking-wider text-[11px]">Kategori Buku</h4>
                            <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                                <label class="flex items-center gap-3 p-2 rounded-xl hover:bg-stone-50 cursor-pointer transition">
                                    <input type="radio" name="category" value="" {{ !$currCatVal ? 'checked' : '' }} class="w-4 h-4 text-wine-700 border-stone-300 focus:ring-wine-500">
                                    <span class="font-medium text-stone-700">Semua Kategori</span>
                                </label>
                                @foreach($categories as $cat)
                                    @php $catSlug = $cat->url_key; @endphp
                                    <label class="flex items-center gap-3 p-2 rounded-xl hover:bg-stone-50 cursor-pointer transition">
                                        <input type="radio" name="category" value="{{ $catSlug }}" {{ $currCatVal === $catSlug || request('category_id') == $cat->id ? 'checked' : '' }} class="w-4 h-4 text-wine-700 border-stone-300 focus:ring-wine-500">
                                        <span class="font-medium text-stone-700">{{ $cat->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <hr class="border-stone-100">
                    @endif

                    <div>
                        <h4 class="font-bold text-stone-400 mb-3 uppercase tracking-wider text-[11px]">Urutkan Berdasarkan</h4>
                        <div class="space-y-1.5">
                            <label class="flex items-center gap-3 p-2 rounded-xl hover:bg-stone-50 cursor-pointer transition">
                                <input type="radio" name="sort" value="latest" {{ request('sort', 'latest') == 'latest' ? 'checked' : '' }} class="w-4 h-4 text-wine-700 border-stone-300 focus:ring-wine-500">
                                <span class="font-medium text-stone-700">Buku Terbaru</span>
                            </label>
                            <label class="flex items-center gap-3 p-2 rounded-xl hover:bg-stone-50 cursor-pointer transition">
                                <input type="radio" name="sort" value="popular" {{ request('sort') == 'popular' ? 'checked' : '' }} class="w-4 h-4 text-wine-700 border-stone-300 focus:ring-wine-500">
                                <span class="font-medium text-stone-700">Paling Populer</span>
                            </label>
                            <label class="flex items-center gap-3 p-2 rounded-xl hover:bg-stone-50 cursor-pointer transition">
                                <input type="radio" name="sort" value="harga_tertinggi" {{ request('sort') == 'harga_tertinggi' ? 'checked' : '' }} class="w-4 h-4 text-wine-700 border-stone-300 focus:ring-wine-500">
                                <span class="font-medium text-stone-700">Harga: Termahal &rarr; Termurah</span>
                            </label>
                            <label class="flex items-center gap-3 p-2 rounded-xl hover:bg-stone-50 cursor-pointer transition">
                                <input type="radio" name="sort" value="harga_terendah" {{ request('sort') == 'harga_terendah' ? 'checked' : '' }} class="w-4 h-4 text-wine-700 border-stone-300 focus:ring-wine-500">
                                <span class="font-medium text-stone-700">Harga: Termurah &rarr; Termahal</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="p-4 border-t border-stone-100 bg-stone-50/50 shrink-0">
                    <button type="submit" onclick="closeFilterModal()" class="w-full bg-wine-700 hover:bg-wine-800 text-white py-3 rounded-2xl font-bold text-xs shadow-md transition cursor-pointer">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Kontrol Modal -->
    <script>
        function openFilterModal() {
            const modal = document.getElementById('filterModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeFilterModal() {
            const modal = document.getElementById('filterModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = 'auto';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const filterModal = document.getElementById('filterModal');
            if (filterModal) {
                filterModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeFilterModal();
                    }
                });
            }
        });
    </script>

    {{-- CSS kartu, pop-up detail buku, dan skripnya (sama dengan beranda) --}}
    <style>
/* token cadangan (specificity 0, jadi tidak menimpa token dari rp-skin / halaman lain) */
:where(:root) { --rp-bg:#F4F7F6; --rp-surface:#FFFFFF; --rp-surface2:#E2ECE9; --rp-ink:#1F2937; --rp-soft:#4B5563; --rp-line:#D5E1DC; --rp-link:#2D5A27; --rp-gold:#2D5A27; --rp-card:#FFFFFF }
:where(html[data-theme="dark"]) { --rp-bg:#0F1714; --rp-surface:#16211C; --rp-surface2:#1D2B25; --rp-ink:#E6EEEA; --rp-soft:#9DB0A8; --rp-line:#2A3B34; --rp-link:#8FC987; --rp-card:#16211C }

/* grid katalog: responsif mengisi lebar container tanpa ruang kosong berlebih di kanan */
.rp-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(175px, 1fr)); gap:20px; justify-content:stretch }

@keyframes rpPop {
    from {
    opacity: 0;
    transform: translateY(14px) scale(.96)
    }
}
@keyframes rpFade {
    from {
    opacity: 0
    }
}
.rp-card {
    transition: transform .3s cubic-bezier(.2, .7, .2, 1), box-shadow .3s, border-color .3s
}
.rp-card:hover {
    transform: translateY(-4px);
    border-color: #4F8F46;
    box-shadow: 0 22px 34px -22px rgba(16, 40, 28, .55)
}
.rp-cover {
    transform-origin: left center;
    transition: transform .35s cubic-bezier(.2, .7, .2, 1), box-shadow .35s;
    box-shadow: 0 10px 18px -12px rgba(16, 40, 28, .6)
}
.rp-cover::before {
    content: "";
    position: absolute;
    inset: 0 auto 0 0;
    width: 9px;
    z-index: 2;
    pointer-events: none;
    background: linear-gradient(90deg, rgba(0, 0, 0, .28), rgba(255, 255, 255, .14))
}
.rp-card:hover .rp-cover {
    transform: perspective(700px) rotateY(-12deg);
    box-shadow: 12px 18px 24px -14px rgba(16, 40, 28, .55)
}
.rp-price {
    background: #E2ECE9;
    border-radius: 999px;
    padding: 4px 12px
}
.rp-card .rp-buy {
    border-radius: 999px !important;
    transition: transform .2s, background .2s
}
.rp-card:hover .rp-buy {
    transform: scale(1.08)
}
.rp-foot {
    border-radius: 2.5rem 2.5rem 0 0
}
html[data-theme="dark"] .rp-price {
    background: var(--rp-surface2)
}
.rp-card:hover {
    transform: none;
    box-shadow: none;
    border-color: transparent
}
.rp-niche {
    position: relative;
    display: block;
    height: 262px;
    text-decoration: none;
    -webkit-tap-highlight-color: transparent
}
.rp-arch {
    position: absolute;
    z-index: 0;
    inset: 34px 0 0 0;
    overflow: hidden;
    border-radius: 50% 50% 20px 20px / 92px 92px 20px 20px;
    background: radial-gradient(120% 80% at 50% 28%, color-mix(in srgb, var(--tint) 12%, #E8F3E5) 0%, color-mix(in srgb, var(--tint) 34%, var(--rp-surface)) 72%);
    border: 1px solid color-mix(in srgb, var(--tint) 40%, var(--rp-line))
}
html[data-theme="dark"] .rp-arch {
    background: radial-gradient(120% 80% at 50% 28%, color-mix(in srgb, var(--tint) 30%, #1B3517) 0%, color-mix(in srgb, var(--tint) 22%, var(--rp-surface)) 72%)
}
.rp-arch::before {
    content: "";
    position: absolute;
    left: 50%;
    top: -10%;
    width: 130%;
    height: 70%;
    transform: translateX(-50%);
    background: radial-gradient(closest-side, rgba(143, 201, 135, .6), transparent);
    opacity: .3;
    transition: opacity .5s
}
.rp-card:hover .rp-arch::before, .rp-niche:focus-visible .rp-arch::before {
    opacity: 1
}
.rp-ledge {
    position: absolute;
    z-index: 1;
    left: 1px;
    right: 1px;
    bottom: 1px;
    height: 28px;
    border-radius: 0 0 19px 19px;
    background: linear-gradient(180deg, #4F8F46, #234A1F);
    box-shadow: inset 0 2px 0 rgba(255, 255, 255, .2)
}
.rp-niche::after {
    content: "";
    position: absolute;
    z-index: 2;
    left: 50%;
    bottom: 22px;
    width: 58%;
    height: 14px;
    transform: translateX(-50%);
    background: radial-gradient(closest-side, rgba(16, 40, 28, .5), transparent);
    transition: transform .45s, opacity .45s;
    pointer-events: none
}
.rp-card:hover .rp-niche::after {
    transform: translateX(-50%) scale(.75);
    opacity: .5
}
.rp-niche .rp-cover {
    position: absolute;
    z-index: 3;
    left: 50%;
    bottom: 28px;
    width: 66%;
    aspect-ratio: 3/4;
    transform: translateX(-50%);
    transform-origin: 50% 100%;
    overflow: hidden;
    border-radius: 3px 7px 7px 3px;
    background: var(--tint);
    box-shadow: 0 14px 18px -12px rgba(16, 40, 28, .7);
    transition: transform .45s cubic-bezier(.2, .8, .2, 1), box-shadow .45s
}
.rp-card:hover .rp-niche .rp-cover {
    transform: perspective(700px) translateX(-50%) translateY(-12px) rotateY(-9deg);
    box-shadow: 10px 22px 24px -14px rgba(16, 40, 28, .65)
}
.rp-fb {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: flex-end;
    padding: 12px 10px;
    color: #fff;
    font: 700 14px/1.15 'Fraunces', Georgia, serif;
    background: linear-gradient(160deg, var(--tint), color-mix(in srgb, var(--tint) 55%, #000))
}
.rp-rib {
    position: absolute;
    z-index: 4;
    top: 0;
    right: 16px;
    width: 22px;
    height: 46px;
    padding-top: 8px;
    display: grid;
    place-items: start center;
    font-style: normal;
    font-size: 12px;
    font-weight: 700;
    color: #fff;
    background: #3F5B4A;
    clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 82%, 0 100%)
}
.rp-meta {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 12px 4px 0
}
.rp-title {
    font-size: 15px;
    font-weight: 700;
    line-height: 1.25;
    min-height: 2.5em;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-decoration: none;
    transition: color .2s
}
.rp-card .rp-title:hover {
    color: var(--rp-link)
}
.rp-by {
    font-size: 12px;
    margin: 4px 0 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis
}
.rp-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: auto;
    padding-top: 12px
}
.rp-free {
    background: #DDE8DD;
    color: #2f5a3c
}
html[data-theme="dark"] .rp-price.rp-free {
    background: rgba(63, 91, 74, .4);
    color: #9dc2aa
}
.rp-modal {
    border: 0;
    padding: 0;
    margin: auto;
    width: min(860px, calc(100% - 24px));
    max-height: calc(100dvh - 24px);
    background: var(--rp-surface);
    color: var(--rp-ink);
    border-radius: 26px;
    box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .65);
    overflow: hidden
}
.rp-modal::backdrop {
    background: rgba(11, 21, 16, .72);
    backdrop-filter: blur(3px)
}
.rp-modal[open] {
    animation: rpPop .28s cubic-bezier(.2, .8, .2, 1)
}
.rp-modal[open]::backdrop {
    animation: rpFade .25s ease-out
}
.rp-niche {
    height: auto;
    padding-bottom: 6px
}
.rp-arch, .rp-ledge {
    display: none
}
.rp-niche::after {
    content: "";
    position: absolute;
    z-index: 0;
    left: 50%;
    bottom: -6px;
    width: 78%;
    height: 26px;
    transform: translateX(-50%);
    background: radial-gradient(closest-side, color-mix(in srgb, var(--tint) 60%, transparent), transparent);
    filter: blur(7px);
    opacity: .75;
    pointer-events: none;
    transition: opacity .4s, transform .4s
}
.rp-card:hover .rp-niche::after {
    transform: translateX(-50%) scale(1.1);
    opacity: 1
}
.rp-niche .rp-cover {
    position: relative;
    z-index: 3;
    left: auto;
    bottom: auto;
    width: 88%;
    margin: 0 auto;
    aspect-ratio: 3/4;
    transform: none;
    transform-origin: 50% 100%;
    border-radius: 3px 8px 8px 3px;
    box-shadow: 0 20px 24px -16px color-mix(in srgb, var(--tint) 75%, #000)
}
.rp-card:hover .rp-niche .rp-cover {
    transform: translateY(-6px);
    box-shadow: 0 30px 30px -18px color-mix(in srgb, var(--tint) 80%, #000)
}
.rp-niche .rp-rib {
    right: 14%
}
.rp-meta {
    padding: 16px 4px 0
}
.rp-price {
    background: none;
    border-radius: 0;
    padding: 0;
    color: var(--rp-gold);
    font-size: 15px
}
html[data-theme="dark"] .rp-price {
    background: none;
    color: #8FC987
}
.rp-price.rp-free {
    background: #DDE8DD;
    color: #2f5a3c;
    border-radius: 999px;
    padding: 3px 11px
}
.rp-card {
    padding: 12px;
    background: var(--rp-card);
    border: 1px solid var(--rp-line);
    border-radius: 14px;
    transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease
}
.rp-card:hover {
    transform: translateY(-2px);
    border-color: color-mix(in srgb, var(--rp-link) 55%, var(--rp-line));
    box-shadow: 0 12px 24px -18px rgba(16, 40, 28, .45)
}
.rp-card .rp-niche {
    height: auto;
    padding: 0
}
.rp-card .rp-niche::after, .rp-card .rp-cover::before {
    display: none
}
.rp-card .rp-niche .rp-cover, .rp-card:hover .rp-niche .rp-cover, .rp-card:hover .rp-cover {
    width: 100%;
    margin: 0;
    aspect-ratio: 3/4;
    transform: none;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .14)
}
.rp-card .rp-niche .rp-rib {
    top: 8px;
    right: 8px;
    width: 22px;
    height: 22px;
    padding: 0;
    place-items: center;
    border-radius: 50%;
    clip-path: none;
    background: #2D5A27;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .3)
}
.rp-card .rp-meta {
    padding: 12px 0 0
}
.rp-card .rp-title {
    font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    line-height: 1.35;
    min-height: 2.7em
}
.rp-card .rp-by {
    font-size: 12px;
    margin: 4px 0 12px;
    color: var(--rp-soft)
}
.rp-card .rp-foot {
    border-radius: 0;
    border-top: 1px solid var(--rp-line);
    padding-top: 10px
}
.rp-card .rp-price {
    font-size: 13px;
    font-weight: 700
}
.rp-card .rp-buy {
    padding: 6px 12px !important;
    border-radius: 8px !important;
    background: transparent !important;
    border: 1px solid var(--rp-line) !important;
    color: var(--rp-ink) !important;
    box-shadow: none !important;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.2
}
.rp-card .rp-buy:hover {
    background: var(--rp-surface2) !important;
    border-color: var(--rp-link) !important
}
.rp-card:hover .rp-buy {
    transform: none
}
#rp-modal.rp-bd {
    width: min(480px, calc(100% - 24px));
    border-radius: 16px;
    border: 1px solid var(--rp-line)
}
#rp-modal.rp-bd[open] {
    display: flex;
    flex-direction: column
}
.rp-bd-h {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-bottom: 1px solid var(--rp-line)
}
.rp-bd-ht {
    font-size: 15px;
    font-weight: 600
}
.rp-bd-x {
    display: grid;
    place-items: center;
    width: 32px;
    height: 32px;
    border: 0;
    border-radius: 8px;
    background: none;
    color: var(--rp-soft);
    cursor: pointer;
    transition: background .2s, color .2s
}
.rp-bd-x:hover {
    background: var(--rp-surface2);
    color: var(--rp-ink)
}
.rp-bd-body {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    padding: 20px
}
.rp-bd-cover {
    position: relative;
    width: 168px;
    aspect-ratio: 3/4;
    margin: 0 auto 20px;
    overflow: hidden;
    border-radius: 4px;
    background: linear-gradient(160deg, #3F7D37, #234A1F);
    box-shadow: 0 0 0 1px rgba(0, 0, 0, .08), 0 8px 18px -10px rgba(0, 0, 0, .4)
}
.rp-bd-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block
}
.rp-bd-cover .fb {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: flex-end;
    padding: 14px 12px;
    color: #fff;
    font: 700 16px/1.2 'Fraunces', Georgia, serif
}
.rp-bd-title {
    margin: 0 0 18px;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.35;
    color: var(--rp-ink)
}
.rp-bd-sec {
    margin-bottom: 20px
}
.rp-bd-sec h3 {
    margin: 0 0 8px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
    color: var(--rp-soft)
}
.rp-bd-sec p {
    margin: 0;
    font-size: 14px;
    line-height: 1.65;
    color: var(--rp-ink);
    white-space: pre-line
}
.rp-bd-row {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    padding: 11px 0;
    border-bottom: 1px solid var(--rp-line);
    font-size: 13px
}
.rp-bd-row dt {
    flex: none;
    color: var(--rp-soft)
}
.rp-bd-row dd {
    margin: 0;
    text-align: right;
    font-weight: 600;
    color: var(--rp-ink)
}
.rp-bd-f {
    padding: 14px 20px 18px;
    border-top: 1px solid var(--rp-line)
}
.rp-bd-price {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 12px;
    font-size: 13px;
    color: var(--rp-soft)
}
.rp-bd-price b {
    font-size: 18px;
    font-weight: 700;
    color: var(--rp-link)
}
.rp-bd-cta {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    border-radius: 10px;
    background: #2D5A27;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: background .2s
}
.rp-bd-cta:hover {
    background: #234A1F
}
.rp-bd a:focus-visible, .rp-bd button:focus-visible {
    outline: 2px solid var(--rp-link);
    outline-offset: 2px
}
</style>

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

<script>
    (function () {
        var dlg = document.getElementById('rp-modal');
        if (!dlg || !dlg.showModal) return; // browser lama: kartu tetap berfungsi sebagai tautan biasa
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
            if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return; // Ctrl/Cmd+klik tetap buka halaman biasa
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
        dlg.addEventListener('click', function (e) { if (e.target === dlg) close(); }); // klik area gelap
        dlg.addEventListener('close', function () {
            document.documentElement.style.overflow = '';
            var a = lastCard && lastCard.querySelector('a'); if (a) a.focus({ preventScroll: true });
        });
    })();
</script>

    <!-- Footer Konsisten (disembunyikan di panel admin) -->
    @unless($isAdminView)
    <footer class="border-t border-wine-900 bg-gradient-to-r from-wine-900 via-ink-900 to-wine-900 mt-16 py-6 text-center text-xs text-wine-200">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row justify-between items-center gap-3">
            <div class="flex items-center gap-2 font-semibold text-wine-50">
                <img src="{{ asset('images/logo-tunas.svg') }}" alt="Logo Ruang Pustaka" class="h-7 w-7 object-contain">
                Ruang Pustaka
            </div>
            <p>&copy; {{ date('Y') }} Ruang Pustaka. Semua hak cipta dilindungi.</p>
        </div>
    </footer>
    @endunless

    @if($isAdminView)
        @include('partials.admin-bottom-nav', ['active' => 'books'])
    @endif
</body>
</html>