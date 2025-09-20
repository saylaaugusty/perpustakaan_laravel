@extends('layout')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container-fluid mt-5">
    <div class="row justify-content-center"> 
        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <h1>Edit Transaksi Peminjaman</h1>
                    @if($errors->any)
                        <div>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nopinjam" class="form-label">ID Pinjam</label>
                        <input type="text" name="nopinjam" id="nopinjam" class="form-control"
                        placeholder="Masukan ID Pinjam" 
                        value="{{ old('nopinjam', $peminjaman->nopinjam) }}">
                    </div>
                        
                     <div class="mb-3">
                        <label for="noanggota" class="form-label">ID Anggota</label>
                        <input type="text" name="noanggota" id="noanggota" class="form-control"
                        placeholder="Masukan ID Anggota" 
                        value="{{ old('noanggota', $peminjaman->noanggota) }}">
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" 
                        placeholder="Masukan Nama" 
                        value="{{ old('nama', $peminjaman->nama) }}">
                    </div>

                    <div class="mb-3">
                        <label for="kodebuku" class="form-label">ISBN</label>
                        <input type="text" name="kodebuku" id="kodebuku" class="form-control" 
                        placeholder="Masukan Kode Buku" 
                        value="{{ old('kodebuku', $peminjaman->kodebuku) }}">
                    </div>

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" name="judul" id="judul" class="form-control" 
                        placeholder="Masukan Judul" 
                        value="{{ old('judul', $peminjaman->judul) }}">
                    </div>

                    <div class="mb-3">
                        <label for="tanggalpeminjaman" class="form-label">Tanggal Peminjaman</label>
                        <input type="date" name="tanggalpeminjaman" id="tanggalpeminjaman" class="form-control"  
                        value="{{ old('tanggalpeminjaman', $peminjaman->tanggalpeminjaman) }}">
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-warning">Upadate</button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-primary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection