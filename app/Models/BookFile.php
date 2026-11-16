<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookFile extends Model
{
    protected $fillable = ['book_id', 'type', 'mime', 'original_name', 'data'];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
