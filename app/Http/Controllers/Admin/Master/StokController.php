<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Stok;
use App\Models\Jenis;
use App\Models\Varian;
use App\Models\Warna;
use App\Models\ProdukUkuran;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index(Request $request)
{
    $stoks = Stok::with(['jenis', 'varian', 'warna', 'ukuran'])
        ->when($request->jenis_id, function ($q) use ($request) {
            $q->where('jenis_id', $request->jenis_id);
        })
        ->when($request->varian_id, function ($q) use ($request) {
            $q->where('varian_id', $request->varian_id);
        })
        ->when($request->warna_id, function ($q) use ($request) {
            $q->where('warna_id', $request->warna_id);
        })
        ->when($request->ukuran_id, function ($q) use ($request) {
            $q->where('ukuran_id', $request->ukuran_id);
        })
        ->get();

    $jenis = Jenis::all();
    $varian = Varian::all();
    $warna = Warna::where('status', 1)->get();
    $ukurans = ProdukUkuran::all();

    return view('admin.data_stok', compact(
        'stoks', 'jenis', 'varian', 'warna', 'ukurans'
    ));
}

    // 🔹 Generate kode produk otomatis berdasarkan tanggal
    private function generateKodeProduk()
    {
        $tanggal = date('Ymd');
        $countHariIni = Stok::whereDate('created_at', now()->toDateString())->count() + 1;
        $nomorUrut = str_pad($countHariIni, 3, '0', STR_PAD_LEFT);
        return 'PRD-' . $tanggal . '-' . $nomorUrut;
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_id' => 'required|exists:jenis,id',
            'varian_id' => 'required|exists:varians,id',
            'warna_id' => 'required|exists:warnas,id',
            'ukuran_id' => 'required|exists:produk_ukurans,id',
            'jumlah_stok' => 'required|integer|min:0',
        ]);

        $kodeProduk = $this->generateKodeProduk();

        $stok = new Stok();
        $stok->kode_produk = $kodeProduk;
        $stok->jenis_id = $request->jenis_id;
        $stok->varian_id = $request->varian_id;
        $stok->warna_id = $request->warna_id;
        $stok->ukuran_id = $request->ukuran_id;
        $stok->jumlah_stok = $request->jumlah_stok;
        $stok->save();

        return redirect()->back()->with('success', 'Stok produk berhasil ditambahkan dengan kode ' . $kodeProduk . '!');
    }

    public function edit($id)
    {
        $stok = Stok::findOrFail($id);
        $jenis = Jenis::all();
        $varian = Varian::all();
        $warna = Warna::all();
        $ukurans = ProdukUkuran::all();

        return view('admin.data_master.edit_stok', compact('stok', 'jenis', 'varian', 'warna', 'ukurans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_id' => 'required|exists:jenis,id',
            'varian_id' => 'required|exists:varians,id',
            'warna_id' => 'required|exists:warnas,id',
            'ukuran_id' => 'required|exists:produk_ukurans,id',
            'jumlah_stok' => 'required|integer|min:0',
        ]);

        $stok = Stok::findOrFail($id);
        $stok->jenis_id = $request->jenis_id;
        $stok->varian_id = $request->varian_id;
        $stok->warna_id = $request->warna_id;
        $stok->ukuran_id = $request->ukuran_id;
        $stok->jumlah_stok = $request->jumlah_stok;
        $stok->save();

        return redirect()->route('admin.master.stok.index')->with('success', 'Data stok berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $stok = Stok::findOrFail($id);
        $stok->delete();

        return redirect()->back()->with('success', 'Data stok berhasil dihapus!');
    }
}
