@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')

<div style="max-width: 650px; margin: auto;">

    <h2>Edit Pengguna</h2>
    <p>Perbarui informasi akun dan hak akses pengguna.</p>

    <div style="background: white; padding: 25px; border-radius: 8px;">

        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 18px;">
                <label for="name">Nama Lengkap</label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name', $user->name) }}"
                       style="display: block; width: 100%; padding: 10px; margin-top: 6px; box-sizing: border-box;">

                @error('name')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 18px;">
                <label for="email">Email</label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email', $user->email) }}"
                       style="display: block; width: 100%; padding: 10px; margin-top: 6px; box-sizing: border-box;">

                @error('email')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 18px;">
                <label for="password">Password Baru</label>
                <input type="password"
                       name="password"
                       id="password"
                       placeholder="Kosongkan jika tidak ingin mengganti password"
                       style="display: block; width: 100%; padding: 10px; margin-top: 6px; box-sizing: border-box;">

                <small style="color: #666;">
                    Isi hanya jika ingin mengganti password. Minimal 8 karakter.
                </small>

                @error('password')
                    <br><small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 22px;">
                <label for="role">Hak Akses Pengguna</label>
                <select name="role"
                        id="role"
                        style="display: block; width: 100%; padding: 10px; margin-top: 6px;">

                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                    <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>
                        Petugas
                    </option>

                </select>

                @error('role')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit"
                    style="background: #2563eb; color: white; border: none; padding: 10px 18px; border-radius: 5px; cursor: pointer;">
                Simpan Perubahan
            </button>

            <a href="{{ route('users.index') }}"
               style="margin-left: 10px; color: #555; text-decoration: none;">
                Batal
            </a>

        </form>

    </div>

</div>

@endsection
