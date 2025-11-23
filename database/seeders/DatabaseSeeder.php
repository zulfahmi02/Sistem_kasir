<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Barang;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@kasir.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Kasir User
        User::create([
            'name' => 'Kasir 1',
            'username' => 'kasir1',
            'email' => 'kasir1@kasir.com',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
        ]);
        // Create Sample Pelanggan
        Pelanggan::create([
            'nama_pelanggan' => 'Umum',
            'no_telepon' => '000000000000',
        ]);
        Pelanggan::create([
            'nama_pelanggan' => 'Budi Santoso',
            'no_telepon' => '081234567890',
        ]);
        Pelanggan::create([
            'nama_pelanggan' => 'Siti Nurhaliza',
            'no_telepon' => '082345678901',
        ]);
        // Create Sample Barang
        Barang::create([
            'nama_barang' => 'Indomie Goreng',
            'harga' => 3500,
            'stok' => 100,
        ]);
        Barang::create([
            'nama_barang' => 'Aqua 600ml',
            'harga' => 4000,
            'stok' => 50,
        ]);
        Barang::create([
            'nama_barang' => 'Teh Botol Sosro',
            'harga' => 5000,
            'stok' => 75,
        ]);
        Barang::create([
            'nama_barang' => 'Beng Beng',
            'harga' => 2500,
            'stok' => 80,
        ]);
        Barang::create([
            'nama_barang' => 'Chitato',
            'harga' => 10000,
            'stok' => 40,
        ]);
    }
}