{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.rp')

@section('title', 'Ruang Pustaka - Dashboard Admin')
@section('own_skin', '1')
@section('no_back', '1')

{{-- Sisi kanan header: Dropdown profil admin (Profil & Logout) --}}
@section('nav_right')
    @include('partials.admin-nav-right')
@endsection

@push('head')
    <script>(function () { try { var t = localStorage.getItem('rp-theme'); if (!t) t = 'light'; document.documentElement.dataset.theme = t } catch (e) { } })()</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
@endpush

@php
    $t = $dashboard['totals'];
    $maxSold = max(array_column($dashboard['best_sellers'], 'sold') ?: [1]);
@endphp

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

    :root { --rp-bg: #F4F7F6; --rp-surface: #FFFFFF; --rp-surface2: #E2ECE9; --rp-card2: #EAF3EF; --rp-ink: #1F2937; --rp-soft: #4B5563; --rp-line: #D5E1DC; --rp-link: #2D5A27; --rp-mid: #4F8F46; --rp-light: #A9D6A1; --ochre: #C28E38; }
    html[data-theme="dark"] { --rp-bg: #0F1714; --rp-surface: #16211C; --rp-surface2: #1D2B25; --rp-card2: #1A2822; --rp-ink: #E6EEEA; --rp-soft: #9DB0A8; --rp-line: #2A3B34; --rp-link: #8FC987; --rp-mid: #6FB566; --rp-light: #A9D6A1; color-scheme: dark }
    body.bg-parchment { background-color: var(--rp-bg); color: var(--rp-ink); transition: background-color .3s, color .3s; }

    /* kartu gaya dashboard: sudut besar, gradasi lembut */
    .card { background: linear-gradient(180deg, var(--rp-surface), var(--rp-card2)); border: 1px solid var(--rp-line); border-radius: 1.5rem; padding: 1.25rem; box-shadow: 0 18px 30px -24px rgba(16, 40, 28, .4) }
    .c-t { margin: 0; font-size: 11px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--rp-soft) }
    .c-big { font-family: 'Fraunces', Georgia, serif; font-weight: 800; color: var(--rp-ink) }

    .stat { display: block; transition: transform .2s, border-color .2s; }
    .stat:hover { transform: translateY(-3px); border-color: var(--rp-mid); }
    .stat:hover .stat-arrow { opacity: 1; transform: translateX(0); }
    .stat-arrow { opacity: 0; transform: translateX(-4px); transition: opacity .15s, transform .15s; }

    .seg { display: inline-flex; padding: 3px; border-radius: 999px; background: var(--rp-surface2); }
    .seg button { padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 600; color: var(--rp-soft); transition: background-color .18s, color .18s; cursor: pointer; }
    .seg button[aria-pressed="true"] { background: var(--rp-surface); color: var(--rp-link); box-shadow: 0 1px 3px rgba(0,0,0,.1); }
    .seg .bs-period-link { display: inline-block; padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 600; color: var(--rp-soft); transition: background-color .18s, color .18s; }
    .seg .bs-period-link[aria-current="page"] { background: var(--rp-surface); color: var(--rp-link); box-shadow: 0 1px 3px rgba(0,0,0,.1); }
    .bs-filter-input { min-height: 38px; border: 1px solid var(--rp-line); border-radius: 10px; padding: 6px 10px; background: var(--rp-surface); color: var(--rp-ink); font-size: 12px; }
    #avg-value { transition: opacity .15s ease, transform .15s ease; }
    #avg-value.is-swapping { opacity: 0; transform: translateY(4px); }

    .chip { border: 1px solid var(--rp-line); background: var(--rp-surface); border-radius: 1rem; padding: .6rem .8rem }
    .chip small { display: block; font-size: 10px; color: var(--rp-soft) }
    .chip b { font-size: 13px; color: var(--rp-ink) }

    .bar { fill: var(--rp-mid); cursor: pointer; transition: opacity .15s; transform-box: fill-box; transform-origin: bottom; animation: rise .6s cubic-bezier(.2,.8,.2,1) both; }
    .bar.o { fill: var(--ochre); }
    .bar:hover { opacity: .75 }
    @keyframes rise { from { transform: scaleY(0); } to { transform: scaleY(1); } }
    .rank-bar { transform-origin: left; animation: grow .7s cubic-bezier(.2,.8,.2,1) both; }
    @keyframes grow { from { transform: scaleX(0); } to { transform: scaleX(1); } }
    .seg-arc { transition: opacity .15s; cursor: pointer }
    .seg-arc:hover { opacity: .75 }

    .cal { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; text-align: center; font-size: 11px; color: var(--rp-soft) }
    .cal b { font-weight: 600; font-size: 10px; opacity: .7; padding: 4px 0 }
    .cal span { padding: 5px 0; border-radius: 50%; }
    .cal .today { background: var(--rp-link); color: #fff; font-weight: 700; box-shadow: 0 6px 12px -6px rgba(45, 90, 39, .8) }
    html[data-theme="dark"] .cal .today { color: #0F1714 }
</style>
@endpush

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 pb-28 space-y-5">

    {{-- Judul + empat angka ringkasan --}}
    <section>
        <p class="text-[11px] uppercase tracking-[.18em] text-[var(--rp-soft)] font-semibold">{{ now()->translatedFormat('l, d F Y') }}</p>
        <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight leading-[1.05] mt-2 text-[var(--rp-ink)]">Ringkasan toko</h1>

        <dl class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([
                ['Total pendapatan', 'Rp ' . number_format($t['revenue'], 0, ',', '.'), route('admin.transactions.index')],
                ['Koleksi buku',     number_format($t['books']),                         route('admin.books.index')],
                ['Voucher aktif',    number_format($t['vouchers']),                      route('admin.vouchers.index')],
                ['Pengguna',         number_format($t['users']),                         route('admin.users.index')],
            ] as [$label, $value, $href])
                <a href="{{ $href }}" class="stat card">
                    <dt class="c-t flex items-center gap-1.5">{{ $label }}<span class="stat-arrow text-[var(--rp-link)]" aria-hidden="true">→</span></dt>
                    <dd class="c-big num text-xl sm:text-2xl mt-2">{{ $value }}</dd>
                </a>
            @endforeach
        </dl>
    </section>

    {{-- Baris grafik: pengguna (area), terlaris (batang ganda), komposisi (donat) --}}
    <section class="grid lg:grid-cols-12 gap-5">
        <div class="card lg:col-span-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="c-t">Pertumbuhan Pengguna</h2>
                        <p class="text-[11px] text-[var(--rp-soft)] mt-0.5">Tren 6 bulan terakhir</p>
                    </div>
                    <p id="g-delta" class="num text-[11px] font-semibold px-2.5 py-1 rounded-full bg-[var(--rp-surface2)] text-[var(--rp-link)]"></p>
                </div>
                <div class="flex items-baseline gap-2 mt-2">
                    <span id="g-value" class="c-big num text-3xl">0</span>
                    <span class="text-xs text-[var(--rp-soft)]">total pendaftar · <span id="g-label"></span></span>
                </div>
                <div class="w-full mt-2 min-h-[200px]">
                    <div id="apex-area-chart" class="w-full"></div>
                </div>
            </div>
            <div class="pt-2 border-t border-[var(--rp-line)]/50 mt-1 flex items-center justify-between text-[11px] text-[var(--rp-soft)]">
                <span id="g-trend-footer" class="flex items-center gap-1 font-medium text-[var(--rp-ink)]">
                    <svg class="w-3.5 h-3.5 text-emerald-600 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>Aktivitas meningkat bulan ini</span>
                </span>
                <span id="g-period-footer" class="text-[10px]"></span>
            </div>
        </div>

        <div class="card lg:col-span-4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="c-t">Pendapatan & Rata-rata</h2>
                        <p class="text-[11px] text-[var(--rp-soft)] mt-0.5">Total & rata-rata per bulan</p>
                    </div>
                </div>
                <div class="w-full mt-2 min-h-[190px]">
                    <div id="apex-bar-multiple-chart" class="w-full"></div>
                </div>
            </div>
            <div class="pt-2 border-t border-[var(--rp-line)]/50 mt-1 flex items-center justify-between text-[11px] text-[var(--rp-soft)]">
                <span class="flex items-center gap-1 font-medium text-[var(--rp-ink)]">
                    <svg class="w-3.5 h-3.5 text-emerald-600 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>6 bulan terakhir</span>
                </span>
                <span class="text-[10px] text-[var(--rp-soft)]">Total vs Rata-rata</span>
            </div>
        </div>

        <div class="card lg:col-span-3 flex flex-col justify-between">
            <div>
                <h2 class="c-t">Komposisi terjual</h2>
                <div class="relative mx-auto mt-2 w-full flex items-center justify-center min-h-[170px]">
                    <div id="apex-donut-chart" class="w-full"></div>
                </div>
                <ul id="d-legend" class="mt-2 space-y-1.5 text-[11px]"></ul>
            </div>
        </div>
    </section>

    {{-- Baris bawah: rata-rata pendapatan + kalender --}}
    <section class="grid lg:grid-cols-12 gap-5">
        <div class="card lg:col-span-8 flex flex-col justify-between gap-6">
            <div>
                <h2 class="c-t">Rata-rata pendapatan</h2>
                <p id="avg-value" class="c-big num text-4xl sm:text-5xl md:text-6xl mt-3 text-[var(--rp-link)]">Rp 0</p>
                <p id="avg-caption" class="text-sm text-[var(--rp-soft)] mt-2"></p>
            </div>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="seg" role="group" aria-label="Basis rata-rata">
                    <button type="button" data-basis="transaction" aria-pressed="true">Per transaksi</button>
                    <button type="button" data-basis="month" aria-pressed="false">Per bulan</button>
                    <button type="button" data-basis="book" aria-pressed="false">Per buku</button>
                </div>
                <div class="flex gap-2">
                    <div class="chip"><small>Per transaksi</small><b class="num" id="c-transaction"></b></div>
                    <div class="chip"><small>Per bulan</small><b class="num" id="c-month"></b></div>
                    <div class="chip"><small>Per buku</small><b class="num" id="c-book"></b></div>
                </div>
            </div>
        </div>

        <div class="card lg:col-span-4">
            <h2 class="c-t">{{ now()->translatedFormat('F Y') }}</h2>
            <div id="cal" class="cal mt-3"></div>
        </div>
    </section>

    {{-- Buku terlaris --}}
    @php $bestSellerFilter = $dashboard['best_sellers_filter']; @endphp
    <section aria-labelledby="bs-title" class="card space-y-4">
        <div class="flex flex-col gap-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 id="bs-title" class="font-serif text-xl sm:text-2xl font-bold text-[var(--rp-ink)]">Buku terlaris</h2>
                    <p class="text-xs text-[var(--rp-soft)] mt-1">{{ $bestSellerFilter['range_label'] }} · berdasarkan jumlah terjual</p>
                </div>
                <div class="seg" role="group" aria-label="Periode buku terlaris">
                    @foreach (['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan'] as $period => $label)
                        <a class="bs-period-link" href="{{ route('admin.dashboard', ['sales_period' => $period]) }}"
                           aria-current="{{ $bestSellerFilter['period'] === $period ? 'page' : 'false' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-end gap-3">
                <input type="hidden" name="sales_period" value="{{ $bestSellerFilter['period'] }}">
                @if ($bestSellerFilter['period'] === 'daily')
                    <label class="grid gap-1 text-[11px] font-medium text-[var(--rp-soft)]">
                        Dari tanggal
                        <input class="bs-filter-input" type="date" name="start_date" required max="{{ now()->toDateString() }}"
                               value="{{ $bestSellerFilter['start_date'] }}">
                    </label>
                    <label class="grid gap-1 text-[11px] font-medium text-[var(--rp-soft)]">
                        Sampai tanggal
                        <input class="bs-filter-input" type="date" name="end_date" required max="{{ now()->toDateString() }}"
                               value="{{ $bestSellerFilter['end_date'] }}">
                    </label>
                @elseif ($bestSellerFilter['period'] === 'weekly')
                    <label class="grid gap-1 text-[11px] font-medium text-[var(--rp-soft)]">
                        Minggu di bulan ini
                        <select class="bs-filter-input" name="week_start">
                            @foreach ($bestSellerFilter['week_options'] as $week)
                                <option value="{{ $week['value'] }}" @selected($bestSellerFilter['week_start'] === $week['value'])>{{ $week['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                @else
                    <label class="grid gap-1 text-[11px] font-medium text-[var(--rp-soft)]">
                        Bulan di tahun ini
                        <select class="bs-filter-input" name="month">
                            @foreach ($bestSellerFilter['month_options'] as $month)
                                <option value="{{ $month['value'] }}" @selected($bestSellerFilter['month'] === $month['value'])>{{ $month['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
                <button type="submit" class="rounded-xl bg-[var(--rp-link)] px-4 py-2.5 text-xs font-semibold text-white hover:opacity-90">Terapkan</button>
            </form>

            @if ($errors->any())
                <p class="text-xs text-red-600" role="alert">{{ $errors->first() }}</p>
            @endif
        </div>
        <ol class="border-t border-[var(--rp-line)] divide-y divide-[var(--rp-line)]">
            @forelse ($dashboard['best_sellers'] as $i => $b)
                <li class="grid grid-cols-[2.25rem_1fr_auto] md:grid-cols-[3rem_minmax(0,1.2fr)_minmax(0,1fr)_7rem] items-center gap-x-4 gap-y-2 py-4 px-1">
                    <span class="font-serif text-2xl sm:text-3xl font-extrabold leading-none {{ $i === 0 ? 'text-[var(--ochre)]' : 'text-[var(--rp-line)]' }}">{{ $i + 1 }}</span>
                    <div class="min-w-0">
                        <p class="font-semibold truncate text-[var(--rp-ink)]">{{ $b['title'] }}</p>
                        <p class="text-xs text-[var(--rp-soft)] truncate">{{ $b['author'] }}</p>
                    </div>
                    <div class="hidden md:block h-2 rounded-full bg-[var(--rp-surface2)] overflow-hidden" aria-hidden="true">
                        <div class="rank-bar h-full rounded-full {{ $i === 0 ? 'bg-[var(--ochre)]' : 'bg-[var(--rp-mid)]' }}"
                             style="width: {{ round($b['sold'] / $maxSold * 100) }}%; animation-delay: {{ $i * 80 }}ms"></div>
                    </div>
                    <div class="text-right">
                        <p class="num font-bold text-[var(--rp-ink)]">{{ number_format($b['sold']) }} <span class="text-xs font-medium text-[var(--rp-soft)]">terjual</span></p>
                        <p class="num text-xs text-[var(--rp-soft)]">Rp {{ number_format($b['revenue'], 0, ',', '.') }}</p>
                    </div>
                </li>
            @empty
                <li class="py-12 text-center text-sm text-[var(--rp-soft)]">Belum ada penjualan pada periode ini.</li>
            @endforelse
        </ol>
    </section>

</div>

{{-- Navbar bawah admin: satu sumber di partials/admin-bottom-nav --}}
@include('partials.admin-bottom-nav', ['active' => 'dashboard'])
@endsection

@push('scripts')
    <script>
        var D = @json($dashboard);
        var rp = new Intl.NumberFormat('id-ID');
        var NS = 'http://www.w3.org/2000/svg';
        var COLORS = ['#2D5A27', '#4F8F46', '#A9D6A1', '#C28E38', '#6F7F5E'];

        /* Rata-rata pendapatan */
        (function () {
            var val = document.getElementById('avg-value'), cap = document.getElementById('avg-caption');
            var CAPTIONS = {
                transaction: 'Total pendapatan ÷ jumlah transaksi',
                month: 'Total pendapatan ÷ jumlah bulan yang memiliki transaksi',
                book: 'Total pendapatan ÷ jumlah judul buku yang terjual'
            };
            ['transaction', 'month', 'book'].forEach(function (k) {
                document.getElementById('c-' + k).textContent = 'Rp ' + rp.format(D.avg_revenue[k]);
            });
            function show(basis) {
                val.classList.add('is-swapping');
                setTimeout(function () {
                    val.textContent = 'Rp ' + rp.format(D.avg_revenue[basis]);
                    cap.textContent = CAPTIONS[basis];
                    val.classList.remove('is-swapping');
                }, 130);
                document.querySelectorAll('[data-basis]').forEach(function (b) {
                    b.setAttribute('aria-pressed', b.dataset.basis === basis ? 'true' : 'false');
                });
            }
            document.querySelectorAll('[data-basis]').forEach(function (b) {
                b.addEventListener('click', function () { show(b.dataset.basis); });
            });
            show('transaction');
        })();

        /* Grafik Area Stacked Pengguna & Pembeli Aktif (Shadcn/Recharts Stacked Style) */
        (function () {
            var ug = D.user_growth || {};
            var L = ug.labels || [];
            var usersData = ug.users || ug.values || [];
            var buyersData = ug.buyers || [];
            var chartEl = document.querySelector('#apex-area-chart');
            var out = document.getElementById('g-value');
            var lab = document.getElementById('g-label');
            var delta = document.getElementById('g-delta');
            var periodEl = document.getElementById('g-period-footer');
            if (!chartEl || !L.length) return;

            var n = L.length;
            var isDark = document.documentElement.dataset.theme === 'dark';

            if (periodEl && ug.period) {
                periodEl.textContent = ug.period;
            }

            // Update badge nilai terbaru default
            function updateTopMetrics(idx) {
                var currentVal = usersData[idx] || 0;
                var currentLabel = L[idx] || '';
                if (out) out.textContent = rp.format(currentVal);
                if (lab) lab.textContent = currentLabel;

                if (delta) {
                    if (idx > 0 && usersData[idx - 1] > 0) {
                        var dd = Math.round(((currentVal - usersData[idx - 1]) / usersData[idx - 1]) * 100);
                        delta.textContent = (dd >= 0 ? '+' : '') + dd + '% vs bulan lalu';
                        delta.style.display = '';
                    } else if (idx > 0 && usersData[idx - 1] === 0 && currentVal > 0) {
                        delta.textContent = '+100% vs bulan lalu';
                        delta.style.display = '';
                    } else {
                        delta.textContent = '';
                        delta.style.display = 'none';
                    }
                }
            }
            updateTopMetrics(n - 1);

            // Recharts / Shadcn Stacked Area Colors: Primary Emerald (#2D5A27 / #4F8F46) & Warm Accent (#D97706)
            var seriesData = [
                {
                    name: 'Pembeli Aktif',
                    data: buyersData.length ? buyersData : usersData.map(function(v) { return Math.max(0, Math.round(v * 0.5)); })
                },
                {
                    name: 'Pengguna Terdaftar',
                    data: usersData
                }
            ];

            var options = {
                series: seriesData,
                chart: {
                    type: 'area',
                    stacked: true, // Stacked Area Chart sesuai Recharts
                    height: 200,
                    fontFamily: 'Plus Jakarta Sans, sans-serif',
                    toolbar: { show: false },
                    zoom: { enabled: false },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800,
                        animateGradually: {
                            enabled: true,
                            delay: 150
                        },
                        dynamicAnimation: {
                            enabled: true,
                            speed: 350
                        }
                    },
                    events: {
                        mouseMove: function(event, chartContext, config) {
                            if (config.dataPointIndex >= 0) {
                                updateTopMetrics(config.dataPointIndex);
                            }
                        },
                        mouseLeave: function() {
                            updateTopMetrics(n - 1);
                        }
                    }
                },
                colors: ['#D97706', '#2D5A27'], // Layer 1 (Amber / Emas) + Layer 2 (Forest Green)
                dataLabels: {
                    enabled: false // Matikan kotak angka 0 0 0 yang menumpuk di atas titik
                },
                stroke: {
                    curve: 'smooth', // Lengkungan gunung halus
                    width: 2.5
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.55,
                        opacityTo: 0.15,
                        stops: [0, 95, 100]
                    }
                },
                markers: {
                    size: 0,
                    hover: {
                        size: 4,
                        sizeOffset: 2
                    }
                },
                grid: {
                    borderColor: isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)',
                    strokeDashArray: 3,
                    yaxis: { lines: { show: true } },
                    xaxis: { lines: { show: false } },
                    padding: { top: 0, right: 8, bottom: 0, left: 8 }
                },
                xaxis: {
                    categories: L,
                    labels: {
                        style: {
                            colors: 'var(--rp-soft)',
                            fontSize: '10px',
                            fontWeight: 500
                        },
                        formatter: function(val) {
                            return (val || '').slice(0, 3); // Format 3 huruf seperti tickFormatter={(value) => value.slice(0, 3)}
                        }
                    },
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    tooltip: { enabled: false }
                },
                yaxis: {
                    show: true,
                    labels: {
                        style: {
                            colors: 'var(--rp-soft)',
                            fontSize: '10px'
                        },
                        formatter: function(val) {
                            return Math.round(val);
                        }
                    },
                    min: 0,
                    forceNiceScale: true
                },
                legend: {
                    show: true,
                    position: 'top',
                    horizontalAlign: 'right',
                    offsetY: -6,
                    fontSize: '11px',
                    fontFamily: 'Plus Jakarta Sans',
                    markers: {
                        radius: 12,
                        width: 8,
                        height: 8,
                        offsetX: -2
                    },
                    labels: {
                        colors: 'var(--rp-soft)'
                    },
                    itemMargin: {
                        horizontal: 8,
                        vertical: 0
                    }
                },
                tooltip: {
                    theme: isDark ? 'dark' : 'light',
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: function(val) {
                            return rp.format(val) + ' orang';
                        }
                    }
                }
            };

            var areaChart = new ApexCharts(chartEl, options);
            areaChart.render();
        })();

        /* Bar Chart Multiple: Pendapatan Total vs Rata-rata per Bulan (Shadcn / Recharts Bar Multiple Style) */
        (function () {
            var mr = D.monthly_revenue || {};
            var L = mr.labels || ['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'];
            var totals = mr.totals || [];
            var averages = mr.averages || [];
            var barEl = document.querySelector('#apex-bar-multiple-chart');
            if (!barEl) return;

            var isDark = document.documentElement.dataset.theme === 'dark';

            var options = {
                series: [
                    {
                        name: 'Total Pendapatan',
                        data: totals
                    },
                    {
                        name: 'Rata-rata Transaksi',
                        data: averages
                    }
                ],
                chart: {
                    type: 'bar',
                    height: 190,
                    fontFamily: 'Plus Jakarta Sans, sans-serif',
                    toolbar: { show: false },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 700
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        borderRadius: 4, // radius rounded pada ujung bar persis Recharts
                        borderRadiusApplication: 'end'
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                // Dua warna khas Shadcn Bar Multiple (Primary Forest Green & Aksen Gold Ochre)
                colors: ['#2D5A27', '#C28E38'],
                xaxis: {
                    categories: L,
                    labels: {
                        style: {
                            colors: 'var(--rp-soft)',
                            fontSize: '10px',
                            fontWeight: 500
                        },
                        formatter: function(val) {
                            return (val || '').slice(0, 3);
                        }
                    },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    show: true,
                    labels: {
                        style: {
                            colors: 'var(--rp-soft)',
                            fontSize: '10px'
                        },
                        formatter: function(val) {
                            if (val >= 1000000) return (val / 1000000).toFixed(1) + 'jt';
                            if (val >= 1000) return (val / 1000).toFixed(0) + 'k';
                            return rp.format(val);
                        }
                    }
                },
                grid: {
                    borderColor: isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)',
                    strokeDashArray: 3,
                    yaxis: { lines: { show: true } },
                    xaxis: { lines: { show: false } },
                    padding: { top: 0, right: 8, bottom: 0, left: 8 }
                },
                legend: {
                    show: true,
                    position: 'top',
                    horizontalAlign: 'right',
                    offsetY: -6,
                    fontSize: '10px',
                    fontFamily: 'Plus Jakarta Sans',
                    markers: {
                        radius: 12,
                        width: 7,
                        height: 7
                    },
                    labels: {
                        colors: 'var(--rp-soft)'
                    }
                },
                tooltip: {
                    theme: isDark ? 'dark' : 'light',
                    y: {
                        formatter: function (val) {
                            return 'Rp ' + rp.format(val);
                        }
                    }
                }
            };

            var barChart = new ApexCharts(barEl, options);
            barChart.render();
        })();

        /* Donut ApexCharts Komposisi Penjualan Kategori */
        (function () {
            var cats = D.category_sales && D.category_sales.length ? D.category_sales : (D.best_sellers || []);
            var chartEl = document.querySelector('#apex-donut-chart');
            var legEl = document.getElementById('d-legend');
            if (!chartEl) return;

            if (!cats.length || cats.every(function (c) { return !c.sold; })) {
                chartEl.innerHTML = '<p class="text-xs text-[var(--rp-soft)] py-8 text-center">Belum ada penjualan kategori.</p>';
                if (legEl) legEl.innerHTML = '';
                return;
            }

            var series = cats.map(function (c) { return c.sold; });
            var labels = cats.map(function (c) { return c.name || c.title; });
            var totalSold = series.reduce(function (a, b) { return a + b; }, 0);
            var isDark = document.documentElement.dataset.theme === 'dark';

            // Palet warna bervariasi harmonis dengan tema Ruang Pustaka (Forest Green, Gold/Amber, Warm Ochre, Terracotta, Teal Sage, Soft Olive)
            var themeColors = [
                '#2D5A27', // Forest Green (Warna primer brand)
                '#D97706', // Warm Amber / Emas Pustaka
                '#0D9488', // Deep Teal / Hijau Samudra
                '#C2410C', // Warm Terracotta / Tembikar
                '#4F8F46', // Fresh Foliage Green
                '#854D0E', // Antique Bronze
                '#059669', // Emerald Gem
                '#9A3412'  // Rust Ochre
            ];

            var options = {
                series: series,
                labels: labels,
                chart: {
                    type: 'donut',
                    width: '100%',
                    height: 180,
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800,
                        animateGradually: {
                            enabled: true,
                            delay: 150
                        },
                        dynamicAnimation: {
                            enabled: true,
                            speed: 350
                        }
                    }
                },
                colors: themeColors,
                stroke: {
                    width: 2,
                    colors: [isDark ? '#16211C' : '#FFFFFF']
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: false
                },
                tooltip: {
                    theme: isDark ? 'dark' : 'light',
                    y: {
                        formatter: function (val) {
                            var pct = totalSold ? Math.round((val / totalSold) * 100) : 0;
                            return rp.format(val) + ' terjual (' + pct + '%)';
                        }
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '72%',
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '11px',
                                    fontFamily: 'Plus Jakarta Sans',
                                    color: 'var(--rp-soft)',
                                    offsetY: -3
                                },
                                value: {
                                    show: true,
                                    fontSize: '22px',
                                    fontFamily: 'Fraunces, Georgia, serif',
                                    fontWeight: 800,
                                    color: 'var(--rp-ink)',
                                    offsetY: 2,
                                    formatter: function (val) {
                                        return rp.format(val);
                                    }
                                },
                                total: {
                                    show: true,
                                    showAlways: true,
                                    label: 'terjual',
                                    fontSize: '10px',
                                    fontFamily: 'Plus Jakarta Sans',
                                    color: 'var(--rp-soft)',
                                    formatter: function () {
                                        return rp.format(totalSold);
                                    }
                                }
                            }
                        }
                    }
                }
            };

            var donutChart = new ApexCharts(chartEl, options);
            donutChart.render();

            // Render Legend List Kategori di bawah Donut
            if (legEl) {
                var legHtml = '';
                cats.forEach(function (c, i) {
                    var col = themeColors[i % themeColors.length];
                    var pct = totalSold ? Math.round((c.sold / totalSold) * 100) : 0;
                    legHtml += '<li class="flex items-center gap-2 min-w-0">' +
                               '<i class="w-2.5 h-2.5 rounded-full shrink-0" style="background:' + col + '"></i>' +
                               '<span class="truncate flex-1 text-[var(--rp-soft)]" title="' + (c.name || c.title) + '">' + (c.name || c.title) + '</span>' +
                               '<b class="num text-[var(--rp-ink)]">' + pct + '%</b>' +
                               '</li>';
                });
                legEl.innerHTML = legHtml;
            }
        })();

        /* Kalender bulan ini */
        (function () {
            var now = new Date(), y = now.getFullYear(), m = now.getMonth();
            var first = (new Date(y, m, 1).getDay() + 6) % 7, days = new Date(y, m + 1, 0).getDate();
            var html = ['S', 'S', 'R', 'K', 'J', 'S', 'M'].map(function (d) { return '<b>' + d + '</b>'; }).join('');
            for (var i = 0; i < first; i++) html += '<span></span>';
            for (var d = 1; d <= days; d++) html += '<span' + (d === now.getDate() ? ' class="today"' : '') + '>' + d + '</span>';
            document.getElementById('cal').innerHTML = html;
        })();
    </script>
@endpush