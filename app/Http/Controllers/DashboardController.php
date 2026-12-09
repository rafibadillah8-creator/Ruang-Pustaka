<?php

// app/Http/Controllers/DashboardController.php
//
// Semua angka di dashboard diambil dari database di sini (tidak ada data contoh lagi).
//
// ASUMSI KOLOM (sesuaikan kalau nama kolom kamu beda):
//   transactions : id, book_id, user_id, price, created_at   (+ opsional: status)
//   books        : id, title, author
//   users        : id, name, email, created_at, email_verified_at, role
//   vouchers     : is_active
// Query bulanan memakai MySQL (DATE_FORMAT) -> cocok dengan Laragon.

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    /**
     * Status transaksi yang dihitung sebagai pendapatan.
     * Kosongkan [] kalau semua transaksi dihitung. Kalau tabelmu punya kolom `status`
     * (mis. dari Midtrans), isi sesuai nilai di database, contoh: ['paid', 'settlement', 'success'].
     */
    protected array $paidStatuses = [];

    protected function sales()
    {
        $q = Transaction::query();

        if ($this->paidStatuses) {
            $q->whereIn('status', $this->paidStatuses);
        }

        return $q;
    }

    protected function validateBestSellerFilters(
        Request $request,
        array $rules,
        string $period,
        array $messages = []
    ): array|RedirectResponse {
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->route('admin.dashboard', ['sales_period' => $period])
                ->withErrors($validator);
        }

        return $validator->validated();
    }

    public function index(Request $request)
    {
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $weekOptions = [];
        $weekCursor = $monthStart->copy()->startOfWeek(Carbon::MONDAY);

        while ($weekCursor->lte($today)) {
            $weekStart = $weekCursor->lt($monthStart) ? $monthStart->copy() : $weekCursor->copy();
            $weekEnd = $weekCursor->copy()->endOfWeek(Carbon::SUNDAY);
            if ($weekEnd->lt($monthStart)) {
                $weekEnd = $monthStart->copy();
            }
            if ($weekEnd->gt($today)) {
                $weekEnd = $today->copy();
            }

            $weekOptions[] = [
                'value' => $weekStart->toDateString(),
                'start' => $weekStart->toDateString(),
                'end' => $weekEnd->toDateString(),
                'label' => $weekStart->translatedFormat('d M') . ' - ' . $weekEnd->translatedFormat('d M'),
            ];
            $weekCursor->addWeek();
        }

        $monthOptions = [];
        for ($month = 1; $month <= $today->month; $month++) {
            $monthDate = Carbon::create($today->year, $month, 1);
            $monthOptions[] = [
                'value' => $monthDate->format('Y-m'),
                'start' => $monthDate->toDateString(),
                'end' => $monthDate->copy()->endOfMonth()->min($today)->toDateString(),
                'label' => $monthDate->translatedFormat('F Y'),
            ];
        }

        $period = $request->query('sales_period', 'daily');
        if (!in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            return redirect()->route('admin.dashboard')
                ->withErrors(['sales_period' => 'Pilihan periode buku terlaris tidak valid.']);
        }

        if ($period === 'daily') {
            $request->merge([
                'start_date' => $request->query('start_date', $monthStart->toDateString()),
                'end_date' => $request->query('end_date', $today->toDateString()),
            ]);
            $validated = $this->validateBestSellerFilters($request, [
                'start_date' => ['required', 'date', 'before_or_equal:today'],
                'end_date' => ['required', 'date', 'after_or_equal:start_date', 'before_or_equal:today'],
            ], $period, [
                'end_date.after_or_equal' => 'Tanggal akhir harus sama dengan atau setelah tanggal awal.',
                'start_date.before_or_equal' => 'Tanggal awal tidak boleh melewati hari ini.',
                'end_date.before_or_equal' => 'Tanggal akhir tidak boleh melewati hari ini.',
            ]);
            if ($validated instanceof RedirectResponse) {
                return $validated;
            }
            $rangeStart = Carbon::parse($validated['start_date'])->startOfDay();
            $rangeEnd = Carbon::parse($validated['end_date'])->endOfDay();
            $periodLabel = $rangeStart->translatedFormat('d M Y') . ' - ' . $rangeEnd->translatedFormat('d M Y');
        } elseif ($period === 'weekly') {
            $weekValues = array_column($weekOptions, 'value');
            $defaultWeek = $weekOptions[count($weekOptions) - 1]['value'];
            $request->merge(['week_start' => $request->query('week_start', $defaultWeek)]);
            $validated = $this->validateBestSellerFilters($request, [
                'week_start' => ['required', Rule::in($weekValues)],
            ], $period, [
                'week_start.in' => 'Pilihan minggu tidak valid.',
            ]);
            if ($validated instanceof RedirectResponse) {
                return $validated;
            }
            $selectedWeek = collect($weekOptions)->firstWhere('value', $validated['week_start']);
            $rangeStart = Carbon::parse($selectedWeek['start'])->startOfDay();
            $rangeEnd = Carbon::parse($selectedWeek['end'])->endOfDay();
            $periodLabel = 'Minggu ' . $selectedWeek['label'];
        } else {
            $monthValues = array_column($monthOptions, 'value');
            $currentMonth = $today->format('Y-m');
            $request->merge(['month' => $request->query('month', $currentMonth)]);
            $validated = $this->validateBestSellerFilters($request, [
                'month' => ['required', Rule::in($monthValues)],
            ], $period, [
                'month.in' => 'Pilihan bulan tidak valid.',
            ]);
            if ($validated instanceof RedirectResponse) {
                return $validated;
            }
            $selectedMonth = collect($monthOptions)->firstWhere('value', $validated['month']);
            $rangeStart = Carbon::parse($selectedMonth['start'])->startOfDay();
            $rangeEnd = Carbon::parse($selectedMonth['end'])->endOfDay();
            $periodLabel = $selectedMonth['label'];
        }

        $revenue      = (float) $this->sales()->sum('price');
        $txCount      = $this->sales()->count();
        $activeMonths = (int) $this->sales()
            ->selectRaw("COUNT(DISTINCT DATE_FORMAT(created_at, '%Y-%m')) as c")->value('c');
        $soldTitles   = (int) $this->sales()->distinct()->count('book_id');

        $bestSellers = $this->sales()
            ->whereBetween('transactions.created_at', [$rangeStart, $rangeEnd])
            ->join('books', 'books.id', '=', 'transactions.book_id')
            ->select(
                'books.title',
                'books.author',
                DB::raw('COUNT(*) as sold'),
                DB::raw('SUM(transactions.price) as revenue')
            )
            ->groupBy('books.id', 'books.title', 'books.author')
            ->orderByDesc('sold')
            ->limit(5)
            ->get()
            ->map(fn ($r) => [
                'title'   => $r->title,
                'author'  => $r->author ?? '-',
                'sold'    => (int) $r->sold,
                'revenue' => (float) $r->revenue,
            ])->values()->all();

        // Komposisi penjualan berdasarkan Kategori Buku
        $categorySales = $this->sales()
            ->join('books', 'books.id', '=', 'transactions.book_id')
            ->leftJoin('book_category', 'books.id', '=', 'book_category.book_id')
            ->leftJoin('categories', function ($join) {
                $join->on('categories.id', '=', 'book_category.category_id')
                     ->orOn('categories.id', '=', 'books.category_id');
            })
            ->select(
                DB::raw("COALESCE(categories.name, 'Umum') as category_name"),
                DB::raw('COUNT(DISTINCT transactions.id) as sold'),
                DB::raw('SUM(transactions.price) as revenue')
            )
            ->groupBy('category_name')
            ->orderByDesc('sold')
            ->limit(6)
            ->get()
            ->map(fn ($r) => [
                'name'    => $r->category_name,
                'sold'    => (int) $r->sold,
                'revenue' => (float) $r->revenue,
            ])->values()->all();

        // Pertumbuhan Pengguna 6 bulan terakhir
        $userPerMonth = User::query()
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as c")
            ->groupBy('ym')
            ->pluck('c', 'ym');

        $labels = $usersValues = [];
        for ($m = 5; $m >= 0; $m--) {
            $d             = Carbon::now()->subMonths($m);
            $ym            = $d->format('Y-m');
            $labels[]      = $d->translatedFormat('M');
            $usersValues[] = (int) ($userPerMonth[$ym] ?? 0);
        }

        // Pendapatan & Rata-rata per transaksi bulanan selama 6 bulan terakhir
        $monthlyRevenueData = $this->sales()
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, SUM(price) as total_rev, COUNT(*) as tx_count")
            ->groupBy('ym')
            ->get()
            ->keyBy('ym');

        $revenueLabels = $revenueValues = $avgRevenueValues = [];
        for ($m = 5; $m >= 0; $m--) {
            $d                  = Carbon::now()->subMonths($m);
            $ym                 = $d->format('Y-m');
            $revenueLabels[]    = $d->translatedFormat('M');
            $item               = $monthlyRevenueData->get($ym);
            $tot                = $item ? (float) $item->total_rev : 0;
            $cnt                = $item ? (int) $item->tx_count : 0;
            $revenueValues[]    = round($tot);
            $avgRevenueValues[] = $cnt > 0 ? round($tot / $cnt) : 0;
        }

        // Daftar pengguna. Kalau mau admin tidak ikut tampil, buka komentar baris ->where di bawah.
        $users = User::query()
            // ->where('role', '!=', 'admin')
            ->latest()
            ->limit(500)
            ->get()
            ->map(fn ($u) => [
                'id'        => $u->id,
                'name'      => $u->name,
                'email'     => $u->email,
                'joined_at' => optional($u->created_at)->toDateString(),
                'role'      => (method_exists($u, 'isAdmin') && $u->isAdmin()) ? 'admin' : 'user',
            ])->all();

        return view('admin.dashboard', ['dashboard' => [
            'totals' => [
                'revenue'  => $revenue,
                'books'    => Book::count(),
                'vouchers' => Voucher::where('is_active', true)->count(),
                'users'    => User::count(),
            ],
            'avg_revenue' => [
                'transaction' => $txCount ? round($revenue / $txCount) : 0,
                'month'       => $activeMonths ? round($revenue / $activeMonths) : 0,
                'book'        => $soldTitles ? round($revenue / $soldTitles) : 0,
            ],
            'best_sellers'   => $bestSellers,
            'best_sellers_filter' => [
                'period' => $period,
                'start_date' => $period === 'daily' ? $rangeStart->toDateString() : null,
                'end_date' => $period === 'daily' ? $rangeEnd->toDateString() : null,
                'week_start' => $period === 'weekly' ? $selectedWeek['value'] : null,
                'month' => $period === 'monthly' ? $selectedMonth['value'] : null,
                'week_options' => array_map(fn ($option) => [
                    'value' => $option['value'],
                    'label' => $option['label'],
                ], $weekOptions),
                'month_options' => array_map(fn ($option) => [
                    'value' => $option['value'],
                    'label' => $option['label'],
                ], $monthOptions),
                'range_label' => $periodLabel,
            ],
            'category_sales' => $categorySales,
            'user_growth'    => [
                'labels' => $labels,
                'users'  => $usersValues,
                'period' => (now()->subMonths(5)->translatedFormat('F') . ' - ' . now()->translatedFormat('F Y')),
            ],
            'monthly_revenue' => [
                'labels' => $revenueLabels,
                'totals' => $revenueValues,
                'averages' => $avgRevenueValues,
            ],
            'users'        => $users,
        ]]);
    }
}