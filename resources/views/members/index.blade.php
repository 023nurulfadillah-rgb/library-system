@extends('layouts.app')

@section('title', 'Members - Library System')

@section('content')

    <h2>Daftar Anggota</h2>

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
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @else
        <p>Belum ada data anggota.</p>
    @endif

@endsection
