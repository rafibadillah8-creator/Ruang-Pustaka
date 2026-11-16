{{-- resources/views/admin/books/manage.blade.php --}}
{{-- Halaman "Manage": daftar buku untuk admin dengan tombol Edit dan Hapus. --}}
@extends('layouts.rp')

@section('title', 'Ruang Pustaka - Kelola Buku')
@section('own_skin', '1')
@section('no_back', '1')

@section('nav_right')
    @include('partials.admin-nav-right')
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
    .num { font-variant-numeric: tabular-nums }
    body {
        background-image: radial-gradient(900px 500px at 100% 0, rgba(45, 90, 39, .10), transparent 60%), radial-gradient(700px 500px at 0 40%, rgba(111, 127, 94, .08), transparent 60%);
        overflow-x: hidden;
    }
    a:focus-visible, button:focus-visible, input:focus-visible { outline: 2px solid #4F8F46; outline-offset: 3px }
    html, body { scrollbar-width: none; -ms-overflow-style: none; }
    html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; }

    :root { --rp-bg: #F4F7F6; --rp-surface: #FFFFFF; --rp-surface2: #E2ECE9; --rp-ink: #1F2937; --rp-soft: #4B5563; --rp-line: #D5E1DC; --rp-link: #2D5A27; --ochre: #C28E38; }
    html[data-theme="dark"] { --rp-bg: #0F1714; --rp-surface: #16211C; --rp-surface2: #1D2B25; --rp-ink: #E6EEEA; --rp-soft: #9DB0A8; --rp-line: #2A3B34; --rp-link: #8FC987; color-scheme: dark }

    body.bg-parchment { background-color: var(--rp-bg); color: var(--rp-ink); transition: background-color .3s, color .3s; }

    .bk-row { transition: background-color .15s; }
    .bk-row:hover { background: color-mix(in srgb, var(--rp-surface2) 55%, transparent); }
    .bk-btn { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 10px; font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer; border: 1px solid var(--rp-line); background: transparent; color: var(--rp-ink); transition: background-color .15s, border-color .15s, color .15s; }
    .bk-btn:hover { background: var(--rp-surface2); border-color: var(--rp-link); color: var(--rp-link); }
    .bk-btn--del:hover { background: rgba(220, 38, 38, .10); border-color: #DC2626; color: #DC2626; }
    .bk-free { display: inline-block; padding: 3px 11px; border-radius: 999px; background: #DDE8DD; color: #2f5a3c; font-weight: 700; font-size: 12px; }
    html[data-theme="dark"] .bk-free { background: rgba(63, 91, 74, .4); color: #9dc2aa; }

    /* Pagination */
    .bk-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
    .bk-pager__info { font-size: 12.5px; color: var(--rp-soft); }
    .bk-pager__info b { color: var(--rp-ink); font-weight: 700; }
    .bk-pager__ctrl { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
    .bk-pg { min-width: 36px; height: 36px; padding: 0 12px; display: inline-flex; align-items: center; justify-content: center; border-radius: 999px; border: 1px solid var(--rp-line); background: var(--rp-surface); color: var(--rp-ink); font-size: 12.5px; font-weight: 600; text-decoration: none; transition: background-color .15s, border-color .15s, color .15s, transform .15s; }
    a.bk-pg:hover { background: var(--rp-surface2); border-color: var(--rp-link); color: var(--rp-link); transform: translateY(-1px); }
    .bk-pg--on { background: #2D5A27; border-color: #2D5A27; color: #fff; }
    .bk-pg--off { opacity: .45; cursor: not-allowed; }
    .bk-pg--gap { border-color: transparent; background: transparent; color: var(--rp-soft); min-width: 20px; padding: 0; }
    @media (max-width: 560px) { .bk-pager { justify-content: center; } .bk-pager__info { width: 100%; text-align: center; } }
</style>
@endpush

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-32 space-y-8">

    @if (session('success'))
        <div role="status" class="flex items-center gap-3 rounded-2xl border border-[var(--rp-link)] bg-[var(--rp-surface2)] px-4 py-3 text-sm font-semibold text-[var(--rp-link)]">
            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>{{ session('success') }}
        </div>
    @endif

    <section>
        <p class="text-[11px] uppercase tracking-[.18em] text-[var(--rp-soft)] font-semibold">Kelola koleksi</p>
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mt-2">
            <div>
                <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight leading-[1.05] text-[var(--rp-ink)]">Kelola buku</h1>
                <p class="text-sm text-[var(--rp-soft)] mt-2 num">
                    {{ number_format($total) }} buku
                    @if ($q !== '') · {{ number_format($books->total()) }} cocok dengan “{{ $q }}” @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.books.manage') }}" role="search" class="flex items-center gap-2">
                    <label for="q" class="sr-only">Cari buku</label>
                    <input id="q" name="q" value="{{ $q }}" type="search" placeholder="Cari judul atau penulis"
                           class="w-full sm:w-56 rounded-full border border-[var(--rp-line)] bg-[var(--rp-surface)] text-[var(--rp-ink)] px-4 py-2 text-xs placeholder:text-[var(--rp-soft)]">
                    <button type="submit" class="rounded-full bg-[#2D5A27] hover:bg-[#234A1F] text-white px-4 py-2 text-xs font-semibold transition">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('admin.books.manage') }}" class="text-xs font-semibold text-[var(--rp-soft)] hover:text-[var(--rp-ink)] transition">Reset</a>
                    @endif
                </form>
                <button type="button" data-bk-create class="rounded-full bg-[#2D5A27] hover:bg-[#234A1F] text-white px-4 py-2 text-xs font-bold transition">+ Tambah buku</button>
            </div>
        </div>
    </section>

    <section class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="text-[11px] uppercase tracking-[.12em] text-[var(--rp-soft)] border-b border-[var(--rp-line)]">
                        <th scope="col" class="px-5 py-3 font-semibold">Buku</th>
                        <th scope="col" class="px-5 py-3 font-semibold hidden md:table-cell">Kategori</th>
                        <th scope="col" class="px-5 py-3 font-semibold hidden sm:table-cell text-right">Harga</th>
                        <th scope="col" class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--rp-line)]">
                    @forelse ($books as $book)
                        @php
                            $cats     = $book->relationLoaded('categories') ? $book->categories->pluck('name')->filter()->join(', ') : '';
                            $price    = (float) ($book->price ?? 0);
                            $hasCover = $book->cover_image && $book->cover_image !== 'default_cover.jpg';
                            $bkData   = [
                                'id'          => $book->id,
                                'title'       => $book->title,
                                'author'      => $book->author,
                                'publisher'   => $book->publisher,
                                'description' => $book->description,
                                'price'       => $book->price + 0,
                                'cats'        => $book->relationLoaded('categories') ? $book->categories->pluck('id')->all() : [],
                            ];
                        @endphp
                        <tr class="bk-row">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-14 shrink-0 rounded-md overflow-hidden grid place-items-center text-white font-serif font-bold text-sm"
                                         style="background: linear-gradient(160deg, #3F7D37, #234A1F)">
                                        @if ($hasCover)
                                            <img src="{{ $book->cover_url }}" alt="Sampul {{ $book->title }}" loading="lazy" class="w-full h-full object-cover">
                                        @else
                                            {{ mb_strtoupper(mb_substr($book->title, 0, 1)) }}
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-[var(--rp-ink)] truncate max-w-[14rem] sm:max-w-xs md:max-w-sm">{{ $book->title }}</p>
                                        <p class="text-xs text-[var(--rp-soft)] truncate">{{ $book->author ?: '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-[var(--rp-soft)] hidden md:table-cell">{{ $cats !== '' ? $cats : '-' }}</td>
                            <td class="px-5 py-3.5 text-right num hidden sm:table-cell text-[var(--rp-ink)]">
                                @if ($price > 0) Rp {{ number_format($price, 0, ',', '.') }} @else <span class="bk-free">Gratis</span> @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button" class="bk-btn" title="Edit {{ $book->title }}" data-bk-edit data-book="{{ json_encode($bkData, JSON_UNESCAPED_UNICODE) }}">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.books.destroy', $book->id) }}"
                                          data-confirm="Hapus buku &quot;{{ $book->title }}&quot;? Tindakan ini tidak bisa dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bk-btn bk-btn--del" title="Hapus {{ $book->title }}">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-[var(--rp-soft)]">
                                {{ $q !== '' ? 'Tidak ada buku yang cocok.' : 'Belum ada buku. Tambahkan yang pertama.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ===== PAGINATION (mulai) ===== --}}
    @php
        $cur  = $books->currentPage();
        $last = $books->lastPage();
        $win  = 1; // jumlah nomor di kiri & kanan halaman aktif. Ubah angka ini untuk lebih/kurang nomor.
        $nums = collect([1, $last])->merge(range(max(1, $cur - $win), min($last, $cur + $win)))->unique()->sort()->values();
    @endphp
    @if ($books->total() > 0)
        <nav class="bk-pager" aria-label="Navigasi halaman">
            <p class="bk-pager__info num">
                Menampilkan <b>{{ $books->firstItem() }}–{{ $books->lastItem() }}</b> dari <b>{{ number_format($books->total()) }}</b> buku
            </p>

            @if ($books->hasPages())
                <div class="bk-pager__ctrl">
                    @if ($books->onFirstPage())
                        <span class="bk-pg bk-pg--off" aria-disabled="true">← Prev</span>
                    @else
                        <a class="bk-pg" href="{{ $books->previousPageUrl() }}" rel="prev">← Prev</a>
                    @endif

                    @foreach ($nums as $i => $n)
                        @if ($i > 0 && $n - $nums[$i - 1] > 1)
                            <span class="bk-pg bk-pg--gap" aria-hidden="true">…</span>
                        @endif
                        @if ($n === $cur)
                            <span class="bk-pg bk-pg--on" aria-current="page">{{ $n }}</span>
                        @else
                            <a class="bk-pg" href="{{ $books->url($n) }}" aria-label="Halaman {{ $n }}">{{ $n }}</a>
                        @endif
                    @endforeach

                    @if ($books->hasMorePages())
                        <a class="bk-pg" href="{{ $books->nextPageUrl() }}" rel="next">Next →</a>
                    @else
                        <span class="bk-pg bk-pg--off" aria-disabled="true">Next →</span>
                    @endif
                </div>
            @endif
        </nav>
    @endif
    {{-- ===== PAGINATION (selesai) ===== --}}
</div>

@include('partials.admin-book-dialog')
@include('partials.admin-bottom-nav', ['active' => 'manage'])
@endsection

@push('scripts')
    <script>
        /* konfirmasi sebelum menghapus buku */
        document.querySelectorAll('form[data-confirm]').forEach(function (f) {
            f.addEventListener('submit', function (e) {
                if (!confirm(f.dataset.confirm)) e.preventDefault();
            });
        });
    </script>
@endpush