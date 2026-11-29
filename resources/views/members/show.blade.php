@extends('layouts.app')

@section('title', 'Detail Anggota - Library System')

@section('content')
    <h2>Detail Anggota</h2>

    <p><strong>Kode Anggota:</strong> {{ $member->kode_anggota }}</p>
    <p><strong>Nama:</strong> {{ $member->nama }}</p>
    <p><strong>No. Telepon:</strong> {{ $member->telepon ?? '-' }}</p>
    <p><strong>Alamat:</strong> {{ $member->alamat ?? '-' }}</p>

    <h3>Riwayat Peminjaman</h3>

    <ul>
        @forelse($member->borrowings as $borrowing)
            <li>
                {{ $borrowing->tanggal_pinjam->format('d-m-Y') }}
                ({{ $borrowing->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}):
                {{ $borrowing->details->map(fn ($d) => $d->book->judul . ' x' . $d->jumlah)->join(', ') }}
            </li>
        @empty
            <li>Belum ada riwayat peminjaman.</li>
        @endforelse
    </ul>

    <a href="{{ route('members.index') }}">Kembali ke Daftar Anggota</a>
@endsection