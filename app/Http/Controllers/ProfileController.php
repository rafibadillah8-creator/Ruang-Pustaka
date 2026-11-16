<?php

namespace App\Http\Controllers;

use App\Models\UserPhoto;
use App\Models\PaymentOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        // Hanya ulasan yang bukunya masih ada
        $reviews = $user->reviews()->has('book')->with('book')->latest()->get();

        // Ambil riwayat pembelian (PaymentOrder) milik user yang statusnya sukses/paid
        $purchases = PaymentOrder::where('user_id', $user->id)
            ->where('status', 'paid')
            ->with('book')
            ->latest()
            ->get();

        // Ambil hanya kolom updated_at (bukan isi gambar) untuk membuat URL foto
        $fotoVersi = UserPhoto::where('user_id', $user->id)->value('updated_at');
        $fotoUrl = $fotoVersi
            ? route('profile.photo.show', ['id' => $user->id, 'v' => $fotoVersi->timestamp])
            : null;

        return view('profile.edit', compact('user', 'reviews', 'purchases', 'fotoUrl'));
    }

    /**
     * Update nama, username, nama panggilan, dan email.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'username'  => ['nullable', 'regex:/^[A-Za-z0-9_]{3,20}$/', Rule::unique('users', 'username')->ignore($user->id)],
            'panggilan' => ['nullable', 'string', 'max:30'],
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'username.regex'  => 'Username harus 3–20 karakter: huruf, angka, atau garis bawah.',
            'username.unique' => 'Username itu sudah dipakai. Coba yang lain.',
            'email.unique'    => 'Email itu sudah terdaftar.',
        ]);

        $user->forceFill($data);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('success', 'Profil berhasil disimpan.')
            ->with('tab', 'profil');
    }

    /**
     * Simpan foto profil langsung ke database (tabel user_photos) sebagai base64.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.max'   => 'Ukuran foto maksimal 2 MB.',
            'foto.image' => 'File harus berupa gambar.',
        ]);

        $file = $request->file('foto');

        // Ubah gambar menjadi string base64 untuk disimpan langsung ke kolom 'path' di database
        $imageBase64 = base64_encode(file_get_contents($file->getRealPath()));

        UserPhoto::updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'path' => $imageBase64,
            ]
        );

        return Redirect::route('profile.edit')
            ->with('success', 'Foto profil diperbarui.')
            ->with('tab', 'ulasan');
    }

    /**
     * Tampilkan foto profil dengan mendecode base64 langsung dari database.
     */
    public function showPhoto(int $id)
    {
        $photo = UserPhoto::where('user_id', $id)->firstOrFail();
        
        if (!$photo->path) {
            abort(404);
        }

        $binary = base64_decode($photo->path);

        // Deteksi tipe mime file gambar secara otomatis
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->buffer($binary) ?: 'image/jpeg';

        return response($binary, 200, [
            'Content-Type'   => $mimeType,
            'Content-Length' => strlen($binary),
            'Cache-Control'  => 'private, max-age=86400',
        ]);
    }

    /**
     * Ganti password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Password saat ini salah.',
            'password.confirmed'                => 'Konfirmasi password belum sama.',
        ]);

        $request->user()->update([
            'password' => $request->password,
        ]);

        return Redirect::route('profile.edit')
            ->with('success', 'Password berhasil diperbarui.')
            ->with('tab', 'password');
    }

    /**
     * Hapus akun.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}