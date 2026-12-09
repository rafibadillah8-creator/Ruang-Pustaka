{{-- resources/views/admin/transactions.blade.php --}}
@extends('layouts.rp')

@section('title', 'Ruang Pustaka - Data Transaksi Admin')
@section('own_skin', '1')
@section('no_back', '1')

{{-- Sisi kanan header: Dropdown profil admin (Profil & Logout) --}}
@section('nav_right')
    <div class="flex items-center gap-2 sm:gap-3">
        <button type="button" id="rp-theme" class="rp-theme" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
            <svg class="i-moon w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z" />
            </svg>
            <svg class="i-sun w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="4" />
                <path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4" />
            </svg>
        </button>

        @auth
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
                    <span class="hidden sm:inline">Halo, <b class="text-gold-400">{{ Auth::user()->name }}</b></span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div x-cloak x-show="open" x-transition role="menu" aria-label="Menu akun"
                    class="absolute right-0 top-full mt-2 w-52 bg-ink-900 border border-wine-800 rounded-2xl shadow-2xl py-2 z-50">
                    <a role="menuitem" href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-wine-100 hover:text-gold-400 hover:bg-wine-800/60 transition-colors">
                        <svg class="w-4 h-4 shrink-0 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Profil
                    </a>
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
        @endauth
    </div>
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

    .rp-theme { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; color: #A9D6A1; border: 1px solid rgba(143, 201, 135, .35); background: transparent; cursor: pointer; transition: background .2s, transform .2s }
    .rp-theme:hover { background: rgba(143, 201, 135, .15); transform: rotate(12deg) }
    .rp-theme .i-sun { display: none }
    html[data-theme="dark"] .rp-theme .i-sun { display: block }
    html[data-theme="dark"] .rp-theme .i-moon { display: none }
    .rp-av { width: 32px; height: 32px; flex: none; border-radius: 50%; object-fit: cover; border: 2px solid rgba(169, 214, 161, .55); display: grid; place-items: center; background: #2D5A27; color: #fff; font: 700 13px 'Fraunces', Georgia, serif }

    :root { --rp-bg: #F4F7F6; --rp-surface: #FFFFFF; --rp-surface2: #E2ECE9; --rp-ink: #1F2937; --rp-soft: #4B5563; --rp-line: #D5E1DC; --rp-link: #2D5A27; --ochre: #C28E38; }
    html[data-theme="dark"] { --rp-bg: #0F1714; --rp-surface: #16211C; --rp-surface2: #1D2B25; --rp-ink: #E6EEEA; --rp-soft: #9DB0A8; --rp-line: #2A3B34; --rp-link: #8FC987; color-scheme: dark }

    body.bg-parchment {
        background-color: var(--rp-bg); color: var(--rp-ink); transition: background-color .3s, color .3s;
    }

    .bar { transition: height .7s cubic-bezier(.34, 1.56, .64, 1), background-color .2s; }
    .bar-col { cursor: pointer; }
    .bar-col:hover .bar, .bar-col.active .bar { background-color: var(--rp-link); }

</style>
@endpush

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-28 space-y-8">

    <!-- Banner -->
    <div class="bg-gradient-to-r from-[#1F3D1B] to-[#173014] rounded-3xl p-8 text-white shadow-lg shadow-[#1F3D1B]/20">
        <span class="text-[10px] uppercase tracking-wider bg-[#4F8F46]/40 px-3 py-1 rounded-full font-bold">Laporan Keuangan</span>
        <h2 class="text-2xl font-bold mt-3 text-white font-serif">Data Transaksi</h2>
        <p class="text-[#E2ECE9] text-xs mt-1">Pantau semua aktivitas pendapatan dan riwayat transaksi perpustakaan.</p>
    </div>

    <!-- Kartu Statistik Pendapatan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Pendapatan Hari Ini -->
        <div class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[var(--rp-surface2)] flex items-center justify-center shrink-0 border border-[#4F8F46]/30 shadow-sm text-[var(--rp-link)]">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="17" rx="3.5" />
                    <path d="M3 8.5 H21" />
                    <line x1="8" y1="2" x2="8" y2="5" stroke-linecap="round" />
                    <line x1="16" y1="2" x2="16" y2="5" stroke-linecap="round" />
                    <circle cx="14.5" cy="14.5" r="3" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-[var(--rp-soft)] font-medium">Pendapatan Hari Ini</p>
                <h3 id="stat-today" class="text-xl font-bold text-[var(--rp-ink)] mt-0.5">Rp {{ number_format($todayIncome ?? 0, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Pendapatan Bulan Ini -->
        <div class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[var(--rp-surface2)] flex items-center justify-center shrink-0 border border-[#4F8F46]/30 shadow-sm text-[var(--rp-link)]">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="17" rx="3.5" />
                    <path d="M3 8.5 H21" />
                    <circle cx="8" cy="13" r="1.2" fill="currentColor" />
                    <circle cx="12" cy="13" r="1.2" fill="currentColor" />
                    <circle cx="16" cy="13" r="1.2" fill="currentColor" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-[var(--rp-soft)] font-medium">Pendapatan Bulan Ini</p>
                <h3 id="stat-month" class="text-xl font-bold text-[var(--rp-ink)] mt-0.5">Rp {{ number_format($monthIncome ?? 0, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl p-6 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-[var(--rp-surface2)] flex items-center justify-center shrink-0 border border-[#4F8F46]/30 shadow-sm text-[var(--rp-link)]">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8">
                    <ellipse cx="12" cy="18" rx="8" ry="2.8" />
                    <path d="M4 18 V14 C4 15.5 7.5 16.8 12 16.8 C16.5 16.8 20 15.5 20 14 V18" />
                    <ellipse cx="12" cy="7" rx="8" ry="2.8" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-[var(--rp-soft)] font-medium">Total Pendapatan</p>
                <h3 id="stat-total" class="text-xl font-bold text-[var(--rp-ink)] mt-0.5">Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <!-- Grafik Pendapatan Bulanan -->
    <div class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h3 class="text-sm font-bold text-[var(--rp-ink)]">Pendapatan Bulanan</h3>
                <p class="text-[11px] text-[var(--rp-soft)] mt-0.5 flex items-center gap-1.5">
                    <span id="live-dot" class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span id="live-status">Memuat data...</span>
                </p>
            </div>
            <div class="flex items-center gap-2">
                <button id="year-prev" type="button" class="w-8 h-8 rounded-full border border-[var(--rp-line)] text-[var(--rp-soft)] hover:bg-[var(--rp-surface2)] transition text-sm cursor-pointer">&lsaquo;</button>
                <span id="year-label" class="text-xs font-bold text-[var(--rp-ink)] w-12 text-center">{{ now()->year }}</span>
                <button id="year-next" type="button" class="w-8 h-8 rounded-full border border-[var(--rp-line)] text-[var(--rp-soft)] hover:bg-[var(--rp-surface2)] transition text-sm cursor-pointer">&rsaquo;</button>
            </div>
        </div>

        <div id="chart-wrap" class="relative h-72 select-none">
            <div id="chart-grid" class="absolute inset-x-0 top-0 bottom-8 pointer-events-none"></div>
            <div id="chart-bars" class="absolute left-12 right-0 top-0 bottom-8 flex items-end gap-2 sm:gap-3"></div>
            <div id="chart-labels" class="absolute left-12 right-0 bottom-0 h-8 flex gap-2 sm:gap-3 items-center"></div>
            <div id="chart-tip" class="hidden absolute z-10 pointer-events-none bg-[#1F3D1B] text-white rounded-xl px-3 py-2 shadow-lg text-[11px] min-w-[150px]"></div>
        </div>
    </div>

    <!-- Filter & Aksi Tambahan -->
    <div class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl p-6 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center gap-3 w-full md:w-auto">
            <div class="relative w-full md:w-72">
                <input type="text" placeholder="Cari transaksi atau judul buku..." class="w-full text-xs bg-[var(--rp-surface2)] border border-[var(--rp-line)] rounded-full py-2.5 pl-4 pr-10 focus:outline-none focus:border-[var(--rp-link)] text-[var(--rp-ink)] transition">
            </div>
        </div>
        <div class="flex items-center gap-3 w-full md:w-auto justify-end">
            <a href="{{ route('admin.transactions.export') }}" target="_blank" class="px-4 py-2.5 text-xs font-semibold text-[var(--rp-ink)] bg-[var(--rp-surface2)] hover:bg-[var(--rp-line)] border border-[var(--rp-line)] rounded-full transition text-center">Export Laporan</a>
        </div>
    </div>

    <!-- Tabel Transaksi / Riwayat -->
    <div class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl p-6 shadow-sm">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-sm font-bold text-[var(--rp-ink)]">Riwayat Transaksi Masuk</h3>
            @if(isset($transactions) && $transactions->count() > 0)
                <div class="flex items-center gap-3">
                    <span id="selected-transaction-count" class="text-xs text-[var(--rp-soft)]">0 transaksi dipilih</span>
                    <form id="transaction-bulk-delete-form" method="POST" action="{{ route('admin.transactions.bulk-delete') }}">
                        @csrf
                        @method('DELETE')
                        <button id="delete-selected-transactions" type="submit" disabled
                            class="rounded-full bg-red-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50">
                            Hapus yang dipilih
                        </button>
                    </form>
                </div>
            @endif
        </div>

        @if(session('success'))
            <p class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800" role="status">{{ session('success') }}</p>
        @endif
        @if($errors->any())
            <p class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">{{ $errors->first() }}</p>
        @endif

        @if(isset($transactions) && $transactions->count() > 0)
            @php
                // Harga asli buku + kode voucher yang dipakai (dari pesanan lunas milik user & buku yang sama)
                $trxBookPrice = \App\Models\Book::whereIn('id', $transactions->pluck('book_id')->filter()->unique())->pluck('price', 'id');
                $trxVoucher = \App\Models\PaymentOrder::where('status', 'paid')
                    ->whereNotNull('voucher_code')
                    ->whereIn('user_id', $transactions->pluck('user_id')->unique())
                    ->whereIn('book_id', $transactions->pluck('book_id')->filter()->unique())
                    ->get()->keyBy(fn ($o) => $o->user_id . '-' . $o->book_id);
            @endphp
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[var(--rp-line)] text-[11px] text-[var(--rp-soft)] uppercase tracking-wider">
                            <th class="py-3 px-4 font-semibold">
                                <input id="select-all-transactions" type="checkbox" aria-label="Pilih semua transaksi"
                                    class="h-4 w-4 cursor-pointer accent-emerald-700">
                            </th>
                            <th class="py-3 px-4 font-semibold">No</th>
                            <th class="py-3 px-4 font-semibold">ID Transaksi</th>
                            <th class="py-3 px-4 font-semibold">Judul Buku / Item</th>
                            <th class="py-3 px-4 font-semibold">Penulis</th>
                            <th class="py-3 px-4 font-semibold">Peminjam</th>
                            <th class="py-3 px-4 font-semibold">Tanggal</th>
                            <th class="py-3 px-4 font-semibold text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--rp-line)] text-xs text-[var(--rp-ink)]">
                        @foreach($transactions as $index => $trx)
                            <tr class="hover:bg-[var(--rp-surface2)]/50 transition">
                                <td class="py-3.5 px-4">
                                    <input type="checkbox" name="transaction_ids[]" value="{{ $trx->id }}"
                                        form="transaction-bulk-delete-form" aria-label="Pilih transaksi TRX-{{ $trx->id }}"
                                        class="transaction-select h-4 w-4 cursor-pointer accent-emerald-700">
                                </td>
                                <td class="py-3.5 px-4 font-medium text-[var(--rp-soft)]">{{ $index + 1 }}</td>
                                <td class="py-3.5 px-4 font-mono text-[var(--rp-soft)]">#TRX-{{ $trx->id ?? ($index + 1001) }}</td>
                                <td class="py-3.5 px-4 font-bold">{{ $trx->title }}</td>
                                <td class="py-3.5 px-4 text-[var(--rp-soft)]">{{ $trx->author }}</td>
                                <td class="py-3.5 px-4">{{ $trx->user->name ?? 'Anggota Perpustakaan' }}</td>
                                <td class="py-3.5 px-4 text-[var(--rp-soft)]">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                                @php
                                    $vch   = $trxVoucher[$trx->user_id . '-' . $trx->book_id] ?? null;
                                    $orig  = (float) ($trxBookPrice[$trx->book_id] ?? 0);
                                    $paid  = (float) $trx->price;
                                    $disc  = $vch && $orig > $paid;
                                @endphp
                                <td class="py-3.5 px-4 text-right font-bold text-[var(--rp-link)]">
                                    @if($disc)
                                        <div class="text-[11px] font-medium text-[var(--rp-soft)] line-through">Rp {{ number_format($orig, 0, ',', '.') }}</div>
                                    @endif
                                    <div>{{ $paid > 0 ? 'Rp ' . number_format($paid, 0, ',', '.') : 'Gratis' }}</div>
                                    @if($disc)
                                        <div class="text-[10px] font-medium text-[var(--rp-soft)]">Voucher {{ $vch->voucher_code }}</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12 text-[var(--rp-soft)] text-xs">
                Belum ada data transaksi yang tercatat.
            </div>
        @endif
    </div>

</div>

{{-- Navbar bawah admin: satu sumber di partials/admin-bottom-nav.blade.php (tab aktif otomatis dari route) --}}
@include('partials.admin-bottom-nav')
@endsection

@push('scripts')
<script>
    document.getElementById('rp-theme')?.addEventListener('click', function () {
        var r = document.documentElement, n = r.dataset.theme === 'dark' ? 'light' : 'dark';
        r.dataset.theme = n;
        try { localStorage.setItem('rp-theme', n); } catch (e) { }
    });
</script>
<script>
    (function () {
        const form = document.getElementById('transaction-bulk-delete-form');
        if (!form) return;

        const selectAll = document.getElementById('select-all-transactions');
        const checkboxes = Array.from(document.querySelectorAll('.transaction-select'));
        const button = document.getElementById('delete-selected-transactions');
        const countLabel = document.getElementById('selected-transaction-count');

        function updateSelection() {
            const selectedCount = checkboxes.filter(checkbox => checkbox.checked).length;
            button.disabled = selectedCount === 0;
            countLabel.textContent = selectedCount + ' transaksi dipilih';
            selectAll.checked = checkboxes.length > 0 && selectedCount === checkboxes.length;
            selectAll.indeterminate = selectedCount > 0 && selectedCount < checkboxes.length;
        }

        selectAll.addEventListener('change', function () {
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            updateSelection();
        });
        checkboxes.forEach(checkbox => checkbox.addEventListener('change', updateSelection));
        form.addEventListener('submit', function (event) {
            const selectedCount = checkboxes.filter(checkbox => checkbox.checked).length;
            if (!selectedCount || !window.confirm(
                'Yakin ingin menghapus ' + selectedCount + ' transaksi terpilih secara permanen? Data yang dihapus tidak dapat dipulihkan dan laporan pendapatan akan berubah.'
            )) {
                event.preventDefault();
            }
        });

        updateSelection();
    })();
</script>
<script>
    (function () {
        const DATA_URL = "{{ \Illuminate\Support\Facades\Route::has('admin.transactions.chart') ? route('admin.transactions.chart') : url('/admin/transactions/chart-data') }}";
        const POLL_MS = 10000;
        const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const BULAN_FULL = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const NOW_YEAR = new Date().getFullYear();

        let year = NOW_YEAR;
        let months = Array.from({ length: 12 }, (_, i) => ({ month: i + 1, total: 0, count: 0 }));
        let timer = null;

        const $ = id => document.getElementById(id);
        const rupiah = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        const compact = n => {
            if (n >= 1e9) return (n / 1e9).toFixed(1).replace('.0', '') + 'M';
            if (n >= 1e6) return (n / 1e6).toFixed(1).replace('.0', '') + 'jt';
            if (n >= 1e3) return (n / 1e3).toFixed(0) + 'k';
            return String(n);
        };
        const niceMax = v => {
            if (v <= 0) return 100000;
            const p = Math.pow(10, Math.floor(Math.log10(v)));
            const f = v / p;
            return (f <= 1 ? 1 : f <= 2 ? 2 : f <= 5 ? 5 : 10) * p;
        };

        function buildSkeleton() {
            $('chart-bars').innerHTML = BULAN.map((b, i) => `
            <div class="bar-col flex-1 h-full flex items-end" data-i="${i}">
                <div class="bar w-full rounded-t-lg bg-[var(--rp-surface2)]" style="height:2px"></div>
            </div>`).join('');
            $('chart-labels').innerHTML = BULAN.map(b =>
                `<span class="flex-1 text-center text-[10px] text-[var(--rp-soft)] font-medium">${b}</span>`).join('');

            document.querySelectorAll('.bar-col').forEach(col => {
                col.addEventListener('mouseenter', () => showTip(+col.dataset.i, col));
                col.addEventListener('mousemove', () => showTip(+col.dataset.i, col));
                col.addEventListener('mouseleave', hideTip);
                col.addEventListener('click', () => showTip(+col.dataset.i, col));
            });
        }

        function render() {
            const max = niceMax(Math.max(...months.map(m => m.total)));
            const steps = 4;
            $('chart-grid').innerHTML = Array.from({ length: steps + 1 }, (_, k) => {
                const val = max - (max / steps) * k;
                const top = (k / steps) * 100;
                return `<div class="absolute left-0 right-0 flex items-center" style="top:${top}%;transform:translateY(-50%)">
                        <span class="w-10 text-[10px] text-[var(--rp-soft)] text-right pr-2">${compact(val)}</span>
                        <span class="flex-1 border-t border-dashed border-[var(--rp-line)]"></span>
                    </div>`;
            }).join('');

            document.querySelectorAll('.bar').forEach((el, i) => {
                const m = months[i];
                const isFuture = year === NOW_YEAR && m.month > new Date().getMonth() + 1;
                const pct = max ? (m.total / max) * 100 : 0;
                el.style.height = (m.total > 0 ? Math.max(pct, 2) : 0) + '%';
                el.style.minHeight = '2px';
                el.style.opacity = isFuture ? '.35' : '1';
                const isCurrent = year === NOW_YEAR && m.month === new Date().getMonth() + 1;
                el.classList.toggle('bg-[var(--rp-link)]', isCurrent);
                el.classList.toggle('bg-[var(--rp-surface2)]', !isCurrent);
            });
        }

        function showTip(i, col) {
            const m = months[i];
            const prev = i > 0 ? months[i - 1].total : null;
            let delta = '';
            if (prev !== null && prev > 0) {
                const d = ((m.total - prev) / prev) * 100;
                delta = `<div class="${d >= 0 ? 'text-emerald-300' : 'text-rose-300'} mt-1">${d >= 0 ? '▲' : '▼'} ${Math.abs(d).toFixed(0)}% vs ${BULAN[i - 1]}</div>`;
            }
            const tip = $('chart-tip');
            tip.innerHTML = `
            <div class="font-bold mb-1">${BULAN_FULL[i]} ${year}</div>
            <div class="flex justify-between gap-4"><span class="text-[#E2ECE9]">Pendapatan</span><span class="font-bold">${rupiah(m.total)}</span></div>
            <div class="flex justify-between gap-4"><span class="text-[#E2ECE9]">Transaksi</span><span class="font-bold">${m.count}</span></div>${delta}`;
            tip.classList.remove('hidden');

            const wrap = $('chart-wrap').getBoundingClientRect();
            const c = col.getBoundingClientRect();
            let left = c.left - wrap.left + c.width / 2 - tip.offsetWidth / 2;
            left = Math.max(0, Math.min(left, wrap.width - tip.offsetWidth));
            tip.style.left = left + 'px';
            tip.style.top = '0px';
            document.querySelectorAll('.bar-col').forEach(x => x.classList.remove('active'));
            col.classList.add('active');
        }
        function hideTip() {
            $('chart-tip').classList.add('hidden');
            document.querySelectorAll('.bar-col').forEach(x => x.classList.remove('active'));
        }

        async function load() {
            try {
                const res = await fetch(`${DATA_URL}?year=${year}`, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                if (!res.ok) throw new Error(res.status);
                const json = await res.json();
                months = json.months;
                render();

                if (json.stats) {
                    $('stat-today').textContent = rupiah(json.stats.today);
                    $('stat-month').textContent = rupiah(json.stats.month);
                    $('stat-total').textContent = rupiah(json.stats.total);
                }
                $('live-dot').className = 'inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse';
                $('live-status').textContent = 'Live · diperbarui ' + new Date().toLocaleTimeString('id-ID');
            } catch (e) {
                $('live-dot').className = 'inline-block w-1.5 h-1.5 rounded-full bg-rose-500';
                $('live-status').textContent = 'Gagal memuat data, mencoba lagi...';
            }
        }

        function startPolling() { stopPolling(); timer = setInterval(load, POLL_MS); }
        function stopPolling() { if (timer) clearInterval(timer); timer = null; }

        function setYear(y) {
            year = y;
            $('year-label').textContent = y;
            $('year-next').disabled = y >= NOW_YEAR;
            $('year-next').classList.toggle('opacity-40', y >= NOW_YEAR);
            load();
        }
        $('year-prev').addEventListener('click', () => setYear(year - 1));
        $('year-next').addEventListener('click', () => { if (year < NOW_YEAR) setYear(year + 1); });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) stopPolling(); else { load(); startPolling(); }
        });

        buildSkeleton();
        setYear(NOW_YEAR);
        startPolling();
    })();
</script>
@endpush