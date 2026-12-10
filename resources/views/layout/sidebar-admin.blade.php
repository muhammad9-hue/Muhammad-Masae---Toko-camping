<div class="d-flex flex-column gap-2 p-3">
    <div class="fw-bold text-uppercase small text-muted mb-1">Menu Admin</div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm text-start {{ request()->routeIs('admin.dashboard') ? 'btn-primary' : 'btn-outline-secondary' }}">
        Dashboard
    </a>
    <a href="{{ route('admin.produk.index') }}" class="btn btn-sm text-start {{ request()->routeIs('admin.produk.*') ? 'btn-primary' : 'btn-outline-secondary' }}">
        Data Produk
    </a>
    <a href="{{ route('admin.penjualan.index') }}" class="btn btn-sm text-start {{ request()->routeIs('admin.penjualan.*') ? 'btn-primary' : 'btn-outline-secondary' }}">
        Penjualan
    </a>
    <a href="{{ route('profil.edit') }}" class="btn btn-sm text-start {{ request()->routeIs('profil.*') ? 'btn-primary' : 'btn-outline-secondary' }}">
        Profil
    </a>
    <hr class="my-1">
    <a href="{{ route('user.beranda') }}" class="btn btn-sm text-start btn-outline-dark">
        Lihat Website (User)
    </a>
</div>