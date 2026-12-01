<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel 1: produk
        Schema::create('produks', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->unsignedInteger('harga');
            $t->integer('stok')->default(0);
            $t->timestamps();
        });

        // Tabel 2: header nota penjualan
        Schema::create('penjualans', function (Blueprint $t) {
            $t->id();
            $t->string('no_nota')->unique();
            $t->unsignedInteger('total');
            $t->unsignedInteger('bayar');
            $t->unsignedInteger('kembali');
            $t->timestamps();
        });

        // Tabel 3: detail item per nota
        Schema::create('penjualan_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('penjualan_id')->constrained()->cascadeOnDelete();
            $t->foreignId('produk_id')->constrained();
            $t->string('nama');             // snapshot nama saat transaksi
            $t->unsignedInteger('harga');   // snapshot harga saat transaksi
            $t->unsignedInteger('qty');
            $t->unsignedInteger('subtotal');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_items');
        Schema::dropIfExists('penjualans');
        Schema::dropIfExists('produks');
    }
};
