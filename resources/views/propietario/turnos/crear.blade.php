<x-layouts::app :title="__('Solicitar turno')">
    <h1 class="text-2xl font-bold text-acento">Solicitar turno</h1>

    <form method="POST" action="{{ route('propietario.turnos.guardar') }}" class="mt-4 max-w-md space-y-4">
        @csrf

        <div>
            <label>Mascota</label>
            <select name="mascota_id" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
                <option value="">Seleccione</option>
                @foreach ($mascotas as $m)
                    <option value="{{ $m->id }}" @selected(old('mascota_id') == $m->id)>{{ $m->nombre }}</option>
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
            <label>Motivo</label>
            <input type="text" name="motivo" value="{{ old('motivo') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('motivo') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="rounded bg-primario px-4 py-2 text-white">Enviar</button>
    </form>
</x-layouts::app>
