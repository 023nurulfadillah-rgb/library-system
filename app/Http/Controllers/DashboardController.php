<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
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
        $totalMembers = Member::count();
        $totalBorrowings = Borrowing::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();

        return view('dashboard.index', compact(
            'appTitle',
            'appDescription',
            'totalCategories',
            'totalBooks',
            'totalMembers',
            'totalBorrowings',
            'activeBorrowings'
        ));
    }
}