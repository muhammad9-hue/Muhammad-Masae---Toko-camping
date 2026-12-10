@extends('layout.admin')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Produk</h1>
            <p class="page-subtitle">Perbarui informasi produk camping yang dipilih.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body text-start">
            <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.produk._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection