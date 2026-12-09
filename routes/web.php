
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SafetyBriefingController;
use App\Http\Controllers\PatroliInspeksiController;
use App\Http\Controllers\PatroliK3lhController;

// Halaman utama
Route::get('/', function () {
    return view('landingpage.index');
})->name('home');

// Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Route yang membutuhkan autentikasi
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Safety Briefing
    Route::get('/admin/safety-briefing', [SafetyBriefingController::class, 'index'])
        ->name('admin.safety-briefing');

    Route::post('/admin/safety-briefing', [SafetyBriefingController::class, 'store'])
        ->name('admin.safety-briefing.store');

    Route::put('/admin/safety-briefing/{safetyBriefing}', [SafetyBriefingController::class, 'update'])
        ->name('admin.safety-briefing.update');

    Route::delete('/admin/safety-briefing/{safetyBriefing}', [SafetyBriefingController::class, 'destroy'])
        ->name('admin.safety-briefing.destroy');

    // 5R Perkantoran dan Workshop/Gudang
    Route::get('/admin/patroli', [PatroliInspeksiController::class, 'index'])
        ->name('admin.patroli.index');

    Route::get('/admin/patroli/create', [PatroliInspeksiController::class, 'create'])
        ->name('admin.patroli.create');

    Route::post('/admin/patroli', [PatroliInspeksiController::class, 'store'])
        ->name('admin.patroli.store');

    Route::get('/admin/patroli/{id}', [PatroliInspeksiController::class, 'show'])
        ->name('admin.patroli.show');

    Route::get('/admin/patroli/{id}/edit', [PatroliInspeksiController::class, 'edit'])
        ->name('admin.patroli.edit');

    Route::put('/admin/patroli/{id}', [PatroliInspeksiController::class, 'update'])
        ->name('admin.patroli.update');

    Route::delete('/admin/patroli/{id}', [PatroliInspeksiController::class, 'destroy'])
        ->name('admin.patroli.destroy');

    // K3LH
    Route::prefix('admin/k3lh')->name('admin.k3lh.')->group(function () {

        Route::get('/', [PatroliK3lhController::class, 'index'])
            ->name('index');

        Route::get('/create', [PatroliK3lhController::class, 'create'])
            ->name('create');

        Route::post('/', [PatroliK3lhController::class, 'store'])
            ->name('store');

        Route::get('/{id}', [PatroliK3lhController::class, 'show'])
            ->name('show');

        Route::get('/{id}/edit', [PatroliK3lhController::class, 'edit'])
            ->name('edit');

        Route::put('/{id}', [PatroliK3lhController::class, 'update'])
            ->name('update');

        Route::delete('/{id}', [PatroliK3lhController::class, 'destroy'])
            ->name('destroy');

    });

});
