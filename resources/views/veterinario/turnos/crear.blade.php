<x-layouts::app :title="__('Programar turno')">
    <h1 class="text-2xl font-bold text-acento">Programar turno</h1>

    <form method="POST" action="{{ route('veterinario.turnos.guardar') }}" class="mt-4 max-w-md space-y-4">
        @csrf

        <div>
            <label>Mascota</label>
            <select name="mascota_id" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
                <option value="">Seleccione</option>
                @foreach ($mascotas as $m)
                    <option value="{{ $m->id }}" @selected(old('mascota_id') == $m->id)>{{ $m->nombre }} - {{ $m->user->name }}</option>
                @endforeach
            </select>
            @error('mascota_id') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Fecha</label>
            <input type="date" name="fecha" value="{{ old('fecha') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('fecha') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Tipo</label>
            <select name="tipo" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
                <option value="Consulta" @selected(old('tipo') == 'Consulta')>Consulta</option>
                <option value="Cirugía" @selected(old('tipo') == 'Cirugía')>Cirugía</option>
            </select>
            @error('tipo') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Motivo</label>
            <input type="text" name="motivo" value="{{ old('motivo') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('motivo') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="rounded bg-primario px-4 py-2 text-white">Programar</button>
        <a href="{{ route('veterinario.agenda') }}" class="rounded bg-zinc-600 px-4 py-2 text-white">Volver</a>
    </form>
</x-layouts::app>
