@extends('layouts.admin_layout')

@section('title', 'Dashboard')
@section('header-title', 'Dashboard')

@section('content')
<div class="p-6 space-y-6">

    {{-- ===== TOP SUMMARY CARDS ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        {{-- Pesanan Aktif --}}
        <div class="bg-white shadow rounded-xl p-5 border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm mb-1">Pesanan Aktif</p>
                <p class="text-3xl font-bold text-red-600 mt-2">
                    {{ $pesananAktif->count() ?? 0 }}
                </p>
            </div>

            <div class="text-red-400">
                <i class="fas fa-file-invoice fa-3x"></i>
            </div>
        </div>

        {{-- Pendapatan Hari Ini --}}
        <div class="bg-white shadow rounded-xl p-5 border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm mb-1">Pendapatan Hari Ini</p>
                <p class="text-3xl font-bold text-green-600 mt-2">
                    Rp {{ number_format($pendapatanHariIni ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div class="text-green-500">
                <i class="fas fa-coins fa-3x"></i>
            </div>
        </div>

        {{-- Total Piutang --}}
        <div class="bg-white shadow rounded-xl p-5 border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-gray-600 text-sm">Total Piutang</p>
                <p class="text-3xl font-bold text-yellow-600 mt-2">
                    Rp {{ number_format($totalPiutang ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div class="text-yellow-500">
                <i class="fas fa-hand-holding-dollar fa-3x"></i>
            </div>
        </div>

        {{-- Total Pelanggan --}}
        <div class="bg-white shadow rounded-xl p-5 border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm mb-1">Total Pelanggan</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">
                    {{ $totalPelanggan ?? 0 }}
                </p>
            </div>

            <div class="text-blue-500">
                <i class="fas fa-users fa-3x"></i>
            </div>
        </div>

    </div>

    {{-- ===== GRAFIK PENDAPATAN 7 HARI TERAKHIR ===== --}}
    <div class="bg-white shadow rounded-xl p-6 border border-gray-100">
        <h3 class="font-semibold text-lg mb-4 text-gray-700">Transaksi 7 Hari Terakhir (Rp)</h3>

        <canvas id="chartMingguan" height="120"></canvas>
    </div>

    {{-- ===== PESANAN TERBARU ===== --}}
    <div class="bg-white shadow rounded-xl p-6 border border-gray-100">
        <h3 class="font-semibold text-lg mb-4 text-gray-700">Pesanan Terbaru</h3>

        <div class="divide-y">
            @forelse($pesananTerbaru as $p)
                <div class="py-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-gray-800">
                                #{{ $p->invoice_number }} — {{ $p->nama_pelanggan }}
                            </p>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $p->status_produksi }} • {{ $p->created_at->format('d M Y H:i') }}
                            </p>
                        </div>

                        <span class="
                            px-3 py-1 text-xs rounded-full
                            @if($p->status_produksi == 'Belum Proses') bg-gray-200 text-gray-700
                            @elseif($p->status_produksi == 'Proses') bg-blue-200 text-blue-800
                            @else bg-green-200 text-green-800 @endif
                        ">
                            {{ $p->status_produksi }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 py-3">Belum ada pesanan.</p>
            @endforelse
        </div>
    </div>

    {{-- ===== RINCIAN PENDAPATAN ===== --}}
    <div class="bg-white shadow rounded-xl p-6 border border-gray-100">
        <h3 class="font-semibold text-lg mb-4 text-gray-700">Rincian Pendapatan Hari Ini</h3>

        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span>DP Masuk Hari Ini</span>
                <strong>Rp {{ number_format($totalDPHariIni ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="flex justify-between">
                <span>Invoice Lunas Hari Ini</span>
                <strong>Rp {{ number_format($pendapatanLunasBaru ?? 0, 0, ',', '.') }}</strong>
            </div>

            <div class="flex justify-between">
                <span>Pelunasan dari DP</span>
                <strong>Rp {{ number_format($pelunasanDariDP ?? 0, 0, ',', '.') }}</strong>
            </div>

            <hr class="my-3">

            <div class="flex justify-between text-base">
                <span class="font-semibold">TOTAL Pendapatan Hari Ini</span>
                <strong class="text-green-600">
                    Rp {{ number_format($pendapatanHariIni ?? 0, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

</div>


{{-- ===== SCRIPT CHART.JS ===== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('chartMingguan').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Pendapatan',
                data: @json($chartData),
                backgroundColor: 'rgba(255, 99, 71, 0.4)',
                borderColor: 'rgba(255, 99, 71, 1)',
                borderWidth: 2,
                borderRadius: 6,
                hoverBackgroundColor: 'rgba(255, 99, 71, 0.6)'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    ticks: {
                        callback: value => 'Rp ' + value.toLocaleString('id-ID')
                    }
                }
            }
        }
    });
</script>

@endsection
