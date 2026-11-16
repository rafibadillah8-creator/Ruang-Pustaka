<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
public function store(Request $request, Book $book)
{
    $request->validate([
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'comment' => ['required', 'string', 'max:1000'],
    ]);

    $user = Auth::user();

    // Menggunakan updateOrCreate agar jika sudah ada ulasan, datanya di-update. Jika belum, dibuat baru.
    Review::updateOrCreate(
        [
            'book_id' => $book->id,
            'user_id' => $user->id,
        ],
        [
            'user_name' => $user->name,
            'user_role' => 'Pembaca', // Atau sesuaikan dengan role user kamu
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]
    );

    return back()->with('success', 'Ulasan berhasil diperbarui!');
}

    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        // Hanya pemilik ulasan atau admin yang boleh hapus
        if ($review->user_id !== Auth::id() && (!Auth::check() || !Auth::user()->isAdmin())) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }
}
