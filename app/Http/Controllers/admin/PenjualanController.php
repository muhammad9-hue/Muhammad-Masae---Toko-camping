<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('items')->latest()->get();
        $totalPendapatan = $penjualans->sum('total_harga');
        $totalTransaksi = $penjualans->count();

        return view('admin.penjualan', compact('penjualans', 'totalPendapatan', 'totalTransaksi'));
    }
}