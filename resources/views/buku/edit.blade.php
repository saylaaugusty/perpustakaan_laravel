@extends('layout')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container-fluid mt-5">
    <div class="row justify-content-center"> 
        <div class="col-md-8">
            <div class="card shadow-sm p-4">
                <h1>Edit Buku</h1>
                    @if($errors->any())
                        <div>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="kodebuku" class="form-label">ISBN</label>
                        <input type="text" name="kodebuku" id="kodebuku" class="form-control"
                        placeholder="Masukan Kode Buku" 
                        value="{{ old('kodebuku', $buku->kodebuku) }}">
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
                        placeholder="Masukan Judul Buku" 
                        value="{{ old('judul', $buku->judul) }}">
                    </div>

                    <div class="mb-3">
                        <label for="penerbit" class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" id="penerbit" class="form-control" 
                        placeholder="Masukan Penerbit Buku" 
                        value="{{ old('penerbit', $buku->penerbit) }}">
                    </div>

                    <div class="mb-3">
                        <label for="stok" class="stok">Stok</label>
                        <input type="text" name="stok" id="stok" class="form-control"
                        placeholder="Masukan stok buku" 
                        value="{{ old('stok', $buku->stok) }}">
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-warning">Upadate</button>
                        <a href="{{ route('buku.index') }}" class="btn btn-primary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection