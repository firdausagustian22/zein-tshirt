@extends('layouts.app')

@section('title', 'Testimoni Pelanggan - Zein T-Shirt')

@section('content')

    {{-- ================= HEADER SECTION ================= --}}
    <div class="relative bg-gray-900 py-16 md:py-24 rounded-b-3xl overflow-hidden shadow-xl mb-12">
        {{-- Background Pattern --}}
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-gray-800 to-gray-900"></div>

        <div class="relative z-10 container mx-auto px-6 text-center">
            <span class="text-yellow-400 font-bold tracking-widest uppercase text-sm mb-3 block">Cerita Mereka</span>
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-6 font-poppins">
                Apa Kata Pelanggan Kami?
            </h1>
            <p class="text-gray-300 text-lg max-w-2xl mx-auto leading-relaxed">
                Kepuasan pelanggan adalah prioritas utama kami. Berikut adalah pengalaman asli dari mereka yang telah mempercayakan produksi kaosnya di Zein T-Shirt.
            </p>
        </div>
    </div>

    {{-- ================= GRID TESTIMONI ================= --}}
    <div class="container mx-auto px-6 max-w-6xl pb-20">
        
        @if($testimonials->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @foreach($testimonials as $testi)
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full relative group">
                    
                    {{-- Icon Kutipan --}}
                    <div class="absolute top-6 right-8 text-6xl text-gray-100 font-serif leading-none group-hover:text-red-50 transition">
                        &rdquo;
                    </div>

                    {{-- Isi Testimoni --}}
                    <div class="flex-grow mb-6 relative z-10">
                        <p class="text-gray-600 leading-relaxed italic text-sm md:text-base">
                            "{{ $testi->isi_testimoni }}"
                        </p>
                    </div>

                    {{-- Profil User --}}
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100 mt-auto">
                        <div class="flex-shrink-0">
                            @if($testi->foto)
                                <img src="{{ asset('storage/' . $testi->foto) }}" 
                                     alt="{{ $testi->nama_customer }}" 
                                     class="w-12 h-12 rounded-full object-cover ring-2 ring-gray-100 group-hover:ring-primary transition">
                            @else
                                <div class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center font-bold text-lg shadow-md">
                                    {{ substr($testi->nama_customer, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $testi->nama_customer }}</h4>
                            <p class="text-xs text-primary font-bold uppercase tracking-wider">{{ $testi->role ?? 'Customer' }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="flex justify-center mt-10">
                {{ $testimonials->links('pagination::tailwind') }}
            </div>

        @else
            {{-- Tampilan Jika Belum Ada Testimoni --}}
            <div class="text-center py-20 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                <i class="far fa-comments text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-600">Belum Ada Testimoni</h3>
                <p class="text-gray-500 mt-2">Jadilah yang pertama memberikan ulasan untuk kami!</p>
            </div>
        @endif

       {{-- ====================================================================== --}}
    {{-- 6. FORM KIRIM TESTIMONI (PENGGANTI CTA LAMA) --}}
    {{-- ====================================================================== --}}
    <section class="bg-gray-900 text-white py-16 px-6 rounded-xl shadow-2xl relative overflow-hidden mb-10" id="kirim-testimoni">
         <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
         <div class="relative z-10 max-w-4xl mx-auto">
            
            <div class="text-center mb-10">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 font-poppins">Bagikan Pengalaman Anda</h2>
                <p class="text-gray-300">
                    Puas dengan layanan Zein T-Shirt? Tulis ulasan Anda di sini. Ulasan terbaik akan kami tampilkan di halaman utama!
                </p>
            </div>

            {{-- Pesan Sukses (Alert) --}}
            @if(session('success'))
                <div class="bg-green-500/20 border border-green-500 text-green-100 p-4 rounded-lg mb-8 text-center animate-pulse">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Pesan Error Validasi --}}
            @if ($errors->any())
                <div class="bg-red-500/20 border border-red-500 text-red-100 p-4 rounded-lg mb-8">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORMULIR --}}
            <form action="{{ route('testimonials.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 md:p-10 shadow-2xl text-gray-800">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_customer" required placeholder="Contoh: Budi Santoso"
                               class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                    </div>

                    {{-- Role / Status --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Status / Pekerjaan <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                        <input type="text" name="role" placeholder="Contoh: Mahasiswa / Owner Cafe"
                               class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition">
                    </div>
                </div>

                {{-- Isi Testimoni --}}
                <div class="mb-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Ulasan Anda <span class="text-red-500">*</span></label>
                    <textarea name="isi_testimoni" required rows="4" placeholder="Ceritakan pengalaman Anda memesan di Zein T-Shirt..."
                              class="w-full bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"></textarea>
                </div>

                {{-- Upload Foto --}}
                <div class="mb-8">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Foto Profil <span class="text-gray-400 font-normal text-xs">(Opsional, Max 2MB)</span></label>
                    <div class="flex items-center gap-4">
                        <div class="relative w-full">
                            <input type="file" name="foto" accept="image/*"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-primary hover:file:bg-red-100 cursor-pointer border border-gray-300 rounded-lg">
                        </div>
                    </div>
                </div>

                {{-- Tombol Submit --}}
                <div class="text-center">
                    <button type="submit" 
                            class="bg-[#BB3322] text-white font-bold py-4 px-10 rounded-full shadow-lg shadow-red-500/30 hover:bg-red-800 hover:shadow-red-500/50 hover:scale-105 transition duration-300 transform w-full md:w-auto">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Testimoni
                    </button>
                    
                    <p class="text-xs text-gray-400 mt-4">
                        * Ulasan Anda akan dimoderasi terlebih dahulu sebelum ditampilkan.
                    </p>
                </div>

            </form>
         </div>
    </section>

    </div>
@endsection