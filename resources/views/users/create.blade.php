@extends('layouts.app')

@section('title', 'Tambah Pengguna - Library System')

@section('content')
    <h2>Tambah Pengguna</h2>

    <form action="{{ route('users.store') }}" method="POST" novalidate>
        @csrf

        <p>
            <label for="name">Nama</label><br>
            <input type="text" name="name" id="name" value="{{ old('name') }}">
            @error('name')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="email">Email</label><br>
            <input type="email" name="email" id="email" value="{{ old('email') }}">
            @error('email')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="password">Password</label><br>
            <input type="password" name="password" id="password">
            @error('password')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="role">Role</label><br>
            <select name="role" id="role">
                <option value="">Pilih role</option>
                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                <option value="petugas" @selected(old('role') === 'petugas')>Petugas</option>
            </select>
            @error('role')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('users.index') }}">Kembali</a>
    </form>
@endsection