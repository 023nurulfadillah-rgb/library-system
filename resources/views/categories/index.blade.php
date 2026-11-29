@extends('layouts.app')

@section('title', 'Categories - Library System')

@section('content')
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <h2>Daftar Kategori</h2>

    @can('manage-categories')
        <p>
            <a href="{{ route('categories.create') }}">+ Tambah Kategori</a>
        </p>
    @endcan

    @if(count($categories) > 0)

        <div style="width: 100%; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; text-align: left;">

                <thead>
                    <tr style="background-color: #eaf1fb; color: #172b4d;">
                        <th style="padding: 12px 6px; width: 45px; text-align: center; border: 1px solid #dbe3ef;">No.</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Nama Kategori</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Jumlah Buku</th>
                        @can('manage-categories')
                            <th style="padding: 12px; border: 1px solid #dbe3ef;">Aksi</th>
                        @endcan
                    </tr>
                </thead>

                <tbody>
                    @foreach($categories as $index => $category)
                        <tr>
                            <td style="padding: 12px 6px; width: 45px; text-align: center; border: 1px solid #dbe3ef;">
                                {{ $index + 1 }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $category->nama }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $category->books_count }} buku
                            </td>

                            @can('manage-categories')
                                <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                    <a href="{{ route('categories.edit', $category) }}">Edit</a>
                                    |
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</button>
                                    </form>
                                </td>
                            @endcan
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @else
        <p>Belum ada data kategori.</p>
    @endif

@endsection