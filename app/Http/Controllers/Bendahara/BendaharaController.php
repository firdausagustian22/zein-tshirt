<?php

namespace App\Http\Controllers\Bendahara;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Invoice;
use Carbon\Carbon;
use App\Exports\LaporanHarianExport;
use Maatwebsite\Excel\Facades\Excel;

class BendaharaController extends Controller
{
    public function dashboard()
    {
        return view('bendahara.dashboard');
    }

    /**
     * ============================
     * ENDPOINT: LAPORAN HARIAN
     * ============================
     */

    protected function hitungSaldoGlobal()
{
    // =========================
    // UANG MASUK OFFLINE
    // =========================
    $offlineMasuk = Transaksi::where(function ($q) {
            $q->whereNull('jenis')
              ->orWhere('jenis', '!=', 'pengeluaran');
        })
        ->sum('total');

    // =========================
    // INVOICE ONLINE (LUNAS)
    // =========================
    $invoiceLunas = Invoice::whereIn(
            DB::raw('LOWER(status_pembayaran)'),
            ['lunas', 'paid']
        )
        ->sum('total');

    // =========================
    // INVOICE ONLINE (DP)
    // =========================
    $invoiceDP = Invoice::whereNotIn(
            DB::raw('LOWER(status_pembayaran)'),
            ['lunas', 'paid']
        )
        ->sum('dp');

    // =========================
    // PENGELUARAN
    // =========================
    $pengeluaran = Transaksi::where('jenis', 'pengeluaran')
        ->sum('kredit');

    // =========================
    // SALDO AKHIR REALTIME
    // =========================
    return
        $offlineMasuk
        + $invoiceLunas
        + $invoiceDP
        - $pengeluaran;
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

    $saldoAwal += Invoice::where('tanggal_pesan', '<', $tanggal_awal)
        ->whereIn('status_pembayaran', ['lunas', 'paid'])
        ->sum('total');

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
    $online = Invoice::whereBetween('tanggal_pesan', [$tanggal_awal, $tanggal_akhir])
        ->when($filterMetode, fn ($q) => $q->whereIn('metode_pembayaran', $filterMetode))
        ->when($searchKey, fn ($q) => $q->where('invoice_number', 'LIKE', "%$searchKey%"))
        ->get();

    foreach ($online as $i) {
        $isLunas = in_array(strtolower($i->status_pembayaran), ['lunas', 'paid']);

        $raw[] = [
            'datetime'   => Carbon::parse($i->tanggal_pesan),
            'no_inv'     => $i->invoice_number,
            'keterangan' => $isLunas ? 'Invoice Lunas' : 'DP Invoice',
            'badge'      => $isLunas ? 'lunas' : 'dp',
            'metode'     => $i->metode_pembayaran,
            'debit'      => $isLunas ? (float) $i->total : (float) $i->dp,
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

   public function laporanBulanan(Request $request)
{
    $awal = $request->tanggal_awal
        ? Carbon::parse($request->tanggal_awal)->startOfMonth()
        : Carbon::now()->startOfYear();

    $akhir = $request->tanggal_akhir
        ? Carbon::parse($request->tanggal_akhir)->endOfMonth()
        : Carbon::now()->endOfYear();

    $metodes = ['CASH', 'BRI', 'BCA'];

    $data = DB::query()
    ->fromSub(function ($q) use ($awal, $akhir) {

        // ======================
        // TRANSAKSI OFFLINE + PENGELUARAN
        // ======================
        $q->selectRaw('
            YEAR(created_at) as tahun,
            MONTH(created_at) as bulan,
            UPPER(metode_pembayaran) as metode,
            SUM(
                CASE
                    WHEN jenis IS NULL OR jenis != "pengeluaran"
                    THEN total
                    ELSE 0
                END
            ) as pemasukan,
            SUM(
                CASE
                    WHEN jenis = "pengeluaran"
                    THEN kredit
                    ELSE 0
                END
            ) as pengeluaran
        ')
        ->from('transaksis')
        ->whereBetween('created_at', [$awal, $akhir])
        ->groupBy(
            DB::raw('YEAR(created_at)'),
            DB::raw('MONTH(created_at)'),
            DB::raw('UPPER(metode_pembayaran)')
        )

        // ======================
        // UNION INVOICE ONLINE
        // ======================
        ->unionAll(

            DB::table('invoices')
                ->selectRaw('
                    YEAR(tanggal_pesan) as tahun,
                    MONTH(tanggal_pesan) as bulan,
                    UPPER(metode_pembayaran) as metode,
                    SUM(
                        CASE
                            WHEN LOWER(status_pembayaran) IN ("lunas","paid")
                            THEN total
                            ELSE dp
                        END
                    ) as pemasukan,
                    0 as pengeluaran
                ')
                ->whereBetween('tanggal_pesan', [$awal, $akhir])
                ->groupBy(
                    DB::raw('YEAR(tanggal_pesan)'),
                    DB::raw('MONTH(tanggal_pesan)'),
                    DB::raw('UPPER(metode_pembayaran)')
                )
        );

    }, 'x')
    ->orderBy('tahun')
    ->orderBy('bulan')
    ->get();



    $laporan = [];

    foreach ($data as $row) {
        if (!in_array($row->metode, $metodes)) continue;

        $key = sprintf('%04d-%02d', $row->tahun, $row->bulan);

        if (!isset($laporan[$key])) {
            $laporan[$key] = [
                'bulan'       => Carbon::create($row->tahun, $row->bulan)->translatedFormat('F Y'),
                'pemasukan'   => array_fill_keys($metodes, 0),
                'pengeluaran' => array_fill_keys($metodes, 0),
            ];
        }

        $laporan[$key]['pemasukan'][$row->metode]   += (float) $row->pemasukan;
        $laporan[$key]['pengeluaran'][$row->metode] += (float) $row->pengeluaran;
    }


    $totalMasuk  = 0;
    $totalKeluar = 0;

    foreach ($laporan as $b) {
        $totalMasuk  += array_sum($b['pemasukan']);
        $totalKeluar += array_sum($b['pengeluaran']);
    }

    return view('bendahara.laporan_bulanan', compact(
        'laporan',
        'awal',
        'akhir',
        'totalMasuk',
        'totalKeluar'
    ));
}



}
