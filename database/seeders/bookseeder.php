<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class bookseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'kode_buku' => 'B001',
                'judul_buku' => 'The Great Gatsby',
                'pengarang' => 'F. Scott Fitzgerald',
                'penerbit' => 'Charles Scribner\'s Sons',
                'tahun' => 1925,
            ],
            [
                'kode_buku' => 'B002',
                'judul_buku' => 'To Kill a Mockingbird',
                'pengarang' => 'Harper Lee',
                'penerbit' => 'J.B. Lippincott & Co.',
                'tahun' => 1960,
            ],
            [
                'kode_buku' => 'B003',
                'judul_buku' => '1984',
                'pengarang' => 'George Orwell',
                'penerbit' => 'Secker & Warburg',
                'tahun' => 1949,
            ],
            [
                'kode_buku' => 'B004',
                'judul_buku' => 'Pride and Prejudice',
                'pengarang' => 'Jane Austen',
                'penerbit' => 'T. Egerton',
                'tahun' => 1813,
            ],
            [
                'kode_buku' => 'B005',
                'judul_buku' => 'The Catcher in the Rye',
                'pengarang' => 'J.D. Salinger',
                'penerbit' => 'Little, Brown and Company',
                'tahun' => 1951,
            ],
            [
                'kode_buku' => 'B006',
                'judul_buku' => 'The Hobbit',
                'pengarang' => 'J.R.R. Tolkien',
                'penerbit' => 'George Allen & Unwin',
                'tahun' => 1937,
            ],
            [
                'kode_buku' => 'B007',
                'judul_buku' => 'Fahrenheit 451',
                'pengarang' => 'Ray Bradbury',
                'penerbit' => 'Ballantine Books',
                'tahun' => 1953,
            ],
            [
                'kode_buku' => 'B008',
                'judul_buku' => 'Moby-Dick',
                'pengarang' => 'Herman Melville',
                'penerbit' => 'Harper & Brothers',
                'tahun' => 1851,
            ],
            [
                'kode_buku' => 'B009',
                'judul_buku' => 'War and Peace',
                'pengarang' => 'Leo Tolstoy',
                'penerbit' => 'The Russian Messenger',
                'tahun' => 1869,
            ],
            [
                'kode_buku' => 'B010',
                'judul_buku' => 'The Odyssey',
                'pengarang' => 'Homer',
                'penerbit' => 'Ancient Greece',
                'tahun' => -800,
            ],
            [
                'kode_buku' => 'B011',
                'judul_buku' => 'Crime and Punishment',
                'pengarang' => 'Fyodor Dostoevsky',
                'penerbit' => 'The Russian Messenger',
                'tahun' => 1866,
            ],
            [
                'kode_buku' => 'B012',
                'judul_buku' => 'Brave New World',
                'pengarang' => 'Aldous Huxley',
                'penerbit' => 'Chatto & Windus',
                'tahun' => 1932,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
