<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Jenis;
use Illuminate\Http\Request;

class JenisController extends Controller
{
    public function index()
    {
        $jenis = Jenis::all();
        return view('admin.data_master.data_jenis', compact('jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Jenis::create(['nama' => $request->nama]);

        return redirect()->route('admin.master.jenis.index')
                         ->with('success', 'Jenis berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $jenis = Jenis::findOrFail($id);
        $jenis->update(['nama' => $request->nama]);

        return redirect()->route('admin.master.jenis.index')
                         ->with('success', 'Jenis berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jenis = Jenis::findOrFail($id);
        $jenis->delete();

        return redirect()->route('admin.master.jenis.index')
                         ->with('success', 'Jenis berhasil dihapus.');
    }
}
