@extends('layouts.admin_layout')

@section('content')
<div class="p-6 bg-white shadow rounded-2xl">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-700">Daftar Invoice Online</h2>
        <a href="{{ route('invoiceOnline.create') }}" 
           class="bg-[#bb3322] hover:bg-[#a22b1d] text-white px-4 py-2 rounded-lg shadow">
            + Tambah Invoice
        </a>
    </div>

    {{-- 🔍 FILTER SECTION --}}
    <div class="bg-gray-50 border rounded-lg p-4 mb-4">
        <form id="filterForm" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Nomor Invoice</label>
                <input type="text" name="invoice_number" value="{{ request('invoice_number') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm" 
                       placeholder="Cari Nomor Invoice">
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" value="{{ request('nama_pelanggan') }}"
                       class="w-full border rounded-md px-3 py-2 text-sm" 
                       placeholder="Cari Nama Pelanggan">
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Status Pembayaran</label>
                <select name="status_pembayaran" class="w-full border rounded-md px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="DP" {{ request('status_pembayaran') == 'DP' ? 'selected' : '' }}>DP</option>
                    <option value="Lunas" {{ request('status_pembayaran') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Prioritas</label>
                <select name="prioritas" class="w-full border rounded-md px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="Urgent" {{ request('prioritas') == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                    <option value="Sedang" {{ request('prioritas') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="Tidak Urgent" {{ request('prioritas') == 'Tidak Urgent' ? 'selected' : '' }}>Tidak Urgent</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-600 text-sm font-medium mb-1">Status Produksi</label>
                <select name="status_produksi" class="w-full border rounded-md px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    <option value="Belum Proses" {{ request('status_produksi') == 'Belum Proses' ? 'selected' : '' }}>Belum Proses</option>
                    <option value="Proses" {{ request('status_produksi') == 'Proses' ? 'selected' : '' }}>Proses</option>
                    <option value="Selesai" {{ request('status_produksi') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </form>

        <div class="text-right mt-3">
            <a href="{{ route('invoiceOnline.index') }}" 
               class="bg-gray-400 hover:bg-gray-500 text-white text-sm px-3 py-2 rounded-lg shadow">
                Reset Filter
            </a>
        </div>
    </div>

    {{-- 🔹 TABLE --}}
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 border w-8"></th>
                    <th class="px-4 py-2 border">Nomor Invoice</th>
                    <th class="px-4 py-2 border">Nama Pelanggan</th>
                    <th class="px-4 py-2 border">Tanggal Mulai</th>
                    <th class="px-4 py-2 border">Tanggal Selesai</th>
                    <th class="px-4 py-2 border">Status Pembayaran</th>
                    <th class="px-4 py-2 border">Prioritas</th>
                    <th class="px-4 py-2 border">Status Produksi</th>
                    <th class="px-4 py-2 border text-right">DP (Rp)</th>
                    <th class="px-4 py-2 border text-right">Total (Rp)</th>
                    <th class="px-4 py-2 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $invoice)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-2 border text-center">
                        <button onclick="toggleDetail({{ $invoice->id }})" 
                           class="text-[#bb3322] hover:text-[#a22b1d]" id="toggle-icon-{{ $invoice->id }}">
                            ▼
                        </button>
                    </td>
                    <td class="px-4 py-2 border font-semibold" style="color:#bb3322;">
                        {{ $invoice->invoice_number }}
                    </td>

                    <td class="px-4 py-2 border">{{ $invoice->nama_pelanggan }}</td>
                    <td class="px-4 py-2 border">{{ $invoice->tanggal_mulai ?? '-' }}</td>
                    <td class="px-4 py-2 border">{{ $invoice->tanggal_selesai ?? '-' }}</td>
                    <td class="px-4 py-2 border text-center">
                        <span class="px-2 py-1 rounded-full text-white text-sm 
                            {{ $invoice->status_pembayaran == 'Lunas' ? 'bg-green-600' : 'bg-yellow-500' }}">
                            {{ $invoice->status_pembayaran }}
                        </span>
                    </td>
                    <td class="px-4 py-2 border text-center">
                        <span class="inline-block px-3 py-1 rounded-full text-white text-sm font-medium 
                            {{ $invoice->prioritas == 'Urgent' ? 'bg-red-600' : 
                               ($invoice->prioritas == 'Sedang' ? 'bg-yellow-500' : 'bg-green-600') }}">
                            {{ $invoice->prioritas }}
                        </span>
                    </td>
                    <td class="px-4 py-2 border text-center">
                        <span class="inline-block px-3 py-1 rounded-full text-white text-sm font-medium whitespace-nowrap
                            {{ $invoice->status_produksi == 'Belum Proses' ? 'bg-red-600' :
                               ($invoice->status_produksi == 'Proses' ? 'bg-yellow-500' : 'bg-green-600') }}">
                            {{ $invoice->status_produksi }}
                        </span>
                    </td>
                    <td class="px-4 py-2 border text-right font-semibold">
                        Rp{{ number_format($invoice->dp ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-2 border text-right font-semibold">
                        Rp{{ number_format($invoice->total ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-2 border text-center">
                        <div class="flex gap-2 justify-center">
                            <a href="{{ route('invoiceOnline.show', $invoice->id) }}" 
                               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1 rounded-lg text-sm">
                                👁️
                            </a>
                            <a href="{{ route('invoiceOnline.edit', $invoice->id) }}" 
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg text-sm">
                                ✏️
                            </a>
                            <a href="{{ route('invoiceOnline.invoiceOnline.print', $invoice->id) }}" target="_blank"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-sm">
                                🧾
                            </a>
                        </div>
                    </td>
                </tr>

                {{-- Detail Row --}}
                <tr id="detail-{{ $invoice->id }}" class="hidden bg-gray-50">
                    <td colspan="11" class="p-4 border-t border-gray-200">
                        @if ($invoice->items->count() > 0)
                        <div class="overflow-hidden rounded-lg border border-gray-200">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-100 text-gray-700">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Deskripsi Produk</th>
                                        <th class="px-4 py-2 text-left">Kuantitas</th>
                                        <th class="px-4 py-2 text-left">Harga</th>
                                        <th class="px-4 py-2 text-left">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($invoice->items as $item)
                                    <tr>
                                        <td class="px-4 py-2 border-t">{{ $item->deskripsi_produk }}</td>
                                        <td class="px-4 py-2 border-t">{{ $item->qty }}</td>
                                        <td class="px-4 py-2 border-t">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2 border-t">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <p class="text-gray-500 italic">Tidak ada item produk</p>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center py-4 text-gray-500 italic">
                        Belum ada data invoice
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- JS --}}
<script>
function toggleDetail(id) {
    const row = document.getElementById('detail-' + id);
    const icon = document.getElementById('toggle-icon-' + id);
    if (row.classList.contains('hidden')) {
        row.classList.remove('hidden');
        icon.textContent = '▲';
    } else {
        row.classList.add('hidden');
        icon.textContent = '▼';
    }
}

// 🔄 Filter otomatis saat input berubah
document.querySelectorAll('#filterForm input, #filterForm select').forEach(el => {
    el.addEventListener('change', () => {
        document.getElementById('filterForm').submit();
    });
});
</script>
@endsection
