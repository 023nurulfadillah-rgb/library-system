@extends('layouts.app')

@section('title', 'Categories - Library System')

@section('content')

    <h2>Daftar Kategori</h2>

    @if(count($categories) > 0)

        <div style="width: 100%; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; text-align: left;">

                <thead>
                    <tr style="background-color: #eaf1fb; color: #172b4d;">
                        <th style="padding: 12px 6px; width: 45px; text-align: center; border: 1px solid #dbe3ef;">No.</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Nama Kategori</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Jumlah Buku</th>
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
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @else
        <p>Belum ada data kategori.</p>
    @endif

@endsection
