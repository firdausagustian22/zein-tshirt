@extends('layouts.admin_layout')

@section('content')
<div x-data="invoiceHandler()" class="p-6 space-y-6">

    {{-- ✅ Notifikasi --}}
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

    {{-- 🔹 Header --}}
    <div class="flex justify-between items-center p-4 bg-white rounded-lg shadow">
    <h2 class="text-xl font-semibold text-gray-800">Transaksi Penjualan Offline</h2>

    <button 
    @click="page = 'create'"
    class="bg-[#bb3322] text-white px-4 py-2 rounded-md hover:bg-[#a12b1c] transition">
    + Buat Invoice Offline
</button>
</div>

    {{-- 🔹 Tabel Riwayat Transaksi Offline --}}

    <div x-show="page === 'index'" x-transition
     class="bg-white p-6 rounded-lg shadow-soft">

    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        Riwayat Invoice Offline
    </h3>


    <div class="overflow-x-auto">
        {{-- 🔍 Filter Riwayat --}}
<div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">

    {{-- Nomor Invoice --}}
    <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">
            Nomor Invoice
        </label>
        <input 
            type="text"
            x-model="filterKode"
            placeholder="Contoh: INV-OFF-2026"
            class="border rounded-md p-2 w-full"
        >
    </div>

    {{-- Tanggal Awal --}}
    <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">
            Tanggal Awal
        </label>
        <input 
            type="date"
            x-model="filterTanggalAwal"
            class="border rounded-md p-2 w-full"
        >
    </div>

    {{-- Tanggal Akhir --}}
    <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">
            Tanggal Akhir
        </label>
        <input 
            type="date"
            x-model="filterTanggalAkhir"
            class="border rounded-md p-2 w-full"
        >
    </div>

    {{-- Nama Pelanggan --}}
    <div>
        <label class="block text-xs font-semibold text-gray-600 mb-1">
            Nama Pelanggan
        </label>
        <select 
            x-model="filterPelanggan"
            class="border rounded-md p-2 w-full"
        >
            <option value="">Semua Pelanggan</option>
            @foreach($pelanggans as $p)
                <option value="{{ $p->nama }}">{{ $p->nama }}</option>
            @endforeach
        </select>
    </div>

    {{-- Reset --}}
    <div class="flex items-end">
        <button 
            @click="
                filterKode='';
                filterTanggalAwal='';
                filterTanggalAkhir='';
                filterPelanggan='';
            "
            class="w-full bg-gray-200 hover:bg-gray-300 rounded-md px-4 py-2 text-sm"
        >
            Reset Filter
        </button>
    </div>

</div>


        <table class="w-full text-sm text-left text-gray-600 custom-table">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
            <tr>
                <th class="px-4 py-3 w-8"></th>
                <th class="px-6 py-3">Kode Invoice</th>
                <th class="px-6 py-3">Tanggal</th>
                <th class="px-6 py-3">Pelanggan</th>
                <th class="px-6 py-3 text-right">Total</th>
                <th class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
            <tbody>
@forelse($transaksis as $t)
    <tbody x-data="{ open: false }" class="border-b">

        {{-- ROW UTAMA --}}
        <tr 
            data-row
            class="border-b hover:bg-gray-50"
            x-show="
                (!filterKode || '{{ strtolower($t->kode_transaksi) }}'.includes(filterKode.toLowerCase())) &&
                (!filterTanggalAwal || '{{ $t->created_at->format('Y-m-d') }}' >= filterTanggalAwal) &&
                (!filterTanggalAkhir || '{{ $t->created_at->format('Y-m-d') }}' <= filterTanggalAkhir) &&
                (!filterPelanggan || '{{ strtolower($t->pelanggan->nama ?? '') }}'.includes(filterPelanggan.toLowerCase()))
            "
        >
            {{-- DROPDOWN BUTTON --}}
            <td class="px-4 py-3 text-center">
    <button
        @click="open = !open"
        class="text-gray-500 hover:text-gray-900 transition-transform"
        :class="open ? 'rotate-90' : ''">
        ▸
    </button>
</td>


            <td class="px-6 py-3 font-medium text-gray-900">
    {{ $t->kode_transaksi }}
</td>

<td class="px-6 py-3">
    {{ $t->created_at->format('d/m/Y H:i') }}
</td>

<td class="px-6 py-3">
    {{ $t->pelanggan->nama ?? '-' }}
</td>

<td class="px-6 py-3 text-right font-semibold">
    Rp {{ number_format($t->total, 0, ',', '.') }}
</td>

<td class="px-6 py-3 text-center">
    <a href="{{ url('/invoice/print/'.$t->id) }}" target="_blank"
       class="text-blue-600 hover:text-blue-900 transition">
        <i class="fas fa-print"></i> Cetak
    </a>
</td>

        </tr>

        {{-- DETAIL PRODUK (AWALNYA TERSEMBUNYI) --}}
        <tr x-show="open" x-transition x-cloak>
    <td colspan="6" class="bg-gray-50 px-8 py-4">
        <p class="font-semibold mb-2 text-gray-700">
            Detail Produk
        </p>

        <ul class="space-y-1 text-sm">
            @foreach($t->details as $d)
                <li class="flex justify-between border-b pb-1">
                    <span>
                        {{ $d->nama_produk }}
                        <span class="text-gray-500">(x{{ $d->qty }})</span>
                    </span>
                    <span class="font-medium">
                        Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                    </span>
                </li>
            @endforeach
        </ul>
    </td>
</tr>


    </tbody>
@empty
    <tr>
        <td colspan="6" class="text-center py-4 text-gray-500">
            Belum ada transaksi offline
        </td>
    </tr>
@endforelse
</tbody>

        </table>
        <div class="mt-4 flex justify-between items-center text-sm text-gray-600">
    <span>
        Menampilkan <span x-text="filteredCount"></span>
        dari <span x-text="totalData"></span> entri
    </span>
</div>


    </div>
</div>


    {{-- 🔹 Form Pilihan Produk dan Keranjang --}}
    <div x-show="page === 'create'" x-transition x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="col-span-3 flex justify-between items-center mb-2">
    <h3 class="text-lg font-semibold text-gray-800">Buat Invoice Offline</h3>
    <button 
        @click="page = 'index'"
        class="text-sm text-gray-600 hover:text-red-600">
        ← Kembali ke Riwayat
    </button>
</div>

        {{-- 🧩 Kolom Kiri: Pilihan Produk --}}
        <div class="col-span-2 bg-white p-6 rounded-lg shadow space-y-4">
            <h3 class="font-semibold text-gray-800 mb-2">Pilih Kategori Produk</h3>

            {{-- 🔸 Tombol Kategori --}}
            <div class="grid grid-cols-4 gap-2 mb-4">
                @foreach($kategoris as $k)
                    <button 
                        @click="pilihKategori({{ $k->id }})" 
                        :class="kategori_id == {{ $k->id }} ? 'bg-[#bb3322] text-white' : 'bg-gray-100 hover:bg-gray-200'"
                        class="py-2 rounded-md text-sm font-semibold transition">
                        {{ $k->nama_kategori }}
                    </button>
                @endforeach
            </div>

            <form @submit.prevent="tambahKeranjang" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    {{-- Warna --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Warna</label>
                        <select x-model="warna_id" @change="getProduk" class="border rounded-md w-full p-2">
                            <option value="">-- Pilih Warna --</option>
                            <template x-for="w in warnas" :key="w.id">
                                <option :value="w.id" x-text="w.nama_warna"></option>
                            </template>
                        </select>
                    </div>

                    {{-- Jenis --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Jenis</label>
                        <select x-model="jenis_id" @change="getProduk" class="border rounded-md w-full p-2">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenis as $j)
                                <option value="{{ $j->id }}">{{ $j->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Varian --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Varian</label>
                        <select x-model="varian_id" @change="getProduk" class="border rounded-md w-full p-2">
                            <option value="">-- Pilih Varian --</option>
                            @foreach($varians as $v)
                                <option value="{{ $v->id }}">{{ $v->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Ukuran --}}
                    <div>
                        <label class="block text-sm font-medium mb-1">Ukuran</label>
                        <select x-model="ukuran_id" @change="getProduk" class="border rounded-md w-full p-2">
                            <option value="">-- Pilih Ukuran --</option>
                            @foreach($ukurans as $u)
                                <option value="{{ $u->id }}">{{ $u->nama_ukuran }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Harga dan Stok --}}
                <div class="flex justify-between items-center mt-2">
                    <p class="text-lg font-semibold text-[#bb3322]">Rp <span x-text="formatRupiah(harga)"></span></p>
                    <p class="text-gray-600 text-sm">Stok: <span x-text="stok"></span></p>
                </div>

                {{-- Qty dan Tombol --}}
                <div class="flex items-center gap-3 mt-2">
                    <label class="text-sm font-medium">Qty:</label>
                    <input type="number" x-model="qty" min="1" class="border rounded-md p-2 w-24 text-center">
                    <button type="submit" class="bg-[#bb3322] text-white px-4 py-2 rounded-md hover:bg-[#a12b1c] transition">
                        Tambah ke Keranjang
                    </button>
                </div>
            </form>
        </div>

        {{-- 🛒 Kolom Kanan: Keranjang --}}
        <div class="bg-white p-6 rounded-lg shadow flex flex-col justify-between">
            <div>
                <h3 class="font-semibold text-gray-800 mb-3">Keranjang</h3>
                <ul class="divide-y divide-gray-200 mb-3 max-h-64 overflow-y-auto">
                    <template x-for="(item, index) in keranjang" :key="index">
                        <li class="py-2 flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-700" 
                                   x-text="`${item.nama_jenis} - ${item.nama_varian} - ${item.nama_warna} - ${item.nama_ukuran}`"></p>
                                <div class="flex items-center gap-2 text-sm mt-1">
                                    {{-- Tombol + / - untuk update qty --}}
                                    <button @click="kurangiQty(index)" class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">-</button>
                                    <span x-text="item.qty"></span>
                                    <button @click="tambahQty(index)" class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">+</button>
                                    <span>x Rp<span x-text="formatRupiah(item.harga)"></span></span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-semibold text-[#bb3322]" 
                                   x-text="`Rp${formatRupiah(item.subtotal)}`"></p>
                                <button @click="hapusItem(index)" 
                                        class="text-red-500 hover:text-red-700 font-bold text-lg">&times;</button>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>

            {{-- Total & Checkout --}}
            <div>
                <div class="border-t border-gray-300 my-3"></div>

                <label class="block text-sm font-medium mb-1">Pelanggan</label>
                <select x-model="pelanggan_id" class="border rounded-md w-full p-2 mb-3">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>

                <div class="flex justify-between items-center mb-2">
                    <span class="text-gray-700 font-semibold">Total</span>
                    <span class="text-[#bb3322] font-bold text-lg">Rp <span x-text="formatRupiah(total)"></span></span>
                </div>

                <label class="block text-sm font-medium mb-1">Metode Pembayaran</label>
                <select x-model="metode" class="border rounded-md w-full p-2 mb-3">
                    <option value="Cash">Cash</option>
                    <option value="BRI">BRI</option>
                    <option value="BCA">BCA</option>
                </select>

                {{-- ✅ Tambahan: Input jumlah bayar & kembalian (khusus Cash) --}}
                <div x-show="metode === 'Cash'" class="space-y-2 mb-3">
                    <label class="block text-sm font-medium">Jumlah Bayar</label>
                    <input type="number" x-model="jumlahBayar" min="0" class="border rounded-md w-full p-2" placeholder="Masukkan jumlah bayar">

                    <label class="block text-sm font-medium">Kembalian</label>
                    <p class="text-lg font-semibold text-green-600">Rp <span x-text="formatRupiah(kembalian)"></span></p>
                </div>

                <button @click="checkout" 
                    class="w-full py-2 rounded-md bg-[#bb3322] text-white font-semibold hover:bg-[#a12b1c] transition">
                    Cetak Struk & Selesaikan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function invoiceHandler() {
    return {

        filterKode: '', 
        filterTanggalAwal: '', 
        filterTanggalAkhir: '',
        filterPelanggan: '', 
        page: 'index', 
        
        totalData: {{ $transaksis->count() }},
        filteredCount: {{ $transaksis->count() }},

        kategori_id: '', warnas: [], warna_id: '', jenis_id: '', varian_id: '', ukuran_id: '',
        harga: 0, stok: 0, qty: 1, keranjang: [],
        pelanggan_id: '', metode: 'Cash', total: 0,
        jumlahBayar: 0, kembalian: 0,

        // 🔹 Fungsi pilih kategori
        pilihKategori(id) {
            this.kategori_id = id;
            this.warnas = [];
            this.warna_id = '';
            fetch(`/invoice/warna/${id}`)
                .then(res => res.json())
                .then(data => this.warnas = data)
                .catch(() => alert('Gagal memuat warna'));
        },

        // 🔹 Ambil produk (harga & stok)
        getProduk() {
            if (!this.warna_id || !this.jenis_id || !this.varian_id || !this.ukuran_id) return;

            fetch(`{{ route('invoice.getProduk') }}`, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    warna_id: this.warna_id,
                    jenis_id: this.jenis_id,
                    varian_id: this.varian_id,
                    ukuran_id: this.ukuran_id
                })
            })
            .then(res => res.json())
            .then(data => {
                this.harga = data.harga ?? 0;
                this.stok = data.jumlah_stok ?? 0;
            })
            .catch(() => alert('Terjadi kesalahan saat mengambil data produk.'));
        },

        // 🔹 Tambah ke keranjang
        tambahKeranjang() {
            if (this.harga == 0 || this.qty <= 0) return alert('Produk belum lengkap dipilih!');
            if (this.qty > this.stok) return alert('Stok tidak mencukupi!');

            const namaWarna = this.warnas.find(w => w.id == this.warna_id)?.nama_warna || '';
            const namaJenis = document.querySelector(`select[x-model='jenis_id'] option[value='${this.jenis_id}']`)?.textContent || '';
            const namaVarian = document.querySelector(`select[x-model='varian_id'] option[value='${this.varian_id}']`)?.textContent || '';
            const namaUkuran = document.querySelector(`select[x-model='ukuran_id'] option[value='${this.ukuran_id}']`)?.textContent || '';

            const subtotal = this.harga * this.qty;

            this.keranjang.push({
                nama_jenis: namaJenis,
                nama_varian: namaVarian,
                nama_warna: namaWarna,
                nama_ukuran: namaUkuran,
                harga: this.harga,
                qty: this.qty,
                subtotal
            });

            this.total += subtotal;
            this.qty = 1;
        },

        //update counter
        get filteredCount() {
    return {{ $transaksis->count() }} - {{ $transaksis->count() }} +
    @json($transaksis).filter(t => {
        const kode = t.kode_transaksi.toLowerCase()
        const pelanggan = (t.pelanggan?.nama || '').toLowerCase()
        const tanggal = t.created_at.slice(0, 10)

        return (!this.filterKode || kode.includes(this.filterKode.toLowerCase())) &&
               (!this.filterTanggalAwal || tanggal >= this.filterTanggalAwal) &&
               (!this.filterTanggalAkhir || tanggal <= this.filterTanggalAkhir) &&
               (!this.filterPelanggan || pelanggan.includes(this.filterPelanggan.toLowerCase()))
    }).length
},


        // 🔹 Update Qty (tambah/kurang)
        tambahQty(index) {
            this.keranjang[index].qty++;
            this.keranjang[index].subtotal = this.keranjang[index].qty * this.keranjang[index].harga;
            this.hitungTotal();
        },
        kurangiQty(index) {
            if (this.keranjang[index].qty > 1) {
                this.keranjang[index].qty--;
                this.keranjang[index].subtotal = this.keranjang[index].qty * this.keranjang[index].harga;
                this.hitungTotal();
            }
        },

        // 🔹 Hapus item
        hapusItem(index) {
            this.total -= this.keranjang[index].subtotal;
            this.keranjang.splice(index, 1);
        },

        // 🔹 Hitung total
        hitungTotal() {
            this.total = this.keranjang.reduce((sum, item) => sum + item.subtotal, 0);
        },

        // 🔹 Hitung otomatis kembalian
        get kembalian() {
            if (this.metode !== 'Cash') return 0;
            const kembalian = this.jumlahBayar - this.total;
            return kembalian > 0 ? kembalian : 0;
        },

        // 🔹 Format Rupiah
        formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID').format(angka || 0);
        },

        // 🔹 Checkout
        // 🔹 Checkout dan Cetak Struk
checkout() {
    if (this.keranjang.length == 0) return alert('Keranjang kosong!');
    
    fetch(`{{ route('invoice.checkout') }}`, {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json', 
            'X-CSRF-TOKEN': '{{ csrf_token() }}' 
        },
        body: JSON.stringify({
            keranjang: this.keranjang,
            pelanggan_id: this.pelanggan_id,
            metode_pembayaran: this.metode,
            jumlah_bayar: this.jumlahBayar
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Transaksi berhasil!');
            
            // 🧾 Buka tab baru untuk cetak struk
            window.open(`/invoice/print/${data.id}`, '_blank');

            // Reset data form
            this.keranjang = [];
            this.total = 0;
            this.harga = 0;
            this.stok = 0;
            this.qty = 1;
            this.jumlahBayar = 0;
            this.pelanggan_id = ''
            this.page = 'index';;
        } else {
            alert(data.message || 'Terjadi kesalahan saat checkout.');
        }
    })
    .catch(() => alert('Gagal memproses transaksi.'));
}

}
}
</script>

@endsection
