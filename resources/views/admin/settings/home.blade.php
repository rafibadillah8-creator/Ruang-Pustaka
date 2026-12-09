{{-- resources/views/admin/settings/home.blade.php --}}
@extends('layouts.rp')

@section('title', 'Ruang Pustaka - Pengaturan Banner Beranda')
@section('own_skin', '1')
@section('no_back', '1')

{{-- Sisi kanan header: dropdown profil admin --}}
@section('nav_right')
    @include('partials.admin-nav-right')
@endsection

@push('head')
    <script>(function () { try { var t = localStorage.getItem('rp-theme'); if (!t) t = 'light'; document.documentElement.dataset.theme = t } catch (e) { } })()</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
@endpush

@php
    // Nilai saat ini (sama dengan yang dibaca beranda); old() dipakai kalau validasi gagal
    $home = \App\Models\SiteSetting::home();
    $v = fn (string $k) => old($k, $home[$k] ?? '');
    $heroOptions = $heroOptions ?? \App\Models\SiteSetting::heroBannerOptions();
    $voucherOptions = $voucherOptions ?? \App\Models\SiteSetting::voucherBannerOptions();

    // Banner 2 (voucher) memakai voucher aktif pertama, sama seperti beranda
    $pvVoucher = class_exists(\App\Models\Voucher::class)
        ? \App\Models\Voucher::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhereDate('expires_at', '>=', \Carbon\Carbon::today()))
            ->where(fn ($q) => $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit'))
            ->latest()->first()
        : null;
    $pvLabel = $pvVoucher
        ? ($pvVoucher->type === 'percentage'
            ? number_format($pvVoucher->value, 0) . '%'
            : 'Rp ' . number_format($pvVoucher->value, 0, ',', '.'))
        : null;
@endphp

@push('styles')
<style>
    [x-cloak] { display: none !important }
    .font-serif { font-family: 'Fraunces', Georgia, serif }
    .font-sans, body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif }
    body { background-image: radial-gradient(900px 500px at 100% 0, rgba(45, 90, 39, .10), transparent 60%), radial-gradient(700px 500px at 0 40%, rgba(111, 127, 94, .08), transparent 60%); overflow-x: hidden }
    a:focus-visible, button:focus-visible, input:focus-visible, textarea:focus-visible { outline: 2px solid #4F8F46; outline-offset: 3px }
    html, body { scrollbar-width: none; -ms-overflow-style: none }
    html::-webkit-scrollbar, body::-webkit-scrollbar { display: none }

    :root { --rp-bg: #F4F7F6; --rp-surface: #FFFFFF; --rp-surface2: #E2ECE9; --rp-card2: #EAF3EF; --rp-ink: #1F2937; --rp-soft: #4B5563; --rp-line: #D5E1DC; --rp-link: #2D5A27; --rp-mid: #4F8F46 }
    html[data-theme="dark"] { --rp-bg: #0F1714; --rp-surface: #16211C; --rp-surface2: #1D2B25; --rp-card2: #1A2822; --rp-ink: #E6EEEA; --rp-soft: #9DB0A8; --rp-line: #2A3B34; --rp-link: #8FC987; --rp-mid: #6FB566; color-scheme: dark }
    body.bg-parchment { background-color: var(--rp-bg); color: var(--rp-ink); transition: background-color .3s, color .3s }

    .card { background: linear-gradient(180deg, var(--rp-surface), var(--rp-card2)); border: 1px solid var(--rp-line); border-radius: 1.5rem; padding: 1.5rem; box-shadow: 0 18px 30px -24px rgba(16, 40, 28, .4) }
    .c-t { margin: 0; font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--rp-soft) }
    .fld { margin-top: 1rem }
    .fld label { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; margin-bottom: .35rem; color: var(--rp-ink) }
    .fld label small { font-weight: 500; color: var(--rp-soft) }
    .fld input, .fld textarea, .fld select { width: 100%; border: 1px solid var(--rp-line); background: var(--rp-surface); color: var(--rp-ink); border-radius: .85rem; padding: .7rem .9rem; font: 14px/1.5 'Plus Jakarta Sans', system-ui, sans-serif; transition: border-color .2s }
    .fld textarea { resize: vertical; min-height: 5.5rem }
    .fld input:focus, .fld textarea:focus, .fld select:focus { border-color: var(--rp-mid); outline: none }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border: 0; border-radius: 999px; padding: .8rem 1.6rem; font: 700 14px 'Plus Jakarta Sans', system-ui, sans-serif; cursor: pointer; transition: transform .15s, background .2s, box-shadow .2s }
    .btn-p { background: linear-gradient(90deg, #2D5A27, #3F7D37); color: #fff; box-shadow: 0 12px 22px -14px rgba(45, 90, 39, .85) }
    .btn-p:hover { transform: translateY(-2px) }
    .btn-p[disabled] { opacity: .7; cursor: progress; transform: none }
    .btn-g { background: transparent; color: var(--rp-ink); border: 1px solid var(--rp-line) }
    .btn-g:hover { background: var(--rp-surface2) }

    /* pratinjau langsung */
    .pv, .pv2 { position: relative; overflow: hidden; border-radius: 1.25rem; padding: 1.5rem; background: linear-gradient(135deg, #1B3517, #142B12 55%, #0F2410); color: #EEF4F0; border: 1px solid var(--rp-line) }
    .pv-bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden }
    .pv-bg .rp-ms-svg, .pv-bg .rp-vp-svg, .pv-bg img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center bottom; display: block; transition: opacity .45s ease }
    .pv-bg #ms-switcher { display: none !important }
    .pv-bg .ms-time-layer, .pv-bg .vp-time-layer { opacity: 0; pointer-events: none; transition: opacity .55s ease }
    .pv-scrim { position: absolute; inset: 0; z-index: 1; pointer-events: none; transition: background .35s ease }
    .pv-body { position: relative; z-index: 2 }

    /* Banner 1 preview states */
    .pv[data-pv-bg="siang"] #ms-siang,
    html:not([data-theme="dark"]) .pv[data-pv-bg="auto"] #ms-siang { opacity: 1 }
    .pv[data-pv-bg="sore"] #ms-sore { opacity: 1 }
    .pv[data-pv-bg="malam"] #ms-malam,
    html[data-theme="dark"] .pv[data-pv-bg="auto"] #ms-malam { opacity: 1 }
    .pv[data-pv-bg="none"] .pv-bg { display: none }

    .pv[data-pv-bg="siang"],
    html:not([data-theme="dark"]) .pv[data-pv-bg="auto"] { color: #1F2937 }
    .pv[data-pv-bg="siang"] .pv-scrim,
    html:not([data-theme="dark"]) .pv[data-pv-bg="auto"] .pv-scrim { background: linear-gradient(90deg, rgba(244, 248, 250, .92) 0%, rgba(244, 248, 250, .78) 55%, rgba(244, 248, 250, .20) 100%) }
    .pv[data-pv-bg="siang"] .pv-p,
    html:not([data-theme="dark"]) .pv[data-pv-bg="auto"] .pv-p { color: #374151 }
    .pv[data-pv-bg="siang"] .pv-badge,
    html:not([data-theme="dark"]) .pv[data-pv-bg="auto"] .pv-badge { background: rgba(226, 236, 233, .92); color: #2D5A27; border-color: #B8CFC6 }
    .pv[data-pv-bg="siang"] .pv-info,
    html:not([data-theme="dark"]) .pv[data-pv-bg="auto"] .pv-info { background: rgba(255, 255, 255, .86); color: #374151; border-color: #C8D8D2 }

    .pv[data-pv-bg="sore"] { color: #FFF7F0 }
    .pv[data-pv-bg="sore"] .pv-scrim { background: linear-gradient(90deg, rgba(28, 16, 28, .86) 0%, rgba(36, 20, 32, .62) 60%, rgba(36, 20, 32, .22) 100%) }
    .pv[data-pv-bg="sore"] .pv-p { color: #F2D8C8 }
    .pv[data-pv-bg="sore"] .pv-badge { background: rgba(242, 165, 107, .22); color: #FFD17E; border-color: rgba(255, 209, 126, .45) }
    .pv[data-pv-bg="sore"] .pv-info { background: rgba(18, 10, 18, .5); color: #F2D8C8; border-color: rgba(255, 224, 194, .22) }

    .pv[data-pv-bg="malam"] .pv-scrim,
    html[data-theme="dark"] .pv[data-pv-bg="auto"] .pv-scrim { background: linear-gradient(90deg, rgba(5, 9, 20, .84) 0%, rgba(5, 9, 20, .58) 60%, rgba(5, 9, 20, .18) 100%) }

    /* Banner 2 preview states (voucher.svg) */
    .pv2[data-pv-vbg="siang"] #vp-siang,
    html:not([data-theme="dark"]) .pv2[data-pv-vbg="auto"] #vp-siang { opacity: 1 }
    .pv2[data-pv-vbg="sore"] #vp-sore { opacity: 1 }
    .pv2[data-pv-vbg="malam"] #vp-malam,
    html[data-theme="dark"] .pv2[data-pv-vbg="auto"] #vp-malam { opacity: 1 }
    .pv2[data-pv-vbg="none"] .pv-bg { display: none }

    .pv2:not([data-pv-vbg="none"]) { color: #EEF4F0 }
    .pv2[data-pv-vbg="siang"] .pv-scrim,
    html:not([data-theme="dark"]) .pv2[data-pv-vbg="auto"] .pv-scrim { background: linear-gradient(90deg, rgba(13, 28, 23, .84) 0%, rgba(13, 28, 23, .52) 60%, rgba(13, 28, 23, .14) 100%) }
    .pv2[data-pv-vbg="sore"] { color: #FFF7F0 }
    .pv2[data-pv-vbg="sore"] .pv-scrim { background: linear-gradient(90deg, rgba(28, 16, 24, .84) 0%, rgba(28, 16, 24, .52) 60%, rgba(28, 16, 24, .14) 100%) }
    .pv2[data-pv-vbg="sore"] .pv-p { color: #F2D8C8 }
    .pv2[data-pv-vbg="sore"] .pv-badge { background: rgba(242, 165, 107, .22); color: #FFD17E; border-color: rgba(255, 209, 126, .45) }
    .pv2[data-pv-vbg="malam"] .pv-scrim,
    html[data-theme="dark"] .pv2[data-pv-vbg="auto"] .pv-scrim { background: linear-gradient(90deg, rgba(5, 13, 18, .82) 0%, rgba(5, 13, 18, .48) 60%, rgba(5, 13, 18, .14) 100%) }
    .pv2:not([data-pv-vbg="none"]):not([data-pv-vbg="sore"]) .pv-p { color: #D3E3DC }
    .pv2:not([data-pv-vbg="none"]):not([data-pv-vbg="sore"]) .pv-badge { background: rgba(79, 143, 70, .24); color: #B6E8CE; border-color: rgba(156, 216, 193, .45) }
    .pv2:not([data-pv-vbg="none"]) .pv2-vc { background: rgba(11, 24, 19, .70); border-color: #8FC987; backdrop-filter: blur(8px) }
    .pv2:not([data-pv-vbg="none"]) .pv2-vc small { color: #D3E3DC }
    .pv2:not([data-pv-vbg="none"]) .pv2-code { color: #E6F5E8; background: rgba(143, 201, 135, .18); border-color: rgba(143, 201, 135, .4) }

    .pv-badge { display: inline-block; padding: .3rem .8rem; border-radius: 999px; font-size: 11px; font-weight: 600; color: #A9D6A1; background: rgba(79, 143, 70, .18); border: 1px solid rgba(79, 143, 70, .42) }
    .pv-h { margin: .8rem 0 .5rem; font: 800 clamp(20px, 2.2vw, 26px)/1.12 'Fraunces', Georgia, serif }
    .pv-p { margin: 0; font-size: 12.5px; line-height: 1.6; color: #B9CCC3 }
    .pv-row { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem; margin-top: 1rem }
    .pv-cta { padding: .55rem 1.1rem; border-radius: 12px; font-size: 12.5px; font-weight: 700; color: #fff; background: linear-gradient(90deg, #2D5A27, #3F7D37) }
    .pv-info { padding: .45rem .9rem; border-radius: 12px; font-size: 11px; background: rgba(0, 0, 0, .28); border: 1px solid rgba(255, 255, 255, .14); color: #B9CCC3 }
    .pv2-vc { position: relative; z-index: 1; margin-top: 1rem; border-radius: 1rem; overflow: hidden; border: 1px solid rgba(182, 232, 206, .30); background: rgba(11, 24, 19, .74); backdrop-filter: blur(10px) }
    .pv2[data-pv-vbg="sore"] .pv2-vc { background: rgba(28, 16, 24, .76); border-color: rgba(255, 209, 126, .32) }
    .pv2-vc-main { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding: .75rem .95rem }
    .pv2-vc small { display: block; font-size: 10px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #C5DBD2 }
    .pv2-code { display: inline-block; margin-top: .25rem; padding: .2rem .6rem; border-radius: 8px; font: 800 13.5px ui-monospace, monospace; letter-spacing: .08em; color: #F2FBF7; background: rgba(255, 255, 255, .10); border: 1px solid rgba(182, 232, 206, .32) }
    .pv2-disc { padding: .25rem .65rem; border-radius: 999px; font-size: 10px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; background: #B6E8CE; color: #0E241C; white-space: nowrap }
    .pv2[data-pv-vbg="sore"] .pv2-disc { background: #FFD17E; color: #261419 }
    .pv2-tear { border-top: 1px dashed rgba(255, 255, 255, .20); padding: .5rem .95rem; font-size: 11px; color: #D3E3DC; background: rgba(0, 0, 0, .18) }
    .pv-tag { display: inline-block; margin-bottom: .5rem; padding: .15rem .6rem; border-radius: 999px; font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--rp-link); background: var(--rp-surface2) }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-28 space-y-6">

    <section>
        <p class="text-[11px] uppercase tracking-[.18em] text-[var(--rp-soft)] font-semibold">Pengaturan</p>
        <div class="flex flex-wrap items-end justify-between gap-3 mt-2">
            <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight leading-[1.05] text-[var(--rp-ink)]">Banner beranda</h1>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-g">Lihat beranda ↗</a>
        </div>
        <p class="text-sm text-[var(--rp-soft)] mt-2">Ubah teks dan latar ilustrasi SVG untuk Banner Utama dan Banner Voucher di halaman beranda. Pratinjau di kanan ikut berubah secara langsung.</p>
    </section>

    @if (session('success') || session('status'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm px-4 py-3" role="status">{{ session('success') ?? session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 text-red-700 text-sm px-4 py-3" role="alert">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.home.update') }}" id="home-form" class="grid lg:grid-cols-12 gap-5 items-start">
        @csrf
        @method('PUT')

        <div class="lg:col-span-7 space-y-5">
            <div class="card">
                <h2 class="c-t">Banner 1 · Utama (SVG Mercusuar)</h2>

                <div class="fld">
                    <label for="hero_banner_theme">Latar SVG Banner 1 <small>public/images/banner/mercusuar.svg</small></label>
                    <select id="hero_banner_theme" name="hero_banner_theme">
                        @foreach ($heroOptions as $optVal => $optLabel)
                            <option value="{{ $optVal }}" @selected($v('hero_banner_theme') === $optVal)>{{ $optLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="fld">
                    <label for="hero_badge">Label kecil di atas judul <small data-count="hero_badge"></small></label>
                    <input id="hero_badge" name="hero_badge" type="text" maxlength="60" value="{{ $v('hero_badge') }}" required>
                </div>
                <div class="fld">
                    <label for="hero_title">Judul besar <small data-count="hero_title"></small></label>
                    <input id="hero_title" name="hero_title" type="text" maxlength="120" value="{{ $v('hero_title') }}" required>
                </div>
                <div class="fld">
                    <label for="hero_text">Deskripsi <small data-count="hero_text"></small></label>
                    <textarea id="hero_text" name="hero_text" maxlength="400" rows="4" required>{{ $v('hero_text') }}</textarea>
                </div>
                <div class="fld">
                    <label for="hero_cta">Teks tombol utama <small data-count="hero_cta"></small></label>
                    <input id="hero_cta" name="hero_cta" type="text" maxlength="40" value="{{ $v('hero_cta') }}" required>
                </div>
                <div class="fld">
                    <label for="hero_info">Teks info di samping tombol <small data-count="hero_info"></small></label>
                    <input id="hero_info" name="hero_info" type="text" maxlength="90" value="{{ $v('hero_info') }}" required>
                </div>
            </div>

            <div class="card">
                <h2 class="c-t">Banner 2 · Voucher (SVG Hutan &amp; Sungai)</h2>

                <div class="fld">
                    <label for="voucher_banner_theme">Latar SVG Banner Voucher <small>public/images/banner/voucher.svg</small></label>
                    <select id="voucher_banner_theme" name="voucher_banner_theme">
                        @foreach ($voucherOptions as $optVal => $optLabel)
                            <option value="{{ $optVal }}" @selected($v('voucher_banner_theme') === $optVal)>{{ $optLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="fld">
                    <label for="voucher_badge">Label kecil di atas judul <small data-count="voucher_badge"></small></label>
                    <input id="voucher_badge" name="voucher_badge" type="text" maxlength="60" value="{{ $v('voucher_badge') }}" required>
                </div>
                <div class="fld">
                    <label for="voucher_title">Judul banner voucher <small data-count="voucher_title"></small></label>
                    <input id="voucher_title" name="voucher_title" type="text" maxlength="120" value="{{ $v('voucher_title') }}" required>
                </div>
                <div class="fld">
                    <label for="voucher_text">Deskripsi banner voucher <small data-count="voucher_text"></small></label>
                    <textarea id="voucher_text" name="voucher_text" maxlength="300" rows="4" required>{{ $v('voucher_text') }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="btn btn-p" id="save-btn"><span>Simpan perubahan</span></button>
                <a href="{{ route('admin.settings.home') }}" class="btn btn-g">Batalkan</a>
            </div>
        </div>

        {{-- Pratinjau kedua banner --}}
        <aside class="lg:col-span-5 lg:sticky lg:top-24 space-y-5" aria-label="Pratinjau banner">

            <div>
                <span class="pv-tag">Banner 1 · Utama</span>
                <div class="pv" id="pv-hero" data-pv-bg="{{ $v('hero_banner_theme') }}">
                    <div class="pv-bg" aria-hidden="true">
                        @include('partials.banner-mercusuar-svg')
                        <div class="pv-scrim"></div>
                    </div>
                    <div class="pv-body">
                        <span class="pv-badge" data-pv="hero_badge"></span>
                        <h3 class="pv-h" data-pv="hero_title"></h3>
                        <p class="pv-p" data-pv="hero_text"></p>
                        <div class="pv-row">
                            <span class="pv-cta" data-pv="hero_cta"></span>
                            <span class="pv-info" data-pv="hero_info"></span>
                        </div>
                    </div>
                </div>
                <p class="text-xs text-[var(--rp-soft)] mt-2">Teks &amp; latar SVG di atas ikut berubah langsung dari form di kiri.</p>
            </div>

            <div>
                <span class="pv-tag">Banner 2 · Voucher</span>
                <div class="pv2" id="pv-voucher" data-pv-vbg="{{ $v('voucher_banner_theme') }}">
                    <div class="pv-bg" aria-hidden="true">
                        @include('partials.banner-voucher-svg')
                        <div class="pv-scrim"></div>
                    </div>
                    <div class="pv-body">
                        <span class="pv-badge" data-pv="voucher_badge"></span>
                        <h3 class="pv-h" data-pv="voucher_title"></h3>
                        <p class="pv-p" data-pv="voucher_text"></p>
                        <div class="pv2-vc">
                            <div class="pv2-vc-main">
                                <div>
                                    <small>Kode Voucher E-Book</small>
                                    <span class="pv2-code">{{ $pvVoucher ? $pvVoucher->code : 'PROMO20' }}</span>
                                </div>
                                <span class="pv2-disc">DISKON {{ $pvLabel ?? '20%' }}</span>
                            </div>
                            <div class="pv2-tear">
                                @if ($pvVoucher)
                                    Berlaku hingga {{ $pvVoucher->expires_at ? $pvVoucher->expires_at->translatedFormat('d M Y') : 'tanpa batas waktu' }}
                                @else
                                    Contoh pratinjau (belum ada voucher aktif)
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @if ($pvVoucher)
                    <p class="text-xs text-[var(--rp-soft)] mt-2">Kode, diskon, dan masa berlaku diambil dari voucher aktif. <a href="{{ route('admin.vouchers.index') }}" class="underline" style="color:var(--rp-link)">Kelola voucher</a></p>
                @else
                    <div class="rounded-2xl border border-dashed border-[var(--rp-line)] p-4 text-xs text-[var(--rp-soft)] mt-2">
                        Banner 2 belum tampil di beranda karena belum ada voucher aktif, tetapi kamu tetap bisa mengedit teks &amp; latar SVG-nya sekarang.
                        <a href="{{ route('admin.vouchers.index') }}" class="underline" style="color:var(--rp-link)">Kelola voucher</a>
                    </div>
                @endif
            </div>
        </aside>
    </form>
</div>

@include('partials.admin-bottom-nav')
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('home-form');
        var pvHero = document.getElementById('pv-hero');
        var pvVoucher = document.getElementById('pv-voucher');

        function sync(name) {
            var el = form.elements[name];
            if (!el) return;
            document.querySelectorAll('[data-pv="' + name + '"]').forEach(function (p) { p.textContent = el.value; });
            var c = document.querySelector('[data-count="' + name + '"]');
            if (c && el.maxLength > 0) c.textContent = el.value.length + '/' + el.maxLength;
        }

        ['hero_badge', 'hero_title', 'hero_text', 'hero_cta', 'hero_info', 'voucher_badge', 'voucher_title', 'voucher_text'].forEach(function (n) {
            var el = form.elements[n];
            if (!el) return;
            el.addEventListener('input', function () { sync(n); });
            sync(n);
        });

        function syncHeroBg() {
            var sel = form.elements['hero_banner_theme'];
            if (!sel || !pvHero) return;
            pvHero.setAttribute('data-pv-bg', sel.value || 'auto');
        }

        function syncVoucherBg() {
            var sel = form.elements['voucher_banner_theme'];
            if (!sel || !pvVoucher) return;
            pvVoucher.setAttribute('data-pv-vbg', sel.value || 'auto');
        }

        form.elements['hero_banner_theme']?.addEventListener('change', syncHeroBg);
        form.elements['voucher_banner_theme']?.addEventListener('change', syncVoucherBg);
        syncHeroBg();
        syncVoucherBg();

        // cegah klik ganda saat menyimpan
        form.addEventListener('submit', function () {
            var b = document.getElementById('save-btn');
            b.disabled = true;
            b.firstElementChild.textContent = 'Menyimpan…';
        });
    })();
</script>
@endpush