<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB; // Tambahkan ini

// Import Semua Model yang Dibutuhkan
use App\Models\Slide;
use App\Models\CompanyStat;
use App\Models\CompanyProfile;
use App\Models\Testimonial;
use App\Models\Produk;
use App\Models\Warna;
use App\Models\Jenis;
use App\Models\WarnaKategori;
use App\Models\ProdukUkuran;
use App\Models\Varian; // Tambahkan
use App\Models\CompanyService;
class PageController extends Controller
{
    // ==========================================================
    // HALAMAN UTAMA (LANDING PAGE)
    // ==========================================================
   public function home(): View   
    {
        // 1. Slide Beranda
        $slides = Slide::where('is_active', 1)
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->orderBy('urutan', 'asc') 
            ->get()
            ->map(function($val) {
                return [
                    'image'       => asset('storage/' . $val->image), 
                    'title'       => $val->title, 
                    'subtitle'    => $val->subtitle,
                    'description' => $val->description,
                    'alt'         => $val->title ?? 'Zein T-Shirt'
                ];
            });

        // 2. Statistik (Counter)
        $dbStats = CompanyStat::all();
        $stats = $dbStats->isEmpty() ? collect([
            ['label' => 'Proyek Selesai', 'value' => 150, 'icon' => 'fas fa-tshirt'],
            ['label' => 'Pelanggan Puas', 'value' => 500, 'icon' => 'fas fa-smile'],
            ['label' => 'Tahun Pengalaman', 'value' => 5, 'icon' => 'fas fa-calendar-alt'],
        ]) : $dbStats;

        // 3. Profil Singkat
        $profile = CompanyProfile::firstOrNew();

        // 4. Testimoni (REVISI: Tanpa Try-Catch, Ambil yang Aktif)
        $testimonials = Testimonial::where('is_active', 1)
                        ->latest()
                        ->take(10) // Ambil 10 data terbaru agar slider looping terlihat penuh
                        ->get();

        // 5. Produk Unggulan
        $featured_products = Produk::where('is_active', 1)
                        ->with(['harga' => function($q) {
                            $q->orderBy('harga', 'asc');
                        }, 'jenis']) 
                        ->latest()
                        ->take(8)
                        ->get();

        return view('pages.home', compact('slides', 'stats', 'profile', 'testimonials', 'featured_products'));
    }

    // ==========================================================
    // HALAMAN KHUSUS TESTIMONI (SEMUA DATA)
    // ==========================================================
    public function testimonials(): View
    {
        // Mengambil semua testimoni terbaru, dipaginate 9 per halaman
        $testimonials = Testimonial::latest()->paginate(9);
        
        return view('pages.testimonials', compact('testimonials'));

    }

    // ... method testimonials() yang sudah ada ...

    /**
     * LOGIKA BARU: Menyimpan Testimoni dari Pelanggan
     */
    public function storeTestimonial(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama_customer' => 'required|string|max:100',
            'role'          => 'nullable|string|max:100', // Opsional (misal: Mahasiswa, Wiraswasta)
            'isi_testimoni' => 'required|string|max:500',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Max 2MB
        ]);

        $data = [
            'nama_customer' => $request->nama_customer,
            'role'          => $request->role,
            'isi_testimoni' => $request->isi_testimoni,
            'is_active'     => 1, // PENTING: Set 0 agar tidak langsung tampil (perlu approval admin)
        ];

        // 2. Upload Foto (Jika ada)
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('testimonials', 'public');
        }

        // 3. Simpan ke Database
        Testimonial::create($data);

        // 4. Kembali dengan Pesan Sukses
        return redirect()->back()->with('success', 'Terima kasih! Ulasan Anda telah kami terima dan sedang menunggu persetujuan Admin.');
    }
    // ==========================================================
    // HALAMAN STATIS
    // ==========================================================
    public function about(): View
    {
        $profile = CompanyProfile::first();
    $services = CompanyService::all(); // <--- Pastikan ini ada
    return view('pages.about', compact('profile', 'services'));
    }

    public function contact(): View
    {
        $profile = CompanyProfile::firstOrNew();
        return view('pages.contact', compact('profile'));
    }

    // ==========================================================
    // FITUR KATALOG (PINDAHAN DARI CATALOG CONTROLLER)
    // ==========================================================
    
    /**
     * Menampilkan Halaman Katalog Utama
     * Route: /catalog
     */
    public function catalog(): View
    {
        // A. Data Produk per Jenis
        $katalogHarga = Jenis::with(['produks' => function($q) {
            $q->where('is_active', 1)
              ->with(['harga.ukuran', 'varian', 'warna.kategori']); 
        }])->get();

        $allSizes = ProdukUkuran::where('status', 1)->orderBy('urutan', 'asc')->get();

        // B. Data Warna
        $katalogWarna = WarnaKategori::with(['warnas' => function($q) {
            $q->where('status', 1);
        }])->get();
        

        // C. Size Chart (Ambil semua ukuran master)
        $sizeChart = ProdukUkuran::orderBy('id', 'asc')->get(); 

        // Return ke view baru di folder pages
        return view('pages.catalog', compact('katalogHarga', 'katalogWarna', 'sizeChart', 'allSizes'));
    }

   /**
     * UPDATE BESAR DISINI: Menambahkan Data Matrix Harga & Sablon
     */
    public function showProduct($slug): View
    {
        // 1. Ambil Data Produk Utama
        $produk = Produk::where(function($query) use ($slug) {   
            $query->where('id', $slug);
        })  
            ->where('is_active', 1)
            ->with(['harga.ukuran', 'jenis', 'varian', 'warna.kategori', 'images'])
            ->firstOrFail();

        // 2. LOGIKA BARU: Ambil List Harga untuk Matrix Table
        $relatedProducts = Produk::where('jenis_id', $produk->jenis_id)
                                    ->where('is_active', 1)
                                    ->where('tipe', 'barang') // Pastikan hanya barang
                                    ->with(['varian', 'warna.kategori', 'harga.ukuran'])
                                    ->get();

        // 3. LOGIKA BARU: Header Ukuran
        $allSizes = ProdukUkuran::where('status', 1)->orderBy('urutan', 'asc')->get();

        // 4. LOGIKA BARU: Ambil Data Jasa Sablon untuk Kalkulator
        // PERBAIKAN: Mengambil produk dengan tipe 'jasa', memuat relasi Varian dan Harga+Ukuran
        $sablonData = Produk::where('tipe', 'jasa')
                            ->where('is_active', 1)
                            ->with(['varian', 'harga.ukuran']) // Load relasi penting untuk dropdown dinamis
                            ->get();

        // 5. LOGIKA BARU: Grouping Warna
        $warnaKategoris = WarnaKategori::with(['warnas' => function($q) {
                                    $q->where('status', 1);
                                }])->get();

        return view('pages.catalog_show', compact(
            'produk', 
            'relatedProducts', 
            'allSizes', 
            'sablonData',
            'warnaKategoris'
        ));
    }

    public function catalogHarga(): View
    {
        $katalogHarga = Jenis::with(['produks' => function($q) {
            $q->where('is_active', 1)
              ->where('tipe', 'barang')
              ->with(['harga.ukuran', 'varian', 'warna.kategori']); 
        }])->get();

        $allSizes = ProdukUkuran::where('status', 1)->orderBy('urutan', 'asc')->get();

        $katalogWarna = WarnaKategori::with(['warnas' => function($q) {
            $q->where('status', 1);
        }])->get();
        
        $sizeChart = ProdukUkuran::orderBy('id', 'asc')->get(); 

        return view('pages.catalog', compact('katalogHarga', 'allSizes', 'katalogWarna', 'sizeChart'));
    }

    public function catalogWarna(): View
    {
        $katalogWarna = WarnaKategori::with(['warnas' => function($q) {
            $q->where('status', 1);
        }])->get();
        return view('pages.catalog_warna', compact('katalogWarna'));
    }

    public function catalogSize(): View
    {
        $sizeChart = ProdukUkuran::orderBy('urutan', 'asc')->get(); 
        return view('pages.catalog_size', compact('sizeChart'));
    }
}