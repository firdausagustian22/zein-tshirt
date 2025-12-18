<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisKain;

class JenisKainController extends Controller
{
    public function index()
    {
        $data = JenisKain::latest()->get();
        return view('admin.data_master.jenis_kain.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'prefix' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        JenisKain::create($request->all());

        return back()->with('success', 'Jenis kain berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $jenis = JenisKain::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'prefix' => 'required|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $jenis->update($request->all());

        return back()->with('success', 'Jenis kain berhasil diperbarui');
    }

    public function destroy($id)
    {
        $jenis = JenisKain::findOrFail($id);
        $jenis->delete();

        return back()->with('success', 'Jenis kain berhasil dihapus');
    }
}
