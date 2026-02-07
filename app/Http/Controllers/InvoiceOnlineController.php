<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoicePayment;
use App\Models\Pelanggan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceOnlineController extends Controller
{
    // 📄 Daftar invoice online + filter
    public function index(Request $request)
    {
        $query = Invoice::with('items')->latest();

        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', 'like', '%' . $request->invoice_number . '%');
        }

        if ($request->filled('nama_pelanggan')) {
            $query->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%');
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        if ($request->filled('status_produksi')) {
            $query->where('status_produksi', $request->status_produksi);
        }

        $invoices = $query->get();

        return view('admin.invoice.index', compact('invoices'));
    }

    // ➕ Form tambah invoice
    public function create()
    {
        $pelanggans = Pelanggan::all();

        // 🔢 Ambil nomor invoice terakhir (DIPERBAIKI)
        $year = now()->year;

$lastNumber = Invoice::where('invoice_number', 'like', "INV-ON-{$year}-%")
    ->select(DB::raw("MAX(CAST(RIGHT(invoice_number, 4) AS UNSIGNED)) as max_num"))
    ->value('max_num');

$nextNumber = $lastNumber ? $lastNumber + 1 : 1;

$invoice_number = "INV-ON-{$year}-" . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);


        return view('admin.invoice.create', compact('pelanggans', 'invoice_number'));
    }

    // 💾 Simpan invoice baru

public function store(Request $request)
{
    $request->validate([
        'pelanggan_id'       => 'required|exists:pelanggans,id',
        'nama_pelanggan'     => 'required|string|max:255',
        'tanggal_pesan'      => 'required|date',
        'tanggal_mulai'      => 'nullable|date',
        'tanggal_selesai'    => 'nullable|date',
        'prioritas'          => 'required|string',
        'metode_pembayaran'  => 'required|string',
        'status_produksi'    => 'required|string',
        'dp'                 => 'nullable|numeric|min:0',
        'items'              => 'required|array|min:1', // 🔴 WAJIB
        'items.*.deskripsi_produk' => 'required|string',
        'items.*.qty'        => 'required|integer|min:1',
        'items.*.harga'      => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();

    try {

        // 🔒 LOCK nomor invoice
        $year = now()->year;

$lastNumber = Invoice::lockForUpdate()
    ->where('invoice_number', 'like', "INV-ON-{$year}-%")
    ->select(DB::raw("MAX(CAST(RIGHT(invoice_number, 4) AS UNSIGNED)) as max_num"))
    ->value('max_num');

$nextNumber = $lastNumber ? $lastNumber + 1 : 1;

$invoiceNumber = "INV-ON-{$year}-" . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);


        // 1️⃣ SIMPAN INVOICE
        $invoice = Invoice::create([
    'pelanggan_id'       => $request->pelanggan_id,
    'invoice_number'     => $invoiceNumber,
    'nama_pelanggan'     => $request->nama_pelanggan,
    'tanggal_pesan'      => $request->tanggal_pesan,
    'tanggal_mulai'      => $request->tanggal_mulai,
    'tanggal_selesai'    => $request->tanggal_selesai,
    'prioritas'          => $request->prioritas,
    'metode_pembayaran'  => $request->metode_pembayaran,
    'status_produksi'    => $request->status_produksi,

    'total'              => 0,
    'dp'                 => 0,
    'status_pembayaran'  => 'DP', // ✅ FIX
    'tanggal_lunas'      => null,
]);


        // 2️⃣ ITEM + TOTAL
        $total = 0;

        foreach ($request->items as $item) {
            $subtotal = $item['qty'] * $item['harga'];
            $total   += $subtotal;

            InvoiceItem::create([
                'invoice_id'       => $invoice->id,
                'deskripsi_produk' => $item['deskripsi_produk'],
                'qty'              => $item['qty'],
                'harga'            => $item['harga'],
                'subtotal'         => $subtotal,
            ]);
        }

        $invoice->update(['total' => $total]);

        // 3️⃣ SIMPAN DP (KALAU ADA)
            if ($request->status_pembayaran === 'Lunas') {

    // 🔥 LANGSUNG BAYAR FULL
    InvoicePayment::create([
        'invoice_id'    => $invoice->id,
        'tanggal_bayar' => now(),
        'jumlah'        => $invoice->total,
        'tipe'          => 'Pelunasan',
        'metode'        => $request->metode_pembayaran,
    ]);

} elseif ($request->filled('dp') && $request->dp > 0) {

    // 💰 BAYAR DP
    InvoicePayment::create([
        'invoice_id'    => $invoice->id,
        'tanggal_bayar' => now(),
        'jumlah'        => $request->dp,
        'tipe'          => 'DP',
        'metode'        => $request->metode_pembayaran,
    ]);
}
        // 4️⃣ STATUS PEMBAYARAN
        $totalBayar = $invoice->payments()->sum('jumlah');
$sisaBayar  = max(0, $invoice->total - $totalBayar);

$invoice->update([
    'status_pembayaran' => $sisaBayar == 0 ? 'Lunas' : 'DP',
    'tanggal_lunas'     => $sisaBayar == 0 ? now() : null,
    'dp'                => $totalBayar, // ✅ TOTAL YANG SUDAH DIBAYAR
]);


        DB::commit();

        return redirect()
            ->route('invoiceOnline.index')
            ->with('success', "Invoice {$invoiceNumber} berhasil dibuat.");

    } catch (\Throwable $e) {

        DB::rollBack();

        report($e); // 🔍 WAJIB UNTUK DEBUG

        return back()->with('error', 'Gagal membuat invoice. Cek log.');
    }
}



    // 👁️ Detail invoice
    public function show($id)
    {
        $invoice = Invoice::with('pelanggan','items')->findOrFail($id);
        return view('admin.invoice.show', compact('invoice'));
    }

    // ✏️ Edit invoice
    public function edit($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        $pelanggans = Pelanggan::all();
        return view('admin.invoice.edit', compact('invoice', 'pelanggans'));
    }

    // 🔄 Update invoice
    public function update(Request $request, $id)
{
    $invoice = Invoice::with('payments')->findOrFail($id);

    $dpLama            = $invoice->dp;
    $statusLama        = $invoice->status_pembayaran;
    $tanggalLunasLama  = $invoice->tanggal_lunas;

    $request->validate([
        'nama_pelanggan'             => 'required|string|max:255',
        'tanggal_mulai'              => 'nullable|date',
        'tanggal_selesai'            => 'nullable|date',
        'prioritas'                  => 'required|string',
        'metode_pembayaran'          => 'required|string',
        'status_produksi'            => 'required|string',
        'dp'                         => 'nullable|numeric|min:0', // 👉 NOMINAL BAYAR
        'items'                      => 'required|array|min:1',
        'items.*.deskripsi_produk'   => 'required|string',
        'items.*.qty'                => 'required|integer|min:1',
        'items.*.harga'              => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();

    try {

        // =========================
        // 1️⃣ UPDATE DATA NON UANG
        // =========================
        $invoice->update([
            'nama_pelanggan'     => $request->nama_pelanggan,
            'tanggal_mulai'      => $request->tanggal_mulai,
            'tanggal_selesai'    => $request->tanggal_selesai,
            'prioritas'          => $request->prioritas,
            'metode_pembayaran'  => $request->metode_pembayaran,
            'status_produksi'    => $request->status_produksi,
        ]);

        // =========================
// 1️⃣ UPDATE ITEM PESANAN
// =========================
$invoice->items()->delete(); // aman, histori bayar tetap

$totalBaru = 0;

foreach ($request->items as $item) {
    $subtotal = $item['qty'] * $item['harga'];
    $totalBaru += $subtotal;

    InvoiceItem::create([
        'invoice_id'       => $invoice->id,
        'deskripsi_produk' => $item['deskripsi_produk'],
        'qty'              => $item['qty'],
        'harga'            => $item['harga'],
        'subtotal'         => $subtotal,
    ]);
}

// update total invoice
$invoice->update([
    'total' => $totalBaru
]);

// =========================
// 2️⃣ HITUNG SISA TAGIHAN
// =========================
$totalSudahBayar = $invoice->payments()->sum('jumlah');
$sisaBayar       = max(0, $invoice->total - $totalSudahBayar);

$inputDp = (float) ($request->dp ?? $dpLama);

// ✅ bayar hanya jika user MENAMBAH DP
$bayarBaru = max(0, $inputDp - $dpLama);

if ($bayarBaru > 0 && $sisaBayar > 0) {

    $jumlahValid = min($bayarBaru, $sisaBayar);

    InvoicePayment::create([
        'invoice_id'    => $invoice->id,
        'tanggal_bayar' => now(),
        'jumlah'        => $jumlahValid,
        'tipe'          => $jumlahValid == $sisaBayar ? 'Pelunasan' : 'DP',
        'metode'        => $request->metode_pembayaran,
    ]);
}

if ($request->status_pembayaran === 'Lunas' && $sisaBayar > 0) {

    InvoicePayment::create([
        'invoice_id'    => $invoice->id,
        'tanggal_bayar' => now(),
        'jumlah'        => $sisaBayar, // 🔥 bayar sisa otomatis
        'tipe'          => 'Pelunasan',
        'metode'        => $request->metode_pembayaran,
    ]);
}

// =========================
// 4️⃣ UPDATE STATUS FINAL
// =========================
$totalBayarAkhir = $invoice->payments()->sum('jumlah');
$sisaAkhir       = max(0, $invoice->total - $totalBayarAkhir);

$invoice->update([
    'status_pembayaran' => $request->status_pembayaran === 'Lunas'
        ? 'Lunas'
        : ($sisaAkhir == 0 ? 'Lunas' : $statusLama),

    'tanggal_lunas' => $request->status_pembayaran === 'Lunas'
        ? now()
        : $tanggalLunasLama,

    'dp' => $totalBayarAkhir,
]);



        DB::commit();

        return redirect()
            ->route('invoiceOnline.index')
            ->with('success', 'Invoice berhasil diperbarui.');

    } catch (\Throwable $e) {

        DB::rollBack();
        report($e);

        return back()->with('error', 'Terjadi kesalahan, cek log.');
    }
}




    // 🖨️ Print invoice
    public function print($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);

        return view('admin.invoice.printonline', [
            'invoice' => $invoice,
            'printMode' => true
        ]);
    }
}
