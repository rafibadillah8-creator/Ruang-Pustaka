<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentOrder extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'book_id',
        'price',
        'voucher_code',
        'payment_type',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Nama metode pembayaran yang rapi untuk ditampilkan ("-" kalau belum tercatat).
     */
    public function getPaymentLabelAttribute(): string
    {
        $labels = [
            'bank_transfer' => 'Transfer Bank',
            'echannel'      => 'Mandiri Bill',
            'gopay'         => 'GoPay',
            'qris'          => 'QRIS',
            'shopeepay'     => 'ShopeePay',
            'credit_card'   => 'Kartu Kredit',
            'cstore'        => 'Minimarket',
            'akulaku'       => 'Akulaku',
            'dana'          => 'DANA',
        ];

        $type = $this->payment_type;

        if (!$type) {
            return '-';
        }

        return $labels[$type] ?? ucwords(str_replace('_', ' ', $type));
    }
}