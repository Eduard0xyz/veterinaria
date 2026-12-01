<x-layouts::app :title="__('Mascotas')">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-acento">Mascotas</h1>
        <a href="{{ route('veterinario.mascotas.crear') }}" class="rounded bg-primario px-4 py-2 text-white">
            Nueva mascota
        </a>
    </div>

    @if (session('ok'))
        <p class="mt-4 rounded bg-primario p-2 text-white">{{ session('ok') }}</p>
    @endif

    <table class="mt-4 w-full text-left text-sm">
        <thead>
            <tr class="bg-primario text-white">
                <th class="p-2">Nombre</th>
                <th class="p-2">Especie</th>
                <th class="p-2">Raza</th>
                <th class="p-2">Nacimiento</th>
                <th class="p-2">Propietario</th>
                <th class="p-2"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mascotas as $m)
                <tr class="border-b border-zinc-700">
                    <td class="p-2">{{ $m->nombre }}</td>
                    <td class="p-2">{{ $m->especie }}</td>
                    <td class="p-2">{{ $m->raza }}</td>
                    <td class="p-2">{{ date('d/m/Y', strtotime($m->fecha_nacimiento)) }}</td>
                    <td class="p-2">{{ $m->user->name }}</td>
                    <td class="p-2">
                        <a href="{{ route('veterinario.mascotas.historial', $m) }}" class="rounded bg-zinc-600 px-2 py-1 text-white">Historial</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-2">No hay mascotas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts::app>
