<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class VeterinarioController extends Controller
{
    public function dashboard()
    {
        return view('veterinario.dashboard');
    }

    public function propietarios()
    {
        $propietarios = User::where('rol', 'propietario')->get();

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
            'dni' => 'required|digits:8|unique:users,dni',
            'telefono' => 'required|digits:9',
            'correo' => 'required|email|unique:users,email',
        ]);

        User::create([
            'name' => $request->nombre,
            'dni' => $request->dni,
            'telefono' => $request->telefono,
            'email' => $request->correo,
            'password' => $request->dni,
            'rol' => 'propietario',
        ]);

        return redirect()->route('veterinario.propietarios')
            ->with('ok', 'Propietario registrado correctamente.');
    }
}
