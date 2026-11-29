@extends('layouts.app')

@section('title', 'Edit Kategori - Library System')

@section('content')
    <h2>Edit Kategori</h2>

    <form action="{{ route('categories.update', $category) }}" method="POST" style="display: flex; gap: 15px; align-items: flex-start; flex-wrap: wrap;">
        @csrf
        @method('PUT')

        <div>
            <label for="nama">Nama Kategori</label><br>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $category->nama) }}">
            @error('nama')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <br>
            <button type="submit">Update</button>
        </div>
    </form>

    <br>
    <a href="{{ route('categories.index') }}">Kembali ke Daftar Kategori</a>
@endsection