<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\CatalogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\Master\PelangganController;
use App\Http\Controllers\Admin\Master\DaftarHargaController;
use App\Http\Controllers\Admin\Master\WarnaKategoriController;
use App\Http\Controllers\Admin\Master\WarnaController;
use App\Http\Controllers\Admin\Master\ProdukUkuranController;
use App\Http\Controllers\Admin\Master\ProdukController;
use App\Http\Controllers\Admin\Master\JenisController;
use App\Http\Controllers\Admin\Master\VarianController;
use App\Http\Controllers\Admin\Master\StokController;
use App\Http\Controllers\InvoiceOfflineController;
use App\Http\Controllers\InvoiceOnlineController;
use App\Http\Controllers\Admin\Master\StokKainController;
use App\Http\Controllers\Admin\Master\JenisKainController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Bendahara\BendaharaController;
use App\Http\Controllers\Admin\ContentController;


/*
|--------------------------------------------------------------------------
| Web Routes — Laravel 12 Style
|--------------------------------------------------------------------------
| Fokus perbaikan hanya pada bagian LOGIN.
|--------------------------------------------------------------------------
*/

// ==============================
// 🔹 Halaman Publik
// ==============================
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

// ==============================
// 🔹 Autentikasi (Login )
// ==============================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// ==============================
// 🔹 Logout (Harus login)
// ==============================
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==============================
// 🔹 Redirect Otomatis ke Dashboard Berdasarkan Role — FIXED
// ==============================
Route::middleware('auth')->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'bendahara') {
        return redirect()->route('bendahara.dashboard');
    }

    abort(403, 'Akses ditolak.');
})->name('dashboard');

// ==============================
// 🔹 Dashboard Admin
// ==============================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('user', \App\Http\Controllers\Admin\UserManagementController::class)
    ->except(['show', 'create', 'edit']);

        Route::post('user/{user}/toggle-active', [\App\Http\Controllers\Admin\UserManagementController::class, 'toggleActive'])
    ->name('user.toggleActive');

        Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');


        // Laporan Admin
        Route::get('/laporan', function () {
            return "Halaman Laporan Admin";
        })->name('laporan');

        // CRUD Data Pelanggan
        Route::resource('pelanggan', PelangganController::class)
        ->except(['show', 'create', 'edit']);

    // AJAX store
    Route::post('pelanggan/ajax/store', [PelangganController::class, 'storeAjax'])
        ->name('pelanggan.ajax.store');

    //  search
    Route::get('pelanggan/search', [PelangganController::class, 'search'])
        ->name('pelanggan.search');

        // Master Harga
        Route::prefix('master')->name('master.')->group(function () {
            Route::resource('harga', DaftarHargaController::class)
                ->except(['show', 'create', 'edit']);
        });

        // Warna & Kategori Warna
        Route::prefix('master')->name('master.')->group(function () {
            Route::resource('kategori-warna', WarnaKategoriController::class)
                ->except(['show', 'create', 'edit']);
            Route::resource('warna', WarnaController::class)
                ->except(['show', 'create', 'edit']);
            Route::resource('ukuran', ProdukUkuranController::class)
                ->except(['show', 'create', 'edit']);
            Route::patch('/ukuran/{ukuran}/toggle', 
            [ProdukUkuranController::class, 'toggleStatus']
             )->name('ukuran.toggle');

        });

        // Produk, Jenis, Varian, Stok
        Route::prefix('master')->name('master.')->group(function () {

            // Produk
           Route::resource('produk', App\Http\Controllers\Admin\Master\ProdukController::class)
        ->except(['show']); 

    // Route Manual Show (Untuk API Detail di Modal Index)
    Route::get('produk/{produk}', [App\Http\Controllers\Admin\Master\ProdukController::class, 'show'])->name('produk.show');

    // Custom Routes (Toggle & Duplicate)
    Route::post('/produk/{id}/toggle-status', [App\Http\Controllers\Admin\Master\ProdukController::class, 'toggleStatus'])->name('produk.toggle');
    Route::post('/produk/{produk}/duplicate', [App\Http\Controllers\Admin\Master\ProdukController::class, 'duplicate'])->name('produk.duplicate');

            // Jenis
            Route::resource('jenis', JenisController::class)
                ->except(['show', 'create', 'edit'])
                ->parameters(['jenis' => 'jenis']);

            // Varian
            Route::resource('varian', VarianController::class)
                ->except(['show', 'create', 'edit']);

                // Route Khusus Jasa
            Route::resource('jasa', App\Http\Controllers\Admin\Master\JasaController::class);
            Route::patch('jasa/{id}/toggle', [App\Http\Controllers\Admin\Master\JasaController::class, 'toggleStatus'])->name('jasa.toggle');

            // Warna
            Route::resource('warna', WarnaController::class)
                ->except(['show', 'create', 'edit']);
            Route::post('/warna/{warna}/toggle-status', [WarnaController::class, 'toggleStatus'])
            ->name('warna.toggle');


            // Stok
            Route::resource('stok', StokController::class)
                ->except(['show', 'create', 'edit']);

            // Stok Kain
            Route::resource('stok-kain', StokKainController::class)
                ->except(['show', 'create', 'edit']);

            Route::post('/stok-kain/{id}/potong', 
    [StokKainController::class, 'catatPotong']
)->name('stok-kain.potong');

//cetak label
Route::get('/admin/master/stok-kain/{id}/cetak', 
    [StokKainController::class, 'cetakLabel']
)->name('stok-kain.cetak');
            
// Jenis Kain
            
            Route::resource('jenis-kain', JenisKainController::class)
                ->except(['show', 'create', 'edit']);
        });
    });

// ==============================
// 🔹 Invoice Offline
// ==============================
Route::get('/invoice', [InvoiceOfflineController::class, 'index'])->name('invoice.index');
Route::get('/invoice/warna/{kategori_id}', [InvoiceOfflineController::class, 'getWarnaByKategori']);
Route::post('/invoice/get-produk', [InvoiceOfflineController::class, 'getProduk'])->name('invoice.getProduk');
Route::post('/invoice/add-to-cart', [InvoiceOfflineController::class, 'addToCart'])->name('invoice.addToCart');
Route::post('/invoice/checkout', [InvoiceOfflineController::class, 'checkout'])->name('invoice.checkout');
Route::get('/invoice/print/{id}', [InvoiceOfflineController::class, 'print'])->name('invoice.print');
Route::post('/invoice/update-cart-qty', [InvoiceOfflineController::class, 'updateCartQty'])->name('invoice.updateCartQty');

// ==============================
// 🔹 Invoice Online
// ==============================
Route::prefix('invoice-online')->name('invoiceOnline.')->group(function () {
    Route::get('/', [InvoiceOnlineController::class, 'index'])->name('index');
    Route::get('/create', [InvoiceOnlineController::class, 'create'])->name('create');
    Route::post('/store', [InvoiceOnlineController::class, 'store'])->name('store');
    Route::get('/show/{id}', [InvoiceOnlineController::class, 'show'])->name('show');
    Route::get('/edit/{id}', [InvoiceOnlineController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [InvoiceOnlineController::class, 'update'])->name('update');
    Route::get('/invoice-online/{id}/print', [InvoiceOnlineController::class, 'print'])->name('invoiceOnline.print');
});


// ==============================================================
// 🔹 MANAJEMEN KONTEN WEBSITE (BACKEND)
// ==============================================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/content')
    ->name('admin.content.') // Prefix nama route jadi 'admin.content.'
    ->group(function() {
    
    // 1. Hero Slider
    Route::get('/slides', [ContentController::class, 'slidesIndex'])->name('slides');
    Route::post('/slides', [ContentController::class, 'slidesStore'])->name('slides.store');
    Route::put('/slides/{id}', [ContentController::class, 'slidesUpdate'])->name('slides.update');
    Route::delete('/slides/{id}', [ContentController::class, 'slidesDestroy'])->name('slides.destroy');
    Route::post('/slides/reorder', [ContentController::class, 'slidesReorder'])->name('slides.reorder');
    

    // 2. Statistik (Counter)
    Route::get('/stats', [ContentController::class, 'statsIndex'])->name('stats');
    Route::post('/stats', [ContentController::class, 'statsStore'])->name('stats.store');

    // 3. Tentang Kami
    Route::get('/about', [ContentController::class, 'aboutIndex'])->name('about');
    Route::post('/about', [ContentController::class, 'aboutUpdate'])->name('about.update');

    // 4. Kontak
    Route::get('/contact', [ContentController::class, 'contactIndex'])->name('contact');
    Route::put('/contact', [ContentController::class, 'contactUpdate'])->name('contact.update');

    // 5. Katalog (Preview)
    Route::get('/catalog', [ContentController::class, 'catalogIndex'])->name('catalog');

    // 6. Testimoni
    Route::get('/testimonials', [ContentController::class, 'testimonialsIndex'])->name('testimonials');
    Route::post('/testimonials', [ContentController::class, 'testimonialsStore'])->name('testimonials.store');
    Route::delete('/testimonials/{id}', [ContentController::class, 'testimonialsDestroy'])->name('testimonials.destroy');
});

// =========================================================================
// 🟢 FRONTEND ROUTES (Halaman Publik)
// =========================================================================

Route::controller(PageController::class)->group(function() {
    
    // 1. Beranda
    Route::get('/', 'home')->name('home');

    // 2. Tentang Kami
    Route::get('/about', 'about')->name('about');

    // 3. Kontak
    Route::get('/contact', 'contact')->name('contact');
    
    // 4. Katalog & Detail Produk
    Route::prefix('catalog')->name('catalog.')->group(function () {
        Route::get('/', [PageController::class, 'catalogHarga'])->name('index'); // Default ke Harga
        Route::get('/harga', [PageController::class, 'catalogHarga'])->name('harga');
        Route::get('/warna', [PageController::class, 'catalogWarna'])->name('warna');
        Route::get('/size-chart', [PageController::class, 'catalogSize'])->name('size');
        Route::get('/{slug}', [PageController::class, 'showProduct'])->name('show');
    });

    // 🟢 5. Testimoni (BARU)
    // 1. Route untuk menampilkan Halaman Testimoni
    Route::get('/testimonials', 'testimonials')->name('testimonials'); 
    // 2. Route untuk Proses Kirim Testimoni (Form)
    Route::post('/testimonials/submit', 'storeTestimonial')->name('testimonials.store');
});




// ==============================
// 🔹 Dashboard Bendahara
// ==============================
Route::middleware(['auth', 'role:bendahara'])
    ->prefix('bendahara')
    ->name('bendahara.')
    ->group(function () {

        // ======================
        // DASHBOARD
        // ======================
        Route::get('/dashboard', [BendaharaController::class, 'dashboard'])
            ->name('dashboard');

        // ======================
        // LAPORAN
        // ======================
        Route::get('/laporan/harian', [BendaharaController::class, 'laporanHarian'])
            ->name('harian');

        Route::get('/laporan/harian/export', [BendaharaController::class, 'exportHarianExcel'])
            ->name('harian.export');
        // ======================
        // PENGELUARAN
        // ======================
        Route::post('/pengeluaran', [BendaharaController::class, 'storePengeluaran'])
            ->name('pengeluaran.store');

        Route::delete('/pengeluaran/{id}', [BendaharaController::class, 'deletePengeluaran'])
            ->name('pengeluaran.destroy');

        


        // --------------------------------------

        // Laporan Bulanan
        Route::get('/laporan/bulanan', 
    [\App\Http\Controllers\Bendahara\BendaharaController::class, 'laporanBulanan']
    )->name('bulanan');

    Route::get(
    '/bendahara/laporan-bulanan/export-excel',
    [BendaharaController::class, 'exportBulananExcel']
)->name('laporan-bulanan.export-excel');


        // Laporan Tahunan
        Route::get('/laporan-tahunan', [
        App\Http\Controllers\Bendahara\BendaharaController::class,
        'laporanTahunan'
    ])->name('laporan.tahunan');

    Route::get('/bendahara/laporan/tahunan/export', 
    [BendaharaController::class, 'exportTahunan']
    )->name('laporan.tahunan.export');

        // Laporan Piutang
         Route::get('/laporan/piutang', [\App\Http\Controllers\Bendahara\BendaharaController::class, 'laporanPiutang'])->name('piutang');

    Route::get('/laporan/piutang/export', [BendaharaController::class, 'exportPiutangExcel'])->name('piutang.export');
    });


