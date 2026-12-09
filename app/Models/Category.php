<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    protected static function booted(): void
    {
        static::saving(function (Category $category) {
            if (blank($category->slug) && filled($category->name)) {
                $category->slug = static::makeUniqueSlug($category->name, $category->id);
            }
        });
    }

    public static function makeUniqueSlug(string $name, $ignoreId = null): string
    {
        $base = Str::slug(Str::limit($name, 80, '')) ?: 'kategori';

        if (ctype_digit($base)) {
            $base = 'kategori-' . $base;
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

    public static function findByKey(string $key): ?self
    {
        $cat = static::where('slug', $key)->first();

        if (!$cat && ctype_digit($key)) {
            $cat = static::find((int) $key);
        }

        return $cat;
    }

    public function getUrlKeyAttribute(): string
    {
        return filled($this->slug) ? $this->slug : (string) $this->id;
    }

    public function books()
    {
        return $this->belongsToMany(Book::class);
    }
}