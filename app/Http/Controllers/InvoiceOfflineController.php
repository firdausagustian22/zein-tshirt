<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{
    Stok,
    Jenis,
    Varian,
    Warna,
    ProdukUkuran,
    Transaksi,
    TransaksiDetail,
    Pelanggan,
    WarnaKategori,
    HargaProduk,
    Produk
};
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceOfflineController extends Controller
{
    public function index()
{
    $transaksis = Transaksi::where('jenis', 'offline')
        ->with('pelanggan','details')
        ->latest()
        ->get();

    return view('admin.invoice.invoice_offline', [
        'transaksis' => $transaksis, // ✅ INI KUNCINYA
        'kategoris'  => WarnaKategori::all(),
        'warnas'     => collect([]),
        'jenis'      => Jenis::all(),
        'varians'    => Varian::all(),
        'ukurans'    => ProdukUkuran::where('status', 1)->get(),
        'pelanggans' => Pelanggan::all(),
    ]);
}


    // ✅ Ambil warna berdasarkan kategori
    public function getWarnaByKategori($kategori_id)
{
    $warnas = Warna::where('kategori_id', $kategori_id)
        ->where('status', 1) // hanya warna aktif
        ->orderBy('nama_warna')
        ->get();

    return response()->json($warnas);
}


    // ✅ Ambil data produk (stok & harga)
    public function getProduk(Request $request)
    {
        $request->validate([
            'warna_id'  => 'required|integer',
            'jenis_id'  => 'required|integer',
            'varian_id' => 'required|integer',
            'ukuran_id' => 'required|integer',
        ]);

        try {

            $ukuran = ProdukUkuran::where('id', $request->ukuran_id)
    ->where('status', 1)
    ->first();

if (!$ukuran) {
    return response()->json([
        'message' => 'Ukuran tidak tersedia / non-aktif',
        'harga' => 0,
        'jumlah_stok' => 0
    ], 404);
}

            $warna = Warna::find($request->warna_id);
            if (!$warna) {
                return response()->json(['message' => 'Warna tidak ditemukan', 'harga' => 0, 'jumlah_stok' => 0], 404);
            }

            $namaWarna = strtolower(trim($warna->nama_warna));

            // Tentukan kategori harga
            if ($namaWarna === 'putih') {
                $targetWarnaNama = 'putih';
            } elseif ($namaWarna === 'misty') {
                $targetWarnaNama = 'misty';
            } else {
                $targetWarnaNama = 'color';
            }

            $targetWarna = Warna::whereRaw('LOWER(TRIM(nama_warna)) = ?', [$targetWarnaNama])->first();
            $targetWarnaId = $targetWarna ? $targetWarna->id : $request->warna_id;

            // Ambil produk master untuk harga
            $produk = Produk::where('jenis_id', $request->jenis_id)
                ->where('varian_id', $request->varian_id)
                ->where('warna_id', $targetWarnaId)
                ->first();

            if (!$produk) {
                $produk = Produk::where('jenis_id', $request->jenis_id)
                    ->where('varian_id', $request->varian_id)
                    ->first();
            }

            // Ambil harga
            $harga = 0;
            if ($produk) {
                $hargaRecord = HargaProduk::where('produk_id', $produk->id)
                    ->where('ukuran_id', $request->ukuran_id)
                    ->first();

                if ($hargaRecord) {
                    $harga = (int) $hargaRecord->harga;
                }
            }

            // Ambil stok aktual
            $stokRecord = Stok::where('jenis_id', $request->jenis_id)
                ->where('varian_id', $request->varian_id)
                ->where('warna_id', $request->warna_id)
                ->where('ukuran_id', $request->ukuran_id)
                ->first();

            $jumlahStok = $stokRecord ? (int) $stokRecord->jumlah_stok : 0;

            return response()->json([
                'harga' => $harga,
                'jumlah_stok' => $jumlahStok,
                'kategori_warna' => $targetWarnaNama,
                'produk_id_for_price' => $produk->id ?? null,
            ]);
        } catch (\Throwable $e) {
            \Log::error('getProduk error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan pada server saat mengambil data produk.',
                'harga' => 0,
                'jumlah_stok' => 0
            ], 500);
        }
    }

    // ✅ Tambahkan ke keranjang
    public function addToCart(Request $request)
    {
        session()->push('keranjang', [
            'stok_id'     => $request->stok_id,
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'qty'         => $request->qty,
            'subtotal'    => $request->harga * $request->qty,
        ]);

        return response()->json(['success' => true]);
    }

    // ✅ Update Qty dari keranjang
    public function updateCartQty(Request $request)
    {
        $keranjang = session('keranjang', []);

        foreach ($keranjang as $index => $item) {
            if ($index == $request->index) {
                $keranjang[$index]['qty'] = $request->qty;
                $keranjang[$index]['subtotal'] = $request->qty * $item['harga'];
            }
        }

        session(['keranjang' => $keranjang]);
        $total = collect($keranjang)->sum('subtotal');

        return response()->json([
            'success' => true,
            'total' => $total
        ]);
    }

    // ✅ Checkout transaksi (pakai tabel transaksi & detail)
    public function checkout(Request $request)
{
    DB::beginTransaction();
    try {
        $data = $request->all();

        // 🔹 Generate nomor invoice offline
        $kodeTransaksi = $this->generateInvoiceOfflineNumber();

        // 🔹 Simpan transaksi (INVOICE OFFLINE)
        $transaksi = Transaksi::create([
            'kode_transaksi'     => $kodeTransaksi,
            'jenis'             => 'offline', // ⬅ WAJIB
            'pelanggan_id'       => $data['pelanggan_id'] ?? null,
            'total'              => $this->hitungTotal($data['keranjang']),
            'metode_pembayaran'  => $data['metode_pembayaran'],
        ]);

        // 🔹 Detail + potong stok
        foreach ($data['keranjang'] as $item) {

            TransaksiDetail::create([
                'transaksi_id' => $transaksi->id,
                'nama_produk'  => "{$item['nama_jenis']} - {$item['nama_varian']} - {$item['nama_warna']} - {$item['nama_ukuran']}",
                'qty'          => $item['qty'],
                'harga'        => $item['harga'],
                'subtotal'     => $item['subtotal'],
            ]);

            $stok = Stok::whereHas('jenis', fn($q) => $q->where('nama', $item['nama_jenis']))
                ->whereHas('varian', fn($q) => $q->where('nama', $item['nama_varian']))
                ->whereHas('warna', fn($q) => $q->where('nama_warna', $item['nama_warna']))
                ->whereHas('ukuran', fn($q) => $q->where('nama_ukuran', $item['nama_ukuran']))
                ->first();

            if ($stok) {
                $stok->jumlah_stok -= $item['qty'];
                $stok->save();
            }
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'id'      => $transaksi->id,
            'kode'    => $kodeTransaksi,
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage(),
        ]);
    }
}


// Helper untuk hitung total
private function hitungTotal($keranjang)
{
    return collect($keranjang)->sum('subtotal');
}

    // ✅ Cetak PDF
    public function print($id)
{
    $transaksi = Transaksi::with('details', 'pelanggan')->findOrFail($id);

    return view('admin.invoice.print', compact('transaksi'));
}



private function generateInvoiceOfflineNumber()
{
    $tahun  = now()->year; // contoh: 2026
    $prefix = "INV-OFF-{$tahun}-";

    // Ambil invoice terakhir di tahun yang sama
    $last = Transaksi::where('jenis', 'offline')
        ->where('kode_transaksi', 'LIKE', $prefix . '%')
        ->orderByDesc('kode_transaksi')
        ->first();

    $nextNumber = 1;

    if ($last) {
        // Ambil 4 digit terakhir
        $lastNumber = (int) substr($last->kode_transaksi, -4);
        $nextNumber = $lastNumber + 1;
    }

    return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
}

}