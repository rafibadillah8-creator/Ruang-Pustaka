<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Voucher;
use App\Models\Transaction;
use App\Models\PaymentOrder;
use App\Models\Review; // TAMBAHAN: Untuk mengakses model Review
use Carbon\Carbon;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeSettingController;
use App\Http\Middleware\ResolveBookSlug;
use App\Http\Controllers\Auth\GoogleController;

/*
|--------------------------------------------------------------------------
| Web Routes - Ruang Pustaka
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama (Admin diarahkan ke Dashboard, User/Tamu ke Welcome)
Route::get('/', function () {
    if (Auth::check() && Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    $popularBooks = class_exists(Book::class) ? Book::latest()->take(10)->get() : collect();
    $newBooks = class_exists(Book::class) ? Book::where('created_at', '>=', Carbon::now()->subHours(24))->latest()->get() : collect();
    $categories = class_exists(Category::class) ? Category::has('books')->with(['books' => fn($q) => $q->latest()])->get() : collect();

    // 1. DATA DINAMIS STATISTIK (Dihitung dari database)
    $totalBooks = class_exists(Book::class) ? Book::count() : 0;
    $totalUsers = class_exists(User::class) ? User::count() : 0;

    // 2. DATA DINAMIS TESTIMONI (2 Ulasan bintang 5 terbaru)
    $testimonials = class_exists(Review::class) ? Review::where('rating', 5)->latest()->take(2)->get() : collect();

    // Ambil SEMUA voucher yang masih aktif, belum expired, dan kuota pemakaiannya belum habis.
    // Voucher pertama tampil di banner; jika lebih dari satu, view menampilkan tombol "Lihat semua voucher".
    $activeVouchers = class_exists(Voucher::class)
        ? Voucher::where('is_active', true)
            ->where(function ($q) {
                // whereDate: voucher yang "berlaku hingga" hari ini tetap valid sampai hari berakhir
                $q->whereNull('expires_at')->orWhereDate('expires_at', '>=', Carbon::today());
            })
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhereColumn('used_count', '<', 'usage_limit');
            })
            ->latest()
            ->get()
        : collect();

    $activeVoucher = $activeVouchers->first();

    $publishers = class_exists(Book::class)
        ? Book::whereNotNull('publisher')
            ->where('publisher', '!=', '')
            ->distinct()
            ->orderBy('publisher')
            ->take(11)
            ->pluck('publisher')
        : collect();

    return view('welcome', compact('popularBooks', 'newBooks', 'categories', 'activeVoucher', 'activeVouchers', 'totalBooks', 'totalUsers', 'testimonials', 'publishers'));
})->name('home');

// Foto pengulas untuk beranda (publik; hanya melayani user yang sudah menulis ulasan)
Route::get('/ulasan/foto/{id}', function ($id) {
    // Hanya melayani foto pengguna yang pernah menulis ulasan
    abort_unless(\App\Models\Review::where('user_id', $id)->exists(), 404);

    $photo = \App\Models\UserPhoto::where('user_id', $id)->first();
    abort_unless($photo, 404);

    // Ambil isi base64 dari kolom 'path' (atau 'data' jika ada)
    $payload = $photo->path ?: ($photo->data ?? null);
    abort_unless($payload, 404);

    // Hilangkan awalan data URL jika ada
    $raw = preg_replace('#^data:[^;]+;base64,#', '', (string) $payload);
    $bin = base64_decode($raw, true);
    if ($bin === false) {
        $bin = (string) $payload; // cadangan jika berupa binary mentah
    }
    abort_if($bin === '', 404);

    // Deteksi MIME type secara otomatis
    $finfo = new \finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->buffer($bin) ?: 'image/jpeg';

    return response($bin, 200, [
        'Content-Type'  => $mimeType,
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->whereNumber('id')->name('reviewer.photo');

// 2. Autentikasi (Login, Register, Logout)
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect('/');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'email' => 'Email atau password yang kamu masukkan tidak cocok.',
    ])->onlyInput('email');
});

// Login / daftar dengan Google
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
Route::get('/register', function () {
    if (Auth::check()) {
        return redirect('/');
    }
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'password' => ['required', 'confirmed'],
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    Auth::login($user);
    return redirect('/');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// 2b. Profil User (ditangani ProfileController)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::get('/profile/foto/{id}', [ProfileController::class, 'showPhoto'])->name('profile.photo.show');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// 2c. Daftar Buku Saya (Buku yang sudah dibeli / diakses user)
Route::get('/my-books', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $bookIds = Transaction::where('user_id', Auth::id())
        ->whereNotNull('book_id')
        ->pluck('book_id')
        ->merge(
            PaymentOrder::where('user_id', Auth::id())
                ->where('status', 'paid')
                ->pluck('book_id')
        )
        ->unique()
        ->values();

    $search = trim((string) request()->query('search', ''));
    $selectedCategoryId = request()->query('category');
    request()->validate([
        'search' => ['nullable', 'string', 'max:100'],
        'category' => ['nullable', 'integer', 'exists:categories,id'],
    ]);

    $ownedBooks = Book::whereIn('id', $bookIds);
    $totalOwnedBooks = (clone $ownedBooks)->count();

    $categories = Category::query()
        ->whereIn('id', Book::whereIn('id', $bookIds)->select('category_id'))
        ->orWhereHas('books', fn ($query) => $query->whereIn('books.id', $bookIds))
        ->orderBy('name')
        ->get();

    $query = (clone $ownedBooks)->with(['categories', 'category']);

    if ($selectedCategoryId) {
        $query->where(function ($categoryQuery) use ($selectedCategoryId) {
            $categoryQuery->where('category_id', $selectedCategoryId)
                ->orWhereHas('categories', fn ($relatedCategories) => $relatedCategories->where('categories.id', $selectedCategoryId));
        });
    }

    if ($search !== '') {
        $query->where(function ($searchQuery) use ($search) {
            $searchQuery->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")
                ->orWhere('publisher', 'like', "%{$search}%");
        });
    }

    $books = $query->latest()->paginate(18)->withQueryString();
    $selectedCategory = $categories->firstWhere('id', (int) $selectedCategoryId);

    return view('user.bukusaya', compact(
        'books',
        'categories',
        'search',
        'selectedCategory',
        'selectedCategoryId',
        'totalOwnedBooks'
    ));
})->name('books.myBooks');

// Wishlist
Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->middleware('auth')->name('wishlist.index');
Route::post('/wishlist/{book}', [\App\Http\Controllers\WishlistController::class, 'toggle'])->middleware('auth')->name('wishlist.toggle');

// Reviews
Route::post('/books/{book}/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->middleware('auth')->name('reviews.store');
Route::delete('/reviews/{id}', [\App\Http\Controllers\ReviewController::class, 'destroy'])->middleware('auth')->name('reviews.destroy');

// 3. Admin Dashboard & Manajemen Buku
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

Route::get('/admin/transactions', function () {
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        return redirect()->route('home');
    }

    $todayIncome = class_exists(Transaction::class) ? Transaction::whereDate('created_at', Carbon::today())->sum('price') : 0;
    $monthIncome = class_exists(Transaction::class) ? Transaction::whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->sum('price') : 0;
    $totalIncome = class_exists(Transaction::class) ? Transaction::sum('price') : 0;
    $transactions = class_exists(Transaction::class) ? Transaction::latest()->get() : collect();

    return view('admin.transactions', compact('todayIncome', 'monthIncome', 'totalIncome', 'transactions'));
})->middleware(['auth', 'admin'])->name('admin.transactions.index');

Route::delete('/admin/transactions/bulk-delete', function (Request $request) {
    $validated = $request->validate([
        'transaction_ids' => ['required', 'array', 'min:1'],
        'transaction_ids.*' => ['required', 'integer', 'distinct', 'exists:transactions,id'],
    ], [
        'transaction_ids.required' => 'Pilih setidaknya satu transaksi untuk dihapus.',
        'transaction_ids.min' => 'Pilih setidaknya satu transaksi untuk dihapus.',
        'transaction_ids.*.exists' => 'Salah satu transaksi yang dipilih sudah tidak tersedia.',
    ]);

    $deletedCount = Transaction::whereIn('id', $validated['transaction_ids'])->delete();

    return redirect()->route('admin.transactions.index')
        ->with('success', "{$deletedCount} transaksi berhasil dihapus. Laporan pendapatan telah diperbarui.");
})->middleware(['auth', 'admin'])->name('admin.transactions.bulk-delete');

Route::get('/admin/transactions/export', function () {
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        return redirect()->route('home');
    }
    return app(\App\Http\Controllers\TransactionExportController::class)->exportPdf();
})->middleware(['auth', 'admin'])->name('admin.transactions.export');

// Data grafik pendapatan bulanan (dipanggil otomatis oleh halaman Kelola Transaksi tiap beberapa detik)
Route::get('/admin/transactions/chart-data', function (Request $request) {
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    $year = (int) $request->query('year', Carbon::now()->year);

    // Transaksi hanya dicatat setelah Midtrans mengonfirmasi lunas (PaymentOrderFulfillment),
    // jadi seluruh isi tabel transactions sudah merupakan pembayaran yang benar-benar masuk.
    // Dikelompokkan di PHP agar jalan di MySQL maupun SQLite.
    $perMonth = Transaction::whereYear('created_at', $year)
        ->get(['price', 'created_at'])
        ->groupBy(fn ($t) => (int) $t->created_at->format('n'));

    $months = collect(range(1, 12))->map(fn ($m) => [
        'month' => $m,
        'total' => (int) round(optional($perMonth->get($m))->sum('price') ?? 0),
        'count' => optional($perMonth->get($m))->count() ?? 0,
    ])->values();

    return response()->json([
        'months' => $months,
        'stats'  => [
            'today' => (int) round(Transaction::whereDate('created_at', Carbon::today())->sum('price')),
            'month' => (int) round(Transaction::whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->sum('price')),
            'total' => (int) round(Transaction::sum('price')),
        ],
    ]);
})->middleware(['auth', 'admin'])->name('admin.transactions.chart');

// Rute Admin Grup (Kategori, JSON Data Buku, dan CRUD Buku Admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/books', [BookController::class, 'adminIndex'])->name('books.index');
    Route::get('/books/manage', [BookController::class, 'manage'])->name('books.manage');
    Route::get('/users', [UserController::class, 'adminIndex'])->name('users.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{id}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::post('/categories/ajax', [CategoryController::class, 'storeAjax'])->name('categories.store.ajax');
    Route::delete('/categories/{id}/ajax', [CategoryController::class, 'destroyAjax'])->name('categories.destroy.ajax');
    Route::get('/books/{id}/json', [BookController::class, 'getJsonData'])->name('books.json');

    // Teks banner beranda
    Route::get('/settings/home', [HomeSettingController::class, 'edit'])->name('settings.home');
    Route::put('/settings/home', [HomeSettingController::class, 'update'])->name('settings.home.update');
});

// 3b. Admin - Manajemen Voucher
Route::get('/admin/vouchers', function () {
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        return redirect()->route('home');
    }
    $vouchers = class_exists(Voucher::class) ? Voucher::latest()->paginate(10) : collect();
    return view('admin.vouchers.index', compact('vouchers'));
})->middleware(['auth', 'admin'])->name('admin.vouchers.index');

Route::get('/admin/vouchers/create', function () {
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        return redirect()->route('home');
    }
    $books = class_exists(Book::class) ? Book::all() : collect();
    return view('admin.vouchers.create', compact('books'));
})->middleware(['auth', 'admin'])->name('admin.vouchers.create');

Route::post('/admin/vouchers', function (Request $request) {
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        return redirect()->route('home');
    }

    $request->validate([
        'code' => 'required|string|max:50|unique:vouchers,code',
        'type' => 'required|in:percentage,fixed',
        'value' => 'required|numeric|min:0',
        'scope' => 'required|in:all,specific',
        'books' => 'nullable|array',
        'usage_limit' => 'nullable|integer|min:1',
        'per_user_limit' => 'nullable|integer|min:1',
        'expires_at' => 'nullable|date|after_or_equal:today',
    ], [
        'expires_at.after_or_equal' => 'Tanggal kadaluarsa tidak boleh sebelum tanggal hari ini.',
    ]);

    $data = $request->except(['books']);
    $data['code'] = strtoupper($request->code);
    $data['is_active'] = true;
    $data['used_count'] = 0;
    // Simpan akhir hari (23:59:59) agar voucher berlaku penuh sampai tanggal yang dipilih
    if ($request->filled('expires_at')) {
        $data['expires_at'] = Carbon::parse($request->expires_at)->endOfDay();
    } else {
        $data['expires_at'] = null;
    }

    $voucher = Voucher::create($data);
    $voucher->is_active = true;
    $voucher->save();

    if ($request->scope === 'specific' && $request->has('books')) {
        $voucher->books()->sync($request->books);
    }

    return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil dibuat!');
})->middleware(['auth', 'admin'])->name('admin.vouchers.store');

Route::get('/admin/vouchers/{id}/edit', function ($id) {
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        return redirect()->route('home');
    }
    $voucher = Voucher::with('books')->findOrFail($id);
    $books = class_exists(Book::class) ? Book::all() : collect();
    return view('admin.vouchers.edit', compact('voucher', 'books'));
})->middleware(['auth', 'admin'])->name('admin.vouchers.edit');

Route::put('/admin/vouchers/{id}', function (Request $request, $id) {
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        return redirect()->route('home');
    }

    $voucher = Voucher::findOrFail($id);

    $request->validate([
        'code' => 'required|string|max:50|unique:vouchers,code,' . $voucher->id,
        'type' => 'required|in:percentage,fixed',
        'value' => 'required|numeric|min:0',
        'scope' => 'required|in:all,specific',
        'books' => 'nullable|array',
        'usage_limit' => 'nullable|integer|min:1',
        'per_user_limit' => 'nullable|integer|min:1',
        'expires_at' => [
            'nullable',
            'date',
            function ($attribute, $value, $fail) use ($voucher) {
                $original = $voucher->expires_at?->format('Y-m-d');
                if ($value !== $original && Carbon::parse($value)->lt(Carbon::today())) {
                    $fail('Tanggal kadaluarsa tidak boleh sebelum tanggal hari ini.');
                }
            },
        ],
    ]);

    $data = $request->except(['books']);
    $data['code'] = strtoupper($request->code);
    $data['is_active'] = $request->boolean('is_active');
    // Simpan akhir hari (23:59:59) agar voucher berlaku penuh sampai tanggal yang dipilih
    if ($request->filled('expires_at')) {
        $data['expires_at'] = Carbon::parse($request->expires_at)->endOfDay();
    } else {
        $data['expires_at'] = null;
    }

    $voucher->update($data);
    $voucher->is_active = $request->boolean('is_active');
    $voucher->save();

    if ($request->scope === 'specific') {
        $voucher->books()->sync($request->books ?? []);
    } else {
        $voucher->books()->detach();
    }

    return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil diperbarui!');
})->middleware(['auth', 'admin'])->name('admin.vouchers.update');

Route::delete('/admin/vouchers/{id}', function ($id) {
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        return redirect()->route('home');
    }
    $voucher = Voucher::findOrFail($id);
    $voucher->books()->detach();
    $voucher->delete();
    return redirect()->route('admin.vouchers.index')->with('success', 'Voucher berhasil dihapus!');
})->middleware(['auth', 'admin'])->name('admin.vouchers.destroy');


// 4. Katalog Buku & Interaksi User (Reader & Transaksi)
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::post('/books/penerbit', [BookController::class, 'filterByPublisher'])->name('books.filterPublisher');

// Rute JSON untuk autocomplete search bar di navbar
Route::get('/books/search-suggestions', [BookController::class, 'searchSuggestions'])->name('books.searchSuggestions');

// Cover & PDF yang disimpan di database (tabel book_files)
Route::get('/books/{id}/cover', [BookController::class, 'cover'])->name('books.cover');
Route::get('/books/{id}/pdf', [BookController::class, 'pdf'])->name('books.pdf');
Route::get('/books/{id}/preview-pdf', [BookController::class, 'previewPdf'])->name('books.previewPdf');

// Rute ambil Snap Token Midtrans (dipanggil AJAX sebelum popup pembayaran muncul)
Route::post('/books/{id}/snap-token', [PaymentController::class, 'getSnapToken'])->middleware('auth')->name('payment.snapToken');
Route::post('/books/{id}/claim-voucher', [PaymentController::class, 'claimWithVoucher'])->middleware('auth')->name('payment.claimVoucher');

// Rute callback dari Midtrans setelah pembayaran selesai (finish/unfinish/error)
Route::get('/books/{id}/payment-callback', [PaymentController::class, 'paymentCallback'])->name('payment.callback');

// Rute parameter dinamis diletakkan di bawah rute statis seperti /books/search-suggestions
// {id} di sini boleh berisi slug (mis. atomic-habit) atau ID lama; ResolveBookSlug mengubahnya jadi ID untuk controller.
Route::get('/books/{id}', [BookController::class, 'show'])
    ->middleware(ResolveBookSlug::class . ':books.show')
    ->name('books.show');

// Rute Proses Pembelian / Akses Instan Buku
Route::post('/books/{id}/buy', [BookController::class, 'processBuy'])->middleware('auth')->name('books.processBuy');

// Rute klaim buku gratis (user konfirmasi dulu, lalu buku masuk ke "Buku Saya" tanpa payment gateway)
Route::post('/books/{id}/claim', [BookController::class, 'claim'])->middleware('auth')->name('books.claim');

// Rute cek status pembayaran ke Midtrans (untuk pembayaran yang lunas setelah popup ditutup)
Route::post('/books/{id}/check-payment', [BookController::class, 'checkPayment'])->middleware('auth')->name('books.checkPayment');

// SEMENTARA - halaman diagnosa pembayaran. Hapus route ini kalau masalah sudah selesai.
// Hanya aktif di environment "local" dan untuk user yang sedang login.
// Rute Membaca E-Book Langsung di Website (Protected Reader)
Route::get('/books/{id}/read', [UserController::class, 'readBook'])
    ->middleware(ResolveBookSlug::class . ':books.read')
    ->name('books.read');

// Rute Apply Kode Voucher (dipakai user di halaman detail buku)
Route::post('/voucher/apply', [VoucherController::class, 'apply'])->name('voucher.apply');