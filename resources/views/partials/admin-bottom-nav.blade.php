{{-- resources/views/partials/admin-bottom-nav.blade.php --}}
{{-- Navbar bawah mengambang panel admin. Satu sumber untuk dashboard, katalog admin, dan halaman admin lain. --}}
{{-- Pakai: @include('partials.admin-bottom-nav', ['active' => 'books'])  (dashboard | books | manage | vouchers | transactions | users) --}}
{{-- Kalau 'active' tidak dikirim, tab aktif ditentukan dari route yang sedang dibuka. --}}
@php
    $active = $active ?? match (true) {
        request()->routeIs('admin.books.manage', 'admin.books.edit') => 'manage',
        request()->routeIs('admin.books.*', 'books.*') => 'books',
        request()->routeIs('admin.vouchers.*')         => 'vouchers',
        request()->routeIs('admin.transactions.*')     => 'transactions',
        request()->routeIs('admin.users.*')            => 'users',
        default                                        => 'dashboard',
    };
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
    /* Navbar bawah mengambang admin (sama persis dengan dashboard) */
    .admin-nav {
        position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
        z-index: 50; display: flex; align-items: center; gap: 4px;
        padding: 6px; background: rgba(255, 255, 255, 0.9);
        -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
        border: 1px solid var(--rp-line, #D5E1DC);
        border-radius: 999px; box-shadow: 0 20px 40px -15px rgba(0,0,0,0.15);
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        max-width: calc(100vw - 16px);
    }
    html[data-theme="dark"] .admin-nav { background: rgba(22, 33, 28, 0.9); }
    .admin-nav svg { flex: none; }
    .admin-nav a {
        display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px;
        border-radius: 999px; font-size: 12.5px; font-weight: 600; color: var(--rp-soft, #4B5563);
        text-decoration: none; transition: all .2s; white-space: nowrap;
    }
    .admin-nav a:hover, .admin-nav a.active {
        background: var(--rp-surface2, #E2ECE9); color: var(--rp-link, #2D5A27);
    }
    .admin-nav a:focus-visible { outline: 2px solid #4F8F46; outline-offset: 2px; }

    /* Layar sempit: hanya tab aktif yang menampilkan teks, supaya lima tombol muat */
    @media (max-width: 560px) {
        .admin-nav a { padding: 8px 11px; }
        .admin-nav a:not(.active) span { display: none; }
    }
</style>