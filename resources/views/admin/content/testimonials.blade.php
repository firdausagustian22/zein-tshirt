@extends('layouts.admin_layout')

@section('header-title', 'Manajemen Testimoni')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    {{-- KOLOM KIRI: FORM TAMBAH --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-soft p-6 sticky top-24">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b"><i class="fas fa-comment-medical text-primary mr-2"></i> Tambah Testimoni</h3>
            
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.content.testimonials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Pelanggan</label>
                        <input type="text" name="nama_customer" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Role / Jabatan (Opsional)</label>
                        <input type="text" name="role" class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm" placeholder="Contoh: Owner Cafe ABC">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Isi Testimoni</label>
                        <textarea name="isi_testimoni" rows="4" required class="mt-1 w-full border-gray-300 rounded-md shadow-sm focus:ring-primary focus:border-primary text-sm"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Foto Profil (Opsional)</label>
                        <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-primary hover:file:bg-red-100">
                    </div>

                    <button type="submit" class="w-full bg-primary text-white py-2 rounded-md hover:bg-red-700 transition shadow-md font-bold mt-2">
                        Simpan Testimoni
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- KOLOM KANAN: DAFTAR TESTIMONI --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-soft p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b"><i class="fas fa-comments text-primary mr-2"></i> Daftar Ulasan</h3>

            <div class="space-y-4">
                @forelse($testimonials as $testi)
                <div class="flex items-start bg-gray-50 p-4 rounded-lg border border-gray-200 group hover:shadow-md transition">
                    
                    {{-- Foto --}}
                    <div class="flex-shrink-0 mr-4">
                        @if($testi->foto)
                            <img src="{{ asset('storage/' . $testi->foto) }}" class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm">
                        @else
                            <div class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center font-bold text-xl">
                                {{ substr($testi->nama_customer, 0, 1) }}
                            </div>
                        @endif
                    </div>

                    {{-- Konten --}}
                    <div class="flex-1">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-bold text-gray-900">{{ $testi->nama_customer }}</h4>
                                <p class="text-xs text-primary uppercase font-bold">{{ $testi->role ?? 'Customer' }}</p>
                            </div>
                            <form action="{{ route('admin.content.testimonials.destroy', $testi->id) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition p-1">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                        <p class="text-gray-600 text-sm mt-2 italic">"{{ $testi->isi_testimoni }}"</p>
                        <p class="text-xs text-gray-400 mt-2 text-right">{{ $testi->created_at->format('d M Y') }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-10 text-gray-500 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                    <i class="far fa-comment-dots text-4xl mb-3 text-gray-300"></i>
                    <p>Belum ada testimoni.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection