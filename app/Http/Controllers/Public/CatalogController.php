<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Harga;
use App\Models\Warna;
use App\Models\WarnaKategori;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        // Ambil semua harga dengan relasi warna & ukuran
        $hargas = Harga::with(['warna', 'ukuran'])->get();

        // Ambil harga yang spesifik jika dibutuhkan di view
        $kaosPolos = $hargas->where('jenis_produk', 'like', '%Kaos Polos%');
        $sablonDTF = $hargas->where('jenis_produk', 'like', '%Sablon DTF%');

        // Ambil kategori warna dan warnanya
        $kategoriWarnas = WarnaKategori::with('warnas')->get();

        // Kirim semua variabel ke view
        return view('catalog.index', compact('hargas', 'kaosPolos', 'sablonDTF', 'kategoriWarnas'));
    }
}
