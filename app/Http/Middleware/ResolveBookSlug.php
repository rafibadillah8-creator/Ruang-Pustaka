<?php

namespace App\Http\Middleware;

use App\Models\Book;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengubah {id} di alamat buku (slug atau ID lama) menjadi ID asli untuk controller.
 *
 * - /books/atomic-habit  -> controller menerima ID buku seperti biasa
 * - /books/43            -> diarahkan ke /books/atomic-habit (tautan lama tetap jalan)
 *
 * Pemakaian di route: ->middleware(ResolveBookSlug::class . ':books.show')
 * (parameter setelah titik dua = nama route tujuan untuk pengalihan)
 */
class ResolveBookSlug
{
    public function handle(Request $request, Closure $next, string $routeName = 'books.show'): Response
    {
        $key = (string) $request->route('id');
        $book = Book::findByKey($key);

        if (!$book) {
            abort(404);
        }

        // Diakses lewat ID lama (atau huruf besar/kecil berbeda): arahkan ke alamat slug yang resmi.
        if ($book->slug !== $key) {
            if (blank($book->slug)) {
                $book->save(); // memicu pembuatan slug otomatis untuk buku lama
            }

            $url = route($routeName, $book->slug);
            if ($query = $request->getQueryString()) {
                $url .= '?' . $query;
            }

            return redirect($url);
        }

        // Controller tetap menerima ID numerik, jadi kode lama tidak perlu diubah.
        $request->route()->setParameter('id', $book->id);

        return $next($request);
    }
}