<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class AdminTransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'book'])->latest()->get();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function create()
    {
        $users = User::where('role', 'murid')->get();
        $books = Book::all();

        return view('admin.transactions.create', compact('users', 'books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required',
            'book_id' => 'required',
            'tanggal_dipinjam' => 'required|date',
            'tanggal_dikembalikan' => 'nullable|date',
            'status' => 'required',
        ]);

        // If status is dipinjam, force tanggal_dikembalikan to null
        if ($data['status'] === 'dipinjam') {
            $data['tanggal_dikembalikan'] = null;
        }

        Transaction::create($data);

        return redirect('/admin/transactions')
            ->with('success', 'Transaksi berhasil dibuat.');
    }

    public function edit(Transaction $transaction)
    {
        $users = User::where('role', 'murid')->get();
        $books = Book::all();

        return view('admin.transactions.edit',
            compact('transaction', 'users', 'books'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'user_id' => 'required',
            'book_id' => 'required',
            'tanggal_dipinjam' => 'required|date',
            'tanggal_dikembalikan' => 'nullable|date',
            'status' => 'required',
        ]);

        if ($data['status'] === 'dipinjam') {
            $data['tanggal_dikembalikan'] = null;
        }

        $transaction->update($data);

        return redirect('/admin/transactions')
            ->with('success', 'Transaksi berhasil diupdate.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect('/admin/transactions');
    }
}
