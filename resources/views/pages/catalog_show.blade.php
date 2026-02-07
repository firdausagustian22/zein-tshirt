@extends('layouts.app')

@section('title', ($produk->name ?? 'Detail Produk') . ' - Zein T-Shirt')

@section('content')
<div class="pt-28 pb-16 container mx-auto px-4 lg:px-8" x-data="catalogDetail()">
    
    {{-- BREADCRUMB --}}
    <nav class="flex mb-8 text-sm text-gray-500 font-medium">
        <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
        <span class="mx-3 text-gray-300">/</span>
        <a href="{{ route('catalog.harga') }}" class="hover:text-primary transition-colors">Katalog</a>
        <span class="mx-3 text-gray-300">/</span>
        <span class="text-gray-800 line-clamp-1 font-semibold">{{ $produk->name ?? 'Detail' }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start mb-16 font-serif">
        
       {{-- 1. IMAGE SLIDER (FIXED: Auto Remove Duplicate) --}}
        <div class="space-y-4" 
             @keydown.window.arrow-right="nextImage()" 
             @keydown.window.arrow-left="prevImage()">
             
            @php
                $slideImages = collect([]);
                
                // 1. Masukkan Gambar Utama (Prioritas Pertama)
                if ($produk->image) {
                    $slideImages->push(asset('storage/' . $produk->image));
                } else {
                    $slideImages->push(asset('images/no-image.png'));
                }
                
                // 2. Masukkan Gambar Galeri (Jika ada)
                if ($produk->images && $produk->images->count() > 0) {
                    foreach($produk->images as $img) {
                        $slideImages->push(asset('storage/' . $img->image));
                    }
                }
                
                // 3. FILTER DUPLIKAT (SOLUSI UTAMA)
                // Ini akan menghapus gambar jika URL-nya sama persis dengan gambar utama
                $slideImages = $slideImages->unique(); 

                // 4. Re-index Array (Supaya urutan key jadi 0, 1, 2... agar JS tidak error)
                $slideImages = $slideImages->values();

                // 5. Batasi Maksimal 10 Gambar
                $slideImages = $slideImages->take(10);
            @endphp

            {{-- Container Relative Utama (Kode Tampilan Tetap Sama) --}}
            <div class="relative w-full bg-gray-100 rounded-2xl overflow-hidden border shadow-sm group">
                
                {{-- AREA GAMBAR (Aspect Ratio) --}}
                <div class="aspect-w-4 aspect-h-3 relative z-0">
                    <img :src="images[activeIndex]" 
                         class="w-full h-full object-cover transition-all duration-500 transform" 
                         alt="Produk"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-50 scale-95"
                         x-transition:enter-end="opacity-100 scale-100">
                </div>

                {{-- TOMBOL PREV (Kiri) --}}
                <button @click="prevImage()" 
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/80 hover:bg-white flex items-center justify-center rounded-full z-10 shadow-md opacity-0 group-hover:opacity-100 transition duration-300 backdrop-blur-sm">
                    <i class="fas fa-chevron-left text-gray-800 text-sm"></i>
                </button>

                {{-- TOMBOL NEXT (Kanan) --}}
                <button @click="nextImage()" 
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/80 hover:bg-white flex items-center justify-center rounded-full z-10 shadow-md opacity-0 group-hover:opacity-100 transition duration-300 backdrop-blur-sm">
                    <i class="fas fa-chevron-right text-gray-800 text-sm"></i>
                </button>
            </div>

            {{-- Thumbnail Grid --}}
            @if($slideImages->count() > 0)
            <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
                {{-- Loop menggunakan index untuk sinkronisasi --}}
                @foreach($slideImages as $index => $imgUrl)
                <button @click="activeIndex = {{ $index }}" 
                        class="w-20 h-20 rounded-lg border-2 overflow-hidden flex-shrink-0 transition-all duration-300 relative"
                        :class="activeIndex === {{ $index }} ? 'border-[#bb3322] ring-2 ring-red-100 opacity-100' : 'border-transparent opacity-60 hover:opacity-100'">
                    <img src="{{ $imgUrl }}" class="w-full h-full object-cover">
                    
                    {{-- Indikator Aktif --}}
                    <div x-show="activeIndex === {{ $index }}" class="absolute inset-0 bg-[#bb3322] opacity-10"></div>
                </button>
                @endforeach
            </div>
            @endif
            
           
        </div>

        {{-- 2. PRODUCT INFO (Bagian Kanan tetap seperti request, ditambahkan font-serif) --}}
        <div class="font-serif">
            <span class="text-[#bb3322] font-bold tracking-wider uppercase text-xs bg-red-50 px-3 py-1 rounded-full border border-red-100">
                {{ $produk->jenis->nama ?? 'Kaos' }}
            </span>
            <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 mt-4 mb-4">{{ $produk->name }}</h1>
            
            <div class="prose text-gray-600 mb-8 text-sm leading-relaxed font-serif">
                {{ $produk->description ?? 'Deskripsi produk belum tersedia.' }}
            </div>

            {{-- Keunggulan Produk --}}
            <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm mb-6 font-serif">
                <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-star text-yellow-400 mr-2"></i> Keunggulan Produk
                </h4>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-600">
                    <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Bahan Cotton Premium</li>
                    <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Jahitan Rantai Kuat</li>
                    <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Warna Tidak Luntur</li>
                    <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Adem & Nyaman</li>
                    <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Pola Potongan Presisi</li>
                    <li class="flex items-center"><i class="fas fa-check-circle text-green-500 mr-2"></i> Quality Control Ketat</li>
                </ul>
            </div>
            
            {{-- Info Tambahan --}}
             @if(isset($produk->jenis_kain) || isset($produk->ketebalan))
            <div class="grid grid-cols-2 gap-4 font-serif">
                <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 text-center">
                    <span class="block text-xs text-gray-400 uppercase font-bold">Bahan</span>
                    <span class="font-bold text-gray-800">{{ $produk->jenis_kain->nama_kain ?? '-' }}</span>
                </div>
                 <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 text-center">
                    <span class="block text-xs text-gray-400 uppercase font-bold">Ketebalan</span>
                    <span class="font-bold text-gray-800">{{ $produk->ketebalan ?? '-' }}</span>
                </div>
            </div>
            @endif

        </div>
    </div>

    
    {{-- 3. TABEL HARGA MATRIX (Revisi: Filter Kolom, Format Harga, Logika Warna) --}}
    <div class="mb-16">
        <h3 class="text-2xl font-bold text-gray-900 mb-6 border-l-4 border-primary pl-4">Daftar Harga Lengkap</h3>
        
        {{-- LOGIKA 1: Filter Kolom Ukuran (Hanya tampilkan ukuran yang ada harganya) --}}
        @php
            // Ambil semua ID ukuran yang memiliki harga > 0 di list produk ini
            $activeSizeIds = $relatedProducts->flatMap(function($prod) {
                return $prod->harga->where('harga', '>', 0)->pluck('ukuran_id');
            })->unique();

            // Filter $allSizes agar hanya menampilkan kolom yang relevan
            $displaySizes = $allSizes->whereIn('id', $activeSizeIds);
        @endphp

        <div class="overflow-x-auto rounded-xl shadow border border-gray-200">
            <table class="w-full text-sm text-center border-collapse">
                {{-- REVISI 1: Header menggunakan warna #bb3322 --}}
                <thead class="bg-[#bb3322] text-white uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-4 py-4 border-r border-red-800 text-left">Jenis Produk</th>
                        <th class="px-4 py-4 border-r border-red-800">Varian</th>
                        <th class="px-4 py-4 border-r border-red-800">Kategori Warna</th>
                        {{-- Loop Hanya Ukuran yang Terinput --}}
                        @foreach($displaySizes as $size)
                            <th class="px-2 py-4 border-r border-red-800 w-16">{{ $size->nama_ukuran }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    {{-- Loop Group Varian --}}
                    @foreach($relatedProducts->groupBy('varian.nama') as $varianNama => $productsByVarian)
                        
                        {{-- LOGIKA 2 & 4: Grouping Warna Manual (Putih, Misty, Color) sesuai data_produk --}}
                        @php
                            $groupedByColorLogic = $productsByVarian->groupBy(function($item) {
                                // Ambil nama warna, lowercase, trim
                                $n = strtolower(trim($item->warna->nama_warna ?? ''));
                                
                                // Logic penentuan kategori sesuai data_produk.blade.php
                                if ($n === 'putih') return 'Putih';
                                if ($n === 'misty') return 'Misty';
                                return 'Color'; // Selain Putih & Misty dianggap Color
                            });

                            // Opsional: Urutkan agar Putih selalu diatas, lalu Misty, lalu Color
                            $sortedGroups = $groupedByColorLogic->sortBy(function($val, $key) {
                                $order = ['Putih' => 1, 'Misty' => 2, 'Color' => 3];
                                return $order[$key] ?? 99;
                            });
                        @endphp

                        @foreach($sortedGroups as $kategoriWarna => $items)
                            
                            {{-- Ambil item pertama untuk representasi baris --}}
                            @php $firstItem = $items->first(); @endphp
                            
                            <tr class="hover:bg-red-50 transition">
                                <td class="px-4 py-3 text-left font-bold text-gray-800 border-r">{{ $firstItem->jenis->nama }}</td>
                                <td class="px-4 py-3 font-medium text-gray-600 border-r">{{ $varianNama }}</td>
                                <td class="px-4 py-3 border-r">
                                    {{-- Badge Warna --}}
                                    <span class="px-2 py-1 rounded text-xs font-bold 
                                        {{ $kategoriWarna == 'Putih' ? 'bg-gray-100 border text-gray-600' : '' }}
                                        {{ $kategoriWarna == 'Misty' ? 'bg-gray-200 text-gray-700' : '' }}
                                        {{ $kategoriWarna == 'Color' ? 'bg-blue-100 text-blue-700' : '' }}">
                                        {{ $kategoriWarna }}
                                    </span>
                                </td>

                                {{-- Loop Column Harga (Hanya Kolom yang Terinput) --}}
                                @foreach($displaySizes as $size)
                                    @php
                                        // Cari harga untuk ukuran ini
                                        $priceFound = null;
                                        foreach($items as $prod) {
                                            $h = $prod->harga->where('ukuran_id', $size->id)->first();
                                            if($h && $h->harga > 0) {
                                                $priceFound = $h->harga;
                                                break;
                                            }
                                        }
                                    @endphp
                                    <td class="px-2 py-3 border-r text-gray-700 font-medium">
                                        {{-- REVISI 3 & 6: Format Harga Lengkap (Rp 50.000) --}}
                                        @if($priceFound)
                                            {{ number_format($priceFound, 0, ',', '.') }}
                                        @else
                                            <span class="text-gray-300">-</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>

                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-xs text-gray-500 mt-2 italic">* Harga dalam Rupiah (Rp). Harga dapat berubah sewaktu-waktu.</p>
    </div>

 {{-- 6. KALKULATOR HARGA SABLON (REVISI: Dropdown Kategori Warna & Ukuran Sablon Dinamis) --}}
    <div class="bg-white border border-gray-200 rounded-2xl shadow-lg p-6 lg:p-10 mb-16" id="calculator">
        <div class="flex items-center gap-4 mb-8 border-b pb-4">
            <div class="bg-primary text-white p-3 rounded-lg"><i class="fas fa-calculator fa-lg"></i></div>
            <div>
                <h3 class="text-2xl font-bold text-gray-800">Estimasi Harga Sablon</h3>
                <p class="text-sm text-gray-500">Hitung perkiraan harga total (Kaos + Sablon)</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Form Input --}}
            <div class="space-y-4">
                
                {{-- 1. Jenis Produk --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Jenis Produk</label>
                    <select x-model="calc.jenis" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        <option value="">-- Pilih Jenis --</option>
                        <template x-for="opt in jenisOptions" :key="opt">
                            <option :value="opt" x-text="opt"></option>
                        </template>
                    </select>
                </div>

                {{-- 2. Varian --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Varian</label>
                    <select x-model="calc.varian" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary" :disabled="!calc.jenis">
                        <option value="">-- Pilih Varian --</option>
                        <template x-for="opt in varianOptions" :key="opt">
                            <option :value="opt" x-text="opt"></option>
                        </template>
                    </select>
                </div>

                {{-- 3. Kategori Warna (FIXED: Mengambil dari Tabel Harga Matrix) --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Warna</label>
                    <select x-model="calc.warna" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary" :disabled="!calc.varian">
                        <option value="">-- Pilih Warna --</option>
                        <template x-for="opt in warnaOptions" :key="opt">
                            <option :value="opt" x-text="opt"></option>
                        </template>
                    </select>
                </div>

                {{-- 4. Ukuran Baju --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Ukuran Baju</label>
                    <select x-model="calc.sizeId" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        <option value="">-- Pilih Ukuran --</option>
                        @foreach($allSizes as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_ukuran }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- 5. Jenis Sablon (Dari Varian Data Jasa) --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Jenis Sablon</label>
                    <select x-model="calc.sablonVarian" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        <option value="">-- Tanpa Sablon / Pilih Jenis --</option>
                        {{-- Loop Varian Unik dari Data Jasa --}}
                        <template x-for="varianName in sablonVarianOptions" :key="varianName">
                            <option :value="varianName" x-text="varianName"></option>
                        </template>
                    </select>
                </div>

                {{-- 6. Ukuran Sablon (Dinamis berdasarkan Jenis Sablon) --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Ukuran Sablon</label>
                    <select x-model="calc.sablonPrice" class="w-full border-gray-300 rounded-lg focus:ring-primary focus:border-primary" :disabled="!calc.sablonVarian">
                        <option value="0">-- Pilih Ukuran Sablon --</option>
                        {{-- Loop Ukuran & Harga dari Data Jasa yang relevan --}}
                        <template x-for="size in sablonSizeOptions" :key="size.id">
                            <option :value="size.harga" x-text="size.label"></option>
                        </template>
                    </select>
                </div>

                <div class="bg-blue-50 p-3 rounded text-xs text-blue-700">
                    <i class="fas fa-info-circle mr-1"></i> Harga sablon bersifat estimasi sesuai ukuran area cetak.
                </div>
            </div>

            {{-- Result Display --}}
            <div class="bg-gray-900 text-white rounded-2xl p-6 flex flex-col justify-center items-center text-center">
                <span class="text-gray-400 text-sm uppercase tracking-widest mb-2">Estimasi Total</span>
                <div class="text-4xl font-bold text-green-400 mb-1" x-text="formatRupiah(calculateTotal())">Rp 0</div>
                <p class="text-xs text-gray-500">Per Pcs</p>
                
                <a href="#contact" class="mt-6 bg-white text-gray-900 px-6 py-2 rounded-full font-bold text-sm hover:bg-gray-200 transition">
                    Tanya Admin
                </a>
            </div>
        </div>
    </div>

   {{-- 4. REVIEW WARNA perkategori --}}
    <div class="mb-16" id="warna-section">
        <h3 class="text-2xl font-bold text-gray-900 mb-6 border-l-4 border-primary pl-4">Katalog Warna</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($warnaKategoris as $wk)
                <div class="bg-white rounded-xl shadow-sm border p-5 hover:shadow-md transition">
                    {{-- Judul Kategori (Biru, Merah, dll) --}}
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-lg text-gray-800">{{ $wk->nama }}</h4>
                        <span class="text-xs bg-gray-100 px-2 py-1 rounded-full text-gray-500">{{ $wk->warnas->count() }} Warna</span>
                    </div>

                    {{-- Preview Warna (Maksimal 5) --}}
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($wk->warnas->take(5) as $w)
                            <div class="w-8 h-8 rounded-full border shadow-sm" 
                                 style="background-color: {{ $w->kode_hex }};"
                                 title="{{ $w->nama_warna }}">
                            </div>
                        @endforeach
                        @if($wk->warnas->count() > 5)
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-xs text-gray-500 border">
                                +{{ $wk->warnas->count() - 5 }}
                            </div>
                        @endif
                    </div>

                   {{-- TOMBOL MENUJU HALAMAN KATALOG WARNA (REVISI PERBAIKAN ROUTE) --}}
                    <a href="{{ route('catalog.warna') }}" 
                       class="block w-full text-center py-2 border border-primary text-primary rounded-lg text-sm font-bold hover:bg-primary hover:text-white transition">
                        Lihat Detail Warna {{ $wk->nama }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>


  {{-- ===================================================================== --}}
    {{-- 5. SIZE CHART (STYLE: SECONDARY / OUTLINE)                            --}}
    {{-- Menggunakan BG Putih + Border Merah agar tidak "Double CTA"           --}}
    {{-- ===================================================================== --}}
    <div class="bg-white border-2 border-[#bb3322] rounded-[2.5rem] p-8 lg:p-10 text-center text-gray-900 mb-12 mx-auto max-w-5xl relative overflow-hidden">
        <div class="relative z-10">
            <h3 class="text-3xl font-bold mb-4 text-[#bb3322]">Bingung Menentukan Ukuran?</h3>
            <p class="text-gray-600 mb-8 max-w-2xl mx-auto">
                Gunakan panduan ukuran kami untuk memastikan kaos yang Anda pesan pas dan nyaman dipakai.
            </p>
            
            <a href="{{ route('catalog.size') }}" 
               class="inline-flex items-center justify-center bg-[#bb3322] text-white font-bold py-3 px-8 rounded-full hover:bg-red-800 transition transform hover:scale-105 shadow-md">
                <i class="fas fa-ruler-combined mr-2"></i> Cek Size Chart
            </a>
        </div>
        
        {{-- Dekorasi Tipis (Opacity Rendah) --}}
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-red-100 opacity-50 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-64 h-64 bg-gray-100 opacity-50 rounded-full blur-3xl"></div>
    </div>

    
    {{-- MODAL SIZE CHART (Tetap Sama, Tidak Perlu Diubah) --}}
    <div x-show="showSizeModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-75 p-4" x-cloak>
        <div @click.away="showSizeModal = false" class="bg-white rounded-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto p-6 relative">
            <button @click="showSizeModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600"><i class="fas fa-times fa-lg"></i></button>
            <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Panduan Ukuran (Size Chart)</h3>
            <div class="overflow-x-auto mb-6">
                <table class="w-full text-sm text-center border">
                    <thead class="bg-gray-100 font-bold">
                        <tr>
                            <th class="p-3 border">Size</th>
                            <th class="p-3 border">Lebar (cm)</th>
                            <th class="p-3 border">Panjang (cm)</th>
                            <th class="p-3 border">LD (cm)</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach($relatedProducts->first()->harga ?? [] as $h)
                         <tr>
                             <td class="p-2 border font-bold">{{ $h->ukuran->nama_ukuran ?? '-' }}</td>
                             <td class="p-2 border">{{ $h->lebar ?? '-' }}</td>
                             <td class="p-2 border">{{ $h->panjang ?? '-' }}</td>
                             <td class="p-2 border">{{ $h->ld ?? '-' }}</td>
                         </tr>
                         @endforeach
                    </tbody>
                </table>
            </div>
            <div class="bg-gray-50 p-4 rounded-xl">
                <h4 class="font-bold text-gray-700 mb-2">Cek Rekomendasi Ukuran</h4>
                <div class="flex gap-4 items-end">
                    <div class="flex-1">
                        <label class="text-xs text-gray-500">Berat Badan (kg)</label>
                        <input type="number" x-model="bb" class="w-full border rounded p-2 text-sm" placeholder="Ex: 60">
                    </div>
                    <div class="flex-1">
                        <label class="text-xs text-gray-500">Tinggi Badan (cm)</label>
                        <input type="number" x-model="tb" class="w-full border rounded p-2 text-sm" placeholder="Ex: 170">
                    </div>
                    <button class="bg-primary text-white px-4 py-2 rounded text-sm font-bold h-10">Cek</button>
                </div>
                <p class="text-xs text-gray-400 mt-2">*Fitur rekomendasi BB/TB akan segera hadir. Silakan gunakan tabel dimensi diatas.</p>
            </div>
        </div>
    </div>


    {{-- ===================================================================== --}}
    {{-- CTA WHATSAPP & LIHAT PRODUK LAIN (STYLE: PRIMARY / SOLID)             --}}
    {{-- Menggunakan BG Merah #bb3322 sesuai request                           --}}
    {{-- ===================================================================== --}}
    <div class="bg-[#bb3322] rounded-[2.5rem] p-10 text-center my-12 mx-auto max-w-5xl relative overflow-hidden text-white shadow-2xl" id="contact">
        
        {{-- Pattern Background Halus --}}
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>

        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-4 font-poppins">Tertarik dengan Produk Ini?</h2>
            <p class="text-red-100 mb-8 max-w-xl mx-auto text-lg">
                Silakan hubungi admin kami untuk konsultasi desain sablon, cek ketersediaan stok, atau pemesanan grosir.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                 @php
                    $adminPhone = \App\Models\CompanyProfile::first()->phone ?? '6289523363610';
                    $phoneRaw = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $adminPhone));
                    $pesan = "Halo Admin Zein T-Shirt, saya tertarik dengan produk: *" . ($produk->name ?? 'Produk') . "*. Bisa info stok dan detailnya?";
                @endphp

                {{-- Tombol WA (Putih agar kontras dengan BG Merah) --}}
                <a href="https://wa.me/{{ $phoneRaw }}?text={{ urlencode($pesan) }}" 
                   target="_blank" 
                   class="w-full sm:w-auto flex items-center justify-center bg-white text-[#bb3322] font-bold py-4 px-8 rounded-full shadow-lg hover:bg-gray-100 transition transform hover:-translate-y-1 gap-2">
                    <i class="fab fa-whatsapp text-2xl"></i> Pesan via WhatsApp
                </a>

                {{-- Tombol Lihat Lain (Outline Putih) --}}
                <a href="{{ route('catalog.harga') }}" 
                   class="w-full sm:w-auto flex items-center justify-center bg-transparent border-2 border-white text-white font-bold py-4 px-8 rounded-full hover:bg-white hover:text-[#bb3322] transition transform hover:-translate-y-1 gap-2">
                    <i class="fas fa-th-large"></i> Lihat Produk Lain
                </a>
            </div>
        </div>
    </div>

{{-- SCRIPT ALPINE JS (UPDATED) --}}
<script>
    function catalogDetail() {
        return {
            images: @json($slideImages),
            activeIndex: 0,
            
            // Raw Data
            productsData: @json($relatedProducts),
            sablonRawData: @json($sablonData),
            
            // Other Data
            showSizeModal: false,
            bb: '', tb: '',
        
            // Calculator State
            calc: {
                jenis: '',
                varian: '',
                warna: '',
                sizeId: '',
                sablonVarian: '', // Jenis Sablon (Varian)
                sablonPrice: 0    // Menyimpan Harga Langsung
            },
            
            init() {
                if (this.jenisOptions.length > 0) this.calc.jenis = this.jenisOptions[0];
                
                this.$watch('calc.jenis', () => { this.calc.varian = ''; this.calc.warna = ''; });
                this.$watch('calc.varian', () => { this.calc.warna = ''; });
                this.$watch('calc.sablonVarian', () => { this.calc.sablonPrice = 0; });
            },

            // --- COMPUTED OPTIONS (Cascading) ---
            get jenisOptions() {
                return [...new Set(this.productsData.map(p => p.jenis?.nama).filter(Boolean))];
            },
            get varianOptions() {
                if (!this.calc.jenis) return [];
                const filtered = this.productsData.filter(p => p.jenis?.nama === this.calc.jenis);
                return [...new Set(filtered.map(p => p.varian?.nama).filter(Boolean))];
            },
            get warnaOptions() {
                if (!this.calc.jenis || !this.calc.varian) return [];
                const filtered = this.productsData.filter(p => 
                    p.jenis?.nama === this.calc.jenis && 
                    p.varian?.nama === this.calc.varian
                );
                const categories = filtered.map(p => this.getWarnaCategory(p.warna?.nama_warna));
                return [...new Set(categories.filter(Boolean))];
            },

            // --- COMPUTED OPTIONS SABLON ---
            get sablonVarianOptions() {
                return [...new Set(this.sablonRawData.map(j => j.varian?.nama).filter(Boolean))];
            },

            get sablonSizeOptions() {
                if (!this.calc.sablonVarian) return [];
                const jasaTerpilih = this.sablonRawData.filter(j => j.varian?.nama === this.calc.sablonVarian);
                let options = [];
                jasaTerpilih.forEach(jasa => {
                    if(jasa.harga && jasa.harga.length > 0) {
                        jasa.harga.forEach(h => {
                            let label = (h.ukuran?.nama_ukuran ?? 'Standard') + ' (+ ' + this.formatRupiah(h.harga) + ')';
                            options.push({
                                id: h.id, 
                                harga: h.harga,
                                label: label
                            });
                        });
                    }
                });
                return options;
            },

            // --- METHODS ---
            getWarnaCategory(name) {
                if (!name) return 'None';
                const n = name.toLowerCase();
                if (n.includes('putih')) return 'Putih';
                if (n.includes('misty')) return 'Misty';
                return 'Color';
            },

            calculateTotal() {
                let total = 0;
                
                const product = this.productsData.find(p => 
                    p.jenis?.nama === this.calc.jenis &&
                    p.varian?.nama === this.calc.varian &&
                    this.getWarnaCategory(p.warna?.nama_warna) === this.calc.warna
                );

                if (product && this.calc.sizeId) {
                    const priceObj = product.harga.find(h => h.ukuran_id == this.calc.sizeId);
                    if (priceObj) total += parseInt(priceObj.harga);
                }

                total += parseInt(this.calc.sablonPrice || 0);

                return total;
            },

            nextImage() { this.activeIndex = (this.activeIndex + 1) % this.images.length; },
            prevImage() { this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length; },
            formatRupiah(angka) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka); }
        }
    }
</script>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection