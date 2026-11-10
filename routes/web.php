<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VeterinarioController;
use App\Http\Controllers\PropietarioController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('veterinario/dashboard', [VeterinarioController::class, 'dashboard'])
        ->middleware('rol:veterinario')
        ->name('veterinario.dashboard');

    Route::get('propietario/dashboard', [PropietarioController::class, 'dashboard'])
        ->middleware('rol:propietario')
        ->name('propietario.dashboard');
});

require __DIR__.'/settings.php';
