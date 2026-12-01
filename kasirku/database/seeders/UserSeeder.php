<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@kasirku.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Kasir 1', 'email' => 'kasir@kasirku.test', 'password' => 'password', 'role' => 'kasir']);
    }
}
