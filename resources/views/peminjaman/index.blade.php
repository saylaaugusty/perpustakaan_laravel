@extends('layout')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4"><strong>📚 DAFTAR TRANSAKSI PEMINJAMAN BUKU PERPUSTAKAAN SEMIL</strong></h1>

    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mb-3">➕ Tambah Transaksi Baru</a>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($peminjaman->count())
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
        
                    <th>ID Pinjam</th>
                    <th>ID Anggota</th>
                    <th>Nama</th>
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th>Tanggal Peminjaman</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($peminjaman as $pm)
                    <tr>
                        <td>{{ $pm->nopinjam }}</td>
                        <td>{{ $pm->noanggota}}</td>
                        <td>{{ $pm->nama }}</td>
                        <td>{{ $pm->kodebuku }}</td>
                        <td>{{ $pm->judul }}</td>
                        <td>{{ $pm->tanggalpeminjaman }}</td>
                        <td>
                            <a href="{{ route('peminjaman.show', $pm) }}" class="btn btn-info btn-sm">Show</a>
                            <a href="{{ route('peminjaman.edit', $pm) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('peminjaman.destroy', $pm) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus transaksi peminjaman buku ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $peminjaman->links() }} <!-- pagination -->
    @else
        <div class="alert alert-info">Belum ada data buku.</div>
    @endif
     <nav class="breadcrumb-container d-inline-block" aria-label="breadcrumb">
        <ul class="breadcrumb pt-0">
            <a href="{{ route('home') }}" class="btn btn-primary mb-3">KEMBALI</a>
        </ul>
    </nav>
</div>
@endsection