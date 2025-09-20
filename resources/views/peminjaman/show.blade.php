@extends('layout')

@section('title', $peminjaman->nopinjam)

@section('content')
    <p><strong>ID PINJAM:</strong> {{ $peminjaman->nopinjam }}</p>
    <p><strong>ID ANGGOTA:</strong> {{ $peminjaman->noanggota }}</p>
    <p><strong>NAMA:</strong> {{ $peminjaman->nama }}</p>
    <p><strong>ISBN</strong> {{ $peminjaman->kodebuku }}</p>
    <p><strong>JUDUL:</strong> {{ $peminjaman->judul }}</p>
    <p><strong>TANGGAL PEMINJAMAN:</strong> {{ $peminjaman->tanggalpeminjaman }}</p>
        {{ $peminjaman->content }}
    </div>

    <div style="margin-top:14px;">
        <a class="btn btn-warning" href="{{ route('peminjaman.edit', $peminjaman) }}">Edit</a>
        <a class="btn btn-primary" href="{{ route('peminjaman.index') }}">Back</a>
    </div>
@endsection
