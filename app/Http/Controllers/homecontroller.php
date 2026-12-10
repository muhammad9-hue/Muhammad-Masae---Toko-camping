<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function beranda(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $selectedKategori = trim((string) $request->query('kategori', ''));

        $produks = Produk::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($selectedKategori !== '', function ($query) use ($selectedKategori) {
                $query->where('kategori', $selectedKategori);
            })
            ->latest()
            ->get();

        $categories = Produk::query()
            ->whereNotNull('kategori')
            ->whereRaw("TRIM(kategori) != ''")
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->values();

        return view('user.home', compact('produks', 'categories', 'search', 'selectedKategori'));
    }

    public function katalogProduk(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $selectedKategori = trim((string) $request->query('kategori', ''));

        $produks = Produk::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama_produk', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->when($selectedKategori !== '', function ($query) use ($selectedKategori) {
                $query->where('kategori', $selectedKategori);
            })
            ->latest()
            ->get();

        $categories = Produk::query()
            ->whereNotNull('kategori')
            ->whereRaw("TRIM(kategori) != ''")
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->values();

        return view('user.produk.katalog', compact('produks', 'categories', 'search', 'selectedKategori'));
    }
}