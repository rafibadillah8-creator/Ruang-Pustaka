@extends('layouts.rp')

@section('title', 'Buku Saya - Ruang Pustaka')

@push('styles')
<style>
    /* ===== Buku Saya: rak buku dua sisi (terang & gelap) ===== */
    .bs {
        --bs-ink: #1F2937;
        --bs-soft: #5B6670;
        --bs-line: #D5E1DC;
        --bs-chip: #E2ECE9;
        --bs-accent: #2D5A27;
        --bs-link: #2D5A27;
        --bs-card: #FFFFFF;
        --bs-back: #EAF1EE;
        --bs-plank-a: #D3DFD9;
        --bs-plank-b: #B7C9C0;
        --bs-plank-shadow: rgba(16, 40, 28, .35);
    }

    html[data-theme="dark"] .bs {
        --bs-ink: #E6EEEA;
        --bs-soft: #9DB0A8;
        --bs-line: #2A3B34;
        --bs-chip: #1D2B25;
        --bs-accent: #2D5A27;
        --bs-link: #8FC987;
        --bs-card: #16211C;
        --bs-back: #101A16;
        --bs-plank-a: #34483F;
        --bs-plank-b: #22332C;
        --bs-plank-shadow: rgba(0, 0, 0, .65);
    }

    .bs-h1 { font-size: clamp(1.6rem, 3vw, 2rem); font-weight: 700; line-height: 1.15; color: var(--bs-ink); margin: 0 0 4px }
    .bs-sub { font-size: 14px; color: var(--bs-soft); margin: 0 }
    .bs a:focus-visible, .bs button:focus-visible, .bs input:focus-visible { outline: 2px solid var(--bs-link); outline-offset: 2px }

    /* ---- dua sisi: panel tombol | pembatas | rak ---- */
    .bs-stage { display: grid; grid-template-columns: 264px 16px minmax(0, 1fr); margin-top: 24px }
    .bs-panel { background: var(--bs-card); border: 1px solid var(--bs-line); border-right: 0; border-radius: 16px 0 0 16px }
    .bs-panel-in { position: sticky; top: calc(var(--bs-nav, 68px) + 16px); display: flex; flex-direction: column; gap: 14px; padding: 16px 12px }
    .bs-modes { display: flex; gap: 4px; padding: 4px; border-radius: 11px; background: var(--bs-chip) }
    .bs-mode { flex: 1; padding: 7px 10px; border: 0; border-radius: 8px; background: transparent; color: var(--bs-soft); font-family: inherit; font-size: 12.5px; font-weight: 600; line-height: 1.2; cursor: pointer; transition: background .2s, color .2s }
    .bs-mode.is-on { background: var(--bs-card); color: var(--bs-ink); box-shadow: 0 1px 3px rgba(0, 0, 0, .12) }
    
    .bs-find { display: block; width: 100%; padding: 8px 11px; border: 1px solid var(--bs-line); border-radius: 10px; background: var(--bs-card); color: var(--bs-ink); font-family: inherit; font-size: 13px }
    .bs-find[hidden], .bs-none[hidden] { display: none }
    .bs-find::placeholder { color: var(--bs-soft) }
    .bs-none { margin: 0; padding: 6px 11px; font-size: 12.5px; color: var(--bs-soft) }

    .bs-list { display: flex; flex-direction: column; gap: 4px; max-height: calc(100vh - var(--bs-nav, 68px) - 240px); overflow-y: auto; scrollbar-width: thin }
    .bs-btn { display: flex; align-items: center; gap: 10px; width: 100%; padding: 9px 11px; border: 1px solid transparent; border-radius: 10px; background: transparent; color: var(--bs-ink); font-size: 13px; font-weight: 600; text-align: left; cursor: pointer; transition: background .2s, border-color .2s, color .2s }
    .bs-btn[hidden] { display: none }
    .bs-btn span { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap }
    .bs-btn b { font-size: 12px; font-weight: 600; color: var(--bs-soft) }
    .bs-btn:hover { background: var(--bs-chip) }
    .bs-btn.is-on { background: var(--bs-accent); color: #fff }
    .bs-btn.is-on b { color: rgba(255, 255, 255, .8) }
    .bs-spines { width: 16px; height: 16px; flex: none; fill: currentColor; opacity: .75 }

    /* pembatas = sisi kayu rak */
    .bs-div { background: linear-gradient(90deg, var(--bs-plank-b), var(--bs-plank-a) 50%, var(--bs-plank-b)); box-shadow: 0 0 14px -2px var(--bs-plank-shadow); position: relative; z-index: 2 }

    /* ---- sisi kanan: judul + pencarian + rak ---- */
    .bs-right { min-width: 0; border: 1px solid var(--bs-line); border-left: 0; border-radius: 0 16px 16px 0; overflow: hidden; background: var(--bs-back); display: flex; flex-direction: column; }
    
    .bs-now { display: flex; align-items: center; flex-wrap: wrap; justify-content: space-between; gap: 12px; padding: 14px 22px; background: var(--bs-card); border-bottom: 1px solid var(--bs-line) }
    .bs-now-title { display: flex; align-items: baseline; gap: 12px; min-width: 200px; }
    .bs-now h2 { margin: 0; font-size: 1.15rem; font-weight: 700; color: var(--bs-ink) }
    .bs-now span { font-size: 13px; color: var(--bs-soft); white-space: nowrap }

    /* Search Box Buku */
    .bs-search-box { position: relative; flex: 1 1 240px; max-width: 320px; }
    .bs-search-box svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 16px; height: 16px; color: var(--bs-soft); }
    .bs-search-input { width: 100%; padding: 8px 12px 8px 36px; border: 1px solid var(--bs-line); border-radius: 10px; background: var(--bs-back); color: var(--bs-ink); font-size: 13px; font-family: inherit; transition: border-color .2s, box-shadow .2s; }
    .bs-search-input:focus { outline: none; border-color: var(--bs-link); box-shadow: 0 0 0 3px rgba(45, 90, 39, 0.15); background: var(--bs-card); }
    .bs-search-input::placeholder { color: var(--bs-soft) }

    .bs-rack {
        --rowh: 208px;
        --plank: 14px;
        display: flex;
        flex-wrap: wrap;
        align-content: flex-start;
        gap: 0 22px;
        padding: 20px 28px 0;
        flex: 1;
        min-height: calc(var(--rowh) * 2 + 20px);
        max-height: min(calc(var(--rowh) * 3 + 20px), calc(100vh - var(--bs-nav, 68px) - 150px));
        overflow-x: hidden;
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: var(--bs-plank-b) transparent;
        background-image: linear-gradient(to bottom,
            transparent 0,
            transparent calc(var(--rowh) - var(--plank)),
            var(--bs-plank-a) calc(var(--rowh) - var(--plank)),
            var(--bs-plank-b) var(--rowh));
        background-size: 100% var(--rowh);
        background-repeat: repeat-y;
        background-attachment: local;
        background-position: 0 20px
    }

    .bs-book { flex: 0 0 auto; height: var(--rowh); display: flex; align-items: flex-end; padding-bottom: var(--plank); will-change: transform }
    .bs-book[hidden] { display: none }
    .bs-cover { position: relative; display: block; width: calc(var(--ch) * .75); height: var(--ch); overflow: hidden; border-radius: 3px 6px 6px 3px; background: #234A1F; box-shadow: 0 12px 14px -9px rgba(0, 0, 0, .5), 0 0 0 1px rgba(0, 0, 0, .06); transition: transform .3s cubic-bezier(.2, .7, .2, 1), box-shadow .3s }
    .bs-cover::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 8px; z-index: 2; pointer-events: none; background: linear-gradient(90deg, rgba(0, 0, 0, .3), rgba(255, 255, 255, .14)) }
    .bs-cover img { width: 100%; height: 100%; object-fit: cover; display: block }
    .bs-cover:hover, .bs-cover:focus-visible { transform: translateY(-9px); box-shadow: 0 20px 18px -10px rgba(0, 0, 0, .55), 0 0 0 1px rgba(0, 0, 0, .06) }
    .bs-fb { position: absolute; inset: 0; display: flex; align-items: flex-end; padding: 12px 10px; color: #fff; font: 700 14px/1.2 'Fraunces', Georgia, serif; background: linear-gradient(160deg, #3F7D37, #234A1F) }
    .bs-cap { position: absolute; inset: auto 0 0 0; z-index: 3; padding: 30px 9px 9px; color: #fff; background: linear-gradient(transparent, rgba(8, 20, 14, .9)); opacity: 0; transform: translateY(6px); transition: opacity .25s, transform .25s }
    .bs-cap b { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 12px; line-height: 1.25 }
    .bs-cap small { display: block; margin-top: 3px; font-size: 10.5px; opacity: .8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis }
    .bs-cap i { display: block; margin-top: 5px; font-style: normal; font-size: 10.5px; font-weight: 700; color: #A9DBA2 }
    .bs-cover:hover .bs-cap, .bs-cover:focus-visible .bs-cap { opacity: 1; transform: none }

    @media (hover: none) {
        .bs-cap { opacity: 1; transform: none }
    }

    /* ---- kosong ---- */
    .bs-empty { margin-top: 28px; padding: 48px 24px; text-align: center; border: 1px dashed var(--bs-line); border-radius: 14px; background: var(--bs-card) }
    .bs-empty p { margin: 0 0 16px; font-size: 14px; color: var(--bs-soft) }
    .bs-empty a { display: inline-block; padding: 9px 18px; border-radius: 10px; background: var(--bs-accent); color: #fff; font-size: 14px; font-weight: 600; text-decoration: none }
    .bs-empty a:hover { filter: brightness(1.12) }
    .bs-search-empty { width: 100%; margin-top: 20px; text-align: center; padding: 20px; border-radius: 12px; background: var(--bs-card); border: 1px dashed var(--bs-line); color: var(--bs-soft); font-size: 14px; }

    /* ---- layar kecil ---- */
    @media (max-width: 820px) {
        .bs-stage { grid-template-columns: minmax(0, 1fr); grid-template-rows: auto 14px auto }
        .bs-panel { border: 1px solid var(--bs-line); border-bottom: 0; border-radius: 16px 16px 0 0 }
        .bs-panel-in { position: static; padding: 12px }
        .bs-list { flex-direction: row; max-height: none; overflow-x: auto; overflow-y: visible; padding-bottom: 2px; scrollbar-width: none }
        .bs-list::-webkit-scrollbar { display: none }
        .bs-btn { width: auto; flex: 0 0 auto; max-width: 220px }
        .bs-div { background: linear-gradient(180deg, var(--bs-plank-b), var(--bs-plank-a) 50%, var(--bs-plank-b)) }
        .bs-right { border: 1px solid var(--bs-line); border-top: 0; border-radius: 0 0 16px 16px }
        .bs-rack { padding-left: 16px; padding-right: 16px; gap: 0 16px }
    }
</style>
@endpush

@section('content')
<div class="bs max-w-6xl mx-auto px-4 sm:px-6 py-6">
    <h1 class="bs-h1 font-serif">Daftar Buku Saya</h1>
    <p class="bs-sub">
        @if ($books->isEmpty())
            Koleksi e-book yang sudah kamu beli.
        @else
            {{ $books->count() }} e-book yang sudah kamu beli.
        @endif
    </p>

    @if ($books->isEmpty())
        <div class="bs-empty">
            <p>Kamu belum punya buku. Yuk mulai jelajahi koleksi kami!</p>
            <a href="{{ route('books.index') }}">Jelajahi buku</a>
        </div>
    @else
        <div class="bs-stage">
            {{-- SISI KIRI: tombol pengelompokan --}}
            <aside class="bs-panel" aria-label="Filter koleksi">
                <div class="bs-panel-in">
                    <div class="bs-modes" role="group" aria-label="Kelompokkan berdasarkan">
                        <button type="button" class="bs-mode is-on" data-mode="kategori" aria-pressed="true">Kategori</button>
                        <button type="button" class="bs-mode" data-mode="penulis" aria-pressed="false">Penulis</button>
                    </div>
                    <input type="search" class="bs-find" id="bs-find" placeholder="Cari kategori..." autocomplete="off" aria-label="Cari di daftar tombol" hidden>
                    <div class="bs-list" id="bs-list"></div>
                    <p class="bs-none" id="bs-none" hidden>Tidak ada yang cocok.</p>
                </div>
            </aside>

            {{-- PEMBATAS: sisi kayu rak --}}
            <div class="bs-div" aria-hidden="true"></div>

            {{-- SISI KANAN: rak, buku masuk dari kanan --}}
            <section class="bs-right">
                <header class="bs-now" aria-live="polite">
                    <div class="bs-now-title">
                        <h2 class="font-serif" id="bs-now">Semua Buku</h2>
                        <span id="bs-count"></span>
                    </div>
                    {{-- FITUR BARU: Search Box Judul Buku --}}
                    <div class="bs-search-box">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="search" class="bs-search-input" id="bs-search-title" placeholder="Cari judul bukumu..." autocomplete="off">
                    </div>
                </header>

                <div class="bs-rack" id="bs-rack">
                    @foreach ($books as $book)
                        @php
                            $cats = $book->categories->pluck('name')->filter()->unique()->values()->all();
                            if (empty($cats) && is_object($book->category ?? null) && !empty($book->category->name)) {
                                $cats = [$book->category->name];
                            }
                            if (empty($cats)) {
                                $cats = ['Lainnya'];
                            }
                            $ch = [172, 158, 166, 150][$loop->index % 4];
                            $readUrl = route('books.read', [$book->id, 'from' => 'buku-saya']);
                        @endphp
                        {{-- TAMBAHAN: data-title digunakan JS untuk pencarian judul --}}
                        <article class="bs-book" style="--ch: {{ $ch }}px"
                            data-cats="{{ json_encode($cats, JSON_UNESCAPED_UNICODE) }}"
                            data-author="{{ $book->author ?: 'Tanpa Penulis' }}"
                            data-title="{{ strtolower($book->title) }}">
                            
                            <a href="{{ $readUrl }}" class="bs-cover" title="{{ $book->title }}" aria-label="Baca {{ $book->title }}">
                                @if ($book->cover_image && $book->cover_image !== 'default_cover.jpg')
                                    <img src="{{ $book->cover_url }}" alt="Sampul {{ $book->title }}" loading="lazy">
                                @else
                                    <span class="bs-fb">{{ $book->title }}</span>
                                @endif
                                <span class="bs-cap" aria-hidden="true">
                                    <b>{{ $book->title }}</b>
                                    <small>{{ $book->author }}</small>
                                    <i>Baca &rarr;</i>
                                </span>
                            </a>
                        </article>
                    @endforeach
                    
                    {{-- TAMBAHAN: Notifikasi jika pencarian kosong --}}
                    <div id="bs-search-empty" class="bs-search-empty" style="display: none;">
                        Buku dengan judul tersebut tidak ditemukan di koleksi ini.
                    </div>
                </div>
            </section>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    (function () {
        // tinggi navbar dipakai untuk posisi panel yang menempel
        var nav = document.getElementById('bs-nav');
        function setNavH() {
            if (nav) document.documentElement.style.setProperty('--bs-nav', nav.offsetHeight + 'px');
        }
        setNavH();
        addEventListener('resize', setNavH);

        var rack = document.getElementById('bs-rack');
        var listEl = document.getElementById('bs-list');
        if (!rack || !listEl) return;

        var books = [].slice.call(rack.querySelectorAll('.bs-book'));
        books.forEach(function (b) {
            try { b._cats = JSON.parse(b.dataset.cats); } catch (e) { b._cats = ['Lainnya']; }
            b._author = b.dataset.author;
            b._title = b.dataset.title; // Mengambil string lowercase dari atribut
        });

        var findEl = document.getElementById('bs-find'); // Search sidebar
        var titleSearchEl = document.getElementById('bs-search-title'); // Search rak buku (BARU)
        var noneEl = document.getElementById('bs-none');
        var searchEmptyEl = document.getElementById('bs-search-empty');
        var FIND_MIN = 8;
        var nowEl = document.getElementById('bs-now');
        var countEl = document.getElementById('bs-count');
        var modeBtns = [].slice.call(document.querySelectorAll('.bs-mode'));
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var mode = 'kategori', active = '*', token = 0;
        var currentSearchTitle = ''; // State pencarian judul
        var SPINES = '<svg class="bs-spines" viewBox="0 0 16 16" aria-hidden="true"><rect x="1" y="4" width="3.5" height="11" rx=".8"/><rect x="6.2" y="1" width="3.5" height="14" rx=".8"/><rect x="11.5" y="5" width="3.5" height="10" rx=".8"/></svg>';

        function keysOf(b) { return mode === 'kategori' ? b._cats : [b._author]; }
        function isLast(n) { return n === 'Lainnya' || n === 'Tanpa Penulis'; }

        function buildButtons() {
            var counts = {};
            books.forEach(function (b) {
                keysOf(b).forEach(function (k) { counts[k] = (counts[k] || 0) + 1; });
            });
            var names = Object.keys(counts).sort(function (a, c) {
                if (isLast(a) !== isLast(c)) return isLast(a) ? 1 : -1;
                return a.localeCompare(c, 'id');
            });
            listEl.innerHTML = '';
            function add(key, label, n) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'bs-btn';
                btn.dataset.key = key;
                btn.title = label;
                btn.innerHTML = SPINES + '<span></span><b></b>';
                btn.querySelector('span').textContent = label;
                btn.querySelector('b').textContent = n;
                listEl.appendChild(btn);
            }
            add('*', 'Semua Buku', books.length);
            names.forEach(function (n) { add(n, n, counts[n]); });

            findEl.value = '';
            findEl.placeholder = mode === 'kategori' ? 'Cari kategori...' : 'Cari penulis...';
            findEl.hidden = names.length <= FIND_MIN;
            noneEl.hidden = true;
        }

        function filterButtons() {
            var q = findEl.value.trim().toLowerCase();
            var shown = 0;
            [].forEach.call(listEl.querySelectorAll('.bs-btn'), function (btn) {
                var keep = btn.dataset.key === '*' || btn.dataset.key.toLowerCase().indexOf(q) > -1;
                btn.hidden = !keep;
                if (keep && btn.dataset.key !== '*') shown++;
            });
            noneEl.hidden = !(q && !shown);
        }

        function mark() {
            [].forEach.call(listEl.querySelectorAll('.bs-btn'), function (btn) {
                var on = btn.dataset.key === active;
                btn.classList.toggle('is-on', on);
                btn.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
        }

        function show(key) {
            active = key;
            var run = ++token;
            
            // LOGIKA BARU: Filter berdasarkan kategori/penulis (Sidebar) DAN pencarian judul buku (Top Bar)
            var match = books.filter(function (b) { 
                var matchKey = key === '*' || keysOf(b).indexOf(key) > -1;
                var matchTitle = currentSearchTitle === '' || b._title.indexOf(currentSearchTitle) > -1;
                return matchKey && matchTitle;
            });

            nowEl.textContent = key === '*' ? 'Semua Buku' : key;
            countEl.textContent = match.length + ' buku' + (key === '*' ? '' : ' \u00b7 ' + (mode === 'kategori' ? 'kategori' : 'penulis'));
            mark();

            function enter() {
                if (run !== token) return;
                books.forEach(function (b) { b.hidden = match.indexOf(b) < 0; });
                rack.scrollTop = 0; 
                
                // Tampilkan pesan kosong jika tidak ada buku yang cocok dengan pencarian
                searchEmptyEl.style.display = match.length === 0 ? 'block' : 'none';

                if (reduce) return;
                var rackRight = rack.getBoundingClientRect().right;
                match.forEach(function (b, i) {
                    var dist = rackRight - b.getBoundingClientRect().left + 8;
                    b.animate(
                        [
                            { transform: 'translateX(' + dist + 'px) rotate(5deg)', opacity: 0 },
                            { transform: 'none', opacity: 1 }
                        ],
                        { duration: 600, delay: Math.min(i * 60, 720), easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' }
                    );
                });
            }

            var leaving = books.filter(function (b) { return !b.hidden; });
            if (reduce || !leaving.length || !leaving[0].animate) { enter(); return; }
            var outs = leaving.map(function (b) {
                return b.animate(
                    [{ transform: 'none', opacity: 1 }, { transform: 'translateX(36px)', opacity: 0 }],
                    { duration: 170, easing: 'ease-in', fill: 'forwards' }
                );
            });
            Promise.all(outs.map(function (a) { return a.finished; })).then(function () {
                outs.forEach(function (a) { a.cancel(); });
                enter();
            }).catch(function () { });
        }

        // Listener untuk Sidebar Filter
        findEl.addEventListener('input', filterButtons);
        
        // Listener untuk Pencarian Judul Buku
        titleSearchEl.addEventListener('input', function(e) {
            currentSearchTitle = e.target.value.trim().toLowerCase();
            show(active); // Render ulang dengan kombinasi filter yang aktif
        });

        listEl.addEventListener('click', function (e) {
            var btn = e.target.closest('.bs-btn');
            if (btn && btn.dataset.key !== active) show(btn.dataset.key);
        });

        modeBtns.forEach(function (m) {
            m.addEventListener('click', function () {
                if (m.dataset.mode === mode) return;
                mode = m.dataset.mode;
                modeBtns.forEach(function (x) {
                    var on = x === m;
                    x.classList.toggle('is-on', on);
                    x.setAttribute('aria-pressed', on ? 'true' : 'false');
                });
                buildButtons();
                show('*'); // Reset filter tab ke Semua Buku saat ganti mode
            });
        });

        buildButtons();
        show('*');
    })();
</script>
@endpush