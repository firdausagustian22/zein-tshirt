@extends('layouts.app')

@section('title', 'Katalog Produk & Harga - Zein T-Shirt')

@section('content')
<div x-data="{ showSizeChart: false }" class="pt-24 pb-20 container mx-auto px-6">

    {{-- ================= HEADER ================= --}}
    <div class="text-center mb-16">
        <span class="text-primary font-bold tracking-widest uppercase text-xs mb-2 block">Daftar Harga & Produk</span>
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 font-poppins">Katalog Koleksi</h1>
        <p class="text-gray-500 max-w-2xl mx-auto text-lg">
            Jelajahi pilihan bahan terbaik, variasi warna lengkap, dan harga transparan untuk kebutuhan konveksi Anda.
        </p>

 {{-- Navigasi Tab --}}
    <div class="flex justify-center gap-4 mb-10 overflow-x-auto pb-2">
        <a href="{{ route('catalog.harga') }}" class="px-6 py-2 rounded-full bg-[#bb3322] text-white font-bold shadow-md whitespace-nowrap">Katalog Harga</a>
        <a href="{{ route('catalog.warna') }}" class="px-6 py-2 rounded-full bg-white text-gray-600 border hover:border-[#bb3322] hover:text-[#bb3322] transition whitespace-nowrap">Katalog Warna</a>
        <a href="{{ route('catalog.size') }}" class="px-6 py-2 rounded-full bg-white text-gray-600 border hover:border-[#bb3322] hover:text-[#bb3322] transition whitespace-nowrap">Size Chart</a>
    </div>

    

    {{-- ================= SECTION 2: LIST PRODUK (LOOP PER JENIS) ================= --}}
    <div class="space-y-16">
        @forelse($katalogHarga as $jenis)
            {{-- Hanya tampilkan jenis yang memiliki produk --}}
            @if($jenis->produks->count() > 0)
            <div id="kategori-{{ Str::slug($jenis->nama) }}">
                <div class="flex items-center gap-4 mb-8">
                    <h2 class="text-3xl font-bold text-gray-900">{{ $jenis->nama }}</h2>
                    <div class="h-1 flex-grow bg-gray-100 rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
                    @foreach($jenis->produks as $produk)
                    <div class="bg-white rounded-xl shadow-sm hover:shadow-2xl transition duration-500 border border-gray-100 flex flex-col h-full group overflow-hidden">
                        
                        {{-- Gambar Produk --}}
                        <div class="h-64 overflow-hidden bg-gray-100 relative">
                            <img src="{{ $produk->image ? asset('storage/'.$produk->image) : 'https://placehold.co/400x400?text=No+Image' }}" 
                                 class="w-full h-full object-cover transition duration-700 group-hover:scale-110 group-hover:rotate-1"
                                 alt="{{ $produk->name }}">
                            
                            {{-- Overlay Quick Action --}}
                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                <a href="{{ route('catalog.show', $produk->slug ?? $produk->id) }}" 
                                   class="bg-white text-gray-900 px-6 py-2 rounded-full font-bold text-sm transform translate-y-4 group-hover:translate-y-0 transition duration-300 shadow-lg hover:bg-primary hover:text-white">
                                    Lihat Detail
                                </a>
                            </div>

                            {{-- Badge Varian --}}
                            @if($produk->varian)
                                <div class="absolute top-3 right-3 bg-gray-900 text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider shadow-md">
                                    {{ $produk->varian->nama }}
                                </div>
                            @endif
                        </div>

                        {{-- Info Produk --}}
                        <div class="p-5 flex flex-col flex-grow relative">
                            <h3 class="font-bold text-lg mb-1 text-gray-900 group-hover:text-primary transition-colors line-clamp-1">
                                <a href="{{ route('catalog.show', $produk->slug ?? $produk->id) }}">
                                    {{ $produk->name ?? 'Produk Tanpa Nama' }}
                                </a>
                            </h3>
                            <p class="text-xs text-gray-500 mb-4">{{ $produk->warna->nama_warna ?? 'Warna Custom' }}</p>
                            
                            {{-- Deskripsi Pendek --}}
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2 leading-relaxed">
                                {{ $produk->description }}
                            </p>
                            
                            {{-- Harga --}}
                            <div class="mt-auto pt-4 border-t border-gray-100 flex justify-between items-center">
                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase tracking-wide">Mulai Dari</p>
                                    <span class="font-bold text-lg text-primary">
                                        @if($produk->harga->isNotEmpty())
                                            Rp {{ number_format($produk->harga->min('harga'), 0, ',', '.') }}
                                        @else
                                            <span class="text-xs text-gray-400">Hubungi Admin</span>
                                        @endif
                                    </span>
                                </div>
                                <a href="{{ route('catalog.show', $produk->slug ?? $produk->id) }}" 
                                   class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-primary hover:text-white transition shadow-sm">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        @empty
            <div class="col-span-full text-center py-20 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                <i class="fas fa-box-open text-6xl mb-4 text-gray-300"></i>
                <h3 class="text-xl font-bold text-gray-600">Katalog Belum Tersedia</h3>
                <p class="text-gray-500 mt-2">Admin belum menambahkan data produk ke dalam katalog.</p>
            </div>
        @endforelse
    </div>

    {{-- ================= MODAL SIZE CHART ================= --}}
    <div x-show="showSizeChart" 
         style="display: none;"
         class="fixed inset-0 z-50 overflow-y-auto" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        {{-- Backdrop --}}
        <div x-show="showSizeChart"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" 
             @click="showSizeChart = false"></div>

        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
            <div x-show="showSizeChart"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-3xl sm:w-full">
                
                {{-- Modal Header --}}
                <div class="bg-primary px-6 py-4 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <i class="fas fa-ruler-combined mr-2"></i> Panduan Ukuran (Size Chart)
                    </h3>
                    <button @click="showSizeChart = false" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                {{-- Modal Body --}}
                <div class="px-6 py-8">
                    <p class="text-gray-600 mb-6 text-sm">
                        Berikut adalah standar ukuran yang kami gunakan. Pastikan Anda mengukur dengan benar sebelum memesan (toleransi jahit 1-2 cm).
                    </p>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600 border rounded-lg overflow-hidden">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-6 py-3 border-b">Nama Ukuran</th>
                                    {{-- Kolom tambahan jika nanti ada detail PxL --}}
                                    <th class="px-6 py-3 border-b text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($sizeChart as $size)
                                <tr class="bg-white hover:bg-gray-50">
                                    <td class="px-6 py-4 font-bold text-gray-900">
                                        {{ $size->nama_ukuran }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($size->status)
                                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Tersedia</span>
                                        @else
                                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">Kosong</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-4 text-center text-gray-500">
                                        Data ukuran belum tersedia.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="bg-gray-50 px-6 py-4 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="showSizeChart = false" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection