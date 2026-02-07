@extends('layouts.admin_layout')

@section('header-title', 'Manajemen Slide Beranda')

@push('styles')
    {{-- CSS Cropper & Sortable --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" />
    <style>
        .sortable-ghost { opacity: 0.4; background-color: #f3f4f6; border: 2px dashed #ccc; }
        .cursor-grab { cursor: grab; }
        .cursor-grab:active { cursor: grabbing; }
        .fade-in { animation: fadeIn 0.3s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
@endpush

@section('content')
<div class="space-y-8">
    
    {{-- Notifikasi (Session PHP) --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm relative fade-in">
            <p class="font-bold"><i class="fas fa-check-circle mr-2"></i>Berhasil!</p>
            <p>{{ session('success') }}</p>
            <button onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-green-700 font-bold">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm relative fade-in">
            <p class="font-bold"><i class="fas fa-exclamation-circle mr-2"></i>Gagal!</p>
            <p>{{ session('error') }}</p>
            <button onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-700 font-bold">&times;</button>
        </div>
    @endif

    {{-- Notifikasi JS (Toast) --}}
    <div id="js-toast" class="hidden fixed top-5 right-5 z-50 bg-white shadow-lg rounded-lg p-4 border-l-4 w-80 transform transition-all duration-300 translate-x-full">
        <div class="flex justify-between items-start">
            <div>
                <h4 id="toast-title" class="font-bold text-gray-800"></h4>
                <p id="toast-message" class="text-sm text-gray-600 mt-1"></p>
            </div>
            <button onclick="hideToast()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
    </div>

    {{-- ====================================================================== --}}
    {{-- BAGIAN 1: FORM TAMBAH SLIDE (CREATE) --}}
    {{-- ====================================================================== --}}
    @if($slides->count() < 5)
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800"><i class="fas fa-plus-circle text-primary mr-2"></i> Tambah Slide Baru</h3>
            <span class="text-xs font-semibold bg-blue-100 text-blue-800 px-3 py-1 rounded-full">Slot Tersedia: {{ 5 - $slides->count() }}</span>
        </div>
        
        <div class="p-6">
            <form action="{{ route('admin.content.slides.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Input Text --}}
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Judul Utama <span class="text-red-500">*</span></label>
                            <input type="text" name="title" required class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="Contoh: Promo Spesial">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Sub-Judul</label>
                            <input type="text" name="subtitle" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="Contoh: Diskon Akhir Tahun">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-primary focus:border-primary" placeholder="Deskripsi singkat slide..."></textarea>
                        </div>
                    </div>

                    {{-- Upload Area --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Background <span class="text-red-500">*</span></label>
                        
                        {{-- Dropzone --}}
                        <div class="relative w-full h-56 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 hover:bg-gray-100 transition flex flex-col justify-center items-center group overflow-hidden" id="dropzone-create">
                            
                            {{-- Placeholder --}}
                            <div class="text-center p-6 space-y-2 cursor-pointer" onclick="document.getElementById('upload-create').click()" id="placeholder-create">
                                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto shadow-sm">
                                    <i class="fas fa-cloud-upload-alt text-2xl text-primary"></i>
                                </div>
                                <p class="text-sm font-medium text-gray-700">Klik untuk upload gambar</p>
                                <p class="text-xs text-gray-400">JPG, PNG (Max 2MB)</p>
                            </div>

                            {{-- Preview Image --}}
                            <img id="preview-create" src="#" class="hidden absolute inset-0 w-full h-full object-cover z-10" />

                            {{-- Tombol Hapus Gambar --}}
                            <button type="button" id="btn-remove-create" onclick="removeImage('create')" class="hidden absolute top-2 right-2 z-20 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center hover:bg-red-600 shadow-md transition transform hover:scale-110" title="Hapus Gambar">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        {{-- Input Hidden --}}
                        <input id="upload-create" type="file" class="hidden" accept="image/*" onchange="initCropper(this, 'create')">
                        <input type="hidden" name="image_cropped" id="input-cropped-create" required>
                    </div>
                </div>
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-primary text-white px-8 py-2.5 rounded-lg font-bold hover:bg-red-700 transition shadow-lg flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Slide
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- ====================================================================== --}}
    {{-- BAGIAN 2: LIST SLIDE (TABLE & REORDER) --}}
    {{-- ====================================================================== --}}
    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800"><i class="fas fa-list text-primary mr-2"></i> Daftar Slide Aktif</h3>
            <span class="text-xs text-gray-500 bg-white border px-2 py-1 rounded shadow-sm"><i class="fas fa-arrows-alt mr-1"></i> Drag & Drop baris untuk ubah urutan</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold">
                    <tr>
                        <th class="py-3 px-6 text-center w-12">#</th>
                        <th class="py-3 px-6 w-32">Preview</th>
                        <th class="py-3 px-6">Konten Slide</th>
                        <th class="py-3 px-6 text-center w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm" id="sortable-slides">
                    @forelse($slides as $slide)
                    <tr class="border-b border-gray-200 hover:bg-gray-50 bg-white transition" data-id="{{ $slide->id }}">
                        {{-- Drag Handle --}}
                        <td class="py-3 px-6 text-center cursor-grab text-gray-400 hover:text-primary active:cursor-grabbing" title="Geser untuk ubah urutan">
                            <i class="fas fa-grip-lines fa-lg"></i>
                        </td>
                        
                        {{-- Gambar --}}
                        <td class="py-3 px-6">
                            <div class="h-16 w-24 rounded-md overflow-hidden border border-gray-200 relative">
                                <img src="{{ asset('storage/' . $slide->image) }}" class="w-full h-full object-cover">
                            </div>
                        </td>

                        {{-- Konten --}}
                        <td class="py-3 px-6">
                            <div class="font-bold text-gray-800 text-base">{{ $slide->title }}</div>
                            @if($slide->subtitle)
                                <div class="text-xs text-primary font-bold uppercase mt-1">{{ $slide->subtitle }}</div>
                            @endif
                            <div class="text-xs text-gray-500 mt-1 truncate max-w-sm">{{ $slide->description }}</div>
                        </td>

                        {{-- Aksi --}}
                        <td class="py-3 px-6 text-center">
                            <div class="flex justify-center gap-2">
                                {{-- Tombol Edit (Trigger Modal) --}}
                               
                                {{-- Tambahkan JSON_HEX_APOS agar tanda petik aman --}}
                                {{-- Fix: Beri spasi sebelum class --}}
<button onclick='openEditModal(@json($slide, JSON_HEX_APOS))' class="w-9 h-9 rounded-full bg-yellow-100 text-yellow-600 hover:bg-yellow-500 hover:text-white transition flex items-center justify-center shadow-sm" title="Edit Slide">
    <i class="fas fa-edit"></i>
</button>
                                
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.content.slides.destroy', $slide->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus slide ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-9 h-9 rounded-full bg-red-100 text-red-500 hover:bg-red-500 hover:text-white transition flex items-center justify-center shadow-sm" title="Hapus Slide">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-400 italic">Belum ada slide yang ditambahkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ====================================================================== --}}
{{-- MODAL CROPPER (Universal) --}}
{{-- ====================================================================== --}}
<div id="cropper-modal" class="fixed inset-0 bg-black/90 hidden items-center justify-center z-[9999] p-4 backdrop-blur-sm fade-in">
    <div class="bg-white rounded-xl w-full max-w-4xl overflow-hidden flex flex-col max-h-[90vh] shadow-2xl">
        <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-800"><i class="fas fa-crop-alt mr-2"></i>Sesuaikan Gambar</h3>
            <button onclick="closeCropper()" class="text-gray-400 hover:text-red-500"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div class="flex-1 bg-black p-4 flex items-center justify-center overflow-hidden">
            <div class="max-w-full max-h-[60vh]">
                <img id="cropper-image" src="" class="block max-w-full">
            </div>
        </div>
        <div class="p-4 border-t bg-white flex justify-end gap-3">
            <button onclick="closeCropper()" type="button" class="px-5 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 font-medium">Batal</button>
            <button onclick="saveCrop()" type="button" class="px-5 py-2 rounded-lg bg-primary text-white hover:bg-red-700 font-bold shadow-lg">Potong & Simpan</button>
        </div>
    </div>
</div>




{{-- ====================================================================== --}}
{{-- MODAL EDIT SLIDE (Pop-up) --}}
{{-- ====================================================================== --}}
<div id="edit-modal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-[9990] p-4 backdrop-blur-sm fade-in">
    <div class="bg-white rounded-xl w-full max-w-3xl overflow-hidden shadow-2xl transform transition-all">
        <form id="form-edit" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="p-5 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-800"><i class="fas fa-edit mr-2 text-primary"></i> Edit Slide</h3>
                <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-red-500 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="p-6 space-y-6 max-h-[70vh] overflow-y-auto">
                {{-- Grid Input --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Judul</label>
                            <input type="text" name="title" id="edit-title" required class="w-full border-gray-300 rounded-lg mt-1 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Sub-Judul</label>
                            <input type="text" name="subtitle" id="edit-subtitle" class="w-full border-gray-300 rounded-lg mt-1 focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700">Deskripsi</label>
                            <textarea name="description" id="edit-description" rows="4" class="w-full border-gray-300 rounded-lg mt-1 focus:ring-primary focus:border-primary"></textarea>
                        </div>
                    </div>

                    {{-- Edit Gambar --}}
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Gambar Background</label>
                        
                        {{-- Preview Gambar Lama --}}
                        <div id="current-image-container" class="relative w-full h-40 rounded-lg overflow-hidden border border-gray-300 mb-3">
                            <img id="current-image-preview" src="" class="w-full h-full object-cover">
                            <div class="absolute bottom-0 left-0 right-0 bg-black/60 text-white text-xs p-1 text-center">Gambar Saat Ini</div>
                        </div>

                        {{-- Upload Baru --}}
                        <label class="block text-sm font-bold text-gray-700 mb-1">Ganti Gambar (Opsional)</label>
                        <div class="relative w-full h-40 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 hover:bg-gray-100 transition flex flex-col justify-center items-center cursor-pointer group overflow-hidden" onclick="document.getElementById('upload-edit').click()">
                            
                            <div class="text-center p-4 space-y-1" id="placeholder-edit">
                                <i class="fas fa-camera text-2xl text-gray-400 group-hover:text-primary"></i>
                                <p class="text-xs font-medium text-gray-600">Klik untuk ganti</p>
                            </div>

                            <img id="preview-edit" src="#" class="hidden absolute inset-0 w-full h-full object-cover z-10">
                            
                            {{-- Tombol Hapus Gambar Edit --}}
                            <button type="button" id="btn-remove-edit" onclick="event.stopPropagation(); removeImage('edit')" class="hidden absolute top-2 right-2 z-20 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 shadow-sm" title="Batal Ganti">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>

                        <input type="file" id="upload-edit" class="hidden" accept="image/*" onchange="initCropper(this, 'edit')">
                        <input type="hidden" name="image_cropped_edit" id="input-cropped-edit">
                    </div>
                </div>
            </div>

            <div class="p-5 border-t bg-gray-50 flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2 border rounded-lg text-gray-600 hover:bg-white transition">Batal</button>
                <button type="submit" class="px-5 py-2 bg-primary text-white rounded-lg font-bold hover:bg-red-700 shadow-md">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<script>
    // --- 1. TOAST NOTIFICATION ---
    function showToast(title, message, type = 'success') {
        const toast = document.getElementById('js-toast');
        const titleEl = document.getElementById('toast-title');
        const msgEl = document.getElementById('toast-message');

        if(toast && titleEl && msgEl) {
            titleEl.textContent = title;
            msgEl.textContent = message;

            // Warna Border
            if (type === 'success') {
                toast.classList.remove('border-red-500');
                toast.classList.add('border-green-500');
                titleEl.className = 'font-bold text-green-700';
            } else {
                toast.classList.remove('border-green-500');
                toast.classList.add('border-red-500');
                titleEl.className = 'font-bold text-red-700';
            }

            toast.classList.remove('hidden', 'translate-x-full');
            
            // Auto Hide
            setTimeout(() => { hideToast(); }, 4000);
        }
    }

    function hideToast() {
        const toast = document.getElementById('js-toast');
        if(toast) {
            toast.classList.add('translate-x-full');
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 300);
        }
    }

    // --- 2. LOGIKA UPLOAD & CROPPER ---
    let cropper;
    let currentContext = ''; // 'create' atau 'edit'

    function initCropper(input, context) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Validasi Ukuran (2MB)
            if (file.size > 2 * 1024 * 1024) {
                showToast('Gagal Upload', 'Ukuran file maksimal 2MB', 'error');
                input.value = '';
                return;
            }

            currentContext = context;
            const reader = new FileReader();
            reader.onload = function(e) {
                const cropperImg = document.getElementById('cropper-image');
                const cropperModal = document.getElementById('cropper-modal');
                
                if(cropperImg && cropperModal) {
                    cropperImg.src = e.target.result;
                    cropperModal.classList.remove('hidden');
                    cropperModal.classList.add('flex');
                    
                    if (cropper) cropper.destroy();
                    cropper = new Cropper(cropperImg, { aspectRatio: 16/9, viewMode: 1 });
                }
            }
            reader.readAsDataURL(file);
        }
    }

    function saveCrop() {
        if (!cropper) return;
        
        // Ambil hasil crop
        const canvas = cropper.getCroppedCanvas({ width: 1280 }); 
        const dataUrl = canvas.toDataURL('image/jpeg', 0.9); 

        const previewId = `preview-${currentContext}`;
        const inputHiddenId = `input-cropped-${currentContext}`;
        const placeholderId = `placeholder-${currentContext}`;
        const btnRemoveId = `btn-remove-${currentContext}`;
        const dropzoneId = `dropzone-${currentContext}`;

        // 1. Tampilkan Preview Gambar
        const previewImg = document.getElementById(previewId);
        if(previewImg) {
            previewImg.src = dataUrl;
            previewImg.classList.remove('hidden');
        }

        // 2. Sembunyikan Placeholder
        const placeholder = document.getElementById(placeholderId);
        if(placeholder) placeholder.classList.add('hidden');

        // 3. Masukkan Data ke Input Hidden
        const inputHidden = document.getElementById(inputHiddenId);
        if(inputHidden) inputHidden.value = dataUrl;
        
        // 4. Munculkan Tombol Silang
        const btnRemove = document.getElementById(btnRemoveId);
        if(btnRemove) btnRemove.classList.remove('hidden');

        // 5. Ubah Style Border Dropzone (Cek dulu elemennya ada/tidak)
        const dropzone = document.getElementById(dropzoneId);
        if(dropzone) dropzone.classList.add('border-primary');

        showToast('Selamat', 'Berhasil mengupload logo', 'success');
        closeCropper();
    }

    function removeImage(context) {
        const inputUpload = context === 'create' ? 'upload-create' : 'upload-edit';
        const inputHidden = `input-cropped-${context}`;
        const previewId = `preview-${context}`;
        const placeholderId = `placeholder-${context}`;
        const btnRemoveId = `btn-remove-${context}`;
        const dropzoneId = `dropzone-${context}`;

        // Reset semua field
        if(document.getElementById(inputUpload)) document.getElementById(inputUpload).value = '';
        if(document.getElementById(inputHidden)) document.getElementById(inputHidden).value = '';

        const previewImg = document.getElementById(previewId);
        if(previewImg) {
            previewImg.src = '#';
            previewImg.classList.add('hidden');
        }

        const placeholder = document.getElementById(placeholderId);
        if(placeholder) placeholder.classList.remove('hidden');

        const btnRemove = document.getElementById(btnRemoveId);
        if(btnRemove) btnRemove.classList.add('hidden');

        const dropzone = document.getElementById(dropzoneId);
        if(dropzone) dropzone.classList.remove('border-primary');

        // Notifikasi Hapus
        showToast('Selamat', 'Berhasil menghapus logo', 'success');
    }

    function closeCropper() {
        const modal = document.getElementById('cropper-modal');
        if(modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        if (cropper) { cropper.destroy(); cropper = null; }
        
        // Reset input file jika cancel
        const inputHiddenId = `input-cropped-${currentContext}`;
        const inputHidden = document.getElementById(inputHiddenId);
        
        if (inputHidden && !inputHidden.value) {
             const inputUploadId = currentContext === 'create' ? 'upload-create' : 'upload-edit';
             const inputUpload = document.getElementById(inputUploadId);
             if(inputUpload) inputUpload.value = '';
        }
    }

    // --- 3. LOGIKA EDIT MODAL (FIXED) ---
    function openEditModal(data) {
        // A. Reset Input Gambar Manual (Tanpa memanggil removeImage agar tidak muncul toast)
        if(document.getElementById('upload-edit')) document.getElementById('upload-edit').value = '';
        if(document.getElementById('input-cropped-edit')) document.getElementById('input-cropped-edit').value = '';
        if(document.getElementById('preview-edit')) document.getElementById('preview-edit').classList.add('hidden');
        if(document.getElementById('placeholder-edit')) document.getElementById('placeholder-edit').classList.remove('hidden');
        if(document.getElementById('btn-remove-edit')) document.getElementById('btn-remove-edit').classList.add('hidden');
        
        // B. Isi Data Teks
        if(document.getElementById('edit-title')) document.getElementById('edit-title').value = data.title;
        if(document.getElementById('edit-subtitle')) document.getElementById('edit-subtitle').value = data.subtitle || '';
        if(document.getElementById('edit-description')) document.getElementById('edit-description').value = data.description || '';
        
        // C. Tampilkan Gambar Lama
        const currentPreview = document.getElementById('current-image-preview');
        if(currentPreview) {
            currentPreview.src = "{{ asset('storage') }}/" + data.image;
            currentPreview.classList.remove('hidden');
        }

        // D. Update Action URL Form
        const formEdit = document.getElementById('form-edit');
        if(formEdit) {
            let baseUrl = "{{ route('admin.content.slides.update', 0) }}"; 
            let finalUrl = baseUrl.replace('/0', '/' + data.id);
            formEdit.action = finalUrl;
        }

        // E. Buka Modal
        const modal = document.getElementById('edit-modal');
        if(modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } else {
            console.error('Modal Edit tidak ditemukan! Pastikan ID "edit-modal" ada di HTML.');
        }
    }

    function closeEditModal() {
        const modal = document.getElementById('edit-modal');
        if(modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    // --- 4. LOGIKA DRAG & DROP ---
    const sortableList = document.getElementById('sortable-slides');
    if (sortableList) {
        new Sortable(sortableList, {
            animation: 150,
            ghostClass: 'sortable-ghost',
            handle: '.cursor-grab', 
            onEnd: function() {
                let order = [];
                document.querySelectorAll('#sortable-slides tr').forEach((row) => {
                    order.push(row.getAttribute('data-id'));
                });

                fetch("{{ route('admin.content.slides.reorder') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ ids: order })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.status === 'success') {
                        showToast('Urutan Tersimpan', 'Susunan slide berhasil diperbarui!');
                    } else {
                        showToast('Gagal', 'Gagal menyimpan urutan.', 'error');
                    }
                })
                .catch(err => console.error(err));
                showToast('Error', 'Gagal menghubungi server. Periksa koneksi Anda.', 'error');
            }
        });
    }
</script>
@endpush