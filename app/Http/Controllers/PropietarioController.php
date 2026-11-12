<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PropietarioController extends Controller
{
    public function dashboard()
    {
        return view('propietario.dashboard');
    }

    public function turnos()
    {
        $turnos = [
            ['mascota' => 'Firulais', 'fecha' => '15/11/2026', 'motivo' => 'Vacunación', 'estado' => 'Confirmado'],
            ['mascota' => 'Michi', 'fecha' => '20/11/2026', 'motivo' => 'Consulta general', 'estado' => 'Pendiente'],
        ];

        return view('propietario.turnos.index', compact('turnos'));
    }

    public function crearTurno()
    {
        $mascotas = ['Firulais', 'Michi'];

        return view('propietario.turnos.crear', compact('mascotas'));
    }

    public function guardarTurno(Request $request)
    {
        $request->validate([
            'mascota' => 'required',
            'fecha' => 'required|date|after_or_equal:today',
            'motivo' => 'required|max:200',
        ]);

        return redirect()->route('propietario.turnos')
            ->with('ok', 'Datos válidos. Todavía no se guardan en la base de datos.');
    }
}
