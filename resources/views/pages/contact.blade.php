@extends('layouts.app')

@section('title', 'Hubungi Kami - Zein T-Shirt Konveksi Sidoarjo')

@section('content')

    


    {{-- ================= 2. MAIN CONTENT (Grid Layout) ================= --}}
    {{-- Menggunakan margin-top negatif yang terukur dan padding bottom yang konsisten --}}
    <div class="container mx-auto px-6 max-w-7xl mt-20 relative z-5 pb-50">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                
                {{-- KOLOM KIRI: INFO KONTAK --}}
                <div class="p-8 md:p-12 lg:p-16 space-y-10">
                    <h3 class="text-2xl font-bold text-gray-800 mb-2 border-l-4 border-[#BB3322] pl-4">
                        Informasi Kontak
                    </h3>

                    <div class="space-y-8">
                        {{-- Item 1: Alamat --}}
                        <div class="flex items-start gap-5 group">
                            <div class="w-12 h-12 rounded-xl bg-red-50 text-[#BB3322] flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform shadow-sm">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">Workshop & Store</h4>
                                <p class="text-gray-600 mt-1 leading-relaxed">
                                    {{ $profile->address ?? 'Jl. Ngampelsari RT.06/RW.02, Candi, Sidoarjo, Jawa Timur' }}
                                </p>
                            </div>
                        </div>

                        {{-- Item 2: WhatsApp --}}
                        <div class="flex items-start gap-5 group">
                            <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform shadow-sm">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">WhatsApp Admin</h4>
                                <p class="text-gray-600 text-sm mb-1">Respon cepat di jam kerja.</p>
                                @php
                                    $phone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $profile->phone ?? '6289523363610'));
                                @endphp
                                <a href="https://wa.me/{{ $phone }}" target="_blank" class="inline-flex items-center text-green-600 font-bold hover:underline text-lg">
                                    +{{ $phone }} <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                                </a>
                            </div>
                        </div>

                        {{-- Item 3: Jam Operasional --}}
                        <div class="flex items-start gap-5 group">
                            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform shadow-sm">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-900 text-lg">Jam Operasional</h4>
                                <div class="flex justify-between text-sm text-gray-600 mt-2 border-b border-gray-100 pb-2">
                                    <span>{{ $profile->hari_kerja ?? 'Senin - Sabtu' }}</span>
                                    <span class="font-bold text-gray-800">{{ $profile->jam_kerja ?? '08.00 - 17.00' }}</span>
                                </div>
                                <div class="flex justify-between text-sm text-gray-600 mt-2">
                                    <span>Minggu</span>
                                    <span class="text-red-500 font-bold">Libur</span>
                                </div>
                                
                                {{-- Social Media Mini --}}
                                <div class="mt-6 pt-4 border-t border-gray-100 flex gap-3">
                                    @if(isset($profile->link_instagram))
                                    <a href="{{ $profile->link_instagram }}" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-[#BB3322] hover:text-white transition"><i class="fab fa-instagram"></i></a>
                                    @endif
                                    @if(isset($profile->link_tiktok))
                                    <a href="{{ $profile->link_tiktok }}" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-black hover:text-white transition"><i class="fab fa-tiktok"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: GOOGLE MAPS --}}
                <div class="relative min-h-[450px] bg-gray-200">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.27302482756!2d112.7214!3d-7.435!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMjYnMDYuMCJTIDExMsKwNDMnMTcuMCJF!5e0!3m2!1sid!2sid!4v1700000000000" 
                        class="absolute inset-0 w-full h-full grayscale-[20%] hover:grayscale-0 transition-all duration-500"
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    
                    <div class="absolute bottom-6 left-6 bg-white/95 backdrop-blur-md px-5 py-3 rounded-xl shadow-xl border border-gray-200">
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Lokasi Kami</p>
                        <p class="text-sm font-bold text-[#BB3322]">Sidoarjo, Jawa Timur</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ================= 3. CTA SECTION ================= --}}
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="bg-gray-900 rounded-[3rem] p-10 md:p-16 relative overflow-hidden text-center shadow-2xl group">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-[#BB3322] rounded-full blur-[100px] opacity-30 group-hover:opacity-50 transition duration-700"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-600 rounded-full blur-[100px] opacity-20 group-hover:opacity-40 transition duration-700"></div>

                <div class="relative z-10 max-w-3xl mx-auto">
                    <h2 class="text-3xl md:text-5xl font-bold text-white mb-6 font-poppins">
                        Siap Wujudkan Kaos Impian?
                    </h2>
                    <p class="text-gray-400 text-lg mb-10 leading-relaxed">
                        Dapatkan konsultasi gratis desain, pilihan bahan premium, dan penawaran harga terbaik khusus hari ini.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="https://wa.me/{{ $phone }}?text=Halo%20Admin,%20saya%20tertarik%20order..." 
                           target="_blank"
                           class="inline-flex items-center justify-center gap-3 bg-[#BB3322] text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-[#a22a1a] hover:scale-105 transition-all shadow-lg shadow-red-900/30">
                            <i class="fab fa-whatsapp text-2xl"></i>
                            <span>Chat WhatsApp</span>
                        </a>
                        
                        <a href="{{ route('catalog.index') }}" 
                           class="inline-flex items-center justify-center gap-3 bg-transparent border-2 border-white/20 text-white px-8 py-4 rounded-full font-bold text-lg hover:bg-white hover:text-gray-900 hover:border-white transition-all">
                            <span>Lihat Katalog</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection