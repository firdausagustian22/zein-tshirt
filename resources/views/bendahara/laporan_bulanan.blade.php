@extends('layouts.bendahara_layout')

@section('title', 'Laporan Bulanan')
@section('header-title', 'Laporan Bulanan')

@section('content')

{{-- ================= SUMMARY ================= --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <div class="bg-[#0C0F19] text-white p-6 rounded-xl shadow">
        <h3 class="text-xs opacity-70">NET CASH FLOW</h3>
        <p class="text-3xl font-bold mt-2">
            Rp {{ number_format($totalMasuk - $totalKeluar, 0, ',', '.') }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-xs text-gray-500 uppercase">Total Masuk</h3>
        <p class="text-2xl font-bold text-green-600 mt-2">
            Rp {{ number_format($totalMasuk, 0, ',', '.') }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-xs text-gray-500 uppercase">Total Keluar</h3>
        <p class="text-2xl font-bold text-red-500 mt-2">
            Rp {{ number_format($totalKeluar, 0, ',', '.') }}
        </p>
    </div>

</div>

{{-- ================= FILTER ================= --}}
<form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 border">
    <div class="flex gap-3">
        <input type="date" name="tanggal_awal"
               value="{{ $awal->format('Y-m-d') }}"
               class="border rounded-lg p-2">

        <input type="date" name="tanggal_akhir"
               value="{{ $akhir->format('Y-m-d') }}"
               class="border rounded-lg p-2">

        <button class="px-4 py-2 bg-primary text-white rounded-lg">
            Terapkan
        </button>
    </div>
</form>


{{-- ================= MATRIX TABLE ================= --}}
<div class="bg-white rounded-xl shadow border overflow-x-auto">
<table class="min-w-full text-sm border">

<thead class="bg-gray-800 text-white">
<tr>
    <th class="px-3 py-2">Bulan</th>
    <th class="px-3 py-2">Keterangan</th>
    <th class="px-3 py-2">Metode</th>
    <th class="px-3 py-2 text-right">Debit</th>
    <th class="px-3 py-2 text-right">Kredit</th>
    <th class="px-3 py-2 text-right">Saldo</th>
</tr>
</thead>

<tbody>
@foreach ($laporan as $bulan)
    {{-- PEMASUKAN --}}
    @foreach ($laporan as $bulan)

    {{-- PEMASUKAN --}}
    @foreach (['CASH','BRI','BCA'] as $i => $m)
    <tr class="border-b">
        <td class="px-3 py-2 font-semibold">
            {{ $i == 0 ? $bulan['bulan'] : '' }}
        </td>
        <td class="px-3 py-2">PEMASUKAN</td>
        <td class="px-3 py-2">{{ $m }}</td>
        <td class="px-3 py-2 text-right text-green-600">
            {{ number_format($bulan['pemasukan'][$m],0,',','.') }}
        </td>
        <td class="px-3 py-2 text-right">-</td>
        <td class="px-3 py-2 text-right font-semibold">
            {{ $i == 0 ? number_format(array_sum($bulan['pemasukan']),0,',','.') : '' }}
        </td>
    </tr>
    @endforeach

    {{-- PENGELUARAN --}}
    @foreach (['CASH','BRI','BCA'] as $i => $m)
    <tr class="border-b bg-gray-50">
        <td></td>
        <td class="px-3 py-2">PENGELUARAN</td>
        <td class="px-3 py-2">{{ $m }}</td>
        <td class="px-3 py-2">-</td>
        <td class="px-3 py-2 text-right text-red-600">
            {{ number_format($bulan['pengeluaran'][$m],0,',','.') }}
        </td>
        <td class="px-3 py-2 text-right font-semibold">
            {{ $i == 0 ? number_format(array_sum($bulan['pengeluaran']),0,',','.') : '' }}
        </td>
    </tr>
    @endforeach

@endforeach
@endforeach
</tbody>

</table>
</div>


@endsection
