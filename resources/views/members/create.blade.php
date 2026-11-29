@extends('layouts.app')

@section('title', 'Tambah Anggota - Library System')

@section('content')
    <h2>Tambah Anggota</h2>

    <form action="{{ route('members.store') }}" method="POST" novalidate>
        @csrf

        <p>
            <label for="kode_anggota">Kode Anggota</label><br>
            <input type="text" name="kode_anggota" id="kode_anggota" value="{{ old('kode_anggota') }}">
            @error('kode_anggota')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="nama">Nama Anggota</label><br>
            <input type="text" name="nama" id="nama" value="{{ old('nama') }}">
            @error('nama')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="telepon">No. Telepon</label><br>
            <input type="text" name="telepon" id="telepon" value="{{ old('telepon') }}">
            @error('telepon')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="alamat">Alamat</label><br>
            <textarea name="alamat" id="alamat" rows="3" cols="40">{{ old('alamat') }}</textarea>
            @error('alamat')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('members.index') }}">Kembali</a>
    </form>
@endsection