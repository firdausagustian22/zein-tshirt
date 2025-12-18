@extends('layouts.admin_layout')

@section('content')
<div 
    x-data="{ 
        tab: 'stok',
        openAdd: false,
        search: '',
        filterJenis: '',
        filterWarna: '',
        openEditJenis: false,
        openEditStok: false,
        openAddStok: false,
        openPotong: false,

        potongData: {
            id: null,
            kode: null,
            sisa: null,
        },

        editJenis: { 
    id: null,
    nama: '',
    prefix: ''
},

editStok: { 
    id: null,
    jenis_kain_id: '',
    warna_id: '',
    tgl_beli: '',
    jumlah_beli: '',
    keterangan: ''
},
    }"
    class="p-6"
>

    {{-- 🔔 NOTIFIKASI --}}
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

    
    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Kain</h1>
    </div>

    
    <!-- TAB MENU -->
    <div class="flex border-b mb-6">
        <button 
            @click="tab = 'stok'"
            :class="tab === 'stok' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'"
            class="px-4 py-2 font-semibold"
        >
            Data Stok Kain
        </button>

        <button 
            @click="tab = 'jenis'"
            :class="tab === 'jenis' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-gray-500'"
            class="px-4 py-2 font-semibold"
        >
            Jenis Kain
        </button>
    </div>


    <!-- =======================================================
         TAB 1: DATA STOK KAIN
    ======================================================== -->
    <div x-show="tab === 'stok'" class="mt-4">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Daftar Stok Kain</h2>

            <button 
                @click="openAddStok = true"
                class="bg-[#bb3322] text-white px-4 py-2 rounded shadow"
            >
                + Tambah Pembelian
            </button>
        </div>

        <!-- ================= FILTER BAR ================= -->
<form method="GET" class="mb-6">

    <!-- Pencarian umum -->
    <label class="block font-semibold mb-1">Pencarian Umum</label>
    <input 
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Cari Kode Kain, Keterangan, dll..."
        class="w-full border rounded-lg p-2 mb-4"
    >

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        
        <!-- Filter Jenis Kain -->
        <div>
            <label class="block font-semibold mb-1">Filter Jenis Kain</label>
            <select name="jenis_kain_id" class="w-full border rounded-lg p-2">
                <option value="">Semua Jenis Kain</option>
                @foreach($jenisKain as $j)
                    <option value="{{ $j->id }}" 
                        {{ request('jenis_kain_id') == $j->id ? 'selected' : '' }}>
                        {{ $j->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Filter Warna -->
        <div>
            <label class="block font-semibold mb-1">Filter Warna</label>
            <select name="warna_id" class="w-full border rounded-lg p-2">
                <option value="">Semua Warna</option>
                @foreach($warna as $w)
                    <option value="{{ $w->id }}" 
                        {{ request('warna_id') == $w->id ? 'selected' : '' }}>
                        {{ $w->nama }} ({{ $w->kode_hex }})
                    </option>
                @endforeach
            </select>
        </div>

    </div>

    <div class="flex justify-end mt-4 space-x-2">
        <a href="{{ route('admin.master.stok-kain.index') }}"
           class="px-4 py-2 bg-gray-300 rounded">
           Reset
        </a>

        <button class="px-4 py-2 bg-[#bb3322] text-white rounded"
        >
            Terapkan Filter
        </button>
    </div>

</form>
<!-- ================================================= -->



        <table class="w-full border-collapse">
    <thead>
        <tr class="bg-gray-50 border-b">
            <th class="p-3 text-[11px] font-semibold text-gray-500 tracking-wide text-center">KODE KAIN</th>
            <th class="p-3 text-[11px] font-semibold text-gray-500 tracking-wide text-center">KAIN / WARNA</th>
            <th class="p-3 text-[11px] font-semibold text-gray-500 tracking-wide text-center">TGL BELI</th>
            <th class="p-3 text-[11px] font-semibold text-gray-500 tracking-wide text-center">JML BELI (KG)</th>
            <th class="p-3 text-[11px] font-semibold text-gray-500 tracking-wide text-center">TOTAL POTONG (KG)</th>
            <th class="p-3 text-[11px] font-semibold text-gray-500 tracking-wide text-center">TGL POTONG TERAKHIR</th>
            <th class="p-3 text-[11px] font-semibold text-gray-500 tracking-wide text-center">TOTAL BAJU JADI (PCS)</th>
            <th class="p-3 text-[11px] font-semibold text-red-500 tracking-wide text-center">SISA KAIN (KG)</th>
            <th class="p-3 text-[11px] font-semibold text-gray-500 tracking-wide text-center">KETERANGAN</th>
            <th class="p-3 text-[11px] font-semibold text-gray-500 tracking-wide text-center">AKSI</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($stokKains as $item)
        <tr class="border-b hover:bg-gray-50">

            <!-- KODE -->
            <td class="p-3 font-semibold text-gray-700 text-sm">
                {{ $item->kode_kain }}
            </td>

            <!-- KAIN / WARNA -->
            <td class="p-3 text-sm">
                <div class="text-gray-800 font-semibold">{{ $item->jenisKain->nama }}</div>
                <div class="text-gray-500 text-xs">{{ $item->warna->nama_warna }}</div>
            </td>

            <!-- TGL BELI -->
            <td class="p-3 text-sm text-gray-700">
                {{ $item->tgl_beli }}
            </td>

            <!-- JML BELI -->
            <td class="p-3 text-sm text-gray-700">
                {{ number_format($item->jumlah_beli, 2) }}
            </td>

            <!-- TOTAL POTONG -->
            <td class="p-3 text-sm text-gray-700">
                {{ number_format($item->total_potong ?? 0, 2) }}
            </td>

             <!-- TGL POTONG -->
            <td class="p-3 text-sm text-gray-700">
                {{ $item->tgl_potong_terakhir ?? '-' }}
            </td>

            <!-- TOTAL BAJU -->
            <td class="p-3 text-sm text-gray-700">
                {{ $item->total_baju_jadi ?? 0 }}
            </td>

            <!-- SISA -->
            <td class="p-3 text-sm font-bold text-green-600">
                {{ number_format($item->sisa_kain, 2) }}
            </td>

            <!-- KETERANGAN -->
            <td class="p-3 text-sm text-gray-700">
                {{ $item->keterangan ?? '-' }}
            </td>

            <td class="p-3 space-y-1">

    {{-- CATAT PEMOTONGAN --}}
    <button 
    @click="
        openPotong = true;
        potongData = {
            id: '{{ $item->id }}',
            kode: '{{ $item->kode_kain }}',
            sisa: '{{ number_format($item->sisa_kain, 2) }}'
        }
    "class="px-3 py-1 bg-green-100 text-green-600 rounded text-xs font-semibold border border-green-300 w-full text-center">
    Catat Pemotongan
</button>


    {{-- EDIT PEMBELIAN (BUKA MODAL PAKAI ALPINE) --}}
    <button 
    @click="
        openEditStok = true;
        editStok = {
    id: '{{ $item->id }}',
    jenis_kain_id: '{{ $item->jenis_kain_id }}',
    warna_id: '{{ $item->warna_id }}',
    tgl_beli: '{{ $item->tgl_beli }}',
    jumlah_beli: '{{ $item->jumlah_beli }}',
    keterangan: '{{ $item->keterangan }}'
}

    "class="px-3 py-1 bg-blue-100 text-blue-600 rounded text-xs font-semibold border border-blue-300 w-full text-center">
    Edit Pembelian
</button>


    {{-- CETAK LABEL --}}
    <a href="{{ route('admin.master.stok-kain.cetak', $item->id) }}" 
       target="_blank"
       class="px-3 py-1 bg-purple-100 text-purple-600 rounded text-xs font-semibold border border-purple-300 block text-center">
        Cetak Label
    </a>

    {{-- HAPUS --}}
    <form 
        action="{{ route('admin.master.stok-kain.destroy', $item->id) }}"
        method="POST"
        onsubmit="return confirm('Yakin ingin menghapus data ini?')"
    >
        @csrf
        @method('DELETE')
        <button class="px-3 py-1 bg-red-100 text-red-600 border border-red-300 rounded text-xs font-semibold w-full">
            Hapus
        </button>
    </form>

    <!-- HISTORY PEMOTONGAN -->
<div x-data="{ openHist: false }" class="relative">
    <button 
        @click="openHist = !openHist"
        class="px-3 py-1 bg-gray-100 text-gray-700 rounded text-xs font-semibold border border-gray-300 w-full text-left flex justify-between items-center"
    >
        <span>History Pemotongan</span>
        <span x-text="openHist ? '▲' : '▼'"></span>
    </button>

    <div 
        x-show="openHist"
        x-transition
        @click.outside="openHist = false"
        class="absolute left-0 mt-1 w-64 bg-white border shadow-lg rounded-lg z-50 p-3 text-xs"
    >
        @forelse ($item->histories as $h)
            <div class="border-b pb-2 mb-2">
                <div class="font-semibold text-gray-800">{{ $h->tgl_potong }}</div>
                <div class="text-gray-600">Potong: {{ number_format($h->jumlah_potong, 2) }} Kg</div>
                <div class="text-gray-600">Totak Baju: {{ $h->jumlah_baju }} pcs</div>
            </div>
        @empty
            <p class="text-gray-400 text-center py-2">Belum ada history</p>
        @endforelse
    </div>
</div>


</td>


        </tr>
        @empty

        <tr>
            <td colspan="10" class="p-4 text-center text-gray-500">
                Tidak ada data stok kain
            </td>
        </tr>

        @endforelse
    </tbody>
</table>


    </div>



    <!-- =======================================================
         TAB 2: CRUD JENIS KAIN
    ======================================================== -->
    <div x-show="tab === 'jenis'" class="mt-4">

        <div class="flex justify-between mb-4">
            <h2 class="text-xl font-bold">Daftar Jenis Kain</h2>

            <button 
                @click="openAdd = true"
                class="bg-[#bb3322] text-white px-4 py-2 rounded"
            >
                + Tambah Jenis
            </button>
        </div>

        <table class="w-full border text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">No</th>
                    <th class="p-2 border">Jenis Kain</th>
                    <th class="p-2 border">Prefix</th>
                    <th class="p-2 border w-40">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($jenisKain as $i => $row)
                <tr>
                    <td class="p-2 border">{{ $i + 1 }}</td>
                    <td class="p-2 border">{{ $row->nama }}</td>
                    <td class="p-2 border">{{ $row->prefix }}</td>
                    <td class="p-2 border">
                        <button 
                            @click="openEditJenis = true; 
                            editJenis = { 
    id: '{{ $row->id }}', 
    nama: '{{ $row->nama }}', 
    prefix: '{{ $row->prefix }}' 
}

                            "class="px-3 py-1 bg-yellow-500 text-white rounded"
                        >
                            Edit
                        </button>

                        <form 
                            action="{{ route('admin.master.jenis-kain.destroy', $row->id) }}"
                            method="POST"
                            class="inline"
                        >
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-[#bb3322] text-white rounded"
                                onclick="return confirm('Yakin hapus jenis kain?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="4" class="p-2 border text-center text-gray-500">
                        Tidak ada data jenis kain
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>



    <!-- ======================= MODAL ADD JENIS ======================= -->
    <div 
        x-show="openAdd"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center"
    >
        <div class="bg-white p-6 rounded w-1/3">
            <h3 class="text-lg font-bold mb-4">Tambah Jenis Kain</h3>

            <form action="{{ route('admin.master.jenis-kain.store') }}" method="POST">
                @csrf

                <label class="block mb-2">Nama Jenis</label>
                <input 
                    type="text" 
                    name="nama" 
                    class="w-full border p-2 rounded mb-3"
                    placeholder="Misal: Kaos Polos 30s"
                >

                <label class="block mb-2">Prefix</label>
                <input 
                    type="text" 
                    name="prefix" 
                    class="w-full border p-2 rounded mb-3"
                    placeholder="Misal: KS30"
                >

                <div class="flex justify-end">
                    <button 
                        type="button" 
                        @click="openAdd = false"
                        class="px-4 py-2 bg-gray-300 mr-2 rounded"
                    >
                        Batal
                    </button>

                    <button class="px-4 py-2 bg-blue-600 text-white rounded">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>



    <!-- ======================= MODAL EDIT JENIS ======================= -->
    <div 
        x-show="openEditJenis"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center"
    >
        <div class="bg-white p-6 rounded w-1/3">
            <h3 class="text-lg font-bold mb-4">Edit Jenis Kain</h3>

            <form :action="'/admin/master/jenis-kain/' + editJenis.id" method="POST">
                @csrf
                @method('PUT')

                <label class="block mb-2">Nama Jenis</label>
                <input 
                    type="text" 
                    name="nama" 
                    class="w-full border p-2 rounded mb-3"
                    x-model="editJenis.nama"
                >

                <label class="block mb-2">Prefix</label>
                <input 
                    type="text" 
                    name="prefix" 
                    class="w-full border p-2 rounded mb-3"
                    x-model="editJenis.prefix"
                >

                <div class="flex justify-end">
                    <button 
                        type="button" 
                        @click="openEditJenis = false"
                        class="px-4 py-2 bg-gray-300 mr-2 rounded"
                    >
                        Batal
                    </button>

                    <button class="px-4 py-2 bg-yellow-600 text-white rounded">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>



    <!-- ======================= MODAL ADD PEMBELIAN KAIN ======================= -->
    <div 
        x-show="openAddStok"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
    >
        <div class="bg-white p-6 rounded-xl w-full max-w-md shadow-lg">

            <h2 class="text-xl font-bold text-red-600 mb-6">
                Tambah Pembelian Kain
            </h2>

            <form action="{{ route('admin.master.stok-kain.store') }}" method="POST">
                @csrf

                <!-- Jenis Kain -->
                <label class="block font-semibold mb-1">Jenis Kain <span class="text-red-500">*</span></label>
                <select 
                    name="jenis_kain_id"
                    class="w-full border rounded-lg p-2 mb-4"
                    required
                >
                    <option value="">Pilih jenis kain...</option>
                    @foreach ($jenisKain as $jk)
                        <option value="{{ $jk->id }}">{{ $jk->nama }}</option>
                    @endforeach
                </select>

                <!-- Warna -->
                <label class="block font-semibold mb-1">Warna Kain <span class="text-red-500">*</span></label>
                <select 
                    name="warna_id"
                    class="w-full border rounded-lg p-2 mb-4"
                    required
                >
                    <option value="">Pilih warna...</option>
                    @foreach ($warna as $w)
                        <option value="{{ $w->id }}">{{ $w->nama_warna }}</option>
                    @endforeach
                </select>

                <!-- Tanggal Beli -->
                <label class="block font-semibold mb-1">Tanggal Beli <span class="text-red-500">*</span></label>
                <input 
                    type="date"
                    name="tgl_beli"
                    class="w-full border rounded-lg p-2 mb-4"
                    required
                >

                <!-- Jumlah Beli -->
                <label class="block font-semibold mb-1">Jumlah Dibeli (Kg) <span class="text-red-500">*</span></label>
                <input 
                    type="number" 
                    step="0.01"
                    name="jumlah_beli"
                    placeholder="Contoh: 100.5"
                    class="w-full border rounded-lg p-2 mb-4"
                    required
                >

                <!-- Keterangan -->
                <label class="block font-semibold mb-1">Keterangan (Opsional)</label>
                <textarea 
                    name="keterangan"
                    rows="3"
                    class="w-full border rounded-lg p-2 mb-6"
                ></textarea>

                <!-- Buttons -->
                <div class="flex justify-between">
                    <button 
                        type="button"
                        @click="openAddStok = false"
                        class="px-5 py-2 rounded-lg border bg-gray-100"
                    >
                        Batal
                    </button>

                    <button 
                        class="px-6 py-2 rounded-lg bg-red-600 text-white"
                    >
                        Simpan Pembelian
                    </button>
                </div>

            </form>
        </div>
    </div>
<!-- ======================= MODAL CATAT PEMOTONGAN ======================= -->
    <div 
    x-show="openPotong"
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
>
    <div class="bg-white p-6 rounded-xl w-full max-w-md shadow-lg">

        <h2 class="text-xl font-bold text-green-700 mb-2">
            Catat Pemotongan Kain
        </h2>

        <!-- Info kode kain -->
        <p class="text-sm text-gray-600 mb-4">
            <span class="font-semibold">Kode Kain:</span> <span x-text="potongData.kode"></span> |
            <span class="font-semibold">Sisa Saat Ini:</span> <span x-text="potongData.sisa"></span> Kg
        </p>

        <form :action="'/admin/master/stok-kain/' + potongData.id + '/potong'" method="POST">

    @csrf


            <!-- Tanggal Potong -->
            <label class="block font-semibold mb-1">Tanggal Potong <span class="text-red-500">*</span></label>
            <input 
                type="date" 
                name="tgl_potong"
                value="{{ date('Y-m-d') }}"
                class="w-full border rounded-lg p-2 mb-4"
                required
            >

            <!-- Jumlah Dipotong -->
            <label class="block font-semibold mb-1">Jumlah Kain Dipotong (Kg) <span class="text-red-500">*</span></label>
            <input 
                type="number"
                step="0.01"
                name="jumlah_potong"
                placeholder="Berapa Kg kain yang dipotong?"
                class="w-full border rounded-lg p-2 mb-4"
                required
            >

            <!-- Jumlah Baju -->
            <label class="block font-semibold mb-1">Jumlah Baju Jadi (Pcs) <span class="text-red-500">*</span></label>
            <input 
                type="number"
                name="jumlah_baju"
                placeholder="Berapa Pcs baju yang dihasilkan?"
                class="w-full border rounded-lg p-2 mb-6"
                required
            >

            <div class="flex justify-between">
                <button 
                    type="button"
                    @click="openPotong = false"
                    class="px-5 py-2 rounded-lg border bg-gray-100"
                >
                    Batal
                </button>

                <button 
                    class="px-6 py-2 rounded-lg bg-green-600 text-white"
                >
                    Catat Potongan
                </button>
            </div>
        </form>

    </div>
</div>

<!-- Modal Edit Pembelian -->
<!-- Modal Edit Pembelian -->
<div 
    x-show="openEditStok"
    x-cloak
    class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4"
>
    <div 
        @click.outside="openEditStok = false"
        class="bg-white rounded-xl shadow-lg w-full max-w-lg p-6 relative"
    >
        <!-- Title -->
        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            Edit Pembelian Kain
        </h2>

        <!-- Form -->
        <form :action="'/admin/master/stok-kain/' + editStok.id" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                
                <!-- Jenis Kain -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Jenis Kain *
                    </label>
                    <select 
                        name="jenis_kain_id"
                        x-model="editStok.jenis_kain_id"
                        class="w-full border rounded-lg px-3 py-2"
                        required
                    >
                        <option value="">Pilih jenis kain...</option>
                        @foreach($jenisKain as $jk)
                            <option value="{{ $jk->id }}">{{ $jk->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Warna Kain -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Warna Kain *
                    </label>
                    <select 
                        name="warna_id"
                        x-model="editStok.warna_id"
                        class="w-full border rounded-lg px-3 py-2"
                        required
                    >
                        <option value="">Pilih warna...</option>
                        @foreach($warna as $w)
                            <option value="{{ $w->id }}">{{ $w->nama_warna }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal Beli -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Beli *
                    </label>
                    <input 
                        type="date"
                        name="tgl_beli"
                        x-model="editStok.tgl_beli"
                        class="w-full border rounded-lg px-3 py-2"
                        required
                    >
                </div>

                <!-- Jumlah Dibeli -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Jumlah Dibeli (Kg) *
                    </label>
                    <input 
                        type="number"
                        step="0.01"
                        name="jumlah_beli"
                        x-model="editStok.jumlah_beli"
                        class="w-full border rounded-lg px-3 py-2"
                        required
                    >
                </div>

                <!-- Keterangan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Keterangan (Opsional)
                    </label>
                    <textarea
                        name="keterangan"
                        x-model="editStok.keterangan"
                        class="w-full border rounded-lg px-3 py-2"
                        rows="3"
                        placeholder="Opsional"
                    ></textarea>
                </div>

            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-2 pt-6">
                <button 
                    type="button"
                    @click="openEditStok = false"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                >
                    Update Pembelian
                </button>
            </div>
        </form>
    </div>
</div>




</div>
@endsection
