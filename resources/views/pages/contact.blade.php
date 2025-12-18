@extends('layouts.app')

@section('title', 'Kontak Kami - Zein T-Shirt')

@section('content')
    <div class="bg-white p-6 md:p-8 rounded-lg shadow-md max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-center mb-8 text-primary">Hubungi Kami</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Info Kontak & Media Sosial -->
            <div>
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Informasi Kontak</h2>
                <div class="space-y-4 text-gray-700">
                    <div class="flex items-start">
                        <i class="fab fa-whatsapp fa-lg mt-1 mr-3 text-green-500 w-5 text-center"></i>
                        <div>
                            <strong>WhatsApp:</strong><br>
                            <a href="https://wa.me/6289523363610" target="_blank" rel="noopener noreferrer" class="hover:text-primary break-all">0895-2336-3610</a>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fab fa-instagram fa-lg mt-1 mr-3 text-pink-600 w-5 text-center"></i>
                        <div>
                            <strong>Instagram:</strong><br>
                            <a href="https://www.instagram.com/zeintshirt_sda?igsh=MWljc24wbmIyNTVwOA==" target="_blank" rel="noopener noreferrer" class="hover:text-primary break-all">@zeintshirt_sda</a>
                        </div>
                    </div>
                     <div class="flex items-start">
                         <i class="fab fa-tiktok fa-lg mt-1 mr-3 text-black w-5 text-center"></i>
                         <div>
                             <strong>TikTok:</strong><br>
                             <a href="https://www.tiktok.com/@zeintshirt_sda?_t=ZS-90c7PfB5q09&_r=1" target="_blank" rel="noopener noreferrer" class="hover:text-primary break-all">@zeintshirt_sda</a>
                         </div>
                    </div>
                     <div class="flex items-start">
                         <i class="fas fa-store fa-lg mt-1 mr-3 text-gray-700 w-5 text-center"></i>
                         <div>
                             <strong>TikTok Shop:</strong><br>
                             <a href="https://vt.tiktok.com/ZSUxeH1uH/?page=Mall" target="_blank" rel="noopener noreferrer" class="hover:text-primary break-all">Zein Tshirt Sidoarjo</a>
                         </div>
                    </div>
                     <div class="flex items-start">
                         <i class="fas fa-map-marker-alt fa-lg mt-1 mr-3 text-red-500 w-5 text-center"></i>
                         <div>
                            <strong>Alamat:</strong><br>
                            Jl. Ngampelsari, RT.06/RW.02, Ngampelsari, Kec. Candi, Kabupaten Sidoarjo, Jawa Timur 61271
                            <a href="https://share.google/ArUTeVY6bpsVgK9GI" target="_blank" rel="noopener noreferrer" class="text-sm text-blue-600 hover:underline block mt-1">(Lihat di Google Maps)</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Peta Google Maps (Placeholder/Embed) -->
            <div>
                 <h2 class="text-xl font-semibold text-gray-800 mb-4">Lokasi Kami</h2>
                 {{-- Anda bisa mengganti ini dengan Google Maps Embed Code --}}
                 <div class="aspect-w-16 aspect-h-9 border rounded-lg overflow-hidden shadow">
                     <iframe
                         src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.326343461877!2d112.71079531477598!3d-7.428988994640103!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7e0a8aaaaaaab%3A0xc3e6e8e8e8e8e8e8!2sZein%20T-Shirt!5e0!3m2!1sen!2sid!4v1678888888888!5m2!1sen!2sid"
                         width="100%"
                         height="350"
                         style="border:0;"
                         allowfullscreen=""
                         loading="lazy"
                         referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                    {{-- Ganti URL src dengan embed code yang benar jika ada --}}
                    {{-- Placeholder jika tidak ada embed code: --}}
                    {{-- <div class="bg-gray-200 w-full h-[350px] flex items-center justify-center text-gray-500">Google Maps Embed Placeholder</div> --}}
                 </div>
            </div>
        </div>
    </div>
@endsection
