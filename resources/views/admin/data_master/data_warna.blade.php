@extends('layouts.admin_layout')

@section('content')
<div 
x-data="{
    showModal: false,
    isEdit: false,
    warnaData: {},
    openEditModal(warna) {
        this.warnaData = { ...warna };
        this.isEdit = true;
        this.showModal = true;
    },
    openCreateModal() {
        this.warnaData = { nama_warna: '', kode_hex: '', kategori_id: '' };
        this.isEdit = false;
        this.showModal = true;
    }
}">
    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Berhasil!</strong> {{ session('success') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex justify-between items-center p-4 bg-white rounded-lg shadow-soft">
        <h2 class="text-xl font-semibold text-gray-800">Kelola Warna & Kategori</h2>

        <div class="flex space-x-2">
            <!-- Tambah Kategori -->
            <form method="POST" action="{{ route('admin.master.kategori-warna.store') }}" class="flex">
                @csrf
                <input type="text" name="nama_kategori" placeholder="Nama kategori baru"
                       class="border border-gray-300 rounded-l-md p-2 focus:ring-primary focus:border-primary">
                <button type="submit" class="bg-blue-600 text-white px-4 rounded-r-md hover:bg-blue-700">+ Kategori</button>
            </form>

            <!-- Tambah Warna -->
            <button @click="openCreateModal()" class="bg-primary text-white py-2 px-4 rounded-md hover:bg-primary-dark">
                <i class="fas fa-plus mr-1"></i> Tambah Warna
            </button>
        </div>
    </div>

    {{-- Tabel Data Warna --}}
    <div class="bg-white p-6 rounded-lg shadow-soft mt-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600 custom-table">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Nama Warna</th>
                        <th class="px-6 py-3">Kode HEX</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($warnas as $warna)
                        <tr class="border-b hover:bg-gray-50" x-data="{ openDelete: false }">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $warna->id }}</td>
                            <td class="px-6 py-4">{{ $warna->nama_warna }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center">
                                    <span class="w-5 h-5 rounded-full border mr-2" style="background-color: {{ $warna->kode_hex }}"></span>
                                    {{ $warna->kode_hex ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $warna->kategori->nama_kategori ?? '-' }}</td>
                            <td class="px-6 py-4 text-center space-x-3">

    {{-- Badge Status --}}
    @if ($warna->status)
        <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-md">
            Tersedia
        </span>
    @else
        <span class="px-2 py-1 bg-red-100 text-red-700 text-xs rounded-md">
            Tidak Tersedia
        </span>
    @endif

    {{-- Tombol Edit --}}
    <button @click="openEditModal({{ json_encode($warna) }})"
            class="text-blue-600 hover:text-blue-900 ml-2">
        <i class="fas fa-edit"></i> Edit
    </button>

    {{-- Tombol Toggle --}}
    <form action="{{ route('admin.master.warna.toggle', $warna->id) }}"
          method="POST"
          class="inline">
        @csrf
        <button type="submit"
                class="{{ $warna->status ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900' }}">
            
            @if ($warna->status)
                <i class="fas fa-times-circle"></i> Nonaktifkan
            @else
                <i class="fas fa-check-circle"></i> Aktifkan
            @endif

        </button>
    </form>

</td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-sm text-gray-600">
            Menampilkan {{ $warnas->count() }} warna dari database
        </div>
    </div>

    {{-- Modal Tambah/Edit --}}
    <div x-show="showModal" 
         class="fixed inset-0 bg-gray-900 bg-opacity-75 flex justify-center items-center z-40 p-4"
         x-cloak>
        <div class="bg-white p-6 rounded-lg shadow-2xl w-full max-w-lg" @click.away="showModal = false">
            <h3 class="text-xl font-bold text-gray-800 mb-4" 
                x-text="isEdit ? 'Edit Warna' : 'Tambah Warna Baru'"></h3>

            <form method="POST"
                :action="isEdit ? `{{ route('admin.master.warna.update', 'TEMP_ID') }}`.replace('TEMP_ID', warnaData.id)
                                : `{{ route('admin.master.warna.store') }}`">
                @csrf
                <template x-if="isEdit">@method('PUT')</template>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Warna</label>
                        <input type="text" name="nama_warna" required
                               x-model="warnaData.nama_warna"
                               class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode HEX</label>
                        <input type="text" name="kode_hex" placeholder="#FFFFFF"
                               x-model="warnaData.kode_hex"
                               class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select name="kategori_id" required class="mt-1 block w-full border border-gray-300 rounded-md p-2"
                                x-model="warnaData.kategori_id">
                            <option value="">Pilih kategori...</option>
                            @foreach ($kategoriWarnas as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" @click="showModal = false" 
                            class="px-4 py-2 bg-gray-200 rounded-md">Batal</button>
                    <button type="submit"
                            class="px-4 py-2 bg-primary text-white rounded-md"
                            x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Warna'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.shadow-soft { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
.custom-table th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; }
.bg-primary { background-color: var(--primary-color); }
.hover\:bg-primary-dark:hover { background-color: var(--primary-dark); }
</style>
@endsection
