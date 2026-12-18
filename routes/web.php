<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root to dashboard or login
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login.show');
});

// Guest routes (authentication)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login.show');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

// Auth routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Placeholder routes untuk modul berikutnya (Phase 2+)
    Route::get('/pos', function () {
        return view('errors.404', ['message' => 'Halaman POS akan tersedia di Phase 4']);
    })->name('pos');

    Route::get('/products', function () {
        return view('errors.404', ['message' => 'Manajemen Produk akan tersedia di Phase 2']);
    })->name('products');

    Route::get('/categories', function () {
        return view('errors.404', ['message' => 'Kategori akan tersedia di Phase 2']);
    })->name('categories');

    Route::get('/units', function () {
        return view('errors.404', ['message' => 'Satuan akan tersedia di Phase 2']);
    })->name('units');

    Route::get('/suppliers', function () {
        return view('errors.404', ['message' => 'Supplier akan tersedia di Phase 2']);
    })->name('suppliers');

    Route::get('/purchases', function () {
        return view('errors.404', ['message' => 'Pembelian akan tersedia di Phase 5']);
    })->name('purchases');

    Route::get('/inventory', function () {
        return view('errors.404', ['message' => 'Inventaris akan tersedia di Phase 3']);
    })->name('inventory');

    Route::get('/finance', function () {
        return view('errors.404', ['message' => 'Keuangan akan tersedia di Phase 6']);
    })->name('finance');

    Route::get('/reports', function () {
        return view('errors.404', ['message' => 'Laporan akan tersedia di Phase 7']);
    })->name('reports');

    Route::get('/settings', function () {
        return view('errors.404', ['message' => 'Pengaturan akan tersedia di Phase 10']);
    })->name('settings');
});
