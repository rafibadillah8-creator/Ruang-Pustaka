<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'publisher', 'description',
        'price', 'cover_image', 'file_path', 'category_id',
    ];

    protected $appends = [
        'cover_url',
        'file_url',
    ];

    /**
     * Slug dibuat otomatis dari judul saat buku disimpan (hanya jika masih kosong),
     * sehingga alamat buku tidak berubah walaupun judul diedit kemudian.
     */
    protected static function booted(): void
    {
        static::saving(function (Book $book) {
            if (blank($book->slug) && filled($book->title)) {
                $book->slug = static::makeUniqueSlug($book->title, $book->id);
            }
        });
    }

    public static function makeUniqueSlug(string $title, $ignoreId = null): string
    {
        $base = Str::slug(Str::limit($title, 80, '')) ?: 'buku';

        // slug yang hanya angka bisa tertukar dengan ID, jadi diberi awalan
        if (ctype_digit($base)) {
            $base = 'buku-' . $base;
        }

        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /**
     * Cari buku lewat slug (utama) atau ID lama (supaya tautan lama tidak mati).
     */
    public static function findByKey(string $key): ?self
    {
        $book = static::where('slug', $key)->first();

        if (!$book && ctype_digit($key)) {
            $book = static::find((int) $key);
        }

        return $book;
    }

    /**
     * Kunci untuk dipakai di alamat: $book->url_key (slug, atau ID bila slug belum terisi)
     */
    public function getUrlKeyAttribute(): string
    {
        return filled($this->slug) ? $this->slug : (string) $this->id;
    }

    /**
     * Relasi tunggal ke Kategori
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi jamak ke Kategori
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * Relasi ke Voucher
     */
    public function vouchers(): BelongsToMany
    {
        return $this->belongsToMany(Voucher::class);
    }

    /**
     * Accessor untuk memformat nama kategori di Blade ($book->formatted_categories)
     */
    public function getFormattedCategoriesAttribute(): string
    {
        if ($this->relationLoaded('categories') && $this->categories->isNotEmpty()) {
            return $this->categories->pluck('name')->implode(', ');
        }

        return $this->category->name ?? 'Umum';
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function wishlistedBy()
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * File (cover & PDF) yang disimpan langsung di database (tabel book_files)
     */
    public function files()
    {
        return $this->hasMany(BookFile::class);
    }

    /**
     * URL cover untuk Blade: $book->cover_url
     * Menangani 3 kasus: disimpan di database ('db'), link luar (http/https), atau file lama di storage.
     */
    public function getCoverUrlAttribute(): string
    {
        $p = $this->cover_image;

        if (!$p || $p === 'default_cover.jpg') {
            return asset('images/default_cover.jpg');
        }
        if ($p === 'db') {
            $ver = $this->updated_at ? $this->updated_at->timestamp : 1;
            return route('books.cover', ['id' => $this->id, 'v' => $ver]);
        }

        return preg_match('#^https?://#i', $p) ? $p : asset('storage/' . $p);
    }

    /**
     * URL file PDF untuk Blade: $book->file_url
     */
    public function getFileUrlAttribute(): ?string
    {
        $p = $this->file_path;

        if (!$p) {
            return null;
        }
        if ($p === 'db') {
            return route('books.pdf', $this->id);
        }

        return preg_match('#^https?://#i', $p) ? $p : asset('storage/' . $p);
    }
}