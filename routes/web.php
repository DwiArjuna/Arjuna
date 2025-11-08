<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\Admin\PengaduanAdminController;

// Halaman utama 
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->is_admin) {
            return redirect()->route('admin.pengaduan.index');
        }
        return redirect()->route('pengaduan.saya');
    }
    return redirect()->route('login'); 
})->name('home');

// Dashboard user
Route::get('/dashboard', function () {
    if (auth()->user()->is_admin ?? false) {
        return redirect()->route('admin.pengaduan.index');
    }
    return redirect()->route('pengaduan.saya');
})->middleware(['auth'])->name('dashboard');


// Pengaduan routes
Route::get('/laporkan', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/laporkan', [PengaduanController::class, 'store'])->name('pengaduan.store');
Route::get('/pengaduan/success', [PengaduanController::class, 'success'])->name('pengaduan.success');
Route::get('/pengaduan/saya', [PengaduanController::class, 'indexUser'])->name('pengaduan.saya')->middleware('auth');
Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');


// Admin routes
Route::prefix('admin')
->name('admin.')
->middleware(['auth', 'admin'])->group(function () {
    Route::resource('pengaduan', PengaduanAdminController::class);
});

require __DIR__.'/auth.php';