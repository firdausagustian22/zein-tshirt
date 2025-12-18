<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Warna;
use App\Models\WarnaKategori;
use Illuminate\Http\Request;

class WarnaController extends Controller
{
    public function index()
    {
        $warnas = Warna::with('kategori')->orderBy('id', 'desc')->get();
        $kategoriWarnas = WarnaKategori::all();

        return view('admin.data_master.data_warna', compact('warnas', 'kategoriWarnas'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255'
        ]);

        WarnaKategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('admin.master.warna.index')
            ->with('success', 'Kategori warna berhasil ditambahkan.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_warna'   => 'required|string|max:255',
            'kode_hex'     => 'nullable|string|max:10',
            'kategori_id'  => 'required|exists:warna_kategoris,id',
        ]);

        Warna::create([
            'nama_warna'  => $request->nama_warna,
            'kode_hex'    => $request->kode_hex,
            'kategori_id' => $request->kategori_id,
            'status'      => 1, // otomatis tersedia
        ]);

        return redirect()->route('admin.master.warna.index')
            ->with('success', 'Warna baru berhasil ditambahkan.');
    }

    public function update(Request $request, Warna $warna)
    {
        $request->validate([
            'nama_warna'   => 'required|string|max:255',
            'kode_hex'     => 'nullable|string|max:10',
            'kategori_id'  => 'required|exists:warna_kategoris,id',
        ]);

        $warna->update([
            'nama_warna'  => $request->nama_warna,
            'kode_hex'    => $request->kode_hex,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('admin.master.warna.index')
            ->with('success', 'Data warna berhasil diperbarui.');
    }

    /**
     * Toggle status warna (Tersedia / Tidak Tersedia)
     */
    public function toggleStatus(Warna $warna)
    {
        $warna->status = $warna->status ? 0 : 1; // toggle
        $warna->save();

        return redirect()->route('admin.master.warna.index')
            ->with('success', 'Status warna berhasil diperbarui.');
    }

    // Jika kategori tetap boleh dihapus
    public function destroyKategori(WarnaKategori $kategori)
    {
        $kategori->delete();

        return redirect()->route('admin.master.warna.index')
            ->with('success', 'Kategori warna berhasil dihapus.');
    }
}
