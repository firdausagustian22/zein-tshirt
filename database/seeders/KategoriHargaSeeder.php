<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriHarga;

class KategoriHargaSeeder extends Seeder
{
    public function run(): void
    {
        KategoriHarga::create(['nama_kategori' => 'Kaos Polos']);
        KategoriHarga::create(['nama_kategori' => 'Kaos Raglan']);
        KategoriHarga::create(['nama_kategori' => 'Kaos Panjang']);
    }
}
