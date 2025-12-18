<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Jenis;
use App\Models\Varian;
use App\Models\Warna;
use App\Models\ProdukUkuran;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with(['jenis', 'varian', 'warna', 'harga.ukuran'])->get();

        $jenis   = Jenis::orderBy('nama')->get();
        $varian  = Varian::orderBy('nama')->get();
        $warna   = Warna::where('status', 1)->orderBy('nama_warna')->get();

        // ✅ Hanya ambil ukuran yang aktif
        $ukurans = ProdukUkuran::where('status', 1)
                    ->orderBy('nama_ukuran')
                    ->get();

        return view('admin.data_master.data_produk', compact('produks', 'jenis', 'varian', 'warna', 'ukurans'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'jenis_id'  => 'required|exists:jenis,id',
                'varian_id' => 'required|exists:varians,id',
                'warna_id'  => 'required|exists:warnas,id',
            ]);

            $produk = Produk::create($request->only(['jenis_id', 'varian_id', 'warna_id']));

            foreach ($request->harga ?? [] as $data) {

                // ✅ Cek apakah ukuran masih aktif
                $ukuranAktif = ProdukUkuran::where('id', $data['ukuran_id'])
                                ->where('status', 1)
                                ->exists();

                if ($ukuranAktif && !empty($data['harga'])) {
                    $produk->harga()->create([
                        'ukuran_id' => $data['ukuran_id'],
                        'harga'     => $data['harga'],
                        'panjang'   => $data['panjang'] ?? null,
                        'lebar'     => $data['lebar'] ?? null,
                    ]);
                }
            }

            return redirect()->route('admin.master.produk.index')->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Produk $produk)
    {
        try {
            $produk->update($request->only(['jenis_id', 'varian_id', 'warna_id']));

            $produk->harga()->delete();

            foreach ($request->harga ?? [] as $data) {

                // ✅ Pastikan ukurannya hanya yang aktif
                $ukuranAktif = ProdukUkuran::where('id', $data['ukuran_id'])
                                ->where('status', 1)
                                ->exists();

                if ($ukuranAktif && !empty($data['harga'])) {
                    $produk->harga()->create([
                        'ukuran_id' => $data['ukuran_id'],
                        'harga'     => $data['harga'],
                        'panjang'   => $data['panjang'] ?? null,
                        'lebar'     => $data['lebar'] ?? null,
                    ]);
                }
            }

            return redirect()->route('admin.master.produk.index')->with('success', 'Produk berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui produk: ' . $e->getMessage());
        }
    }

    public function destroy(Produk $produk)
    {
        $produk->harga()->delete();
        $produk->delete();

        return redirect()->route('admin.master.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function show($id)
    {
        $produk = Produk::with(['jenis', 'varian', 'warna', 'harga.ukuran'])->find($id);

        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json($produk);
    }
}
