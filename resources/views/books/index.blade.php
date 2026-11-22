@extends('layouts.app')

@section('title', 'Books - Library System')

@section('content')
    <h2>Daftar Buku</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <a href="{{ route('books.create') }}">+ Tambah Buku</a>

    @if(count($books) > 0)
        <ul>
            @foreach($books as $book)
                <li>
                    <strong>ID: {{ $book->id }}</strong> — <strong>{{ $book->judul }}</strong> — {{ $book->penulis }} ({{ $book->tahun_terbit }}) — Stok: {{ $book->stok }}
                    <br>
                    Kategori: {{ $book->category?->nama ?? 'Belum ada kategori' }}
                    <br>
                    <a href="/books/{{ $book->id }}">Lihat Detail</a>
                    |
                    <a href="{{ route('books.edit', $book) }}">Edit</a>
                    @can('delete', $book)
                        |
                        <form action="{{ route('books.destroy', $book) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</button>
                        </form>
                    @endcan
                </li>
            @endforeach
        </ul>
    @else
        <p>Belum ada data buku.</p>
    @endif
@endsection