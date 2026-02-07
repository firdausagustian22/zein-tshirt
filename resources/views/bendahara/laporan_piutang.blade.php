@extends('layouts.bendahara_layout')

@section('title', 'Laporan Piutang')
@section('header-title', 'Laporan Piutang')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 w-20 h-20 bg-red-50 rounded-bl-full -mr-4 -mt-4"></div>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Sisa Piutang (Unpaid)</p>
            <h3 class="text-2xl font-bold text-red-600">Rp {{ number_format($sisaPiutang, 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Masuk Tunai</p>
            <h3 class="text-2xl font-bold text-green-600">Rp {{ number_format($masukCash, 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Masuk Non Tunai</p>
            <h3 class="text-2xl font-bold text-blue-600">Rp {{ number_format($masukTransfer, 0, ',', '.') }}</h3>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm bg-slate-50">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Omzet Tagihan</p>
            <h3 class="text-2xl font-bold text-slate-700">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h3>
        </div>
    </div>

    <form method="GET" action="{{ route('bendahara.piutang') }}" class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6">
    <div class="flex flex-wrap items-center gap-4">
        <div class="flex flex-col gap-1">
            <label class="text-[10px] font-bold text-slate-500 uppercase">Periode Nota</label>
            <div class="flex items-center gap-2">
                <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="border rounded-lg p-2 text-sm">
                <span class="text-slate-400">-</span>
                <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="border rounded-lg p-2 text-sm">
            </div>
        </div>

        <div class="flex flex-col gap-1">
            <label class="text-[10px] font-bold text-slate-500 uppercase">Status Lunas</label>
            <select name="status" class="border rounded-lg p-2 text-sm w-40">
                <option value="all">Semua</option>
                <option value="belum_lunas" {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>
        </div>

        <div class="flex flex-col gap-1 flex-1 min-w-[200px]">
            <label class="text-[10px] font-bold text-slate-500 uppercase">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="No Nota / Nama..." class="border rounded-lg p-2 text-sm w-full">
        </div>

        <div class="flex items-center gap-2 mt-5">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-md">Terapkan</button>
            <a href="{{ route('bendahara.piutang') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg text-sm font-bold">Reset</a>
            <a href="{{ route('bendahara.piutang.export', request()->query()) }}" 
   class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2.5 rounded-lg text-sm font-bold shadow-md transition flex items-center justify-center gap-2">
    <i class="fas fa-file-excel"></i> Cetak
</a>
        </div>
    </div>
</form>

    <div class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-100 border-b border-slate-200 text-slate-600">
                <tr>
                    <th class="px-4 py-4 w-24">Tgl Nota</th>
                    <th class="px-4 py-4 w-32">No. Nota</th>
                    <th class="px-4 py-4">Customer</th>
                    <th class="px-4 py-4 text-right w-32 bg-slate-200/50">Tagihan</th>
                    <th class="px-4 py-4 text-right w-32 text-green-700 bg-green-50/50">Bayar Cash</th>
                    <th class="px-4 py-4 text-right w-32 text-blue-700 bg-blue-50/50">Non-Tunai</th>
                    <th class="px-4 py-4 text-right w-32 text-red-600 bg-red-50/50">Sisa Piutang</th>
                    <th class="px-4 py-4 text-center w-24">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($invoices as $item)
                    @php
    $dibayar = $item->total_bayar ?? 0;
    $sisa    = $item->total - $dibayar;
    $isLunas = $sisa <= 0;
@endphp
                    <tr class="hover:bg-slate-50 transition border-b border-slate-50 last:border-0">
                        <td class="px-4 py-3 font-mono text-slate-500">{{ \Carbon\Carbon::parse($item->tanggal_pesan)->format('d/m/y') }}</td>
                        <td class="px-4 py-3 font-bold text-[#bb3322]">{{ $item->invoice_number }}</td>
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $item->nama_pelanggan }}</td>
                        <td class="px-4 py-3 text-right font-mono text-slate-600 bg-slate-200/10">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-mono text-green-600">Rp {{ number_format($item->payments->where('metode','Cash')->sum('jumlah'),0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-mono text-blue-600">Rp {{ number_format($item->payments->whereIn('metode',['BRI','BCA','QRIS','TRANSFER'])->sum('jumlah'),0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-bold font-mono text-red-600 bg-red-50/20">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $isLunas ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }} border uppercase">
                                {{ $isLunas ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-8 text-slate-400 italic">Data tidak ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-slate-800 text-white font-bold text-xs uppercase">
                <tr>
                    <td colspan="3" class="px-4 py-4 text-right">Grand Total</td>
                    <td class="px-4 py-4 text-right">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</td>
                    <td class="px-4 py-4 text-right text-green-300">Rp {{ number_format($masukCash, 0, ',', '.') }}</td>
                    <td class="px-4 py-4 text-right text-blue-300">Rp {{ number_format($masukTransfer, 0, ',', '.') }}</td>
                    <td class="px-4 py-4 text-right text-red-300 bg-slate-900">Rp {{ number_format($sisaPiutang, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        // --- MODAL LOGIC ---
        let currentInvId = null;

        function openModal(id, customer, invoice, sisa) {
    currentInvId = id;
    document.getElementById('modalCustomer').innerText = customer;
    document.getElementById('modalInvoice').innerText = `No. ${invoice}`;
    document.getElementById('modalSisa').innerText = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(sisa);
    document.getElementById('payAmount').value = ''; 
    
    const modal = document.getElementById('paymentModal');
    modal.classList.remove('hidden');
}

        function closeModal() {
            const modal = document.getElementById('paymentModal');
            modal.classList.add('hidden');
        }

        function renderTable() {
        document.querySelector('form').submit(); 
    }

    </script>
@endpush