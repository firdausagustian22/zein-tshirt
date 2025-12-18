@extends('layouts.admin_layout')

@section('content')
@php
    $editId = session('editId', null);
@endphp

<div x-data="{
    showModal: @json($errors->any() ? true : false),
    isEdit: false,
    userData: {},
    openEditModal(user) {
        this.userData = {...user};
        this.isEdit = true;
        this.showModal = true;
        this.$nextTick(() => {
            if(document.getElementById('is_active_edit')) {
                document.getElementById('is_active_edit').checked = user.is_active == 1;
            }
        });
    },
    openCreateModal() {
        this.userData = { name:'', email:'', role:'admin', is_active:1 };
        this.isEdit = false;
        this.showModal = true;
        this.$nextTick(() => {
            if(document.getElementById('is_active_create')) {
                document.getElementById('is_active_create').checked = true;
            }
        });
    }
}">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="flex justify-between items-center p-4 bg-white rounded-lg shadow-soft">
        <h2 class="text-xl font-semibold text-gray-800">Manage User (Admin & Bendahara)</h2>
        <button @click="openCreateModal()" class="bg-primary text-white py-2 px-4 rounded-md hover:bg-primary-dark transition duration-200 flex items-center">
            <i class="fas fa-plus mr-2"></i> Tambah User
        </button>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-soft mt-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600 custom-table">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr class="border-b hover:bg-gray-50" x-data="{ openDelete:false }">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $u->id }}</td>
                        <td class="px-6 py-4">{{ $u->name }}</td>
                        <td class="px-6 py-4">{{ $u->email }}</td>
                        <td class="px-6 py-4">{{ ucfirst($u->role) }}</td>
                        <td class="px-6 py-4">
                            @if($u->is_active)
                                <span class="px-2 py-1 rounded bg-green-100 text-green-700 text-xs">Aktif</span>
                            @else
                                <span class="px-2 py-1 rounded bg-red-100 text-red-700 text-xs">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <button @click="openEditModal({{ json_encode($u) }})" class="text-blue-600 hover:text-blue-900 mr-3">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            <form method="POST" action="{{ route('admin.user.toggleActive', $u->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm text-gray-700 hover:underline mr-3">
                                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>

                            <button @click="openDelete = true" class="text-red-600 hover:text-red-900">Hapus</button>

                            <div x-show="openDelete" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex justify-center items-center z-50" x-cloak>
                                <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm" @click.away="openDelete=false">
                                    <h3 class="text-lg font-semibold mb-4">Konfirmasi Hapus</h3>
                                    <p class="text-gray-600 mb-6">Hapus user <strong>{{ $u->name }}</strong>?</p>
                                    <div class="flex justify-end space-x-3">
                                        <button type="button" @click="openDelete=false" class="px-4 py-2 bg-gray-200 rounded">Batal</button>
                                        <form method="POST" action="{{ route('admin.user.destroy', $u->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">Hapus</button>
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

        <div class="mt-4 flex justify-between items-center text-sm text-gray-600">
            <span>Menampilkan {{ $users->count() }} entri</span>
        </div>
    </div>

    <!-- Modal Create / Edit -->
    <div x-show="showModal" class="fixed inset-0 bg-gray-900 bg-opacity-75 z-40 flex justify-center items-center p-4" x-cloak>
        <div class="bg-white p-6 rounded-lg w-full max-w-lg" @click.away="showModal=false">
            <h3 class="text-xl font-bold mb-4" x-text="isEdit ? 'Edit User' : 'Tambah User'"></h3>

            <!-- Create Form -->
            <form x-show="!isEdit" method="POST" action="{{ route('admin.user.store') }}">
                @csrf
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm">Nama</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded p-2">
                        @if (isset($errors) && $errors->has('name'))
                        <p class="text-red-500 text-xs mt-1">{{ $errors->first('name') }}</p>
                        @endif


                    </div>
                    <div>
                        <label class="block text-sm">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded p-2">
                        @if (isset($errors) && $errors->has('email'))
                        <p class="text-red-500 text-xs mt-1">{{ $errors->first('email') }}</p>
                        @endif

                    </div>
                    <div>
                        <label class="block text-sm">Role</label>
                        <select name="role" class="w-full border rounded p-2">
                            <option value="admin" {{ old('role')=='admin' ? 'selected':'' }}>Admin</option>
                            <option value="bendahara" {{ old('role')=='bendahara' ? 'selected':'' }}>Bendahara</option>
                        </select>
                        @if (isset($errors) && $errors->has('role'))
                        <p class="text-red-500 text-xs mt-1">{{ $errors->first('role') }}</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm">Password</label>
                        <input type="password" name="password" required class="w-full border rounded p-2">
                        @if (isset($errors) && $errors->has('password'))
                        <p class="text-red-500 text-xs mt-1">{{ $errors->first('password') }}</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="w-full border rounded p-2">
                    </div>

                    <div class="flex items-center gap-2">
                        <input id="is_active_create" type="checkbox" name="is_active" checked>
                        <label for="is_active_create" class="text-sm">Aktifkan akun</label>
                    </div>

                </div>

                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" @click="showModal=false" class="px-4 py-2 bg-gray-200 rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded">Simpan</button>
                </div>
            </form>

            <!-- Edit Form -->
            <form x-show="isEdit" 
            method="POST" :action="'/admin/user/' + userData.id">
                @csrf
                @method('PUT')
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm">Nama</label>
                        <input type="text" name="name" x-bind:value="userData.name" required class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block text-sm">Email</label>
                        <input type="email" name="email" x-bind:value="userData.email" required class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block text-sm">Role</label>
                        <select name="role" x-bind:value="userData.role" class="w-full border rounded p-2">
                            <option value="admin">Admin</option>
                            <option value="bendahara">Bendahara</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm">Password (kosongkan bila tidak ingin mengganti)</label>
                        <input type="password" name="password" class="w-full border rounded p-2">
                    </div>

                    <div>
                        <label class="block text-sm">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="w-full border rounded p-2">
                    </div>

                    <div class="flex items-center gap-2">
                    <input id="is_active_edit" type="checkbox" name="is_active" :value="1" x-model="userData.is_active">
                        <label for="is_active_edit" class="text-sm">Aktifkan akun</label>
                    </div>
                </div>

                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" @click="showModal=false" class="px-4 py-2 bg-gray-200 rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded">Simpan Perubahan</button>
                </div>
            </form>

        </div>
    </div>

</div>

<style>
.shadow-soft { box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
.custom-table th { font-size: 0.75rem; letter-spacing: 0.05em; font-weight: 600; }
.bg-primary { background-color: var(--primary-color); }
.hover\:bg-primary-dark:hover { background-color: var(--primary-dark); }
</style>
@endsection
