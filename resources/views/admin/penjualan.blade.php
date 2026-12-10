@extends('layout.admin')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0 fw-bold">Riwayat Transaksi Penjualan</h4>
            <small class="text-muted">Daftar pesanan pelanggan dan pembaruan stok otomatis dari checkout</small>
        </div>
        <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary btn-sm">
            Lihat Stok Produk
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Transaksi</div>
                    <div class="fs-4 fw-bold">{{ $totalTransaksi }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Pendapatan</div>
                    <div class="fs-4 fw-bold text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($penjualans->isEmpty())
                <p class="text-muted mb-0">Belum ada transaksi penjualan tercatat.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Kode Transaksi</th>
                                <th>Penerima</th>
                                <th>Metode</th>
                                <th>Item Dibeli</th>
                                <th>Total</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualans as $idx => $trx)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="fw-semibold">{{ $trx->kode_transaksi }}</td>
                                    <td>{{ $trx->nama_penerima }}</td>
                                    <td><span class="badge bg-secondary">{{ $trx->metode_pembayaran }}</span></td>
                                    <td>
                                        <ul class="mb-0 ps-3 small">
                                            @foreach($trx->items as $it)
                                                <li>{{ $it->nama_produk }} ({{ $it->qty }}x) — Rp {{ number_format($it->subtotal, 0, ',', '.') }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td class="fw-bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                    <td class="small text-muted">{{ $trx->created_at ? $trx->created_at->format('d/m/Y H:i') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection