<x-layouts::app :title="__('Nuevo propietario')">
    <h1 class="text-2xl font-bold text-acento">Registrar propietario</h1>

    <form method="POST" action="{{ route('veterinario.propietarios.guardar') }}" class="mt-4 max-w-md space-y-4">
        @csrf

        <div>
            <label>Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('nombre') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>DNI</label>
            <input type="text" name="dni" value="{{ old('dni') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('dni') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Teléfono</label>
            <input type="text" name="telefono" value="{{ old('telefono') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('telefono') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Correo</label>
            <input type="text" name="correo" value="{{ old('correo') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('correo') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="rounded bg-primario px-4 py-2 text-white">Guardar</button>
    </form>
</x-layouts::app>
