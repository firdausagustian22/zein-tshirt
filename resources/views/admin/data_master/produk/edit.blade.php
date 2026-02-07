@extends('layouts.admin_layout')

@section('content')
<div
    x-data="editProdukHandler(@js($produk))"
    x-init="init()"
>

<div class="p-6">
    <div class="bg-white p-6 rounded-lg shadow-md w-full max-w-6xl mx-auto border border-gray-100">
        
        {{-- HEADER: Tombol Kembali --}}
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Edit Data Produk</h2>
                <p class="text-sm text-gray-500 mt-1">Perbarui detail produk, harga, dan media.</p>
            </div>
            <a href="{{ route('admin.master.produk.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        {{-- FORM EDIT --}}
        {{-- KUNCI UTAMA: Mengirim data $produk ke JavaScript --}}
            
            <form method="POST" enctype="multipart/form-data"
      action="{{ route('admin.master.produk.update', $produk->id) }}">

                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-6">
                    
                    {{-- KOLOM KIRI: Data & Harga --}}
                    <div class="lg:col-span-2 space-y-6">
                        
                        {{-- 1. Informasi Dasar --}}
                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-200">
                            <h3 class="text-md font-semibold text-gray-700 mb-4 border-b pb-2">Informasi Dasar</h3>
                            
                            <div class="grid grid-cols-2 gap-5 mb-4">
                                <div>
                                    <label class="block text-sm font-bold mb-1 text-gray-800">Jenis Produk <span class="text-red-500">*</span></label>
                                    <select name="jenis_id" x-model="form.jenis_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] py-2">
                                        <option value="">-- Pilih Jenis --</option>
                                        @foreach($jenis as $j)
                                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1 text-gray-700">Varian (Leher) <span class="text-red-500">*</span></label>
                                    <select name="varian_id" x-model="form.varian_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] py-2">
                                        <option value="">-- Pilih Varian --</option>
                                        @foreach($varian as $v)
                                            <option value="{{ $v->id }}">{{ $v->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-5 mb-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1 text-gray-700">Warna <span class="text-red-500">*</span></label>
                                    <select name="warna_id" x-model="form.warna_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] py-2">
                                        <option value="">-- Pilih Warna --</option>
                                        @foreach($warna as $w)
                                            <option value="{{ $w->id }}">{{ $w->nama_warna }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1 text-gray-700">Nama Produk <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" x-model="form.name" required 
                                           class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] py-2">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1 text-gray-700">Deskripsi</label>
                                <textarea name="description" x-model="form.description" rows="3" 
                                          class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322]"></textarea>
                            </div>
                        </div>

                        {{-- 2. Daftar Harga --}}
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
                                                           class="w-full border-gray-300 rounded text-sm py-1 font-semibold">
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
                        </div>
                    </div>

                    {{-- KOLOM KANAN: Media Upload (Grid TikTok Style) --}}
                    <div class="lg:col-span-1">
                        <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm sticky top-6">
                            <h3 class="text-md font-semibold text-gray-700 mb-4">Media Produk</h3>
                            
                            <div class="space-y-3">
                                <p class="text-xs text-gray-500">Gambar yang sudah ada akan tampil di sini.</p>
                                
                                {{-- Grid Layout --}}
                                <div class="grid grid-cols-3 gap-2">
                                    {{-- Tombol Tambah --}}
                                    <div class="relative w-full pb-[100%] bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer flex flex-col items-center justify-center text-gray-400 hover:text-[#bb3322] hover:border-[#bb3322]"
                                         @click="document.getElementById('fileInput').click()"
                                         @dragover.prevent="dragOver = true"
                                         @dragleave.prevent="dragOver = false"
                                         @drop.prevent="handleDrop($event)"
                                         :class="{'border-[#bb3322] bg-red-50': dragOver}">
                                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                                            <i class="fas fa-camera text-2xl mb-1"></i>
                                            <span class="text-[10px] font-medium">Tambah</span>
                                        </div>
                                    </div>

                                    {{-- Tampilkan Gambar (Gabungan Lama & Baru) --}}
                                    <template x-for="(img, index) in allImages" :key="index">
                                        <div class="relative w-full pb-[100%] rounded-lg overflow-hidden border border-gray-200 shadow-sm group">
                                            <img :src="img.url" class="absolute inset-0 w-full h-full object-cover">
                                            {{-- Tombol Hapus --}}
                                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition flex items-center justify-center opacity-0 group-hover:opacity-100">
                                                <button type="button" @click="removeImage(index)" class="bg-red-600 text-white rounded-full p-1 w-6 h-6 flex items-center justify-center hover:bg-red-700">
                                                    <i class="fas fa-times text-xs"></i>
                                                </button>
                                            </div>
                                            {{-- Label 'Baru' --}}
                                            <template x-if="!img.id">
                                                <span class="absolute bottom-0 right-0 bg-blue-500 text-white text-[9px] px-1.5 py-0.5 rounded-tl">Baru</span>
                                            </template>
                                        </div>
                                    </template>
                                </div>

                                <input type="file" id="fileInput" name="images[]" multiple class="hidden" accept="image/*" @change="handleFiles($event.target.files)">

                                {{-- Input Hidden untuk Hapus Gambar --}}
                                <template x-for="id in removedImageIds" :key="id">
                                    <input type="hidden" name="removed_images[]" :value="id">
                                </template>
                            </div>
                            
                            <div class="mt-6 pt-4 border-t">
                                <label class="flex items-center space-x-2 cursor-pointer">
                                    <input type="checkbox" name="is_active" x-model="form.is_active" class="rounded text-[#bb3322] focus:ring-[#bb3322] w-4 h-4">
                                    <span class="text-sm font-medium text-gray-700">Aktifkan Produk</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="flex justify-end gap-4 mt-8 pt-6 border-t">
                    <a href="{{ route('admin.master.produk.index') }}" class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition font-medium">Batal</a>
                    <button type="submit" class="px-8 py-2 bg-[#bb3322] text-white rounded-lg hover:bg-[#a22b1d] transition font-medium shadow-lg">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT PENTING: JANGAN DIUBAH --}}
<script>
function editProdukHandler(produk) {

    produk = produk || {};

    return {
        dragOver: false,

        form: {
            id: produk.id || null,
            jenis_id: produk.jenis_id || '',
            varian_id: produk.varian_id || '',
            warna_id: produk.warna_id || '',
            name: produk.name || '',
            description: produk.description || '',
            is_active: produk.is_active == 1,

            harga: []
        },

        existingImages: [],
        newFiles: [],
        removedImageIds: [],

        init() {
            console.log('INIT PRODUK:', produk);

            /* ===== HARGA ===== */
            if (produk.harga && produk.harga.length > 0) {
                this.form.harga = produk.harga.map(function (h) {
                    return {
                        ukuran_id: h.ukuran_id,
                        harga: new Intl.NumberFormat('id-ID').format(h.harga),
                        panjang: h.panjang,
                        lebar: h.lebar,
                        ld: h.ld
                    };
                });
            } else {
                this.tambahHarga();
            }

            /* ===== GAMBAR ===== */
            if (produk.images && produk.images.length > 0) {
                this.existingImages = produk.images.map(function (img) {
                    return {
                        id: img.id,
                        url: '/storage/' + img.image
                    };
                });
            }
        },

        tambahHarga() {
            this.form.harga.push({
                ukuran_id: '',
                harga: '',
                panjang: '',
                lebar: '',
                ld: ''
            });
        },

        hapusHarga(index) {
            this.form.harga.splice(index, 1);
        },

        formatPrice(index) {
            var raw = this.form.harga[index].harga
                .toString()
                .replace(/\D/g, '');

            this.form.harga[index].harga = raw
                ? new Intl.NumberFormat('id-ID').format(raw)
                : '';
        },

        handleFiles(files) {
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    this.newFiles.push({
                        id: null,
                        file: file,
                        url: e.target.result
                    });
                };
                reader.readAsDataURL(file);
            });
        },

        removeImage(index) {
            if (index < this.existingImages.length) {
                this.removedImageIds.push(this.existingImages[index].id);
                this.existingImages.splice(index, 1);
            } else {
                this.newFiles.splice(index - this.existingImages.length, 1);
            }
        },

        get allImages() {
            return this.existingImages.concat(this.newFiles);
        }
    }
}
</script>

@endsection