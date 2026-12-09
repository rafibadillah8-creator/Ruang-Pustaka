{{-- resources/views/admin/vouchers/index.blade.php --}}
{{-- Halaman "Voucher": daftar voucher + pop-up Buat voucher dan Edit voucher. --}}
@extends('layouts.rp')

@section('title', 'Ruang Pustaka - Kelola Voucher')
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
    body {
        background-image: radial-gradient(900px 500px at 100% 0, rgba(45, 90, 39, .10), transparent 60%), radial-gradient(700px 500px at 0 40%, rgba(111, 127, 94, .08), transparent 60%);
        overflow-x: hidden;
    }
    a:focus-visible, button:focus-visible, input:focus-visible { outline: 2px solid #4F8F46; outline-offset: 3px }
    html, body { scrollbar-width: none; -ms-overflow-style: none; }
    html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; }

    :root { --rp-bg: #F4F7F6; --rp-surface: #FFFFFF; --rp-surface2: #E2ECE9; --rp-ink: #1F2937; --rp-soft: #4B5563; --rp-line: #D5E1DC; --rp-link: #2D5A27; }
    html[data-theme="dark"] { --rp-bg: #0F1714; --rp-surface: #16211C; --rp-surface2: #1D2B25; --rp-ink: #E6EEEA; --rp-soft: #9DB0A8; --rp-line: #2A3B34; --rp-link: #8FC987; color-scheme: dark }
    body.bg-parchment { background-color: var(--rp-bg); color: var(--rp-ink); transition: background-color .3s, color .3s; }

    /* ===== Halaman voucher ===== */
    .vc { max-width: 80rem; margin: 0 auto; padding: 2rem 1rem 8rem }
    @media (min-width: 640px) { .vc { padding-left: 1.5rem; padding-right: 1.5rem } }
    .vc-top { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 24px }
    .vc-eyebrow { margin: 0; font-size: 12px; font-weight: 600; color: var(--rp-soft) }
    .vc-h1 { margin: 6px 0 0; font-size: clamp(2rem, 5vw, 3rem); font-weight: 800; line-height: 1.05; letter-spacing: -.01em; color: var(--rp-ink) }
    .vc-count { margin: 8px 0 0; font-size: 14px; color: var(--rp-soft) }
    .vc-add { padding: 9px 18px; border: 0; border-radius: 999px; background: #2D5A27; color: #fff; font: inherit; font-size: 12px; font-weight: 700; cursor: pointer; transition: background .15s }
    .vc-add:hover { background: #234A1F }
    .vc-ok { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; padding: 12px 16px; border-radius: 16px; border: 1px solid var(--rp-link); background: var(--rp-surface2); color: var(--rp-link); font-size: 14px; font-weight: 600 }
    .vc-ok::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor }

    .vc-card { background: var(--rp-surface); border: 1px solid var(--rp-line); border-radius: 24px; overflow: hidden }
    .vc-scroll { overflow-x: auto }
    .vc-table { width: 100%; border-collapse: collapse; font-size: 14px; text-align: left }
    .vc-table th { padding: 12px 20px; font-size: 12px; font-weight: 600; color: var(--rp-soft); border-bottom: 1px solid var(--rp-line); white-space: nowrap }
    .vc-table td { padding: 14px 20px; border-bottom: 1px solid var(--rp-line); vertical-align: middle }
    .vc-table tbody tr:last-child td { border-bottom: 0 }
    .vc-table tbody tr:hover { background: color-mix(in srgb, var(--rp-surface2) 55%, transparent) }
    .vc-code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 700; letter-spacing: .04em }
    .vc-num { font-variant-numeric: tabular-nums }
    .vc-soft { color: var(--rp-soft) }
    .vc-pill { display: inline-block; padding: 3px 11px; border-radius: 999px; font-size: 12px; font-weight: 700 }
    .vc-pill--on { background: #DDE8DD; color: #2f5a3c }
    html[data-theme="dark"] .vc-pill--on { background: rgba(63, 91, 74, .4); color: #9dc2aa }
    .vc-pill--off { background: var(--rp-surface2); color: var(--rp-soft) }
    .vc-actions { display: inline-flex; align-items: center; gap: 8px; white-space: nowrap }
    .vc-btn { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border: 1px solid var(--rp-line); border-radius: 10px; background: transparent; color: var(--rp-ink); font: inherit; font-size: 12px; font-weight: 600; cursor: pointer; transition: background-color .15s, border-color .15s, color .15s }
    .vc-btn:hover { background: var(--rp-surface2); border-color: var(--rp-link); color: var(--rp-link) }
    .vc-btn--del:hover { background: rgba(220, 38, 38, .10); border-color: #DC2626; color: #DC2626 }
    .vc-empty { padding: 3rem 1.5rem; text-align: center; color: var(--rp-soft); font-size: 14px }
    .vc-pager { margin-top: 20px }

    /* ===== Isi pop-up voucher ===== */
    .vc-code-in { text-transform: uppercase }
    .vc-books { max-height: 200px; overflow-y: auto; padding: 4px 12px; border: 1px solid var(--rp-line); border-radius: 12px; background: var(--rp-bg) }
    .vc-book { display: flex; align-items: center; gap: 10px; padding: 8px 0; font-size: 14px; cursor: pointer }
    .vc-book input { width: 16px; height: 16px; flex: none; accent-color: #2D5A27 }
    .vc-book span { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap }
</style>
@endpush

@section('content')
@php
    $vcBooks    = $books ?? \App\Models\Book::orderBy('title')->get(['id', 'title']);
    $vcMode     = old('_modal');
    $vcReopen   = in_array($vcMode, ['create-voucher', 'edit-voucher'], true) && $errors->any();
    $vcOldBooks = array_map('intval', (array) old('books', []));
    $vcTotal    = method_exists($vouchers, 'total') ? $vouchers->total() : count($vouchers);
@endphp

<div class="vc">

    @if (session('success'))
        <div class="vc-ok" role="status">{{ session('success') }}</div>
    @endif

    <header class="vc-top">
        <div>
            <p class="vc-eyebrow">Diskon dan promo</p>
            <h1 class="vc-h1 font-serif">Kelola voucher</h1>
            <p class="vc-count">{{ number_format($vcTotal) }} voucher</p>
        </div>
        <button type="button" class="vc-add" data-vc-create>+ Buat voucher</button>
    </header>

    <section class="vc-card" aria-label="Daftar voucher">
        @if ($vcTotal > 0)
            <div class="vc-scroll">
                <table class="vc-table">
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Diskon</th>
                            <th scope="col">Berlaku untuk</th>
                            <th scope="col">Terpakai</th>
                            <th scope="col">Kadaluarsa</th>
                            <th scope="col">Status</th>
                            <th scope="col" style="text-align:right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($vouchers as $voucher)
                            @php
                                $vNilai = rtrim(rtrim(number_format((float) $voucher->value, 2, '.', ''), '0'), '.');
                                $vData  = [
                                    'id'             => $voucher->id,
                                    'code'           => $voucher->code,
                                    'type'           => $voucher->type,
                                    'value'          => $vNilai,
                                    'scope'          => $voucher->scope,
                                    'books'          => $voucher->books->pluck('id')->all(),
                                    'usage_limit'    => $voucher->usage_limit,
                                    'per_user_limit' => $voucher->per_user_limit,
                                    'used_count'     => (int) $voucher->used_count,
                                    'expires_at'     => $voucher->expires_at ? $voucher->expires_at->format('Y-m-d') : null,
                                    'is_active'      => (bool) $voucher->is_active,
                                ];
                            @endphp
                            <tr>
                                <td class="vc-code">{{ $voucher->code }}</td>
                                <td class="vc-num" style="font-weight:600">
                                    @if ($voucher->type === 'percentage') {{ $vNilai }}% @else Rp {{ number_format((float) $voucher->value, 0, ',', '.') }} @endif
                                </td>
                                <td class="vc-soft">{{ $voucher->scope === 'all' ? 'Semua buku' : $voucher->books->count() . ' buku tertentu' }}</td>
                                <td class="vc-num vc-soft">
                                    <div>{{ $voucher->used_count }}{{ $voucher->usage_limit ? ' / ' . $voucher->usage_limit : '' }}</div>
                                    <div style="font-size:11px;opacity:.75">
                                        {{ $voucher->per_user_limit ? 'Maks. ' . $voucher->per_user_limit . 'x / akun' : 'Tanpa batas / akun' }}
                                    </div>
                                </td>
                                <td class="vc-soft">{{ $voucher->expires_at ? $voucher->expires_at->format('d M Y') : 'Tidak ada' }}</td>
                                <td>
                                    @if ($voucher->is_active)
                                        <span class="vc-pill vc-pill--on">Aktif</span>
                                    @else
                                        <span class="vc-pill vc-pill--off">Nonaktif</span>
                                    @endif
                                </td>
                                <td style="text-align:right">
                                    <div class="vc-actions">
                                        <button type="button" class="vc-btn" data-vc-edit data-voucher="{{ json_encode($vData, JSON_UNESCAPED_UNICODE) }}" title="Edit voucher {{ $voucher->code }}">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher->id) }}" data-confirm="Hapus voucher {{ $voucher->code }}? Tindakan ini tidak bisa dibatalkan.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="vc-btn vc-btn--del" title="Hapus voucher {{ $voucher->code }}">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="vc-empty">Belum ada voucher. Buat voucher pertama lewat tombol di kanan atas.</div>
        @endif
    </section>

    @if (method_exists($vouchers, 'links'))
        <div class="vc-pager">{{ $vouchers->links() }}</div>
    @endif
</div>

{{-- ===== Pop-up Buat / Edit voucher ===== --}}
<dialog class="ad-dlg" id="vc-dlg" aria-labelledby="vc-title">
    <form class="ad-form" id="vc-form" method="POST" action="{{ route('admin.vouchers.store') }}">
        @csrf
        <input type="hidden" name="_method" value="PUT" id="vc-method" disabled>
        <input type="hidden" name="_modal" value="create-voucher" id="vc-modal">
        <input type="hidden" name="_voucher_id" value="" id="vc-id">

        <div class="ad-head">
            <div>
                <h2 class="ad-title" id="vc-title">Buat voucher baru</h2>
                <p class="ad-sub" id="vc-sub">Isi data diskon, lalu simpan.</p>
            </div>
            <button type="button" class="ad-x" data-ad-close aria-label="Tutup">&times;</button>
        </div>

        <div class="ad-body">
            @if ($vcReopen)
                <div class="ad-err" role="alert">
                    <strong>Voucher belum bisa disimpan.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="ad-field">
                <label class="ad-lbl" for="vc-code">Kode voucher</label>
                <input class="ad-in vc-code-in" id="vc-code" type="text" name="code" value="{{ old('code') }}" required maxlength="50" placeholder="Contoh: HEMAT10" autocomplete="off">
                <p class="ad-hint">Kode otomatis disimpan dengan huruf kapital.</p>
            </div>

            <div class="ad-row ad-row--2">
                <div class="ad-field">
                    <label class="ad-lbl" for="vc-type">Jenis diskon</label>
                    <select class="ad-in" id="vc-type" name="type" required>
                        <option value="percentage" {{ old('type') === 'percentage' || !old('type') ? 'selected' : '' }}>Persentase (%)</option>
                        <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Nominal tetap (Rp)</option>
                    </select>
                </div>
                <div class="ad-field">
                    <label class="ad-lbl" for="vc-value" id="vc-value-label">Nilai diskon (%)</label>
                    <input class="ad-in" id="vc-value" type="number" step="0.01" min="0" name="value" value="{{ old('value') }}" required placeholder="Contoh: 10">
                </div>
            </div>

            <div class="ad-field">
                <label class="ad-lbl" for="vc-scope">Berlaku untuk</label>
                <select class="ad-in" id="vc-scope" name="scope" required>
                    <option value="all" {{ old('scope') === 'all' || !old('scope') ? 'selected' : '' }}>Semua buku</option>
                    <option value="specific" {{ old('scope') === 'specific' ? 'selected' : '' }}>Buku tertentu</option>
                </select>
            </div>

            <div class="ad-field" id="vc-books-wrap" hidden>
                <span class="ad-lbl">Pilih buku</span>
                <div class="vc-books">
                    @forelse ($vcBooks as $b)
                        <label class="vc-book">
                            <input type="checkbox" name="books[]" value="{{ $b->id }}" {{ in_array((int) $b->id, $vcOldBooks, true) ? 'checked' : '' }}>
                            <span>{{ $b->title }}</span>
                        </label>
                    @empty
                        <p class="ad-hint" style="padding:8px 0">Belum ada buku tersedia.</p>
                    @endforelse
                </div>
                <p class="ad-hint">Boleh mencentang lebih dari satu buku.</p>
            </div>

            <div class="ad-row ad-row--2">
                <div class="ad-field">
                    <label class="ad-lbl" for="vc-limit">Batas total pemakaian</label>
                    <input class="ad-in" id="vc-limit" type="number" min="1" name="usage_limit" value="{{ old('usage_limit') }}" placeholder="Kosongkan kalau tanpa batas">
                    <p class="ad-hint" id="vc-used">Kosongkan kalau tanpa batas total.</p>
                </div>
                <div class="ad-field">
                    <label class="ad-lbl" for="vc-user-limit">Batas per pengguna</label>
                    <input class="ad-in" id="vc-user-limit" type="number" min="1" name="per_user_limit" value="{{ old('per_user_limit', 1) }}" placeholder="Contoh: 1">
                    <p class="ad-hint">Berapa kali 1 akun boleh memakai (isi 1 untuk sekali saja).</p>
                </div>
            </div>

            <div class="ad-field">
                <label class="ad-lbl" for="vc-expires">Tanggal kadaluarsa</label>
                <input class="ad-in" id="vc-expires" type="date" name="expires_at" value="{{ old('expires_at') }}">
                <p class="ad-hint">Kosongkan kalau voucher tidak kadaluarsa.</p>
            </div>

            <div class="ad-field" id="vc-active-wrap" hidden>
                <label class="ad-chk">
                    <input type="checkbox" id="vc-active" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }} disabled>
                    Voucher aktif
                </label>
            </div>
        </div>

        <div class="ad-foot">
            <button type="button" class="ad-btn ad-btn--ghost" data-ad-close>Batal</button>
            <button type="submit" class="ad-btn" id="vc-submit">Simpan voucher</button>
        </div>
    </form>
</dialog>

@include('partials.admin-dialog')
@include('partials.admin-bottom-nav', ['active' => 'vouchers'])
@endsection

@push('scripts')
<script>
    /* konfirmasi sebelum menghapus voucher */
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            if (!confirm(f.dataset.confirm)) e.preventDefault();
        });
    });

    (function () {
        var dlg = document.getElementById('vc-dlg');
        if (!dlg) return;
        var form = document.getElementById('vc-form');
        var $ = function (id) { return document.getElementById(id); };

        var STORE_URL  = @json(route('admin.vouchers.store'));
        var UPDATE_URL = @json(route('admin.vouchers.update', ['id' => '__ID__']));
        var REOPEN     = @json($vcReopen ? ['mode' => $vcMode === 'edit-voucher' ? 'edit' : 'create', 'id' => old('_voucher_id')] : null);

        var today = new Date().toLocaleDateString('en-CA');   // yyyy-mm-dd, waktu lokal
        var mode = 'create', original = '';

        function syncLabel() {
            $('vc-value-label').textContent = $('vc-type').value === 'percentage' ? 'Nilai diskon (%)' : 'Nilai diskon (Rp)';
        }
        function syncBooks() {
            $('vc-books-wrap').hidden = $('vc-scope').value !== 'specific';
        }
        function syncMin() {
            var v = $('vc-expires').value;
            /* tanggal lama yang sudah lewat tetap boleh disimpan apa adanya (server juga mengizinkan) */
            $('vc-expires').min = (v && v < today) ? '' : today;
        }
        $('vc-type').addEventListener('change', syncLabel);
        $('vc-scope').addEventListener('change', syncBooks);

        $('vc-expires').addEventListener('change', function () {
            var v = this.value;
            if (v && v < today && v !== original) {
                alert('Tanggal kadaluarsa tidak boleh sebelum hari ini (' + today + ').');
                this.value = mode === 'edit' ? original : '';
            }
            syncMin();
        });

        function setMode(m, id) {
            mode = m;
            var edit = m === 'edit';
            form.action = edit ? UPDATE_URL.replace('__ID__', id) : STORE_URL;
            $('vc-method').disabled = !edit;
            $('vc-modal').value = edit ? 'edit-voucher' : 'create-voucher';
            $('vc-id').value = edit ? id : '';
            $('vc-title').textContent = edit ? 'Edit voucher' : 'Buat voucher baru';
            $('vc-sub').textContent = edit ? 'Perbarui data voucher ini.' : 'Isi data diskon, lalu simpan.';
            $('vc-submit').textContent = edit ? 'Simpan perubahan' : 'Simpan voucher';
            $('vc-active-wrap').hidden = !edit;
            $('vc-active').disabled = !edit;
        }

        function fill(d) {
            d = d || {};
            $('vc-code').value = d.code || '';
            $('vc-type').value = d.type || 'percentage';
            $('vc-value').value = d.value != null ? d.value : '';
            $('vc-scope').value = d.scope || 'all';
            var sel = (d.books || []).map(String);
            [].forEach.call(dlg.querySelectorAll('.vc-book input'), function (c) { c.checked = sel.indexOf(c.value) > -1; });
            $('vc-limit').value = d.usage_limit != null ? d.usage_limit : '';
            $('vc-user-limit').value = d.per_user_limit != null ? d.per_user_limit : (mode === 'create' ? 1 : '');
            original = d.expires_at || '';
            $('vc-expires').value = original;
            $('vc-active').checked = d.is_active !== false;
            $('vc-used').textContent = mode === 'edit'
                ? 'Sudah dipakai ' + (d.used_count || 0) + ' kali.'
                : 'Kosongkan kalau tanpa batas.';
            var err = dlg.querySelector('.ad-err');
            if (err) err.remove();
            syncLabel(); syncBooks(); syncMin();
        }

        function openVoucher(m, data) {
            setMode(m, data && data.id);
            fill(data);
            adOpen('vc-dlg');
            $('vc-code').focus();
        }

        document.addEventListener('click', function (e) {
            if (e.target.closest('[data-vc-create]')) { e.preventDefault(); openVoucher('create'); return; }
            var ed = e.target.closest('[data-vc-edit]');
            if (ed) {
                e.preventDefault();
                var d;
                try { d = JSON.parse(ed.dataset.voucher); } catch (x) { return; }
                openVoucher('edit', d);
            }
        });

        /* cegah klik ganda saat menyimpan */
        function resetBusy() {
            delete form.dataset.busy;
            var b = $('vc-submit');
            b.disabled = false;
            b.textContent = mode === 'edit' ? 'Simpan perubahan' : 'Simpan voucher';
        }
        form.addEventListener('submit', function (e) {
            if (form.dataset.busy) { e.preventDefault(); return; }
            form.dataset.busy = '1';
            setTimeout(function () { var b = $('vc-submit'); b.disabled = true; b.textContent = 'Menyimpan…'; }, 0);
        });
        window.addEventListener('pageshow', function (e) { if (e.persisted) resetBusy(); });

        /* validasi gagal: buka lagi pop-up; isian lama sudah dirender server */
        syncLabel(); syncBooks();
        if (REOPEN) {
            setMode(REOPEN.mode, REOPEN.id);
            if (REOPEN.mode === 'edit') $('vc-active').checked = {{ old('is_active') ? 'true' : 'false' }};
            syncMin();
            adOpen('vc-dlg');
        } else {
            syncMin();
        }
    })();
</script>
@endpush