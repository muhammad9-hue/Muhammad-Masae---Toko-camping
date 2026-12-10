@extends('layout.admin')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Produk</h1>
            <p class="page-subtitle">Isi formulir berikut untuk menambah produk camping baru.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body text-start">
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.produk._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Simpan
                    </button>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection