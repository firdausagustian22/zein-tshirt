@extends('layouts.admin_layout')

@section('content')
<div 
x-data="{
    showModal: false,
    isEdit: false,
    ukuranData: {},
    openEditModal(ukuran) {
        this.ukuranData = { ...ukuran };
        this.isEdit = true;
        this.showModal = true;
    },
    openCreateModal() {
        this.ukuranData = { nama_ukuran: '' };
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
        <h2 class="text-xl font-semibold text-gray-800">Kelola Ukuran Produk</h2>

        <button @click="openCreateModal()" class="bg-primary text-white py-2 px-4 rounded-md hover:bg-primary-dark">
            <i class="fas fa-plus mr-1"></i> Tambah Ukuran
        </button>
    </div>

    {{-- Tabel Data Ukuran --}}
    <div class="bg-white p-6 rounded-lg shadow-soft mt-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600 custom-table">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Nama Ukuran</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ukurans as $ukuran)
                        <tr class="border-b hover:bg-gray-50" x-data="{ openDelete: false }">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $ukuran->id }}</td>
                            <td class="px-6 py-4">{{ strtoupper($ukuran->nama_ukuran) }}</td>
                            <td class="px-6 py-4 text-center">

                                {{-- Tombol Edit --}}
                                <button 
                                    @click='openEditModal(@json($ukuran))'
                                    class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                {{-- STATUS BADGE --}}
@if ($ukuran->status)
    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">
        Tersedia
    </span>
@else
    <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded">
        Tidak Tersedia
    </span>
@endif

{{-- TOMBOL TOGGLE --}}
<form action="{{ route('admin.master.ukuran.toggle', $ukuran->id) }}"
      method="POST" class="inline-block ml-3">
    @csrf
    @method('PATCH')

    @if ($ukuran->status)
        <button type="submit" class="text-red-600 hover:text-red-900">
            <i class="fas fa-ban"></i> Nonaktifkan
        </button>
    @else
        <button type="submit" class="text-green-600 hover:text-green-900">
            <i class="fas fa-check-circle"></i> Aktifkan
        </button>
    @endif
</form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-sm text-gray-600">
            Menampilkan {{ $ukurans->count() }} ukuran dari database
        </div>
    </div>

    {{-- Modal Tambah/Edit --}}
    <div x-show="showModal" 
         class="fixed inset-0 bg-gray-900 bg-opacity-75 flex justify-center items-center z-40 p-4"
         x-cloak>
        <div class="bg-white p-6 rounded-lg shadow-2xl w-full max-w-md" @click.away="showModal = false">
            <h3 class="text-xl font-bold text-gray-800 mb-4" 
                x-text="isEdit ? 'Edit Ukuran' : 'Tambah Ukuran Baru'"></h3>

            <form method="POST"
                :action="isEdit ? `{{ route('admin.master.ukuran.update', 'TEMP_ID') }}`.replace('TEMP_ID', ukuranData.id)
                                : `{{ route('admin.master.ukuran.store') }}`">
                @csrf
                <template x-if="isEdit">@method('PUT')</template>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Ukuran</label>
                    <input type="text" name="nama_ukuran" required placeholder="Contoh: M, XL, 5XL"
                           x-model="ukuranData.nama_ukuran"
                           class="mt-1 block w-full border border-gray-300 rounded-md p-2 uppercase">
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" @click="showModal = false" 
                            class="px-4 py-2 bg-gray-200 rounded-md">Batal</button>
                    <button type="submit"
                            class="px-4 py-2 bg-primary text-white rounded-md"
                            x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Ukuran'"></button>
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
