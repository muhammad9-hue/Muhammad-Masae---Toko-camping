<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('penjualans')) {
            Schema::create('penjualans', function (Blueprint $table) {
                $table->id();
                $table->string('kode_transaksi')->unique();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('nama_penerima');
                $table->string('metode_pembayaran');
                $table->unsignedBigInteger('total_harga');
                $table->string('status')->default('selesai');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('penjualan_items')) {
            Schema::create('penjualan_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('penjualan_id')->constrained('penjualans')->cascadeOnDelete();
                $table->foreignId('produk_id')->nullable()->constrained('produks')->nullOnDelete();
                $table->string('nama_produk');
                $table->unsignedBigInteger('harga');
                $table->unsignedInteger('qty');
                $table->unsignedBigInteger('subtotal');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_items');
        Schema::dropIfExists('penjualans');
    }
};