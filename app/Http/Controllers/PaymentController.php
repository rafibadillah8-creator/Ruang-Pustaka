<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Book;
use App\Models\Voucher;
use App\Models\Transaction;
use App\Models\PaymentOrder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\MidtransGateway;
use App\Services\PaymentOrderFulfillment;

class PaymentController extends Controller
{
    public function getSnapToken(Request $request, $id)
    {
        $serverKey = trim((string) config('services.midtrans.server_key'));
        $isProduction = (bool) config('services.midtrans.is_production', false);

        $user = Auth::user();
        $book = Book::findOrFail($id);

        // Voucher 100%: harga akhir Rp 0 -> Midtrans menolak nominal 0, jadi jangan dipanggil.
        // Front-end akan menampilkan popup konfirmasi lalu memanggil claimWithVoucher().
        $vCode = $request->input('voucher_code') ?: session('active_voucher_code');
        $vObj = $vCode ? Voucher::where('code', strtoupper($vCode))->first() : null;
        if ($vObj && $vObj->isValid() && $vObj->appliesTo($book)
            && (int) $vObj->calculateDiscount($book->price) <= 0) {
            return response()->json([
                'success' => true,
                'free' => true,
                'snap_token' => null,
                'voucher_code' => $vObj->code,
            ]);
        }

        try {
            app(MidtransGateway::class)->configure();
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'snap_token' => null,
                'message' => $e->getMessage(),
            ], 503);
        } catch (\Throwable $e) {
            Log::error('Midtrans configuration failed.', [
                'book_id' => $book->id,
                'user_id' => $user->id,
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'snap_token' => null,
                'message' => 'Pembayaran tidak dapat dimulai. Periksa konfigurasi Midtrans atau coba lagi.',
            ], 503);
        }

        // Bersihkan order pending lama yang belum dipilih metode bayarnya di popup
        PaymentOrder::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'pending')
            ->whereNull('payment_type')
            ->update(['status' => 'cancelled']);

        $orderId = 'RP-' . $book->id . '-' . time() . '-' . random_int(100, 999);

        $voucher = null;
        $voucherCode = $request->input('voucher_code') ?: session('active_voucher_code');
        if ($voucherCode) {
            $voucher = Voucher::where('code', strtoupper($voucherCode))->first();
        }
        $voucherUsable = $voucher && $voucher->isValid() && $voucher->canBeUsedByUser($user->id) && $voucher->appliesTo($book);
        $bookPrice = (int) ($voucherUsable
            ? $voucher->calculateDiscount($book->price)
            : $book->price);

        // FIX: URL Snap yang benar (sebelumnya kedua cabang berisi https://midtrans.com)
        $url = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $callbackUrl = route('payment.callback', $book->id);

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $bookPrice,
            ],
            'item_details' => [
                [
                    'id' => 'BOOK-' . $book->id,
                    'price' => $bookPrice,
                    'quantity' => 1,
                    'name' => mb_strimwidth($book->title, 0, 45, '...'),
                ],
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
            'callbacks' => [
                'finish'   => $callbackUrl,
                'unfinish' => $callbackUrl,
                'error'    => $callbackUrl,
            ],
        ];

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->asJson()
                ->post($url, $payload);

            if (!$response->successful()) {
                Log::error('Midtrans Snap request ditolak.', [
                    'url' => $url,
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'book_id' => $book->id,
                    'user_id' => $user->id,
                ]);

                return response()->json([
                    'success' => false,
                    'snap_token' => null,
                    'message' => 'Pembayaran sedang tidak tersedia. Silakan coba lagi.',
                ], 200);
            }

            $body = $response->json();

            if (isset($body['token'])) {
                PaymentOrder::create([
                    'order_id' => $orderId,
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'price' => $bookPrice,
                    'voucher_code' => $voucherUsable ? $voucher->code : null,
                    'status' => 'pending',
                ]);

                session(['final_price_' . $book->id => $bookPrice]);
                $pendingOrders = session('midtrans_pending_' . $book->id, []);
                $pendingOrders[] = [
                    'order_id' => $orderId,
                    'price' => $bookPrice,
                    'voucher_code' => $voucherUsable ? $voucher->code : null,
                    'created_at' => time(),
                ];
                session()->put('midtrans_pending_' . $book->id, array_slice($pendingOrders, -5));
                session()->save();

                return response()->json([
                    'success' => true,
                    'snap_token' => $body['token'],
                    'order_id' => $orderId,
                ]);
            }

            Log::error('Midtrans Snap: token tidak ada di respons.', ['body' => $body]);

            return response()->json([
                'success' => false,
                'snap_token' => null,
                'message' => 'Token pembayaran tidak ditemukan dalam respons.',
            ], 200);
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap token creation failed.', [
                'book_id' => $book->id,
                'user_id' => $user->id,
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'snap_token' => null,
                'message' => 'Pembayaran sedang tidak tersedia. Silakan coba lagi.',
            ], 200);
        }
    }

    /**
     * Klaim buku dengan voucher yang membuat harga akhir Rp 0 (tanpa Midtrans).
     * Semua dicek ulang di server; angka dari browser tidak dipercaya.
     */
    public function claimWithVoucher(Request $request, $id)
    {
        $user = Auth::user();
        $book = Book::findOrFail($id);

        $code = $request->input('voucher_code') ?: session('active_voucher_code');
        $voucher = $code ? Voucher::where('code', strtoupper($code))->first() : null;

        if (!$voucher || !$voucher->isValid() || !$voucher->canBeUsedByUser($user->id) || !$voucher->appliesTo($book)
            || (int) $voucher->calculateDiscount($book->price) > 0) {
            $msg = ($voucher && !$voucher->canBeUsedByUser($user->id))
                ? "Voucher ini hanya bisa dipakai {$voucher->per_user_limit} kali per akun, dan kamu sudah memakainya."
                : 'Voucher tidak valid atau tidak membuat buku ini gratis.';
            return response()->json([
                'success' => false,
                'message' => $msg,
            ], 422);
        }

        $owned = Transaction::where('user_id', $user->id)->where('book_id', $book->id)->exists()
            || PaymentOrder::where('user_id', $user->id)->where('book_id', $book->id)->where('status', 'paid')->exists();

        if (!$owned) {
            DB::transaction(function () use ($user, $book, $voucher) {
                PaymentOrder::create([
                    'order_id'     => 'VCH-' . $book->id . '-' . now()->format('YmdHisv') . '-' . random_int(100000, 999999),
                    'user_id'      => $user->id,
                    'book_id'      => $book->id,
                    'price'        => 0,
                    'voucher_code' => $voucher->code,
                    'status'       => 'paid',
                ]);

                // Sama seperti PaymentOrderFulfillment::markPaid(): catat Transaction (muncul di
                // halaman Transaksi admin) dan tambah used_count hanya sekali.
                $trx = Transaction::firstOrCreate(
                    ['user_id' => $user->id, 'book_id' => $book->id],
                    ['title' => trim($book->title), 'author' => $book->author, 'price' => 0]
                );
                if ($trx->wasRecentlyCreated) {
                    $voucher->increment('used_count');
                }
            });
        }

        // Rapikan order pending lama & sisa sesi
        PaymentOrder::where('user_id', $user->id)->where('book_id', $book->id)
            ->where('status', 'pending')->update(['status' => 'cancelled']);
        session()->forget(['active_voucher_code', 'midtrans_pending_' . $book->id]);

        return response()->json([
            'success'  => true,
            'redirect' => route('books.show', $book->url_key ?? $book->id),
            'message'  => 'Buku berhasil ditambahkan ke Daftar Buku Saya.',
        ]);
    }

    /**
     * Dipanggil saat user menutup popup Snap (onClose) sebelum memilih metode pembayaran.
     */
    public function cancelPendingOrder(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false], 401);
        }

        $userId = Auth::id();
        $orderId = $request->input('order_id');

        $query = PaymentOrder::where('user_id', $userId)
            ->where('book_id', $id)
            ->where('status', 'pending')
            ->whereNull('payment_type');

        if ($orderId) {
            $query->where('order_id', $orderId);
        }

        $query->update(['status' => 'cancelled']);

        $pendingOrders = session('midtrans_pending_' . $id, []);
        if ($orderId && !empty($pendingOrders)) {
            $pendingOrders = array_values(array_filter($pendingOrders, function ($item) use ($orderId) {
                return ($item['order_id'] ?? '') !== $orderId;
            }));
            session()->put('midtrans_pending_' . $id, $pendingOrders);
        } else {
            session()->forget('midtrans_pending_' . $id);
        }
        session()->save();

        return response()->json(['success' => true]);
    }

    /**
     * Mengecek status pembayaran ke API Midtrans.
     */
    public function checkPayment(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $userId = Auth::id();
        $book = Book::findOrFail($id);

        $alreadyOwned = Transaction::where('user_id', $userId)->where('book_id', $book->id)->exists()
            || PaymentOrder::where('user_id', $userId)->where('book_id', $book->id)->where('status', 'paid')->exists();

        if ($alreadyOwned) {
            session()->forget('midtrans_pending_' . $book->id);
            return response()->json([
                'success' => true,
                'paid' => true,
                'status' => 'paid',
                'message' => 'Pembayaran sudah terkonfirmasi!',
            ]);
        }

        $orderId = $request->input('order_id');
        $paymentOrder = PaymentOrder::where('user_id', $userId)
            ->where('book_id', $book->id)
            ->when($orderId, fn ($q) => $q->where('order_id', $orderId))
            ->latest()
            ->first();

        if (!$paymentOrder) {
            session()->forget('midtrans_pending_' . $book->id);
            return response()->json([
                'success' => false,
                'paid' => false,
                'cancelled' => true,
                'status' => 'not_found',
                'message' => 'Tidak ada pesanan aktif.',
            ]);
        }

        try {
            $status = app(MidtransGateway::class)->transactionStatus($paymentOrder->order_id);
        } catch (\Throwable $e) {
            $errorMsg = $e->getMessage();

            // 404: transaksi belum ada di Midtrans (popup ditutup sebelum pilih metode bayar)
            if (str_contains($errorMsg, '404') || str_contains(strtolower($errorMsg), "doesn't exist")) {
                $paymentOrder->update(['status' => 'cancelled']);
                session()->forget('midtrans_pending_' . $book->id);

                return response()->json([
                    'success' => false,
                    'paid' => false,
                    'cancelled' => true,
                    'status' => 'cancelled',
                    'message' => 'Pembayaran dibatalkan sebelum metode dipilih. Silakan klik tombol beli untuk mengulang.',
                ]);
            }

            return response()->json([
                'success' => false,
                'paid' => false,
                'status' => 'pending',
                'message' => 'Menunggu konfirmasi pembayaran dari Midtrans.',
            ]);
        }

        if (!empty($status['payment_type'])) {
            try {
                $paymentOrder->update(['payment_type' => $status['payment_type']]);
            } catch (\Throwable $e) {
                Log::warning('Gagal menyimpan payment_type.', [
                    'order_id' => $paymentOrder->order_id,
                    'exception' => $e,
                ]);
            }
        }

        try {
            app(PaymentOrderFulfillment::class)->applyStatus($paymentOrder, $status);
        } catch (\Throwable $e) {
            Log::warning('Apply status gagal pada checkPayment.', [
                'order_id' => $paymentOrder->order_id,
                'exception' => $e,
            ]);
        }

        if ($paymentOrder->fresh()->status === 'paid') {
            session()->forget('active_voucher_code');
            session()->forget('midtrans_pending_' . $book->id);

            return response()->json([
                'success' => true,
                'paid' => true,
                'status' => 'paid',
                'message' => 'Pembayaran berhasil! Akses membaca telah dibuka.',
            ]);
        }

        $txStatus = $status['transaction_status'] ?? 'pending';

        if (in_array($txStatus, ['cancel', 'deny', 'expire'], true)) {
            session()->forget('midtrans_pending_' . $book->id);

            return response()->json([
                'success' => false,
                'paid' => false,
                'cancelled' => true,
                'status' => $txStatus,
                'message' => 'Transaksi dibatalkan atau kedaluwarsa.',
            ]);
        }

        return response()->json([
            'success' => false,
            'paid' => false,
            'status' => $txStatus,
            'message' => 'Pembayaran masih menunggu penyelesaian.',
        ]);
    }

    /**
     * Midtrans redirect ke sini setelah pembayaran selesai.
     */
    public function paymentCallback(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $userId = Auth::id();
        $orderId = $request->input('order_id');

        if (!$orderId) {
            return redirect()->route('books.show', $id)
                ->with('error', 'ID pesanan pembayaran tidak tersedia. Silakan periksa status pembayaran dari halaman buku.');
        }

        $paymentOrder = PaymentOrder::where('order_id', $orderId)
            ->where('user_id', $userId)
            ->where('book_id', $book->id)
            ->first();

        if (!$paymentOrder) {
            return redirect()->route('books.show', $id)
                ->with('error', 'Pesanan pembayaran tidak cocok dengan akun atau buku ini.');
        }

        try {
            $status = app(MidtransGateway::class)->transactionStatus($orderId);
        } catch (\Throwable $e) {
            Log::error('Midtrans status verification failed.', [
                'order_id' => $orderId,
                'exception' => $e,
            ]);

            return redirect()->route('books.show', $id)
                ->with('error', 'Status pembayaran belum dapat diverifikasi.');
        }

        if (!empty($status['payment_type'])) {
            try {
                $paymentOrder->update(['payment_type' => $status['payment_type']]);
            } catch (\Throwable $e) {
                Log::warning('Gagal menyimpan payment_type.', [
                    'order_id' => $orderId,
                    'exception' => $e,
                ]);
            }
        }

        try {
            app(PaymentOrderFulfillment::class)->applyStatus($paymentOrder, $status);
        } catch (\InvalidArgumentException $e) {
            Log::warning('Midtrans callback amount does not match the payment order.', [
                'order_id' => $orderId,
                'exception' => $e,
            ]);

            return redirect()->route('books.show', $id)
                ->with('error', 'Nominal pembayaran tidak sesuai dengan pesanan.');
        }

        if ($paymentOrder->fresh()->status !== 'paid') {
            $transactionStatus = $status['transaction_status'] ?? '';
            $message = $transactionStatus === 'pending'
                ? 'Pembayaran Anda masih pending. Akses akan dibuka setelah pembayaran dikonfirmasi.'
                : 'Pembayaran belum berhasil diverifikasi.';

            return redirect()->route('books.show', $id)->with('error', $message);
        }

        session()->forget('active_voucher_code');
        session()->forget('midtrans_pending_' . $id);

        return redirect()->route('books.show', $id)
            ->with('success', 'Pembayaran berhasil! Akses membaca telah dibuka.');
    }
}