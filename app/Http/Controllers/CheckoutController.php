<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\PenjualanItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerima' => ['nullable', 'string', 'max:120'],
            'metode_pembayaran' => ['required', 'string', 'max:60'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer', 'exists:produks,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        $buyerName = trim((string) ($validated['nama_penerima'] ?? ''));
        if ($buyerName === '') {
            $buyerName = Auth::check() && Auth::user()->name ? Auth::user()->name : 'Pelanggan';
        }

        try {
            $penjualan = DB::transaction(function () use ($validated, $buyerName) {
                $totalHarga = 0;
                $preparedItems = [];

                foreach ($validated['items'] as $row) {
                    $qty = (int) $row['qty'];
                    $produk = Produk::whereKey((int) $row['id'])->lockForUpdate()->first();

                    if (!$produk) {
                        throw ValidationException::withMessages([
                            'items' => ['Produk tidak ditemukan.'],
                        ]);
                    }

                    if ((int) $produk->stok < $qty) {
                        throw ValidationException::withMessages([
                            'items' => ["Stok {$produk->nama_produk} tidak mencukupi (sisa: {$produk->stok})."],
                        ]);
                    }

                    $hargaSatuan = (int) $produk->harga;
                    $subtotal = $hargaSatuan * $qty;
                    $totalHarga += $subtotal;

                    $produk->decrement('stok', $qty);

                    $preparedItems[] = [
                        'produk_id' => $produk->id,
                        'nama_produk' => $produk->nama_produk,
                        'harga' => $hargaSatuan,
                        'qty' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                $kode = 'INV-' . now()->format('YmdHis') . '-' . strtoupper(substr(uniqid(), -4));

                $order = Penjualan::create([
                    'kode_transaksi' => $kode,
                    'user_id' => Auth::id(),
                    'nama_penerima' => $buyerName,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'total_harga' => $totalHarga,
                    'status' => 'selesai',
                ]);

                foreach ($preparedItems as $item) {
                    $order->items()->create($item);
                }

                return $order->load('items');
            });

            return response()->json([
                'message' => "Pesanan {$penjualan->kode_transaksi} atas nama {$penjualan->nama_penerima} ({$penjualan->metode_pembayaran}) berhasil diproses!",
                'kode_transaksi' => $penjualan->kode_transaksi,
                'total_harga' => $penjualan->total_harga,
            ], 201);
        } catch (ValidationException $e) {
            $firstError = collect($e->errors())->flatten()->first() ?? 'Data checkout tidak valid.';
            return response()->json(['message' => $firstError, 'errors' => $e->errors()], 422);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Terjadi kesalahan saat memproses pembayaran.'], 500);
        }
    }
}