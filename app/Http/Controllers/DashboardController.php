<?php

namespace App\Http\Controllers;

use App\Models\Book;

class DashboardController extends Controller
{
    public function index()
    {
        $books = Book::with('activeTransaction')->get();

        return view('home', compact('books'));
    }
}
