<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

/**
 * Pengaturan situs berbentuk key-value (tabel site_settings).
 * Dipakai untuk teks banner di beranda yang bisa diedit admin.
 */
class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Teks & tema banner bawaan. Dipakai kalau admin mengosongkan kolomnya. */
    public const HOME_DEFAULTS = [
        'hero_badge'           => 'Platform E-Book Original',
        'hero_title'           => 'Belajar lebih mudah, membaca lebih praktis!',
        'hero_text'            => 'Temukan e-book pilihan untuk mendukung perkuliahan, pembelajaran, dan pengembangan pengetahuan. Baca langsung di **Ruang Pustaka** kapan saja dan di mana saja.',
        'hero_cta'             => 'Jelajahi Koleksi',
        'hero_info'            => 'E-book dapat dibaca langsung di website.',
        'hero_banner_theme'    => 'auto',
        'voucher_badge'        => 'Voucher Promo E-Book!',
        'voucher_title'        => 'Belajar Lebih Praktis, Hemat dengan Voucher E-Book!',
        'voucher_text'         => 'Temukan ribuan koleksi e-book pilihan untuk mendukung pembelajaran dan kuliahmu. Gunakan kode voucher di bawah ini saat pembelian untuk klaim diskonnya!',
        'voucher_banner_theme' => 'auto',
        'trust_badge'          => 'Dipercaya oleh pembaca se-Nusantara',
        'trust_title'          => 'Platform E-Book Favorit untuk Menunjang Produktivitasmu',
        'trust_text'           => 'Ruang Pustaka memberikan kemudahan akses buku digital original kapan saja dan di mana saja.',
    ];

    /** Batas panjang tiap kolom teks (dipakai validasi di controller). */
    public const HOME_LIMITS = [
        'hero_badge'    => 60,
        'hero_title'    => 120,
        'hero_text'     => 400,
        'hero_cta'      => 40,
        'hero_info'     => 90,
        'voucher_badge' => 60,
        'voucher_title' => 120,
        'voucher_text'  => 300,
        'trust_badge'   => 60,
        'trust_title'   => 120,
        'trust_text'    => 300,
    ];

    /** Pilihan tema SVG untuk Banner 1 (Mercusuar - AI Studio SVG). */
    public static function heroBannerOptions(): array
    {
        return [
            'auto'  => 'Otomatis (Siang saat terang, Malam saat gelap)',
            'siang' => 'Mercusuar — Siang',
            'sore'  => 'Mercusuar — Sore (Senja)',
            'malam' => 'Mercusuar — Malam',
            'none'  => 'Polos (tanpa latar SVG)',
        ];
    }

    /** Pilihan tema SVG untuk Banner 2 (Voucher - AI Studio SVG). */
    public static function voucherBannerOptions(): array
    {
        return [
            'auto'  => 'Otomatis (Siang saat terang, Malam saat gelap)',
            'siang' => 'Hutan & Sungai — Siang',
            'sore'  => 'Hutan & Sungai — Sore (Senja)',
            'malam' => 'Hutan & Sungai — Malam',
            'none'  => 'Polos (tanpa latar SVG)',
        ];
    }

    /** Nilai yang tersimpan (hanya yang tidak kosong). */
    public static function storedHome(): array
    {
        try {
            return static::whereIn('key', array_keys(self::HOME_DEFAULTS))
                ->pluck('value', 'key')
                ->filter(fn ($v) => trim((string) $v) !== '')
                ->all();
        } catch (Throwable $e) {
            return []; // tabel belum dimigrasi: pakai teks bawaan
        }
    }

    /** Teks beranda siap pakai: nilai tersimpan, atau teks bawaan kalau kosong. */
    public static function home(): array
    {
        return array_merge(self::HOME_DEFAULTS, self::storedHome());
    }

    /** Escape HTML, lalu ubah **teks** menjadi tebal. Aman dipakai dengan {!! !!}. */
    public static function bold(string $text, string $class = 'font-semibold'): string
    {
        return preg_replace('/\*\*(.+?)\*\*/u', '<strong class="' . e($class) . '">$1</strong>', e($text));
    }
}