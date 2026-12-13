<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;

// Halaman depan publik (landing page kafe)
Route::get('/', function () {
    return view('landing');
})->name('home');

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/beranda', function () {
        return view('beranda');
    })->name('beranda');

    // ===== MODUL MASTER MEJA: admin, kasir, waiter (chef dapat 403) =====
    Route::middleware(CekRole::class . ':admin,kasir,waiter')->group(function () {
        Route::resource('meja', MejaController::class)
            ->except(['show'])
            ->parameters(['meja' => 'meja']);
    });

    // ===== MODUL BUKU MENU + PESANAN: semua peran boleh membuka =====
    // (siapa boleh tambah/ubah/hapus diatur di MenuPolicy dan OrderPolicy)
    Route::resource('menus', MenuController::class);
    Route::post('menus/{menu}/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // ===== MODUL STAFF & PEGAWAI: semua peran boleh melihat =====
    // (siapa boleh kelola diatur di PegawaiPolicy)
    Route::resource('pegawai', PegawaiController::class)->except(['show']);

    // ===== MODUL DATA SUPPLIER: semua peran boleh melihat =====
    Route::resource('suppliers', SupplierController::class)
    ->parameters(['suppliers' => 'supplier']);

    // ===== KELOLA USER: hanya admin =====
    Route::middleware(CekRole::class . ':admin')->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    });
});

// ===== API TESTING (TANPA LOGIN) =====
Route::get('/api/meja', function () {
    return \App\Models\Meja::all();
});