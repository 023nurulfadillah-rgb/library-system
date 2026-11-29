@extends('layouts.app')

@section('title', 'Dashboard - Library System')

@section('content')

    <h2>{{ $appTitle }}</h2>
    <p>{{ $appDescription }}</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-top: 20px;">

        <div style="background: white; border: 1px solid #ddd; padding: 20px; border-radius: 6px;">
            <p>Jumlah Kategori</p>
            <h2>{{ $totalCategories }}</h2>
        </div>

        <div style="background: white; border: 1px solid #ddd; padding: 20px; border-radius: 6px;">
            <p>Jumlah Judul Buku</p>
            <h2>{{ $totalBooks }}</h2>
        </div>

        <div style="background: white; border: 1px solid #ddd; padding: 20px; border-radius: 6px;">
            <p>Jumlah Stok Buku</p>
            <h2>{{ $totalStock }}</h2>
        </div>

        <div style="background: white; border: 1px solid #ddd; padding: 20px; border-radius: 6px;">
            <p>Jumlah Anggota</p>
            <h2>{{ $totalMembers }}</h2>
        </div>

        <div style="background: white; border: 1px solid #ddd; padding: 20px; border-radius: 6px;">
            <p>Total Transaksi Peminjaman</p>
            <h2>{{ $totalBorrowings }}</h2>
        </div>

        <div style="background: white; border: 1px solid #ddd; padding: 20px; border-radius: 6px;">
            <p>Transaksi Masih Berjalan</p>
            <h2>{{ $activeBorrowings }}</h2>
        </div>

        <div style="background: white; border: 1px solid #ddd; padding: 20px; border-radius: 6px;">
            <p>Buku Sedang Dipinjam</p>
            <h2>{{ $booksOnLoan }}</h2>
        </div>

    </div>

@endsection