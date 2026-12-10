@extends('layout.user')

@section('title', 'Toko Camping - Perlengkapan Outdoor & Camping')

@section('content')
  <section class="hero py-5" aria-label="Featured promotion">
    <div class="container">
      <div class="hero__grid">
        <div class="hero__main">
          <p class="hero__eyebrow">Camping Season &bull; Perlengkapan Outdoor</p>
          <h1 class="hero__title">Siap jelajah alam, <em>dalam satu keranjang.</em></h1>
          <p class="hero__lead">Tenda dome, carrier, sleeping bag, kompor portable, matras, dan perlengkapan camping pilihan untuk perjalanan Anda.</p>
          <div class="hero__cta">
            <a href="#products" class="btn-emp btn-emp--primary">Lihat Produk</a>
            <a href="#categories" class="btn-emp btn-emp--ghost">Kategori</a>
          </div>
          <ul class="hero__meta">
            <li><strong>100%</strong> Perlengkapan Outdoor</li>
            <li><strong>Siap Pakai</strong> untuk Mendaki &amp; Camp</li>
            <li><strong>Kelola Mudah</strong> oleh Admin</li>
          </ul>
        </div>
        <div class="hero__media">
          <img src="{{ asset('assetsUser/img/alat cam.jpeg') }}" width="640" height="720" alt="Perlengkapan outdoor dan camping" fetchpriority="high" class="hero__img">
          <div class="hero__badge" aria-hidden="true">
            <span class="hero__badge-off">CAMP</span>
            <span class="hero__badge-txt">Outdoor<br>Gear</span>
          </div>
        </div>
      </div>

      <div class="hero__promos mt-4">
        <a href="#products" class="promo promo--a" data-filter-link="tenda">
          <img src="{{ asset('assetsUser/img/tenda.jpeg') }}" width="360" height="220" loading="lazy" alt="Perlengkapan tenda dan shelter">
          <div class="promo__body">
            <span class="promo__kicker">Shelter utama</span>
            <span class="promo__title">Tenda Dome &amp; Flysheet</span>
            <span class="promo__link">Lihat sekarang &rarr;</span>
          </div>
        </a>
        <a href="#products" class="promo promo--b" data-filter-link="carrier">
          <img src="{{ asset('assetsUser/img/thinon.jpeg') }}" width="360" height="220" loading="lazy" alt="Perlengkapan carrier dan tidur">
          <div class="promo__body">
            <span class="promo__kicker">Nyaman di alam</span>
            <span class="promo__title">Carrier &amp; Sleeping Bag</span>
            <span class="promo__link">Lihat sekarang &rarr;</span>
          </div>
        </a>
      </div>
    </div>
  </section>

  <section class="section" id="categories" aria-labelledby="cat-h">
    <div class="container">
      <div class="section__head">
        <div>
          <p class="eyebrow">Jelajahi katalog</p>
          <h2 class="section__title" id="cat-h">Kategori Perlengkapan Camping</h2>
        </div>
        <a href="#products" class="section__link">Semua produk &rarr;</a>
      </div>
      <div class="cats">
        <a href="#products" class="cat" data-filter-link="tenda">
          <span class="cat__img"><img src="{{ asset('assetsUser/img/tenda.jpeg') }}" width="200" height="200" loading="lazy" alt="Tenda Camping"></span>
          <span class="cat__name">Tenda</span>
          <span class="cat__count">Dome &amp; Flysheet</span>
        </a>
        <a href="#products" class="cat" data-filter-link="carrier">
          <span class="cat__img"><img src="{{ asset('assetsUser/img/tas.jpeg') }}" width="200" height="200" loading="lazy" alt="Carrier dan Tas"></span>
          <span class="cat__name">Carrier &amp; Tas</span>
          <span class="cat__count">Daypack &amp; 60L</span>
        </a>
        <a href="#products" class="cat" data-filter-link="tidur">
          <span class="cat__img"><img src="{{ asset('assetsUser/img/pk tido.jpeg') }}" width="200" height="200" loading="lazy" alt="Sleeping Bag dan Matras"></span>
          <span class="cat__name">Sleeping &amp; Matras</span>
          <span class="cat__count">Hangat &amp; Nyaman</span>
        </a>
        <a href="#products" class="cat" data-filter-link="masak">
          <span class="cat__img"><img src="{{ asset('assetsUser/img/kompor.jpeg') }}" width="200" height="200" loading="lazy" alt="Kompor dan Cookset"></span>
          <span class="cat__name">Kompor &amp; Cookset</span>
          <span class="cat__count">Portable Outdoor</span>
        </a>
        <a href="#products" class="cat" data-filter-link="penerangan">
          <span class="cat__img"><img src="{{ asset('assetsUser/img/pelito.jpeg') }}" width="200" height="200" loading="lazy" alt="Headlamp dan Lentera"></span>
          <span class="cat__name">Penerangan</span>
          <span class="cat__count">Headlamp &amp; Lamp</span>
        </a>
        <a href="#products" class="cat cat--deal" data-filter-link="all">
          <span class="cat__img"><img src="{{ asset('assetsUser/img/alat cam.jpeg') }}" width="200" height="200" loading="lazy" alt="Paket Hemat Camping"></span>
          <span class="cat__name">Paket Camping</span>
          <span class="cat__count">Pilihan Terbaik</span>
        </a>
      </div>
    </div>
  </section>

  <section class="section" id="products" aria-labelledby="prod-h">
    <div class="container">
      <div class="section__head">
        <div>
          <p class="eyebrow">Katalog Toko Camping</p>
          <h2 class="section__title" id="prod-h">Produk Unggulan</h2>
        </div>
      </div>

      <form action="{{ route('user.beranda') }}#products" method="GET" class="row g-2 align-items-center mb-3">
    <div class="col-md-6">
        <input type="text" name="q" class="form-control" placeholder="Cari produk camping (nama, kategori, deskripsi)..." value="{{ $search ?? request('q') }}">
    </div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach(($categories ?? []) as $kat)
                <option value="{{ $kat }}" {{ ($selectedKategori ?? request('kategori')) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-dark w-100">Cari</button>
        @if(!empty($search) || !empty($selectedKategori))
            <a href="{{ route('user.beranda') }}#products" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

<div class="filters" role="tablist" aria-label="Filter kategori produk">
        <button type="button" class="filter is-active" data-filter="all" role="tab" aria-selected="true">Semua</button>
        <button type="button" class="filter" data-filter="tenda" role="tab" aria-selected="false">Tenda</button>
        <button type="button" class="filter" data-filter="carrier &amp; tas" role="tab" aria-selected="false">Carrier &amp; Tas</button>
        <button type="button" class="filter" data-filter="sleeping &amp; matras" role="tab" aria-selected="false">Sleeping &amp; Matras</button>
        <button type="button" class="filter" data-filter="kompor &amp; cookset" role="tab" aria-selected="false">Kompor &amp; Cookset</button>
        <button type="button" class="filter" data-filter="penerangan" role="tab" aria-selected="false">Penerangan</button>
      </div>

            <div class="pgrid" data-products>
        @forelse ($produks as $produk)
          @php
            $gambarUrl = $produk->gambar
                ? (str_starts_with($produk->gambar, 'http') || str_starts_with($produk->gambar, 'assets')
                    ? asset($produk->gambar)
                    : asset('storage/' . ltrim($produk->gambar, '/')))
                : asset('assetsUser/img/product-headphones.jpg');
            $stok = (int) ($produk->stok ?? 0);
          @endphp
          <article class="pcard" data-category="{{ strtolower(trim((string) $produk->kategori)) }}">
            <div class="pcard__media">
              @if ($stok <= 0)
                <span class="badge-emp badge-emp--sale">Stok Habis</span>
              @elseif ($stok <= 5)
                <span class="badge-emp badge-emp--new">Stok Menipis ({{ $stok }})</span>
              @else
                <span class="badge-emp badge-emp--best">Stok: {{ $stok }}</span>
              @endif
              <a href="#products" class="pcard__imglink">
                <img src="{{ $gambarUrl }}" width="300" height="300" loading="lazy" alt="{{ $produk->nama_produk }}">
              </a>
            </div>
            <div class="pcard__body">
              <span class="pcard__cat">{{ $produk->kategori ?: 'Umum' }}</span>
              <h3 class="pcard__title"><a href="#products">{{ $produk->nama_produk }}</a></h3>
              <div class="pcard__price">
                <span class="price-now">Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</span>
              </div>
              @if (!empty($produk->deskripsi))
                <p class="small text-muted mt-1 mb-2">{{ \Illuminate\Support\Str::limit($produk->deskripsi, 70) }}</p>
              @endif
              <div class="mt-2">
                @if ($stok > 0)
                  <button
                    type="button"
                    class="btn btn-sm btn-dark w-100 add-to-cart-btn"
                    data-id="{{ $produk->id }}"
                    data-nama="{{ e($produk->nama_produk) }}"
                    data-harga="{{ (float) $produk->harga }}"
                  >
                    + Keranjang
                  </button>
                @else
                  <button type="button" class="btn btn-sm btn-secondary w-100" disabled>Stok Habis</button>
                @endif
              </div>
            </div>
          </article>
        @empty
          <p class="text-muted py-4">Belum ada produk yang tersedia di katalog.</p>
        @endforelse
      </div>
    </div>
  </section>
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.add-to-cart-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (typeof window.addToTokoCampingCart === 'function') {
        window.addToTokoCampingCart({
          id: this.dataset.id,
          nama_produk: this.dataset.nama,
          harga: this.dataset.harga
        });
      }
    });
  });
});
</script>
@endsection