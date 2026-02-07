<?php

namespace App\Http\Controllers\Bendahara;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Invoice;
use App\Models\InvoicePayment;
use Carbon\Carbon;
use App\Exports\LaporanHarianExport;
use App\Exports\LaporanBulananMatrixExport;
use App\Exports\LaporanTahunanMatrixExport;
use App\Exports\LaporanPiutangExport;
use Maatwebsite\Excel\Facades\Excel;



class BendaharaController extends Controller
{
    public function dashboard(Request $request)
{
    /*
    |--------------------------------------------------------------------------
    | 0️⃣ PERIODE (CUSTOM / DEFAULT 7 HARI)
    |--------------------------------------------------------------------------
    */
    if ($request->filled(['start', 'end'])) {
        $startDate = Carbon::parse($request->start)->startOfDay();
        $endDate   = Carbon::parse($request->end)->endOfDay();
    } else {
        $startDate = now()->subDays(6)->startOfDay();
        $endDate   = now()->endOfDay();
    }

    /*
    |--------------------------------------------------------------------------
    | 1️⃣ PEMBAYARAN INVOICE (ONLINE)
    |--------------------------------------------------------------------------
    */
    $dpHariIni = InvoicePayment::whereBetween('tanggal_bayar', [$startDate, $endDate])
        ->where('tipe', 'DP')
        ->sum('jumlah');

    $pelunasanHariIni = InvoicePayment::whereBetween('tanggal_bayar', [$startDate, $endDate])
        ->where('tipe', 'PELUNASAN')
        ->sum('jumlah');

    $pendapatanInvoice = InvoicePayment::whereBetween('tanggal_bayar', [$startDate, $endDate])
        ->sum('jumlah');

    $transaksiOfflineHariIni = Transaksi::whereBetween('created_at', [$startDate, $endDate])
        ->where(function ($q) {
            $q->whereNull('jenis')
              ->orWhere('jenis', '!=', 'pengeluaran');
        })
        ->sum('total');

    $pendapatanHariIni = $pendapatanInvoice + $transaksiOfflineHariIni;

    /*
    |--------------------------------------------------------------------------
    | 4️⃣ TOTAL PIUTANG
    |--------------------------------------------------------------------------
    */
    $totalPiutang = Invoice::withSum('payments', 'jumlah')
        ->whereIn('status_pembayaran', ['DP', 'Belum Bayar'])
        ->get()
        ->sum(function ($invoice) {
            $sisa = $invoice->total - ($invoice->payments_sum_jumlah ?? 0);
            return $sisa > 0 ? $sisa : 0;
        });

    /*
    |--------------------------------------------------------------------------
    | 5️⃣ TRANSAKSI (TABEL)
    |--------------------------------------------------------------------------
    */
    $transaksiInvoice = InvoicePayment::with('invoice')
        ->whereBetween('tanggal_bayar', [$startDate, $endDate])
        ->get()
        ->map(fn ($item) => [
            'waktu'  => $item->tanggal_bayar,
            'kode'   => $item->invoice->invoice_number ?? '-',
            'nama'   => $item->invoice->nama_pelanggan ?? '-',
            'tipe'   => $item->tipe,
            'jumlah' => $item->jumlah,
            'sumber' => 'Invoice',
        ]);

    $transaksiOffline = Transaksi::whereBetween('created_at', [$startDate, $endDate])
        ->where(function ($q) {
            $q->whereNull('jenis')
              ->orWhere('jenis', '!=', 'pengeluaran');
        })
        ->get()
        ->map(fn ($item) => [
            'waktu'  => $item->created_at,
            'kode'   => $item->kode_transaksi ?? '-',
            'nama'   => $item->nama_pelanggan ?? 'Offline',
            'tipe'   => 'OFFLINE',
            'jumlah' => $item->total,
            'sumber' => 'Offline',
        ]);

    $transaksiHariIni = $transaksiInvoice
        ->merge($transaksiOffline)
        ->sortBy('waktu')
        ->values();

        

    /*
    |--------------------------------------------------------------------------
    | 6️⃣ GRAFIK CASHFLOW (KUNCI 7 HARI TERAKHIR)
    |--------------------------------------------------------------------------
    */
    $chartLabels     = [];
$chartMasukData  = [];
$chartKeluarData = [];

$hariIndo = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

for ($i = 6; $i >= 0; $i--) {
    $date = now()->subDays($i);

    // ✅ PEMASUKAN = TOTAL
    $masuk = InvoicePayment::whereDate('tanggal_bayar', $date)->sum('jumlah')
        + Transaksi::whereDate('created_at', $date)
            ->where(function ($q) {
                $q->whereNull('jenis')
                  ->orWhere('jenis', '!=', 'pengeluaran');
            })
            ->sum('total');

    // ✅ PENGELUARAN = KREDIT
    $keluar = Transaksi::whereDate('created_at', $date)
        ->where('jenis', 'pengeluaran')
        ->sum('kredit');

    $chartLabels[]     = $hariIndo[$date->dayOfWeek]; // 🔥 Bahasa Indonesia
    $chartMasukData[]  = (float) $masuk;
    $chartKeluarData[] = (float) $keluar;
}


/* total pengeluaran hari ini (AMAN, TIDAK DIUBAH LOGIKANYA) */
$totalPengeluaran = Transaksi::whereBetween(
        'created_at',
        [now()->startOfDay(), now()->endOfDay()]
    )
    ->where('jenis', 'pengeluaran')
    ->sum('kredit');

return view('bendahara.dashboard', compact(
    'pendapatanHariIni',
    'totalPengeluaran',
    'totalPiutang',
    'transaksiOfflineHariIni',
    'transaksiHariIni',
    'chartLabels',
    'chartMasukData',
    'chartKeluarData',
    'startDate',
    'endDate'
));



$totalPengeluaran = Transaksi::whereBetween('created_at', [$startDate, $endDate])
    ->where('jenis', 'pengeluaran')
    ->sum('kredit');

    return view('bendahara.dashboard', compact(
    'pendapatanHariIni',
    'totalPengeluaran',
    'totalPiutang',
    'transaksiOfflineHariIni',
    'transaksiHariIni',
    'chartLabels',
    'chartMasukData',
    'chartKeluarData',
    'startDate',
    'endDate'
));


}






    /**
     * ============================
     * HELPER INTERNAL (BUKAN ROUTE)
     * ============================
     */

    public function laporanHarian(Request $request)
{
    $result = $this->buildLaporanHarian($request);

    return view('bendahara.laporan_harian', [
        'harianData'   => $result['data'],
        'totalHarian'  => $this->hitungSaldoGlobal(), // ✅ sekarang sudah FULL
        'harianDebit'  => $result['harianDebit'],
        'harianKredit' => $result['harianKredit'],
    ]);
}

    protected function buildLaporanHarian(Request $request)
{
    $tanggal_awal = $request->tanggal_awal
        ? Carbon::parse($request->tanggal_awal)->startOfDay()
        : Carbon::today()->startOfDay();

    $tanggal_akhir = $request->tanggal_akhir
        ? Carbon::parse($request->tanggal_akhir)->endOfDay()
        : Carbon::today()->endOfDay();

    $filterMetode = $request->metode ?? [];
    $searchKey    = $request->search;

    /*
    |--------------------------------------------------------------------------
    | 1️⃣ HITUNG SALDO AWAL (SEBELUM TANGGAL AWAL)
    |--------------------------------------------------------------------------
    */
    $saldoAwal = 0;

    // debit sebelum tanggal_awal
    $saldoAwal += Transaksi::where(function ($q) {
            $q->whereNull('jenis')
              ->orWhere('jenis', '!=', 'pengeluaran');
        })
        ->where('created_at', '<', $tanggal_awal)
        ->sum('total');

    $saldoAwal += InvoicePayment::where('tanggal_bayar', '<', $tanggal_awal)
    ->sum('jumlah');


    $saldoAwal += Invoice::where('tanggal_pesan', '<', $tanggal_awal)
        ->whereNotIn('status_pembayaran', ['lunas', 'paid'])
        ->sum('dp');

    // kredit sebelum tanggal_awal
    $saldoAwal -= Transaksi::where('jenis', 'pengeluaran')
        ->where('created_at', '<', $tanggal_awal)
        ->sum('kredit');

    /*
    |--------------------------------------------------------------------------
    | 2️⃣ AMBIL TRANSAKSI DALAM RANGE
    |--------------------------------------------------------------------------
    */
    $raw = [];

    // OFFLINE
    $offline = Transaksi::where(function ($q) {
            $q->whereNull('jenis')
              ->orWhere('jenis', '!=', 'pengeluaran');
        })
        ->whereBetween('created_at', [$tanggal_awal, $tanggal_akhir])
        ->when($filterMetode, fn ($q) => $q->whereIn('metode_pembayaran', $filterMetode))
        ->when($searchKey, fn ($q) => $q->where('kode_transaksi', 'LIKE', "%$searchKey%"))
        ->get();

    foreach ($offline as $o) {
        $raw[] = [
            'datetime'   => $o->created_at,
            'no_inv'     => $o->kode_transaksi,
            'keterangan' => 'Transaksi Offline',
            'badge'      => 'offline',
            'metode'     => $o->metode_pembayaran,
            'debit'      => (float) $o->total,
            'kredit'     => 0,
        ];
    }

    // ONLINE
    $payments = InvoicePayment::with('invoice')
    ->whereBetween('tanggal_bayar', [$tanggal_awal, $tanggal_akhir])
    ->when($filterMetode, fn ($q) => $q->whereIn('metode', $filterMetode))
    ->get();

foreach ($payments as $p) {
    $badge = strtolower($p->tipe) === 'dp' ? 'dp' : 'lunas';

    $raw[] = [
        'datetime'   => Carbon::parse($p->tanggal_bayar),
        'no_inv'     => $p->invoice->invoice_number ?? '-',
        'keterangan' => 'Invoice Online',
        'badge'      => $badge,
        'metode'     => $p->metode,
        'debit'      => (float) $p->jumlah,
        'kredit'     => 0,
    ];
}

    // PENGELUARAN
    $pengeluaran = Transaksi::where('jenis', 'pengeluaran')
        ->whereBetween('created_at', [$tanggal_awal, $tanggal_akhir])
        ->get();

    foreach ($pengeluaran as $p) {
        $raw[] = [
            'datetime'   => $p->created_at,
            'no_inv'     => null,
            'keterangan' => $p->keterangan,
            'badge'      => 'operasional',
            'metode'     => $p->metode_pembayaran,
            'debit'      => 0,
            'kredit'     => (float) $p->kredit,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | 3️⃣ URUTKAN & HITUNG SALDO + SALDO AWAL PER HARI
    |--------------------------------------------------------------------------
    */
    usort($raw, fn ($a, $b) =>
        $a['datetime']->timestamp <=> $b['datetime']->timestamp
    );

    $saldo        = $saldoAwal;
    $totalDebit   = 0;
    $totalKredit  = 0;
    $grouped      = [];
    $currentDate  = null;

    foreach ($raw as $r) {
        $tanggal = $r['datetime']->format('Y-m-d');

        // inject saldo awal per hari
        if ($tanggal !== $currentDate) {
            $grouped[$tanggal][] = [
                'datetime'   => Carbon::parse($tanggal)->startOfDay(),
                'no_inv'     => null,
                'keterangan' => 'Saldo Awal',
                'badge'      => 'saldo_awal',
                'metode'     => '-',
                'debit'      => 0,
                'kredit'     => 0,
                'saldo'      => $saldo,
            ];
            $currentDate = $tanggal;
        }

        $saldo += $r['debit'];
        $saldo -= $r['kredit'];

        $totalDebit  += $r['debit'];
        $totalKredit += $r['kredit'];

        $r['saldo'] = $saldo;
        $grouped[$tanggal][] = $r;
    }

    krsort($grouped);

    return [
        'data'         => $grouped,
        'totalHarian'  => $saldo,
        'harianDebit'  => $totalDebit,
        'harianKredit' => $totalKredit,
    ];
}

private function hitungSaldoGlobal()
{
    /*
    |--------------------------------------------------------------------------
    | TOTAL DEBIT (UANG MASUK)
    |--------------------------------------------------------------------------
    */

    // Invoice Online (DP + LUNAS)
    $debitInvoice = InvoicePayment::sum('jumlah');

    // Transaksi Offline Masuk
    $debitOffline = Transaksi::where(function ($q) {
            $q->whereNull('jenis')
              ->orWhere('jenis', '!=', 'pengeluaran');
        })
        ->sum('total');

    /*
    |--------------------------------------------------------------------------
    | TOTAL KREDIT (UANG KELUAR)
    |--------------------------------------------------------------------------
    */

    // Pengeluaran Operasional
    $kreditPengeluaran = Transaksi::where('jenis', 'pengeluaran')
        ->sum('kredit');

    /*
    |--------------------------------------------------------------------------
    | SALDO GLOBAL (SALDO SAAT INI)
    |--------------------------------------------------------------------------
    */

    return ($debitInvoice + $debitOffline) - $kreditPengeluaran;
}



    /**
     * ============================
     * EXPORT EXCEL
     * ============================
     */
    public function exportHarianExcel(Request $request)
    {
        $result = $this->buildLaporanHarian($request);

        return Excel::download(
            new LaporanHarianExport($result),
            'laporan-harian-' . now()->format('Ymd_His') . '.xlsx'
        );
    }

    /**
     * ============================
     * SIMPAN PENGELUARAN
     * ============================
     */
    public function storePengeluaran(Request $request)
    {
        $request->validate([
            'tanggal'           => 'required|date',
            'keterangan'        => 'required|string',
            'metode_pembayaran' => 'required|string',
            'nominal'           => 'required|numeric|min:1',
        ]);

        Transaksi::create([
            'kode_transaksi'    => null,
            'jenis'             => 'pengeluaran',
            'keterangan'        => $request->keterangan,
            'kredit'            => $request->nominal,
            'total'             => 0,
            'metode_pembayaran' => $request->metode_pembayaran,
            'created_at'        => Carbon::parse($request->tanggal),
        ]);

        return back()->with('success', 'Pengeluaran berhasil dicatat');
    }

    protected function buildMatrixBulanan(Request $request)
{
    $awal = $request->tanggal_awal
        ? Carbon::parse($request->tanggal_awal)->startOfDay()
        : Carbon::now()->startOfMonth();

    $akhir = $request->tanggal_akhir
        ? Carbon::parse($request->tanggal_akhir)->endOfDay()
        : Carbon::now()->endOfMonth();

    $metodes = ['CASH','BRI','BCA'];
    $matrix  = [];

    // 1️⃣ SIAPKAN SEMUA TANGGAL
    for ($d = $awal->copy(); $d <= $akhir; $d->addDay()) {
        $tgl = $d->format('Y-m-d');
        $matrix[$tgl] = [
            'tanggal' => $d->translatedFormat('j M Y'),
            'in'  => array_fill_keys($metodes, 0),
            'out' => array_fill_keys($metodes, 0),
            'total' => 0,
        ];
    }

    // 2️⃣ TRANSAKSI OFFLINE + PENGELUARAN
    $transaksi = DB::table('transaksis')
        ->whereBetween('created_at', [$awal, $akhir])
        ->get();

    foreach ($transaksi as $t) {
        $tgl = Carbon::parse($t->created_at)->format('Y-m-d');
        $metode = strtoupper($t->metode_pembayaran);

        if (!isset($matrix[$tgl]) || !in_array($metode, $metodes)) continue;

        if ($t->jenis === 'pengeluaran') {
            $matrix[$tgl]['out'][$metode] += (float) $t->kredit;
        } else {
            $matrix[$tgl]['in'][$metode]  += (float) $t->total;
        }
    }

    // 3️⃣ INVOICE ONLINE
$payments = DB::table('invoice_payments')
    ->whereBetween('tanggal_bayar', [$awal, $akhir])
    ->get();

foreach ($payments as $p) {
    $tgl = Carbon::parse($p->tanggal_bayar)->format('Y-m-d');
    $metode = strtoupper($p->metode);

    if (!isset($matrix[$tgl]) || !in_array($metode, $metodes)) continue;

    // DP & Pelunasan sama-sama uang masuk
    $matrix[$tgl]['in'][$metode] += (float) $p->jumlah;
}

    // 4️⃣ TOTAL HARIAN
    foreach ($matrix as &$row) {
        $row['total'] =
            array_sum($row['in']) - array_sum($row['out']);
    }

    return $matrix;
}

   public function laporanBulanan(Request $request)
{
    $matrix = $this->buildMatrixBulanan($request);

    $totalMasuk  = 0;
    $totalKeluar = 0;

    foreach ($matrix as $row) {
        $totalMasuk  += array_sum($row['in']);
        $totalKeluar += array_sum($row['out']);
    }

    $awal = $request->tanggal_awal
        ? Carbon::parse($request->tanggal_awal)
        : Carbon::now()->startOfMonth();

    $akhir = $request->tanggal_akhir
        ? Carbon::parse($request->tanggal_akhir)
        : Carbon::now()->endOfMonth();

    return view('bendahara.laporan_bulanan', compact(
        'matrix',
        'awal',
        'akhir',
        'totalMasuk',
        'totalKeluar'
    ));
}


public function exportBulananExcel(Request $request)
{
    $matrix = $this->buildMatrixBulanan($request);

    return Excel::download(
        new LaporanBulananMatrixExport(
            $matrix,
            Carbon::parse($request->tanggal_awal),
            Carbon::parse($request->tanggal_akhir)
        ),
        'laporan-bulanan-matrix.xlsx'
    );
}

protected function buildMatrixTahunanExport(int $tahun): array
{
    $awal  = Carbon::create($tahun, 1, 1)->startOfDay();
    $akhir = Carbon::create($tahun, 12, 31)->endOfDay();

    $metodes = ['CASH','BRI','BCA'];
    $matrix  = [];

    for ($m = 1; $m <= 12; $m++) {
        $key = sprintf('%04d-%02d', $tahun, $m);

        $matrix[$key] = [
            'bulan' => Carbon::create($tahun, $m, 1)->translatedFormat('F'),
            'in'    => array_fill_keys($metodes, 0),
            'out'   => array_fill_keys($metodes, 0),
            'total' => 0,
        ];
    }

    // 🔹 TRANSAKSI
    $transaksi = DB::table('transaksis')
        ->whereBetween('created_at', [$awal, $akhir])
        ->get();

    foreach ($transaksi as $t) {
        $bulan  = Carbon::parse($t->created_at)->format('Y-m');
        $metode = strtoupper($t->metode_pembayaran);

        if (!isset($matrix[$bulan]) || !in_array($metode, $metodes)) continue;

        if ($t->jenis === 'pengeluaran') {
            $matrix[$bulan]['out'][$metode] += (float) $t->kredit;
        } else {
            $matrix[$bulan]['in'][$metode]  += (float) $t->total;
        }
    }

    // 🔹 INVOICE
$payments = DB::table('invoice_payments')
    ->whereBetween('tanggal_bayar', [$awal, $akhir])
    ->get();

foreach ($payments as $p) {
    $bulan  = Carbon::parse($p->tanggal_bayar)->format('Y-m');
    $metode = strtoupper($p->metode);

    if (!isset($matrix[$bulan]) || !in_array($metode, $metodes)) continue;

    // DP & Pelunasan = uang masuk
    $matrix[$bulan]['in'][$metode] += (float) $p->jumlah;
}


    foreach ($matrix as &$row) {
        $row['total'] = array_sum($row['in']) - array_sum($row['out']);
    }

    return array_values($matrix);
}




public function laporanTahunan(Request $request)
{
    $tahun = $request->tahun ?? now()->year;

    $awal  = Carbon::create($tahun, 1, 1)->startOfDay();
    $akhir = Carbon::create($tahun, 12, 31)->endOfDay();

    $metodes = ['CASH','BRI','BCA'];
    $matrix  = [];

    /*
    |--------------------------------------------------------------------------
    | 0️⃣ HITUNG SALDO AWAL (SALDO AKHIR TAHUN SEBELUMNYA)
    |--------------------------------------------------------------------------
    */
    $saldoAwal = DB::table('transaksis')
        ->where('created_at', '<', $awal)
        ->selectRaw("
            COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN total ELSE 0 END),0)
            -
            COALESCE(SUM(CASE WHEN jenis = 'pengeluaran' THEN kredit ELSE 0 END),0)
            AS saldo_awal
        ")
        ->value('saldo_awal');

    /*
    |--------------------------------------------------------------------------
    | 1️⃣ SIAPKAN 12 BULAN
    |--------------------------------------------------------------------------
    */
    for ($m = 1; $m <= 12; $m++) {
        $key = sprintf('%04d-%02d', $tahun, $m);

        $matrix[$key] = [
            'bulan' => Carbon::create($tahun, $m, 1)->translatedFormat('F Y'),
            'in'    => array_fill_keys($metodes, 0),
            'out'   => array_fill_keys($metodes, 0),
            'total' => 0,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | 2️⃣ TRANSAKSI OFFLINE
    |--------------------------------------------------------------------------
    */
    $transaksi = DB::table('transaksis')
        ->whereBetween('created_at', [$awal, $akhir])
        ->get();

    foreach ($transaksi as $t) {
        $bulan  = Carbon::parse($t->created_at)->format('Y-m');
        $metode = strtoupper($t->metode_pembayaran);

        if (!isset($matrix[$bulan]) || !in_array($metode, $metodes)) continue;

        if ($t->jenis === 'pengeluaran') {
            $matrix[$bulan]['out'][$metode] += (float) $t->kredit;
        } else {
            $matrix[$bulan]['in'][$metode]  += (float) $t->total;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 3️⃣ INVOICE ONLINE
    |--------------------------------------------------------------------------
    */
$payments = DB::table('invoice_payments')
    ->whereBetween('tanggal_bayar', [$awal, $akhir])
    ->get();

foreach ($payments as $p) {
    $bulan  = Carbon::parse($p->tanggal_bayar)->format('Y-m');
    $metode = strtoupper($p->metode);

    if (!isset($matrix[$bulan]) || !in_array($metode, $metodes)) continue;

    $matrix[$bulan]['in'][$metode] += (float) $p->jumlah;
}

    /*
    |--------------------------------------------------------------------------
    | 4️⃣ TOTAL PER BULAN & GRAND TOTAL
    |--------------------------------------------------------------------------
    */
    $totalMasuk  = 0;
    $totalKeluar = 0;

    foreach ($matrix as &$row) {
        $masuk  = array_sum($row['in']);
        $keluar = array_sum($row['out']);

        $row['total'] = $masuk - $keluar;

        $totalMasuk  += $masuk;
        $totalKeluar += $keluar;
    }

    $saldoAkhir = $saldoAwal + $totalMasuk - $totalKeluar;

    return view('bendahara.laporan_tahunan', compact(
        'matrix',
        'tahun',
        'totalMasuk',
        'totalKeluar',
        'saldoAwal',
        'saldoAkhir'
    ));
}

public function exportTahunan(Request $request)
{
    $tahun = $request->tahun ?? now()->year;

    // ⚠️ pakai logika yang SAMA dengan halaman laporan
   $matrix = $this->buildMatrixTahunanExport($tahun);
    $totalMasuk = collect($matrix)->sum(fn($r) =>
        $r['in']['CASH'] + $r['in']['BRI'] + $r['in']['BCA']
    );
    $totalKeluar = collect($matrix)->sum(fn($r) =>
        $r['out']['CASH'] + $r['out']['BRI'] + $r['out']['BCA']
    );

    return Excel::download(
    new LaporanTahunanMatrixExport($matrix, $tahun),
    "Laporan-Keuangan-Tahunan-{$tahun}.xlsx"
);
}

public function laporanPiutang(Request $request)
{
    $query = Invoice::withSum('payments as total_bayar', 'jumlah');

    // 🔹 Filter status
    if ($request->status && $request->status !== 'all') {
        if ($request->status === 'lunas') {
            $query->havingRaw('total - COALESCE(total_bayar,0) <= 0');
        } elseif ($request->status === 'belum_lunas') {
            $query->havingRaw('total - COALESCE(total_bayar,0) > 0');
        }
    }

    // 🔹 Search
    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('invoice_number', 'LIKE', "%{$request->search}%")
              ->orWhere('nama_pelanggan', 'LIKE', "%{$request->search}%");
        });
    }

    // 🔹 Filter tanggal nota
    if ($request->tanggal_awal && $request->tanggal_akhir) {
        $query->whereBetween('tanggal_pesan', [
            $request->tanggal_awal,
            $request->tanggal_akhir
        ]);
    }

    $invoices = $query->orderBy('tanggal_pesan', 'desc')->get();

    // ================= HEADER SUMMARY =================
    $totalTagihan = $invoices->sum('total');
    $totalBayar   = $invoices->sum('total_bayar');
    $sisaPiutang  = $totalTagihan - $totalBayar;

    // 💰 MASUK PER METODE (DARI PAYMENT)
    $masukCash = \App\Models\InvoicePayment::whereIn(
            'invoice_id', $invoices->pluck('id')
        )
        ->where('metode', 'Cash')
        ->sum('jumlah');

    $masukTransfer = \App\Models\InvoicePayment::whereIn(
            'invoice_id', $invoices->pluck('id')
        )
        ->whereIn('metode', ['BRI','BCA','QRIS','TRANSFER'])
        ->sum('jumlah');

    return view('bendahara.laporan_piutang', compact(
        'invoices',
        'totalTagihan',
        'totalBayar',
        'sisaPiutang',
        'masukCash',
        'masukTransfer'
    ));
}


public function exportPiutangExcel(Request $request)
{
    $query = Invoice::withSum('payments as total_bayar', 'jumlah')
        ->with('payments');

    if ($request->status && $request->status !== 'all') {
        if ($request->status === 'lunas') {
            $query->havingRaw('total - COALESCE(total_bayar,0) <= 0');
        } elseif ($request->status === 'belum_lunas') {
            $query->havingRaw('total - COALESCE(total_bayar,0) > 0');
        }
    }

    if ($request->search) {
        $query->where('invoice_number', 'LIKE', "%{$request->search}%")
              ->orWhere('nama_pelanggan', 'LIKE', "%{$request->search}%");
    }

    $invoices = $query->orderBy('tanggal_pesan', 'desc')->get();

    return Excel::download(
        new LaporanPiutangExport($invoices),
        'laporan-piutang-' . now()->format('Ymd_His') . '.xlsx'
    );
}




}
