@extends('layout')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4"><strong>📚 DAFTAR BUKU PERPUSTAKAAN SEMIL</h1>

    <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">➕ Tambah Buku</a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($buku->count())
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>COVER</th>
                    <th>Judul Buku</th>
                    <th>Penerbit</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buku as $bk)
                    <tr>
                        <td>{{ $bk->kodebuku }}</td>
                        <td>
                            @if ($bk->image)
                                <img src="{{ asset($bk->image) }}" alt="Gambar {{ $bk->judul }}" width="100">
                            @else
                                <span>Tidak Ada Gambar</span>
                            @endif
                        </td>
                        <td>{{ $bk->judul }}</td>
                        <td>{{ $bk->penerbit }}</td>
                        <td>{{ $bk->stok }}</td>
                        <td>
                            <a href="{{ route('buku.show', $bk) }}" class="btn btn-info btn-sm">Show</a>
                            <a href="{{ route('buku.edit', $bk) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('buku.destroy', $bk) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">Delete</button>
                            </form>
                            <a href="{{ route('peminjaman.create', $bk) }}" class="btn btn-secondary btn-sm">Pinjam Sekarang</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Belum ada buku yang terdaftar.</p>
    @endif
    
    <nav class="breadcrumb-container d-inline-block" aria-label="breadcrumb">
        <ul class="breadcrumb pt-0">
            <a href="{{ route('home') }}" class="btn btn-primary mb-3">KEMBALI</a>
        </ul>
    </nav>  
</div>
@endsection