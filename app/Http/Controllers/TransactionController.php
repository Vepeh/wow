<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Support\Carbon;

class TransactionController extends Controller
{
    public function pinjam(Book $book)
    {
        // Prevent admin (extra safety)
        if (auth()->user()->role !== 'murid') {
            abort(403);
        }

        // Check if book already borrowed
        $alreadyBorrowed = Transaction::where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', 'Buku sedang dipinjam.');
        }

        Transaction::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'tanggal_dipinjam' => Carbon::now(),
            'status' => 'dipinjam',
        ]);

        return back()->with('success', 'Buku berhasil dipinjam.');
    }

    public function myBooks()
    {
        $transactions = Transaction::with('book')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('books', compact('transactions'));
    }

    public function kembali(Transaction $transaction)
    {
        // Make sure the transaction belongs to logged user
        if ($transaction->user_id != auth()->id()) {
            abort(403);
        }

        $transaction->update([
            'status' => 'dikembalikan',
            'tanggal_dikembalikan' => now(),
        ]);

        return redirect()->back()->with('success', 'Book returned successfully');
    }
}
