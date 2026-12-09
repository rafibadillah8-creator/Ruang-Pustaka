<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookFile;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Voucher;
use App\Models\PaymentOrder;
use App\Services\MidtransGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Exception;
use Midtrans\Snap;

class BookController extends Controller
{
    public function filterByPublisher(Request $request)
    {
        $data = $request->validate([
            'publisher' => ['required', 'string', 'max:255'],
        ]);

        session(['catalog_publisher' => trim($data['publisher'])]);

        return redirect()->route('books.index');
    }

    public function index(Request $request)
    {
        if ($request->boolean('reset')) {
            session()->forget('catalog_publisher');
            return redirect()->route('books.index');
        }

        $query = Book::with('categories');

        // 0. Filter Berdasarkan Penerbit (disimpan di session agar URL tetap bersih tanpa ID/slug)
        $selectedPublisher = $request->filled('publisher')
            ? trim((string) $request->input('publisher'))
            : session('catalog_publisher');

        if (!empty($selectedPublisher)) {
            $query->where('publisher', $selectedPublisher);
        }

        // 1. Pencarian (Judul atau Penulis)
        $search = $request->input('search', $request->input('q'));
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // 2. Filter Berdasarkan Kategori (bisa slug atau ID, prioritaskan slug 'category')
        $catParam = $request->input('category', $request->input('category_id'));
        $selectedCategory = null;

        if (!empty($catParam)) {
            $selectedCategory = Category::findByKey((string) $catParam);
            if ($selectedCategory) {
                $query->whereHas('categories', function($q) use ($selectedCategory) {
                    $q->where('categories.id', $selectedCategory->id);
                });
            } else {
                // Fallback pencarian nama jika bukan slug/ID
                $query->whereHas('categories', function($q) use ($catParam) {
                    $q->where('categories.name', 'like', "%{$catParam}%");
                });
            }
        }

        // 3. Pengurutan Data
        switch ($request->sort) {
            case 'popular':
            case 'populer':
                $query->latest(); // Fallback aman jika kolom views belum dimigrasi
                break;
            case 'harga_tertinggi':
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'harga_terendah':
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'terbaru':
            case 'latest':
            default:
                $query->latest();
                break;
        }

        /** @var \Illuminate\Pagination\LengthAwarePaginator $books */
        $books = $query->paginate(12)->appends($request->query());

        // Ambil data kategori
        try {
            $categories = Category::all();
        } catch (\Exception $e) {
            $categories = collect();
        }

        // Ambil voucher aktif
        try {
            $activeVoucher = Voucher::where(function($q) {
                $q->where('status', 'aktif')
                  ->orWhere('is_active', true);
            })->latest()->first();
        } catch (\Exception $e) {
            $activeVoucher = null;
        }

        // Pengecekan lokasi view katalog secara dinamis
        if (view()->exists('user.books.index')) {
            $viewName = 'user.books.index';
        } elseif (view()->exists('books.index')) {
            $viewName = 'books.index';
        } else {
            $viewName = 'welcome';
        }

        // ID buku yang sudah dimiliki user (dibeli atau diklaim gratis), untuk lencana & tombol "Baca" di katalog
        $ownedIds = $this->ownedBookIds();

        return view($viewName, compact('books', 'categories', 'activeVoucher', 'ownedIds', 'selectedCategory', 'selectedPublisher'));
    }

    /**
     * Halaman admin "Books" (tab Books di bottom nav).
     * Memakai tampilan katalog 'books.index' (bottom nav admin sudah ada di dalamnya),
     * dengan data yang sama persis dengan index(): pencarian, filter kategori, urutan, dan daftar kategori.
     */
    public function adminIndex(Request $request)
    {
        return view('books.index', $this->index($request)->getData());
    }

    /**
     * Halaman admin "Manage" (tab Manage di bottom nav): daftar buku dengan tombol Edit dan Hapus.
     */
    public function manage(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $books = Book::query()
            ->with('categories')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                      ->orWhere('author', 'like', "%{$q}%")
                      ->orWhere('publisher', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('books.manage', [
            'books' => $books,
            'q'     => $q,
            'total' => Book::count(),
        ]);
    }

    public function searchSuggestions(Request $request)
    {
        $q = trim($request->input('q', ''));

        if ($q === '') {
            return response()->json([]);
        }

        $books = Book::with('categories')
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('author', 'like', "%{$q}%")
                      ->orWhereHas('categories', function ($cat) use ($q) {
                          $cat->where('name', 'like', "%{$q}%");
                      });
            })
            ->take(6)
            ->get()
            ->map(function ($book) {
                // cover_url (accessor di model Book) otomatis menangani path lokal maupun link luar
                $cover = $book->cover_url;

                return [
                    'id'     => $book->id,
                    'title'  => $book->title,
                    'author' => $book->author,
                    'url'    => route('books.show', $book->url_key),
                    'cover'  => $cover,
                ];
            });

        return response()->json($books);
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'publisher'      => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'categories'     => 'nullable|array',
            'categories.*'   => 'exists:categories,id',
            'category_ids'   => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cover_url'      => 'nullable|url|max:255',
            'file_pdf'       => 'nullable|file|mimes:pdf|max:30720',
            'pdf_url'        => 'nullable|url|max:255',
        ]);

        // File upload disimpan di tabel book_files (MySQL), bukan di folder storage.
        // Kolom cover_image / file_path diisi penanda 'db'.
        $coverFile = $request->file('cover_image');
        $pdfFile   = $request->file('file_pdf');

        // Cover: upload file > link URL > default
        if ($coverFile) {
            $validated['cover_image'] = 'db';
        } elseif ($request->filled('cover_url')) {
            $validated['cover_image'] = $request->input('cover_url');
        } else {
            $validated['cover_image'] = 'default_cover.jpg';
        }

        // PDF: upload file > link URL > kosong
        if ($pdfFile) {
            $validated['file_path'] = 'db';
        } elseif ($request->filled('pdf_url')) {
            $validated['file_path'] = $request->input('pdf_url');
        } else {
            $validated['file_path'] = '';
        }

        $bookData = collect($validated)
            ->except(['categories', 'category_ids', 'file_pdf', 'cover_url', 'pdf_url'])
            ->toArray();
        $categoryIds = $request->input('category_ids', $request->input('categories', []));

        if (!empty($categoryIds)) {
            $bookData['category_id'] = $categoryIds[0];
        } else {
            $firstCategory = Category::first();
            if (!$firstCategory) {
                $firstCategory = Category::create(['name' => 'Umum']);
            }
            $bookData['category_id'] = $firstCategory->id; 
        }

        $book = Book::create($bookData);

        $this->saveDbFile($book, 'cover', $coverFile);
        $this->saveDbFile($book, 'pdf', $pdfFile);

        if (!empty($categoryIds)) {
            $book->categories()->sync($categoryIds);
        }

        return redirect()->route('admin.books.manage')->with('success', 'Buku baru berhasil ditambahkan!');
    }

    public function show(Request $request, $id)
    {
        $book = Book::with('categories')->findOrFail($id);

        // Hitung jumlah dilihat secara akurat (1x per sesi per buku agar refresh tidak menggandakan)
        $viewedBooks = $request->session()->get('viewed_books', []);
        if (!in_array($book->id, $viewedBooks, true)) {
            $book->increment('views_count');
            $viewedBooks[] = $book->id;
            $request->session()->put('viewed_books', $viewedBooks);
        }

        // Ambil ukuran file PDF tanpa memuat seluruh BLOB ke memori (cek BookFile DB, lalu fallback ke storage public)
        $fileSizeBytes = BookFile::where('book_id', $book->id)
            ->where('type', 'pdf')
            ->selectRaw('OCTET_LENGTH(data) as size_bytes')
            ->value('size_bytes');
        if ($fileSizeBytes === null && $book->file_path && $book->file_path !== 'db' && Storage::disk('public')->exists($book->file_path)) {
            $fileSizeBytes = Storage::disk('public')->size($book->file_path);
        }
        $hasPdf = $fileSizeBytes !== null && (int) $fileSizeBytes > 0;
        if (!$hasPdf) {
            $fileSizeLabel = 'PDF';
        } elseif ($fileSizeBytes >= 1048576) {
            $fileSizeLabel = round($fileSizeBytes / 1048576, 1) . ' MB';
        } else {
            $fileSizeLabel = max(1, round($fileSizeBytes / 1024)) . ' KB';
        }

        $isAdmin = auth()->check() && auth()->user()->isAdmin();

        $isPurchased = false;
        
        // Jika Admin, otomatis anggap buku sudah "dibeli" / terbuka akses bacanya
        if ($isAdmin) {
            $isPurchased = true;
        } elseif (auth()->check()) {
            // Buku gratis TIDAK lagi otomatis terbuka: user harus mengklaim dulu lewat claim().
            $isPurchased = $this->userOwnsBook(auth()->id(), $book->id);
        }

        $pendingPaymentOrderId = !$isPurchased && auth()->check()
            ? PaymentOrder::where('user_id', auth()->id())
                ->where('book_id', $book->id)
                ->where('status', 'pending')
                ->latest()
                ->value('order_id')
            : null;

        // Ambil voucher aktif untuk banner slider
        try {
            $activeVoucher = Voucher::where(function($q) {
                $q->where('status', 'aktif')
                  ->orWhere('is_active', true);
            })->latest()->first();
        } catch (\Exception $e) {
            $activeVoucher = null;
        }

        if (view()->exists('user.books.show')) {
            $viewName = 'user.books.show';
        } elseif (view()->exists('books.show')) {
            $viewName = 'books.show';
        } else {
            $viewName = 'admin.books.show';
        }

        // Buku rekomendasi ("Buku yang Mungkin Kamu Suka"): 12 buku per halaman dengan pagination
        $recommendedBooks = Book::where('id', '!=', $book->id)
            ->latest()
            ->paginate(12, ['*'], 'rec_page')
            ->withQueryString();

        return view($viewName, compact('book', 'id', 'isPurchased', 'pendingPaymentOrderId', 'activeVoucher', 'fileSizeLabel', 'hasPdf', 'recommendedBooks'));
    }

    public function edit($id)
    {
        $book = Book::with('categories')->findOrFail($id);
        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    public function getJsonData($id)
    {
        $book = Book::with('categories')->findOrFail($id);
        $categories = Category::all();

        return response()->json([
            'success' => true,
            'book' => $book,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'publisher'      => 'nullable|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'categories'     => 'nullable|array',
            'categories.*'   => 'exists:categories,id',
            'category_ids'   => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'cover_image'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cover_url'      => 'nullable|url|max:255',
            'file_pdf'       => 'nullable|file|mimes:pdf|max:30720',
            'pdf_url'        => 'nullable|url|max:255',
        ]);

        $coverFile = $request->file('cover_image');
        $pdfFile   = $request->file('file_pdf');

        if ($coverFile) {
            $this->deleteLocalFile($book->cover_image);
            $validated['cover_image'] = 'db';
        } elseif ($request->filled('cover_url')) {
            $this->deleteLocalFile($book->cover_image);
            $book->files()->where('type', 'cover')->delete();
            $validated['cover_image'] = $request->input('cover_url');
        }

        if ($pdfFile) {
            $this->deleteLocalFile($book->file_path);
            $validated['file_path'] = 'db';
        } elseif ($request->filled('pdf_url')) {
            $this->deleteLocalFile($book->file_path);
            $book->files()->where('type', 'pdf')->delete();
            $validated['file_path'] = $request->input('pdf_url');
        }

        $bookData = collect($validated)
            ->except(['categories', 'category_ids', 'file_pdf', 'cover_url', 'pdf_url'])
            ->toArray();
        $book->update($bookData);

        $this->saveDbFile($book, 'cover', $coverFile);
        $this->saveDbFile($book, 'pdf', $pdfFile);

        $categoryIds = $request->input('category_ids', $request->input('categories', []));
        if (!empty($categoryIds)) {
            $book->categories()->sync($categoryIds);
        } else {
            $book->categories()->detach();
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data buku berhasil diperbarui!'
            ]);
        }

        return redirect()->route('admin.books.manage')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        // File lama yang masih di storage ikut dihapus.
        // File di database (book_files) terhapus otomatis lewat cascadeOnDelete.
        $this->deleteLocalFile($book->cover_image);
        $this->deleteLocalFile($book->file_path);

        $book->categories()->detach();
        $book->delete();

        return redirect()->route('admin.books.manage')->with('success', 'Buku berhasil dihapus!');
    }

    /**
     * Tampilkan cover yang disimpan di database.
     */
    public function cover($id)
    {
        $file = BookFile::where('book_id', $id)->where('type', 'cover')->firstOrFail();

        return response($file->data, 200, [
            'Content-Type'  => $file->mime,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * Tampilkan PDF yang disimpan di database.
     * Aturan aksesnya sama dengan show(): admin, atau sudah memiliki buku (dibeli / diklaim gratis).
     */
    public function pdf($id)
    {
        $book = Book::findOrFail($id);
        $user = auth()->user();

        $allowed = $user && ($user->isAdmin() || $this->userOwnsBook($user->id, $book->id));
        abort_unless($allowed, 403);

        $file = BookFile::where('book_id', $book->id)->where('type', 'pdf')->firstOrFail();

        return response($file->data, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . ($file->original_name ?: 'book.pdf') . '"',
        ]);
    }

    /**
     * Sajikan PDF untuk pratinjau 1-4 halaman sebelum membeli.
     */
    public function previewPdf($id)
    {
        $book = Book::findOrFail($id);
        $file = BookFile::where('book_id', $book->id)->where('type', 'pdf')->first();

        if ($file) {
            return response($file->data, 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="preview-' . ($file->original_name ?: 'book.pdf') . '"',
                'Cache-Control'       => 'private, max-age=300',
            ]);
        }

        if ($book->file_path && $book->file_path !== 'db' && Storage::disk('public')->exists($book->file_path)) {
            return response()->file(Storage::disk('public')->path($book->file_path), [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="preview-book.pdf"',
                'Cache-Control'       => 'private, max-age=300',
            ]);
        }

        abort(404);
    }

    /**
     * Klaim buku gratis: user harus konfirmasi dulu, lalu buku masuk ke "Buku Saya".
     * Tanpa payment gateway. Hanya berlaku untuk buku berharga 0.
     */
    public function claim(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $userId = auth()->id();

        // Buku berbayar tidak boleh diklaim lewat endpoint ini
        if ((float) $book->price > 0) {
            abort(403, 'Buku ini berbayar dan tidak dapat diklaim gratis.');
        }

        if (!$this->userOwnsBook($userId, $book->id)) {
            PaymentOrder::create([
                'order_id'     => 'FREE-' . $book->id . '-' . now()->format('YmdHisv') . '-' . random_int(100000, 999999),
                'user_id'      => $userId,
                'book_id'      => $book->id,
                'price'        => 0,
                'voucher_code' => null,
                'status'       => 'paid',
            ]);
        }

        return redirect()->route('books.show', $book->url_key)
            ->with('success', 'Buku berhasil ditambahkan ke Daftar Buku Saya.');
    }

    /**
     * Apakah user sudah memiliki buku (transaksi tercatat atau pesanan berstatus paid).
     */
    private function userOwnsBook($userId, $bookId): bool
    {
        if (!$userId) {
            return false;
        }

        return Transaction::where('user_id', $userId)->where('book_id', $bookId)->exists()
            || PaymentOrder::where('user_id', $userId)
                ->where('book_id', $bookId)
                ->where('status', 'paid')
                ->exists();
    }

    /**
     * Daftar ID buku yang dimiliki user yang sedang login.
     */
    private function ownedBookIds(): array
    {
        if (!auth()->check()) {
            return [];
        }

        $userId = auth()->id();

        return Transaction::where('user_id', $userId)->pluck('book_id')
            ->merge(
                PaymentOrder::where('user_id', $userId)->where('status', 'paid')->pluck('book_id')
            )
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Simpan isi file upload ke tabel book_files (menggantikan file lama bertipe sama).
     */
    private function saveDbFile(Book $book, string $type, $file): void
    {
        if (!$file) {
            return;
        }

        $book->files()->where('type', $type)->delete();
        $book->files()->create([
            'type'          => $type,
            'mime'          => $file->getMimeType(),
            'original_name' => $file->getClientOriginalName(),
            'data'          => file_get_contents($file->getRealPath()),
        ]);
    }

    /**
     * Hapus file dari storage/app/public hanya jika path-nya lokal.
     * Link luar (http/https), penanda 'db', dan default cover diabaikan.
     */
    private function deleteLocalFile(?string $path): void
    {
        if (!$path || $path === 'default_cover.jpg' || $path === 'db' || preg_match('#^https?://#i', $path)) {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    public function processBuy(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $userId = auth()->id();

        // Konfirmasi dari Snap harus diproses lebih dulu daripada flag session.
        // Callback/redirect Midtrans dapat tiba hampir bersamaan dengan request ini.
        $voucherCode = $request->input('voucher_code') ?: $request->input('code');
        if (empty($voucherCode)) {
            $voucherCode = session('active_voucher_code');
        }

        $paidPrice = $book->price;
        $usedVoucher = null;

        if (!empty($voucherCode)) {
            $usedVoucher = Voucher::where('code', strtoupper($voucherCode))->first();

            if ($usedVoucher && $usedVoucher->isValid() && $usedVoucher->canBeUsedByUser($userId)) {
                $paidPrice = $usedVoucher->calculateDiscount($book->price);
            }
        }

        if ($request->wantsJson() && $request->input('payment_completed')) {
            $orderId = $request->input('order_id');
            $paymentOrder = $orderId
                ? PaymentOrder::where('order_id', $orderId)
                    ->where('user_id', $userId)
                    ->where('book_id', $book->id)
                    ->first()
                : null;
            if (!$paymentOrder) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan pembayaran tidak ditemukan.'
                ], 422);
            }

            try {
                $status = app(MidtransGateway::class)->transactionStatus($orderId);
            } catch (\Throwable $e) {
                report($e);
                return response()->json([
                    'success' => false,
                    'message' => 'Status pembayaran belum dapat diverifikasi.'
                ], 502);
            }

            try {
                app(\App\Services\PaymentOrderFulfillment::class)->applyStatus($paymentOrder, $status);
            } catch (\InvalidArgumentException $e) {
                report($e);
                return response()->json([
                    'success' => false,
                    'message' => 'Nominal pembayaran tidak sesuai dengan pesanan.'
                ], 422);
            }

            if ($paymentOrder->fresh()->status !== 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pembayaran belum berhasil diverifikasi.'
                ], 422);
            }

            session()->forget('active_voucher_code');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dicatat.'
            ]);
        }

        $alreadyPurchased = Transaction::where('user_id', $userId)
            ->where('book_id', $book->id)
            ->exists()
            || PaymentOrder::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->where('status', 'paid')
                ->exists();

        if ($alreadyPurchased) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'snap_token' => null,
                    'message' => 'Anda sudah membeli buku ini sebelumnya.'
                ], 200);
            }

            return redirect()->route('books.show', $book->url_key)->with('info', 'Anda sudah membeli buku ini sebelumnya.');
        }

        if ($request->wantsJson()) {
            try {
                app(MidtransGateway::class)->configure();

                $orderId = 'RUANGPUSTAKA-' . $book->id . '-' . now()->format('YmdHisv') . '-' . random_int(100000, 999999);

                $transaction_details = [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $paidPrice,
                ];

                $item_details = [
                    [
                        'id' => 'BOOK-' . $book->id,
                        'price' => (int) $paidPrice,
                        'quantity' => 1,
                        'name' => $book->title
                    ]
                ];

                $user = auth()->user();
                $customer_details = [
                    'first_name' => $user ? $user->name : 'Tamu Ruang Pustaka',
                    'email' => $user ? $user->email : 'tamu@example.com',
                ];

                $transaction = [
                    'transaction_details' => $transaction_details,
                    'item_details' => $item_details,
                    'customer_details' => $customer_details,
                    'callbacks' => [
                        'finish' => route('payment.callback', $book->id),
                        'unfinish' => route('payment.callback', $book->id),
                        'error' => route('payment.callback', $book->id),
                    ],
                ];

                $snapToken = Snap::getSnapToken($transaction);

                PaymentOrder::create([
                    'order_id' => $orderId,
                    'user_id' => $userId,
                    'book_id' => $book->id,
                    'price' => (int) $paidPrice,
                    'voucher_code' => ($usedVoucher && $usedVoucher->isValid()) ? $usedVoucher->code : null,
                    'status' => 'pending',
                ]);

                $pendingOrders = session('midtrans_pending_' . $book->id, []);
                $pendingOrders[] = [
                    'order_id'     => $orderId,
                    'price'        => (int) $paidPrice,
                    'voucher_code' => ($usedVoucher && $usedVoucher->isValid()) ? $usedVoucher->code : null,
                    'created_at'   => time(),
                ];
                session()->put('midtrans_pending_' . $book->id, array_slice($pendingOrders, -5));
                session()->save();

                return response()->json([
                    'success' => true,
                    'snap_token' => $snapToken,
                    'order_id' => $orderId,
                ]);
            } catch (Exception $e) {
                Log::error('Midtrans Snap token creation failed.', [
                    'book_id' => $book->id,
                    'user_id' => $userId,
                    'exception' => $e,
                ]);

                return response()->json([
                    'success' => false,
                    'snap_token' => null,
                    'message' => $e instanceof \InvalidArgumentException
                        ? $e->getMessage()
                        : 'Pembayaran tidak dapat dimulai. Periksa konfigurasi Midtrans atau coba lagi.'
                ], 200);
            }
        }

        // ============================================================
        // KEAMANAN: Blokir semua request non-JSON/non-AJAX.
        // Seluruh alur pembayaran Midtrans menggunakan AJAX (wantsJson).
        // Jika ada yang mencoba kirim form POST biasa ke sini,
        // tolak dengan tegas agar tidak bisa bypass pembayaran.
        // ============================================================
        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Permintaan tidak valid.'
            ], 400);
        }

        return redirect()->route('books.show', $book->url_key)
            ->with('error', 'Permintaan tidak valid. Gunakan tombol Beli yang tersedia.');
    }

    /**
     * Cek status pembayaran ke Midtrans (Status API) untuk order yang pernah dibuat user ini.
     * Dipakai saat pembayaran baru lunas SETELAH popup ditutup (mis. simulasi VA/QRIS di sandbox),
     * sehingga callback onSuccess di browser tidak pernah terpanggil dan transaksi belum tercatat.
     * Akses baca hanya dibuka kalau Midtrans sendiri yang mengonfirmasi lunas (settlement/capture).
     */
    public function checkPayment(Request $request, $id)
    {
        if (!auth()->check()) {
            return response()->json(['success' => false, 'pending' => false, 'message' => 'Belum login.'], 200);
        }

        $book = Book::findOrFail($id);
        $userId = auth()->id();

        $existingTransaction = Transaction::where('user_id', $userId)
            ->where('book_id', $book->id)
            ->exists()
            || PaymentOrder::where('user_id', $userId)
                ->where('book_id', $book->id)
                ->where('status', 'paid')
                ->exists();

        if ($existingTransaction) {
            return response()->json([
                'success' => true,
                'pending' => false,
                'message' => 'Pembelian sudah tercatat.'
            ]);
        }

        $orderId = $request->input('order_id');
        $order = is_string($orderId) && $orderId !== ''
            ? PaymentOrder::where('order_id', $orderId)
                ->where('book_id', $book->id)
                ->where('user_id', $userId)
                ->whereNotIn('status', ['failed', 'paid'])
                ->first()
            : null;

        if (!$order) {
            return response()->json([
                'success' => false,
                'pending' => false,
                'terminal_failure' => false,
                'message' => 'Tidak ada pembayaran yang menunggu.'
            ], 200);
        }

        try {
            $status = app(MidtransGateway::class)->transactionStatus($order->order_id);
        } catch (\Throwable $e) {
            Log::warning('Midtrans payment status lookup failed.', [
                'order_id' => $order->order_id,
                'exception' => $e,
            ]);

            if (preg_match("/transaction (doesn't|does not) exist/i", $e->getMessage())) {
                // User menutup popup Snap sebelum memilih metode pembayaran; batalkan order pending agar tombol kembali ke "Beli & Bayar Sekarang".
                $order->update(['status' => 'cancelled']);

                return response()->json([
                    'success' => false,
                    'pending' => false,
                    'cancelled' => true,
                    'status_unavailable' => false,
                    'message' => 'Pembayaran dibatalkan atau belum dipilih. Silakan klik Beli & Bayar Sekarang untuk mencoba lagi.'
                ]);
            }

            return response()->json([
                'success' => false,
                'pending' => false,
                'status_unavailable' => true,
                'message' => 'Status pembayaran belum dapat diverifikasi ke Midtrans. Periksa koneksi dan konfigurasi akun Sandbox.'
            ], 503);
        }

        try {
            app(\App\Services\PaymentOrderFulfillment::class)->applyStatus($order, $status);
        } catch (\InvalidArgumentException $e) {
            Log::warning('Midtrans returned an amount that does not match the payment order.', [
                'order_id' => $order->order_id,
                'exception' => $e,
            ]);
            return response()->json([
                'success' => false,
                'pending' => false,
                'terminal_failure' => false,
                'message' => 'Nominal pembayaran tidak sesuai dengan pesanan.'
            ], 422);
        }

        if ($order->fresh()->status !== 'paid') {
            $transactionStatus = $status['transaction_status'] ?? '';
            $isPending = in_array($transactionStatus, ['pending', 'authorize', 'capture'], true);

            return response()->json([
                'success' => false,
                'pending' => $isPending,
                'terminal_failure' => false,
                'status' => $transactionStatus,
                'message' => $isPending ? 'Pembayaran belum lunas.' : 'Belum ada pembayaran yang berhasil.'
            ], 200);
        }

        session()->forget('active_voucher_code');

        return response()->json([
            'success' => true,
            'pending' => false,
            'message' => 'Pembayaran terkonfirmasi. Akses baca telah dibuka.'
        ]);
    }
} 