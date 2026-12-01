<x-layouts::app :title="__('Atender turno')">
    <h1 class="text-2xl font-bold text-acento">Atender turno</h1>

    <div class="mt-4 max-w-md rounded border border-zinc-700 p-3">
        <p><strong>Mascota:</strong> {{ $turno->mascota->nombre }} ({{ $turno->mascota->especie }})</p>
        <p><strong>Propietario:</strong> {{ $turno->mascota->user->name }}</p>
        <p><strong>Fecha:</strong> {{ date('d/m/Y', strtotime($turno->fecha)) }}</p>
        <p><strong>Motivo:</strong> {{ $turno->motivo }}</p>
        <a href="{{ route('veterinario.mascotas.historial', $turno->mascota) }}" class="text-acento underline">Ver historial</a>
    </div>

    <form method="POST" action="{{ route('veterinario.turnos.guardarAtencion', $turno) }}" class="mt-4 max-w-md space-y-4">
        @csrf

        <div>
            <label>Diagnóstico</label>
            <textarea name="diagnostico" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">{{ old('diagnostico') }}</textarea>
            @error('diagnostico') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Tratamiento</label>
            <textarea name="tratamiento" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">{{ old('tratamiento') }}</textarea>
            @error('tratamiento') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Receta (opcional)</label>
            <textarea name="receta" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">{{ old('receta') }}</textarea>
            @error('receta') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="rounded bg-primario px-4 py-2 text-white">Guardar atención</button>
    </form>
</x-layouts::app>
