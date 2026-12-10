@extends('layout.admin')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Produk</h1>
            <p class="page-subtitle">Informasi lengkap produk perlengkapan camping.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body text-start">
            <h4 class="mb-3">{{ $produk->nama_produk }}</h4>

            @if ($produk->gambar)
                <img src="{{ asset('storage/' . $produk->gambar) }}"
                     alt="Gambar {{ $produk->nama_produk }}"
                     class="img-thumbnail mb-3"
                     style="max-height: 220px;">
            @endif

            <table class="table table-borderless" style="max-width: 600px;">
                <tr>
                    <th style="width: 160px;">Kategori</th>
                    <td>{{ $produk->kategori ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>{{ $produk->stok }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $produk->deskripsi ?? '-' }}</td>
                </tr>
            </table>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection