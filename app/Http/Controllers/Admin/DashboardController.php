<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Transaksi;
use App\Models\StokKain;
use App\Models\Pelanggan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // ==================== PESANAN ====================
        $pesananAktif = Invoice::whereIn('status_produksi', ['Belum Proses', 'Proses'])
            ->orderBy('tanggal_pesan', 'desc')
            ->get();

        $pesananTerbaru = Invoice::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        // ==================== PENDAPATAN HARI INI ====================

        // 1️⃣ DP yang dibayar hari ini (invoice online)
        $dpHariIni = Invoice::whereDate('created_at', $today)
            ->where('dp', '>', 0)
            ->sum('dp');

        // 2️⃣ Pelunasan hari ini (hanya sisa bayar)
        $pelunasanHariIni = Invoice::whereDate('tanggal_lunas', $today)
            ->where('status_pembayaran', 'Lunas')
            ->where('dp', '>', 0)
            ->sum(DB::raw('total - dp'));

        // 3️⃣ Invoice langsung lunas TANPA DP
        $lunasLangsungHariIni = Invoice::whereDate('created_at', $today)
            ->where('status_pembayaran', 'Lunas')
            ->where('dp', 0)
            ->sum('total');

        // 4️⃣ Transaksi offline
        $pendapatanTransaksi = Transaksi::whereDate('created_at', $today)
            ->sum('total');

        // TOTAL PENDAPATAN HARI INI
        $pendapatanHariIni =
            $dpHariIni +
            $pelunasanHariIni +
            $lunasLangsungHariIni +
            $pendapatanTransaksi;

        // ==================== TOTAL PIUTANG ====================
        // Piutang = total - dp dari invoice yang masih DP
        $totalPiutang = Invoice::where('status_pembayaran', 'DP')
            ->sum(DB::raw('total - dp'));

        // ==================== DATA TAMBAHAN ====================
        $totalPelanggan = Pelanggan::count();
        $stok_kain = StokKain::all();

        // ==================== GRAFIK 7 HARI ====================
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

            $dp = Invoice::whereDate('created_at', $tanggal)
                ->where('dp', '>', 0)
                ->sum('dp');

            $pelunasan = Invoice::whereDate('tanggal_lunas', $tanggal)
                ->where('status_pembayaran', 'Lunas')
                ->where('dp', '>', 0)
                ->sum(DB::raw('total - dp'));

            $lunasLangsung = Invoice::whereDate('created_at', $tanggal)
                ->where('status_pembayaran', 'Lunas')
                ->where('dp', 0)
                ->sum('total');

            $transaksi = Transaksi::whereDate('created_at', $tanggal)
                ->sum('total');

            $pendapatanHarian = $dp + $pelunasan + $lunasLangsung + $transaksi;

            $hariInggris = Carbon::parse($tanggal)->format('l');
            $chartLabels[] = $hariMap[$hariInggris];
            $chartData[]   = $pendapatanHarian;
        }

        return view('admin.dashboard', compact(
            'stok_kain',
            'pesananAktif',
            'pesananTerbaru',
            'dpHariIni',
            'pelunasanHariIni',
            'pendapatanTransaksi',
            'pendapatanHariIni',
            'totalPiutang',
            'totalPelanggan',
            'chartLabels',
            'chartData'
        ));
    }
}
