<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warna;
use App\Models\WarnaKategori;

class WarnaSeeder extends Seeder
{
    public function run(): void
    {
    $kategoriUmum = WarnaKategori::firstOrCreate(['nama_kategori' => 'General / Pricing']);
        
        $warnaWajib = [
    'Putih' => '#FFFFFF',
    'Misty' => '#808080',
    'Color' => '#FF0000', // custom / representasi
    'None'  => null,      // ⬅️ TIDAK BERWARNA
];

foreach ($warnaWajib as $nama => $hex) {
    Warna::updateOrCreate(
        ['nama_warna' => $nama],
        [
            'kategori_id' => $kategoriUmum->id,
            'kode_hex'    => $hex,   // null untuk None
            'status'      => 1
        ]
    );
}
    {
        // Daftar kategori dan warna dengan kode hex realistis
        $data = [
            'Biru' => [
                'Navy' => '#000080',
                'Light Navy' => '#1F305E',
                'Denim' => '#1560BD',
                'Steel Blue' => '#4682B4',
                'Dusty Blue' => '#5A8CA1',
                'Biru Muda' => '#ADD8E6',
                'Biru Benhur' => '#0033A0',
                'Deep Blue' => '#002366',
                'Turkis Tua' => '#017374',
                'Turkis Muda' => '#40E0D0',
                'Turkis' => '#30D5C8',
                'Sky Blue' => '#87CEEB',
                'Ocean Blue' => '#4F42B5',
            ],

            'Hijau' => [
                'Aqua Haze' => '#EFF5F5',
                'Tosca Muda' => '#A8E6CF',
                'Tosca' => '#40E0D0',
                'Tosca Tua' => '#008080',
                'Hijau Botol' => '#006A4E',
                'Hijau Fuji' => '#81C784',
                'Hijau Pucuk' => '#B2D8B2',
                'Electric Lime' => '#CCFF00',
                'Golden Lime' => '#BECB4F',
                'Sage Green' => '#9DC183',
                'Olive Green' => '#808000',
                'Mineral Green' => '#44624A',
                'Army Green' => '#4B5320',
                'Hijau TNI' => '#3B5323',
            ],

            'Ungu' => [
                'Ungu Tua' => '#4B0082',
                'Lavender' => '#E6E6FA',
                'Lilac' => '#C8A2C8',
                'Vintage Violet' => '#7F00FF',
                'Magenta' => '#FF00FF',
            ],

            'Merah' => [
                'Red Plum' => '#8E4585',
                'Blush Red' => '#E56E94',
                'Dusty Rose' => '#DCAE96',
                'Pink' => '#FFC0CB',
                'Bubblegum Pink' => '#FF69B4',
                'Fushia' => '#FF00FF',
                'Merah Cabe' => '#C41E3A',
                'Merah Maroon' => '#800000',
                'Burgundy' => '#800020',
            ],

            'Kuning' => [
                'Dark Mustard' => '#B68F40',
                'Mustard' => '#FFDB58',
                'Dijjon Yellow' => '#C49102',
                'Kuning Lemon' => '#FFF44F',
                'Kuning Kenari' => '#FFE135',
            ],

            'Orange' => [
                'Orange' => '#FFA500',
                'Orange Bata' => '#C1440E',
                'Autums Orange' => '#D2691E',
                'Salmond Red' => '#FA8072',
                'Salem' => '#FFA07A',
                'Teracotta' => '#E2725B',
            ],

            'Coklat' => [
                'Beige' => '#F5F5DC',
                'Coklat Susu' => '#A67B5B',
                'Coklat Kopi' => '#4B3621',
                'Almond Brown' => '#A68064',
            ],

            'Abu-Abu' => [
                'Abu Tua' => '#555555',
                'Abu Sedang' => '#808080',
                'Abu Muda' => '#D3D3D3',
                'Putih' => '#FFFFFF',
                'Hitam' => '#000000',
            ],
        ];

        // Loop kategori dan insert warnanya
        foreach ($data as $kategori => $warnaList) {
            $kategoriModel = WarnaKategori::firstOrCreate(['nama_kategori' => $kategori]);

            foreach ($warnaList as $namaWarna => $kodeHex) {
                if (!in_array($nama, ['Putih', 'Misty'])) {
                Warna::updateOrCreate(
                    ['nama_warna' => $namaWarna],
                    [
                        'kategori_id' => $kategoriModel->id,
                        'kode_hex' => $kodeHex,
                        'status' => 1
                    ]
                );
            }
        }
    }
}
}
}