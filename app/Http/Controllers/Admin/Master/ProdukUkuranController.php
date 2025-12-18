<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\ProdukUkuran;
use Illuminate\Http\Request;

class ProdukUkuranController extends Controller
{
    public function index()
    {
        $ukurans = ProdukUkuran::orderBy('id')->get();
        return view('admin.data_master.data_ukuran', compact('ukurans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ukuran' => 'required|string|max:10|unique:produk_ukurans,nama_ukuran',
        ]);

        ProdukUkuran::create($validated);

        return redirect()->route('admin.master.ukuran.index')
                         ->with('success', 'Ukuran berhasil ditambahkan.');
    }

    public function update(Request $request, ProdukUkuran $ukuran)
    {
        $validated = $request->validate([
            'nama_ukuran' => 'required|string|max:10|unique:produk_ukurans,nama_ukuran,' . $ukuran->id,
        ]);

        $ukuran->update($validated);

        return redirect()->route('admin.master.ukuran.index')
                         ->with('success', 'Ukuran berhasil diperbarui.');
    }

    public function toggleStatus(ProdukUkuran $ukuran)
    {
        $ukuran->status = !$ukuran->status;
        $ukuran->save();

        return redirect()->route('admin.master.ukuran.index')
                         ->with('success', 'Status ukuran berhasil diubah.');
    }
}
