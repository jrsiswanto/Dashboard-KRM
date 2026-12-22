<?php

use App\Http\Controllers\Admin\EducationAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramAdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/program', 'program')->name('program');
    Route::get('/biodiversitas', 'biodiversitas')->name('biodiversitas');
    Route::get('/produk-olahan', 'produkOlahan')->name('produk-olahan');
    Route::get('/csr', 'csr')->name('csr');
    Route::get('/karbon-trading', 'karbonTrading')->name('karbon-trading');
    Route::get('/pirolisis', 'pirolisis')->name('pirolisis');
    Route::get('/solar-cell', 'solarCell')->name('solar-cell');
    Route::get('/silvo-fishery', 'silvoFishery')->name('silvo-fishery');
    Route::get('/terangin', 'terangin')->name('terangin');
});

Route::post('/edukasi/daftar', [EducationController::class, 'register'])->name('edukasi.register');

Route::get('/hubungi-kami', [ContactController::class, 'index'])->name('hubungi-kami');

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/hubungi-kami', [ContactController::class, 'store'])->name('hubungi-kami.store');
    Route::post('/csr/pengajuan', [MitraController::class, 'submitPengajuan'])->name('csr.pengajuan.store');
});

Route::get('/dashboard', function () {
    return redirect('/admin-dashboard');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rute Panel Admin & Profil (Terproteksi Auth + Status Aktif)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/admin-dashboard', [AdminController::class, 'Dasboard'])->name('admin.dashboard');
    Route::get('/tambah-program', [ProgramAdminController::class, 'index'])->name('tambah-program');

    // Profil Pengguna
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
        Route::put('/admin/profile', 'updateAdminProfile')->name('admin.profile.update');
    });

    // Manajemen Pengguna
    Route::controller(UserController::class)->prefix('admin/manajemen')->group(function () {
        Route::get('/', 'index')->name('manajemen');
        Route::post('/', 'store')->name('manajemen.store');
        Route::put('/{id}', 'update')->name('manajemen.update');
        Route::delete('/{id}', 'destroy')->name('manajemen.destroy');
    });

    // Manajemen CSR & Pengajuan
    Route::controller(MitraController::class)->prefix('admin/csr')->group(function () {
        Route::get('/', 'index')->name('admin.csr');
        Route::post('/', 'store')->name('admin.csr.store');
        Route::put('/{id}', 'update')->name('admin.csr.update');
        Route::delete('/{id}', 'destroy')->name('admin.csr.destroy');
        Route::put('/pengajuan/{id}/read', 'readPengajuan')->name('admin.csr.pengajuan.read');
        Route::delete('/pengajuan/{id}', 'destroyPengajuan')->name('admin.csr.pengajuan.destroy');
    });

    // Kotak Masuk Pesan
    Route::controller(ContactController::class)->prefix('admin/pesan')->group(function () {
        Route::get('/', 'adminIndex')->name('admin.contact');
        Route::patch('/{contact}/dibaca', 'markAsRead')->name('admin.contact.read');
        Route::delete('/{contact}', 'destroy')->name('admin.contact.destroy');
    });

    // Aktivitas Lapangan
    Route::controller(AdminController::class)->prefix('admin/aktivitas')->as('activity.')->group(function () {
        Route::get('/', 'activityIndex')->name('index');
        Route::post('/', 'activityStore')->name('store');
        Route::put('/{id}', 'activityUpdate')->name('update');
        Route::delete('/{id}', 'activityDestroy')->name('destroy');
    });

    // Manajemen Program KRM
    Route::controller(ProgramAdminController::class)->prefix('admin/program')->group(function () {
        Route::get('/', 'index')->name('admin.program');
        Route::get('/api/{id}', 'getProgramData');
        Route::post('/save', 'save')->name('admin.program.save');
        Route::delete('/{id}', 'destroy')->name('admin.program.destroy');
    });

    // Manajemen Kegiatan Edukasi
    Route::middleware(['auth', 'active'])->prefix('admin/edukasi')->group(function () {
        Route::controller(EducationAdminController::class)->group(function () {
            Route::get('/', 'index')->name('admin.edukasi');
            Route::get('/create', 'create')->name('admin.edukasi.create');
            Route::post('/', 'store')->name('admin.edukasi.store');
            Route::get('/{event}/edit', 'edit')->name('admin.edukasi.edit');
            Route::put('/{event}', 'update')->name('admin.edukasi.update');
            Route::delete('/{event}', 'destroy')->name('admin.edukasi.destroy');
            Route::get('/{event}/pendaftar', 'pendaftarIndex')->name('admin.edukasi.pendaftar');
            Route::put('/{registration}/status', 'pendaftarStatus')->name('admin.edukasi.pendaftar.status');
        });
    });
});

require __DIR__.'/auth.php';
