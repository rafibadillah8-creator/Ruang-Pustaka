@extends('layouts.rp')

@section('title', 'Wishlist - Ruang Pustaka')

@push('styles')
<style>
    :root {
        --rp-card: #FFFFFF;
    }
    html[data-theme="dark"] {
        --rp-card: #16211C;
    }

    .rp-card {
        padding: 12px;
        background: var(--rp-card);
        border: 1px solid var(--rp-line);
        border-radius: 14px;
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .rp-card:hover {
        transform: translateY(-2px);
        border-color: color-mix(in srgb, var(--rp-link) 55%, var(--rp-line));
        box-shadow: 0 12px 24px -18px rgba(16, 40, 28, .45);
    }

    .rp-card .rp-cover {
        display: block;
        position: relative;
        width: 100%;
        margin: 0;
        aspect-ratio: 3/4;
        transform: none;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0, 0, 0, .14);
        background: var(--rp-surface2, #E2ECE9);
    }

    .rp-card .rp-meta {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 12px 0 0;
    }

    .rp-card .rp-title {
        font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.35;
        min-height: 2.7em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        color: var(--rp-ink);
        text-decoration: none;
        transition: color .2s;
    }

    .rp-card .rp-title:hover {
        color: var(--rp-link);
    }

    .rp-card .rp-by {
        font-size: 12px;
        margin: 4px 0 12px;
        color: var(--rp-soft);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .rp-card .rp-foot {
        border-radius: 0;
        border-top: 1px solid var(--rp-line);
        padding-top: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: auto;
    }

    .rp-card .rp-price {
        font-size: 13px;
        font-weight: 700;
        color: var(--rp-ink);
    }

    .rp-price.rp-free {
        background: #DDE8DD;
        color: #2f5a3c;
        border-radius: 999px;
        padding: 3px 11px;
        font-size: 11px;
        font-weight: 700;
        display: inline-block;
    }

    html[data-theme="dark"] .rp-price.rp-free {
        background: rgba(63, 91, 74, .4);
        color: #9dc2aa;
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
        line-height: 1.2;
        text-decoration: none;
        transition: background .2s, border-color .2s;
    }

    .rp-card .rp-buy:hover {
        background: var(--rp-surface2, #E2ECE9) !important;
        border-color: var(--rp-link) !important;
    }

    .rp-fb {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: flex-end;
        padding: 12px 10px;
        color: #fff;
        font: 700 13px/1.2 'Plus Jakarta Sans', sans-serif;
        background: linear-gradient(160deg, #2D5A27, #16211C);
    }

    .rp-wish-btn {
        position: absolute;
        top: 8px;
        right: 8px;
        z-index: 10;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #EF4444;
        transition: transform 0.2s, background-color 0.2s;
        border: 0;
        cursor: pointer;
    }

    html[data-theme="dark"] .rp-wish-btn {
        background: rgba(22, 33, 28, 0.92);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
    }

    .rp-wish-btn:hover {
        transform: scale(1.12);
        background: #ffffff;
    }

    html[data-theme="dark"] .rp-wish-btn:hover {
        background: #22332C;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold font-serif text-ink-900 mb-1">Daftar Wishlist</h1>
            <p class="text-sm text-stone-500">Buku yang kamu simpan untuk dibeli nanti.</p>
        </div>
        @if(!$wishlists->isEmpty())
            <span class="text-xs font-semibold px-3 py-1.5 rounded-xl bg-stone-100 dark:bg-stone-800 text-stone-600 dark:text-stone-300 self-start sm:self-auto border border-stone-200 dark:border-stone-700">
                {{ $wishlists->count() }} Buku Disimpan
            </span>
        @endif
    </div>

    @if (session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-800 dark:bg-emerald-950/40 dark:border-emerald-800 dark:text-emerald-300 px-4 py-3 rounded-2xl text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if ($wishlists->isEmpty())
        <div class="bg-white dark:bg-stone-900/60 border border-stone-200 dark:border-stone-800 rounded-3xl p-12 text-center max-w-md mx-auto">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-stone-100 dark:bg-stone-800 flex items-center justify-center text-stone-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <h3 class="font-bold text-base text-stone-900 dark:text-stone-100 mb-1">Wishlist Masih Kosong</h3>
            <p class="text-stone-500 text-xs sm:text-sm mb-6">Belum ada buku yang kamu simpan ke wishlist.</p>
            <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 bg-[#2D5A27] hover:bg-[#234A1F] text-white font-semibold px-5 py-2.5 rounded-xl transition shadow-sm hover:shadow text-xs sm:text-sm">
                Jelajahi Buku
            </a>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4 sm:gap-5">
            @foreach ($wishlists as $wishlist)
                @php
                    $book = $wishlist->book;
                    if (!$book) continue;
                    $targetUrl = route('books.show', $book->url_key);
                    $hasCover = !empty($book->cover_image) && $book->cover_image !== 'default_cover.jpg';
                @endphp
                <div class="rp-card group/card">
                    <div class="relative">
                        <a href="{{ $targetUrl }}" class="rp-cover">
                            @if($hasCover)
                                <img src="{{ $book->cover_url }}" alt="Sampul {{ $book->title }}" loading="lazy" class="w-full h-full object-cover group-hover/card:scale-105 transition duration-300">
                            @else
                                <span class="rp-fb">{{ $book->title }}</span>
                            @endif
                        </a>

                        <!-- Tombol hapus dari wishlist (ikon love merah di sudut kanan atas sampul) -->
                        <form action="{{ route('wishlist.toggle', $book->id) }}" method="POST" class="inline" onclick="event.stopPropagation();">
                            @csrf
                            <button type="submit" class="rp-wish-btn" title="Hapus dari Wishlist" aria-label="Hapus dari Wishlist">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <div class="rp-meta">
                        <a href="{{ $targetUrl }}" class="rp-title" title="{{ $book->title }}">
                            {{ $book->title }}
                        </a>
                        <p class="rp-by">{{ $book->author ?? 'Penulis Tidak Diketahui' }}</p>

                        <div class="rp-foot">
                            @if($book->price > 0)
                                <span class="rp-price font-extrabold text-xs sm:text-sm">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                            @else
                                <span class="rp-price rp-free font-extrabold text-xs">Gratis</span>
                            @endif

                            <div class="flex items-center gap-1.5">
                                <a href="{{ $targetUrl }}" class="rp-buy" title="Lihat detail buku">
                                    Detail
                                </a>
                                <form action="{{ route('wishlist.toggle', $book->id) }}" method="POST" class="inline" onclick="event.stopPropagation();">
                                    @csrf
                                    <button type="submit" class="p-1.5 rounded-lg border border-[var(--rp-line)] text-stone-400 hover:text-red-500 hover:border-red-300 hover:bg-red-50/50 dark:hover:bg-red-950/30 transition cursor-pointer flex items-center justify-center" title="Hapus dari Wishlist">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection