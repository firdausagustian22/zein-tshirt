@extends('layouts.admin_layout')

@section('content')
<div x-data="produkHandler()" class="p-6 space-y-6">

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

    {{-- 🔹 Navigasi CRUD Tabs --}}
    <div class="flex space-x-4 border-b border-gray-200 pb-2 mb-4">
        <a href="{{ route('admin.master.produk.index') }}" 
           class="px-4 py-2 rounded-t-md font-semibold {{ request()->is('admin/master/produk*') ? 'text-white' : 'text-gray-700 hover:text-[#bb3322]' }}"
           style="{{ request()->is('admin/master/produk*') ? 'background-color:#bb3322;' : '' }}">
           Data Produk
        </a>
        <a href="{{ route('admin.master.jenis.index') }}" 
           class="px-4 py-2 rounded-t-md font-semibold {{ request()->is('admin/master/jenis*') ? 'text-white' : 'text-gray-700 hover:text-[#bb3322]' }}"
           style="{{ request()->is('admin/master/jenis*') ? 'background-color:#bb3322;' : '' }}">
           CRUD Jenis Produk
        </a>
        <a href="{{ route('admin.master.varian.index') }}" 
           class="px-4 py-2 rounded-t-md font-semibold {{ request()->is('admin/master/varian*') ? 'text-white' : 'text-gray-700 hover:text-[#bb3322]' }}"
           style="{{ request()->is('admin/master/varian*') ? 'background-color:#bb3322;' : '' }}">
           CRUD Varian
        </a>
    </div>

    {{-- 🔹 Tombol Tambah --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-700">Kelola Data Produk</h2>
        <button @click="openModal()" 
            class="flex items-center text-white px-4 py-2 rounded-lg shadow transition"
            style="background-color:#bb3322;" 
            onmouseover="this.style.backgroundColor='#a22b1d'"
            onmouseout="this.style.backgroundColor='#bb3322'">
            <i class="fas fa-plus mr-2"></i> Tambah Data Produk
        </button>
    </div>

    {{-- 🔹 Tabel Produk --}}
    <div class="bg-white p-4 rounded-lg shadow">
        <h3 class="font-semibold text-gray-800 mb-3">Daftar Data Produk</h3>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm text-gray-700">
                <thead style="background-color:#f9e6e4; color:#bb3322;" class="uppercase text-xs">
                    <tr>
                        <th class="px-4 py-2 border">Jenis Produk</th>
                        <th class="px-4 py-2 border">Varian</th>
                        <th class="px-4 py-2 border">Warna</th>
                        <th class="px-4 py-2 border text-center">Jumlah Ukuran</th>
                        <th class="px-4 py-2 border text-center">Detail</th>
                        <th class="px-4 py-2 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $p)
                        @php
                            $warnaDisplay = strtolower($p->warna->nama_warna ?? '') === 'putih' ? 'Putih' :
                                            (strtolower($p->warna->nama_warna ?? '') === 'misty' ? 'Misty' : 'Color');
                        @endphp
                        <tr class="hover:bg-gray-50 text-center">
                            <td class="px-4 py-2 border">{{ $p->jenis->nama ?? '-' }}</td>
                            <td class="px-4 py-2 border">{{ $p->varian->nama ?? '-' }}</td>
                            <td class="px-4 py-2 border">{{ $warnaDisplay }}</td>
                            <td class="px-4 py-2 border">{{ $p->harga->count() }}</td>
                            <td class="px-4 py-2 border">
                                <button @click="lihatDetail({{ $p->id }})"
                                        class="bg-blue-100 text-blue-700 px-3 py-1 rounded-md hover:bg-blue-200">
                                    Detail
                                </button>
                            </td>
                            <td class="px-4 py-2 border space-x-2">
                                <button @click='editProduk(@json($p))' class="text-blue-600 hover:underline">Edit</button>
                                <form action="{{ route('admin.master.produk.destroy', $p->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin menghapus produk ini?')" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-gray-500">Belum ada data produk</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 🔹 Modal Tambah/Edit --}}
    <div x-show="showModal" x-cloak class="fixed inset-0 bg-gray-900 bg-opacity-70 flex justify-center items-center z-50">
        <div class="bg-white p-6 rounded-lg w-full max-w-2xl shadow-lg">
            <h2 class="text-lg font-bold mb-4 text-gray-800" x-text="isEdit ? 'Edit Data Produk' : 'Tambah Data Produk'"></h2>
            
            <form method="POST" :action="isEdit ? `/admin/master/produk/${form.id}` : `{{ route('admin.master.produk.store') }}`">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Jenis Produk</label>
                        <select name="jenis_id" x-model="form.jenis_id" class="w-full border rounded-md px-2 py-1">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenis as $j)
                                <option value="{{ $j->id }}">{{ $j->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Varian</label>
                        <select name="varian_id" x-model="form.varian_id" class="w-full border rounded-md px-2 py-1">
                            <option value="">-- Pilih Varian --</option>
                            @foreach($varian as $v)
                                <option value="{{ $v->id }}">{{ $v->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Warna</label>
                        <select name="warna_id" x-model="form.warna_id" class="w-full border rounded-md px-2 py-1">
                            <option value="">-- Pilih Warna --</option>
                            @foreach($warna as $w)
                                <option value="{{ $w->id }}">{{ $w->nama_warna }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-sm font-medium">Ukuran & Harga</label>
                        <button type="button" @click="tambahHarga()" class="bg-green-600 text-white px-3 py-1 rounded-md text-sm hover:bg-green-700">
                            + Tambah Ukuran
                        </button>
                    </div>
                    <template x-for="(item, i) in form.harga" :key="i">
                        <div class="grid grid-cols-4 gap-2 mb-2">
                            <select :name="`harga[${i}][ukuran_id]`" x-model="item.ukuran_id" class="border rounded-md px-2 py-1">
                                <option value="">Pilih Ukuran</option>
                                @foreach($ukurans as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama_ukuran }}</option>
                                @endforeach
                            </select>
                            <input type="number" :name="`harga[${i}][harga]`" x-model="item.harga" class="border rounded-md px-2 py-1" placeholder="Harga">
                            <input type="text" :name="`harga[${i}][panjang]`" x-model="item.panjang" class="border rounded-md px-2 py-1" placeholder="Panjang (cm)">
                            <input type="text" :name="`harga[${i}][lebar]`" x-model="item.lebar" class="border rounded-md px-2 py-1" placeholder="Lebar (cm)">
                        </div>
                    </template>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" @click="showModal = false" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#bb3322] text-white rounded-md hover:bg-[#a22b1d]">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 🔹 Modal Detail --}}
    <div x-show="showDetail" x-cloak class="fixed inset-0 bg-gray-900 bg-opacity-70 flex justify-center items-center z-50">
        <div class="bg-white p-6 rounded-lg w-full max-w-3xl shadow-lg">
            <h2 class="text-lg font-bold mb-4 text-gray-800">Detail Ukuran & Harga</h2>
            <template x-if="detailData.length > 0">
                <table class="w-full border text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 border">Ukuran</th>
                            <th class="px-3 py-2 border">Harga (Rp)</th>
                            <th class="px-3 py-2 border">Panjang</th>
                            <th class="px-3 py-2 border">Lebar</th>
                            <th class="px-3 py-2 border">Warna</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, i) in detailData" :key="i">
                            <tr>
                                <td class="px-3 py-2 border" x-text="item.ukuran"></td>
                                <td class="px-3 py-2 border" x-text="item.harga"></td>
                                <td class="px-3 py-2 border" x-text="item.panjang"></td>
                                <td class="px-3 py-2 border" x-text="item.lebar"></td>
                                <td class="px-3 py-2 border" x-text="normalizeWarna(item.warna)"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </template>
            <p x-show="detailData.length === 0" class="text-gray-600">Tidak ada data ukuran.</p>
            <button @click="showDetail = false" class="mt-4 px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">Tutup</button>
        </div>
    </div>
</div>

{{-- ✅ SCRIPT NYATA --}}
<script>
function produkHandler() {
    return {
        showModal: false,
        showDetail: false,
        isEdit: false,
        detailData: [],
        form: { id: null, jenis_id: '', varian_id: '', warna_id: '', harga: [] },

        openModal() {
            this.resetForm();
            this.isEdit = false;
            this.showModal = true;
        },

        editProduk(data) {
            this.form = {
                id: data.id,
                jenis_id: data.jenis_id,
                varian_id: data.varian_id,
                warna_id: data.warna_id,
                harga: data.harga?.map(h => ({
                    ukuran_id: h.ukuran_id,
                    harga: h.harga,
                    panjang: h.panjang,
                    lebar: h.lebar
                })) ?? []
            };
            this.isEdit = true;
            this.showModal = true;
        },

        tambahHarga() {
            this.form.harga.push({ ukuran_id: '', harga: '', panjang: '', lebar: '' });
        },

        resetForm() {
            this.form = { id: null, jenis_id: '', varian_id: '', warna_id: '', harga: [] };
        },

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
                        panjang: h.panjang ? `${h.panjang} cm` : '-',
                        lebar: h.lebar ? `${h.lebar} cm` : '-',
                        warna: warnaDisplay
                    }));
                    this.showDetail = true;
                })
                .catch(() => alert('❌ Gagal memuat detail produk.'));
        }
    }
}
</script>

<style>[x-cloak]{display:none}</style>
@endsection
