<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Category;
use App\Models\Member;

class DashboardController extends Controller
{
    public function index()
    {
        $appTitle = 'Library System';
        $appDescription = 'Aplikasi sederhana untuk mengelola data buku, kategori, anggota, dan peminjaman perpustakaan.';

        $totalCategories = Category::count();
        $totalBooks = Book::count();
        $totalStock = (int) Book::sum('stok');
        $totalMembers = Member::count();
        $totalBorrowings = Borrowing::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $booksOnLoan = (int) BorrowingDetail::whereHas(
            'borrowing',
            fn ($query) => $query->where('status', 'borrowed')
        )->sum('jumlah');

        return view('dashboard.index', compact(
            'appTitle',
            'appDescription',
            'totalCategories',
            'totalBooks',
            'totalStock',
            'totalMembers',
            'totalBorrowings',
            'activeBorrowings',
            'booksOnLoan'
        ));
    }
}