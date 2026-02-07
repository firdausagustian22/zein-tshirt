@extends('layouts.admin_layout')

@section('content')
<div x-data="stokHandler()" class="p-6 space-y-6">

    {{-- ✅ Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
            <strong>Gagal!</strong> {{ session('error') }}
        </div>
    @endif

    {{-- 🔹 Header dan Tombol Tambah --}}
    <div class="flex justify-between items-center p-4 bg-white rounded-lg shadow">
        <h2 class="text-xl font-semibold text-gray-800">Kelola Data Stok Baju</h2>
        <button @click="openModal()" 
            class="bg-[#bb3322] text-white py-2 px-4 rounded-md hover:bg-[#a12b1c] transition flex items-center">
            <i class="fas fa-plus mr-2"></i> Tambah Data Stok
        </button>
    </div>

    {{-- 🔹 Tabel Data Stok --}}
    <div class="bg-white p-4 rounded-lg shadow">
        <h3 class="font-semibold text-gray-800 mb-3">Daftar Data Stok</h3>
        <form method="GET" class="mb-4 grid grid-cols-2 md:grid-cols-4 gap-3">
    {{-- Filter Jenis --}}
    <select name="jenis_id" class="border rounded-md p-2">
        <option value="">Semua Jenis</option>
        @foreach($jenis as $j)
            <option value="{{ $j->id }}" {{ request('jenis_id') == $j->id ? 'selected' : '' }}>
                {{ $j->nama }}
            </option>
        @endforeach
    </select>

    {{-- Filter Varian --}}
    <select name="varian_id" class="border rounded-md p-2">
        <option value="">Semua Varian</option>
        @foreach($varian as $v)
            <option value="{{ $v->id }}" {{ request('varian_id') == $v->id ? 'selected' : '' }}>
                {{ $v->nama }}
            </option>
        @endforeach
    </select>

    {{-- Filter Warna --}}
    <select name="warna_id" class="border rounded-md p-2">
        <option value="">Semua Warna</option>
        @foreach($warna as $w)
            <option value="{{ $w->id }}" {{ request('warna_id') == $w->id ? 'selected' : '' }}>
                {{ $w->nama_warna }}
            </option>
        @endforeach
    </select>

    {{-- Filter Ukuran --}}
    <select name="ukuran_id" class="border rounded-md p-2">
        <option value="">Semua Ukuran</option>
        @foreach($ukurans as $u)
            <option value="{{ $u->id }}" {{ request('ukuran_id') == $u->id ? 'selected' : '' }}>
                {{ $u->nama_ukuran }}
            </option>
        @endforeach
    </select>

    <div class="col-span-2 md:col-span-4 flex gap-2">
        <button type="submit" class="px-4 py-2 bg-[#bb3322] text-white rounded-md">
            Filter
        </button>
        <a href="{{ route('admin.master.stok.index') }}"
           class="px-4 py-2 bg-gray-400 text-white rounded-md">
            Reset
        </a>
    </div>
</form>



        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-sm text-gray-700">
                <thead style="background-color:#f9e6e4; color:#bb3322;" class="uppercase text-xs">
                    <tr>
                        <th class="px-4 py-2 border">Kode Produk</th>
                        <th class="px-4 py-2 border">Jenis</th>
                        <th class="px-4 py-2 border">Varian</th>
                        <th class="px-4 py-2 border">Warna</th>
                        <th class="px-4 py-2 border">Ukuran</th>
                        <th class="px-4 py-2 border text-center">Jumlah</th>
                        <th class="px-4 py-2 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stoks as $s)
                        <tr class="hover:bg-gray-50 text-center">
                            <td class="px-4 py-2 border">{{ $s->kode_produk }}</td>
                            <td class="px-4 py-2 border">{{ $s->jenis->nama ?? '-' }}</td>
                            <td class="px-4 py-2 border">{{ $s->varian->nama ?? '-' }}</td>
                            <td class="px-4 py-2 border">{{ $s->warna->nama_warna ?? '-' }}</td>
                            <td class="px-4 py-2 border">{{ $s->ukuran->nama_ukuran ?? '-' }}</td>
                            <td class="px-4 py-2 border font-semibold {{ $s->jumlah_stok <= 10 ? 'text-red-600' : 'text-[#bb3322]' }}">
                                {{ $s->jumlah_stok }}
                            </td>
                            <td class="px-4 py-2 border space-x-2">
                                <button @click="editStok({{ $s->toJson() }})" class="text-blue-600 hover:underline">Edit</button>
                                <form action="{{ route('admin.master.stok.destroy', $s->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin menghapus stok ini?')" class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-gray-500">Belum ada data stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ✅ Modal Tambah/Edit Stok --}}
    <div x-show="showModal" class="fixed inset-0 bg-gray-900 bg-opacity-70 flex justify-center items-center z-50" x-cloak>
        <div class="bg-white p-6 rounded-lg w-full max-w-3xl shadow-lg relative">
            <h2 class="text-lg font-bold mb-4 text-gray-800" 
                x-text="isEdit ? 'Edit Data Stok' : 'Tambah Data Stok'"></h2>

            <form :action="isEdit ? `/admin/master/stok/${form.id}` : '{{ route('admin.master.stok.store') }}'" method="POST">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    {{-- 🔸 Jenis --}}
                    <div>
                        <label class="block text-sm mb-1">Jenis</label>
                        <select name="jenis_id" x-model="form.jenis_id" class="border rounded-md p-2 w-full">
                            <option value="">-- Pilih Jenis --</option>
                            @foreach($jenis as $j)
                                <option value="{{ $j->id }}">{{ $j->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 🔸 Varian --}}
                    <div>
                        <label class="block text-sm mb-1">Varian</label>
                        <select name="varian_id" x-model="form.varian_id" class="border rounded-md p-2 w-full">
                            <option value="">-- Pilih Varian --</option>
                            @foreach($varian as $v)
                                <option value="{{ $v->id }}">{{ $v->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 🔸 Warna --}}
                    <div>
                        <label class="block text-sm mb-1">Warna</label>
                        <select name="warna_id" x-model="form.warna_id" class="border rounded-md p-2 w-full">
                            <option value="">-- Pilih Warna --</option>
                            @foreach($warna as $w)
                                <option value="{{ $w->id }}">{{ $w->nama_warna }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 🔸 Ukuran --}}
                    <div>
                        <label class="block text-sm mb-1">Ukuran</label>
                        <select name="ukuran_id" x-model="form.ukuran_id" class="border rounded-md p-2 w-full">
                            <option value="">-- Pilih Ukuran --</option>
                            @foreach($ukurans as $u)
                                <option value="{{ $u->id }}">{{ $u->nama_ukuran }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 🔸 Jumlah Stok --}}
                    <div>
                        <label class="block text-sm mb-1">Jumlah Stok</label>
                        <input type="number" name="jumlah_stok" x-model="form.jumlah_stok" min="0" 
                            class="border rounded-md p-2 w-full">
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <button type="button" @click="showModal=false" class="px-4 py-2 bg-gray-400 text-white rounded-md">Batal</button>
                    <button type="submit" class="px-4 py-2 text-white rounded-md" style="background-color:#bb3322;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- Alpine.js --}}
<script>
function stokHandler() {
    return {
        showModal: false,
        isEdit: false,

        // 🔥 FILTER STATE
        filter: {
            jenis: '',
            varian: '',
            warna: '',
            ukuran: ''
        },

        form: { id:null, jenis_id:'', varian_id:'', warna_id:'', ukuran_id:'', jumlah_stok:'' },

        openModal() {
            this.resetForm();
            this.isEdit = false;
            this.showModal = true;
        },
        editStok(data) {
            this.form = {
                id: data.id,
                jenis_id: data.jenis_id,
                varian_id: data.varian_id,
                warna_id: data.warna_id,
                ukuran_id: data.ukuran_id,
                jumlah_stok: data.jumlah_stok
            };
            this.isEdit = true;
            this.showModal = true;
        },
        resetForm() {
            this.form = { id:null, jenis_id:'', varian_id:'', warna_id:'', ukuran_id:'', jumlah_stok:'' };
        },

        // 🔥 LOGIC FILTER
        matchFilter(stok) {
            return (!this.filter.jenis || stok.jenis_id == this.filter.jenis)
                && (!this.filter.varian || stok.varian_id == this.filter.varian)
                && (!this.filter.warna || stok.warna_id == this.filter.warna)
                && (!this.filter.ukuran || stok.ukuran_id == this.filter.ukuran);
        }
    }
}
</script>


<style>[x-cloak]{display:none}</style>
@endsection
