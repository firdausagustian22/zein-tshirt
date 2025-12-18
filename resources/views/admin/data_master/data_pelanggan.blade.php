<?php $__env->startSection('content'); ?>
<?php 
    // Mengambil data dari session jika ada error validasi
    $errors = session('errors');
    $showModal = session('showModal', false); // Default ke false jika tidak ada session showModal
    $editId = session('editId', null);
    
    // Menyiapkan data awal untuk edit mode jika ada error validasi saat edit
    $initialPelangganData = [];
    if ($errors && $editId) {
        // Karena kita tidak bisa menggunakan Model di sini, kita mencari data pelanggan dari koleksi yang sudah ada
        // (Asumsi data sudah di-pass ke view)
        $pelangganGagal = $pelanggans->firstWhere('id', $editId);
        $initialPelangganData = $pelangganGagal ? $pelangganGagal->toArray() : [];
    }
?>
<div x-data="{ 
             
  showModal: false,
  isEdit: false,
  pelangganData: {},
  openEditModal(pelanggan) {
    this.pelangganData = { ...pelanggan };
    this.isEdit = true;
    this.showModal = true;
    this.$nextTick(() => {
      document.getElementById('alamat_edit').value = pelanggan.alamat;
    });
  },
  openCreateModal() {
    this.pelangganData = { nama: '', nomor_telepon: '', email: '', alamat: '' };
    this.isEdit = false;
    this.showModal = true;
    this.$nextTick(() => {
      document.getElementById('alamat_create').value = this.pelangganData.alamat;
    });
  }
}">



    
    <?php if(session('success')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Berhasil!</strong>
        <span class="block sm:inline"><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>
    
    <?php if(session('error')): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Gagal!</strong>
        <span class="block sm:inline"><?php echo e(session('error')); ?></span>
    </div>
    <?php endif; ?>


    <!-- Header & Tombol Tambah -->
    <div class="flex justify-between items-center p-4 bg-white rounded-lg shadow-soft">
        <h2 class="text-xl font-semibold text-gray-800">Kelola Data Pelanggan</h2>
        
        <!-- Tombol Tambah Pelanggan Baru -->
        <button @click="openCreateModal()" class="bg-primary text-white py-2 px-4 rounded-md hover:bg-primary-dark transition duration-200 flex items-center">
            <i class="fas fa-plus mr-2"></i> Tambah Pelanggan
        </button>
    </div>

    <!-- Tabel Data Pelanggan -->
    <div class="bg-white p-6 rounded-lg shadow-soft mt-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600 custom-table">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th scope="col" class="px-6 py-3">ID</th>
                        <th scope="col" class="px-6 py-3">Nama</th>
                        <th scope="col" class="px-6 py-3">Nomor Telepon</th>
                        <th scope="col" class="px-6 py-3">Email</th>
                        <th scope="col" class="px-6 py-3">Alamat</th>
                        <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $pelanggans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pelanggan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b hover:bg-gray-50" x-data="{ openDelete: false }">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap"><?php echo e($pelanggan->id); ?></td>
                        <td class="px-6 py-4"><?php echo e($pelanggan->nama); ?></td>
                        <td class="px-6 py-4"><?php echo e($pelanggan->nomor_telepon); ?></td>
                        <td class="px-6 py-4"><?php echo e($pelanggan->email ?? '-'); ?></td>
                        <td class="px-6 py-4 max-w-xs truncate"><?php echo e($pelanggan->alamat); ?></td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            
                            <button @click="openEditModal(<?php echo e(json_encode($pelanggan)); ?>)" class="text-blue-600 hover:text-blue-900 mr-3 transition">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            
                            <button @click="openDelete = true" class="text-red-600 hover:text-red-900 transition">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>

                            
                            <div x-show="openDelete" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 flex justify-center items-center" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak>
                                <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm" @click.away="openDelete = false">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Konfirmasi Hapus</h3>
                                    <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus data pelanggan **<?php echo e($pelanggan->nama); ?>**?</p>
                                    <div class="flex justify-end space-x-3">
                                        <button type="button" @click="openDelete = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">Batal</button>
                                        <form method="POST" action="<?php echo e(route('admin.pelanggan.destroy', $pelanggan->id)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Placeholder -->
        <div class="mt-4 flex justify-between items-center text-sm text-gray-600">
            <span>Menampilkan <?php echo e($pelanggans->count()); ?> dari <?php echo e($pelanggans->count()); ?> entri</span>
            <!-- Anda bisa menambahkan link pagination Laravel di sini -->
        </div>
    </div>

    <!-- Modal Tambah/Edit Pelanggan -->
    <div x-show="showModal" class="fixed inset-0 bg-gray-900 bg-opacity-75 overflow-y-auto h-full w-full z-40 flex justify-center items-center p-4" 
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak>
        
        <div class="bg-white p-6 rounded-lg shadow-2xl w-full max-w-lg" @click.away="showModal = false">
            <h3 class="text-xl font-bold text-gray-800 mb-4" x-text="isEdit ? 'Edit Data Pelanggan' : 'Tambah Pelanggan Baru'"></h3>
            
            <form method="POST" :action="isEdit ? `<?php echo e(route('admin.pelanggan.update', 'TEMP_ID')); ?>`.replace('TEMP_ID', pelangganData.id) : `<?php echo e(route('admin.pelanggan.store')); ?>`">
                <?php echo csrf_field(); ?>
                <template x-if="isEdit">
                    <?php echo method_field('PUT'); ?> 
                </template>

                <div class="space-y-4">
                    <!-- Nama -->
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="nama" id="nama" required
                               x-bind:value="isEdit ? pelangganData.nama : pelangganData.nama"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-primary focus:border-primary">
                        <?php if($errors && $errors->has('nama')): ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($errors->first('nama')); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Nomor Telepon -->
                    <div>
                        <label for="nomor_telepon" class="block text-sm font-medium text-gray-700">Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" id="nomor_telepon" required
                               x-bind:value="isEdit ? pelangganData.nomor_telepon : pelangganData.nomor_telepon"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-primary focus:border-primary">
                        <?php if($errors && $errors->has('nomor_telepon')): ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($errors->first('nomor_telepon')); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email (Opsional)</label>
                        <input type="email" name="email" id="email"
                               x-bind:value="isEdit ? pelangganData.email : pelangganData.email"
                               class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-primary focus:border-primary">
                        <?php if($errors && $errors->has('email')): ?>
                            <p class="text-red-500 text-xs mt-1"><?php echo e($errors->first('email')); ?></p>
                        <?php endif; ?>
                    </div>

                    
<!-- Alamat -->
<div>
    <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
    <textarea name="alamat" :id="isEdit ? 'alamat_edit' : 'alamat_create'" rows="3" required
              x-text="isEdit ? pelangganData.alamat : pelangganData.alamat"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-primary focus:border-primary"></textarea>
</div>


                <!-- Footer Modal -->
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" @click="showModal = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-primary-dark transition" x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Pelanggan'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Styling tambahan dari layout Admin */
.shadow-soft { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
.custom-table th { font-size: 0.75rem; letter-spacing: 0.05em; font-weight: 600; }
.custom-table td { border-bottom: 1px solid #F3F4F6; }
.bg-primary { background-color: var(--primary-color); }
.hover\:bg-primary-dark:hover { background-color: var(--primary-dark); }
.focus\:ring-primary:focus { --tw-ring-color: var(--primary-color); }
.focus\:border-primary:focus { border-color: var(--primary-color); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
