<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Varian;
use Illuminate\Http\Request;

class VarianController extends Controller
{
    public function index()
    {
        $varian = Varian::all();
        return view('admin.data_master.data_varian', compact('varian'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        Varian::create(['nama' => $request->nama]);
        return redirect()->route('admin.master.varian.index')->with('success', 'Varian berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required|string|max:255']);
        $varian = Varian::findOrFail($id);
        $varian->update(['nama' => $request->nama]);
        return redirect()->route('admin.master.varian.index')->with('success', 'Varian berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $varian = Varian::findOrFail($id);
        $varian->delete();
        return redirect()->route('admin.master.varian.index')->with('success', 'Varian berhasil dihapus.');
    }
}


