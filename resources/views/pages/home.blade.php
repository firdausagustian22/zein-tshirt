@extends('layouts.app')

@section('title', 'Beranda - Zein T-Shirt Konveksi')

{{-- 1. HERO SECTION (Revolution Style + Data dari Backend) --}}
@section('hero')
    {{-- 1. Style Wajib untuk mencegah Layar Putih (FOUC) & Animasi Kenburns --}}
    <style>
        [x-cloak] { display: none !important; }
        .gsap-text-container { opacity: 0; } /* Default sembunyi agar tidak kedip */

        /* Definisi Kenburns Effect sesuai class yang ada di kode Anda */
        @keyframes kenburns {
            0% { transform: scale(1); }
            100% { transform: scale(1.15); }
        }
        .animate-kenburns {
            animation: kenburns 10s ease-out infinite alternate;
        }
    </style>

    {{-- 2. SECTION UTAMA (Ditambah x-cloak) --}}
    <section id="home" 
             x-data="heroSlider()"
             x-init="initSlider()"
             x-cloak
             class="hero-slider relative w-full h-screen bg-gray-900 text-white overflow-hidden">


        {{-- LOOPING SLIDE --}}
        <template x-for="(slide, index) in slides" :key="index">
            <div class="absolute inset-0 w-full h-full"
                 x-show="activeSlide === index"
                 style="display: none;"
                 x-transition:enter="transition ease-out duration-1000"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-1000"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"> 
                {{-- 1. GAMBAR BACKGROUND (Dengan Efek Kenburns) --}}
                <div class="absolute inset-0 bg-cover bg-center animate-kenburns" 
                     :style="`background-image: url('${slide.image}')`">
                </div>
                
                {{-- 2. OVERLAY --}}
                <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/35 to-black/10"></div>

                {{-- 3. KONTEN TEKS --}}
                <div class="absolute inset-0 z-20 flex flex-col justify-center items-center text-center px-4">
                    {{-- Wrapper Class Unik untuk GSAP Selector --}}
                    <div class="max-w-4xl mx-auto gsap-text-container" :class="'slide-text-' + index">
                        
                        {{-- Subtitle --}}
                        <div class="gsap-subtitle overflow-hidden mb-4">
                            <span x-text="slide.subtitle" 
                                  class="inline-block text-primary font-bold tracking-[0.3em] uppercase text-sm md:text-base bg-white/10 backdrop-blur-md px-4 py-2 rounded-full">
                            </span>
                        </div>
                        
                        {{-- Title --}}
                        <div class="gsap-title overflow-hidden mb-6">
                            <h1 x-text="slide.title" 
                                class="text-5xl md:text-7xl lg:text-8xl font-extrabold leading-tight drop-shadow-2xl">
                            </h1>
                        </div>
                        
                        {{-- Description --}}
                        <div class="gsap-desc overflow-hidden mb-8">
                            <p x-text="slide.description" 
                               class="text-lg md:text-xl text-gray-200 max-w-2xl mx-auto leading-relaxed drop-shadow-md">
                            </p>
                        </div>
                        
                        {{-- Button --}}
                        <div class="gsap-btn">
                            <a href="#katalog" 
                               class="inline-flex items-center gap-3 px-8 py-4 bg-primary text-white font-bold rounded-full hover:bg-red-700 transition transform hover:scale-105 shadow-lg">
                                Lihat Katalog
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </template>

        {{-- NAVIGASI DOTS --}}
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex gap-3 z-30" x-show="slides.length > 1">
            <template x-for="(slide, index) in slides" :key="'dot-'+index">
                <button @click="goToSlide(index)" 
                        class="h-1 rounded-full transition-all duration-300"
                        :class="activeSlide === index ? 'bg-primary w-12' : 'bg-white/40 w-6 hover:bg-white'">
                </button>
            </template>
        </div>
{{-- SCROLL DOWN INDICATOR (ESTETIK - KIRI) --}}
<div class="absolute bottom-1/2 left-6 -translate-y-1/2 z-30 hidden md:flex items-center gap-4 cursor-pointer group"
     onclick="window.scrollTo({top: window.innerHeight, behavior: 'smooth'})">

    {{-- TEXT VERTICAL --}}
    <span class="text-white text-[10px] font-semibold tracking-[0.35em] uppercase opacity-70 group-hover:opacity-100 transition"
          style="writing-mode: vertical-rl;">
        Scroll Down
    </span>

    {{-- LINE --}}
    <div class="w-[1px] h-20 bg-gradient-to-b from-white/80 to-transparent"></div>

    {{-- MOUSE ICON --}}
    <div class="w-[26px] h-[42px] border border-white/70 rounded-full flex justify-center pt-2 relative">
        <div class="w-[4px] h-[8px] bg-white rounded-full animate-[scroll_1.6s_ease-in-out_infinite]"></div>
    </div>
</div>

{{-- FADE HALUS KE SECTION BAWAH (ANTI KOTAK) --}}
<div class="absolute bottom-0 left-0 w-full h-40 
            bg-gradient-to-b from-transparent to-white pointer-events-none z-20">
</div>

    </section>
@endsection


   @section('content')

   {{-- ====================================================================== --}}
    {{-- 2. TENTANG KAMI (PARALLAX MODE) --}}
    {{-- ====================================================================== --}}
    <section class="my-20 bg-gradient-to-r from-red-50 via-white to-orange-50 py-16 px-6 rounded-3xl relative overflow-hidden shadow-sm border border-gray-100"
             x-data="{ mouseX: 0, mouseY: 0 }" 
             @mousemove="mouseX = $event.clientX; mouseY = $event.clientY">
        
        {{-- Dekorasi Background --}}
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-primary opacity-5 rounded-full blur-3xl pointer-events-none"></div>
       
        <div class="container mx-auto grid lg:grid-cols-2 gap-16 items-center relative z-10">
            
            {{-- KOLOM KIRI: GAMBAR PARALLAX --}}
            <div class="relative group hidden lg:block h-[450px]">
                 {{-- Wrapper Parallax --}}
                <div class="relative w-full h-full z-10 transition-transform duration-100 ease-out"
                     :style="`transform: translate(${mouseX * -0.01}px, ${mouseY * -0.01}px)`">
                    
                   {{-- Gambar 1 (Besar/Utama - HOME) --}}
                    <img src="{{ $profile->home_about_image_1 ? asset('storage/' . $profile->home_about_image_1) : 'https://placehold.co/600x800?text=Home+Main' }}"
                         class="absolute top-0 left-0 w-4/5 h-full object-cover rounded-2xl shadow-2xl grayscale group-hover:grayscale-0 transition-all duration-700"
                         alt="Workshop Zein Main">

                    {{-- Gambar 2 (Kecil/Detail - HOME) --}}
                    <img src="{{ $profile->home_about_image_2 ? asset('storage/' . $profile->home_about_image_2) : 'https://placehold.co/400x300?text=Home+Detail' }}"
                         class="absolute bottom-10 right-0 w-1/2 h-48 object-cover border-8 border-white rounded-xl shadow-xl z-20 transition-transform duration-500 group-hover:scale-105"
                         alt="Workshop Zein Detail">
                </div>
            </div>

            {{-- KOLOM KANAN: TEXT --}}
           <div class="text-left">
    {{-- Panggil Sub Judul dari DB, default 'Profil Perusahaan' --}}
    <span class="text-primary font-bold tracking-widest uppercase text-xs mb-2 block">
        {{ $profile->home_subtitle ?? 'Profil Perusahaan' }}
    </span>
    
    {{-- Panggil Judul Utama dari DB, default 'Tentang Zein T-Shirt' --}}
    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6 font-poppins">
        {{ $profile->home_title ?? 'Tentang Zein T-Shirt' }}
    </h2>
    
    {{-- Panggil Deskripsi Home, jika kosong fallback ke history (di-limit) --}}
    <div class="text-gray-600 leading-relaxed mb-8 prose">
        @if(!empty($profile->home_desc))
            {{ $profile->home_desc }}
        @else
            {{ Str::limit($profile->history ?? 'Zein T-Shirt adalah konveksi terpercaya...', 350) }}
        @endif
    </div>
    <div class="grid grid-cols-2 gap-6 mb-8">
        {{-- Fitur 1 --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
            <h4 class="font-bold text-gray-900 mb-1 text-sm">
                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                {{ $profile->home_feature_1_title ?? 'Bahan Premium' }}
            </h4>
            <p class="text-xs text-gray-500 ml-6">
                {{ $profile->home_feature_1_desc ?? 'Cotton Combed 100%' }}
            </p>
        </div>
        
        {{-- Fitur 2 --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
            <h4 class="font-bold text-gray-900 mb-1 text-sm">
                <i class="fas fa-clock text-green-500 mr-2"></i>
                {{ $profile->home_feature_2_title ?? 'Tepat Waktu' }}
            </h4>
            <p class="text-xs text-gray-500 ml-6">
                {{ $profile->home_feature_2_desc ?? 'Jaminan Sesuai Deadline' }}
            </p>
        </div>
    </div>
    <div>

                <a href="{{ route('about') }}"
   class="btn-cta-primary inline-flex items-center px-7 py-3 rounded-full font-bold text-sm group">
    Baca Selengkapnya
    <i class="fas fa-arrow-right ml-2 transition-transform group-hover:translate-x-1"></i>
</a>

            </div>
        </div>
    </section>

    {{-- ====================================================================== --}}
    {{-- 3. STATISTIK PROYEK / COUNTER (SEKARANG SETELAH TENTANG KAMI) --}}
    {{-- ====================================================================== --}}
    <section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            @foreach($stats as $stat)
            <div class="text-center p-6 bg-gray-50 rounded-xl shadow-sm hover:shadow-md transition">
                {{-- Ikon Dinamis --}}
                <div class="text-4xl text-blue-600 mb-4">
                    <i class="{{ is_array($stat) ? $stat['icon'] : $stat->icon }}"></i>
                </div>

                {{-- Nilai/Angka Dinamis --}}
                <div class="text-3xl font-bold text-gray-800 mb-2">
                    {{ is_array($stat) ? $stat['value'] : $stat->value }}+
                </div>

                {{-- Label Dinamis --}}
                <div class="text-gray-600 font-medium">
                    {{ is_array($stat) ? $stat['label'] : $stat->label }}
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>


    {{-- ====================================================================== --}}
    {{-- 4. KATALOG TERBARU --}}
    {{-- ====================================================================== --}}
    <section class="mb-20" id="katalog">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4 font-poppins">Katalog Terbaru</h2>
            <p class="text-gray-600 max-w-xl mx-auto">Pilihan terbaik dari dapur produksi kami, menggunakan bahan Cotton Combed standar distro.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8">
            @forelse($featured_products as $produk)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden group border border-gray-100 hover:shadow-2xl transition-all duration-300 flex flex-col h-full">
                {{-- Gambar Produk --}}
                <div class="h-48 md:h-64 overflow-hidden relative bg-gray-100">
                    <img src="{{ $produk->image ? asset('storage/'.$produk->image) : 'https://placehold.co/400x400?text=No+Image' }}"
                         alt="{{ $produk->name }}"
                         class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                   
                    {{-- Badge Kategori --}}
                    @if($produk->jenis)
                    <span class="absolute top-3 left-3 bg-white/90 px-2 py-1 text-[10px] md:text-xs font-bold uppercase tracking-wider text-gray-800 rounded-full shadow-sm">
                        {{ $produk->jenis->nama }}
                    </span>
                    @endif
                </div>

                {{-- Info Produk --}}
                <div class="p-4 flex flex-col flex-grow">
                    <h3 class="text-sm md:text-lg font-bold text-gray-900 mb-2 truncate group-hover:text-primary transition-colors">
                        {{ $produk->name ?? 'Nama Produk' }}
                    </h3>
                   
                    <div class="flex justify-between items-end mt-auto pt-2">
                        <div>
                            <p class="text-[10px] md:text-xs text-gray-500 mb-1">Mulai dari</p>
                            <p class="text-sm md:text-xl font-bold text-primary">
                                Rp {{ number_format($produk->harga->min('harga') ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('catalog.show', $produk->slug ?? $produk->id) }}" class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-primary hover:text-white transition-colors">
                            <i class="fas fa-arrow-right text-xs md:text-base"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-10 bg-gray-50 rounded-lg border-dashed border-2 border-gray-200">
                <p class="text-gray-500">Belum ada produk unggulan yang ditampilkan.</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center bg-gray-900 text-white shadow-md hover:bg-gray-800 transition-all px-8 py-3 rounded-full font-medium">
                Lihat Semua Katalog <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>

    {{-- ====================================================================== --}}
    {{-- TAMBAHAN REVISI 4: KATALOG WARNA PER KATEGORI --}}
    {{-- ====================================================================== --}}
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-primary font-bold tracking-widest uppercase text-xs mb-2 block">Pilihan Warna</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 font-poppins">Katalog Warna Kain</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">
                    Tersedia berbagai pilihan warna kain berkualitas untuk kebutuhan konveksi Anda.
                </p>
            </div>

            {{-- Grid Kategori Warna --}}
            <div class="max-w-6xl mx-auto space-y-12">
                {{-- Pastikan variable $warnaKategoris dikirim dari PageController --}}
                @if(isset($warnaKategoris))
                    @foreach($warnaKategoris as $kategori)
                        @if($kategori->warnas->count() > 0)
                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                                {{-- Judul Kategori --}}
                                <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2 flex items-center">
                                    <div class="w-2 h-6 bg-primary rounded-full mr-3"></div>
                                    {{ $kategori->nama_kategori }}
                                </h3>

                                {{-- Grid Warna --}}
                                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-4">
                                    @foreach($kategori->warnas as $warna)
                                        <div class="group flex flex-col items-center">
                                            <div class="w-14 h-14 md:w-16 md:h-16 rounded-full shadow-md border-2 border-gray-100 mb-2 transform transition duration-300 group-hover:scale-110 group-hover:border-primary"
                                                 style="background-color: {{ $warna->kode_hex }};"
                                                 title="{{ $warna->nama_warna }}">
                                            </div>
                                            <span class="text-[10px] md:text-xs text-center text-gray-600 font-medium group-hover:text-primary transition-colors">
                                                {{ $warna->nama_warna }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            {{-- Tombol Lihat Selengkapnya --}}
            <div class="text-center mt-12">
                <a href="{{ route('catalog.warna') }}"
   class="btn-cta-primary inline-flex items-center justify-center px-9 py-4 rounded-full text-base md:text-lg font-bold group">
    Lihat Selengkapnya
    <i class="fas fa-arrow-right ml-2 transition-transform group-hover:translate-x-1"></i>
</a>

            </div>
        </div>
    </section>


    {{-- ====================================================================== --}}
    {{-- 5. TESTIMONI --}}
    {{-- ====================================================================== --}}
    <section id="testimonials" class="py-24 md:py-32 bg-gradient-to-b from-white to-red-50 overflow-hidden relative">
    
    {{-- Decorative Background --}}
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-96 h-96 bg-red-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-orange-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
    </div>

    <div class="container mx-auto px-6 mb-16 relative z-10" x-data="{ scrollY: 0, titleVisible: false }" x-init="
        window.addEventListener('scroll', () => { 
            const section = $el.parentElement;
            const rect = section.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                scrollY = (window.innerHeight - rect.top) / (window.innerHeight + rect.height) * 100;
            }
        });
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) titleVisible = true;
            });
        }, { threshold: 0.2 });
        observer.observe($refs.titleBlock);
    ">
        
        {{-- Title Section --}}
        <div x-ref="titleBlock" 
             class="text-center transition-transform duration-100 ease-out will-change-transform"
             :style="`transform: translateY(${scrollY * -0.5}px)`">
            
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 transition-all duration-1000 ease-out font-poppins"
                :class="titleVisible ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'">
                Testimoni Klien
            </h2>
            
            <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto transition-all duration-1000 ease-out delay-200"
               :class="titleVisible ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                Apa kata mereka yang telah mempercayai kualitas Zein T-Shirt
            </p>
        </div>
    </div>

    {{-- Infinite Scroll Slider --}}
    <div class="relative w-full overflow-hidden">
        <div class="absolute left-0 top-0 bottom-0 w-20 bg-gradient-to-r from-white to-transparent z-20"></div>
        <div class="absolute right-0 top-0 bottom-0 w-20 bg-gradient-to-l from-white to-transparent z-20"></div>

        <div class="flex gap-8 px-6 slider-track hover:pause-animation">
            
            {{-- Loop Pertama --}}
            @foreach($testimonials as $testi)
                <div class="flex-shrink-0 w-[350px] md:w-[400px] bg-white border border-gray-100 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 text-red-500/30 mb-6">
                        <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path>
                        <path d="M15 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path>
                    </svg>

                    {{-- Isi Testimoni (Gunakan nama kolom baru: isi_testimoni) --}}
                    <p class="text-gray-700 leading-relaxed mb-6 text-lg italic">
                        "{!! Str::limit($testi->isi_testimoni, 150) !!}"
                    </p>

                    <div class="flex items-center gap-4">
                        {{-- Foto (Gunakan nama kolom baru: foto) --}}
                        <img src="{{ $testi->foto ? asset('storage/' . $testi->foto) : 'https://ui-avatars.com/api/?name='.urlencode($testi->nama_customer).'&background=random' }}" 
                             alt="{{ $testi->nama_customer }}" 
                             class="w-14 h-14 rounded-full border-2 border-red-100 object-cover">
                        <div>
                            {{-- Nama (Gunakan nama kolom baru: nama_customer) --}}
                            <div class="font-bold text-gray-900">{{ $testi->nama_customer }}</div>
                            <div class="text-sm text-red-500">{{ $testi->role ?? 'Pelanggan Setia' }}</div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Loop Kedua (Duplikat untuk Scroll) --}}
            @foreach($testimonials as $testi)
                <div class="flex-shrink-0 w-[350px] md:w-[400px] bg-white border border-gray-100 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-10 h-10 text-red-500/30 mb-6">
                        <path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path>
                        <path d="M15 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"></path>
                    </svg>
                    
                    {{-- Isi Testimoni --}}
                    <p class="text-gray-700 leading-relaxed mb-6 text-lg italic">"{!! Str::limit($testi->isi_testimoni, 150) !!}"</p>
                    
                    <div class="flex items-center gap-4">
                        {{-- Foto --}}
                        <img src="{{ $testi->foto ? asset('storage/' . $testi->foto) : 'https://ui-avatars.com/api/?name='.urlencode($testi->nama_customer).'&background=random' }}" 
                             alt="{{ $testi->nama_customer }}" 
                             class="w-14 h-14 rounded-full border-2 border-red-100 object-cover">
                        <div>
                            {{-- Nama --}}
                            <div class="font-bold text-gray-900">{{ $testi->nama_customer }}</div>
                            <div class="text-sm text-red-500">{{ $testi->role ?? 'Pelanggan Setia' }}</div>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>

    {{-- ====================================================================== --}}
    {{-- 6. CTA (Call To Action) --}}
    {{-- ====================================================================== --}}
    <section class="text-center bg-gray-900 text-white py-16 px-6 rounded-xl shadow-2xl relative overflow-hidden mb-10">
         <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>

         <div class="relative z-10 max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-bold mb-6 font-poppins">Siap Wujudkan Kaos Impian?</h2>
            <p class="mb-10 text-gray-300 text-lg">
                Konsultasikan desain, bahan, dan harga terbaik langsung dengan tim kami. Gratis konsultasi!
            </p>
           
            <div class="flex flex-wrap justify-center items-center gap-4">
                @php
                    $phone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $profile->phone ?? '6289523363610'));
                @endphp
                <a href="https://wa.me/{{ $phone }}?text=Halo%20Zein%20T-Shirt,%20saya%20ingin%20tanya%20tentang%20produk..."
                   target="_blank"
                   class="inline-flex items-center bg-green-500 text-white px-8 py-4 rounded-full font-bold hover:bg-green-600 transition duration-300 shadow-lg transform hover:scale-105">
                    <i class="fab fa-whatsapp text-2xl mr-2"></i> Chat WhatsApp
                </a>
               
                <a href="{{ route('contact') }}" class="inline-flex items-center bg-white text-gray-900 px-8 py-4 rounded-full font-bold hover:bg-gray-100 transition duration-300 shadow-lg transform hover:scale-105">
                    <i class="fas fa-map-marker-alt text-xl mr-2 text-primary"></i> Lokasi Workshop
                </a>
            </div>
         </div>
    </section>


@endsection


@push('styles')
<style>
    /* === 1. ANIMASI SLIDER (Kenburns & Fade Up) === */
    .animate-kenburns { 
        animation: kenburns 20s ease-out infinite alternate; 
    }
    @keyframes kenburns { 
        0% { transform: scale(1); } 
        100% { transform: scale(1.15); } 
    }

    /* === 2. TOMBOL GLOW STYLE === */
    .btn-primary-glow {
        background-color: #BB3322; /* Warna Primary */
        color: white;
        padding: 14px 40px;
        border-radius: 9999px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        box-shadow: 0 4px 15px rgba(187, 51, 34, 0.4);
        transition: all 0.3s ease;
    }
    .btn-primary-glow:hover {
        background-color: #9E2B1C;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(187, 51, 34, 0.6);
    }

    /* === 3. SCROLL INDICATOR === */
    .scroll-indicator {
        position: absolute;
        bottom: 30px; /* Jarak dari bawah */
        right: 60px;  /* Jarak dari kanan */
        z-index: 30;
        display: none; /* Hidden di Mobile */
        flex-direction: column;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    /* Muncul hanya di layar besar (Desktop/Laptop) */
    @media (min-width: 768px) {
        .scroll-indicator { display: flex; }
    }

    .scroll-indicator:hover {
        transform: translateY(5px);
        opacity: 0.8;
    }

    .scroll-text {
        color: rgba(255, 255, 255, 0.9);
        font-size: 11px;
        letter-spacing: 2px;
        text-transform: uppercase;
        writing-mode: vertical-rl;
        text-orientation: mixed;
        font-weight: 600;
    }

    .scroll-arrow {
        width: 2px;
        height: 60px;
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.9) 100%);
        position: relative;
        animation: scrollBounce 2s infinite;
    }

    .scroll-arrow::after {
        content: '↓';
        position: absolute;
        bottom: -5px;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        font-size: 14px;
    }

    @keyframes scrollBounce {
        0%, 100% { transform: translateY(0); opacity: 1; }
        50% { transform: translateY(10px); opacity: 0.5; }
    }

    @keyframes scroll {
    0%   { transform: translateY(0); opacity: 1; }
    50%  { transform: translateY(10px); opacity: 0.6; }
    100% { transform: translateY(0); opacity: 1; }
}

.btn-cta-primary {
    background: linear-gradient(135deg, #BB3322, #9E2B1C);
    color: #fff;
    box-shadow: 
        0 10px 25px rgba(187, 51, 34, 0.35),
        inset 0 1px 0 rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.15);
    transition: all 0.35s ease;
}

/* Hover effect */
.btn-cta-primary:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 
        0 18px 40px rgba(187, 51, 34, 0.5),
        inset 0 1px 0 rgba(255,255,255,0.25);
}

/* Secondary dark CTA */
.btn-cta-dark {
    background: #111;
    color: #fff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    transition: all 0.3s ease;
}

.btn-cta-dark:hover {
    background: #000;
    transform: translateY(-2px);
}
</style>

<script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('heroSlider', () => ({
                activeSlide: 0,
                slides: @json($slides),
                autoplayInterval: null,
                isAnimating: false, // Kunci agar animasi tidak tabrakan

                initSlider() {
                    // Cek jika ada slide
                    if (this.slides.length > 0) {
                        // Animasi masuk untuk slide pertama
                        this.animateIn(0);
                        this.startAutoplay();
                    }
                },

                // Logika Utama Pergantian Slide
                goToSlide(nextIndex) {
                    // Cegah jika sedang animasi atau user klik slide yang sama
                    if (this.isAnimating || this.activeSlide === nextIndex) return;
                    
                    this.isAnimating = true; // Kunci sistem
                    this.stopAutoplay();

                    // 1. Animasi KELUAR slide sekarang (Teks hilang ke atas)
                    this.animateOut(this.activeSlide, () => {
                        
                        // 2. Ganti Gambar (Variable Alpine berubah)
                        this.activeSlide = nextIndex;

                        // 3. Animasi MASUK slide baru (Teks muncul dari bawah)
                        // Beri jeda 100ms agar transisi gambar Alpine smooth
                        setTimeout(() => {
                            this.animateIn(nextIndex, () => {
                                this.isAnimating = false; // Buka kunci
                                this.startAutoplay();     // Mulai timer lagi
                            });
                        }, 100); 
                    });
                },

                // GSAP: Animasi Masuk (Dari Bawah ke Tengah)
                animateIn(index, onComplete) {
                    const target = `.slide-text-${index}`;
                    
                    // Pastikan container terlihat sebelum animasi mulai
                    gsap.set(target, { autoAlpha: 1 });

                    const tl = gsap.timeline({ onComplete: onComplete });

                    // Urutan Animasi: Subtitle -> Judul -> Deskripsi -> Tombol
                    tl.fromTo(`${target} .gsap-subtitle`, 
                        { y: 50, opacity: 0 }, 
                        { y: 0, opacity: 1, duration: 0.8, ease: "power3.out" }
                    )
                    .fromTo(`${target} .gsap-title`, 
                        { y: 50, opacity: 0 }, 
                        { y: 0, opacity: 1, duration: 0.8, ease: "back.out(1.7)" }, 
                        "-=0.6" // Mulai lebih cepat 0.6 detik (Overlap)
                    )
                    .fromTo(`${target} .gsap-desc`, 
                        { y: 30, opacity: 0 }, 
                        { y: 0, opacity: 1, duration: 0.8, ease: "power3.out" }, 
                        "-=0.6"
                    )
                    .fromTo(`${target} .gsap-btn`, 
                        { scale: 0.8, opacity: 0 }, 
                        { scale: 1, opacity: 1, duration: 0.5, ease: "elastic.out(1, 0.5)" }, 
                        "-=0.5"
                    );
                },

                // GSAP: Animasi Keluar (Ke Atas dan Hilang)
                animateOut(index, onComplete) {
                    const target = `.slide-text-${index}`;
                    
                    gsap.to(target, {
                        y: -50, // Bergerak ke atas
                        opacity: 0,
                        duration: 0.5,
                        ease: "power2.in",
                        onComplete: () => {
                            // Reset posisi elemen ke bawah (siap untuk next time muncul)
                            gsap.set(target, { autoAlpha: 0, y: 0 }); 
                            if (onComplete) onComplete();
                        }
                    });
                },

                startAutoplay() {
                    this.stopAutoplay(); // Reset timer lama
                    this.autoplayInterval = setInterval(() => {
                        let next = (this.activeSlide + 1) % this.slides.length;
                        this.goToSlide(next);
                    }, 6000); // Ganti slide tiap 6 detik
                },

                stopAutoplay() {
                    if (this.autoplayInterval) {
                        clearInterval(this.autoplayInterval);
                        this.autoplayInterval = null;
                    }
                }
            }));
        });
    </script>
@endpush
