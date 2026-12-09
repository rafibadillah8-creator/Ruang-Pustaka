<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baca Aman: {{ $book->title ?? 'E-Book' }} - Ruang Pustaka</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Palet warna disamakan dengan tema situs (wine / gold / ink / parchment) -->
    <style type="text/tailwindcss">
        @theme {
            --color-parchment: #F4F7F6;

            --color-ink-900: #1F2937;
            --color-ink-800: #374151;

            --color-wine-50:  #F1F7F4;
            --color-wine-100: #E2ECE9;
            --color-wine-200: #C9DDC4;
            --color-wine-300: #9CC495;
            --color-wine-400: #6FA566;
            --color-wine-500: #4A8340;
            --color-wine-600: #3A6E33;
            --color-wine-700: #2D5A27;
            --color-wine-800: #234A1F;
            --color-wine-900: #183615;

            --color-gold-50:  #F1F8EF;
            --color-gold-100: #E0EFDC;
            --color-gold-200: #C6E2C0;
            --color-gold-300: #A9D6A1;
            --color-gold-400: #8FC987;
            --color-gold-500: #4F8F46;
            --color-gold-600: #2D5A27;
        }
    </style>

    <!-- Library PDF.js untuk merender halaman PDF ke Canvas -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        .secure-overlay {
            position: absolute;
            inset: 0;
            z-index: 20;
            background: transparent;
        }
        .watermark {
            position: absolute;
            inset: 0;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: rgba(46, 15, 27, 0.05);
            transform: rotate(-25deg);
            z-index: 10;
        }

        /* Header: tombol tema + foto profil (sama dengan halaman lain) */
        .rp-theme { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; color: #A9D6A1; border: 1px solid rgba(143, 201, 135, .35); background: transparent; cursor: pointer; transition: background .2s, transform .2s }
        .rp-theme:hover { background: rgba(143, 201, 135, .15); transform: rotate(12deg) }
        .rp-theme .i-sun { display: none }
        html[data-theme="dark"] .rp-theme .i-sun { display: block }
        html[data-theme="dark"] .rp-theme .i-moon { display: none }
        .rp-av { width: 32px; height: 32px; flex: none; border-radius: 50%; object-fit: cover; border: 2px solid rgba(169, 214, 161, .55); display: grid; place-items: center; background: #2D5A27; color: #fff; font: 700 13px 'Fraunces', Georgia, serif }

        /* Pemilih mode baca */
        .mode-btn { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; border-radius: 12px; font-size: 12px; font-weight: 700; color: #234A1F; cursor: pointer; transition: background-color .2s, color .2s; }
        .mode-btn:hover { background: #E2ECE9; }
        .mode-btn.is-active { background: #2D5A27; color: #fff; }
        .scroll-page canvas { display: block; width: 100%; height: auto; }
    </style>
    {{-- Tema bersama Ruang Baca Malam (terang/gelap) --}}
    @include('partials.rp-skin')
</head>

<body class="bg-parchment text-ink-900 min-h-screen pb-16 antialiased" oncontextmenu="return false;">

    <!-- Navbar Konsisten (sama dengan halaman katalog/detail buku) -->
    <nav class="border-b border-wine-900 bg-gradient-to-r from-wine-900 via-ink-900 to-wine-900 px-4 sm:px-8 py-3.5 flex justify-between items-center gap-4 sticky top-0 z-50 shadow-md">
        <a href="{{ url('/') }}" class="text-lg sm:text-xl font-bold text-gold-400 hover:text-gold-300 flex items-center gap-2.5 transition shrink-0">
            <img src="{{ asset('images/logo-tunas.svg') }}" alt="Logo Ruang Pustaka" class="h-10 w-10 object-contain">
            <span class="font-serif">Ruang Pustaka</span>
        </a>

        <form action="{{ route('books.index') }}" method="GET" role="search" class="hidden md:block flex-1 max-w-md">
            <label for="nav-search" class="sr-only">Cari buku</label>
            <input id="nav-search" type="text" name="search" placeholder="Cari judul, penulis, atau kategori..."
                class="w-full bg-white text-ink-900 border border-transparent rounded-full px-4 py-2 text-xs placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-gold-400">
        </form>

        <div class="flex items-center gap-2 sm:gap-3">
            <button type="button" id="rp-theme" class="rp-theme" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
                <svg class="i-moon w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
                <svg class="i-sun w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4"/></svg>
            </button>

            @auth
            <div class="relative flex items-center pl-2 border-l border-wine-800/50" id="acct">
                <button type="button" id="acct-btn" aria-haspopup="menu" aria-expanded="false" aria-label="Menu akun"
                    class="flex items-center gap-2 text-xs sm:text-sm font-medium text-wine-100 hover:text-gold-400 px-3 py-2 rounded-xl hover:bg-wine-800/60 transition-colors cursor-pointer">
                    @php $navFoto = Auth::user()->foto_url; @endphp
                    @if ($navFoto)
                        <img src="{{ $navFoto }}" alt="Foto profil {{ Auth::user()->name }}" class="rp-av" width="32" height="32">
                    @else
                        <span class="rp-av" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                    @endif
                    <span class="hidden sm:inline">Helo, <b class="text-gold-400">{{ Auth::user()->name }}</b></span>
                    <svg id="acct-caret" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div id="acct-menu" role="menu" aria-label="Menu akun" class="hidden absolute right-0 top-full mt-2 w-56 bg-ink-900 border border-wine-800 rounded-2xl shadow-2xl py-2 z-50">
                    <a role="menuitem" href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-wine-100 hover:text-gold-400 hover:bg-wine-800/60 transition-colors">
                        <svg class="w-4 h-4 shrink-0 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Profil
                    </a>
                    @if (!Auth::user()->isAdmin())
                    <a role="menuitem" href="{{ route('books.myBooks') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-wine-100 hover:text-gold-400 hover:bg-wine-800/60 transition-colors">
                        <svg class="w-4 h-4 shrink-0 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Daftar Buku Saya
                    </a>
                    <a role="menuitem" href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-wine-100 hover:text-gold-400 hover:bg-wine-800/60 transition-colors">
                        <svg class="w-4 h-4 shrink-0 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        Wishlist
                    </a>
                    @endif
                    <hr class="border-wine-800/80 my-1.5">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button role="menuitem" type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-red-300 hover:text-red-100 hover:bg-red-900/40 transition-colors cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
            @endauth
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-4xl mx-auto px-6 pt-8 space-y-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            @php
                // Datang dari halaman Buku Saya? Maka tombol kembali menuju ke sana, bukan ke detail buku.
                $fromMyBooks = request()->query('from') === 'buku-saya';
                $backUrl = $fromMyBooks ? url('/my-books') : route('books.show', $book->url_key ?? $book->id);
                $backLabel = $fromMyBooks ? 'Kembali ke Buku Saya' : 'Kembali ke Detail Buku';
            @endphp
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-2 text-xs font-semibold text-wine-700 hover:text-wine-900 transition bg-white border border-wine-200 px-4 py-2.5 rounded-2xl shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                {{ $backLabel }}
            </a>

            <div class="bg-gold-50 border border-gold-300 text-wine-800 px-4 py-2 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-gold-500 animate-pulse"></span>
                RuangPustaka - Copyright Protected 2026
            </div>
        </div>

        <!-- Kartu E-Reader -->
        <div class="bg-white border border-wine-100 rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-wine-100 pb-4 gap-4">
                <div>
                    <h1 class="text-lg md:text-xl font-bold text-ink-900 font-serif">{{ $book->title }}</h1>
                    <p class="text-xs text-wine-500">Penulis: {{ $book->author ?? 'Tidak Diketahui' }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <!-- Pemilih Mode Baca -->
                    <div class="inline-flex items-center gap-1 bg-wine-50 border border-wine-200 rounded-2xl p-1" role="group" aria-label="Mode baca">
                        <button type="button" class="mode-btn" data-mode="page" onclick="setMode('page')" aria-pressed="false" title="Baca satu halaman dalam satu waktu">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h8l4 4v14H7V3zm8 0v4h4"/></svg>
                            Per halaman
                        </button>
                        <button type="button" class="mode-btn" data-mode="scroll" onclick="setMode('scroll')" aria-pressed="false" title="Gulir ke bawah, halaman tersusun berurutan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-4-4m4 4l4-4M12 4L8 8m4-4l4 4"/></svg>
                            Scroll
                        </button>
                    </div>

                    <!-- Tombol Bookmark -->
                    <button id="bookmark-btn" onclick="toggleBookmark()" class="flex items-center gap-2 bg-gold-50 hover:bg-gold-100 border border-gold-300 text-wine-800 text-xs font-bold px-4 py-2 rounded-2xl transition cursor-pointer shadow-xs">
                        <svg id="bookmark-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                        </svg>
                        <span id="bookmark-text">Tandai Halaman Ini</span>
                    </button>
                </div>
            </div>

            <!-- Mode 1: Per halaman (satu canvas) -->
            <div id="canvas-container" class="w-full bg-white border border-wine-100 rounded-2xl overflow-hidden flex flex-col items-center justify-center relative shadow-sm min-h-[500px]">
                <div class="watermark">{{ Auth::user()->name ?? 'Ruang Pustaka' }} - Protected Document</div>
                <!--
                  UBAH TEKS DI SINI: Pesan ketika user mencoba melakukan klik kanan/salin
                -->
                <div class="secure-overlay" onclick="showToast('Konten ini dilindungi hak cipta.', 'warning');"></div>
                <canvas id="pdf-canvas" class="w-full h-auto block object-contain"></canvas>
                <div id="loading-text" class="text-xs font-semibold text-wine-400 py-10">Memuat berkas PDF...</div>
            </div>

            <!-- Mode 2: Scroll (semua halaman tersusun, dimuat bertahap) -->
            <div id="scroll-container" class="relative w-full bg-wine-50 border border-wine-100 rounded-2xl p-3 sm:p-4" style="display:none">
                <div class="secure-overlay" onclick="showToast('Konten ini dilindungi hak cipta.', 'warning');"></div>
                <div id="scroll-pages" class="flex flex-col gap-4"></div>
            </div>

            <!-- Navigasi Bawah: Tombol Pop-up Pilih Halaman & Tombol Slide -->
            <div id="nav-bar" class="flex flex-col sm:flex-row justify-between items-center pt-2 gap-4 relative">

                <!-- Tombol Trigger Pop-up Pilih Halaman -->
                <div class="relative">
                    <button onclick="togglePageModal()" class="flex items-center gap-2 bg-wine-50 hover:bg-wine-100 border border-wine-200 text-wine-800 text-xs font-bold px-4 py-2.5 rounded-2xl transition cursor-pointer shadow-xs">
                        <svg class="w-4 h-4 text-gold-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                        <span>Pilih Halaman (<span id="current-page-label">1</span>)</span>
                    </button>

                    <!-- Pop-up Modal Daftar Halaman -->
                    <div id="page-modal" class="hidden absolute left-0 bottom-12 w-64 bg-white border border-wine-200 rounded-2xl shadow-xl z-30 p-3 flex flex-col">
                        <div class="flex justify-between items-center pb-2 mb-2 border-b border-wine-100 px-1">
                            <span class="text-xs font-bold text-ink-900">Daftar Halaman</span>
                        </div>
                        <div id="page-list-container" class="max-h-56 overflow-y-auto space-y-1 pr-1">
                            <!-- Daftar halaman di-generate otomatis via JS -->
                        </div>
                    </div>
                </div>

                <!-- Tombol Navigasi Sebelumnya & Selanjutnya -->
                <div class="flex items-center gap-3 bg-wine-50 border border-wine-200 px-4 py-2.5 rounded-2xl shadow-xs">
                    <button id="prev-page" class="bg-white border border-wine-200 hover:bg-wine-100 text-wine-800 text-xs font-bold px-3.5 py-2 rounded-xl transition cursor-pointer shadow-xs">
                        ‹ Sebelumnya
                    </button>
                    <span class="text-xs font-bold text-wine-800 whitespace-nowrap px-2">
                        Hal <span id="page-num">1</span> dari <span id="page-count">-</span>
                    </span>
                    <button id="next-page" class="bg-white border border-wine-200 hover:bg-wine-100 text-wine-800 text-xs font-bold px-3.5 py-2 rounded-xl transition cursor-pointer shadow-xs">
                        Selanjutnya ›
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Custom Toast Notification Container (Tempat munculnya pop-up notifikasi baru) -->
    <div id="toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <!-- Skrip Pembaca PDF.js: mode per halaman + mode scroll, modal pop-up & bookmark -->
    <script>
        @php
            $rawPdf = $book->file_pdf ?? $book->file_path ?? '';
            if ($rawPdf === 'db') {
                // PDF disimpan di database (tabel book_files), disajikan lewat route books.pdf
                $pdfRelUrl = route('books.pdf', $book->id, false);
            } elseif (preg_match('#^https?://#i', (string) $rawPdf)) {
                // Link luar
                $pdfRelUrl = $rawPdf;
            } else {
                // File lama di storage/app/public
                $pdfRelUrl = !empty($rawPdf) ? '/storage/' . ltrim($rawPdf, '/') : '';
            }
        @endphp

        const pdfUrl = "{{ $pdfRelUrl }}";
        const bookId = "{{ $book->id }}";
        const userName = @json(Auth::user()->name ?? 'Ruang Pustaka');

        let pdfDoc = null,
            pageNum = 1,
            pageRendering = false,
            pageNumPending = null,
            canvas = document.getElementById('pdf-canvas'),
            loadingText = document.getElementById('loading-text');

        // ---- Mode baca: 'page' (per halaman) atau 'scroll' ----
        const MODE_KEY = 'ruang_pustaka_read_mode';
        let readMode = 'page';
        try { readMode = localStorage.getItem(MODE_KEY) === 'scroll' ? 'scroll' : 'page'; } catch (e) { }

        let scrollBuilt = false, scrollObserver = null, scrollPagesEls = [];

        const bookmarkKey = 'ruang_pustaka_bookmark_' + bookId;
        let savedBookmark = localStorage.getItem(bookmarkKey);
        if (savedBookmark) {
            pageNum = parseInt(savedBookmark);
        }

        // Fungsi Custom Toast Notification (Pengganti alert bawaan browser)
        function showToast(message, type = 'info') {
            let container = document.getElementById('toast-container');
            let toast = document.createElement('div');

            let bgClass = 'bg-wine-900 text-white';
            let iconSvg = '<svg class="w-4 h-4 text-gold-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';

            if (type === 'success') {
                bgClass = 'bg-emerald-600 text-white';
                iconSvg = '<svg class="w-4 h-4 text-emerald-100 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
            } else if (type === 'warning') {
                bgClass = 'bg-gold-400 text-ink-900';
                iconSvg = '<svg class="w-4 h-4 text-ink-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
            }

            toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-2xl shadow-xl text-xs font-semibold transition-all transform translate-y-2 opacity-0 duration-300 ${bgClass}`;
            toast.innerHTML = `${iconSvg} <span>${message}</span>`;

            container.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            }, 10);

            setTimeout(() => {
                toast.classList.add('translate-y-2', 'opacity-0');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 3000);
        }

        // Menggambar satu halaman ke canvas (tajam di layar retina, maks 2x)
        function drawPage(page, canvasEl, cssWidth) {
            const base = page.getViewport({ scale: 1.0 });
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const viewport = page.getViewport({ scale: (cssWidth / base.width) * dpr });
            canvasEl.width = Math.floor(viewport.width);
            canvasEl.height = Math.floor(viewport.height);
            return page.render({ canvasContext: canvasEl.getContext('2d'), viewport: viewport }).promise;
        }

        // Perbarui semua penanda halaman aktif (angka, label, bookmark, daftar)
        function updateIndicators(num) {
            document.getElementById('page-num').textContent = num;
            document.getElementById('current-page-label').textContent = num;
            updateBookmarkButtonState(num);
            highlightActivePageInModal(num);
        }

        // ---------- Mode per halaman ----------
        function renderPage(num) {
            pageRendering = true;
            pdfDoc.getPage(num).then(function (page) {
                const containerWidth = canvas.parentElement.clientWidth || 800;
                drawPage(page, canvas, containerWidth).then(function () {
                    pageRendering = false;
                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
            });
            updateIndicators(num);
        }

        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        // ---------- Mode scroll ----------
        function renderScrollPage(el) {
            if (el._done || el._busy) return;
            el._busy = true;
            const n = parseInt(el.dataset.page);
            pdfDoc.getPage(n).then(function (page) {
                const v = page.getViewport({ scale: 1.0 });
                el.style.aspectRatio = v.width / v.height;
                return drawPage(page, el.querySelector('canvas'), el.clientWidth || 800);
            }).then(function () {
                el._done = true;
                el._busy = false;
            }).catch(function () {
                el._busy = false;
            });
        }

        function buildScroll() {
            if (scrollBuilt) return Promise.resolve();
            scrollBuilt = true;
            return pdfDoc.getPage(1).then(function (p1) {
                const v = p1.getViewport({ scale: 1.0 });
                const ratio = v.width / v.height;
                const wrap = document.getElementById('scroll-pages');
                wrap.innerHTML = '';
                scrollPagesEls = [];

                scrollObserver = new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) { if (en.isIntersecting) renderScrollPage(en.target); });
                }, { rootMargin: '900px 0px' });

                for (let i = 1; i <= pdfDoc.numPages; i++) {
                    const d = document.createElement('div');
                    d.className = 'scroll-page relative w-full bg-white border border-wine-100 rounded-xl shadow-sm overflow-hidden';
                    d.dataset.page = i;
                    d.style.aspectRatio = ratio;
                    d.style.scrollMarginTop = '88px';

                    const wm = document.createElement('div');
                    wm.className = 'watermark';
                    wm.textContent = userName + ' - Protected Document';
                    const no = document.createElement('span');
                    no.className = 'absolute top-2 right-3 text-[10px] font-bold text-wine-400 z-10';
                    no.textContent = i;
                    const cv = document.createElement('canvas');

                    d.appendChild(wm); d.appendChild(no); d.appendChild(cv);
                    wrap.appendChild(d);
                    scrollPagesEls.push(d);
                    scrollObserver.observe(d);
                }
            });
        }

        let scrollTicking = false;
        function trackScrollPage() {
            if (readMode !== 'scroll' || scrollTicking || !scrollPagesEls.length) return;
            scrollTicking = true;
            requestAnimationFrame(function () {
                scrollTicking = false;
                const y = window.innerHeight * 0.35;
                let cur = pageNum;
                for (const el of scrollPagesEls) {
                    const r = el.getBoundingClientRect();
                    if (r.top <= y && r.bottom > y) { cur = parseInt(el.dataset.page); break; }
                }
                if (cur !== pageNum) {
                    pageNum = cur;
                    updateIndicators(cur);
                }
            });
        }
        window.addEventListener('scroll', trackScrollPage, { passive: true });

        function scrollToPage(n, smooth) {
            const el = scrollPagesEls[n - 1];
            if (!el) return;
            pageNum = n;
            updateIndicators(n);
            el.scrollIntoView({ behavior: smooth ? 'smooth' : 'auto', block: 'start' });
        }

        // ---------- Ganti mode ----------
        function setMode(mode, initial) {
            readMode = mode === 'scroll' ? 'scroll' : 'page';
            try { localStorage.setItem(MODE_KEY, readMode); } catch (e) { }

            document.querySelectorAll('[data-mode]').forEach(function (b) {
                const on = b.dataset.mode === readMode;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });

            const pageBox = document.getElementById('canvas-container');
            const scrollBox = document.getElementById('scroll-container');
            const bar = document.getElementById('nav-bar');
            const stickyCls = ['sticky', 'bottom-3', 'z-30', 'bg-white/95', 'backdrop-blur', 'p-2', 'rounded-2xl', 'border', 'border-wine-100', 'shadow-lg'];

            if (readMode === 'scroll') {
                pageBox.style.display = 'none';
                scrollBox.style.display = '';
                bar.classList.remove('relative');
                bar.classList.add(...stickyCls);
                if (pdfDoc) {
                    buildScroll().then(function () {
                        if (!initial || pageNum > 1) scrollToPage(pageNum, false);
                        else updateIndicators(pageNum);
                    });
                }
            } else {
                scrollBox.style.display = 'none';
                pageBox.style.display = '';
                bar.classList.remove(...stickyCls);
                bar.classList.add('relative');
                if (pdfDoc) {
                    queueRenderPage(pageNum);
                    if (!initial) window.scrollTo({ top: 0, behavior: 'auto' });
                }
            }
        }

        // Pindah halaman (sesuai mode aktif)
        function goTo(n) {
            if (!pdfDoc) return;
            n = Math.max(1, Math.min(pdfDoc.numPages, n));
            if (readMode === 'scroll') {
                scrollToPage(n, true);
            } else {
                pageNum = n;
                queueRenderPage(n);
            }
        }

        function onPrevPage() {
            if (pageNum <= 1) return;
            goTo(pageNum - 1);
        }

        function onNextPage() {
            if (pageNum >= pdfDoc.numPages) return;
            goTo(pageNum + 1);
        }

        function jumpToPage(targetPage) {
            let p = parseInt(targetPage);
            if (p >= 1 && p <= pdfDoc.numPages) {
                goTo(p);
                togglePageModal();
            }
        }

        // Kontrol Tampilan Modal Pop-up
        function togglePageModal() {
            let modal = document.getElementById('page-modal');
            modal.classList.toggle('hidden');
            if (!modal.classList.contains('hidden')) {
                buildPageList();
                let activeItem = document.getElementById('modal-page-item-' + pageNum);
                if (activeItem) {
                    activeItem.scrollIntoView({ block: 'nearest' });
                }
            }
        }

        window.addEventListener('click', function (e) {
            let modal = document.getElementById('page-modal');
            let triggerBtn = modal.previousElementSibling;
            if (!modal.contains(e.target) && !triggerBtn.contains(e.target) && !modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
            }
        });

        function buildPageList() {
            if (!pdfDoc) return;
            let container = document.getElementById('page-list-container');
            container.innerHTML = '';
            let currentBookmark = localStorage.getItem(bookmarkKey);

            for (let i = 1; i <= pdfDoc.numPages; i++) {
                let isBookmarked = (currentBookmark == i);
                let btn = document.createElement('button');
                btn.type = 'button';
                btn.id = 'modal-page-item-' + i;
                btn.className = `w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition cursor-pointer ${i === pageNum ? 'bg-wine-700 text-white' : 'hover:bg-wine-50 text-wine-800'}`;

                let labelSpan = document.createElement('span');
                labelSpan.textContent = 'Halaman ' + i;
                btn.appendChild(labelSpan);

                if (isBookmarked) {
                    let badge = document.createElement('span');
                    badge.className = `text-[10px] px-2 py-0.5 rounded-md font-bold ${i === pageNum ? 'bg-gold-400 text-ink-900' : 'bg-gold-100 text-gold-600'}`;
                    badge.textContent = 'Bookmark';
                    btn.appendChild(badge);
                }

                btn.onclick = function () {
                    jumpToPage(i);
                };
                container.appendChild(btn);
            }
        }

        function highlightActivePageInModal(num) {
            if (!pdfDoc) return;
            let container = document.getElementById('page-list-container');
            if (container.children.length > 0) {
                for (let i = 1; i <= pdfDoc.numPages; i++) {
                    let item = document.getElementById('modal-page-item-' + i);
                    if (item) {
                        if (i === num) {
                            item.className = "w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition cursor-pointer bg-wine-700 text-white";
                            let badge = item.querySelector('span:nth-child(2)');
                            if (badge) badge.className = "text-[10px] px-2 py-0.5 rounded-md font-bold bg-gold-400 text-ink-900";
                        } else {
                            item.className = "w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition cursor-pointer hover:bg-wine-50 text-wine-800";
                            let badge = item.querySelector('span:nth-child(2)');
                            if (badge) badge.className = "text-[10px] px-2 py-0.5 rounded-md font-bold bg-gold-100 text-gold-600";
                        }
                    }
                }
            }
        }

        // Fungsi Bookmark (Menggunakan Custom Toast Notification)
        function toggleBookmark() {
            let currentBookmark = localStorage.getItem(bookmarkKey);
            if (currentBookmark == pageNum) {
                localStorage.removeItem(bookmarkKey);
                // UBAH TEKS DI SINI: Pesan saat bookmark dihapus
                showToast('Bookmark dihapus dari halaman ' + pageNum, 'warning');
            } else {
                localStorage.setItem(bookmarkKey, pageNum);
                // UBAH TEKS DI SINI: Pesan saat bookmark berhasil ditambahkan
                showToast('Berhasil menandai halaman ' + pageNum, 'success');
            }
            updateBookmarkButtonState(pageNum);
            buildPageList();
        }

        function updateBookmarkButtonState(num) {
            let currentBookmark = localStorage.getItem(bookmarkKey);
            let btnText = document.getElementById('bookmark-text');
            let icon = document.getElementById('bookmark-icon');

            if (currentBookmark == num) {
                btnText.textContent = 'Halaman Ditandai (Bookmarked)';
                icon.setAttribute('fill', 'currentColor');
            } else {
                btnText.textContent = 'Tandai Halaman Ini';
                icon.setAttribute('fill', 'none');
            }
        }

        // Pesan error/kosong harus terlihat di mode apa pun
        function showMessageBox() {
            document.getElementById('scroll-container').style.display = 'none';
            document.getElementById('canvas-container').style.display = '';
        }

        // Terapkan tampilan mode tersimpan lebih dulu (tanpa PDF, hanya tombol aktif)
        setMode(readMode, true);

        if (pdfUrl) {
            pdfjsLib.getDocument(pdfUrl).promise.then(function (pdfDoc_) {
                pdfDoc = pdfDoc_;
                if (loadingText) loadingText.style.display = 'none';
                document.getElementById('page-count').textContent = pdfDoc.numPages;

                if (pageNum < 1 || pageNum > pdfDoc.numPages) pageNum = 1;
                buildPageList();
                setMode(readMode, true);
            }).catch(function (error) {
                console.error('Gagal memuat PDF:', error);
                showMessageBox();
                if (loadingText) {
                    loadingText.textContent = 'Gagal memuat berkas PDF. Pastikan file tersedia dan kamu sudah login.';
                    loadingText.className = 'text-xs font-semibold text-red-500 py-10';
                }
            });
        } else {
            showMessageBox();
            if (loadingText) {
                loadingText.textContent = 'File PDF tidak ditemukan untuk buku ini.';
                loadingText.className = 'text-xs font-semibold text-gold-600 py-10';
            }
        }

        document.getElementById('prev-page').addEventListener('click', onPrevPage);
        document.getElementById('next-page').addEventListener('click', onNextPage);

        // Render ulang halaman saat ukuran jendela berubah (mode per halaman)
        let resizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                if (pdfDoc && readMode === 'page') queueRenderPage(pageNum);
            }, 250);
        });

        // Dropdown akun (tanpa Alpine)
        (function () {
            const btn = document.getElementById('acct-btn');
            const menu = document.getElementById('acct-menu');
            const caret = document.getElementById('acct-caret');
            if (!btn || !menu) return;
            function setOpen(o) {
                menu.classList.toggle('hidden', !o);
                btn.setAttribute('aria-expanded', o ? 'true' : 'false');
                if (caret) caret.style.transform = o ? 'rotate(180deg)' : '';
            }
            btn.addEventListener('click', function (e) { e.stopPropagation(); setOpen(menu.classList.contains('hidden')); });
            document.addEventListener('click', function (e) { if (!menu.contains(e.target)) setOpen(false); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
        })();

        // Shortcut Keyboard & Navigasi Panah
        document.addEventListener('keydown', function (e) {
            if (
                e.keyCode == 123 ||
                (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74)) ||
                (e.ctrlKey && e.keyCode == 85) ||
                (e.ctrlKey && e.keyCode == 83) ||
                (e.ctrlKey && e.keyCode == 80) ||
                (e.ctrlKey && e.keyCode == 67) ||
                e.keyCode == 44
            ) {
                e.preventDefault();
                // UBAH TEKS DI SINI: Pesan ketika shortcut terdeteksi
                showToast('Aksi ini dinonaktifkan demi keamanan hak cipta.', 'warning');
                return false;
            }

            if (!pdfDoc) return;
            if (e.target && /^(INPUT|TEXTAREA)$/.test(e.target.tagName)) return;
            if (e.key === 'ArrowLeft') {
                onPrevPage();
            } else if (e.key === 'ArrowRight') {
                onNextPage();
            }
        });
    </script>
</body>

</html>