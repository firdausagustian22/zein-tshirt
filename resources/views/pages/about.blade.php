@extends('layouts.app')

@section('title', 'Tentang Kami - Zein T-Shirt Konveksi Sidoarjo')

@section('content')
    {{-- ================= HEADER SECTION ================= --}}
    <div class="relative bg-gray-900 py-20 md:py-32 rounded-b-3xl overflow-hidden shadow-xl mb-16">
        {{-- Background Image Overlay --}}
        <div class="absolute inset-0 opacity-40">
            <img src="https://images.unsplash.com/photo-1556906781-9a412961d28c?q=80&w=2070&auto=format&fit=crop" 
                 alt="Workshop Zein T-Shirt" 
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/60 to-transparent"></div>

        <div class="relative z-10 container mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 font-poppins animate-fadeInUp">
                Tentang Zein T-Shirt
            </h1>
            <p class="text-gray-300 text-lg md:text-xl max-w-2xl mx-auto leading-relaxed animate-fadeInUp delay-200">
                Mitra konveksi terpercaya di Sidoarjo yang mengutamakan kualitas, ketepatan waktu, dan kepuasan pelanggan.
            </p>
        </div>
    </div>

    <div class="container mx-auto px-6 max-w-6xl pb-20">
        
        {{-- ================= SECTION 1: SEJARAH & VISI (GRID) ================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start mb-20">
            
           {{-- Kolom Kiri: Ilustrasi --}}
            <div class="relative group fade-in">
                <div class="absolute -inset-4 bg-gradient-to-r from-primary to-orange-500 rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition duration-500"></div>
                <div class="relative bg-white rounded-2xl overflow-hidden shadow-2xl border border-gray-100">
                    {{-- LOGIKA GAMBAR: Cek DB, jika kosong pakai gambar default --}}
                    <img src="{{ $profile->about_image_1 ? asset('storage/' . $profile->about_image_1) : asset('images/about-illustration.jpg') }}" 
                         alt="Produksi Kaos" 
                         class="w-full h-auto object-cover transform transition duration-700 group-hover:scale-105"
                         onerror="this.onerror=null;this.src='https://placehold.co/600x800/f3f4f6/a1a1aa?text=Zein+Production';">
                </div>
                
                {{-- Statistik Singkat (Kotak Melayang) --}}
                {{-- Hanya tampil jika data statistik diisi, atau tampilkan default --}}
                <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-xl shadow-xl border border-gray-50 hidden md:block z-10">
                    <div class="flex items-center gap-4">
                        <div class="bg-red-100 p-3 rounded-full text-primary">
                            {{-- LOGIKA ICON: Ambil dari DB atau default 'fas fa-users' --}}
                            <i class="{{ $profile->about_stat_icon ?? 'fas fa-users' }} text-2xl"></i>
                        </div>
                        <div>
                            {{-- LOGIKA LABEL: Ambil dari DB atau default 'Pelanggan Puas' --}}
                            <p class="text-gray-500 text-xs font-bold uppercase">{{ $profile->about_stat_title ?? 'Pelanggan Puas' }}</p>
                            
                            {{-- LOGIKA ANGKA: Ambil dari DB atau default '1000+' --}}
                            <p class="text-2xl font-bold text-gray-800">{{ $profile->about_stat_value ?? '1000+' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Konten Teks --}}
            <div class="space-y-10 fade-in">
                
                {{-- 1. Sejarah Perusahaan --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-primary mr-4">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Sejarah Kami</h3>
                    </div>
                    <div class="prose text-gray-600 leading-relaxed text-justify">
                        {{-- Mengambil data dari database, fallback ke teks default jika kosong --}}
                        {!! nl2br(e($profile->history ?? "Zein T-shirt didirikan dengan semangat untuk menyediakan pakaian berkualitas tinggi bagi masyarakat Sidoarjo dan sekitarnya. Berawal dari workshop kecil, kini kami telah berkembang melayani pesanan dari berbagai instansi, komunitas, dan brand clothing.")) !!}
                    </div>
                </div>

                {{-- 2. Visi & Misi --}}
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mr-4">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Visi & Misi</h3>
                    </div>
                    <div class="prose text-gray-600 leading-relaxed text-justify">
                        {!! nl2br(e($profile->vision ?? "Menjadi konveksi terdepan yang dikenal karena inovasi desain, kualitas jahitan premium, dan pelayanan yang responsif terhadap kebutuhan pasar modern.")) !!}
                    </div>
                </div>

            </div>
        </div>

      {{-- ================= SECTION 2: MATERIAL & KUALITAS ================= --}}
        <div class="bg-gray-900 rounded-3xl p-8 md:p-16 text-white relative overflow-hidden shadow-2xl mb-20 fade-in">
            {{-- Background Pattern --}}
            <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
            
            <div class="relative z-10 grid md:grid-cols-2 gap-12 items-center">
                {{-- KIRI: Teks & Poin Keunggulan --}}
                <div>
                    <span class="text-primary font-bold tracking-widest uppercase text-sm mb-2 block">Standar Kualitas</span>
                    
                    {{-- JUDUL BESAR (Dinamis) --}}
                    <h2 class="text-3xl md:text-4xl font-bold mb-6 font-poppins">
                        {{ $profile->material_title ?? 'Bahan & Material Terbaik' }}
                    </h2>
                    
                    {{-- DESKRIPSI PARAGRAF (Dinamis) --}}
                    <div class="prose text-gray-300 leading-relaxed mb-8">
                        {!! nl2br(e($profile->material_desc ?? "Kami hanya menggunakan bahan Cotton Combed 30s & 24s asli yang adem, menyerap keringat, dan nyaman dipakai. Didukung dengan tinta sablon DTF (Direct Transfer Film) kualitas premium yang awet, warna tajam, dan tidak mudah pecah.")) !!}
                    </div>

                    {{-- POIN KEUNGGULAN (Dinamis dari Textarea) --}}
                    <ul class="space-y-4">
                        @php
                            $rawPoints = $profile->material_points;
                            $defaultPoints = [
                                '100% Cotton Combed (Adem & Lembut)',
                                'Jahitan Rantai Standar Distro',
                                'Sablon DTF Anti Retak'
                            ];
                            $points = $rawPoints ? explode("\n", $rawPoints) : $defaultPoints;
                        @endphp

                        @foreach($points as $point)
                            @if(trim($point)) 
                                <li class="flex items-center">
                                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl"></i>
                                    <span>{{ trim($point) }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                
                {{-- KANAN: [DINAMIS] 4 Kotak Layanan --}}
                <div class="grid grid-cols-2 gap-4">
                    @php
                        $colors = ['text-primary', 'text-blue-500', 'text-yellow-500', 'text-green-500'];
                    @endphp

                    @foreach($services as $index => $svc)
                        <div class="bg-gray-800 p-6 rounded-xl text-center hover:bg-gray-700 transition transform hover:-translate-y-2">
                            {{-- Icon Dinamis dengan Warna Unik --}}
                            <i class="{{ $svc->icon }} text-4xl {{ $colors[$index % 4] }} mb-3"></i>
                            
                            {{-- Judul --}}
                            <h4 class="font-bold">{{ $svc->title }}</h4>
                            
                            {{-- Deskripsi --}}
                            <p class="text-xs text-gray-400 mt-1">{{ $svc->description }}</p>
                        </div>
                    @endforeach
                </div>
            </div> {{-- Penutup Grid Utama Section 2 --}}
        </div> {{-- Penutup Container bg-gray-900 (Section 2 Selesai Disini) --}}

        {{-- ================= SECTION 3: CALL TO ACTION ================= --}}
        <div class="flex justify-center gap-4 flex-wrap">
    
    {{-- BUTTON: LIHAT LOKASI (PRIMARY CTA) --}}
    <a href="{{ route('contact') }}"
   class="inline-flex items-center text-white
          bg-[#bb3322]
          px-6 py-3 rounded-full
          font-bold shadow-lg
          hover:bg-[#9e2b1c]
          transition group text-sm">

    <i class="fas fa-map-marked-alt mr-2"></i>
    Lihat Lokasi
    <i class="fas fa-arrow-right ml-2 transition-transform group-hover:translate-x-1"></i>
</a>






    {{-- BUTTON: HUBUNGI ADMIN --}}
    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $profile->phone ?? '6289523363610')) }}"
       target="_blank"
       class="inline-flex items-center gap-3 px-9 py-4 rounded-full 
              bg-white text-gray-800 border border-gray-300
              font-bold shadow-sm
              hover:bg-gray-50 hover:shadow-md
              transition-all duration-300">

        <i class="fab fa-whatsapp text-green-600 text-xl"></i>
        Hubungi Admin
    </a>

</div>

        </div>

    </div> {{-- Penutup Container Utama Halaman --}}
@endsection