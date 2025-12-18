<?php

namespace App\Http\Controllers\Admin\Master;
use App\Http\Controllers\Controller;
use App\Models\WarnaKategori;
use Illuminate\Http\Request;

class WarnaKategoriController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        WarnaKategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->back()->with('success', 'Kategori warna berhasil ditambahkan!');
    }
}
