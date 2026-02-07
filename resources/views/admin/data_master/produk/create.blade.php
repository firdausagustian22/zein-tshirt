@extends('layouts.admin_layout')

@section('content')
<div class="p-6">
    {{-- CONTAINER UTAMA (Style disamakan dengan Edit: Full Width, Border halus) --}}
    <div class="bg-white p-6 rounded-lg shadow-md w-full max-w-6xl mx-auto border border-gray-100">
        
        {{-- HEADER: Ganti "X" dengan Tombol Kembali --}}
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Tambah Produk Baru</h2>
                <p class="text-sm text-gray-500 mt-1">Lengkapi informasi produk, harga, dan media.</p>
            </div>
            <a href="{{ route('admin.master.produk.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
{{-- Tampilkan Error Validasi Jika Ada --}}
@if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
        <strong class="font-bold">Terjadi Kesalahan!</strong>
        <ul class="list-disc pl-5 mt-1 text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        {{-- FORM CREATE --}}
        <div x-data="createProdukHandler()">
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.master.produk.store') }}">
                @csrf
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-6">
                    
                    {{-- KOLOM KIRI: Informasi Produk (2/3 lebar) --}}
                    <div class="lg:col-span-2 space-y-6">
                        
                        {{-- Panel Data Utama --}}
                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-200">
                            <h3 class="text-md font-semibold text-gray-700 mb-4 border-b pb-2">Informasi Dasar</h3>
                            
                            <div class="grid grid-cols-2 gap-5 mb-4">
                                {{-- JENIS PRODUK (Fokus Utama) --}}
                                <div>
                                    <label class="block text-sm font-bold mb-1 text-gray-800">Jenis Produk <span class="text-red-500">*</span></label>
                                    <select name="jenis_id" x-model="form.jenis_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] focus:border-[#bb3322] py-2">
                                        <option value="">-- Pilih Jenis --</option>
                                        @foreach($jenis as $j)
                                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- VARIAN (Leher) --}}
                                <div>
                                    <label class="block text-sm font-medium mb-1 text-gray-700">Varian (Leher) <span class="text-red-500">*</span></label>
                                    <select name="varian_id" x-model="form.varian_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] focus:border-[#bb3322] py-2">
                                        <option value="">-- Pilih Varian --</option>
                                        @foreach($varian as $v)
                                            <option value="{{ $v->id }}">{{ $v->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-5 mb-4">
                                {{-- WARNA --}}
                                <div>
                                    <label class="block text-sm font-medium mb-1 text-gray-700">Warna <span class="text-red-500">*</span></label>
                                    <select name="warna_id" x-model="form.warna_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] focus:border-[#bb3322] py-2">
                                        <option value="">-- Pilih Warna --</option>
                                        @foreach($warna as $w)
                                            <option value="{{ $w->id }}">{{ $w->nama_warna }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- NAMA PRODUK (Tetap ada tapi opsional secara visual, Wajib di sistem) --}}
                                <div>
                                    <label class="block text-sm font-medium mb-1 text-gray-700">Nama Produk (Lengkap) <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" x-model="form.name" required 
                                           class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] focus:border-[#bb3322] py-2"
                                           placeholder="Cth: Kaos Polos Merah Pendek">
                                    <p class="text-xs text-gray-400 mt-1">Nama ini digunakan untuk pencarian spesifik.</p>
                                </div>
                            </div>

                            {{-- DESKRIPSI --}}
                            <div>
                                <label class="block text-sm font-medium mb-1 text-gray-700">Deskripsi</label>
                                <textarea name="description" x-model="form.description" rows="3" 
                                          class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] focus:border-[#bb3322]"
                                          placeholder="Tulis detail produk..."></textarea>
                            </div>
                        </div>

                        {{-- Panel Harga --}}
                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-200">
                             <div class="flex justify-between items-center mb-4 border-b pb-2">
                                <h3 class="text-md font-semibold text-gray-700">Daftar Harga & Ukuran</h3>
                                <button type="button" @click="tambahHarga()" 
                                        class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition shadow">
                                    <i class="fas fa-plus"></i> Tambah
                                </button>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-600">
                                    <thead class="text-xs text-gray-700 uppercase bg-gray-200">
                                        <tr>
                                            <th class="px-3 py-2 rounded-tl">Ukuran</th>
                                            <th class="px-3 py-2">Harga (Rp)</th>
                                            <th class="px-3 py-2 text-center">P x L (cm)</th>
                                            <th class="px-3 py-2 text-center">LD (cm)</th>
                                            <th class="px-3 py-2 text-center rounded-tr">Hapus</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <template x-for="(item, index) in form.harga" :key="index">
                                            <tr>
                                                <td class="p-2">
                                                    <select :name="'harga['+index+'][ukuran_id]'" x-model="item.ukuran_id" required 
                                                            class="w-full border-gray-300 rounded text-sm py-1">
                                                        <option value="">Pilih</option>
                                                        @foreach($ukurans as $uk)
                                                            <option value="{{ $uk->id }}">{{ $uk->nama_ukuran }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td class="p-2">
                                                    <input type="text" :name="'harga['+index+'][harga]'" x-model="item.harga" @input="formatPrice(index)" required
                                                           class="w-full border-gray-300 rounded text-sm py-1 font-semibold" placeholder="0">
                                                </td>
                                                <td class="p-2 flex gap-1 justify-center">
                                                    <input type="number" :name="'harga['+index+'][panjang]'" x-model="item.panjang" placeholder="P" class="w-12 text-center border-gray-300 rounded text-sm py-1">
                                                    <input type="number" :name="'harga['+index+'][lebar]'" x-model="item.lebar" placeholder="L" class="w-12 text-center border-gray-300 rounded text-sm py-1">
                                                </td>
                                                <td class="p-2 text-center">
                                                    <input type="number" :name="'harga['+index+'][ld]'" x-model="item.ld" placeholder="LD" class="w-14 text-center border-gray-300 rounded text-sm py-1 mx-auto">
                                                </td>
                                                <td class="p-2 text-center">
                                                    <button type="button" @click="hapusHarga(index)" class="text-red-500 hover:text-red-700">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                            <template x-if="form.harga.length === 0">
                                <p class="text-center text-gray-400 text-sm mt-4 italic">Klik tombol Tambah untuk mengisi harga.</p>
                            </template>
                        </div>
                    </div>

                    {{-- KOLOM KANAN: Media Upload (TikTok Shop Style) --}}
                    <div class="lg:col-span-1">
                        <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm sticky top-6">
                            <h3 class="text-md font-semibold text-gray-700 mb-4">Media Produk</h3>
                            
                            {{-- Area Dropzone & Grid Preview --}}
                            <div class="space-y-3">
                                <p class="text-xs text-gray-500">Format: JPG, PNG, WEBP. Max 10 Gambar.</p>
                                
                                {{-- Grid Layout --}}
                                <div class="grid grid-cols-3 gap-2">
                                    
                                    {{-- 1. Tombol Upload (Kotak Dashed) --}}
                                    <div class="relative w-full pb-[100%] bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer flex flex-col items-center justify-center text-gray-400 hover:text-[#bb3322] hover:border-[#bb3322]"
                                         @click="document.getElementById('fileInput').click()"
                                         @dragover.prevent="dragOver = true"
                                         @dragleave.prevent="dragOver = false"
                                         @drop.prevent="handleDrop($event)"
                                         :class="{'border-[#bb3322] bg-red-50': dragOver}">
                                        
                                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                                            <i class="fas fa-camera text-2xl mb-1"></i>
                                            <span class="text-[10px] font-medium">Tambah Foto</span>
                                            <span class="text-[9px] mt-1" x-text="files.length + '/10'"></span>
                                        </div>
                                    </div>

                                    {{-- 2. Preview Loop --}}
                                    <template x-for="(file, index) in files" :key="index">
                                        <div class="relative w-full pb-[100%] rounded-lg overflow-hidden border border-gray-200 shadow-sm group">
                                            <img :src="file.preview" class="absolute inset-0 w-full h-full object-cover">
                                            
                                            {{-- Overlay Hapus --}}
                                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition flex items-center justify-center opacity-0 group-hover:opacity-100">
                                                <button type="button" @click="removeFile(index)" 
                                                        class="bg-red-600 text-white rounded-full p-1 w-6 h-6 flex items-center justify-center hover:bg-red-700 transition">
                                                    <i class="fas fa-times text-xs"></i>
                                                </button>
                                            </div>
                                            
                                            {{-- Badge Utama (Index 0) --}}
                                            <template x-if="index === 0">
                                                <span class="absolute top-0 left-0 bg-[#bb3322] text-white text-[9px] px-1.5 py-0.5 rounded-br">Utama</span>
                                            </template>
                                        </div>
                                    </template>
                                </div>

                                {{-- Hidden Input File (Multiple) --}}
                                <input type="file" id="fileInput" name="images[]" multiple class="hidden" 
                                       accept="image/*" @change="handleFiles($event.target.files)">
                            </div>
                            
                            {{-- Checkbox Active --}}
                            <div class="mt-6 pt-4 border-t">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" name="is_active" x-model="form.is_active" class="rounded text-[#bb3322] focus:ring-[#bb3322] w-4 h-4">
                                    <span class="text-sm font-medium text-gray-700">Aktifkan Produk</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER TOMBOL --}}
                <div class="flex justify-end gap-4 mt-8 pt-6 border-t">
                    <a href="{{ route('admin.master.produk.index') }}" class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition font-medium">
                        Batal
                    </a>
                   <button type="submit" 
        class="px-8 py-2 bg-[#bb3322] text-white rounded-lg hover:bg-[#a22b1d] transition font-medium shadow-lg transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed">
    <i class="fas fa-save mr-2"></i> Simpan Produk
</button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- SCRIPT ALPINE JS (REVISI MULTI UPLOAD & DROPZONE) --}}
<script>
function createProdukHandler() {
    return {
        dragOver: false,
        files: [], // Array objek: { file: FileObj, preview: DataURL }
        
        form: { 
            jenis_id: '', 
            varian_id: '', 
            warna_id: '', 
            name: '', 
            description: '',
            is_active: true,
            harga: [] 
        },

        // Init: Tambahkan 1 baris harga kosong
        init() {
            this.tambahHarga();
        },

        // --- LOGIC GAMBAR TIKTOK STYLE ---

        // Handle Drop Event
        handleDrop(event) {
            this.dragOver = false;
            let droppedFiles = event.dataTransfer.files;
            this.handleFiles(droppedFiles);
        },

        // Proses File (Baik dari Input Klik maupun Drop)
        handleFiles(fileList) {
            // Konversi FileList ke Array
            let newFiles = Array.from(fileList);
            
            // Validasi Max 10
            if (this.files.length + newFiles.length > 10) {
                alert("Maksimal 10 gambar yang diperbolehkan.");
                return;
            }

            newFiles.forEach(file => {
                // Validasi Tipe
                if (!file.type.match('image.*')) return;

                // Buat Preview
                let reader = new FileReader();
                reader.onload = (e) => {
                    this.files.push({
                        file: file,
                        preview: e.target.result
                    });
                    // Sync ke Input HTML
                    this.updateInputFiles();
                };
                reader.readAsDataURL(file);
            });
        },

        // Hapus File dari Array
        removeFile(index) {
            this.files.splice(index, 1);
            this.updateInputFiles();
        },

        // Sinkronisasi Array JS -> Input HTML agar terkirim ke Server
        // Ini trik penting karena input file read-only
        updateInputFiles() {
            const dataTransfer = new DataTransfer();
            this.files.forEach(item => {
                dataTransfer.items.add(item.file);
            });
            document.getElementById('fileInput').files = dataTransfer.files;
        },

        // --- LOGIC HARGA ---
        tambahHarga() {
            this.form.harga.push({ ukuran_id: '', harga: '', panjang: '', lebar: '', ld: '' });
        },
        hapusHarga(index) {
            this.form.harga.splice(index, 1);
        },
        formatPrice(index) {
            let rawValue = this.form.harga[index].harga.toString().replace(/\D/g, ''); 
            if (rawValue === "") {
                this.form.harga[index].harga = "";
            } else {
                this.form.harga[index].harga = new Intl.NumberFormat('id-ID').format(rawValue);
            }
        }
    }
}
</script>
@endsection