<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\Admin\AdminPosController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Kasir\KasirDashboardController;
use App\Http\Controllers\Kasir\KasirMenuController;
use App\Http\Controllers\Kasir\KasirOrderController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Akses file storage publik
Route::get('/storage/{path}', function (string $path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('path', '.*');

// Beranda (Poin 2: Admin langsung diarahkan ke Kelola Menu, Kasir langsung ke Dashboard Kasir)
Route::get('/', function (\Illuminate\Http\Request $request) {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.menus.index');
        }
        if (auth()->user()->role === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }
    }
    return app(HomeController::class)->index($request);
})->name('home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::post('/kontak', [HomeController::class, 'sendContact'])->name('contact.send');

// Keranjang Pesanan (Poin 1: Admin diblokir memesan)
Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/tambah', [CartController::class, 'add'])->name('add');
    Route::post('/update', [CartController::class, 'update'])->name('update');
    Route::post('/hapus', [CartController::class, 'remove'])->name('remove');
    Route::post('/kosongkan', [CartController::class, 'clear'])->name('clear');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/quick-login/{role}', [AuthController::class, 'quickLogin'])->name('quick.login');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Checkout & Pemesanan (Poin 1: Admin tidak dapat memesan)
    Route::get('/checkout', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.menus.index')->with('error', 'Admin tidak dapat memesan pesanan.');
        }
        return app(OrderController::class)->checkout();
    })->name('order.checkout');

    Route::post('/checkout', function (\Illuminate\Http\Request $request) {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.menus.index')->with('error', 'Admin tidak dapat memesan pesanan.');
        }
        return app(OrderController::class)->store($request);
    })->name('order.store');

    Route::get('/struk/{order}', [OrderController::class, 'receipt'])->name('order.receipt');
    
    // Fallback agar link lama ke order.history tidak menyebabkan RouteNotFoundException
    Route::get('/riwayat-transaksi', fn() => redirect()->route('home'))->name('order.history');
});

/*
|--------------------------------------------------------------------------
| RasaKita Routes - Khusus Role Kasir (Poin 3: Admin tidak dapat menjadi kasir)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pos', [AdminPosController::class, 'index'])->name('pos.index');
    Route::post('/pos/pesan', [AdminPosController::class, 'store'])->name('pos.store');
    Route::get('/pesanan', [KasirOrderController::class, 'konfirmasiIndex'])->name('pesanan.index');
    Route::patch('/pesanan/{order}/status', [KasirOrderController::class, 'updateStatus'])->name('pesanan.status');
    Route::get('/laporan', [KasirOrderController::class, 'laporan'])->name('laporan.index');
    Route::get('/struk/{order}', [KasirOrderController::class, 'struk'])->name('struk');
    Route::any('/menu/{any?}', fn () => abort(403, 'Akses Ditolak: Kasir tidak dapat mengelola menu.'))->where('any', '.*')->name('menu.blocked');
    Route::match(['get', 'put', 'patch', 'delete'], '/pengguna/{id?}', [KasirOrderController::class, 'blokirKelolaPengguna'])->name('pengguna.blocked');
});

/*
|--------------------------------------------------------------------------
| RasaKita Routes - Khusus Role Admin (Poin 2 & 3: Tanpa Dashboard & Tanpa Kasir)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.menus.index'));
    Route::resource('menus', AdminMenuController::class)->except(['show']);
    Route::patch('/menus/{menu}/favorite', [AdminMenuController::class, 'toggleFavorite'])->name('menus.favorite');
    Route::patch('/menus/{menu}/restock', [AdminMenuController::class, 'restock'])->name('menus.restock'); // <--- Tambahkan ini
    Route::resource('categories', AdminCategoryController::class)->except(['show', 'create', 'edit']);
    Route::get('/laporan-transaksi', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/pengguna/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
});