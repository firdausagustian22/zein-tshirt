@extends('layouts.admin_layout')

@section('content')
@php
    $errors = session('errors');
    $showModal = session('showModal', false);
    $editId = session('editId', null);
@endphp

<div x-data="{
    showModal: false,
    isEdit: false,
    varianData: { nama: '' },

    openCreateModal() {
        this.varianData = { nama: '' };
        this.isEdit = false;
        this.showModal = true;
    },

    openEditModal(varian) {
        this.varianData = { ...varian };
        this.isEdit = true;
        this.showModal = true;
    }
}">
    {{-- 🔔 Notifikasi --}}
    @if (session('success'))
        <div class="bg-[#bb3322]/10 border-l-4 border-[#bb3322] text-[#bb3322] px-4 py-3 rounded mb-4" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex justify-between items-center p-4 bg-white rounded-lg shadow-sm">
        <h2 class="text-xl font-semibold text-gray-800">Kelola Varian Produk</h2>

        <div class="flex space-x-3">
            {{-- 🔙 Tombol Kembali ke Data Produk --}}
            <a href="{{ route('admin.master.produk.index') }}" 
               class="bg-gray-200 text-gray-700 py-2 px-4 rounded-md hover:bg-gray-300 transition duration-200 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Data Produk
            </a>

            {{-- ➕ Tombol Tambah Varian --}}
            <button @click="openCreateModal()" 
                class="bg-[#bb3322] text-white py-2 px-4 rounded-md hover:bg-[#a22a1a] transition duration-200 flex items-center">
                <i class="fas fa-plus mr-2"></i> Tambah Varian
            </button>
        </div>
    </div>

    {{-- Tabel Varian --}}
    <div class="bg-white p-6 rounded-lg shadow-sm mt-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th scope="col" class="px-6 py-3">ID</th>
                        <th scope="col" class="px-6 py-3">Nama Varian</th>
                        <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($varian as $v)
                        <tr class="border-b hover:bg-gray-50" x-data="{ openDelete: false }">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $v->id }}</td>
                            <td class="px-6 py-4">{{ $v->nama }}</td>
                            <td class="px-6 py-4 text-center">
                                {{-- Tombol Edit --}}
                                <button @click="openEditModal({ id: {{ $v->id }}, nama: '{{ $v->nama }}' })" 
                                    class="text-blue-600 hover:text-blue-900 mr-3 transition">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                {{-- Tombol Hapus --}}
                                <button @click="openDelete = true" class="text-red-600 hover:text-red-900 transition">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>

                                {{-- Modal Konfirmasi Hapus --}}
                                <div x-show="openDelete" 
                                    class="fixed inset-0 bg-gray-600 bg-opacity-50 flex justify-center items-center z-50"
                                    x-transition>
                                    <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm" @click.away="openDelete = false">
                                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Konfirmasi Hapus</h3>
                                        <p class="text-gray-600 mb-6">
                                            Yakin ingin menghapus varian <strong>{{ $v->nama }}</strong>?
                                        </p>
                                        <div class="flex justify-end space-x-3">
                                            <button type="button" @click="openDelete = false"
                                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                                                Batal
                                            </button>
                                            <form method="POST" action="{{ route('admin.master.varian.destroy', $v->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-4 py-2 bg-[#bb3322] text-white rounded-md hover:bg-[#a22a1a] transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah/Edit Varian --}}
    <div x-show="showModal"
        class="fixed inset-0 bg-gray-900 bg-opacity-75 flex justify-center items-center z-40 p-4"
        x-transition>
        <div class="bg-white p-6 rounded-lg shadow-2xl w-full max-w-md" @click.away="showModal = false">
            <h3 class="text-xl font-bold text-gray-800 mb-4" 
                x-text="isEdit ? 'Edit Varian Produk' : 'Tambah Varian Produk'"></h3>

            <form method="POST" 
                :action="isEdit 
                    ? `{{ route('admin.master.varian.update', 'TEMP_ID') }}`.replace('TEMP_ID', varianData.id) 
                    : `{{ route('admin.master.varian.store') }}`">
                @csrf
                <template x-if="isEdit">
                    @method('PUT')
                </template>

                <div class="space-y-4">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700">Nama Varian</label>
                        <input type="text" name="nama" id="nama" required
                               x-model="varianData.nama"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-[#bb3322] focus:border-[#bb3322]">
                        @if ($errors && $errors->has('nama'))
                            <p class="text-red-500 text-xs mt-1">{{ $errors->first('nama') }}</p>
                        @endif
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" @click="showModal = false"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-[#bb3322] text-white rounded-md hover:bg-[#a22a1a] transition"
                            x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Varian'">
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .focus\:ring-[#bb3322]:focus { --tw-ring-color: #bb3322; }
    .focus\:border-[#bb3322]:focus { border-color: #bb3322; }
</style>
@endsection
