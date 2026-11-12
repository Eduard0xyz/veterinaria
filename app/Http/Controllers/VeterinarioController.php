<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VeterinarioController extends Controller
{
    public function dashboard()
    {
        return view('veterinario.dashboard');
    }

    public function propietarios()
    {
        $propietarios = [
            ['nombre' => 'Carlos Ramos', 'dni' => '45213698', 'telefono' => '962145871', 'correo' => 'carlos@mail.com'],
            ['nombre' => 'Lucía Torres', 'dni' => '70125489', 'telefono' => '987451236', 'correo' => 'lucia@mail.com'],
            ['nombre' => 'Mario Vega', 'dni' => '41236987', 'telefono' => '951236478', 'correo' => 'mario@mail.com'],
        ];

        return view('veterinario.propietarios.index', compact('propietarios'));
    }

    public function crearPropietario()
    {
        return view('veterinario.propietarios.crear');
    }

    public function guardarPropietario(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'dni' => 'required|digits:8',
            'telefono' => 'required|digits:9',
            'correo' => 'required|email',
        ]);

        return redirect()->route('veterinario.propietarios')
            ->with('ok', 'Datos válidos. Todavía no se guardan en la base de datos.');
    }
}
