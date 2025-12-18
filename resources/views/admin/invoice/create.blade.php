@extends('layouts.admin_layout')

@section('content')
<div x-data="invoiceHandler()" x-init="init()" class="p-6 space-y-6">

    {{-- ✅ Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
    @endif

    {{-- 🔹 Header --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-700">Invoice Online</h2>
        <a href="{{ route('invoiceOnline.index') }}" 
           class="px-4 py-2 bg-gray-600 text-white rounded-lg shadow hover:bg-gray-700 transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    {{-- 🔹 Form Invoice --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <form action="{{ route('invoiceOnline.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                {{-- Nomor Invoice --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Nomor Invoice</label>
                    <input type="text" name="invoice_number"
                           value="{{ old('invoice_number', $invoice_number ?? 'Auto Generate') }}"
                           readonly class="w-full border rounded-md px-3 py-2 bg-gray-100 text-gray-600">
                </div>

                <div x-data="pelangganComponent()">

    {{-- Nama Pelanggan --}}
    <div class="mb-3">
        <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Pelanggan</label>

        <div class="flex gap-2">

            <!-- SEARCH INPUT -->
            <div class="relative w-full">

                <input 
                    type="text" 
                    x-model="keyword"
                    @input="cariPelanggan()"
                    @focus="showList = true"
                    placeholder="Ketik nama pelanggan..."
                    class="w-full border rounded-md px-3 py-2"
                >

                <!-- Hidden -->
                <input type="hidden" name="pelanggan_id" x-model="pelanggan_id">
                <input type="hidden" name="nama_pelanggan" x-model="keyword">

                <!-- LIST HASIL -->
                <div 
                    x-show="showList && results.length > 0" 
                    class="absolute left-0 right-0 bg-white border rounded-md shadow max-h-56 z-40"
                >
                    <template x-for="pel in results" :key="pel.id">
                        <div 
                            @click="pilihPelanggan(pel)"
                            class="px-3 py-2 hover:bg-gray-100 cursor-pointer"
                        >
                            <div class="font-semibold" x-text="pel.nama"></div>
                            <div class="text-sm text-gray-500" x-text="pel.email"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- BUTTON TAMBAH -->
            <button 
                type="button"
                class="px-4 py-2 rounded text-white"
                style="background-color: #bb3322;"
                @click="showAddCustomer=true"
            >
                + Tambah pelanggan
            </button>
            
        </div>
    </div>

   <!-- MODAL TAMBAH PELANGGAN -->
<div 
    x-show="showAddCustomer"
    x-transition.opacity
    x-cloak
    class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50"
>
    <div 
        x-transition.scale
        x-cloak
        class="bg-white p-6 rounded-lg w-96 shadow"
    >
        <h3 class="text-lg font-bold mb-3">Tambah Pelanggan Baru</h3>

        <label class="block text-sm mb-1">Nama Pelanggan</label>
        <input type="text" x-model="newCustomer.nama"
               class="w-full border px-3 py-2 rounded mb-3">

        <label class="block text-sm mb-1">Email</label>
        <input type="email" x-model="newCustomer.email"
               class="w-full border px-3 py-2 rounded mb-3">

        <label class="block text-sm mb-1">No. Hp</label>
        <input type="text" x-model="newCustomer.no_hp"
               class="w-full border px-3 py-2 rounded mb-3">

        <label class="block text-sm mb-1">Alamat</label>
        <textarea x-model="newCustomer.alamat"
                  class="w-full border px-3 py-2 rounded mb-4"></textarea>

        <div class="flex justify-end gap-2">
            <button @click="showAddCustomer=false"
                    class="px-4 py-2 bg-gray-400 text-white rounded">
                Batal
            </button>

            <button 
                @click="saveCustomer()"
                class="px-4 py-2 rounded text-white"
                style="background-color:#bb3322;"
            >
                Simpan
            </button>
        </div>
    </div>
</div>


</div>

                {{-- Tanggal Pesan --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Tanggal Pesan</label>
                    <input type="date" name="tanggal_pesan"
                           value="{{ old('tanggal_pesan', date('Y-m-d')) }}"
                           class="w-full border rounded-md px-3 py-2">
                </div>

                {{-- Tanggal Mulai --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                           class="w-full border rounded-md px-3 py-2">
                </div>

                {{-- Tanggal Selesai --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                           class="w-full border rounded-md px-3 py-2">
                </div>

                {{-- Prioritas --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Prioritas</label>
                    <select name="prioritas" class="w-full border rounded-md px-3 py-2">
                        <option value="Tidak Urgent">Tidak Urgent</option>
                        <option value="Sedang">Sedang</option>
                        <option value="Urgent">Urgent</option>
                    </select>
                </div>

                {{-- Metode Pembayaran --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Metode Pembayaran</label>
                    <select name="metode_pembayaran" class="w-full border rounded-md px-3 py-2">
                        <option value="Cash">Cash</option>
                        <option value="BRI">BRI</option>
                        <option value="BCA">BCA</option>
                    </select>
                </div>

                {{-- Status Pembayaran --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Status Pembayaran</label>
                    <select name="status_pembayaran" x-model="statusPembayaran" class="w-full border rounded-md px-3 py-2">
                        <option value="DP">DP</option>
                        <option value="Lunas">Lunas</option>
                    </select>
                </div>

                {{-- Status Produksi --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Status Produksi</label>
                    <select name="status_produksi" class="w-full border rounded-md px-3 py-2">
                        <option value="Belum Proses">Belum Proses</option>
                        <option value="Proses">Proses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>

                {{-- Nominal DP --}}
                <div x-show="statusPembayaran === 'DP'" x-transition>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Nominal DP (Rp)</label>
                    <input type="number" name="dp" x-model="dp"
                           min="0" placeholder="Masukkan jumlah DP"
                           class="w-full border rounded-md px-3 py-2 text-right">
                </div>
            </div>

            {{-- 🔹 Detail Item --}}
            <div class="mb-4">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-lg font-semibold text-gray-700">Detail Produk</h3>
                    <button type="button" @click="addItem()"
                           class="bg-[#bb3322] hover:bg-[#a22b1d] text-white px-4 py-2 rounded-lg shadow"
                    >
                        + Tambah Baris
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-sm text-gray-700">
                        <thead style="background-color:#f9e6e4; color:#bb3322;">
                            <tr class="text-left">
                                <th class="px-3 py-2 border">Deskripsi Produk</th>
                                <th class="px-3 py-2 border text-center">Qty</th>
                                <th class="px-3 py-2 border text-center">Harga</th>
                                <th class="px-3 py-2 border text-center">Subtotal</th>
                                <th class="px-3 py-2 border text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(item, index) in items" :key="index">
                                <tr class="hover:bg-gray-50">
                                    <td class="border px-2 py-1">
                                        <input type="text" :name="`items[${index}][deskripsi_produk]`"
                                               x-model="item.deskripsi_produk" class="w-full border rounded px-2 py-1">
                                    </td>
                                    <td class="border px-2 py-1 text-center">
                                        <input type="number" min="1" :name="`items[${index}][qty]`"
                                               x-model="item.qty" class="w-20 border rounded px-2 py-1 text-center">
                                    </td>
                                    <td class="border px-2 py-1 text-center">
                                        <input type="number" min="0" :name="`items[${index}][harga]`"
                                               x-model="item.harga" class="w-24 border rounded px-2 py-1 text-right">
                                    </td>
                                    <td class="border px-2 py-1 text-right" 
                                        x-text="formatRupiah(item.qty * item.harga)"></td>
                                    <td class="border px-2 py-1 text-center">
                                        <button type="button" @click="removeItem(index)" 
                                                class="text-red-600 hover:underline">Hapus</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 🔹 Total --}}
            <div class="flex justify-end mb-6">
                <div class="bg-gray-50 border rounded-lg p-4 w-72 space-y-2">
                    <div class="flex justify-between text-gray-700">
                        <span class="font-medium">Total</span>
                        <span class="font-semibold" x-text="formatRupiah(total)"></span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span class="font-medium">DP</span>
                        <span class="font-semibold" x-text="formatRupiah(dp)"></span>
                    </div>
                    <div class="border-t pt-2 flex justify-between text-gray-800 font-bold">
                        <span>Sisa Bayar</span>
                        <span x-text="formatRupiah(total - dp)"></span>
                    </div>
                </div>
            </div>

            {{-- 🔹 Tombol Simpan --}}
            <div class="flex justify-end">
                <button type="submit"
                    class="bg-[#bb3322] hover:bg-[#a22b1d] text-white px-6 py-2 rounded-lg shadow">
                    Simpan Invoice Online & Cetak
                </button>
            </div>
        </form>
       


{{-- ✅ SCRIPT --}}
<script>
function invoiceHandler() {
    return {
        items: [{ deskripsi_produk: '', qty: 1, harga: 0 }],
        dp: 0,
        statusPembayaran: 'DP',

        get total() {
            return this.items.reduce((sum, i) => sum + (i.qty * i.harga), 0);
        },

        addItem() {
            this.items.push({ deskripsi_produk: '', qty: 1, harga: 0 });
        },

        removeItem(index) {
            this.items.splice(index, 1);
        },

        formatRupiah(angka) {
            return 'Rp ' + (angka || 0).toLocaleString('id-ID');
        },

        init() {
            this.$watch('statusPembayaran', (val) => {
                if (val === 'Lunas') {
                    this.dp = 0;
                }
            });
        }
    }
}

function pelangganComponent() {
    return {
        // search section
        keyword: '',
        results: [],
        pelanggan_id: '',
        showList: false,

        // modal tambah
        showAddCustomer: false,
        newCustomer: {
            nama: '',
            email: '',
            no_hp: '',
            alamat: ''
        },

        // 🔍 cari pelanggan
        cariPelanggan() {
            if (this.keyword.length < 1) {
                this.results = [];
                this.showList = false;
                return;
            }

            fetch(`{{ url('/admin/pelanggan/search') }}?q=${this.keyword}`)
                .then(res => res.json())
                .then(data => {
                    this.results = data;
                    this.showList = true;
                });
        },

        // ✔ pilih pelanggan
        pilihPelanggan(pel) {
            this.keyword = pel.nama;
            this.pelanggan_id = pel.id;

            // Simpan nama_pelanggan yang akan ikut dikirim ke form
            this.nama_pelanggan = pel.nama;

            this.showList = false;
        },

        // 💾 simpan pelanggan baru
        saveCustomer() {
            fetch(`{{ route('admin.pelanggan.ajax.store') }}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content'),
                },
                body: JSON.stringify({
                    nama: this.newCustomer.nama,
                    email: this.newCustomer.email,        // ✔ benar
                    nomor_telepon: this.newCustomer.no_hp, // ✔ disamakan nama field
                    alamat: this.newCustomer.alamat,
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {

                    // Set sebagai pelanggan yang dipilih
                    this.keyword = data.data.nama;
                    this.pelanggan_id = data.data.id;
                    this.nama_pelanggan = data.data.nama;

                    // Tutup modal
                    this.showAddCustomer = false;

                    // Reset form
                    this.newCustomer = { nama:'', email:'', no_hp:'', alamat:'' };

                    alert('Pelanggan berhasil ditambahkan!');
                }
            });
        }
    }
}




</script>
@endsection
