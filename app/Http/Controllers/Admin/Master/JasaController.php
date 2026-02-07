<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Produk;
use App\Models\Jenis;
use App\Models\Varian;
use App\Models\ProdukUkuran;
use App\Models\HargaProduk;
use App\Models\ProdukImage;
use App\Models\Warna;

class JasaController extends Controller
{
    public function index()
    {
        // PERBAIKAN 1: Filter hanya 'tipe' = 'jasa' agar Produk Kaos TIDAK MUNCUL
        $jasas = Produk::with(['jenis', 'varian', 'harga.ukuran', 'images'])
                    ->where('tipe', 'jasa') 
                    ->latest()
                    ->get();
        
        $dataJenis   = Jenis::orderBy('nama', 'asc')->get();
        $dataVarian  = Varian::orderBy('nama', 'asc')->get();
        $dataUkuran  = ProdukUkuran::orderBy('urutan', 'asc')->get();

        return view('admin.data_master.data_jasa', compact('jasas', 'dataJenis', 'dataVarian', 'dataUkuran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jasa'   => 'required|string|max:255',
            'jenis_id'    => 'required|exists:jenis,id',
            'varian_id'   => 'required|exists:varians,id',
            // Validasi array harga
            'harga'       => 'required|array',
            'harga.*.ukuran_id' => 'required',
            'harga.*.harga'     => 'required',
        ]);

        DB::beginTransaction();
        try {
            $warnaDefault = Warna::first(); // Dummy warna

            // 1. Simpan Produk dengan TIPE = JASA
            $produk = Produk::create([
                'tipe'        => 'jasa', // <--- PENTING
                'name'        => $request->nama_jasa,
                'slug'        => Str::slug($request->nama_jasa . '-' . Str::random(5)),
                'jenis_id'    => $request->jenis_id,
                'varian_id'   => $request->varian_id,
                'warna_id'    => $warnaDefault->id ?? 1,
                'is_active'   => 1,
                'description' => 'Jasa: ' . $request->nama_jasa,
            ]);

            // 2. Simpan Harga (Looping Array of Objects dari Alpine)
            if (!empty($request->harga)) {
                foreach ($request->harga as $item) {
                    // PERBAIKAN: Cara baca array $item['key']
                    $hargaClean = (int) str_replace('.', '', $item['harga']);
                    
                    if ($hargaClean > 0) {
                        HargaProduk::create([
                            'produk_id' => $produk->id,
                            'ukuran_id' => $item['ukuran_id'],
                            'harga'     => $hargaClean,
                            'panjang'   => $item['panjang'] ?? 0,
                            'lebar'     => $item['lebar'] ?? 0,
                            // 'ld'     => $item['ld'] ?? 0, // Jika ada kolom LD
                        ]);
                    }
                }
            }

            // 3. Simpan Gambar
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store('produk_images', 'public');
                    
                    ProdukImage::create([
                        'produk_id'  => $produk->id,
                        'image'      => $path, // <--- UBAH DARI 'image_path' JADI 'image'
                        'is_primary' => ($index === 0) ? 1 : 0
                    ]);

                    if ($index === 0) {
                        $produk->update(['image' => $path]);
                    }
                }
            }
            DB::commit();
            return back()->with('success', 'Data Jasa berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jasa' => 'required|string|max:255',
            'harga'     => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $produk = Produk::findOrFail($id);

            // Update Info Utama
            $produk->update([
                'name'      => $request->nama_jasa,
                'jenis_id'  => $request->jenis_id,
                'varian_id' => $request->varian_id,
            ]);

            // Update Harga: Hapus lama, insert baru (Strategi paling aman untuk array dinamis)
            HargaProduk::where('produk_id', $produk->id)->delete();

            if (!empty($request->harga)) {
                foreach ($request->harga as $item) {
                    $hargaClean = (int) str_replace('.', '', $item['harga']);
                    
                    if ($hargaClean > 0) {
                        HargaProduk::create([
                            'produk_id' => $produk->id,
                            'ukuran_id' => $item['ukuran_id'],
                            'harga'     => $hargaClean,
                            'panjang'   => $item['panjang'] ?? 0,
                            'lebar'     => $item['lebar'] ?? 0,
                        ]);
                    }
                }
            }

            // Tambah Gambar Baru (jika ada)
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $path = $file->store('produk_images', 'public');
                    ProdukImage::create([
                        'produk_id'  => $produk->id,
                        'image'      => $path, // <--- UBAH DARI 'image_path' JADI 'image'
                        'is_primary' => 0
                    ]);
                }
            }

            DB::commit();
            return back()->with('success', 'Data Jasa berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        foreach ($produk->images as $img) {
            if (Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }
        $produk->delete();
        return back()->with('success', 'Data Jasa berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->is_active = !$produk->is_active;
        $produk->save();
        return back()->with('success', 'Status berhasil diubah.');
    }
}