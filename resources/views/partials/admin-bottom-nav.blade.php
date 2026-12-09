{{-- resources/views/partials/admin-bottom-nav.blade.php --}}
{{-- Navbar bawah mengambang panel admin. Satu sumber untuk dashboard, katalog admin, dan halaman admin lain. --}}
{{-- Satu file ini juga memuat pop-up konfirmasi (di bagian bawah), tidak perlu file lain. --}}
{{-- Pakai: @include('partials.admin-bottom-nav', ['active' => 'books'])  (dashboard | books | manage | vouchers | banner | transactions | users) --}}
{{-- Kalau 'active' tidak dikirim, tab aktif ditentukan dari route yang sedang dibuka. --}}
@php
    // Tab aktif ditentukan dari route. Kunci 'active' yang dikirim halaman hanya dipakai kalau valid,
    // sehingga salah ketik / kunci lama tidak membuat semua tab kehilangan sorotan hijau.
    $detected = match (true) {
        request()->routeIs('admin.settings.*')                          => 'banner',
        request()->routeIs('admin.books.manage', 'admin.books.edit')    => 'manage',
        request()->routeIs('admin.books.*', 'books.*')                  => 'books',
        request()->routeIs('admin.vouchers.*')                          => 'vouchers',
        request()->routeIs('admin.transactions.*')                      => 'transactions',
        request()->routeIs('admin.users.*')                             => 'users',
        default                                                         => 'dashboard',
    };
    $given  = ($active ?? null) === 'settings' ? 'banner' : ($active ?? null);
    $active = in_array($given, ['dashboard', 'books', 'manage', 'vouchers', 'banner', 'transactions', 'users'], true) ? $given : $detected;
@endphp

<nav class="admin-nav" aria-label="Navigasi Panel Admin">
    <a href="{{ route('admin.dashboard') }}" class="{{ $active === 'dashboard' ? 'active' : '' }}" @if ($active === 'dashboard') aria-current="page" @endif>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.books.index') }}" class="{{ $active === 'books' ? 'active' : '' }}" @if ($active === 'books') aria-current="page" @endif>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        <span>Books</span>
    </a>
    <a href="{{ route('admin.books.manage') }}" class="{{ $active === 'manage' ? 'active' : '' }}" title="Kelola buku (edit / hapus)" @if ($active === 'manage') aria-current="page" @endif>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        <span>Manage</span>
    </a>
    <a href="{{ route('admin.vouchers.index') }}" class="{{ $active === 'vouchers' ? 'active' : '' }}" @if ($active === 'vouchers') aria-current="page" @endif>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
        <span>Voucher</span>
    </a>
    <a href="{{ route('admin.settings.home') }}" class="{{ $active === 'banner' ? 'active' : '' }}" title="Ubah banner beranda" @if ($active === 'banner') aria-current="page" @endif>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span>Banner</span>
    </a>
    <a href="{{ route('admin.transactions.index') }}" class="{{ $active === 'transactions' ? 'active' : '' }}" @if ($active === 'transactions') aria-current="page" @endif>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
        <span>Transactions</span>
    </a>
    <a href="{{ route('admin.users.index') }}" class="{{ $active === 'users' ? 'active' : '' }}" @if ($active === 'users') aria-current="page" @endif>
        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        <span>Users</span>
    </a>
</nav>

<style>
    /* Navbar bawah admin: warna ditulis langsung supaya sama di semua halaman admin */
    .admin-nav {
        position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
        z-index: 60; display: flex; align-items: center; gap: 4px;
        padding: 6px; background: rgba(255, 255, 255, .92);
        -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
        border: 1px solid #D5E1DC; border-radius: 999px;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, .25);
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        max-width: calc(100vw - 16px);
    }
    html[data-theme="dark"] .admin-nav { background: rgba(22, 33, 28, .92); border-color: #2A3B34; }
    .admin-nav svg { flex: none; }
    .admin-nav a {
        display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px;
        border-radius: 999px; border: 1px solid transparent;
        font-size: 12.5px; font-weight: 600; color: #4B5563;
        text-decoration: none; transition: background-color .2s, color .2s, border-color .2s; white-space: nowrap;
    }
    html[data-theme="dark"] .admin-nav a { color: #9DB0A8; }
    .admin-nav a:hover { background: #E2ECE9; color: #2D5A27; }
    /* Tab aktif: kotak hijau dengan garis hijau, sama di semua halaman */
    .admin-nav a.active { background: #DDEBD9; color: #2D5A27; border-color: rgba(45, 90, 39, .45); }
    html[data-theme="dark"] .admin-nav a:hover { background: rgba(143, 201, 135, .12); color: #8FC987; }
    html[data-theme="dark"] .admin-nav a.active { background: rgba(143, 201, 135, .16); color: #8FC987; border-color: rgba(143, 201, 135, .5); }
    .admin-nav a:focus-visible { outline: 2px solid #4F8F46; outline-offset: 2px; }

    /* Halaman yang memakai navbar ini: sembunyikan footer situs dan sisakan ruang di bawah */
    body:has(.admin-nav) footer:not(dialog footer) { display: none !important; }
    body:has(.admin-nav) { padding-bottom: 80px; }

    /* Layar sempit: hanya tab aktif yang menampilkan teks, supaya tombol muat */
    @media (max-width: 560px) {
        .admin-nav a { padding: 8px 11px; }
        .admin-nav a:not(.active) span { display: none; }
    }
</style>

{{-- ===== Pop-up konfirmasi bergaya situs, pengganti confirm() bawaan browser ===== --}}
{{-- Otomatis dipakai oleh <form data-confirm="Pesan..."> dan <form onsubmit="return confirm('Pesan...')"> --}}
<dialog id="rp-confirm" class="rpc" aria-labelledby="rpc-title" aria-describedby="rpc-msg">
    <div class="rpc__icon" id="rpc-icon" aria-hidden="true"></div>
    <h2 id="rpc-title" class="rpc__title">Konfirmasi</h2>
    <p id="rpc-msg" class="rpc__msg"></p>
    <div class="rpc__act">
        <button type="button" id="rpc-no" class="rpc__btn rpc__btn--ghost">Batal</button>
        <button type="button" id="rpc-yes" class="rpc__btn rpc__btn--pri">Ya, lanjutkan</button>
    </div>
</dialog>

<style>
    .rpc { border: 0; padding: 26px 24px 20px; width: min(400px, calc(100% - 32px)); border-radius: 22px; background: #fff; color: #1F2937; box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .55); font-family: 'Plus Jakarta Sans', system-ui, sans-serif; text-align: center; }
    .rpc::backdrop { background: rgba(11, 21, 16, .6); backdrop-filter: blur(3px); }
    .rpc[open] { animation: rpcPop .22s cubic-bezier(.2, .8, .2, 1); }
    @keyframes rpcPop { from { opacity: 0; transform: translateY(12px) scale(.96); } }
    html[data-theme="dark"] .rpc { background: #16211C; color: #E6EEEA; border: 1px solid #2A3B34; }
    .rpc__icon { width: 52px; height: 52px; border-radius: 50%; margin: 0 auto 14px; display: grid; place-items: center; background: #E2ECE9; color: #2D5A27; }
    .rpc.is-danger .rpc__icon { background: #FDE8E8; color: #DC2626; }
    html[data-theme="dark"] .rpc__icon { background: rgba(143, 201, 135, .15); color: #8FC987; }
    html[data-theme="dark"] .rpc.is-danger .rpc__icon { background: rgba(220, 38, 38, .18); color: #F87171; }
    .rpc__title { margin: 0 0 6px; font: 800 20px/1.2 'Fraunces', Georgia, serif; }
    .rpc__msg { margin: 0 0 20px; font-size: 13.5px; line-height: 1.6; color: #4B5563; word-break: break-word; }
    html[data-theme="dark"] .rpc__msg { color: #9DB0A8; }
    .rpc__act { display: flex; gap: 10px; }
    .rpc__btn { flex: 1; min-height: 42px; border-radius: 999px; font: 700 13px 'Plus Jakarta Sans', system-ui, sans-serif; cursor: pointer; border: 1px solid transparent; transition: background-color .15s, border-color .15s, color .15s; }
    .rpc__btn--ghost { background: transparent; border-color: #D5E1DC; color: inherit; }
    .rpc__btn--ghost:hover { background: #E2ECE9; }
    html[data-theme="dark"] .rpc__btn--ghost { border-color: #2A3B34; }
    html[data-theme="dark"] .rpc__btn--ghost:hover { background: #1D2B25; }
    .rpc__btn--pri { background: #2D5A27; color: #fff; }
    .rpc__btn--pri:hover { background: #234A1F; }
    .rpc.is-danger .rpc__btn--pri { background: #DC2626; }
    .rpc.is-danger .rpc__btn--pri:hover { background: #B91C1C; }
    .rpc__btn:focus-visible { outline: 2px solid #4F8F46; outline-offset: 2px; }
</style>

<script>
    (function () {
        if (window.__rpConfirmBound) return;
        window.__rpConfirmBound = true;

        var dlg = document.getElementById('rp-confirm');
        if (!dlg || !dlg.showModal) return; // browser lama: tetap pakai confirm() bawaan

        var ICON_DANGER = '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>';
        var ICON_INFO = '<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';

        var pendingForm = null, confirmed = false;
        var $ = function (id) { return document.getElementById(id); };

        function openConfirm(form, msg) {
            pendingForm = form;
            confirmed = false;
            var danger = /hapus|delete|buang|reset|kembalikan|keluar/i.test(msg);
            dlg.classList.toggle('is-danger', danger);
            $('rpc-icon').innerHTML = danger ? ICON_DANGER : ICON_INFO;
            $('rpc-title').textContent = form.dataset.confirmTitle || (danger ? 'Yakin?' : 'Konfirmasi');
            $('rpc-msg').textContent = msg;
            $('rpc-yes').textContent = form.dataset.confirmOk || (/hapus|delete|buang/i.test(msg) ? 'Ya, hapus' : 'Ya, lanjutkan');
            dlg.showModal();
            $('rpc-no').focus(); // fokus ke "Batal" supaya tidak terhapus karena salah tekan Enter
        }

        // Tangkap submit lebih dulu dari pengendali lain (fase capture)
        document.addEventListener('submit', function (e) {
            var f = e.target;
            if (!(f instanceof HTMLFormElement) || f.dataset.rpOk === '1') return;

            var msg = f.dataset.confirm;
            if (!msg) {
                var on = f.getAttribute('onsubmit') || '';
                var m = on.match(/confirm\(\s*(['"])([\s\S]*?)\1\s*\)/);
                if (m) msg = m[2].replace(/\\(['"])/g, '$1');
            }
            if (!msg) return;

            e.preventDefault();
            e.stopImmediatePropagation();
            openConfirm(f, msg);
        }, true);

        $('rpc-yes').addEventListener('click', function () {
            confirmed = true;
            var f = pendingForm;
            dlg.close();
            if (f) {
                f.dataset.rpOk = '1';
                HTMLFormElement.prototype.submit.call(f); // kirim tanpa memicu pengendali submit lagi
            }
        });
        $('rpc-no').addEventListener('click', function () { dlg.close(); });
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); }); // klik area gelap = batal
        dlg.addEventListener('close', function () { if (!confirmed) pendingForm = null; });
    })();
</script>