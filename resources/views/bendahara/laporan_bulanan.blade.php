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

{{-- ================= FILTER + ACTION ================= --}}
<div class="bg-white p-4 rounded-xl shadow mb-6 border flex flex-col md:flex-row md:items-end md:justify-between gap-4">

    {{-- FILTER FORM --}}
    <form method="GET" class="flex gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Tanggal Awal</label>
            <input type="date" name="tanggal_awal"
                   value="{{ $awal->format('Y-m-d') }}"
                   class="border rounded-lg p-2 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir"
                   value="{{ $akhir->format('Y-m-d') }}"
                   class="border rounded-lg p-2 text-sm">
        </div>

        <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm">
            Terapkan
        </button>
    </form>

    {{-- ACTION BUTTON --}}
    <div class="flex gap-2">
        <a href="{{ route('bendahara.laporan-bulanan.export-excel', [
                'tanggal_awal' => $awal->format('Y-m-d'),
                'tanggal_akhir' => $akhir->format('Y-m-d')
            ]) }}"
           class="inline-flex items-center gap-2 px-4 py-2
                  border border-gray-300 rounded-lg
                  text-sm font-semibold text-gray-700
                  bg-white hover:bg-gray-50 transition">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 text-green-600" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/>
            </svg>
            Export Excel
        </a>
    </div>

</div>



{{-- ================= MATRIX TABLE ================= --}}
<div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
<div class="overflow-x-auto">
<table class="min-w-full divide-y divide-gray-200 border-collapse">

<thead class="bg-gray-800 text-white">
<tr>
    {{-- Sticky tanggal --}}
    <th rowspan="2"
        class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider
               sticky left-0 bg-gray-900 z-20 border-r border-gray-600 w-36">
        Tanggal
    </th>

    {{-- Pemasukan --}}
    <th colspan="3"
        class="px-4 py-2 text-center text-xs font-bold uppercase tracking-wider
               bg-green-800 border-r border-green-700">
        Pemasukan (Masuk)
    </th>

    {{-- Pengeluaran --}}
    <th colspan="3"
        class="px-4 py-2 text-center text-xs font-bold uppercase tracking-wider
               bg-red-800 border-r border-red-700">
        Pengeluaran (Keluar)
    </th>

    {{-- Total --}}
    <th rowspan="2"
        class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider
               bg-gray-900 w-40">
        Total Harian
    </th>
</tr>

<tr>
    {{-- Sub header pemasukan --}}
    @foreach (['CASH','BRI','BCA'] as $m)
        <th class="px-4 py-2 text-right text-xs font-medium uppercase
                   bg-green-900 text-green-100 border-r border-green-800 w-32">
            {{ $m }}
        </th>
    @endforeach

    {{-- Sub header pengeluaran --}}
    @foreach (['CASH','BRI','BCA'] as $m)
        <th class="px-4 py-2 text-right text-xs font-medium uppercase
                   bg-red-900 text-red-100 border-r border-red-800 w-32">
            {{ $m }}
        </th>
    @endforeach
</tr>
</thead>

<tbody class="bg-white divide-y divide-gray-200">

@foreach ($matrix as $row)
<tr class="hover:bg-gray-50 transition">

    {{-- TANGGAL --}}
    <td class="px-4 py-3 text-sm font-semibold text-gray-900
               sticky left-0 bg-white border-r border-gray-200 z-10">
        {{ $row['tanggal'] }}
    </td>

    {{-- PEMASUKAN --}}
    @foreach (['CASH','BRI','BCA'] as $m)
        <td class="px-4 py-3 text-right text-sm text-green-600 bg-green-50/20">
            {{ $row['in'][$m] > 0 ? number_format($row['in'][$m],0,',','.') : '-' }}
        </td>
    @endforeach

    {{-- PENGELUARAN --}}
    @foreach (['CASH','BRI','BCA'] as $m)
        <td class="px-4 py-3 text-right text-sm text-red-600 bg-red-50/20">
            {{ $row['out'][$m] > 0 ? number_format($row['out'][$m],0,',','.') : '-' }}
        </td>
    @endforeach

    {{-- TOTAL HARIAN --}}
    <td class="px-4 py-3 text-right text-sm font-bold
        {{ $row['total'] < 0 ? 'text-red-600' : 'text-blue-600' }} bg-gray-50">
        Rp {{ number_format($row['total'],0,',','.') }}
    </td>
</tr>
@endforeach

</tbody>
<tfoot class="bg-gray-900 text-white font-bold">
@php
    $sumIn  = ['CASH'=>0,'BRI'=>0,'BCA'=>0];
    $sumOut = ['CASH'=>0,'BRI'=>0,'BCA'=>0];

    foreach ($matrix as $row) {
        foreach (['CASH','BRI','BCA'] as $m) {
            $sumIn[$m]  += $row['in'][$m];
            $sumOut[$m] += $row['out'][$m];
        }
    }

    $grandTotal =
        array_sum($sumIn) - array_sum($sumOut);
@endphp

<tr>
    {{-- LABEL --}}
    <td class="px-4 py-3 text-left sticky left-0 bg-gray-900 border-r border-gray-700">
        TOTAL
    </td>

    {{-- TOTAL PEMASUKAN --}}
    @foreach (['CASH','BRI','BCA'] as $m)
        <td class="px-4 py-3 text-right text-green-400">
            {{ number_format($sumIn[$m],0,',','.') }}
        </td>
    @endforeach

    {{-- TOTAL PENGELUARAN --}}
    @foreach (['CASH','BRI','BCA'] as $m)
        <td class="px-4 py-3 text-right text-red-400">
            {{ number_format($sumOut[$m],0,',','.') }}
        </td>
    @endforeach

    {{-- NET TOTAL --}}
    <td class="px-4 py-3 text-right text-lg
        {{ $grandTotal < 0 ? 'text-red-400' : 'text-blue-400' }}">
        Rp {{ number_format($grandTotal,0,',','.') }}
    </td>
</tr>
</tfoot>

</table>
</div>
</div>



@endsection
