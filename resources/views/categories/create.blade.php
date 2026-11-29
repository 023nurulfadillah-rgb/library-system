@extends('layouts.app')

@section('title', 'Tambah Kategori - Library System')

@section('content')
    <h2>Tambah Kategori</h2>

    <form action="{{ route('categories.store') }}" method="POST" style="display: flex; gap: 15px; align-items: flex-start; flex-wrap: wrap;">
        @csrf

        <div>
            <label for="nama">Nama Kategori</label><br>
            <input type="text" name="nama" id="nama" value="{{ old('nama') }}">
            @error('nama')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <br>
            <button type="submit">Simpan</button>
        </div>
    </form>

    <br>
    <a href="{{ route('categories.index') }}">Kembali ke Daftar Kategori</a>
@endsection