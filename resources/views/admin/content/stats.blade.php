@extends('layouts.admin_layout')

@section('title', 'Kelola Statistik Perusahaan')

@section('content')
<div class="container mx-auto px-4 py-6">
    
    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Statistik & Prestasi</h1>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    {{-- Form Section --}}
    <div class="bg-white rounded-lg shadow-lg p-6" 
         x-data="statsHandler()">
        
        <form action="{{ route('admin.content.stats.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <p class="text-gray-600 text-sm mb-4">
                    Tambahkan data statistik yang ingin ditampilkan di halaman depan (Home). 
                    Contoh: "Proyek Selesai", "Pelanggan Puas", dll.
                </p>

                {{-- Header Tabel Input --}}
                <div class="hidden md:grid grid-cols-12 gap-4 bg-gray-50 p-3 rounded-t-lg font-semibold text-gray-700 text-sm border-b">
                    <div class="col-span-4">Label (Judul)</div>
                    <div class="col-span-3">Nilai (Angka)</div>
                    <div class="col-span-4">Ikon (FontAwesome)</div>
                    <div class="col-span-1 text-center">Aksi</div>
                </div>

                {{-- Loop Input Rows --}}
                <template x-for="(stat, index) in stats" :key="index">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 p-4 border-b items-start md:items-center bg-white hover:bg-gray-50 transition">
                        
                        {{-- Input Label --}}
                        <div class="col-span-4">
                            <label class="md:hidden text-xs font-bold text-gray-500 uppercase block mb-1">Label</label>
                            <input type="text" 
                                   :name="'stats['+index+'][label]'" 
                                   x-model="stat.label"
                                   placeholder="Contoh: Proyek Selesai"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring focus:ring-primary/50"
                                   required>
                        </div>

                        {{-- Input Value --}}
                        <div class="col-span-3">
                            <label class="md:hidden text-xs font-bold text-gray-500 uppercase block mb-1">Nilai</label>
                            <input type="number" 
                                   :name="'stats['+index+'][value]'" 
                                   x-model="stat.value"
                                   placeholder="150"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring focus:ring-primary/50"
                                   required>
                        </div>

                        {{-- Input Icon --}}
                        <div class="col-span-4">
                            <label class="md:hidden text-xs font-bold text-gray-500 uppercase block mb-1">Ikon Class</label>
                            <div class="flex items-center gap-2">
                                <div class="w-10 h-10 flex items-center justify-center bg-gray-100 rounded text-gray-600 border">
                                    <i :class="stat.icon ? stat.icon : 'fas fa-question'"></i>
                                </div>
                                <input type="text" 
                                       :name="'stats['+index+'][icon]'" 
                                       x-model="stat.icon"
                                       placeholder="fas fa-check"
                                       class="flex-1 border-gray-300 rounded-md shadow-sm focus:border-primary focus:ring focus:ring-primary/50">
                            </div>
                            <small class="text-xs text-gray-400 mt-1 block">
                                Gunakan class dari <a href="https://fontawesome.com/v5/search?m=free" target="_blank" class="text-blue-500 hover:underline">FontAwesome 5</a>.
                            </small>
                        </div>

                        {{-- Tombol Hapus --}}
                        <div class="col-span-1 text-center">
                            <button type="button" @click="removeRow(index)" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-full transition" title="Hapus Baris">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Tombol Tambah Baris --}}
            <div class="flex justify-between items-center mt-6">
                <button type="button" @click="addRow()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center shadow">
                    <i class="fas fa-plus mr-2"></i> Tambah Statistik Baru
                </button>

                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-bold shadow-lg">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

{{-- Alpine.js Logic --}}
{{-- Alpine.js Logic --}}
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('statsHandler', () => ({
            // Perbaikan: Pastikan data dari Laravel dikonversi menjadi array murni
            stats: @json($stats->toArray() ?: [['label' => '', 'value' => '', 'icon' => '']]),

            addRow() {
                this.stats.push({
                    label: '',
                    value: '',
                    icon: 'fas fa-check'
                });
            },

            removeRow(index) {
                if(this.stats.length > 1) {
                    if(confirm('Hapus baris ini?')) {
                        this.stats.splice(index, 1);
                    }
                } else {
                    alert('Minimal harus ada satu data statistik.');
                }
            }
        }))
    });
</script>
@endsection