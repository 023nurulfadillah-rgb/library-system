@extends('layouts.app')

@section('title', 'Kelola Pengguna - Library System')

@section('content')

    <h2>Kelola Pengguna</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <p>
        <a href="{{ route('users.create') }}">+ Tambah Pengguna</a>
    </p>

    @if(count($users) > 0)

        <div style="width: 100%; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; text-align: left;">

                <thead>
                    <tr style="background-color: #eaf1fb; color: #172b4d;">
                        <th style="padding: 12px 6px; width: 45px; text-align: center; border: 1px solid #dbe3ef;">No.</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Nama Pengguna</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Email</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Role</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($users as $index => $user)
                        <tr>
                            <td style="padding: 12px 6px; text-align: center; border: 1px solid #dbe3ef;">
                                {{ $index + 1 }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $user->name }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $user->email }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $user->role }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef; white-space: nowrap;">
                                <a href="{{ route('users.edit', $user) }}">Edit</a>

                                @if($user->id !== auth()->id())
                                    |
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @else
        <p>Belum ada data pengguna.</p>
    @endif

@endsection