@extends('layouts.app')

@section('title', 'Katalog Warna - Zein T-Shirt')

@section('content')
<div class="pt-10 pb-20 container mx-auto px-4 lg:px-8">

    {{-- Header --}}
    <div class="text-center mb-12">
        <span class="text-[#bb3322] font-bold tracking-widest uppercase text-xs mb-2 block">Color Palette</span>
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Katalog Warna Kain</h1>
        <p class="text-gray-500 max-w-2xl mx-auto">
            Temukan variasi warna lengkap untuk kebutuhan seragam dan kaos Anda.
        </p>
    </div>

    {{-- Navigasi Tab --}}
    <div class="flex justify-center gap-4 mb-10 overflow-x-auto pb-2">
        <a href="{{ route('catalog.harga') }}" class="px-6 py-2 rounded-full bg-white text-gray-600 border hover:border-[#bb3322] hover:text-[#bb3322] transition whitespace-nowrap">Daftar Harga</a>
        <a href="{{ route('catalog.warna') }}" class="px-6 py-2 rounded-full bg-[#bb3322] text-white font-bold shadow-md whitespace-nowrap">Katalog Warna</a>
        <a href="{{ route('catalog.size') }}" class="px-6 py-2 rounded-full bg-white text-gray-600 border hover:border-[#bb3322] hover:text-[#bb3322] transition whitespace-nowrap">Size Chart</a>
    </div>

    {{-- Grid Kategori Warna --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($katalogWarna as $kategori)
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition duration-300">
                <div class="bg-gray-50 p-4 border-b flex justify-between items-center">
                    <h3 class="font-bold text-lg text-gray-800">{{ $kategori->nama }}</h3>
                    <span class="bg-white border px-2 py-1 rounded-md text-xs font-bold text-gray-500">
                        {{ $kategori->warnas->count() }} Warna
                    </span>
                </div>
                
                <div class="p-6">
                    @if($kategori->warnas->count() > 0)
                        <div class="grid grid-cols-4 gap-4">
                            @foreach($kategori->warnas as $warna)
                                <div class="flex flex-col items-center group">
                                    <div class="w-12 h-12 rounded-full shadow-md border-2 border-white ring-2 ring-gray-100 group-hover:ring-[#bb3322] transition transform group-hover:scale-110 mb-2"
                                         style="background-color: {{ $warna->kode_hex }};"
                                         title="{{ $warna->nama_warna }}">
                                    </div>
                                    <span class="text-[10px] text-center text-gray-600 font-medium leading-tight px-1">
                                        {{ $warna->nama_warna }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6 text-gray-400 italic text-sm">
                            Belum ada data warna.
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    {{-- CTA --}}
    <div class="mt-16 bg-gray-900 rounded-2xl p-8 text-center relative overflow-hidden">
        <div class="relative z-10">
            <h3 class="text-2xl font-bold text-white mb-2">Tidak menemukan warna yang dicari?</h3>
            <p class="text-gray-400 mb-6">Hubungi admin kami untuk menanyakan ketersediaan warna custom atau stok terbaru.</p>
            <a href="{{ route('contact') }}" class="inline-block bg-[#bb3322] text-white px-8 py-3 rounded-full font-bold hover:bg-red-700 transition">
                Hubungi Admin
            </a>
        </div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl -mr-16 -mt-16"></div>
    </div>
</div>
@endsection