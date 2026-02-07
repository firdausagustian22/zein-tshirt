<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Jenis;
use App\Models\Varian;
use App\Models\Warna;
use App\Models\ProdukUkuran;
use App\Models\HargaProduk;
use App\Models\ProdukImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
   public function index()
    {
        // PERBAIKAN: Tambahkan where('tipe', 'barang') atau where('tipe', '!=', 'jasa')
        // Asumsi default 'barang' jika kolom tipe null/default
        $produks = Produk::with(['jenis', 'varian', 'warna', 'harga.ukuran'])
                    ->where('tipe', 'barang') 
                    ->latest()
                    ->get();

        return view('admin.data_master.data_produk', compact('produks'));
    }

    public function create()
    {
        
        $jenis = Jenis::orderBy('id', 'asc')->get();       
        $varian = Varian::orderBy('id', 'asc')->get();
        
        // LOGIKA WARNA KHUSUS (Putih, Misty, Color, None)
        
        $targetWarna = ['Putih', 'Misty', 'Color', 'None'];
        $warna = Warna::where('status', 1)
    ->whereIn('nama_warna', $targetWarna)
    ->get()
    ->map(function ($item) {
        // 🔴 LOGIKA KHUSUS: NONE TIDAK PUNYA WARNA
        if (strtolower($item->nama_warna) === 'none') {
            $item->kode_hex = null;      // tidak ada warna
            $item->is_color = false;     // penanda optional
        } else {
            $item->is_color = true;
        }
        return $item;
    })
    ->sortBy(function($item) use ($targetWarna) {
        return array_search($item->nama_warna, $targetWarna);
    });


        $ukurans = ProdukUkuran::where('status', 1)->orderBy('urutan', 'asc')->get();

        return view('admin.data_master.produk.create', compact('jenis', 'varian', 'warna', 'ukurans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_id'  => 'required',
            'varian_id' => 'required',
            'warna_id'  => 'required',
            'name'      => 'required|string|max:255',
            'images'    => 'nullable|array|max:10',
            'images.*'  => 'image|mimes:jpeg,png,jpg,webp|max:2048', 
        ]);

        DB::beginTransaction();
        try {
            // 1. Simpan Data Utama
            $data = [
                'jenis_id'    => $request->jenis_id,
                'varian_id'   => $request->varian_id,
                'warna_id'    => $request->warna_id,
                'name'        => $request->name,
                'description' => $request->description,
                'is_active'   => $request->has('is_active') ? 1 : 0,
                'image'       => null,
            ];

            $produk = Produk::create($data);

            // 2. Simpan Gambar (Multi Upload)
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store('produk_images', 'public');

                    ProdukImage::create([
                        'produk_id' => $produk->id,
                        'image'     => $path
                    ]);

                    // Gambar pertama jadi thumbnail utama
                    if ($index === 0) {
                        $produk->update(['image' => $path]);
                    }
                }
            }

            // 3. Simpan Harga
            if ($request->harga && is_array($request->harga)) {
                foreach ($request->harga as $item) {
                    $cleanHarga = isset($item['harga']) ? str_replace(['Rp', '.', ' '], '', $item['harga']) : 0;

                    if (!empty($item['ukuran_id']) && $cleanHarga > 0) {
                        HargaProduk::create([
                            'produk_id' => $produk->id,
                            'ukuran_id' => $item['ukuran_id'],
                            'harga'     => $cleanHarga,
                            'panjang'   => $item['panjang'] ?? null,
                            'lebar'     => $item['lebar'] ?? null,
                            'ld'        => $item['ld'] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('admin.master.produk.index')->with('success', 'Produk Berhasil Ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        try {
            // Load relasi 'harga.ukuran' agar nama ukuran muncul di form edit
            $produk = Produk::with([
            'jenis',
            'varian',
            'warna',
            'harga',
            'harga.ukuran',
            'images'
        ])->findOrFail($id);    

            $jenis = Jenis::orderBy('id', 'asc')->get();
            $varian = Varian::orderBy('id', 'asc')->get();
            
            // LOGIKA WARNA KHUSUS
            $targetWarna = ['Putih', 'Misty', 'Color', 'None'];
            $warna = Warna::where('status', 1)
    ->whereIn('nama_warna', $targetWarna)
    ->get()
    ->map(function ($item) {
        // 🔴 LOGIKA KHUSUS: NONE TIDAK PUNYA WARNA
        if (strtolower($item->nama_warna) === 'none') {
            $item->kode_hex = null;      // tidak ada warna
            $item->is_color = false;     // penanda optional
        } else {
            $item->is_color = true;
        }
        return $item;
    })
    ->sortBy(function($item) use ($targetWarna) {
        return array_search($item->nama_warna, $targetWarna);
    });


            $ukurans = ProdukUkuran::where('status', 1)->orderBy('urutan', 'asc')->get();

            return view('admin.data_master.produk.edit', compact('produk', 'jenis', 'varian', 'warna', 'ukurans'));
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memuat data: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_id'  => 'required',
            'varian_id' => 'required',
            'warna_id'  => 'required',
            'name'      => 'required|string|max:255',
            'images'    => 'nullable|array|max:10',
            'images.*'  => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $produk = Produk::findOrFail($id);
            
            // 1. Update Data Utama
            $produk->update([
                'jenis_id'    => $request->jenis_id,
                'varian_id'   => $request->varian_id,
                'warna_id'    => $request->warna_id,
                'name'        => $request->name,
                'description' => $request->description,
                'is_active'   => $request->has('is_active') ? 1 : 0, 
            ]);

            // 2. Hapus Gambar (Removed Images)
            if ($request->has('removed_images')) {
                foreach ($request->removed_images as $imgId) {
                    $img = ProdukImage::find($imgId);
                    if ($img) {
                        // Hapus file fisik
                        if (Storage::exists('public/' . $img->image)) {
                            Storage::delete('public/' . $img->image);
                        }
                        // Hapus dari DB
                        $img->delete();
                    }
                }
            }

            // 3. Tambah Gambar Baru
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $path = $file->store('produk_images', 'public');
                    ProdukImage::create([
                        'produk_id' => $produk->id,
                        'image'     => $path
                    ]);
                }
            }

            // Update Thumbnail Utama (Ambil gambar pertama yang tersisa)
            $firstImage = ProdukImage::where('produk_id', $produk->id)->first();
            $produk->update(['image' => $firstImage ? $firstImage->image : null]);

            // 4. Update Harga
            HargaProduk::where('produk_id', $produk->id)->delete();

            if ($request->has('harga') && is_array($request->harga)) {
                foreach ($request->harga as $h) {
                    $hargaClean = isset($h['harga']) ? str_replace(['.', 'Rp', ' '], '', $h['harga']) : 0;
                    
                    if ($hargaClean > 0 && !empty($h['ukuran_id'])) {
                        HargaProduk::create([
                            'produk_id' => $produk->id,
                            'ukuran_id' => $h['ukuran_id'],
                            'harga'     => $hargaClean,
                            'panjang'   => $h['panjang'] ?? null,
                            'lebar'     => $h['lebar'] ?? null,
                            'ld'        => $h['ld'] ?? null,
                        ]);
                    }
                }
            }
            
            DB::commit();
            return redirect()->route('admin.master.produk.index')->with('success', 'Data Produk Berhasil Diperbarui');

        } catch (\Exception $e) {
            DB::rollBack(); 
            return back()->with('error', 'Gagal memperbarui produk: ' . $e->getMessage())->withInput();
        }
    }

    public function duplicate($id)
    {
        try {
            $produk = Produk::with(['harga', 'images'])->findOrFail($id);
            
            DB::beginTransaction();

            $newProduk = $produk->replicate();
            $newProduk->name = $produk->name . ' (Copy)';
            $newProduk->created_at = now();
            $newProduk->save();

            foreach ($produk->harga as $harga) {
                $newHarga = $harga->replicate();
                $newHarga->produk_id = $newProduk->id;
                $newHarga->save();
            }

            foreach ($produk->images as $img) {
                $newImg = $img->replicate();
                $newImg->produk_id = $newProduk->id;
                $newImg->save();
            }

            DB::commit();
            return redirect()->route('admin.master.produk.edit', $newProduk->id)->with('success', 'Produk diduplikasi. Silakan edit.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal duplikat: ' . $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        try {
            $produk = Produk::findOrFail($id);
            $produk->is_active = !$produk->is_active;
            $produk->save();
            $statusMsg = $produk->is_active ? 'DIAKTIFKAN' : 'DINONAKTIFKAN';
            return back()->with('success', "Status Produk Berhasil $statusMsg.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update status: ' . $e->getMessage());
        }
    }

    // ✅ API Show untuk Modal Detail (DIPERBAIKI SESUAI REQUEST)
    public function show($id)
    {
        $produk = Produk::with(['jenis', 'varian', 'warna', 'harga.ukuran'])->find($id);
        
        if (!$produk) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }
        
        return response()->json($produk);
    }
}