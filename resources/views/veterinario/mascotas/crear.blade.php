<x-layouts::app :title="__('Nueva mascota')">
    <h1 class="text-2xl font-bold text-acento">Registrar mascota</h1>

    <form method="POST" action="{{ route('veterinario.mascotas.guardar') }}" class="mt-4 max-w-md space-y-4">
        @csrf

        <div>
            <label>Propietario</label>
            <select name="user_id" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
                <option value="">Seleccione</option>
                @foreach ($propietarios as $p)
                    <option value="{{ $p->id }}" @selected(old('user_id') == $p->id)>{{ $p->name }} - {{ $p->dni }}</option>
                @endforeach
            </select>
            @error('user_id') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('nombre') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Especie</label>
            <input type="text" name="especie" value="{{ old('especie') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('especie') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Raza</label>
            <input type="text" name="raza" value="{{ old('raza') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('raza') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('fecha_nacimiento') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="rounded bg-primario px-4 py-2 text-white">Guardar</button>
    </form>
</x-layouts::app>
