@extends('layouts.app')

@section('title', 'Members - Library System')

@section('content')

    <h2>Daftar Anggota</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <p>
        <a href="{{ route('members.create') }}">+ Tambah Anggota</a>
    </p>

    @if(count($members) > 0)

        <div style="width: 100%; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; text-align: left;">

                <thead>
                    <tr style="background-color: #eaf1fb; color: #172b4d;">
                        <th style="padding: 12px 6px; width: 45px; text-align: center; border: 1px solid #dbe3ef;">No.</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">ID Anggota</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Nama Anggota</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">No. Telepon</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Alamat</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($members as $index => $member)
                        <tr>
                            <td style="padding: 12px 6px; text-align: center; border: 1px solid #dbe3ef;">
                                {{ $index + 1 }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $member->kode_anggota }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $member->nama }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $member->telepon ?? '-' }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $member->alamat ?? '-' }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef; white-space: nowrap;">
                                <a href="{{ route('members.show', $member) }}">Detail</a> |
                                <a href="{{ route('members.edit', $member) }}">Edit</a> |
                                <form action="{{ route('members.destroy', $member) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus anggota ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @else
        <p>Belum ada data anggota.</p>
    @endif

@endsection