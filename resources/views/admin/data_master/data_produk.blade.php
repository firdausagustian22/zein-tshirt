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

        <a href="{{ route('admin.master.jasa.index') }}" 
           class="px-4 py-2 rounded font-semibold {{ request()->is('admin/master/jasa*') ? 'bg-[#bb3322] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
           Data Jasa
        </a>
    </div>

    {{-- 🔹 Tombol Tambah --}}
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-700">Kelola Data Produk</h2>
        
        <a href="{{ route('admin.master.produk.create') }}" 
           class="flex items-center text-white px-4 py-2 rounded-lg shadow transition"
           style="background-color:#bb3322;" 
           onmouseover="this.style.backgroundColor='#a22b1d'"
           onmouseout="this.style.backgroundColor='#bb3322'">
            <i class="fas fa-plus mr-2"></i> Tambah Data Produk
        </a>
    </div>

    {{-- 🔹 Tabel Produk --}}
    <div class="bg-white p-4 rounded-lg shadow">
        <h3 class="font-semibold text-gray-800 mb-3">Daftar Data Produk</h3>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm text-gray-700">
                <thead style="background-color:#f9e6e4; color:#bb3322;" class="uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 border text-center">Foto</th>
                        <th class="px-4 py-3 border text-left">Jenis Produk</th>
                        <th class="px-4 py-3 border text-left">Kategori</th>
                        <th class="px-4 py-3 border text-left">Deskripsi Singkat</th>
                        <th class="px-4 py-3 border text-center">Detail</th>
                        <th class="px-4 py-3 border text-center">Tampil di Web</th>
                        <th class="px-4 py-3 border text-center">Status</th>
                        <th class="px-4 py-3 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($produks as $p)
                        @php
    $namaWarna = strtolower($p->warna->nama_warna ?? '');

    $warnaDisplay =
        $namaWarna === 'none'  ? '-' :
        ($namaWarna === 'putih' ? 'Putih' :
        ($namaWarna === 'misty' ? 'Misty' : 'Color'));
@endphp


                        <tr class="hover:bg-gray-50 text-center">
                            {{-- FOTO (Preview) --}}
                            <td class="px-4 py-2 border">
                                @if($p->image && Storage::exists('public/' . $p->image))
                                    <img src="{{ asset('storage/' . $p->image) }}" class="h-12 w-12 object-cover rounded mx-auto border" alt="Produk">
                                @elseif($p->image)
                                    <img src="{{ asset('storage/' . $p->image) }}" class="h-12 w-12 object-cover rounded mx-auto border" alt="Produk" onerror="this.onerror=null;this.src='';this.parentElement.innerHTML='<div class=\'text-xs text-red-500\'>Img Error</div>';">
                                @else
                                    <div class="h-12 w-12 bg-gray-200 rounded mx-auto flex items-center justify-center text-xs text-gray-500">No img</div>
                                @endif
                            </td>

                            {{-- JENIS PRODUK --}}
                            <td class="px-4 py-2 border text-left font-semibold">{{ $p->jenis->nama ?? '-' }}</td>

                            {{-- KATEGORI --}}
                            <td class="px-4 py-2 border text-left">
                                <div class="font-bold text-gray-800">{{ $p->varian->nama ?? '-' }}</div>
                                <div class="text-xs text-gray-500 mt-1">{{ $warnaDisplay }}</div>
                            </td>

                            {{-- DESKRIPSI SINGKAT --}}
                            <td class="px-4 py-2 border text-left text-xs text-gray-600 max-w-xs truncate">
                                {{ $p->description ?? '-' }}
                            </td>

                            {{-- TOMBOL DETAIL --}}
                            <td class="px-4 py-2 border">
                                <button @click="lihatDetail({{ $p->id }})"
                                        class="bg-blue-100 text-blue-700 px-3 py-1 rounded-md hover:bg-blue-200 text-xs font-bold transition">
                                    <i class="fas fa-eye mr-1"></i> Detail
                                </button>
                            </td>

                            {{-- TAMPIL DI WEB --}}
                            <td class="px-4 py-2 border">
                                @if($p->is_active)
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[10px] font-bold uppercase">TAMPIL</span>
                                @else
                                    <span class="bg-gray-100 text-gray-500 px-2 py-1 rounded text-[10px] font-bold uppercase">SEMBUNYI</span>
                                @endif
                            </td>

                            {{-- STATUS (Aktif / Tidak Aktif) --}}
                            <td class="px-4 py-2 border">
                                @if($p->is_active)
                                    <span class="text-green-600 font-bold text-xs"><i class="fas fa-check-circle mr-1"></i> Aktif</span>
                                @else
                                    <span class="text-red-600 font-bold text-xs"><i class="fas fa-times-circle mr-1"></i> Tidak Aktif</span>
                                @endif
                            </td>

                            {{-- AKSI (Duplikat, Edit, Power) --}}
                            <td class="px-4 py-2 border">
                                <div class="flex justify-center items-center gap-3">
                                    {{-- 1. Duplikat --}}
                                    <form action="{{ route('admin.master.produk.duplicate', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Duplikat produk ini?')">
                                        @csrf
                                        <button type="submit" class="text-gray-500 hover:text-gray-700 transition" title="Duplikat">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </form>

                                    {{-- 2. Edit --}}
                                    <a href="{{ route('admin.master.produk.edit', $p->id) }}" class="text-blue-600 hover:text-blue-800 transition" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    {{-- 3. Toggle Status (Power Button) --}}
                                    <form action="{{ route('admin.master.produk.toggle', $p->id) }}" method="POST" class="inline">
                                        @csrf 
                                        <button type="submit" class="{{ $p->is_active ? 'text-red-500 hover:text-red-700' : 'text-green-500 hover:text-green-700' }} transition" 
                                                title="{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="fas fa-power-off"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-6 text-gray-500 italic">Belum ada data produk. Silakan tambah baru.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 🔹 MODAL DETAIL (READONLY) --}}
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
                            <th class="px-3 py-2 border text-right">Harga</th>
                            <th class="px-3 py-2 border text-center">P x L</th>
                            <th class="px-3 py-2 border text-center">LD</th>
                            <th class="px-3 py-2 border text-center">Warna</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, i) in detailData" :key="i">
                            <tr>
                                <td class="px-3 py-2 border font-bold" x-text="item.ukuran"></td>
                                <td class="px-3 py-2 border text-right text-primary" x-text="item.harga"></td>
                                <td class="px-3 py-2 border text-center text-gray-500" x-text="item.dimensi"></td>
                                <td class="px-3 py-2 border text-center text-gray-500" x-text="item.ld"></td>
                                <td class="px-3 py-2 border text-center text-gray-500" x-text="item.warna"></td>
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

</div>

{{-- SCRIPT ALPINE JS --}}
<script>
function produkHandler() {
    return {
        showDetail: false,
        detailData: [],

        normalizeWarna(nama) {
    if (!nama) return '-';
    const n = nama.toLowerCase().trim();
    if (n === 'none') return '-';
    if (n === 'putih') return 'Putih';
    if (n === 'misty') return 'Misty';
    return 'Color';
},


        lihatDetail(id) {
            this.detailData = [];
            // Menambahkan loading state sederhana jika perlu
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
                .catch(() => alert('❌ Gagal memuat detail produk.'));
        }
    }
}
</script>

<style>[x-cloak]{display:none}</style>
@endsection