<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use Illuminate\Http\Request;

class PropietarioController extends Controller
{
    public function dashboard()
    {
        return view('propietario.dashboard');
    }

    public function mascotas()
    {
        $mascotas = auth()->user()->mascotas;

        return view('propietario.mascotas', compact('mascotas'));
    }

    public function turnos()
    {
        $turnos = auth()->user()->turnos;

        return view('propietario.turnos.index', compact('turnos'));
    }

    public function crearTurno()
    {
        $mascotas = auth()->user()->mascotas;

        return view('propietario.turnos.crear', compact('mascotas'));
    }

    public function guardarTurno(Request $request)
    {
        $request->validate([
            'mascota_id' => 'required',
            'fecha' => 'required|date|after_or_equal:today',
            'motivo' => 'required|max:200',
        ]);

        $mascota = auth()->user()->mascotas()->findOrFail($request->mascota_id);

        Turno::create([
            'mascota_id' => $mascota->id,
            'fecha' => $request->fecha,
            'motivo' => $request->motivo,
        ]);

        return redirect()->route('propietario.turnos')
            ->with('ok', 'Turno solicitado correctamente.');
    }
}
