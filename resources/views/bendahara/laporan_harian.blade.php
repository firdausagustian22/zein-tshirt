@extends('layouts.bendahara_layout')

@section('title', 'Laporan Harian')
@section('header-title', 'Laporan Harian')

@section('content')

@php
    $today     = now()->format('Y-m-d');
    $weekStart = now()->startOfWeek()->format('Y-m-d');
    $weekEnd   = now()->endOfWeek()->format('Y-m-d');

    $isHariIni = request('tanggal_awal') === $today
        && request('tanggal_akhir') === $today;

    $isMingguIni = request('tanggal_awal') === $weekStart
        && request('tanggal_akhir') === $weekEnd;
@endphp


{{-- ================= MODAL PENGELUARAN ================= --}}
<div id="modalPengeluaran" class="hidden fixed inset-0 bg-black/40 flex justify-center items-center z-50">
    <div class="bg-white w-[420px] rounded-xl shadow-xl p-6">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-red-600">Catat Pengeluaran</h2>
            <button onclick="document.getElementById('modalPengeluaran').classList.add('hidden')">✖</button>
        </div>

        <form method="POST" action="{{ route('bendahara.pengeluaran.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- Tanggal --}}
            <label class="text-sm font-semibold">Tanggal</label>
            <input type="date" name="tanggal" value="{{ now()->format('Y-m-d') }}" class="w-full border rounded-lg p-2 mb-3">

            {{-- Keterangan --}}
            <label class="text-sm font-semibold">Keterangan / Keperluan</label>
            <input type="text" name="keterangan" placeholder="Contoh: Beli bensin, Token listrik..." class="w-full border rounded-lg p-2 mb-3">

            {{-- Metode --}}
            <label class="text-sm font-semibold">Metode Pembayaran</label>
            <select name="metode_pembayaran" class="w-full border rounded-lg p-2 mb-3">
                <option value="Cash">💵 Cash</option>
                <option value="BCA">🏦 BCA</option>
                <option value="BRI">🏦 BRI</option>
            </select>

            {{-- Nominal --}}
            <label class="text-sm font-semibold">Nominal (Rp)</label>
            <input type="number" name="nominal" class="w-full border rounded-lg p-2 mb-3" value="0">

            {{-- File --}}
            <label class="text-sm font-semibold">Bukti Nota (opsional)</label>
            <input type="file" name="bukti" class="w-full border rounded-lg p-2 mb-3">

            <div class="flex justify-between">
                <button type="button" onclick="document.getElementById('modalPengeluaran').classList.add('hidden')" class="px-4 py-2 bg-gray-200 rounded-lg">Batal</button>
                <button class="px-4 py-2 bg-red-600 text-white rounded-lg">Simpan Data</button>
            </div>

        </form>
    </div>
</div>


{{-- ================= TOP SUMMARY + BUTTON ================= --}}
<div class="flex justify-between items-center mb-4">

    {{-- KIRI (kosong / judul / nanti bisa diisi) --}}
    <div></div>

    {{-- KANAN: EXPORT + CATAT --}}
    <div class="flex gap-2">
        {{-- EXPORT EXCEL --}}
        <a href="{{ route('bendahara.harian.export', request()->query()) }}"
           class="px-4 py-2 bg-green-600 text-white rounded-lg shadow flex items-center gap-2">
            📥 Export Excel
        </a>

        {{-- CATAT PENGELUARAN --}}
        <button
            onclick="document.getElementById('modalPengeluaran').classList.remove('hidden')"
            class="px-4 py-2 bg-red-600 text-white rounded-lg shadow">
            + Catat Pengeluaran
        </button>
    </div>

</div>




<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    {{-- SALDO AKHIR REALTIME --}}
    <div class="bg-[#0C0F19] text-white p-6 rounded-xl shadow-lg relative overflow-hidden">
        <h3 class="text-xs opacity-70">SALDO AKHIR REALTIME</h3>
        <p class="text-4xl font-bold mt-2">Rp {{ number_format($totalHarian, 0, ',', '.') }}</p>

        <div class="mt-4 bg-white/10 rounded-full h-10 flex items-center px-3 text-sm">
            <span class="w-3 h-3 rounded-full bg-green-400 mr-2"></span>
            Data sinkron
        </div>
    </div>

    {{-- TOTAL DEBIT --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-xs text-gray-600 uppercase tracking-wide">Total Debit (Masuk)</h3>
        <div class="flex items-center gap-2 mt-2">
            <div class="w-7 h-7 rounded-full flex items-center justify-center bg-green-100 text-green-600">
                <i class="fas fa-arrow-down"></i>
            </div>
            <p class="text-3xl font-bold text-green-600">Rp {{ number_format($harianDebit, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- TOTAL KREDIT --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-xs text-gray-600 uppercase tracking-wide">Total Kredit (Keluar)</h3>
        <div class="flex items-center gap-2 mt-2">
            <div class="w-7 h-7 rounded-full flex items-center justify-center bg-red-100 text-red-500">
                <i class="fas fa-arrow-up"></i>
            </div>
            <p class="text-3xl font-bold text-red-500">Rp {{ number_format($harianKredit, 0, ',', '.') }}</p>
        </div>
    </div>

</div>


{{-- ================= FILTER BAR ================= --}}
<form method="GET" action="{{ route('bendahara.harian') }}" class="bg-white p-4 rounded-xl shadow mb-6 border">

    {{-- Quick Buttons --}}
     <div class="flex flex-wrap gap-3 mb-4">

    {{-- HARI INI --}}
    <a href="{{ route('bendahara.harian', [
        'tanggal_awal' => $today,
        'tanggal_akhir' => $today
    ]) }}"
       class="px-4 py-2 rounded-md shadow font-semibold
       {{ $isHariIni
            ? 'bg-[#bb3322] text-white'
            : 'bg-gray-100 text-primary border border-primary'
       }}">
        Hari Ini
    </a>

    {{-- MINGGU INI --}}
    <a href="{{ route('bendahara.harian', [
        'tanggal_awal' => $weekStart,
        'tanggal_akhir' => $weekEnd
    ]) }}"
       class="px-4 py-2 rounded-md shadow font-semibold
       {{ $isMingguIni
            ? 'bg-[#bb3322] text-white'
            : 'bg-gray-100 text-primary border border-primary'
       }}">
        Minggu Ini
    </a>

</div>


    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">

        {{-- Tanggal Awal --}}
        <div>
            <label class="font-semibold text-gray-700">Tanggal Awal</label>
            <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="w-full border rounded-lg p-2 mt-1">
        </div>

        {{-- Tanggal Akhir --}}
        <div>
            <label class="font-semibold text-gray-700">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="w-full border rounded-lg p-2 mt-1">
        </div>

        {{-- Metode Pembayaran --}}
        <div>
            <label class="font-semibold text-gray-700">Metode Pembayaran</label>
            <div class="flex gap-3 mt-2">
                @foreach (['Cash', 'BRI', 'BCA', 'Transfer'] as $metode)
                    <label class="flex items-center gap-1 text-gray-600">
                        <input type="checkbox" name="metode[]" value="{{ $metode }}" {{ in_array($metode, request('metode', [])) ? 'checked' : '' }}>
                        {{ $metode }}
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Search --}}
        <div>
            <label class="font-semibold text-gray-700">Cari Data</label>
            <input type="text" name="search" value="{{ request('search') }}" class="w-full border rounded-lg p-2 mt-1" placeholder="No Inv / Nama Pelanggan...">
        </div>

    </div>

    <div class="mt-4 text-right">
        <button class="px-4 py-2 bg-primary text-white rounded-md shadow">Terapkan Filter</button>
    </div>

</form>


{{-- ================= LIST TRANSAKSI ================= --}}
<div class="space-y-6">

@foreach ($harianData as $tanggal => $rows)

    {{-- ================= HEADER TANGGAL ================= --}}
    <div class="bg-white p-4 rounded-xl shadow border">

        <div class="flex items-center gap-4 mb-4">
            <div class="flex flex-col items-center">
                <div class="bg-red-200 text-red-600 font-bold px-3 py-1 rounded-xl">
                    {{ \Carbon\Carbon::parse($tanggal)->format('M') }}
                </div>
                <h2 class="text-3xl font-bold mt-1">
                    {{ \Carbon\Carbon::parse($tanggal)->format('d') }}
                </h2>
            </div>

            <div>
                <h3 class="text-lg font-bold">
                    {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                </h3>
                <p class="text-sm text-gray-600">
                    {{ count($rows) }} Transaksi
                </p>
            </div>

            @php
                $totalMasuk  = collect($rows)->sum('debit');
                $totalKeluar = collect($rows)->sum('kredit');
            @endphp

            <div class="ml-auto flex gap-6 text-sm font-semibold">
                <span class="text-green-600">
                    Masuk: Rp {{ number_format($totalMasuk, 0, ',', '.') }}
                </span>
                <span class="text-red-500">
                    Keluar: Rp {{ number_format($totalKeluar, 0, ',', '.') }}
                </span>
            </div>
        </div>

        <hr class="mb-4">

        {{-- HEADER TABEL --}}
        <div class="grid grid-cols-6 font-bold text-gray-700 bg-gray-100 px-4 py-3 rounded-lg border mb-2 text-sm">
            <div>NO INV</div>
            <div>KETERANGAN</div>
            <div>METODE</div>
            <div class="text-right">DEBIT</div>
            <div class="text-right">KREDIT</div>
            <div class="text-right">SALDO</div>
        </div>

        {{-- ROWS TRANSAKSI --}}
        <div class="space-y-2">
            @foreach ($rows as $trx)
                <div class="grid grid-cols-6 items-center px-4 py-2 border-b text-sm">

                    {{-- No Inv --}}
                    <div class="font-bold text-blue-600">
                        {{ $trx['no_inv'] ?? '-' }}
                    </div>

                    {{-- Keterangan --}}
                    <div>
                        <p class="font-semibold">{{ $trx['keterangan'] }}</p>
                        @if ($trx['badge'] === 'saldo_awal')
                        <span class="text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded">
                        Saldo Awal
                        </span>
                        @endif
                        @if ($trx['badge'] === 'offline')
                            <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded">Offline</span>
                        @elseif ($trx['badge'] === 'dp')
                            <span class="text-xs bg-yellow-100 text-yellow-600 px-2 py-1 rounded">DP Online</span>
                        @elseif ($trx['badge'] === 'lunas')
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">Lunas Online</span>
                        @elseif ($trx['badge'] === 'operasional')
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded">Operasional</span>
                        @endif
                    </div>

                    {{-- Metode --}}
                    <div>{{ $trx['metode'] }}</div>

                    {{-- Debit --}}
                    <div class="text-right font-bold text-green-600">
                        {{ $trx['debit'] ? 'Rp '.number_format($trx['debit'], 0, ',', '.') : '-' }}
                    </div>

                    {{-- Kredit --}}
                    <div class="text-right font-bold text-red-500">
                        {{ $trx['kredit'] ? 'Rp '.number_format($trx['kredit'], 0, ',', '.') : '-' }}
                    </div>

                    {{-- Saldo --}}
                    <div class="text-right font-semibold">
                        Rp {{ number_format($trx['saldo'], 0, ',', '.') }}
                    </div>

                </div>
            @endforeach
        </div>

    </div>

@endforeach

</div>


</div>

@endsection
