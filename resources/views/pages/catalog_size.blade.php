@extends('layouts.app')

@section('title', 'Panduan Ukuran (Size Chart) - Zein T-Shirt')

@section('content')
<div class="pt-10 pb-20 container mx-auto px-4 lg:px-8">

    {{-- Header --}}
    <div class="text-center mb-12">
        <span class="text-[#bb3322] font-bold tracking-widest uppercase text-xs mb-2 block">Size Guide</span>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Panduan Ukuran Standar</h1>
        <p class="text-gray-500 max-w-2xl mx-auto">
            Pastikan ukuran kaos pas di badan Anda. Gunakan tabel di bawah atau kalkulator pintar kami.
        </p>
    </div>

    {{-- Navigasi Tab --}}
    <div class="flex justify-center gap-4 mb-10 overflow-x-auto pb-2">
        <a href="{{ route('catalog.harga') }}" class="px-6 py-2 rounded-full bg-white text-gray-600 border hover:border-[#bb3322] hover:text-[#bb3322] transition whitespace-nowrap">Daftar Harga</a>
        <a href="{{ route('catalog.warna') }}" class="px-6 py-2 rounded-full bg-white text-gray-600 border hover:border-[#bb3322] hover:text-[#bb3322] transition whitespace-nowrap">Katalog Warna</a>
        <a href="{{ route('catalog.size') }}" class="px-6 py-2 rounded-full bg-[#bb3322] text-white font-bold shadow-md whitespace-nowrap">Size Chart</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
        
        {{-- KOLOM KIRI: Tabel Size Chart (Tetap Ada) --}}
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden order-2 lg:order-1">
            <div class="bg-gray-800 p-4 text-center">
                <h3 class="text-white font-bold">Tabel Dimensi (CM)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-center">
                    <thead class="bg-gray-50 text-gray-700 font-bold uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4 border-b">Ukuran</th>
                            <th class="px-6 py-4 border-b">Lebar (±)</th>
                            <th class="px-6 py-4 border-b">Panjang (±)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($sizeChart as $size)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-bold text-lg text-gray-800">{{ $size->nama_ukuran }}</td>
                                <td class="px-6 py-4 text-gray-600">
                                    @if($size->nama_ukuran == 'S') 47-48 cm
                                    @elseif($size->nama_ukuran == 'M') 49-50 cm
                                    @elseif($size->nama_ukuran == 'L') 51-52 cm
                                    @elseif($size->nama_ukuran == 'XL') 53-54 cm
                                    @elseif($size->nama_ukuran == 'XXL') 56-57 cm
                                    @else - @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    @if($size->nama_ukuran == 'S') 67-68 cm
                                    @elseif($size->nama_ukuran == 'M') 70-71 cm
                                    @elseif($size->nama_ukuran == 'L') 72-73 cm
                                    @elseif($size->nama_ukuran == 'XL') 74-75 cm
                                    @elseif($size->nama_ukuran == 'XXL') 77-78 cm
                                    @else - @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500 italic">Data ukuran belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 bg-gray-50 text-xs text-gray-500 text-center">
                * Toleransi ukuran jahit ± 1-2 cm. Ukuran di atas adalah standar umum Zein T-Shirt.
            </div>
        </div>

        {{-- KOLOM KANAN: Kalkulator Ukuran Pintar (Baru) --}}
        <div class="order-1 lg:order-2">
            <div class="bg-gradient-to-br from-[#bb3322] to-red-700 rounded-2xl shadow-xl p-8 text-white relative overflow-hidden" x-data="sizeCalculator()">
                
                {{-- Background Dekorasi --}}
                <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
                <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-32 h-32 bg-black opacity-10 rounded-full blur-2xl"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-white/20 p-2 rounded-lg">
                            <i class="fas fa-calculator text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-xl">Cek Ukuran Saya</h3>
                            <p class="text-red-100 text-xs">Rekomendasi berdasarkan BMI sederhana</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        {{-- Input Berat Badan --}}
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1 text-red-100">Berat Badan (KG)</label>
                            <input type="number" x-model="weight" placeholder="Contoh: 65" 
                                   class="w-full bg-white/10 border border-red-400/30 rounded-lg px-4 py-3 text-white placeholder-red-200 focus:outline-none focus:bg-white/20 transition text-center font-bold text-lg">
                        </div>

                        {{-- Input Tinggi Badan --}}
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1 text-red-100">Tinggi Badan (CM)</label>
                            <input type="number" x-model="height" placeholder="Contoh: 170" 
                                   class="w-full bg-white/10 border border-red-400/30 rounded-lg px-4 py-3 text-white placeholder-red-200 focus:outline-none focus:bg-white/20 transition text-center font-bold text-lg">
                        </div>

                        {{-- Tombol Hitung --}}
                        <button @click="calculateSize()" 
                                class="w-full bg-white text-[#bb3322] font-bold py-3 rounded-lg shadow-md hover:bg-gray-50 transition transform active:scale-95 mt-2">
                            Rekomendasikan Ukuran
                        </button>
                    </div>

                    {{-- Hasil Rekomendasi --}}
                    <div x-show="recommendedSize" x-transition class="mt-8 text-center bg-black/20 rounded-xl p-4 border border-white/10">
                        <p class="text-sm text-red-100 mb-1">Ukuran yang direkomendasikan:</p>
                        <h2 class="text-5xl font-bold mb-2" x-text="recommendedSize"></h2>
                        <p class="text-xs text-red-200 italic" x-text="recommendationNote"></p>
                    </div>
                </div>
            </div>

            {{-- Tips Tambahan --}}
            <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg">
                <div class="flex gap-3">
                    <i class="fas fa-info-circle text-blue-500 mt-1"></i>
                    <div>
                        <h4 class="font-bold text-blue-900 text-sm">Tips Memilih:</h4>
                        <p class="text-xs text-blue-800 mt-1">
                            Jika Anda suka pakaian yang lebih longgar (oversize), disarankan naik 1 tingkat ukuran dari rekomendasi di atas.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Script Kalkulator (Alpine.js Logic) --}}
<script>
    function sizeCalculator() {
        return {
            weight: '',
            height: '',
            recommendedSize: null,
            recommendationNote: '',

            calculateSize() {
                let w = parseFloat(this.weight);
                let h = parseFloat(this.height);

                if (!w || !h) {
                    alert("Mohon isi berat dan tinggi badan terlebih dahulu.");
                    return;
                }

                // Logika Sederhana (Bisa disesuaikan dengan standar konveksi Anda)
                // Ini adalah pendekatan umum untuk kaos standar distro Indonesia
                
                let size = '';
                
                // Logika Kombinasi Berat & Tinggi
                if (w < 50) {
                    size = 'S';
                } else if (w >= 50 && w <= 60) {
                    size = (h > 170) ? 'M' : 'S'; 
                } else if (w > 60 && w <= 70) {
                    size = (h > 175) ? 'L' : 'M';
                } else if (w > 70 && w <= 80) {
                    size = (h > 180) ? 'XL' : 'L';
                } else if (w > 80 && w <= 95) {
                    size = 'XL';
                } else {
                    size = 'XXL';
                }

                this.recommendedSize = size;
                this.recommendationNote = `Berdasarkan BB ${w}kg & TB ${h}cm`;
            }
        }
    }
</script>
@endsection