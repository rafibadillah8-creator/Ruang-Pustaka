<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Driver Google dengan redirect URI mengikuti alamat yang sedang dibuka
     * (localhost:8000 atau URL ngrok), jadi tidak perlu ganti .env.
     */
    private function driver()
    {
        return Socialite::driver('google')
            ->redirectUrl(url('/auth/google/callback'));
    }

    /**
     * Kirim pengguna ke halaman pilih akun Google.
     */
    public function redirect(): RedirectResponse
    {
        return $this->driver()->redirect();
    }

    /**
     * Google mengembalikan pengguna ke sini setelah mereka memilih akun.
     */
    public function callback(Request $request): RedirectResponse
    {
        try {
            $google = $this->driver()->user();
        } catch (\Throwable $e) {
            report($e);
            return $this->gagal('Login dengan Google dibatalkan atau gagal. Silakan coba lagi.');
        }

        $email = $google->getEmail();
        $terverifikasi = filter_var(
            data_get($google->user, 'email_verified', data_get($google->user, 'verified_email', false)),
            FILTER_VALIDATE_BOOLEAN
        );

        // Hanya terima email yang sudah diverifikasi oleh Google.
        if (!$email || !$terverifikasi) {
            return $this->gagal('Email Google kamu belum terverifikasi, jadi tidak bisa dipakai untuk masuk.');
        }

        // 1) Sudah pernah masuk dengan Google  2) email sama dengan akun yang sudah ada  3) pengguna baru
        $user = User::where('google_id', $google->getId())->first()
            ?? User::where('email', $email)->first();

        if ($user) {
            $user->forceFill([
                'google_id'         => $user->google_id ?: $google->getId(),
                'email_verified_at' => $user->email_verified_at ?: now(),
            ])->save();
        } else {
            $user = new User();
            $user->forceFill([
                'name'              => $google->getName() ?: Str::before($email, '@'),
                'email'             => $email,
                'google_id'         => $google->getId(),
                'email_verified_at' => now(),
                // Kolom password wajib terisi. Diisi acak (di-hash otomatis oleh cast 'hashed'),
                // sehingga akun ini hanya bisa dimasuki lewat Google atau lewat "lupa password".
                'password'          => Str::random(40),
            ])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    private function gagal(string $pesan): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['email' => $pesan]);
    }
}