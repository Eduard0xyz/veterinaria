<x-layouts::app :title="__('Recordatorios')">
    <h1 class="text-2xl font-bold text-acento">Recordatorios</h1>

    @if (session('ok'))
        <p class="mt-4 rounded bg-primario p-2 text-white">{{ session('ok') }}</p>
    @endif

    <form method="POST" action="{{ route('veterinario.recordatorios.guardar') }}" class="mt-4 max-w-md space-y-4">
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
            <label>Tipo</label>
            <select name="tipo" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
                <option value="Vacunación" @selected(old('tipo') == 'Vacunación')>Vacunación</option>
                <option value="Desparasitación" @selected(old('tipo') == 'Desparasitación')>Desparasitación</option>
            </select>
            @error('tipo') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Fecha</label>
            <input type="date" name="fecha" value="{{ old('fecha') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('fecha') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label>Nota (opcional)</label>
            <input type="text" name="nota" value="{{ old('nota') }}" class="w-full rounded border border-zinc-400 bg-white p-2 text-black">
            @error('nota') <p class="text-sm text-red-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="rounded bg-primario px-4 py-2 text-white">Registrar</button>
    </form>

    <table class="mt-6 w-full text-left text-sm">
        <thead>
            <tr class="bg-primario text-white">
                <th class="p-2">Fecha</th>
                <th class="p-2">Tipo</th>
                <th class="p-2">Mascota</th>
                <th class="p-2">Propietario</th>
                <th class="p-2">Nota</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recordatorios as $r)
                <tr class="border-b border-zinc-700">
                    <td class="p-2">{{ date('d/m/Y', strtotime($r->fecha)) }}</td>
                    <td class="p-2">{{ $r->tipo }}</td>
                    <td class="p-2">{{ $r->mascota->nombre }}</td>
                    <td class="p-2">{{ $r->mascota->user->name }}</td>
                    <td class="p-2">{{ $r->nota }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-2">No hay recordatorios registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts::app>
