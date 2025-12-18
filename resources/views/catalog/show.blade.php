@extends('layouts.app')

{{-- Judul Halaman dinamis berdasarkan produk --}}
@section('title', 'Detail Produk: ' . ($productName ?? 'Produk') . ' - Zein T-Shirt')

@section('content')

    @php
        // --- DATA DUMMY UNTUK CONTOH HALAMAN DETAIL ---
        // Anda akan mendapatkan data ini dari Controller berdasarkan $slug
        $slug = request()->route('slug'); // Ambil slug dari URL
        $productName = 'Kaos Contoh'; // Default
        $productImage = 'https://placehold.co/400x300/BB3322/FFFFFF?text=Detail+Produk';
        $isSablon = false;

        // Logika untuk menampilkan data berdasarkan slug (CONTOH)
        if ($slug === 'kaos-combed-30s') {
            $productName = 'Kaos Combed 30s';
            $productImage = 'https://placehold.co/400x300/BB3322/FFFFFF?text=Kaos+30s';
        } elseif ($slug === 'kaos-combed-24s') {
            $productName = 'Kaos Combed 24s';
            $productImage = 'https://placehold.co/400x300/EEEEEE/777777?text=Kaos+24s';
        } elseif ($slug === 'kaos-polo') {
             $productName = 'Kaos Polo CVC';
             $productImage = 'https://placehold.co/400x300/BB3322/FFFFFF?text=Kaos+Polo';
        } elseif ($slug === 'jasa-sablon') {
             $productName = 'Jasa Sablon DTF';
             $productImage = 'https://placehold.co/400x300/EEEEEE/777777?text=Sablon+DTF';
             $isSablon = true;
        }
        // Tambahkan else if untuk slug lainnya...

        // Data harga sablon (bisa dari database atau config)
         $hargaSablon = [
            'A3' => 30000, 'A4' => 20000, 'A5' => 17000,
            '10 cm' => 10000, 'Bwh Kanan' => 9000, 'Dada Kiri' => 8000
        ];

         // Data size chart (bisa dari database atau array)
         $sizeChart = [
            'S' => ['lebar' => 45, 'panjang' => 67],
            'M' => ['lebar' => 49, 'panjang' => 71],
            'L' => ['lebar' => 52, 'panjang' => 73],
            'XL' => ['lebar' => 54, 'panjang' => 77],
            '2XL' => ['lebar' => 57, 'panjang' => 79],
            '3XL' => ['lebar' => 60, 'panjang' => 81],
            '4XL' => ['lebar' => 62, 'panjang' => 83],
            '5XL' => ['lebar' => 64, 'panjang' => 86],
            // Tambahkan ukuran lain jika ada
        ];

        // Daftar warna (bisa dari database)
        $colors = ['Hitam', 'Putih', 'Navy', 'Merah Cabe', 'Biru Benhur', 'Hijau Botol', 'Abu Tua', 'Maroon', 'Mustard', /* ... tambahkan semua warna */];

    @endphp

    <div class="bg-white p-6 md:p-8 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
            <!-- Gambar Produk -->
            <div>
                <img src="{{ $productImage }}" alt="{{ $productName }}" class="w-full rounded-lg mb-4 shadow">
                 <!-- Galeri Warna -->
                @if(!$isSablon)
                <h3 class="text-lg font-semibold mb-3 mt-6 text-gray-700">Pilihan Warna Tersedia:</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($colors as $color)
                        <span class="block w-8 h-8 rounded-full border border-gray-300 shadow-sm" style="background-color: {{ str_replace(' ', '', strtolower($color)) === 'putih' ? '#FFFFFF' : (str_replace(' ', '', strtolower($color)) === 'hitam' ? '#000000' : str_replace(' ', '', strtolower($color))) }};" title="{{ $color }}"></span>
                         {{-- Note: Background color needs more robust mapping for complex names --}}
                    @endforeach
                    <span class="text-sm text-gray-500 self-center ml-2">...dan banyak lagi</span>
                </div>
                @endif
            </div>

            <!-- Detail Harga dan Informasi -->
            <div>
                <h1 class="text-3xl font-bold mb-4 text-primary">{{ $productName }}</h1>
                <p class="text-gray-600 mb-6">Berikut adalah detail harga, ukuran, dan estimasi sablon untuk produk ini.</p>

                 @if($isSablon)
                    {{-- Bagian Harga Sablon --}}
                    <h2 class="text-xl font-semibold mb-3 text-gray-800 border-b pb-2">Daftar Harga Jasa Sablon</h2>
                     <div class="overflow-x-auto mb-6">
                        <table class="w-full text-sm text-left text-gray-600">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2">Ukuran Sablon</th>
                                    <th class="px-4 py-2 text-right">Harga (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hargaSablon as $ukuran => $harga)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 font-medium">{{ $ukuran }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($harga, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-sm text-gray-500 italic">*Harga sablon dapat berubah sewaktu-waktu.</p>

                @else
                    {{-- Bagian Harga Kaos --}}
                    <h2 class="text-xl font-semibold mb-3 text-gray-800 border-b pb-2">Daftar Harga Kaos</h2>
                    <p class="text-sm text-gray-500 mb-3 italic">*Harga berikut adalah untuk kaos polos. Harga dapat bervariasi tergantung warna dan ukuran tertentu.</p>
                     <div class="overflow-x-auto mb-6">
                        {{-- TABEL HARGA KAOS (CONTOH 30s) - Ganti data sesuai produk --}}
                        <table class="w-full text-sm text-left text-gray-600">
                             <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2">Jenis</th>
                                    <th class="px-4 py-2">Ukuran</th>
                                    <th class="px-4 py-2 text-right">Harga Putih (Rp)</th>
                                    <th class="px-4 py-2 text-right">Harga Warna (Rp)</th>
                                    <th class="px-4 py-2 text-right">Harga Misty (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 font-medium" rowspan="2">Oblong Pendek</td>
                                    <td class="px-4 py-2">S-M-L</td>
                                    <td class="px-4 py-2 text-right">34.000</td>
                                    <td class="px-4 py-2 text-right">35.000</td>
                                    <td class="px-4 py-2 text-right">39.000</td>
                                </tr>
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-4 py-2">XL-XXXL</td>
                                     <td class="px-4 py-2 text-right">38.000 - 45.000</td>
                                    <td class="px-4 py-2 text-right">39.000 - 46.000</td>
                                    <td class="px-4 py-2 text-right">44.000 - 52.000</td>
                                </tr>
                                <tr class="bg-gray-50 border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 font-medium" rowspan="2">Oblong Panjang</td>
                                    <td class="px-4 py-2">S-M-L</td>
                                    <td class="px-4 py-2 text-right">38.000</td>
                                    <td class="px-4 py-2 text-right">39.000</td>
                                    <td class="px-4 py-2 text-right">44.000</td>
                                </tr>
                                 <tr class="bg-gray-50 border-b hover:bg-gray-50">
                                    <td class="px-4 py-2">XL-XXXL</td>
                                    <td class="px-4 py-2 text-right">42.000 - 51.000</td>
                                    <td class="px-4 py-2 text-right">43.000 - 51.000</td>
                                    <td class="px-4 py-2 text-right">47.000 - 55.000</td>
                                </tr>
                                 {{-- Tambahkan baris untuk jenis lain jika ini halaman produk umum --}}
                            </tbody>
                        </table>
                    </div>

                     {{-- Estimasi Harga Kaos + Sablon --}}
                    <h2 class="text-xl font-semibold mb-3 text-gray-800 border-b pb-2 mt-8">Estimasi Harga Kaos + Sablon DTF</h2>
                     <p class="text-sm text-gray-500 mb-3 italic">*Estimasi ini menggunakan harga kaos warna S-M-L lengan pendek sebagai dasar. Harga akhir tergantung ukuran kaos, warna kaos, dan ukuran sablon.</p>
                     <div class="overflow-x-auto mb-6">
                        <table class="w-full text-sm text-left text-gray-600">
                             <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2">Ukuran Sablon</th>
                                    <th class="px-4 py-2 text-right">Estimasi Harga Total (Rp)</th>
                                </tr>
                            </thead>
                             <tbody>
                                @php $hargaDasarKaos = 35000; @endphp
                                @foreach($hargaSablon as $ukuran => $harga)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 font-medium">Kaos Pendek + Sablon {{ $ukuran }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($hargaDasarKaos + $harga, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                     {{-- Size Chart --}}
                    <h2 class="text-xl font-semibold mb-3 text-gray-800 border-b pb-2 mt-8">Panduan Ukuran (Size Chart)</h2>
                     <div class="overflow-x-auto">
                         <table class="w-full text-sm text-left text-gray-600">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2">Ukuran</th>
                                    <th class="px-4 py-2 text-center">Lebar Dada (cm)</th>
                                    <th class="px-4 py-2 text-center">Panjang Baju (cm)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sizeChart as $size => $dimensions)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 font-medium">{{ $size }}</td>
                                    <td class="px-4 py-2 text-center">{{ $dimensions['lebar'] }}</td>
                                    <td class="px-4 py-2 text-center">{{ $dimensions['panjang'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <p class="text-xs text-gray-500 mt-2 italic">*Toleransi ukuran +/- 1-2 cm.</p>
                    </div>
                @endif


                {{-- Tombol Aksi --}}
                <div class="mt-8 pt-6 border-t">
                     <a href="https://wa.me/6289523363610?text=Halo%20Zein%20T-Shirt,%20saya%20tertarik%20dengan%20produk%20{{ urlencode($productName) }}." target="_blank" rel="noopener noreferrer" class="inline-flex items-center btn-primary">
                        <i class="fab fa-whatsapp mr-2"></i> Pesan via WhatsApp
                    </a>
                     <a href="{{ route('home') }}" class="ml-4 text-sm text-gray-600 hover:text-primary">
                        &larr; Kembali ke Katalog
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection

{{-- Tambahan CSS jika diperlukan, misal untuk warna swatch --}}
<style>
    /* Contoh mapping warna - perlu disesuaikan atau gunakan library jika kompleks */
    .bg-navy { background-color: #000080; }
    .bg-merahcabe { background-color: #FF0000; }
    .bg-birubenhur { background-color: #0000FF; }
    .bg-hijaubotol { background-color: #006400; }
    .bg-abutua { background-color: #696969; }
    .bg-maroon { background-color: #800000; }
    .bg-mustard { background-color: #FFDB58; }
    /* ... tambahkan warna lain ... */
</style>
