@extends('layouts.bendahara_layout')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8 space-y-8">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard Bendahara</h1>
            <p class="text-sm text-slate-500">
                Ringkasan keuangan & cashflow
                <span class="ml-2 text-slate-400">
                    ({{ $startDate->translatedFormat('d M Y') }}
                    – {{ $endDate->translatedFormat('d M Y') }})
                </span>
            </p>
        </div>

    </div>

    {{-- ================= SUMMARY CARD ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

    {{-- TOTAL PENDAPATAN --}}
    <div class="bg-white border rounded-xl p-5 shadow-sm">
        <p class="text-sm text-slate-500">Total Pendapatan</p>
        <h2 class="text-2xl font-bold text-green-600 mt-2">
            Rp {{ number_format($pendapatanHariIni ?? 0, 0, ',', '.') }}
        </h2>
    </div>

    {{-- TOTAL PENGELUARAN --}}
    <div class="bg-white border rounded-xl p-5 shadow-sm">
        <p class="text-sm text-slate-500">Total Pengeluaran</p>
        <h2 class="text-2xl font-bold text-red-600 mt-2">
            Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}
        </h2>
        <p class="text-xs text-slate-400 mt-1">
            7 hari terakhir
        </p>
    </div>

    {{-- TOTAL PIUTANG --}}
    <div class="bg-white border rounded-xl p-5 shadow-sm">
        <p class="text-sm text-slate-500">Total Piutang</p>
        <h2 class="text-2xl font-bold text-orange-600 mt-2">
            Rp {{ number_format($totalPiutang ?? 0, 0, ',', '.') }}
        </h2>
    </div>

    {{-- CASH BERSIH --}}
    <div class="bg-white border rounded-xl p-5 shadow-sm">
        <p class="text-sm text-slate-500">Cash Bersih</p>
        <h2 class="text-2xl font-bold text-emerald-600 mt-2">
            Rp {{ number_format(($pendapatanHariIni - $totalPengeluaran) ?? 0, 0, ',', '.') }}
        </h2>
    </div>

</div>


    {{-- ================= RINCIAN + GRAFIK ================= --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ================= RINCIAN CASHFLOW ================= --}}
    <div class="bg-white border rounded-xl p-6 shadow-sm">
        <h3 class="font-semibold text-lg mb-4 text-slate-700">
            Rincian Cashflow
        </h3>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span>Total Pendapatan</span>
                <strong class="text-green-600">
                    Rp {{ number_format($pendapatanHariIni ?? 0, 0, ',', '.') }}
                </strong>
            </div>

            <div class="flex justify-between">
                <span>Total Pengeluaran</span>
                <strong class="text-red-600">
                    Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}
                </strong>
            </div>

            <hr>

            <div class="flex justify-between text-base">
                <span class="font-semibold">Cash Bersih</span>
                <strong class="text-emerald-600">
                    Rp {{ number_format(($pendapatanHariIni - $totalPengeluaran) ?? 0, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

    {{-- ================= BAR CHART CASHFLOW ================= --}}
<div class="bg-white border rounded-xl p-6 shadow-sm lg:col-span-2">
    <h3 class="font-semibold text-lg mb-2 text-slate-700">
        Grafik Cashflow
    </h3>
    <p class="text-xs text-slate-400 mb-3">
        Perbandingan pemasukan & pengeluaran 7 hari terakhir
    </p>

    <div style="height:260px">
        <canvas id="cashflowChart"></canvas>


    </div>
</div>

</div>



    {{-- ================= TRANSAKSI ================= --}}
    <div class="bg-white shadow rounded-xl p-6 border border-gray-100">
        <h3 class="font-semibold text-lg mb-4 text-gray-700">
            Daftar Transaksi
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm border border-gray-200 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-3 py-2 text-left">Waktu</th>
                        <th class="px-3 py-2 text-left">Kode</th>
                        <th class="px-3 py-2 text-left">Customer</th>
                        <th class="px-3 py-2 text-center">Tipe</th>
                        <th class="px-3 py-2 text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksiHariIni as $trx)
                        <tr class="border-t">
                            <td class="px-3 py-2">
                                {{ \Carbon\Carbon::parse($trx['waktu'])->format('d M H:i') }}
                            </td>
                            <td class="px-3 py-2">{{ $trx['kode'] }}</td>
                            <td class="px-3 py-2">{{ $trx['nama'] }}</td>
                            <td class="px-3 py-2 text-center">
                                <span class="px-2 py-1 rounded text-xs
    @if($trx['tipe'] === 'DP')
        bg-yellow-100 text-yellow-700
    @elseif($trx['tipe'] === 'PELUNASAN')
        bg-green-100 text-green-700
    @else
        bg-blue-100 text-blue-700
    @endif
">
    {{ $trx['tipe'] }}
</span>

                            </td>
                            <td class="px-3 py-2 text-right font-semibold">
                                Rp {{ number_format($trx['jumlah'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">
                                Tidak ada transaksi pada periode ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('cashflowChart');

if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
    {
        label: 'Pemasukan',
        data: @json($chartMasukData),
        backgroundColor: '#22c55e',
        borderRadius: 6,
        barThickness: 18
    },
    {
        label: 'Pengeluaran',
        data: @json($chartKeluarData),
        backgroundColor: '#ef4444',
        borderRadius: 6,
        barThickness: 18
    }
]

        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}
</script>


@endsection
