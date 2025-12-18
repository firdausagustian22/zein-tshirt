@extends('layouts.admin_layout')

@section('content')
<div class="p-6 bg-white shadow rounded-2xl max-w-3xl mx-auto">
    <h2 class="text-xl font-semibold text-gray-700 mb-4">Edit Data Invoice</h2>

    {{-- ✅ Notifikasi Error --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
            <strong>Terjadi kesalahan!</strong>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('invoiceOnline.update', $invoice->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- 🔹 Nama Pelanggan --}}
        <div>
            <label class="block text-gray-700 font-medium">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $invoice->nama_pelanggan) }}"
                class="w-full border rounded-lg p-2 mt-1" required>
        </div>

        {{-- 🔹 Tanggal Pesan --}}
        <div>
            <label class="block text-gray-700 font-medium">Tanggal Pesan</label>
            <input type="date" name="tanggal_pesan" 
                value="{{ old('tanggal_pesan', $invoice->tanggal_pesan ? \Carbon\Carbon::parse($invoice->tanggal_pesan)->format('Y-m-d') : '') }}"
                class="w-full border rounded-lg p-2 mt-1" required>
        </div>

        {{-- 🔹 Tanggal Mulai & Selesai --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-medium">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" 
                    value="{{ old('tanggal_mulai', $invoice->tanggal_mulai ? \Carbon\Carbon::parse($invoice->tanggal_mulai)->format('Y-m-d') : '') }}"
                    class="w-full border rounded-lg p-2 mt-1">
            </div>
            <div>
                <label class="block text-gray-700 font-medium">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" 
                    value="{{ old('tanggal_selesai', $invoice->tanggal_selesai ? \Carbon\Carbon::parse($invoice->tanggal_selesai)->format('Y-m-d') : '') }}"
                    class="w-full border rounded-lg p-2 mt-1">
            </div>
        </div>

        {{-- 🔹 Prioritas --}}
        <div>
            <label class="block text-gray-700 font-medium">Prioritas</label>
            <select name="prioritas" class="w-full border rounded-lg p-2 mt-1" required>
                <option value="Urgent" {{ $invoice->prioritas == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                <option value="Sedang" {{ $invoice->prioritas == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="Tidak Urgent" {{ $invoice->prioritas == 'Tidak Urgent' ? 'selected' : '' }}>Tidak Urgent</option>
            </select>
        </div>

        {{-- 🔹 Metode Pembayaran --}}
        <div>
            <label class="block text-gray-700 font-medium">Metode Pembayaran</label>
            <select name="metode_pembayaran" class="w-full border rounded-lg p-2 mt-1" required>
                <option value="Cash" {{ $invoice->metode_pembayaran == 'Cash' ? 'selected' : '' }}>Cash</option>
                <option value="BRI" {{ $invoice->metode_pembayaran == 'BRI' ? 'selected' : '' }}>BRI</option>
                <option value="BCA" {{ $invoice->metode_pembayaran == 'BCA' ? 'selected' : '' }}>BCA</option>
            </select>
        </div>

        {{-- 🔹 Status Pembayaran --}}
        <div>
            <label class="block text-gray-700 font-medium">Status Pembayaran</label>
            <select id="status_pembayaran" name="status_pembayaran" class="w-full border rounded-lg p-2 mt-1" required>
                <option value="DP" {{ $invoice->status_pembayaran == 'DP' ? 'selected' : '' }}>DP</option>
                <option value="Lunas" {{ $invoice->status_pembayaran == 'Lunas' ? 'selected' : '' }}>Lunas</option>
            </select>
        </div>

        {{-- 🔹 Jumlah DP --}}
        <div id="dp_section">
            <label class="block text-gray-700 font-medium">Jumlah DP (Rp)</label>
            <input type="number" id="dp_input" name="dp" value="{{ old('dp', $invoice->dp) }}"
                class="w-full border rounded-lg p-2 mt-1" placeholder="Masukkan nominal DP">
        </div>

        {{-- 🔹 Status Produksi --}}
        <div>
            <label class="block text-gray-700 font-medium">Status Produksi</label>
            <select name="status_produksi" class="w-full border rounded-lg p-2 mt-1" required>
                <option value="Belum Proses" {{ $invoice->status_produksi == 'Belum Proses' ? 'selected' : '' }}>Belum Proses</option>
                <option value="Proses" {{ $invoice->status_produksi == 'Proses' ? 'selected' : '' }}>Proses</option>
                <option value="Selesai" {{ $invoice->status_produksi == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="text-right pt-3">
            <button type="submit" 
                class="bg-[#bb3322] hover:bg-[#a22b1d] text-white px-6 py-2 rounded-lg shadow transition">
                💾 Update Invoice
            </button>
        </div>
    </form>
</div>

{{-- 🔧 Script logika tampil/sembunyikan kolom DP & otomatis jadi Rp 0 jika Lunas --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status_pembayaran');
        const dpSection = document.getElementById('dp_section');
        const dpInput = document.getElementById('dp_input');

        function toggleDP() {
            if (statusSelect.value === 'DP') {
                dpSection.style.display = 'block';
                dpInput.removeAttribute('readonly');
            } else {
                dpSection.style.display = 'block'; // tetap tampil tapi readonly
                dpInput.value = 0;
                dpInput.setAttribute('readonly', true);
            }
        }

        statusSelect.addEventListener('change', toggleDP);
        toggleDP(); // Jalankan saat halaman pertama kali dimuat
    });
</script>
@endsection
