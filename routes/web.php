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

    Route::get('veterinario/mascotas', [VeterinarioController::class, 'mascotas'])
        ->middleware('rol:veterinario')
        ->name('veterinario.mascotas');

    Route::get('veterinario/mascotas/crear', [VeterinarioController::class, 'crearMascota'])
        ->middleware('rol:veterinario')
        ->name('veterinario.mascotas.crear');

    Route::post('veterinario/mascotas', [VeterinarioController::class, 'guardarMascota'])
        ->middleware('rol:veterinario')
        ->name('veterinario.mascotas.guardar');

    Route::get('veterinario/agenda', [VeterinarioController::class, 'agenda'])
        ->middleware('rol:veterinario')
        ->name('veterinario.agenda');

    Route::post('veterinario/agenda/{turno}', [VeterinarioController::class, 'cambiarEstado'])
        ->middleware('rol:veterinario')
        ->name('veterinario.agenda.estado');

    Route::get('veterinario/turnos/crear', [VeterinarioController::class, 'crearTurno'])
        ->middleware('rol:veterinario')
        ->name('veterinario.turnos.crear');

    Route::post('veterinario/turnos', [VeterinarioController::class, 'guardarTurno'])
        ->middleware('rol:veterinario')
        ->name('veterinario.turnos.guardar');

    Route::get('veterinario/turnos/{turno}/editar', [VeterinarioController::class, 'editarTurno'])
        ->middleware('rol:veterinario')
        ->name('veterinario.turnos.editar');

    Route::put('veterinario/turnos/{turno}', [VeterinarioController::class, 'actualizarTurno'])
        ->middleware('rol:veterinario')
        ->name('veterinario.turnos.actualizar');

    Route::get('veterinario/turnos/{turno}/atender', [VeterinarioController::class, 'atender'])
        ->middleware('rol:veterinario')
        ->name('veterinario.turnos.atender');

    Route::post('veterinario/turnos/{turno}/atender', [VeterinarioController::class, 'guardarAtencion'])
        ->middleware('rol:veterinario')
        ->name('veterinario.turnos.guardarAtencion');

    Route::get('veterinario/mascotas/{mascota}/historial', [VeterinarioController::class, 'historial'])
        ->middleware('rol:veterinario')
        ->name('veterinario.mascotas.historial');

    Route::get('veterinario/recordatorios', [VeterinarioController::class, 'recordatorios'])
        ->middleware('rol:veterinario')
        ->name('veterinario.recordatorios');

    Route::post('veterinario/recordatorios', [VeterinarioController::class, 'guardarRecordatorio'])
        ->middleware('rol:veterinario')
        ->name('veterinario.recordatorios.guardar');

    Route::get('propietario/dashboard', [PropietarioController::class, 'dashboard'])
        ->middleware('rol:propietario')
        ->name('propietario.dashboard');

    Route::get('propietario/mascotas', [PropietarioController::class, 'mascotas'])
        ->middleware('rol:propietario')
        ->name('propietario.mascotas');

    Route::get('propietario/turnos', [PropietarioController::class, 'turnos'])
        ->middleware('rol:propietario')
        ->name('propietario.turnos');

    Route::get('propietario/turnos/crear', [PropietarioController::class, 'crearTurno'])
        ->middleware('rol:propietario')
        ->name('propietario.turnos.crear');

    Route::post('propietario/turnos', [PropietarioController::class, 'guardarTurno'])
        ->middleware('rol:propietario')
        ->name('propietario.turnos.guardar');

    Route::get('propietario/turnos/{id}/receta', [PropietarioController::class, 'receta'])
        ->middleware('rol:propietario')
        ->name('propietario.turnos.receta');

    Route::get('propietario/recordatorios', [PropietarioController::class, 'recordatorios'])
        ->middleware('rol:propietario')
        ->name('propietario.recordatorios');
});

require __DIR__.'/settings.php';
