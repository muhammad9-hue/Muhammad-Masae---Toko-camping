<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penjualan extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'nama_penerima',
        'metode_pembayaran',
        'total_harga',
        'status',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PenjualanItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}