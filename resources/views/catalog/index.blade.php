@extends('layouts.app')

@section('title', 'Katalog Produk - Zein T-Shirt')

@section('content')
<section id="katalog" class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8" 
         x-data="{ tab: 'harga', kategoriHarga: 'semua' }">

        {{-- ===================== --}}
        {{-- Judul dan Navigasi Tab --}}
        {{-- ===================== --}}
        <h2 class="text-2xl md:text-3xl font-bold text-center text-primary mb-8">
            Jelajahi Katalog Kami
        </h2>

        <div class="flex justify-center mb-10 border-b">
            <button @click="tab = 'harga'"
                    :class="tab === 'harga' ? 'border-b-2 border-primary text-primary font-semibold' : 'text-gray-500 hover:text-primary'"
                    class="px-6 py-2 focus:outline-none">
                Katalog Harga
            </button>
            <button @click="tab = 'warna'"
                    :class="tab === 'warna' ? 'border-b-2 border-primary text-primary font-semibold' : 'text-gray-500 hover:text-primary'"
                    class="px-6 py-2 focus:outline-none">
                Katalog Warna
            </button>
            <button @click="tab = 'size'"
                    :class="tab === 'size' ? 'border-b-2 border-primary text-primary font-semibold' : 'text-gray-500 hover:text-primary'"
                    class="px-6 py-2 focus:outline-none">
                Size Chart & Kalkulator
            </button>
        </div>

        {{-- ===================== --}}
        {{-- TAB 1: KATALOG HARGA --}}
        {{-- ===================== --}}
        <div x-show="tab === 'harga'" x-transition>
            <h3 class="text-xl font-semibold text-center text-gray-800 mb-6">
                Daftar Harga Produk Zein T-Shirt
            </h3>

            {{-- Pilihan kategori harga --}}
            <div class="flex justify-center mb-6 space-x-4">
                <button @click="kategoriHarga = 'semua'"
                        :class="kategoriHarga === 'semua' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-md transition">Semua</button>

                <button @click="kategoriHarga = 'kaos'"
                        :class="kategoriHarga === 'kaos' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-md transition">Kaos Polos</button>

                <button @click="kategoriHarga = 'dtf'"
                        :class="kategoriHarga === 'dtf' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-700'"
                        class="px-4 py-2 rounded-md transition">Sablon DTF</button>
            </div>

            {{-- Tabel harga --}}
            <div class="overflow-x-auto bg-white shadow rounded-2xl">
                <table class="min-w-full border border-gray-200 text-center text-sm">
                    <thead class="bg-gray-100 text-gray-700 font-semibold">
                        <tr>
                            <th class="py-3 px-4 border">Jenis Produk</th>
                            <th class="py-3 px-4 border">Warna</th>
                            <th class="py-3 px-4 border">Ukuran</th>
                            <th class="py-3 px-4 border">Deskripsi</th>
                            <th class="py-3 px-4 border">Harga Satuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($hargas as $harga)
                            <tr 
                                x-show="
                                    kategoriHarga === 'semua' || 
                                    (kategoriHarga === 'kaos' && '{{ strtolower($harga->jenis_produk) }}'.includes('kaos')) ||
                                    (kategoriHarga === 'dtf' && '{{ strtolower($harga->jenis_produk) }}'.includes('dtf'))
                                "
                                class="hover:bg-gray-50">
                                <td class="py-2 px-4 border font-medium text-gray-800">
                                    {{ $harga->jenis_produk }}
                                </td>
                                <td class="py-2 px-4 border">{{ $harga->warna->nama_warna ?? '-' }}</td>
                                <td class="py-2 px-4 border">{{ $harga->ukuran->nama_ukuran ?? '-' }}</td>
                                <td class="py-2 px-4 border">{{ $harga->deskripsi ?? '-' }}</td>
                                <td class="py-2 px-4 border text-primary font-semibold">
                                    Rp{{ number_format($harga->harga_satuan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-3 text-gray-500">Belum ada data harga.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ===================== --}}
        {{-- TAB 2: KATALOG WARNA --}}
        {{-- ===================== --}}
        <div x-show="tab === 'warna'" x-transition>
            <h3 class="text-xl font-semibold text-center text-gray-800 mb-8">Galeri Warna</h3>

            @forelse ($kategoriWarnas as $kategori)
                <div class="mb-10">
                    <h4 class="text-lg font-bold text-gray-800 mb-4">{{ $kategori->nama_kategori }}</h4>
                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-4">
                        @foreach ($kategori->warnas as $warna)
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full border mb-2" 
                                     style="background-color: {{ $warna->kode_hex ?? '#ccc' }}"></div>
                                <p class="text-xs font-medium text-gray-800 text-center">{{ $warna->nama_warna }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500">Belum ada data warna yang diinput dari dashboard.</p>
            @endforelse
        </div>

        {{-- ===================== --}}
        {{-- TAB 3: SIZE CHART --}}
        {{-- ===================== --}}
        <div x-show="tab === 'size'" x-transition>
            <h3 class="text-xl font-semibold text-center text-gray-800 mb-8">Panduan Ukuran & Kalkulator</h3>

            <div class="grid md:grid-cols-2 gap-10">
                {{-- Size Chart --}}
                <div>
                    <h4 class="font-semibold text-primary mb-3">Kaos Oblong Dewasa</h4>
                    <table class="min-w-full border text-sm text-center mb-8">
                        <thead class="bg-gray-100">
                            <tr><th class="border py-2">Ukuran</th><th class="border">Lebar (cm)</th><th class="border">Panjang (cm)</th></tr>
                        </thead>
                        <tbody>
                            <tr><td class="border py-1">S</td><td class="border">47</td><td class="border">69</td></tr>
                            <tr><td class="border py-1">M</td><td class="border">49</td><td class="border">71</td></tr>
                            <tr><td class="border py-1">L</td><td class="border">51</td><td class="border">73</td></tr>
                            <tr><td class="border py-1">XL</td><td class="border">53</td><td class="border">75</td></tr>
                        </tbody>
                    </table>
                </div>

                {{-- Kalkulator --}}
                <div class="bg-white shadow rounded-2xl p-6">
                    <h4 class="font-semibold text-primary mb-4">Kalkulator Ukuran</h4>
                    <form id="sizeCalculator" class="space-y-4">
                        <div>
                            <label class="block text-sm text-gray-700">Tinggi Badan (cm)</label>
                            <input type="number" id="tinggi" class="border border-gray-300 rounded-md w-full p-2">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-700">Berat Badan (kg)</label>
                            <input type="number" id="berat" class="border border-gray-300 rounded-md w-full p-2">
                        </div>
                        <button type="button" onclick="hitungUkuran()" class="w-full bg-primary text-white py-2 rounded-md">Cari Ukuran Saya</button>
                        <p id="hasilUkuran" class="mt-3 text-center text-gray-700 font-medium"></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function hitungUkuran() {
    const tinggi = document.getElementById('tinggi').value;
    const berat = document.getElementById('berat').value;
    const hasil = document.getElementById('hasilUkuran');

    if (!tinggi || !berat) {
        hasil.textContent = "Harap isi tinggi dan berat badan Anda.";
        return;
    }

    let ukuran = "L";
    if (berat < 50) ukuran = "S";
    else if (berat < 60) ukuran = "M";
    else if (berat < 70) ukuran = "L";
    else ukuran = "XL";

    hasil.textContent = `Ukuran yang disarankan: ${ukuran}`;
}
</script>
@endsection
