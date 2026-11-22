@extends('layouts.app')

@section('title', 'Members - Library System')

@section('content')
    <h2>Daftar Anggota</h2>

    @if(count($members) > 0)
        <ul>
            @foreach($members as $member)
                <li>
                    <strong>{{ $member->kode_anggota }}</strong> — {{ $member->nama }}
                    — {{ $member->telepon ?? '-' }} — {{ $member->alamat ?? '-' }}
                </li>
            @endforeach
        </ul>
    @else
        <p>Belum ada data anggota.</p>
    @endif
@endsection