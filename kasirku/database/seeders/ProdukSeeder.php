<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Kopi Susu', 18000, 50],
            ['Teh Tarik', 15000, 40],
            ['Roti Bakar', 20000, 25],
            ['Mie Goreng', 22000, 30],
            ['Nasi Ayam', 25000, 20],
            ['Air Mineral', 5000, 100],
        ];

        foreach ($data as [$nama, $harga, $stok]) {
            Produk::create(['nama' => $nama, 'harga' => $harga, 'stok' => $stok]);
        }
    }
}
