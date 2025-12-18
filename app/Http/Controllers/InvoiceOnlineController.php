<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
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
        $lastNumber = Invoice::select(DB::raw("MAX(CAST(SUBSTRING(invoice_number, 8) AS UNSIGNED)) as max_num"))
            ->value('max_num');

        $nextNumber = $lastNumber ? $lastNumber + 1 : 1;
        $invoice_number = 'INV-ON-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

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
            'status_pembayaran'  => 'required|string',
            'status_produksi'    => 'required|string',
            'dp'                 => 'nullable|numeric|min:0',
            'items.*.deskripsi_produk' => 'required|string',
            'items.*.qty'        => 'required|integer|min:1',
            'items.*.harga'      => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {

            // 🔒 LOCK untuk menghindari duplikasi (DIPERBAIKI)
            $lastNumber = Invoice::lockForUpdate()
                ->select(DB::raw("MAX(CAST(SUBSTRING(invoice_number, 8) AS UNSIGNED)) as max_num"))
                ->value('max_num');

            $nextNumber = $lastNumber ? $lastNumber + 1 : 1;
            $invoiceNumber = 'INV-ON-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // Simpan invoice
            $invoice = Invoice::create([
                'pelanggan_id'       => $request->pelanggan_id,
                'invoice_number'     => $invoiceNumber,
                'nama_pelanggan'     => $request->nama_pelanggan,
                'tanggal_pesan'      => $request->tanggal_pesan,
                'tanggal_mulai'      => $request->tanggal_mulai,
                'tanggal_selesai'    => $request->tanggal_selesai,
                'prioritas'          => $request->prioritas,
                'metode_pembayaran'  => $request->metode_pembayaran,
                'status_pembayaran'  => $request->status_pembayaran,
                'status_produksi'    => $request->status_produksi,
                'dp'                 => $request->dp ?? 0,
                'total'              => 0,
            ]);

            // Simpan item
            $total = 0;
            foreach ($request->items as $item) {
                $subtotal = $item['qty'] * $item['harga'];
                $total += $subtotal;

                InvoiceItem::create([
                    'invoice_id'        => $invoice->id,
                    'deskripsi_produk'  => $item['deskripsi_produk'],
                    'qty'               => $item['qty'],
                    'harga'             => $item['harga'],
                    'subtotal'          => $subtotal,
                ]);
            }

            // Update total
            $invoice->update(['total' => $total]);

            DB::commit();

            return redirect()
                ->route('invoiceOnline.index')
                ->with('success', "Invoice {$invoiceNumber} berhasil dibuat dan disimpan.");

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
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
        $invoice = Invoice::findOrFail($id);

        $request->validate([
            'nama_pelanggan'     => 'required|string|max:255',
            'tanggal_mulai'      => 'nullable|date',
            'tanggal_selesai'    => 'nullable|date',
            'prioritas'          => 'required|string',
            'metode_pembayaran'  => 'required|string',
            'status_pembayaran'  => 'required|string',
            'status_produksi'    => 'required|string',
            'dp'                 => 'nullable|numeric|min:0',
        ]);

        // Lock DP jika Lunas
        if ($invoice->status_pembayaran === 'Lunas') {
            $request->merge([
                'dp'           => $invoice->dp,
                'tanggal_lunas'=> $invoice->tanggal_lunas
            ]);
        }

        // Set tanggal lunas
        if ($invoice->status_pembayaran !== 'Lunas' && $request->status_pembayaran === 'Lunas') {
            $request->merge([
                'tanggal_lunas' => now(),
            ]);
        }

        $invoice->update($request->only([
            'nama_pelanggan',
            'tanggal_mulai',
            'tanggal_selesai',
            'prioritas',
            'metode_pembayaran',
            'status_pembayaran',
            'status_produksi',
            'dp',
            'tanggal_lunas'
        ]));

        return redirect()
            ->route('invoiceOnline.index')
            ->with('success', 'Invoice berhasil diperbarui.');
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
