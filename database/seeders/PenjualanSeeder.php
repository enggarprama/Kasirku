<?php

namespace Database\Seeders;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Database\Seeder;

// Data transaksi contoh 7 hari terakhir, supaya grafik tidak kosong saat demo.
// Tidak mau data contoh? Hapus baris PenjualanSeeder di DatabaseSeeder.php
class PenjualanSeeder extends Seeder
{
    public function run(): void
    {
        $produks = Produk::all();

        for ($d = 6; $d >= 0; $d--) {
            $tanggal = now()->subDays($d);
            $jumlah  = rand(3, 7);

            for ($i = 1; $i <= $jumlah; $i++) {
                $items = [];
                $total = 0;

                foreach ($produks->random(rand(1, 3)) as $p) {
                    $qty = rand(1, 3);
                    $sub = $p->harga * $qty;
                    $total += $sub;
                    $items[] = [
                        'produk_id' => $p->id,
                        'nama'      => $p->nama,
                        'harga'     => $p->harga,
                        'qty'       => $qty,
                        'subtotal'  => $sub,
                    ];
                }

                $waktu = $tanggal->copy()->setTime(rand(8, 20), rand(0, 59));

                $nota = Penjualan::create([
                    'no_nota'    => 'INV-' . $tanggal->format('ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'total'      => $total,
                    'bayar'      => $total,
                    'kembali'    => 0,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ]);

                $nota->items()->createMany($items);
            }
        }
    }
}
