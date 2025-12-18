@extends('layouts.admin_layout')

@section('content')
@php
    $errors = session('errors');
@endphp

<div 
    x-data="{ 
        showModal: false,
        isEdit: false,
        hargaData: {},
        openEditModal(harga) {
            this.hargaData = { ...harga };
            this.isEdit = true;
            this.showModal = true;
        },
        openCreateModal() {
            this.hargaData = { jenis_produk: '', deskripsi: '', harga_satuan: '', warna_id: '', ukuran_id: '' };
            this.isEdit = false;
            this.showModal = true;
        }
    }"
    class="space-y-6"
>
    <!-- Notifikasi CRUD -->
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors && $errors->any())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Terjadi Kesalahan!</strong>
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header -->
    <div class="flex justify-between items-center p-4 bg-white rounded-lg shadow-soft">
        <h2 class="text-xl font-semibold text-gray-800">Kelola Data Harga</h2>
        <button @click="openCreateModal()" 
                class="bg-primary text-white py-2 px-4 rounded-md hover:bg-primary-dark transition duration-200 flex items-center">
            <i class="fas fa-plus mr-2"></i> Tambah Harga
        </button>
    </div>

    <!-- Tabel -->
    <div class="bg-white p-6 rounded-lg shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600 custom-table">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Jenis Produk</th>
                        <th class="px-6 py-3">Warna</th>
                        <th class="px-6 py-3">Ukuran</th>
                        <th class="px-6 py-3">Deskripsi</th>
                        <th class="px-6 py-3">Harga Satuan (Rp)</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hargas as $harga)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $harga->id }}</td>
                            <td class="px-6 py-4">{{ $harga->jenis_produk }}</td>
                            <td class="px-6 py-4">{{ $harga->warna->nama_warna ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $harga->ukuran->nama_ukuran ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $harga->deskripsi }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($harga->harga_satuan, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">
                                <button @click="openEditModal({{ json_encode($harga) }})" 
                                        class="text-blue-600 hover:text-blue-900 mr-3">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form action="{{ route('admin.master.harga.destroy', $harga->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-500">Belum ada data harga.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah/Edit -->
    <div x-show="showModal" class="fixed inset-0 bg-gray-900 bg-opacity-75 flex justify-center items-center p-4 z-40" x-cloak>
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-lg" @click.away="showModal = false">
            <h3 class="text-xl font-bold text-gray-800 mb-4" x-text="isEdit ? 'Edit Harga' : 'Tambah Harga'"></h3>
            <form method="POST" 
                  :action="isEdit ? `{{ route('admin.master.harga.update', 'TEMP_ID') }}`.replace('TEMP_ID', hargaData.id)
                                  : `{{ route('admin.master.harga.store') }}`">
                @csrf
                <template x-if="isEdit">@method('PUT')</template>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Jenis Produk</label>
                        <input type="text" name="jenis_produk" x-bind:value="hargaData.jenis_produk"
                               class="mt-1 w-full border-gray-300 rounded-md p-2 focus:ring-primary focus:border-primary" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Warna</label>
                        <select name="warna_id" x-model="hargaData.warna_id"
                                class="mt-1 w-full border-gray-300 rounded-md p-2 focus:ring-primary focus:border-primary" required>
                            <option value="">-- Pilih Warna --</option>
                            @foreach ($warnaList as $warna)
                                <option value="{{ $warna->id }}">{{ $warna->nama_warna }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Ukuran</label>
                        <select name="ukuran_id" x-model="hargaData.ukuran_id"
                                class="mt-1 w-full border-gray-300 rounded-md p-2 focus:ring-primary focus:border-primary" required>
                            <option value="">-- Pilih Ukuran --</option>
                            @foreach ($ukuranList as $ukuran)
                                <option value="{{ $ukuran->id }}">{{ $ukuran->nama_ukuran }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                        <textarea name="deskripsi" x-text="hargaData.deskripsi"
                                  class="mt-1 w-full border-gray-300 rounded-md p-2 focus:ring-primary focus:border-primary"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Harga Satuan (Rp)</label>
                        <input type="number" name="harga_satuan" x-bind:value="hargaData.harga_satuan"
                               class="mt-1 w-full border-gray-300 rounded-md p-2 focus:ring-primary focus:border-primary" required>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" @click="showModal = false"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Batal</button>
                    <button type="submit"
                            class="px-4 py-2 bg-primary text-white rounded-md hover:bg-primary-dark"
                            x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Harga'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.shadow-soft { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
.custom-table th { font-size: 0.75rem; letter-spacing: 0.05em; font-weight: 600; }
.custom-table td { border-bottom: 1px solid #F3F4F6; }
</style>
@endsection
