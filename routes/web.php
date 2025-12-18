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
Route::get('/produk/{slug}', [CatalogController::class, 'show'])->name('catalog.show');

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
            Route::resource('produk', ProdukController::class)
                ->except(['create', 'edit']);
            Route::get('produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');

            // Jenis
            Route::resource('jenis', JenisController::class)
                ->except(['show', 'create', 'edit'])
                ->parameters(['jenis' => 'jenis']);

            // Varian
            Route::resource('varian', VarianController::class)
                ->except(['show', 'create', 'edit']);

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

        // Laporan Tahunan
        Route::get('/laporan/tahunan', function () {
            return view('bendahara.laporan_tahunan');
        })->name('tahunan');

        // Laporan Piutang
        Route::get('/laporan/piutang', function () {
            return view('bendahara.laporan_piutang');
        })->name('piutang');
    });


