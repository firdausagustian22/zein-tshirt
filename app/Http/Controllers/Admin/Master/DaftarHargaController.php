<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Harga;
use App\Models\Warna;
use App\Models\ProdukUkuran;

class DaftarHargaController extends Controller
{
    public function index()
    {
        // Ambil data harga lengkap dengan relasinya
        $hargas = Harga::with(['warna', 'ukuran'])->latest()->get();
        $warnaList = Warna::orderBy('nama_warna', 'asc')->get();
        $ukuranList = ProdukUkuran::orderBy('nama_ukuran', 'asc')->get();

        return view('admin.data_master.data_harga', compact('hargas', 'warnaList', 'ukuranList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'warna_id' => 'required|exists:warnas,id',
            'ukuran_id' => 'required|exists:produk_ukurans,id',
            'jenis_produk' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        Harga::create($validated);

        return redirect()->route('admin.master.harga.index')->with('success', 'Data harga berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'warna_id' => 'required|exists:warnas,id',
            'ukuran_id' => 'required|exists:produk_ukurans,id',
            'jenis_produk' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
            'harga_satuan' => 'required|numeric|min:0',
        ]);

        $harga = Harga::findOrFail($id);
        $harga->update($validated);

        return redirect()->route('admin.master.harga.index')->with('success', 'Data harga berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $harga = Harga::findOrFail($id);
        $harga->delete();

        return redirect()->route('admin.master.harga.index')->with('success', 'Data harga berhasil dihapus.');
    }
}
