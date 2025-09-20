@extends('layout')

@section('title', $buku->judul)

@section('content')
    <div class="container mb-4">
         <div class="row">
        <!-- Cover Buku -->
        <div class="col-md-4 text-center">
            <img src="{{ asset($buku->image) }}" alt="Cover Buku" class="img-fluid rounded shadow" style="max-height: 500px;">
        </div>

        <!-- Detail Buku -->
        <div class="col-md-8">
            <h2>{{ $buku->judul }}</h2>
            <p><strong>Kode Buku:</strong> {{ $buku->kodebuku }}</p>
            <p><strong>Penerbit:</strong> {{ $buku->penerbit }}</p>
            <p><strong>Stok:</strong> {{ $buku->stok }}</p>

        <div claa="mt-3">
            <div style="margin-top:14px;">
                <a class="btn btn-warning" href="{{ route('buku.edit', $buku) }}">Edit</a>
                <a class="btn btn-primary" href="{{ route('buku.index') }}">Back</a>
            </div>
        </div>
        @endsection
