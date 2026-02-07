<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

// 1. Model Konten (Slide, About, dll - Sudah ada sebelumnya)
use App\Models\Slide;
use App\Models\CompanyStat;
use App\Models\CompanyProfile;
use App\Models\Testimonial;

// 2. MODEL UNTUK KATALOG (Sesuai Pilihan Anda)
use App\Models\Produk;
use App\Models\HargaProduk;
use App\Models\ProdukUkuran;
use App\Models\Varian;
use App\Models\Warna;
use App\Models\WarnaKategori;
use App\Models\Jenis;

class ContentController extends Controller
{
    // =========================================================================
    // 1. MANAJEMEN SLIDE BERANDA
    // =========================================================================
    
    public function slidesIndex()
    {
        // Mengambil data urut berdasarkan 'urutan' agar Drag & Drop terasa efeknya
        $slides = Slide::orderBy('urutan', 'asc')->get();
        return view('admin.content.slides', compact('slides'));
    }


public function slidesStore(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'title' => 'required|string|max:255',
            'image_cropped' => 'required|string', // Pastikan input ini ada
        ]);

        try {
            $image_path = null;

            // 2. PROSES GAMBAR (Ini adalah versi "Snippet B" yang lengkap)
            if ($request->filled('image_cropped')) {
                $base64_image = $request->input('image_cropped');
                
                // Regex cek header data image
                if (preg_match('/^data:image\/(\w+);base64,/', $base64_image, $type)) {
                    // Ambil datanya saja (buang header)
                    $data = substr($base64_image, strpos($base64_image, ',') + 1);
                    $decoded_image = base64_decode($data);
                    
                    // Cek jika gagal decode
                    if ($decoded_image === false) {
                        throw new \Exception('Gagal decode gambar.');
                    }

                    // Buat nama file
                    // Gunakan Str::random (pastikan 'use Illuminate\Support\Str;' ada di atas file)
                    $filename = 'slide_' . time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $type[1];
                    $path = 'slides/' . $filename;
                    
                    // SIMPAN KE STORAGE (Wajib)
                    \Illuminate\Support\Facades\Storage::disk('public')->put($path, $decoded_image);
                    
                    // Simpan path ke variabel
                    $image_path = $path;
                } else {
                    throw new \Exception('Format gambar tidak valid.');
                }
            }

            // 3. SIMPAN KE DATABASE (Wajib)
            // Tanpa ini, gambar tersimpan di folder tapi tidak muncul di website
            $lastOrder = \App\Models\Slide::max('urutan') ?? 0;

            \App\Models\Slide::create([
                'title'       => $request->title,
                'subtitle'    => $request->subtitle,
                'description' => $request->description,
                'image'       => $image_path, // Masukkan path yang didapat dari langkah 2
                'urutan'      => $lastOrder + 1,
                'is_active'   => true
            ]);

            // 4. NOTIFIKASI (Wajib)
            return redirect()->back()->with('success', 'Slide berhasil ditambahkan!');

        } catch (\Exception $e) {
            // Tangkap Error
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }    
    }

    // UPDATE SLIDE (Handle Ganti Gambar)
   public function slidesUpdate(Request $request, $id)
    {
        // Pastikan Model diimport atau gunakan namespace lengkap
        $slide = \App\Models\Slide::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            // image_cropped_edit opsional, hanya kalau user ganti gambar
            'image_cropped_edit' => 'nullable|string', 
        ]);

        try {
            $data = [
                'title'       => $request->title,
                'subtitle'    => $request->subtitle,
                'description' => $request->description,
            ];

            // Cek apakah user mengupload gambar baru (Base64) dengan nama input yang BENAR
            if ($request->filled('image_cropped_edit')) {
                $base64_image = $request->input('image_cropped_edit');
                
                // Regex untuk mengambil tipe gambar (png/jpeg/dll)
                if (preg_match('/^data:image\/(\w+);base64,/', $base64_image, $type)) {
                    // Buang header base64
                    $base64_image = substr($base64_image, strpos($base64_image, ',') + 1);
                    $decoded_image = base64_decode($base64_image);
                    
                    if ($decoded_image === false) {
                        return redirect()->back()->with('error', 'Gagal decode gambar baru.');
                    }

                    // Hapus gambar lama jika ada di storage
                    if ($slide->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($slide->image)) {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($slide->image);
                    }

                    // Simpan gambar baru dengan nama unik
                    $extension = strtolower($type[1]);
                    $filename = 'slide_' . time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $extension;
                    $path = 'slides/' . $filename;

                    \Illuminate\Support\Facades\Storage::disk('public')->put($path, $decoded_image);
                    
                    $data['image'] = $path;
                }
            }

            $slide->update($data);

            return redirect()->back()->with('success', 'Slide berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function slidesDestroy($id)
    {
        $slide = Slide::findOrFail($id);
        // Cek dulu apakah di database ada datanya ($slide->image), baru cek di storage
        if ($slide->image && Storage::disk('public')->exists($slide->image)) {
        Storage::disk('public')->delete($slide->image);
    }
        $slide->delete();
        return redirect()->back()->with('success', 'Slide berhasil dihapus.');
    }

    // Fungsi untuk AJAX Drag & Drop
    public function slidesReorder(Request $request)
    {
    $ids = $request->ids; 
    
    // Cek apakah array IDs ada isinya sebelum di-looping
    if (!empty($ids) && is_array($ids)) {
        foreach ($ids as $index => $id) {
            Slide::where('id', $id)->update(['urutan' => $index + 1]);
        }
    }

    return response()->json(['status' => 'success']);
    }


    
    // =========================================================================
    // 2. MANAJEMEN STATISTIK PERUSAHAAN (COUNTER)
    // =========================================================================    

    // 1. Logika untuk Halaman Statistik (Counter)
public function statsIndex()
{
    $stats = CompanyStat::all();
    
    // Jika koleksi kosong, kirimkan array kosong agar @json tidak bingung
    if ($stats->isEmpty()) {
        $stats = collect([]);
    }
    
    return view('admin.content.stats', compact('stats'));
}

public function statsStore(Request $request)
{
    $request->validate([
        'stats.*.label' => 'required|string',
        'stats.*.value' => 'required|numeric',
        'stats.*.icon'  => 'nullable|string',
    ]);

    // Hapus data lama
    CompanyStat::truncate();

    // Simpan data baru
    if($request->has('stats')){
        foreach ($request->stats as $item) {
            CompanyStat::create([
                'label' => $item['label'],
                'value' => $item['value'],
                'icon'  => $item['icon'] ?? 'fas fa-check',
            ]);
        }
    }

    return redirect()->back()->with('success', 'Statistik perusahaan berhasil diperbarui!');
}

    // =========================================================================
    // 2. MANAJEMEN TENTANG KAMI (SEJARAH, VISI, MATERIAL)
    // =========================================================================

    public function aboutIndex()
    {
        // Mengambil data profil pertama, atau buat objek baru kosong jika belum ada
        $profile = \App\Models\CompanyProfile::firstOrFail();
    $services = \App\Models\CompanyService::all(); // <--- Tambahkan ini
    return view('admin.content.about', compact('profile', 'services'));
    }
//========update about di beranda=================
  public function aboutUpdate(Request $request)
    {
        // 1. Validasi
        $data = $request->validate([
            // Profil Dasar
            'history'       => 'nullable|string',
            'vision'        => 'nullable|string',
            
            // Konfigurasi Beranda (Home)
            'home_subtitle' => 'nullable|string|max:255',
            'home_title'    => 'nullable|string|max:255',
            'home_desc'     => 'nullable|string',
            'home_feature_1_title' => 'nullable|string|max:255',
            'home_feature_1_desc'  => 'nullable|string|max:255',
            'home_feature_2_title' => 'nullable|string|max:255',
            'home_feature_2_desc'  => 'nullable|string|max:255',
            'home_about_image_1'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Home Gambar Besar
            'home_about_image_2'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Home Gambar Kecil
            
            // Material & Kualitas
            'material_title'  => 'nullable|string|max:255',
            'material_desc'   => 'nullable|string',
            'material_points' => 'nullable|string',
            
            // Media Halaman About & Statistik (YANG BARU DIMASUKKAN)
            'about_image_1'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Ilustrasi Halaman About
            'about_stat_icon'  => 'nullable|string|max:50',
            'about_stat_value' => 'nullable|string|max:50',
            'about_stat_title' => 'nullable|string|max:50',
        ]);

        $profile = \App\Models\CompanyProfile::firstOrFail();

        // 2. Logika Upload Gambar
        
        // A. Gambar Halaman Home
        if ($request->hasFile('home_about_image_1')) {
            if ($profile->home_about_image_1 && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->home_about_image_1)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->home_about_image_1);
            }
            $data['home_about_image_1'] = $request->file('home_about_image_1')->store('content/home', 'public');
        }
        if ($request->hasFile('home_about_image_2')) {
            if ($profile->home_about_image_2 && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->home_about_image_2)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->home_about_image_2);
            }
            $data['home_about_image_2'] = $request->file('home_about_image_2')->store('content/home', 'public');
        }

        // B. [BARU] Gambar Halaman About (Ilustrasi Utama)
    if ($request->hasFile('about_image_1')) {
        // Hapus gambar lama jika ada
        if ($profile->about_image_1 && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->about_image_1)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->about_image_1);
        }
        // Simpan gambar baru
        $data['about_image_1'] = $request->file('about_image_1')->store('content/about', 'public');
    }

        // 3. Update Database
        $profile->update($data);

        // [BARU] Logika Update Services (4 Kotak)
    if ($request->has('services')) {
        foreach ($request->services as $id => $svcData) {
            \App\Models\CompanyService::where('id', $id)->update([
                'icon' => $svcData['icon'],
                'title' => $svcData['title'],
                'description' => $svcData['description'],
            ]);
        }
    }

        return redirect()->back()->with('success', 'Halaman Tentang Kami berhasil diperbarui.');
    }
// =========================================================================
    // 3. MANAJEMEN KATALOG (PREVIEW & NAVIGASI)
    // =========================================================================

   public function catalogIndex()
    {
        // A. DATA PRODUK & HARGA
        // Mengambil data Produk yang dikelompokkan berdasarkan Jenis (agar rapi seperti di frontend)
        // Kita gunakan Eager Loading untuk mengambil relasi Varian, Warna, dan Harga+Ukuran
        $katalogProduk = Jenis::with(['produks' => function($q) {
            $q->with(['varian', 'warna', 'harga.ukuran']); 
        }])->get();

        // B. DATA WARNA
        // Mengambil Warna yang dikelompokkan per Kategori Warna
        $katalogWarna = WarnaKategori::with(['warnas'])->get();

        // C. SIZE CHART
        // Mengambil semua ukuran untuk ditampilkan sebagai tabel referensi
        $sizeChart = ProdukUkuran::orderBy('id', 'asc')->get();

        // Kirim semua data ke View Admin
return view('admin.content.katalog', compact('katalogProduk', 'katalogWarna', 'sizeChart'));
    }


    // =========================================================================
    // 4. MANAJEMEN KONTAK & SOSMED (Update)
    // =========================================================================

    public function contactIndex()
    {
        $profile = CompanyProfile::firstOrNew();
        return view('admin.content.contact', compact('profile'));
    }

    public function contactUpdate(Request $request)
    {
        $request->validate([
            // Kontak Utama
            'address'          => 'nullable|string',
            'phone'            => 'nullable|string',
            'email'            => 'nullable|email',
            'maps_embed'       => 'nullable|string',
            
            // Sosmed
            'link_instagram'   => 'nullable|url',
            'link_tiktok'      => 'nullable|url',
            'link_tiktok_shop' => 'nullable|url',
            
            // Jam Kerja
            'hari_kerja'       => 'nullable|string', // Contoh: Senin - Sabtu
            'jam_kerja'        => 'nullable|string', // Contoh: 08.00 - 17.00
        ]);

        $profile = CompanyProfile::firstOrNew(['id' => 1]);
        
        $profile->fill($request->all());
        $profile->save();

        return redirect()->back()->with('success', 'Informasi Kontak, Sosmed & Jam Operasional berhasil diperbarui!');
    }


    // =========================================================================
    // 5. MANAJEMEN TESTIMONI
    // =========================================================================

    public function testimonialsIndex()
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.content.testimonials', compact('testimonials'));
    }

    public function testimonialsStore(Request $request)
    {
        $request->validate([
            'nama_customer' => 'required|string|max:255',
            'role'          => 'nullable|string|max:100', // Misal: "Owner Cafe X"
            'isi_testimoni' => 'required|string',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('testimonials', 'public');
            $data['foto'] = $path;
        }

        Testimonial::create($data);

        return redirect()->back()->with('success', 'Testimoni berhasil ditambahkan!');
    }

    public function testimonialsDestroy($id)
    {
        $testi = Testimonial::findOrFail($id);

        if ($testi->foto && Storage::disk('public')->exists($testi->foto)) {
            Storage::disk('public')->delete($testi->foto);
        }

        $testi->delete();

        return redirect()->back()->with('success', 'Testimoni berhasil dihapus.');
    }
}