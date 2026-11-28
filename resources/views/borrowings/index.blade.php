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

    <p style="margin-bottom: 15px;">
        <a href="{{ route('borrowings.create') }}"
           style="background-color: #1d4ed8; color: white; padding: 9px 14px; text-decoration: none; border-radius: 5px;">
            + Peminjaman Baru
        </a>
    </p>

    @if(count($borrowings) > 0)

        <div style="width: 100%; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: white; text-align: left;">

                <thead>
                    <tr style="background-color: #eaf1fb; color: #172b4d;">
                        <th style="padding: 12px 6px; width: 45px; text-align: center; border: 1px solid #dbe3ef;">ID</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Anggota</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Buku</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef; text-align: center;">Jumlah</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Tanggal Pinjam</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Jatuh Tempo</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Tanggal Kembali</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Status</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef;">Dicatat Oleh</th>
                        <th style="padding: 12px; border: 1px solid #dbe3ef; text-align: center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($borrowings as $borrowing)
                        <tr>
                            <td style="padding: 12px 6px; text-align: center; border: 1px solid #dbe3ef;">
                                {{ $borrowing->id }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $borrowing->member->nama }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                @foreach($borrowing->details as $detail)
                                    {{ $detail->book->judul }}<br>
                                @endforeach
                            </td>

                            <td style="padding: 12px; text-align: center; border: 1px solid #dbe3ef;">
                                @foreach($borrowing->details as $detail)
                                    {{ $detail->jumlah }}<br>
                                @endforeach
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef; white-space: nowrap;">
                                {{ $borrowing->tanggal_pinjam->format('d-m-Y') }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef; white-space: nowrap;">
                                {{ $borrowing->jatuh_tempo->format('d-m-Y') }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef; white-space: nowrap;">
                                {{ $borrowing->tanggal_kembali?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $borrowing->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}
                            </td>

                            <td style="padding: 12px; border: 1px solid #dbe3ef;">
                                {{ $borrowing->user->name }}
                            </td>

                            <td style="padding: 12px; text-align: center; border: 1px solid #dbe3ef;">
                                @if($borrowing->status === 'borrowed')
                                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                onclick="return confirm('Yakin buku ini sudah dikembalikan?')">
                                            Kembalikan
                                        </button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @else
        <p>Belum ada transaksi peminjaman.</p>
    @endif

@endsection
