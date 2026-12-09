<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $otp = (string) random_int(100000, 999999);

        $request->session()->put('pending_registration', [
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        $this->sendOtpEmail($request->email, $request->name, $otp);

        return redirect()->route('register.otp')
            ->with('status', 'Kode OTP 6 digit telah dikirim ke ' . $request->email . '. Silakan cek kotak masuk atau spam.');
    }

    public function showOtpForm(Request $request): View|RedirectResponse
    {
        if (!$request->session()->has('pending_registration')) {
            return redirect()->route('register');
        }

        $pending = $request->session()->get('pending_registration');

        return view('auth.verify-otp', [
            'email' => $pending['email'] ?? '',
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.size'     => 'Kode OTP harus terdiri dari 6 digit.',
        ]);

        $pending = $request->session()->get('pending_registration');
        if (!$pending) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Sesi pendaftaran telah berakhir. Silakan daftar ulang.']);
        }

        if (now()->timestamp > ($pending['expires_at'] ?? 0)) {
            return back()->withErrors(['otp' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode baru.']);
        }

        if (!hash_equals((string) $pending['otp'], trim((string) $request->input('otp')))) {
            return back()->withErrors(['otp' => 'Kode OTP tidak sesuai. Periksa kembali email Anda.']);
        }

        $user = User::create([
            'name'              => $pending['name'],
            'email'             => $pending['email'],
            'password'          => $pending['password'],
            'role'              => 'user',
            'email_verified_at' => now(),
        ]);

        $request->session()->forget('pending_registration');

        event(new Registered($user));
        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('pending_registration');
        if (!$pending) {
            return redirect()->route('register');
        }

        $otp = (string) random_int(100000, 999999);
        $pending['otp'] = $otp;
        $pending['expires_at'] = now()->addMinutes(10)->timestamp;
        $request->session()->put('pending_registration', $pending);

        $this->sendOtpEmail($pending['email'], $pending['name'], $otp);

        return back()->with('status', 'Kode OTP baru telah dikirim ke ' . $pending['email'] . '.');
    }

    private function sendOtpEmail(string $email, string $name, string $otp): void
    {
        try {
            Mail::raw(
                "Halo {$name},\n\nKode OTP verifikasi pendaftaran akun Ruang Pustaka Anda adalah:\n\n{$otp}\n\nKode ini berlaku selama 10 menit. Jangan bagikan kode ini kepada siapa pun.\n\nTerima kasih,\nRuang Pustaka",
                function ($message) use ($email) {
                    $message->to($email)
                        ->subject('Kode OTP Verifikasi Akun - Ruang Pustaka');
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email OTP pendaftaran.', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
        }
    }
}