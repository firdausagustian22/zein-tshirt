@extends('layouts.app')

@section('title', 'Beranda - Zein T-Shirt Konveksi Custom Sidoarjo')

@section('content')

    <!-- Hero Section dengan Slider (Hanya Gambar) -->
    <section class="mb-16 md:mb-20 relative overflow-hidden rounded-lg shadow-lg group"
             x-data="{
                currentSlide: 0,
                slides: [
                    // Ganti dengan path gambar Anda di dalam folder 'public'
                    { image: '{{ asset('images/slider/slide1.jpg') }}', alt: 'Kaos Custom Zein T-Shirt' },
                    { image: '{{ asset('images/slider/slide2.jpg') }}', alt: 'Pilihan Warna Kaos Zein T-Shirt' },
                    { image: '{{ asset('images/slider/slide3.jpg') }}', alt: 'Workshop Produksi Zein T-Shirt' }
                ],
                totalSlides() { return this.slides.length; },
                nextSlide() { this.currentSlide = (this.currentSlide + 1) % this.totalSlides(); },
                prevSlide() { this.currentSlide = (this.currentSlide - 1 + this.totalSlides()) % this.totalSlides(); },
                autoSlide() { let timer = setInterval(() => { this.nextSlide(); }, 5000); }
             }"
             x-init="autoSlide()">

        <!-- Slides Container -->
        <div class="relative h-64 md:h-[500px] w-full flex transition-transform duration-700 ease-in-out"
             :style="'transform: translateX(-' + currentSlide * 100 + '%)'">
            <template x-for="(slide, index) in slides" :key="index">
                <div class="w-full h-full flex-shrink-0 relative">
                    <img :src="slide.image" :alt="slide.alt" class="w-full h-full object-cover"
                         onerror="this.onerror=null;this.src='https://placehold.co/1200x500/EEEEEE/FFFFFF?text=Gambar+Error';">
                </div>
            </template>
        </div>

        <!-- Tombol Navigasi (Lebih Halus) -->
        <button @click="prevSlide()" aria-label="Slide Sebelumnya" class="absolute top-1/2 left-3 md:left-5 transform -translate-y-1/2 bg-white bg-opacity-70 text-gray-700 p-2 rounded-full hover:bg-opacity-100 focus:outline-none z-10 transition duration-300 opacity-0 group-hover:opacity-100">
            <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <button @click="nextSlide()" aria-label="Slide Berikutnya" class="absolute top-1/2 right-3 md:right-5 transform -translate-y-1/2 bg-white bg-opacity-70 text-gray-700 p-2 rounded-full hover:bg-opacity-100 focus:outline-none z-10 transition duration-300 opacity-0 group-hover:opacity-100">
             <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>

        <!-- Titik Pagination (Lebih Menonjol) -->
        <div class="absolute bottom-5 left-1/2 transform -translate-x-1/2 flex space-x-3 z-10">
            <template x-for="(slide, index) in slides" :key="index">
                <button @click="currentSlide = index" :aria-label="'Ke Slide ' + (index + 1)"
                        :class="{'bg-primary scale-110 ring-2 ring-primary ring-offset-1 ring-offset-black/20': currentSlide === index, 'bg-gray-300 bg-opacity-70 hover:bg-white': currentSlide !== index}"
                        class="w-2.5 h-2.5 rounded-full focus:outline-none transition-all duration-300"></button>
            </template>
        </div>
    </section>

    <!-- Ringkasan Katalog Section (Desain Kartu Baru) -->
    <section class="mb-16 md:mb-20">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-4 font-poppins">Produk & Layanan</h2>
        <p class="text-center text-gray-600 mb-12 max-w-xl mx-auto">Temukan berbagai pilihan kaos berkualitas dan jasa sablon custom sesuai kebutuhan Anda.</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">
            @php
                $catalogSummary = [
                    ['title' => 'Kaos 30s', 'subtitle' => 'Kaos Combed 30s', 'desc' => 'Pilihan populer, nyaman & adem. Tersedia lengan pendek & panjang.', 'link' => route('catalog.index') . '#harga', 'icon' => 'fas fa-tshirt'],
                    ['title' => 'Kaos 24s', 'subtitle' => 'Kaos Combed 24s', 'desc' => 'Lebih tebal dari 30s. Cocok untuk cuaca lebih dingin.', 'link' => route('catalog.index') . '#harga', 'icon' => 'fas fa-tshirt'],
                    ['title' => 'Kaos Polo', 'subtitle' => 'Kaos Polo Pique', 'desc' => 'Tampilan kasual rapi dengan bahan Combed & CVC Pique.', 'link' => route('catalog.index') . '#harga', 'icon' => 'fas fa-user-tie'], // Contoh ikon berbeda
                    ['title' => 'Rib & Tunik', 'subtitle' => 'Kaos Rib & Tunik', 'desc' => 'Produk akan segera hadir. Hubungi kami untuk info.', 'link' => route('contact'), 'icon' => 'fas fa-female'], // Contoh ikon berbeda
                    ['title' => 'Sablon DTF', 'subtitle' => 'Jasa Sablon DTF', 'desc' => 'Cetak desain custom Anda dengan kualitas terbaik pada kaos polos.', 'link' => route('catalog.index') . '#harga', 'icon' => 'fas fa-paint-brush'],
                    ['title' => 'Warna & Ukuran', 'subtitle' => 'Pilihan Lengkap', 'desc' => 'Jelajahi galeri warna dan temukan ukuran pas Anda.', 'link' => route('catalog.index') . '#warna', 'icon' => 'fas fa-palette'],
                ];
            @endphp

            @foreach($catalogSummary as $item)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden group border border-gray-100 hover:shadow-xl transition-shadow duration-300 flex flex-col">
                <a href="{{ $item['link'] }}" class="block p-6 flex-grow">
                    <div class="flex items-center mb-4">
                        <div class="bg-primary text-white rounded-full p-3 mr-4">
                            <i class="{{ $item['icon'] }} fa-lg"></i>
                        </div>
                        <div>
                             <h3 class="text-xl font-semibold font-poppins text-gray-800 group-hover:text-primary transition-colors">{{ $item['title'] }}</h3>
                             <p class="text-sm text-gray-500">{{ $item['subtitle'] }}</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mb-4 h-16">{{ $item['desc'] }}</p>
                </a>
                <div class="px-6 pb-6 mt-auto">
                    <a href="{{ $item['link'] }}" class="inline-block text-sm font-medium text-primary hover:underline group-hover:font-semibold transition-all">
                        {{ $item['title'] === 'Rib & Tunik' ? 'Hubungi Kami' : 'Lihat Opsi' }}
                        <span class="inline-block transition-transform group-hover:translate-x-1 motion-reduce:transform-none">&rarr;</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
         <div class="text-center mt-12">
            <a href="{{ route('catalog.index') }}" class="btn-primary inline-flex items-center shadow-md hover:shadow-lg transition-shadow">
                Lihat Katalog Lengkap <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>

     <!-- Tentang Kami (Singkat) Section - Desain Baru -->
    <section class="mb-16 md:mb-20 bg-gradient-to-r from-red-50 via-white to-orange-50 py-16 px-6 rounded-lg">
        <div class="container mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div class="relative group">
                 <div class="absolute inset-0 bg-primary rounded-lg transform -rotate-3 group-hover:rotate-0 transition-transform duration-300 opacity-20"></div>
                 <img src="{{ asset('images/logo4.png') }}" alt="Workshop Zein T-Shirt" class="rounded-lg shadow-xl relative z-10"
                      onerror="this.onerror=null;this.src='https://placehold.co/500x350/EEEEEE/777777?text=Workshop+Zein';">
            </div>
            <div class="text-left md:pl-8">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-5 font-poppins">Tentang Kami</h2>
                <p class="text-gray-700 leading-relaxed mb-6">
                    <strong>Zein T-shirt</strong> adalah konveksi custom terpercaya di Sidoarjo. Kami menghadirkan kaos polos, polo, tunik, dan sablon DTF berkualitas tinggi sesuai keinginan Anda, dengan komitmen pada harga terbaik dan pelayanan prima.
                </p>
                <a href="{{ route('about') }}" class="inline-flex items-center text-primary hover:text-primary-dark font-semibold group">
                    Cerita Kami Selengkapnya
                    <span class="inline-block transition-transform group-hover:translate-x-1 motion-reduce:transform-none ml-1">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Kontak (Singkat) Section - Desain Baru -->
    <section class="text-center bg-gray-800 text-white py-16 px-6 rounded-lg shadow-xl relative overflow-hidden">
         {{-- Background pattern (optional) --}}
         <div class="absolute inset-0 opacity-10 bg-repeat" style="background-image: url('data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\' fill-rule=\'evenodd\'%3E%3Cpath d=\'M0 40L40 0H20L0 20M40 40V20L20 40\'/%3E%3C/g%3E%3C/svg%3E');"></div>

         <div class="relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold mb-5 font-poppins">Siap Wujudkan Kaus Impian Anda?</h2>
            <p class="mb-8 max-w-xl mx-auto text-gray-300">Hubungi tim kami via WhatsApp untuk konsultasi gratis atau kunjungi workshop kami langsung di Sidoarjo.</p>
            <div class="flex flex-wrap justify-center items-center gap-4">
                <a href="https://wa.me/6289523363610?text=Halo%20Zein%20T-Shirt..." target="_blank" rel="noopener noreferrer" class="inline-flex items-center bg-primary text-white px-8 py-3 rounded-md font-semibold hover:bg-primary-dark transition duration-300 shadow-lg text-lg transform hover:scale-105">
                    <i class="fab fa-whatsapp mr-2"></i> Chat Sekarang
                </a>
                <a href="{{ route('contact') }}#map" class="inline-flex items-center bg-white text-gray-800 px-8 py-3 rounded-md font-semibold hover:bg-gray-200 transition duration-300 shadow-lg text-lg transform hover:scale-105">
                    <i class="fas fa-map-marker-alt mr-2"></i> Temukan Lokasi
                </a>
            </div>
         </div>
    </section>

@endsection

@push('scripts')
{{-- Script Alpine.js sudah ada di layout utama untuk slider --}}
@endpush

