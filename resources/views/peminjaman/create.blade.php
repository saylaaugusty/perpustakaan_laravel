@extends('layout')

@section('content')
<div class="container mt-4">
    <h1>Transaksi Peminjaman</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $errors }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nopinjam" class="form-label">ID Pinjam</label>
            <input type="text" name="nopinjam" id="nopinjam" class="form-control"
                placeholder="Masukan Id Pinjam" value="{{ old('nopinjam') }}">
        </div>

        <div class="mb-3">
            <label for="noanggota" class="form-label">ID Anggota</label>
            <input type="text" name="noanggota" id="noanggota" class="form-control"
                 placeholder="Masukan ID Anggota" value="{{ old('noanggota') }}">
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control" 
                 placeholder="Masukan Nama" value="{{ old('nama') }}">
        </div>

        <div class="mb-3">
            <label for="kodebuku" class="form-label">ISBN</label>
            <input type="text" name="kodebuku" id="kodebuku" class="form-control" 
                 placeholder="Masukan Kode Buku" value="{{ old('kodebuku') }}">
        </div>

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" 
                 placeholder="Masukan Judul Buku" value="{{ old('judul') }}">
        </div>

        <div class="mb-3">
            <label for="tanggalpeminjaman" class="form-label">Tanggal Peminjaman</label>
            <input type="date" name="tanggalpeminjaman" id="tanggalpeminjaman" class="form-control"
                value="{{ old('tanggalpeminjaman') }}">
        </div>
        
        <button type="submit" class="btn btn-danger">Submit</button>
          <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
        
    </form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
@endsection
