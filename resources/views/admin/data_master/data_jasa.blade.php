@extends('layouts.admin_layout')

@section('content')
<div x-data="jasaCrud()" class="p-6 space-y-6">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>Gagal!</strong> {{ session('error') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="flex justify-between items-center p-4 bg-white rounded-lg shadow-sm">
        <h2 class="text-xl font-semibold text-gray-800">Kelola Data Jasa</h2>

        <div class="flex space-x-3">
            {{-- 🔙 Tombol Kembali --}}
            <a href="{{ route('admin.master.produk.index') }}" 
               class="bg-gray-200 text-gray-700 py-2 px-4 rounded-md hover:bg-gray-300 transition duration-200 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Data Produk
            </a>

            {{-- ➕ Tombol Tambah Jasa --}}
            <button @click="openCreateModal()" 
                class="bg-[#bb3322] text-white py-2 px-4 rounded-md hover:bg-[#a22a1a] transition duration-200 flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Jasa
            </button>
        </div>
    </div>

    {{-- TABEL DATA JASA --}}
    <div class="bg-white rounded-lg shadow-soft overflow-hidden">
        <table class="w-full text-sm text-left text-gray-600 custom-table">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 w-16 text-center">Gambar</th>
                    <th class="px-6 py-4">Jenis Produk</th>
                    <th class="px-6 py-4">Varian</th>
                    
                    <th class="px-6 py-4 text-center">Detail</th>
                    
                    {{-- KOLOM BARU SESUAI REQUEST --}}
                    <th class="px-6 py-4 text-center">Tampil di Web</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($jasas as $jasa)
                    <tr class="hover:bg-gray-50 bg-white transition">
                        {{-- Gambar --}}
                        <td class="px-6 py-4 text-center">
                            <div class="w-12 h-12 rounded bg-gray-100 overflow-hidden border mx-auto">
                                @if($jasa->images->count() > 0)
                                    <img src="{{ asset('storage/' . $jasa->images->first()->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="flex items-center justify-center h-full text-gray-300 text-xs">No Img</div>
                                @endif
                            </div>
                        </td>
                        
                        

                        {{-- JENIS PRODUK --}}
                            <td class="px-4 py-2  text-left font-semibold">{{ $jasa->jenis->nama ?? '-' }}</td>

                            {{-- KATEGORI --}}
                            <td class="px-4 py-2  text-left">
                                <div class="font-bold text-gray-800">{{ $jasa->varian->nama ?? '-' }}</div>
                
                            </td>

                            


                        {{-- Tombol Detail (Readonly) --}}
                        <td class="px-6 py-4 text-center">
                            <button @click="lihatDetail({{ $jasa->id }})"
                                    class="bg-blue-50 text-blue-600 px-3 py-1 rounded hover:bg-blue-100 text-xs font-bold transition">
                                <i class="fas fa-eye mr-1"></i> Lihat
                            </button>
                        </td>

                        {{-- TAMPIL DI WEB --}}
                        <td class="px-6 py-4 text-center">
                            @if($jasa->is_active)
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[10px] font-bold uppercase">TAMPIL</span>
                            @else
                                <span class="bg-gray-100 text-gray-500 px-2 py-1 rounded text-[10px] font-bold uppercase">SEMBUNYI</span>
                            @endif
                        </td>

                        {{-- STATUS (Aktif / Tidak Aktif) --}}
                        <td class="px-6 py-4 text-center">
                            @if($jasa->is_active)
                                <span class="text-green-600 font-bold text-xs flex justify-center items-center">
                                    <i class="fas fa-check-circle mr-1"></i> Aktif
                                </span>
                            @else
                                <span class="text-red-600 font-bold text-xs flex justify-center items-center">
                                    <i class="fas fa-times-circle mr-1"></i> Tidak Aktif
                                </span>
                            @endif
                        </td>

                        {{-- AKSI (Edit & Power Button) --}}
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center gap-3">
                                
                                {{-- 1. Edit (Membuka Modal) --}}
                                <button @click='editJasa(@json($jasa))' 
                                        class="text-blue-600 hover:text-blue-800 transition" 
                                        title="Edit Data">
                                    <i class="fas fa-edit fa-lg"></i>
                                </button>

                                {{-- 2. Toggle Status (Power Button) --}}
                                <form action="{{ route('admin.master.jasa.toggle', $jasa->id) }}" method="POST" class="inline">
                                    @csrf 
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="{{ $jasa->is_active ? 'text-red-500 hover:text-red-700' : 'text-green-500 hover:text-green-700' }} transition" 
                                            title="{{ $jasa->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="fas fa-power-off fa-lg"></i>
                                    </button>
                                </form>

                                {{-- Tombol Hapus Dihapus Sesuai Permintaan (Hanya Edit & Power) --}}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 italic">Belum ada data jasa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- =============================================== --}}
    {{-- MODAL DETAIL (READONLY) --}}
    {{-- =============================================== --}}
    <div x-show="showDetail" x-cloak class="fixed inset-0 bg-gray-900 bg-opacity-75 flex justify-center items-center z-50">
        <div class="bg-white p-6 rounded-lg w-full max-w-xl shadow-lg">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h2 class="text-lg font-bold text-gray-800">Detail Harga & Ukuran</h2>
                <button @click="showDetail = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <template x-if="detailData.length > 0">
                <table class="w-full border text-sm text-left">
                    <thead class="bg-gray-100 font-bold">
                        <tr>
                            <th class="px-3 py-2 border">Ukuran</th>
                            <th class="px-3 py-2 border text-left">Harga</th>
                            <th class="px-3 py-2 border text-left">P x L</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, i) in detailData" :key="i">
                            <tr>
                                <td class="px-3 py-2 border font-bold" x-text="item.ukuran"></td>
                                <td class="px-3 py-2 border text-left text-primary" x-text="item.harga"></td>
                                <td class="px-3 py-2 border text-left text-gray-500" x-text="item.dimensi"></td>
                                
                            </tr>
                        </template>
                    </tbody>
                </table>
            </template>
            
            <p x-show="detailData.length === 0" class="text-gray-600 text-center py-4">Tidak ada data ukuran.</p>
            
            <div class="mt-4 flex justify-end">
                <button @click="showDetail = false" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Tutup</button>
            </div>
        </div>
    </div>

    {{-- =============================================== --}}
    {{-- MODAL FORM (CREATE / EDIT) --}}
    {{-- =============================================== --}}
    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="showModal = false"></div>

            <div class="inline-block w-full max-w-5xl p-8 my-8 text-left align-middle bg-white shadow-xl rounded-2xl transform transition-all border border-gray-100">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800" x-text="isEdit ? 'Edit Data Jasa' : 'Tambah Jasa Baru'"></h3>
                        <p class="text-sm text-gray-500 mt-1">Lengkapi informasi jasa, harga, dan dimensi.</p>
                    </div>
                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-times fa-lg"></i>
                    </button>
                </div>

                <form id="formJasa" method="POST" :action="formUrl" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" :value="method">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-bold mb-1 text-gray-800">Nama Jasa / Produk <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_jasa" x-model="formData.nama_jasa" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] focus:border-[#bb3322] py-2" placeholder="Contoh: Jasa Sablon DTF A4">
                            </div>
                            <div>
                                <label class="block text-sm font-bold mb-1 text-gray-800">Jenis Produk <span class="text-red-500">*</span></label>
                                <select name="jenis_id" x-model="formData.jenis_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] focus:border-[#bb3322] py-2">
                                    <option value="">-- Pilih Jenis --</option>
                                    @foreach($dataJenis as $j)
                                        <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1 text-gray-700">Varian <span class="text-red-500">*</span></label>
                                <select name="varian_id" x-model="formData.varian_id" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-[#bb3322] focus:border-[#bb3322] py-2">
                                    <option value="">-- Pilih Varian --</option>
                                    @foreach($dataVarian as $v)
                                        <option value="{{ $v->id }}">{{ $v->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm mt-6">
                                <h3 class="text-md font-semibold text-gray-700 mb-4">Media Produk</h3>
                                <div class="space-y-3">
                                    <p class="text-xs text-gray-500">Format: JPG, PNG, WEBP. Max 5 Gambar.</p>
                                    <div class="grid grid-cols-3 gap-2">
                                        <div class="relative w-full pb-[100%] bg-gray-50 border-2 border-dashed border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer flex flex-col items-center justify-center text-gray-400 hover:text-[#bb3322] hover:border-[#bb3322]"
                                             @click="document.getElementById('fileInput').click()">
                                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                                <i class="fas fa-camera text-2xl mb-1"></i>
                                                <span class="text-[10px] font-medium">Tambah Foto</span>
                                                <span class="text-[9px] mt-1" x-text="files.length + '/5'"></span>
                                            </div>
                                        </div>
                                        <template x-for="(file, index) in files" :key="index">
                                            <div class="relative w-full pb-[100%] rounded-lg overflow-hidden border border-gray-200 shadow-sm group">
                                                <img :src="file.preview" class="absolute inset-0 w-full h-full object-cover">
                                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition flex items-center justify-center opacity-0 group-hover:opacity-100">
                                                    <button type="button" @click="removeFile(index)" 
                                                            class="bg-red-600 text-white rounded-full p-1 w-6 h-6 flex items-center justify-center hover:bg-red-700 transition">
                                                        <i class="fas fa-times text-xs"></i>
                                                    </button>
                                                </div>
                                                <template x-if="index === 0">
                                                    <span class="absolute top-0 left-0 bg-[#bb3322] text-white text-[9px] px-1.5 py-0.5 rounded-br">Utama</span>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                    <input type="file" id="fileInput" name="images[]" multiple class="hidden" accept="image/*" @change="handleFiles($event.target.files)">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="bg-gray-50 p-5 rounded-lg border border-gray-200">
                                <div class="flex justify-between items-center mb-4 border-b pb-2">
                                    <h3 class="text-md font-semibold text-gray-700">Daftar Harga & Ukuran</h3>
                                    <button type="button" @click="tambahHarga()" class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition shadow">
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
                                            <template x-for="(item, index) in formData.harga" :key="index">
                                                <tr>
                                                    <td class="p-2">
                                                        <select :name="'harga['+index+'][ukuran_id]'" x-model="item.ukuran_id" required class="w-full border-gray-300 rounded text-sm py-1">
                                                            <option value="">Pilih</option>
                                                            @foreach($dataUkuran as $uk)
                                                                <option value="{{ $uk->id }}">{{ $uk->nama_ukuran }}</option>
                                                            @endforeach
                                                        </select>
                                                    </td>
                                                    <td class="p-2">
                                                        <input type="text" :name="'harga['+index+'][harga]'" x-model="item.harga" @input="formatPrice(index)" required class="w-full border-gray-300 rounded text-sm py-1 font-semibold" placeholder="0">
                                                    </td>
                                                    <td class="p-2 flex gap-1 justify-center">
                                                        <input type="number" step="0.01" :name="'harga['+index+'][panjang]'" x-model="item.panjang" placeholder="P" class="w-12 text-center border-gray-300 rounded text-sm py-1">
                                                        <input type="number" step="0.01" :name="'harga['+index+'][lebar]'" x-model="item.lebar" placeholder="L" class="w-12 text-center border-gray-300 rounded text-sm py-1">
                                                    </td>
                                                    <td class="p-2 text-center">
                                                        <input type="number" step="0.01" :name="'harga['+index+'][ld]'" x-model="item.ld" placeholder="LD" class="w-14 text-center border-gray-300 rounded text-sm py-1 mx-auto">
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
                                <template x-if="formData.harga.length === 0">
                                    <p class="text-center text-gray-400 text-sm mt-4 italic">Klik tombol Tambah untuk mengisi harga.</p>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                        <button type="button" @click="showModal = false" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">Batal</button>
                        <button type="submit" class="px-6 py-2.5 bg-[#bb3322] text-white rounded-lg hover:bg-[#992211] transition font-bold shadow-lg shadow-red-100">
                            <i class="fas fa-save mr-2"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

{{-- SCRIPT LOGIC --}}
<script>
    function jasaCrud() {
        return {
            showModal: false,
            showDetail: false,
            isEdit: false,
            formUrl: '',
            method: 'POST',
            detailData: [],
            
            files: [],
            
            formData: {
                id: '',
                nama_jasa: '',
                jenis_id: '',
                varian_id: '',
                harga: [] 
            },

            // --- DETAIL MODAL LOGIC (READONLY) ---
            normalizeWarna(nama) {
                if (!nama) return '-';
                const n = nama.toLowerCase().trim();
                if (n === 'putih') return 'Putih';
                if (n === 'misty') return 'Misty';
                return 'Color';
            },

            lihatDetail(id) {
                this.detailData = [];
                fetch(`/admin/master/produk/${id}`)
                    .then(res => res.json())
                    .then(data => {
                        const formatRupiah = angka => angka ? 'Rp ' + parseInt(angka).toLocaleString('id-ID') : '-';
                        const warnaDisplay = this.normalizeWarna(data.warna?.nama_warna ?? '-');
                        
                        this.detailData = data.harga.map(h => ({
                            ukuran: h.ukuran?.nama_ukuran ?? '-',
                            harga: formatRupiah(h.harga),
                            dimensi: (h.panjang && h.lebar) ? `${h.panjang}x${h.lebar} cm` : '-',
                            ld: h.ld ? `${h.ld} cm` : '-', 
                            warna: warnaDisplay
                        }));
                        this.showDetail = true;
                    })
                    .catch(() => alert('❌ Gagal memuat detail jasa.'));
            },

            // --- FILE HANDLER ---
            handleFiles(selectedFiles) {
                if (this.files.length + selectedFiles.length > 5) {
                    alert('Maksimal 5 gambar!');
                    return;
                }
                Array.from(selectedFiles).forEach(file => {
                    if (file.type.match('image.*')) {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.files.push({
                                file: file,
                                preview: e.target.result
                            });
                            this.updateInputFiles();
                        };
                        reader.readAsDataURL(file);
                    }
                });
            },

            removeFile(index) {
                this.files.splice(index, 1);
                this.updateInputFiles();
            },

            updateInputFiles() {
                const dataTransfer = new DataTransfer();
                this.files.forEach(item => {
                    dataTransfer.items.add(item.file);
                });
                document.getElementById('fileInput').files = dataTransfer.files;
            },

            // --- LOGIC HARGA ---
            tambahHarga() {
                this.formData.harga.push({ ukuran_id: '', harga: '', panjang: '', lebar: '', ld: '' });
            },
            
            hapusHarga(index) {
                this.formData.harga.splice(index, 1);
            },

            formatPrice(index) {
                let rawValue = this.formData.harga[index].harga.toString().replace(/\D/g, ''); 
                if (rawValue === "") {
                    this.formData.harga[index].harga = "";
                } else {
                    this.formData.harga[index].harga = new Intl.NumberFormat('id-ID').format(rawValue);
                }
            },

            // --- FORM LOGIC ---
            openCreateModal() {
                this.isEdit = false;
                this.formUrl = "{{ route('admin.master.jasa.store') }}";
                this.method = 'POST';
                this.resetForm();
                this.tambahHarga(); 
                this.showModal = true;
            },

            editJasa(data) {
                this.isEdit = true;
                this.formUrl = "{{ route('admin.master.jasa.update', ':id') }}".replace(':id', data.id);
                this.method = 'PUT';
                
                this.formData.nama_jasa = data.name;
                this.formData.jenis_id = data.jenis_id;
                this.formData.varian_id = data.varian_id;
                
                this.formData.harga = [];
                if(data.harga && data.harga.length > 0) {
                    data.harga.forEach(h => {
                        this.formData.harga.push({
                            ukuran_id: h.ukuran_id,
                            harga: this.formatRupiahValue(h.harga.toString()),
                            panjang: h.panjang,
                            lebar: h.lebar,
                            ld: h.ld
                        });
                    });
                } else {
                    this.tambahHarga();
                }

                this.files = []; 
                this.showModal = true;
            },

            resetForm() {
                this.formData = {
                    nama_jasa: '', jenis_id: '', varian_id: '', 
                    harga: []
                };
                this.files = [];
                if(document.getElementById('fileInput')) {
                    document.getElementById('fileInput').value = '';
                }
            },

            formatRupiahValue(angka) {
                if(!angka) return '';
                var number_string = angka.replace(/[^,\d]/g, '').toString(),
                    split   = number_string.split(','),
                    sisa    = split[0].length % 3,
                    rupiah  = split[0].substr(0, sisa),
                    ribuan  = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }
                return rupiah;
            }
        }
    }
</script>

<style>
    .shadow-soft { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
    .custom-table th { letter-spacing: 0.05em; }
    [x-cloak] { display: none !important; }
</style>
@endsection