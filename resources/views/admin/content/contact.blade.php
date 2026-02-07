@extends('layouts.admin_layout')

@section('header-title', 'Edit Kontak & Media Sosial')

@section('content')
<div class="max-w-4xl mx-auto">
    
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm mb-6">
            <p class="font-bold"><i class="fas fa-check-circle mr-2"></i>Berhasil!</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <form action="{{ route('admin.content.contact.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- KIRI: INFO KONTAK --}}
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-lg shadow-soft">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-address-book text-primary mr-2"></i> Kontak Utama</h3>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ $profile->phone }}" class="w-full border-gray-300 rounded focus:ring-primary focus:border-primary" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ $profile->email }}" class="w-full border-gray-300 rounded focus:ring-primary focus:border-primary">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Alamat Lengkap</label>
                        <textarea name="address" rows="3" class="w-full border-gray-300 rounded focus:ring-primary focus:border-primary">{{ $profile->address }}</textarea>
                    </div>
                    
                    {{-- INPUT GOOGLE MAPS TELAH DIHAPUS DARI SINI --}}

                </div>
            </div>

            {{-- KANAN: SOSMED & JAM KERJA --}}
            <div class="space-y-6">
                
                {{-- JAM OPERASIONAL --}}
                <div class="bg-white p-6 rounded-lg shadow-soft">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-clock text-primary mr-2"></i> Jam Operasional</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Hari Kerja</label>
                            <input type="text" name="hari_kerja" value="{{ $profile->hari_kerja }}" class="w-full border-gray-300 rounded" placeholder="Senin - Sabtu">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Jam Kerja</label>
                            <input type="text" name="jam_kerja" value="{{ $profile->jam_kerja }}" class="w-full border-gray-300 rounded" placeholder="08.00 - 17.00 WIB">
                        </div>
                    </div>
                </div>

                {{-- MEDIA SOSIAL --}}
                <div class="bg-white p-6 rounded-lg shadow-soft">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-share-alt text-primary mr-2"></i> Media Sosial (Link)</h3>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Link Instagram</label>
                        <input type="url" name="link_instagram" value="{{ $profile->link_instagram }}" class="w-full border-gray-300 rounded text-sm" placeholder="https://instagram.com/...">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Link TikTok</label>
                        <input type="url" name="link_tiktok" value="{{ $profile->link_tiktok }}" class="w-full border-gray-300 rounded text-sm" placeholder="https://tiktok.com/@...">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Link TikTok Shop / E-Commerce</label>
                        <input type="url" name="link_tiktok_shop" value="{{ $profile->link_tiktok_shop }}" class="w-full border-gray-300 rounded text-sm" placeholder="https://vt.tiktok.com/...">
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary text-white px-6 py-3 rounded-md hover:bg-red-700 transition shadow-lg font-bold">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>

        </div>
    </form>
</div>
@endsection