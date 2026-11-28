@extends('layouts.app')

@section('title', 'Books - Library System')

@section('content')

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
        <h2 style="margin: 0;">Daftar Buku</h2>

        <a href="{{ route('books.create') }}"
           style="background-color: #1d4ed8; color: white; padding: 10px 16px; text-decoration: none; border-radius: 6px;">
            + Tambah Buku
        </a>
    </div>

    @if(session('success'))
        <p style="color: green; background: #dcfce7; padding: 10px; border-radius: 6px;">
            {{ session('success') }}
        </p>
    @endif

    @if(session('error'))
        <p style="color: red; background: #fee2e2; padding: 10px; border-radius: 6px;">
            {{ session('error') }}
        </p>
    @endif

    @if(count($books) > 0)

        <div style="width: 100%; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; text-align: left;">

                <thead>
                    <tr style="background-color: #eaf1fb; color: #172b4d;">
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">ID</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Judul Buku</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Penulis</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Tahun Terbit</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Kategori</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Stok</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef; text-align: center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($books as $book)
                        <tr>
                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $book->id }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef; font-weight: bold;">
                                {{ $book->judul }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $book->penulis }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $book->tahun_terbit }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $book->category?->nama ?? 'Belum ada kategori' }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $book->stok }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef; text-align: center; white-space: nowrap;">
                                <a href="/books/{{ $book->id }}"
                                   style="color: #2563eb; text-decoration: none;">
                                    Detail
                                </a>

                                |

                                <a href="{{ route('books.edit', $book) }}"
                                   style="color: #d97706; text-decoration: none;">
                                    Edit
                                </a>

                                @can('delete', $book)
                                    |
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                                style="background: #dc2626; color: white; border: none; padding: 5px 9px; border-radius: 4px; cursor: pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @else
        <p>Belum ada data buku.</p>
    @endif

@endsection
