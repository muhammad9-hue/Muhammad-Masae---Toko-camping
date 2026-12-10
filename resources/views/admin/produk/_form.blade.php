<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_produk" class="form-label">Nama Produk</label>
        <input type="text"
               id="nama_produk"
               name="nama_produk"
               value="{{ old('nama_produk', $produk->nama_produk) }}"
               class="form-control @error('nama_produk') is-invalid @enderror">
        @error('nama_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori" class="form-label">Kategori</label>
        @php
    $defaultCategories = [
        'Tenda',
        'Carrier & Tas',
        'Sleeping & Matras',
        'Kompor & Cookset',
        'Penerangan',
        'sepatu',
        'shert',
        'tas',
        'topi',
    ];
    $dbCategories = \Illuminate\Support\Facades\DB::table('produks')
        ->whereNotNull('kategori')
        ->where('kategori', '!=', '')
        ->pluck('kategori')
        ->toArray();
    $selectedKategori = old('kategori', $produk->kategori ?? '');
    $allCategories = collect(array_merge($defaultCategories, $dbCategories))
        ->map(fn ($v) => trim((string) $v))
        ->filter()
        ->unique(fn ($v) => strtolower($v))
        ->values();
@endphp
<select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
    <option value="">-- Pilih Kategori --</option>
    @foreach ($allCategories as $katOption)
        <option value="{{ $katOption }}" {{ strtolower((string) $selectedKategori) === strtolower($katOption) ? 'selected' : '' }}>
            {{ $katOption }}
        </option>
    @endforeach
</select>
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number"
               id="harga"
               name="harga"
               min="0"
               value="{{ old('harga', $produk->harga) }}"
               class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Stok</label>
        <input type="number"
               id="stok"
               name="stok"
               min="0"
               value="{{ old('stok', $produk->stok) }}"
               class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="gambar" class="form-label">Gambar Produk (Opsional, JPG/PNG/WEBP maks 2 MB)</label>
        <input type="file"
               id="gambar"
               name="gambar"
               accept="image/jpeg,image/png,image/webp"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($produk->exists && $produk->gambar)
            <img src="{{ asset('storage/' . $produk->gambar) }}"
                 alt="Gambar {{ $produk->nama_produk }}"
                 class="img-thumbnail mt-2"
                 style="max-height: 120px;">
        @endif
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi"
                  name="deskripsi"
                  rows="4"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>