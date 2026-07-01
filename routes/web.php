<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== 1. JALUR UNTUK PEMBELI / CUSTOMER ====================
// Halaman utama pembeli
Route::get('/', [MenuController::class, 'customerIndex'])->name('customer.home');

// Jalur untuk memproses checkout belanjaan pembeli dan melempar ke QRIS
Route::post('/checkout', function (Illuminate\Http\Request $request) {
    $total = $request->input('total_bayar', 0);
    return view('customer.payment', compact('total'));
})->name('customer.checkout');


// ==================== 2. JALUR AUTENTIKASI ====================
// Mengeluarkan rute GET login dari middleware guest agar saat testing tidak mental/diam di tempat
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});


// ==================== 3. JALUR BACKEND ADMIN (AUTH) ====================
Route::middleware('auth')->prefix('admin')->group(function () {

    // Halaman Dashboard Utama Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // JALUR TAMBAHAN: Fitur Cetak PDF Data Menu
    Route::get('/menu/cetak-pdf', [MenuController::class, 'cetakPdf'])->name('menu.cetak');

    // JALUR CRUD DATA MENU RESTORAN
    Route::resource('menu', MenuController::class);

    // Aksi Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
