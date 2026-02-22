<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'kode_buku',
        'judul_buku',
        'pengarang',
        'penerbit',
        'tahun',
    ];

    public function activeTransaction()
    {
        return $this->hasOne(Transaction::class, 'book_id')
            ->where('status', 'dipinjam');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'book_id');
    }
}
