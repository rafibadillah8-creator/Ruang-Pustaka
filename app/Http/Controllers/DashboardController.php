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
use Illuminate\Support\Facades\DB;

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

    public function index()
    {
        $revenue      = (float) $this->sales()->sum('price');
        $txCount      = $this->sales()->count();
        $activeMonths = (int) $this->sales()
            ->selectRaw("COUNT(DISTINCT DATE_FORMAT(created_at, '%Y-%m')) as c")->value('c');
        $soldTitles   = (int) $this->sales()->distinct()->count('book_id');

        $bestSellers = $this->sales()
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