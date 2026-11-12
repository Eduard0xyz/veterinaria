<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\VeterinarioController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('veterinario/dashboard', [VeterinarioController::class, 'dashboard'])
        ->middleware('rol:veterinario')
        ->name('veterinario.dashboard');

    Route::get('veterinario/propietarios', [VeterinarioController::class, 'propietarios'])
        ->middleware('rol:veterinario')
        ->name('veterinario.propietarios');

    Route::get('veterinario/propietarios/crear', [VeterinarioController::class, 'crearPropietario'])
        ->middleware('rol:veterinario')
        ->name('veterinario.propietarios.crear');

    Route::post('veterinario/propietarios', [VeterinarioController::class, 'guardarPropietario'])
        ->middleware('rol:veterinario')
        ->name('veterinario.propietarios.guardar');

    Route::get('propietario/dashboard', [PropietarioController::class, 'dashboard'])
        ->middleware('rol:propietario')
        ->name('propietario.dashboard');

    Route::get('propietario/turnos', [PropietarioController::class, 'turnos'])
        ->middleware('rol:propietario')
        ->name('propietario.turnos');

    Route::get('propietario/turnos/crear', [PropietarioController::class, 'crearTurno'])
        ->middleware('rol:propietario')
        ->name('propietario.turnos.crear');

    Route::post('propietario/turnos', [PropietarioController::class, 'guardarTurno'])
        ->middleware('rol:propietario')
        ->name('propietario.turnos.guardar');
});

require __DIR__.'/settings.php';
