<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        DB::table('produks')->insert([
            [
                'nama' => 'Produk A',
                'jenis' => 'Elektronik',
                'harga_jual' => 1500000,
                'harga_beli' => 1200000,
                'deskripsi' => 'Produk elektronik andalan',
                'foto' => null,
            ],
            [
                'nama' => 'Produk B',
                'jenis' => 'Peralatan',
                'harga_jual' => 75000,
                'harga_beli' => 50000,
                'deskripsi' => 'Peralatan serbaguna',
                'foto' => null,
            ],
            [
                'nama' => 'Produk C',
                'jenis' => 'Aksesoris',
                'harga_jual' => 30000,
                'harga_beli' => 20000,
                'deskripsi' => 'Aksesoris gaya terbaru',
                'foto' => null,
            ],
        ]);
    }
}
