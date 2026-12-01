<x-layouts::app :title="__('Agenda')">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-acento">Agenda de turnos</h1>
        <a href="{{ route('veterinario.turnos.crear') }}" class="rounded bg-primario px-4 py-2 text-white">
            Programar turno
        </a>
    </div>

    @if (session('ok'))
        <p class="mt-4 rounded bg-primario p-2 text-white">{{ session('ok') }}</p>
    @endif

    <table class="mt-4 w-full text-left text-sm">
        <thead>
            <tr class="bg-primario text-white">
                <th class="p-2">Fecha</th>
                <th class="p-2">Tipo</th>
                <th class="p-2">Mascota</th>
                <th class="p-2">Propietario</th>
                <th class="p-2">Motivo</th>
                <th class="p-2">Estado</th>
                <th class="p-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($turnos as $t)
                <tr class="border-b border-zinc-700">
                    <td class="p-2">{{ date('d/m/Y', strtotime($t->fecha)) }}</td>
                    <td class="p-2">{{ $t->tipo }}</td>
                    <td class="p-2">{{ $t->mascota->nombre }}</td>
                    <td class="p-2">{{ $t->mascota->user->name }}</td>
                    <td class="p-2">{{ $t->motivo }}</td>
                    <td class="p-2">{{ $t->estado }}</td>
                    <td class="p-2">
                        @if ($t->estado == 'Pendiente')
                            <form method="POST" action="{{ route('veterinario.agenda.estado', $t) }}" class="inline">
                                @csrf
                                <input type="hidden" name="estado" value="Confirmado">
                                <button type="submit" class="rounded bg-primario px-2 py-1 text-white">Confirmar</button>
                            </form>
                            <form method="POST" action="{{ route('veterinario.agenda.estado', $t) }}" class="inline">
                                @csrf
                                <input type="hidden" name="estado" value="Cancelado">
                                <button type="submit" class="rounded bg-red-700 px-2 py-1 text-white">Cancelar</button>
                            </form>
                        @endif
                        @if ($t->estado == 'Pendiente' || $t->estado == 'Confirmado')
                            <a href="{{ route('veterinario.turnos.editar', $t) }}" class="rounded bg-zinc-600 px-2 py-1 text-white">Modificar</a>
                        @endif
                        @if ($t->estado == 'Confirmado')
                            <a href="{{ route('veterinario.turnos.atender', $t) }}" class="rounded bg-acento px-2 py-1 text-black">Atender</a>
                        @endif
                        <a href="{{ route('veterinario.mascotas.historial', $t->mascota) }}" class="rounded bg-zinc-600 px-2 py-1 text-white">Historial</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-2">No hay turnos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts::app>
