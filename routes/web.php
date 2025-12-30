<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// --- ສ່ວນທີ່ບໍ່ຕ້ອງ Login ---
Route::get('/', function () { return view('auth.login'); })->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// --- ສ່ວນທີ່ຕ້ອງ Login ແລ້ວ ---
Route::middleware(['auth'])->group(function () {
    
    // ໜ້າ Dashboard (ດຶງຂໍ້ມູນມາໂຊ)
    Route::get('/dashboard', [AdminController::class, 'showDashboard'])->name('dashboard');

    // ກຸ່ມ Admin (ທຸກ Route ຕ້ອງມີ /admin ນຳໜ້າ)
    Route::prefix('admin')->group(function () {
        Route::get('/manage-users', [AdminController::class, 'index'])->name('admin.users'); 
        
        // 3 Route ຫຼັກທີ່ໃຊ້ຮັບຄ່າຈາກ Form
        Route::post('/create-user', [AdminController::class, 'store'])->name('admin.user.store');
        Route::post('/create-notice', [AdminController::class, 'storeNotice'])->name('admin.notice.store');
        Route::post('/create-ads', [AdminController::class, 'storeAds'])->name('admin.ads.store');
    });
});