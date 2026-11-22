@extends('layouts.app')

@section('title', 'Peminjaman Baru - Library System')

@section('content')
    <h2>Peminjaman Baru</h2>

    <form action="{{ route('borrowings.store') }}" method="POST" style="display: flex; gap: 15px; align-items: flex-start; flex-wrap: wrap;">
        @csrf

        <div>
            <label for="member_id">Anggota</label><br>
            <select name="member_id" id="member_id">
                <option value="">Pilih anggota</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                        {{ $member->kode_anggota }} - {{ $member->nama }}
                    </option>
                @endforeach
            </select>
            @error('member_id')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="book_id">Buku</label><br>
            <select name="book_id" id="book_id">
                <option value="">Pilih buku</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                        {{ $book->judul }} (stok: {{ $book->stok }})
                    </option>
                @endforeach
            </select>
            @error('book_id')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="jumlah">Jumlah</label><br>
            <input type="text" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}">
            @error('jumlah')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <br>
            <button type="submit">Simpan Peminjaman</button>
        </div>
    </form>

    <br>
    <a href="{{ route('borrowings.index') }}">Kembali ke Riwayat Peminjaman</a>
@endsection