<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProdukSeeder::class,
            PenjualanSeeder::class, // hapus baris ini kalau mau data transaksi kosong
        ]);
    }
}
