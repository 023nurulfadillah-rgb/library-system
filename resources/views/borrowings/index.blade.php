@extends('layouts.app')

@section('title', 'Peminjaman - Library System')

@section('content')
    <h2>Riwayat Peminjaman</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <a href="{{ route('borrowings.create') }}">+ Peminjaman Baru</a>

    @if(count($borrowings) > 0)
        <table border="1" cellpadding="6" cellspacing="0" style="margin-top: 10px;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Dicatat Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $borrowing)
                    <tr>
                        <td>{{ $borrowing->id }}</td>
                        <td>{{ $borrowing->member->nama }}</td>
                        <td>
                            @foreach($borrowing->details as $detail)
                                {{ $detail->book->judul }} ({{ $detail->jumlah }})<br>
                            @endforeach
                        </td>
                        <td>{{ $borrowing->tanggal_pinjam->format('d-m-Y') }}</td>
                        <td>{{ $borrowing->jatuh_tempo->format('d-m-Y') }}</td>
                        <td>{{ $borrowing->tanggal_kembali?->format('d-m-Y') ?? '-' }}</td>
                        <td>{{ $borrowing->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}</td>
                        <td>{{ $borrowing->user->name }}</td>
                        <td>
                            @if($borrowing->status === 'borrowed')
                                <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Yakin buku ini sudah dikembalikan?')">Kembalikan</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Belum ada transaksi peminjaman.</p>
    @endif
@endsection