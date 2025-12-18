<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\StokKain;
use App\Models\JenisKain;
use App\Models\Warna;
use App\Models\PotongHistory;
use Illuminate\Http\Request;

class StokKainController extends Controller
{
    /**
     * Generate kode kain otomatis.
     * Format: PREFIX-KODEWARNA-XX
     */
    private function generateKodeKain($jenisKainPrefix, $kodeWarna)
{
    $last = StokKain::whereHas('jenisKain', function ($q) use ($jenisKainPrefix) {
                    $q->where('prefix', $jenisKainPrefix);
                })
                ->whereHas('warna', function ($q) use ($kodeWarna) {
                    $q->where('kode_hex', $kodeWarna); // ← FIX di sini
                })
                ->orderBy('id', 'desc')
                ->first();

    $batch = "01";

    if ($last) {
        $parts = explode('-', $last->kode_kain);

        if (count($parts) === 3 && is_numeric($parts[2])) {
            $batchNum = intval($parts[2]) + 1;
            $batch = str_pad($batchNum, 2, "0", STR_PAD_LEFT);
        }
    }

    return $jenisKainPrefix . "-" . $kodeWarna . "-" . $batch;
}



    /**
     * Tampilkan data stok kain.
     */
    public function index(Request $request)
{
    $query = StokKain::with(['jenisKain', 'warna']);

    // 🔍 FILTER SEARCH UMUM
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('kode_kain', 'like', "%$search%")
              ->orWhere('keterangan', 'like', "%$search%");
        });
    }

    // 🔍 FILTER JENIS KAIN
    if ($request->filled('jenis_kain_id')) {
        $query->where('jenis_kain_id', $request->jenis_kain_id);
    }

    // 🔍 FILTER WARNA
    if ($request->filled('warna_id')) {
        $query->where('warna_id', $request->warna_id);
    }

    $stokKains = $query->latest()->get();
    $jenisKain = JenisKain::all();
    $warna = Warna::where('status', 1)->get();

    return view('admin.data_stokkain', compact('stokKains', 'jenisKain', 'warna'));
}




    /**
     * Simpan data stok baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_kain_id' => 'required|exists:jenis_kain,id',
            'warna_id' => 'required|exists:warnas,id',   // FIX
            'tgl_beli' => 'required|date',
            'jumlah_beli' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $jenis = JenisKain::findOrFail($request->jenis_kain_id);
        $warna = Warna::findOrFail($request->warna_id);

        // Generate kode kain
       $kodeKain = $this->generateKodeKain($jenis->prefix, $warna->kode_hex);


        StokKain::create([
            'jenis_kain_id' => $request->jenis_kain_id,
            'warna_id' => $request->warna_id,
            'kode_kain' => $kodeKain,
            'tgl_beli' => $request->tgl_beli,
            'jumlah_beli' => $request->jumlah_beli,
            'total_potong' => 0,
            'total_baju_jadi' => 0,
            'sisa_kain' => $request->jumlah_beli,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Data stok kain berhasil ditambahkan!');
    }

    /**
     * Update stok kain.
     */
    public function update(Request $request, $id)
    {
        $stok = StokKain::findOrFail($id);

        $request->validate([
            'jenis_kain_id' => 'required|exists:jenis_kain,id',
            'warna_id' => 'required|exists:warnas,id', // FIX
            'tgl_beli' => 'required|date',
            'jumlah_beli' => 'required|numeric|min:0',
            'total_potong' => 'nullable|numeric|min:0',
            'total_baju_jadi' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $jenis = JenisKain::findOrFail($request->jenis_kain_id);
        $warna = Warna::findOrFail($request->warna_id);

        // Jika jenis atau warna berubah → kode baru
        if ($stok->jenis_kain_id != $request->jenis_kain_id || $stok->warna_id != $request->warna_id) {
            $kodeKain = $this->generateKodeKain($jenis->prefix, $warna->kode_hex);
        } else {
            $kodeKain = $stok->kode_kain;
        }

        $totalPotong = $request->total_potong ?? $stok->total_potong;
        $totalBaju = $request->total_baju_jadi ?? $stok->total_baju_jadi;

        $stok->update([
            'jenis_kain_id' => $request->jenis_kain_id,
            'warna_id' => $request->warna_id,
            'kode_kain' => $kodeKain,
            'tgl_beli' => $request->tgl_beli,
            'jumlah_beli' => $request->jumlah_beli,
            'total_potong' => $totalPotong,
            'total_baju_jadi' => $totalBaju,
            'sisa_kain' => $request->jumlah_beli - $totalPotong,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Data stok kain berhasil diperbarui!');
    }

    public function catatPotong(Request $request, $id)
{
    $request->validate([
        'tgl_potong' => 'required|date',
        'jumlah_potong' => 'required|numeric|min:0.01',
        'jumlah_baju' => 'required|integer|min:0',
    ]);

    $stok = StokKain::findOrFail($id);

    // Cek jika potongan melebihi sisa
    if ($request->jumlah_potong > $stok->sisa_kain) {
        return back()->with('error', 'Jumlah potong melebihi sisa kain!');
    }

    PotongHistory::create([
        'stok_kain_id' => $id,
        'tgl_potong' => $request->tgl_potong,
        'jumlah_potong' => $request->jumlah_potong,
        'jumlah_baju' => $request->jumlah_baju,
    ]);

    // UPDATE FIELDS
    $stok->total_potong += $request->jumlah_potong;
    $stok->sisa_kain -= $request->jumlah_potong;
    $stok->total_baju_jadi += $request->jumlah_baju;
    $stok->tgl_potong_terakhir = $request->tgl_potong;

    $stok->save();

    return back()->with('success', 'Pemotongan berhasil dicatat.');
}

public function cetakLabel($id)
{
    $data = StokKain::with(['jenisKain', 'warna'])->findOrFail($id);

    return view('admin.label', compact('data'));
}



    /**
     * Hapus data stok kain.
     */
    public function destroy($id)
    {
        $stok = StokKain::findOrFail($id);
        $stok->delete();

        return back()->with('success', 'Data stok kain berhasil dihapus!');
    }
}
