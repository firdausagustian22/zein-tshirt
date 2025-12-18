<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggans = Pelanggan::latest()->get();
        return view('admin.data_master.data_pelanggan', compact('pelanggans'));
    }

    /**
     * 🔍 API untuk autocomplete (Invoice)
     */
    public function search(Request $request)
{
    $keyword = $request->get('q');

    $pelanggan = Pelanggan::where('nama', 'like', "%$keyword%")
                ->limit(10)
                ->get(['id', 'nama', 'nomor_telepon', 'alamat']);

    return response()->json($pelanggan);
}


    /**
     * 🟢 Store biasa (halaman data pelanggan)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:20',
            'email' => 'nullable|email',
            'alamat' => 'required|string|max:255',
        ]);

        Pelanggan::create($validated);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * 🟡 Store AJAX (dari halaman Invoice)
     */
    public function storeAjax(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:20',
            'email' => 'nullable|email',
            'alamat' => 'required|string|max:255',
        ]);

        $pelanggan = Pelanggan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pelanggan berhasil ditambahkan.',
            'data' => $pelanggan
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_telepon' => 'required|string|max:20',
            'email' => 'nullable|email',
            'alamat' => 'required|string|max:255',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($validated);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
