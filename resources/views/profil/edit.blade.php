<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Toko Camping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('user.beranda') }}">Toko Camping</a>
        <div class="d-flex gap-2">
            @if(($user->role ?? '') === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard Admin</a>
            @endif
            <a href="{{ route('user.beranda') }}" class="btn btn-outline-light btn-sm">Beranda</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Pembaruan Data Profil Pengguna</h5>
                    <small class="text-muted">Perbarui informasi akun dan kontak Anda</small>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Foto Profil</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                @php
                                    $avatarPreview = !empty($user->avatar)
                                        ? asset('storage/' . ltrim($user->avatar, '/'))
                                        : asset('admin/assets/images/avatar.png');
                                @endphp
                                <img src="{{ $avatarPreview }}" alt="Foto Profil" width="64" height="64" class="rounded-circle object-fit-cover border">
                                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="form-control @error('avatar') is-invalid @enderror">
                            </div>
                            <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP (maks. 2MB).</small>
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. Telepon / HP</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" rows="3" class="form-control">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <hr>
                        <p class="small text-muted mb-2">Kosongkan password jika tidak ingin mengubahnya.</p>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('user.beranda') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>