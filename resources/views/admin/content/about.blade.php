@extends('layouts.admin_layout')

@section('header-title', 'Edit Halaman Tentang Kami')

@section('content')
<div class="max-w-7xl mx-auto">
    
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm mb-6">
            <p class="font-bold"><i class="fas fa-check-circle mr-2"></i>Berhasil!</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm mb-6">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.content.about.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
       

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- KOLOM KIRI (UTAMA) --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- 1. SEJARAH, VISI & MEDIA (DIGABUNGKAN DISINI) --}}
                <div class="bg-white rounded-lg shadow-soft p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-building text-primary mr-2"></i> Profil Perusahaan (Halaman Detail)
                    </h3>
                    
                    <div class="space-y-6">
                        {{-- Input Sejarah --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Sejarah Singkat</label>
                            <textarea name="history" rows="4" class="w-full border-gray-300 rounded focus:ring-primary focus:border-primary">{{ old('history', $profile->history) }}</textarea>
                        </div>

                        {{-- Input Visi Misi --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Visi & Misi</label>
                            <textarea name="vision" rows="3" class="w-full border-gray-300 rounded focus:ring-primary focus:border-primary">{{ old('vision', $profile->vision) }}</textarea>
                        </div>

                        {{-- SEPARATOR: MEDIA & STATISTIK --}}
                        <div class="pt-4 border-t border-gray-100">
                            <h4 class="text-sm font-bold text-gray-800 mb-4 bg-gray-50 p-2 rounded border border-gray-200">
                                <i class="fas fa-image mr-2 text-primary"></i> Ilustrasi & Statistik Singkat
                            </h4>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                
                                {{-- 1. Upload Ilustrasi (about_image_1) --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Gambar Ilustrasi</label>
                                    @if($profile->about_image_1)
                                        <div class="mb-2 relative rounded-lg overflow-hidden border border-gray-200">
                                            <img src="{{ asset('storage/' . $profile->about_image_1) }}" class="w-full h-40 object-cover">
                                        </div>
                                    @endif
                                    <input type="file" name="about_image_1" class="w-full text-sm file:mr-2 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-red-700">
                                    <p class="text-xs text-gray-500 mt-1">Gambar ini tampil di samping teks sejarah.</p>
                                </div>

                                {{-- 2. Statistik Singkat (Melayang) --}}
                                <div class="bg-white p-4 rounded border border-gray-200 shadow-sm">
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-3 border-b pb-2">Data Statistik (Pojok Gambar)</label>
                                    
                                    {{-- Icon --}}
                                    <div class="mb-3">
                                        <label class="block text-xs font-bold text-gray-500 mb-1">Icon (FontAwesome)</label>
                                        <div class="flex gap-2">
                                            <span class="bg-gray-100 border p-2 rounded text-primary flex items-center justify-center w-10">
                                                <i class="{{ $profile->about_stat_icon ?? 'fas fa-users' }}"></i>
                                            </span>
                                            <input type="text" name="about_stat_icon" value="{{ old('about_stat_icon', $profile->about_stat_icon ?? 'fas fa-users') }}" class="w-full text-sm border-gray-300 rounded focus:ring-primary focus:border-primary" placeholder="fa-users">
                                        </div>
                                    </div>

                                    {{-- Angka --}}
                                    <div class="mb-3">
                                        <label class="block text-xs font-bold text-gray-500 mb-1">Angka (Value)</label>
                                        <input type="text" name="about_stat_value" value="{{ old('about_stat_value', $profile->about_stat_value) }}" class="w-full text-sm border-gray-300 rounded focus:ring-primary focus:border-primary" placeholder="Contoh: 1000+">
                                    </div>

                                    {{-- Label --}}
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 mb-1">Label (Judul)</label>
                                        <input type="text" name="about_stat_title" value="{{ old('about_stat_title', $profile->about_stat_title) }}" class="w-full text-sm border-gray-300 rounded focus:ring-primary focus:border-primary" placeholder="Contoh: Pelanggan Puas">
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                {{-- 2. KONFIGURASI TAMPILAN BERANDA (HOME) --}}
                <div class="bg-white rounded-lg shadow-soft p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                        <i class="fas fa-home text-primary mr-2"></i> Konfigurasi About di Beranda
                    </h3>
                    
                    <div class="space-y-6">
                      {{-- GAMBAR PARALLAX DI BERANDA (Gunakan Variabel BARU: home_about_image) --}}
                        <div class="bg-gray-50 p-4 rounded border border-gray-200">
                            <label class="block text-sm font-bold text-gray-700 mb-3">Gambar Ilustrasi Khusus Beranda</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Gambar 1 Home --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">1. Gambar Utama Home</label>
                                    @if($profile->home_about_image_1)
                                        <div class="mb-2 relative rounded-lg overflow-hidden border border-gray-200 h-32 w-full bg-white">
                                            <img src="{{ asset('storage/' . $profile->home_about_image_1) }}" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                    {{-- PERHATIKAN NAME-NYA --}}
                                    <input type="file" name="home_about_image_1" class="w-full text-xs border rounded">
                                </div>

                                {{-- Gambar 2 Home --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">2. Gambar Kecil Home</label>
                                    @if($profile->home_about_image_2)
                                        <div class="mb-2 relative rounded-lg overflow-hidden border border-gray-200 h-32 w-full bg-white">
                                            <img src="{{ asset('storage/' . $profile->home_about_image_2) }}" class="w-full h-full object-cover">
                                        </div>
                                    @endif
                                    {{-- PERHATIKAN NAME-NYA --}}
                                    <input type="file" name="home_about_image_2" class="w-full text-xs border rounded">
                                </div>
                            </div>
                        </div>

                        {{-- Judul & Sub Judul --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Sub Judul (Kecil)</label>
                                <input type="text" name="home_subtitle" value="{{ old('home_subtitle', $profile->home_subtitle) }}" 
                                       class="w-full border-gray-300 rounded focus:ring-primary focus:border-primary"
                                       placeholder="Contoh: Profil Perusahaan">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Judul Utama (Besar)</label>
                                <input type="text" name="home_title" value="{{ old('home_title', $profile->home_title) }}" 
                                       class="w-full border-gray-300 rounded focus:ring-primary focus:border-primary"
                                       placeholder="Contoh: Tentang Zein T-Shirt">
                            </div>
                        </div>

                        {{-- Deskripsi Khusus Home --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">
                                Deskripsi Singkat (Beranda)
                            </label>
                            <textarea name="home_desc" rows="3" 
                                      class="w-full border-gray-300 rounded focus:ring-primary focus:border-primary"
                                      placeholder="Tulis ringkasan singkat profil perusahaan...">{{ old('home_desc', $profile->home_desc) }}</textarea>
                        </div>

                        {{-- Fitur Unggulan --}}
                        <div class="pt-4 border-t border-gray-100">
                            <label class="block text-sm font-bold text-gray-700 mb-3">Fitur Unggulan (2 Kotak Kecil)</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {{-- Fitur 1 --}}
                                <div class="bg-white p-4 rounded border border-gray-300 shadow-sm">
                                    <div class="mb-2">
                                        <label class="block text-xs font-bold text-gray-500 uppercase">Fitur 1 (Judul)</label>
                                        <input type="text" name="home_feature_1_title" value="{{ old('home_feature_1_title', $profile->home_feature_1_title) }}" class="w-full mt-1 border-gray-300 rounded text-sm" placeholder="Contoh: Bahan Premium">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase">Fitur 1 (Deskripsi)</label>
                                        <input type="text" name="home_feature_1_desc" value="{{ old('home_feature_1_desc', $profile->home_feature_1_desc) }}" class="w-full mt-1 border-gray-300 rounded text-sm" placeholder="Contoh: Cotton Combed 100%">
                                    </div>
                                </div>
                                {{-- Fitur 2 --}}
                                <div class="bg-white p-4 rounded border border-gray-300 shadow-sm">
                                    <div class="mb-2">
                                        <label class="block text-xs font-bold text-gray-500 uppercase">Fitur 2 (Judul)</label>
                                        <input type="text" name="home_feature_2_title" value="{{ old('home_feature_2_title', $profile->home_feature_2_title) }}" class="w-full mt-1 border-gray-300 rounded text-sm" placeholder="Contoh: Tepat Waktu">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase">Fitur 2 (Deskripsi)</label>
                                        <input type="text" name="home_feature_2_desc" value="{{ old('home_feature_2_desc', $profile->home_feature_2_desc) }}" class="w-full mt-1 border-gray-300 rounded text-sm" placeholder="Contoh: Jaminan Sesuai Deadline">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

               {{-- 3. MATERIAL & BAHAN --}}
                <div class="bg-white rounded-lg shadow-soft p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-layer-group text-primary mr-2"></i> Section Material & Kualitas</h3>
                    <div class="space-y-4">
                        {{-- Judul Besar --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Judul Besar</label>
                            <input type="text" name="material_title" value="{{ old('material_title', $profile->material_title) }}" class="w-full mt-1 border-gray-300 rounded">
                        </div>

                        {{-- Deskripsi --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Deskripsi Paragraf</label>
                            <textarea name="material_desc" rows="3" class="w-full mt-1 border-gray-300 rounded">{{ old('material_desc', $profile->material_desc) }}</textarea>
                        </div>

                        {{-- Poin Keunggulan --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Poin Keunggulan (Satu per baris)</label>
                            <textarea name="material_points" rows="4" class="w-full mt-1 border-gray-300 rounded" placeholder="Contoh:&#10;100% Cotton Combed&#10;Jahitan Rantai">{{ old('material_points', $profile->material_points) }}</textarea>
                        </div>

                        {{-- [BARU] EDIT 4 KOTAK LAYANAN --}}
                        <div class="pt-4 border-t border-gray-100 mt-4">
                            <label class="block text-sm font-bold text-gray-700 mb-3">Edit 4 Kotak Layanan (Services)</label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($services as $svc)
                                    <div class="bg-gray-50 p-3 rounded border border-gray-200 relative">
                                        <span class="absolute top-2 right-2 text-xs font-bold text-gray-300">#{{ $loop->iteration }}</span>
                                        
                                        {{-- Input Icon --}}
                                        <div class="mb-2">
                                            <label class="block text-xs font-bold text-gray-500 uppercase">Icon (FontAwesome)</label>
                                            <div class="flex gap-2 items-center">
                                                <i class="{{ $svc->icon }} text-gray-400"></i>
                                                <input type="text" name="services[{{ $svc->id }}][icon]" value="{{ $svc->icon }}" class="w-full text-xs border-gray-300 rounded">
                                            </div>
                                        </div>

                                        {{-- Input Judul --}}
                                        <div class="mb-2">
                                            <label class="block text-xs font-bold text-gray-500 uppercase">Judul</label>
                                            <input type="text" name="services[{{ $svc->id }}][title]" value="{{ $svc->title }}" class="w-full text-sm font-bold border-gray-300 rounded">
                                        </div>

                                        {{-- Input Deskripsi --}}
                                        <div>
                                            <label class="block text-xs font-bold text-gray-500 uppercase">Deskripsi Singkat</label>
                                            <input type="text" name="services[{{ $svc->id }}][description]" value="{{ $svc->description }}" class="w-full text-xs border-gray-300 rounded">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            {{-- KOLOM KANAN (TOMBOL SIMPAN) --}}
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-lg shadow-soft p-6 sticky top-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b"><i class="fas fa-save text-primary mr-2"></i> Aksi</h3>
                    <p class="text-sm text-gray-600 mb-4">Pastikan semua data sudah benar sebelum menyimpan.</p>
                    <button type="submit" class="w-full bg-primary text-white px-6 py-3 rounded-md hover:bg-red-700 transition shadow-lg font-bold flex items-center justify-center">
                        <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection