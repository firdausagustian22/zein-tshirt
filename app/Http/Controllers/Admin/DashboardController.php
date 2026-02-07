<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use App\Models\Transaksi;
use App\Models\StokKain;
use App\Models\Pelanggan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        // ==================== PESANAN ====================
        $pesananAktif = Invoice::whereIn('status_produksi', ['Belum Proses', 'Proses'])
            ->orderBy('tanggal_pesan', 'desc')
            ->get();

        $pesananTerbaru = Invoice::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        // ==================== PENDAPATAN HARI INI ====================
        // 🔥 HANYA HITUNG UANG MASUK (CASHFLOW)

        $totalDPHariIni = InvoicePayment::whereDate('tanggal_bayar', $today)
        ->where('tipe', 'DP')
        ->sum('jumlah');

        $pelunasanHariIni = InvoicePayment::whereDate('tanggal_bayar', $today)
        ->where('tipe', 'PELUNASAN')
        ->sum('jumlah');

        // 1️⃣ PEMBAYARAN INVOICE ONLINE (DP + PELUNASAN)
        $pendapatanInvoiceHariIni = InvoicePayment::whereDate('tanggal_bayar', $today)
            ->sum('jumlah');

        // 2️⃣ TRANSAKSI OFFLINE
        $pendapatanTransaksi = Transaksi::whereDate('created_at', $today)
            ->sum('total');

        // ✅ TOTAL PENDAPATAN HARI INI
        $pendapatanHariIni = $pendapatanInvoiceHariIni + $pendapatanTransaksi;

        // ==================== TOTAL PIUTANG ====================
        // 🔥 PIUTANG = SISA TAGIHAN (BUKAN TOTAL INVOICE)

        $totalPiutang = Invoice::withSum('payments', 'jumlah')
            ->whereIn('status_pembayaran', ['DP', 'Belum Bayar'])
            ->get()
            ->sum(function ($invoice) {
                $totalBayar = $invoice->payments_sum_jumlah ?? 0;
                $sisa = $invoice->total - $totalBayar;
                return $sisa > 0 ? $sisa : 0;
            });

        // ==================== DATA TAMBAHAN ====================
        $totalPelanggan = Pelanggan::count();
        $stok_kain = StokKain::all();

        // ==================== GRAFIK 7 HARI ====================
        // 🔥 GRAFIK JUGA CASHFLOW, BUKAN INVOICE

        $hariMap = [
            'Monday'    => 'Sen',
            'Tuesday'   => 'Sel',
            'Wednesday' => 'Rab',
            'Thursday'  => 'Kam',
            'Friday'    => 'Jum',
            'Saturday'  => 'Sab',
            'Sunday'    => 'Min',
        ];

        $chartLabels = [];
        $chartData   = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->toDateString();

            $invoicePayment = InvoicePayment::whereDate('tanggal_bayar', $tanggal)
                ->sum('jumlah');

            $transaksi = Transaksi::whereDate('created_at', $tanggal)
                ->sum('total');

            $pendapatanHarian = $invoicePayment + $transaksi;

            $hariInggris = Carbon::parse($tanggal)->format('l');
            $chartLabels[] = $hariMap[$hariInggris];
            $chartData[]   = $pendapatanHarian;
        }

        return view('admin.dashboard', compact(
            'stok_kain',
            'pesananAktif',
            'pesananTerbaru',
            'totalDPHariIni',
            'pelunasanHariIni',
            'pendapatanInvoiceHariIni',
            'pendapatanTransaksi',
            'pendapatanHariIni',
            'totalPiutang',
            'totalPelanggan',
            'chartLabels',
            'chartData'
        ));
    }
}
