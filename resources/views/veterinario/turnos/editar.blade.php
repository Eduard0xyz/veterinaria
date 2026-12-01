<x-layouts::app :title="__('Modificar turno')">
    <h1 class="text-2xl font-bold text-acento">Modificar turno</h1>

    <p class="mt-2">Mascota: {{ $turno->mascota->nombre }} - {{ $turno->mascota->user->name }}</p>

    <form method="POST" action="{{ route('veterinario.turnos.actualizar', $turno) }}" class="mt-4 max-w-md space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label>Fecha</label>
            <input type="date" name="fecha" value="{{ old('fecha', $turno->fecha) }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('fecha') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Tipo</label>
            <select name="tipo" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
                <option value="Consulta" @selected(old('tipo', $turno->tipo) == 'Consulta')>Consulta</option>
                <option value="Cirugía" @selected(old('tipo', $turno->tipo) == 'Cirugía')>Cirugía</option>
            </select>
            @error('tipo') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Motivo</label>
            <input type="text" name="motivo" value="{{ old('motivo', $turno->motivo) }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('motivo') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="rounded bg-primario px-4 py-2 text-white">Guardar cambios</button>
        <a href="{{ route('veterinario.agenda') }}" class="rounded bg-zinc-600 px-4 py-2 text-white">Volver</a>
    </form>
</x-layouts::app>
