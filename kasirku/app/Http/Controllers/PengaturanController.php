<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\PenjualanItem;
use App\Models\Produk;
use Database\Seeders\PenjualanSeeder;
use Database\Seeders\ProdukSeeder;
use Illuminate\Support\Facades\DB;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('pengaturan', [
            'jumlahTransaksi' => Penjualan::count(),
            'jumlahProduk'    => Produk::count(),
        ]);
    }

    // 1. Kosongkan semua transaksi -> laporan dan grafik jadi kosong
    public function hapusTransaksi()
    {
        $this->kosongkanTransaksi();
        return back()->with('ok', 'Semua transaksi dihapus. Laporan dan grafik sekarang kosong.');
    }

    // 2. Isi transaksi contoh 7 hari terakhir (untuk melihat grafik penuh)
    public function dataContoh()
    {
        if (Produk::count() < 3) {
            return back()->withErrors('Minimal harus ada 3 produk untuk membuat data contoh.');
        }

        $this->kosongkanTransaksi();
        (new PenjualanSeeder)->run();

        return back()->with('ok', 'Data transaksi contoh 7 hari terakhir sudah dibuat.');
    }

    // 3. Kembalikan produk ke data awal (transaksi ikut dikosongkan)
    public function resetProduk()
    {
        DB::transaction(function () {
            $this->kosongkanTransaksi();
            Produk::query()->delete();
            (new ProdukSeeder)->run();
        });

        return back()->with('ok', 'Produk dikembalikan ke data awal dan semua transaksi dikosongkan.');
    }

    private function kosongkanTransaksi(): void
    {
        DB::transaction(function () {
            PenjualanItem::query()->delete();
            Penjualan::query()->delete();
        });
    }
}
