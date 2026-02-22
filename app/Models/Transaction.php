<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'tanggal_dipinjam',
        'tanggal_dikembalikan',
        'status',
    ];

    protected $casts = [
        'tanggal_dipinjam' => 'date',
        'tanggal_dikembalikan' => 'date',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
