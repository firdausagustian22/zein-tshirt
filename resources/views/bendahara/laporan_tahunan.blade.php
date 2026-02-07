@extends('layouts.bendahara_layout')

@section('content')


<div class="max-w-7xl mx-auto px-6 py-8 space-y-8 font-sans">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Laporan Keuangan Tahunan {{ $tahun }}
            </h1>
            <p class="text-slate-500 mt-1">
                Rekapitulasi performa keuangan bulanan
            </p>
        </div>

        <form method="GET" class="relative">
            <select name="tahun" onchange="this.form.submit()"
                class="w-48 bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 pr-10 text-sm font-bold focus:ring focus:ring-red-300 appearance-none">
                @for ($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" @selected($y == $tahun)>
                        Tahun {{ $y }}
                    </option>
                @endfor
            </select>
            <span class="absolute right-3 top-3 text-slate-400 text-xs">▼</span>
        </form>
    </div>

    {{-- ================= SUMMARY CARDS ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- SALDO AWAL --}}
<div class="bg-gradient-to-br from-indigo-600 to-indigo-800 p-5 rounded-2xl shadow-lg text-white relative overflow-hidden">
    <div class="absolute right-0 top-0 w-32 h-32 bg-white opacity-10 rounded-full"></div>
    <div class="relative">
        <p class="text-sm text-indigo-200 mb-1">Saldo Awal Tahun</p>
        <h3 class="text-3xl font-bold">
            Rp {{ number_format($saldoAwal) }}
        </h3>
        <span class="inline-flex mt-3 text-xs text-indigo-100 items-center gap-1">
            <i class="fas fa-history"></i>
            Akumulasi hingga 31 Des {{ $tahun - 1 }}
        </span>
    </div>
</div>


        {{-- TOTAL MASUK --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 w-24 h-24 bg-green-50 rounded-bl-full"></div>
            <div class="relative">
                <p class="text-sm text-slate-500 mb-1">Total Pemasukan</p>
                <h3 class="text-2xl font-bold text-green-600">
                    Rp {{ number_format($totalMasuk) }}
                </h3>
                <span class="inline-block mt-3 text-xs bg-green-50 text-green-700 px-2 py-1 rounded">
                    Akumulasi Setahun
                </span>
            </div>
        </div>

        {{-- TOTAL KELUAR --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
            <div class="absolute right-0 top-0 w-24 h-24 bg-red-50 rounded-bl-full"></div>
            <div class="relative">
                <p class="text-sm text-slate-500 mb-1">Total Pengeluaran</p>
                <h3 class="text-2xl font-bold text-red-600">
                    Rp {{ number_format($totalKeluar) }}
                </h3>
                <span class="inline-block mt-3 text-xs bg-red-50 text-red-700 px-2 py-1 rounded">
                    Akumulasi Setahun
                </span>
            </div>
        </div>

        {{-- SALDO AKHIR --}}
        <div class="bg-slate-900 p-5 rounded-2xl shadow-lg text-white relative overflow-hidden">
            <div class="absolute right-0 top-0 w-32 h-32 bg-white opacity-5 rounded-full"></div>
            <div class="relative">
                <p class="text-sm text-slate-400 mb-1">Saldo Akhir Tahun</p>
                <h3 class="text-3xl font-bold">
                    Rp {{ number_format($totalMasuk - $totalKeluar) }}
                </h3>
                <span class="inline-flex mt-3 text-xs text-slate-300 items-center gap-1">
                    <i class="fas fa-wallet"></i> Realtime Calculation
                </span>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-slate-800">Grafik Arus Kas Bulanan</h3>
        <div class="flex gap-4 text-xs font-medium">
            <span class="flex items-center gap-1">
                <span class="w-3 h-3 bg-green-500 rounded-full"></span> Masuk
            </span>
            <span class="flex items-center gap-1">
                <span class="w-3 h-3 bg-red-500 rounded-full"></span> Keluar
            </span>
        </div>
    </div>

    <!-- ⬇️ HEIGHT WAJIB -->
    <div class="relative h-64">
        <canvas id="cashflowChart"></canvas>
    </div>
</div>



    <div class="p-5 border-b border-slate-200 bg-slate-50 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <h3 class="font-bold text-slate-800">Rincian Per Bulan</h3>

    <div class="flex gap-3">
        <div class="relative">
            <input type="text" id="searchInput"
                onkeyup="filterTable()"
                placeholder="Cari bulan..."
                class="pl-9 pr-4 py-2 text-sm border border-slate-300 rounded-lg focus:ring-red-500 focus:border-red-500 outline-none w-40 focus:w-56 transition-all">
            <i class="fas fa-search absolute left-3 top-2.5 text-slate-400 text-sm"></i>
        </div>

        <a href="{{ route('bendahara.laporan.tahunan.export', ['tahun' => $tahun]) }}"
   class="bg-white border border-slate-300 hover:bg-slate-50 px-4 py-2 rounded-lg text-sm font-semibold shadow-sm flex items-center gap-2">
    <i class="fas fa-download text-green-600"></i> Export Excel
</a>

    </div>
</div>


    {{-- ================= TABLE ================= --}}
    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">

        <div class="p-5 border-b border-slate-200 bg-slate-50 flex justify-between items-center">
            <h3 class="font-bold text-slate-800"></h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600 uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Bulan</th>
                        <th class="px-6 py-4 text-right bg-green-50 text-green-700">Pemasukan</th>
                        <th class="px-6 py-4 text-right bg-red-50 text-red-700">Pengeluaran</th>
                        <th class="px-6 py-4 text-right">Surplus / Defisit</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach ($matrix as $row)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-bold text-slate-700">
                                {{ $row['bulan'] }}
                            </td>

                            <td class="px-6 py-4 text-right text-green-600 bg-green-50/30">
                                Rp {{ number_format(
                                    $row['in']['CASH'] +
                                    $row['in']['BRI'] +
                                    $row['in']['BCA']
                                ) }}
                            </td>

                            <td class="px-6 py-4 text-right text-red-600 bg-red-50/30">
                                Rp {{ number_format(
                                    $row['out']['CASH'] +
                                    $row['out']['BRI'] +
                                    $row['out']['BCA']
                                ) }}
                            </td>

                            <td class="px-6 py-4 text-right font-bold
                                {{ $row['total'] < 0 ? 'text-red-600' : 'text-green-600' }}">
                                Rp {{ number_format($row['total']) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot class="bg-slate-800 text-white font-bold">
                    <tr>
                        <td class="px-6 py-4 text-right">TOTAL AKHIR</td>
                        <td class="px-6 py-4 text-right text-green-400">
                            Rp {{ number_format($totalMasuk) }}
                        </td>
                        <td class="px-6 py-4 text-right text-red-400">
                            Rp {{ number_format($totalKeluar) }}
                        </td>
                        <td class="px-6 py-4 text-right text-yellow-400 text-lg">
                            Rp {{ number_format($totalMasuk - $totalKeluar) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('cashflowChart');
    if (!canvas) {
        console.error('Canvas cashflowChart tidak ditemukan');
        return;
    }

    const ctx = canvas.getContext('2d');

    // ✅ AMAN: langsung kirim matrix apa adanya
    const rawMatrix = @json($matrix);

    const labels = [];
    const masuk  = [];
    const keluar = [];

    Object.values(rawMatrix).forEach(row => {
        labels.push(row.bulan);

        masuk.push(
            Number(row.in?.CASH ?? 0) +
            Number(row.in?.BRI ?? 0) +
            Number(row.in?.BCA ?? 0)
        );

        keluar.push(
            Number(row.out?.CASH ?? 0) +
            Number(row.out?.BRI ?? 0) +
            Number(row.out?.BCA ?? 0)
        );
    });

    if (labels.length === 0) {
        console.error('Data grafik kosong');
        return;
    }

    // 🔒 Destroy chart lama (jika ada)
    if (window.cashflowChart instanceof Chart) {
        window.cashflowChart.destroy();
    }

    window.cashflowChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: masuk,
                    backgroundColor: '#22c55e',
                    borderRadius: 6
                },
                {
                    label: 'Pengeluaran',
                    data: keluar,
                    backgroundColor: '#ef4444',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    labels: {
                        font: { weight: 'bold' }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            return ctx.dataset.label + ': Rp ' +
                                ctx.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush





