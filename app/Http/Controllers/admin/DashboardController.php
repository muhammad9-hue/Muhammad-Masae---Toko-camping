<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalNilaiStok = Produk::selectRaw('COALESCE(SUM(harga * stok), 0) as total')->value('total');
        $totalHarga = Produk::sum('harga');

        $kategoriStats = Produk::selectRaw("COALESCE(NULLIF(TRIM(kategori), ''), 'Tanpa Kategori') as label, COUNT(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $kategoriLabels = $kategoriStats->pluck('label')->values()->all();
        $kategoriCounts = $kategoriStats->pluck('total')->map(fn ($val) => (int) $val)->values()->all();

        return view('admin.dashboard', [
            'totalProduk' => Produk::count(),
            'totalStok' => Produk::sum('stok'),
            'totalNilaiStok' => $totalNilaiStok,
            'totalHarga' => $totalHarga,
            'kategoriLabels' => $kategoriLabels,
            'kategoriCounts' => $kategoriCounts,
        ]);
    }
}