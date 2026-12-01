<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use Illuminate\Http\Request;

class PropietarioController extends Controller
{
    public function dashboard()
    {
        $mascotas = auth()->user()->mascotas()->count();
        $turnos = auth()->user()->turnos()
            ->where('fecha', '>=', today())
            ->where('estado', '!=', 'Cancelado')
            ->orderBy('fecha')
            ->get();
        $recordatorios = auth()->user()->recordatorios()
            ->where('fecha', '>=', today())
            ->orderBy('fecha')
            ->get();

        return view('propietario.dashboard', compact('mascotas', 'turnos', 'recordatorios'));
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

    public function receta($id)
    {
        $turno = auth()->user()->turnos()->findOrFail($id);

        if (! $turno->atencion) {
            abort(404);
        }

        return view('propietario.receta', compact('turno'));
    }

    public function recordatorios()
    {
        $recordatorios = auth()->user()->recordatorios()->orderBy('fecha')->get();

        return view('propietario.recordatorios', compact('recordatorios'));
    }
}
