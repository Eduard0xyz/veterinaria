<?php

namespace App\Http\Controllers;

use App\Models\Atencion;
use App\Models\Mascota;
use App\Models\Recordatorio;
use App\Models\Turno;
use App\Models\User;
use Illuminate\Http\Request;

class VeterinarioController extends Controller
{
    public function dashboard()
    {
        $propietarios = User::where('rol', 'propietario')->count();
        $mascotas = Mascota::count();
        $pendientes = Turno::where('estado', 'Pendiente')->count();
        $proximos = Turno::with('mascota.user')
            ->where('estado', 'Confirmado')
            ->where('fecha', '>=', today())
            ->orderBy('fecha')
            ->take(5)
            ->get();

        return view('veterinario.dashboard', compact('propietarios', 'mascotas', 'pendientes', 'proximos'));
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

    public function mascotas()
    {
        $mascotas = Mascota::with('user')->get();

        return view('veterinario.mascotas.index', compact('mascotas'));
    }

    public function crearMascota()
    {
        $propietarios = User::where('rol', 'propietario')->get();

        return view('veterinario.mascotas.crear', compact('propietarios'));
    }

    public function guardarMascota(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nombre' => 'required|max:100',
            'especie' => 'required|max:50',
            'raza' => 'required|max:50',
            'fecha_nacimiento' => 'required|date|before_or_equal:today',
        ]);

        Mascota::create($request->only('user_id', 'nombre', 'especie', 'raza', 'fecha_nacimiento'));

        return redirect()->route('veterinario.mascotas')
            ->with('ok', 'Mascota registrada correctamente.');
    }

    public function agenda()
    {
        $turnos = Turno::with('mascota.user')->orderBy('fecha')->get();

        return view('veterinario.agenda', compact('turnos'));
    }

    public function cambiarEstado(Request $request, Turno $turno)
    {
        $request->validate([
            'estado' => 'required|in:Confirmado,Cancelado',
        ]);

        $turno->update(['estado' => $request->estado]);

        return redirect()->route('veterinario.agenda')
            ->with('ok', 'El turno quedo ' . strtolower($request->estado) . '.');
    }

    public function crearTurno()
    {
        $mascotas = Mascota::with('user')->get();

        return view('veterinario.turnos.crear', compact('mascotas'));
    }

    public function guardarTurno(Request $request)
    {
        $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'fecha' => 'required|date|after_or_equal:today',
            'tipo' => 'required|in:Consulta,Cirugía',
            'motivo' => 'required|max:200',
        ]);

        Turno::create([
            'mascota_id' => $request->mascota_id,
            'fecha' => $request->fecha,
            'tipo' => $request->tipo,
            'motivo' => $request->motivo,
            'estado' => 'Confirmado',
        ]);

        return redirect()->route('veterinario.agenda')
            ->with('ok', 'Turno programado correctamente.');
    }

    public function editarTurno(Turno $turno)
    {
        return view('veterinario.turnos.editar', compact('turno'));
    }

    public function actualizarTurno(Request $request, Turno $turno)
    {
        if ($turno->estado == 'Atendido' || $turno->estado == 'Cancelado') {
            return redirect()->route('veterinario.agenda')
                ->with('ok', 'Solo se pueden modificar turnos pendientes o confirmados.');
        }

        $request->validate([
            'fecha' => 'required|date|after_or_equal:today',
            'tipo' => 'required|in:Consulta,Cirugía',
            'motivo' => 'required|max:200',
        ]);

        $turno->update([
            'fecha' => $request->fecha,
            'tipo' => $request->tipo,
            'motivo' => $request->motivo,
        ]);

        return redirect()->route('veterinario.agenda')
            ->with('ok', 'Turno modificado correctamente.');
    }

    public function atender(Turno $turno)
    {
        return view('veterinario.turnos.atender', compact('turno'));
    }

    public function guardarAtencion(Request $request, Turno $turno)
    {
        if ($turno->estado != 'Confirmado') {
            return redirect()->route('veterinario.agenda')
                ->with('ok', 'Solo se pueden atender turnos confirmados.');
        }

        $request->validate([
            'diagnostico' => 'required|max:500',
            'tratamiento' => 'required|max:500',
            'receta' => 'nullable|max:500',
        ]);

        Atencion::create([
            'turno_id' => $turno->id,
            'mascota_id' => $turno->mascota_id,
            'diagnostico' => $request->diagnostico,
            'tratamiento' => $request->tratamiento,
            'receta' => $request->receta,
        ]);

        $turno->update(['estado' => 'Atendido']);

        return redirect()->route('veterinario.mascotas.historial', $turno->mascota_id)
            ->with('ok', 'Atención registrada correctamente.');
    }

    public function historial(Mascota $mascota)
    {
        $atenciones = $mascota->atenciones()->latest()->get();

        return view('veterinario.mascotas.historial', compact('mascota', 'atenciones'));
    }

    public function recordatorios()
    {
        $recordatorios = Recordatorio::with('mascota.user')->orderBy('fecha')->get();
        $mascotas = Mascota::with('user')->get();

        return view('veterinario.recordatorios', compact('recordatorios', 'mascotas'));
    }

    public function guardarRecordatorio(Request $request)
    {
        $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'tipo' => 'required|in:Vacunación,Desparasitación',
            'fecha' => 'required|date|after_or_equal:today',
            'nota' => 'nullable|max:200',
        ]);

        Recordatorio::create($request->only('mascota_id', 'tipo', 'fecha', 'nota'));

        return redirect()->route('veterinario.recordatorios')
            ->with('ok', 'Recordatorio registrado correctamente.');
    }
}
