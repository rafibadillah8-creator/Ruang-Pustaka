<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'panggilan',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return strtolower($this->role ?? '') === 'admin'
            || $this->usertype === 'admin'
            || (bool) $this->is_admin
            || $this->email === 'rafibadillah8@gmail.com';
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function photo()
    {
        return $this->hasOne(UserPhoto::class);
    }
    protected $fotoUrlMemo = false; // simpan hasil agar query hanya sekali per request

/**
 * URL foto profil (null kalau belum punya foto).
 * Hanya mengambil kolom updated_at, bukan isi gambar yang besar.
 */
public function getFotoUrlAttribute(): ?string
{
    if ($this->fotoUrlMemo !== false) {
        return $this->fotoUrlMemo;
    }

    $versi = UserPhoto::where('user_id', $this->id)->value('updated_at');

    return $this->fotoUrlMemo = $versi
        ? route('profile.photo.show', ['id' => $this->id, 'v' => $versi->timestamp])
        : null;
}
}