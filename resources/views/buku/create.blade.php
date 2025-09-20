@extends('layout')

@section('content')
<div class="container mt-4">
    <h1>Tambah Buku Data Baru</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $errors }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buku.store') }}" method="POST"  enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="kodebuku" class="form-label">ISBN</label>
            <input type="text" name="kodebuku" id="kodebuku" class="form-control"
                placeholder="Masukan Kode Buku" value="{{ old('kodebuku') }}">
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Gambar Buku</label>
            <input type="file" class="form-control" id="image" name="image">
            @error('image')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="judul" class="form-label">Judul Buku</label>
            <input type="text" name="judul" id="judul" class="form-control"
                 placeholder="Masukan Judul Buku" value="{{ old('judul') }}">
        </div>

        <div class="mb-3">
            <label for="penerbit" class="form-label">Penerbit</label>
            <input type="text" name="penerbit" id="penerbit" class="form-control" 
                 placeholder="Masukan Penerbit Buku" value="{{ old('penerbit') }}">
        </div>

        <div class="mb-3">
            <label for="stok" class="stok">Stok</label>
            <input type="text" name="stok" id="stok" class="form-control"
            placeholder="Masukan stok buku" value="{{ old('stok') }}">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
          <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
        
    </form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
@endsection
