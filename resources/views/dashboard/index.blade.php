@extends('layouts.app')

@section('title', 'Dashboard - Library System')

@section('content')
    <h2>{{ $appTitle }}</h2>
    <p>{{ $appDescription }}</p>

    <ul>
        <li>Jumlah Kategori: {{ $totalCategories }}</li>
        <li>Jumlah Buku: {{ $totalBooks }}</li>
        <li>Jumlah Anggota: {{ $totalMembers }}</li>
        <li>Total Transaksi Peminjaman: {{ $totalBorrowings }}</li>
        <li>Transaksi Masih Berjalan (Dipinjam): {{ $activeBorrowings }}</li>
    </ul>
@endsection