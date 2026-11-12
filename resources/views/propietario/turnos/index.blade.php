<x-layouts::app :title="__('Mis turnos')">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-acento">Mis turnos</h1>
        <a href="{{ route('propietario.turnos.crear') }}" class="rounded bg-primario px-4 py-2 text-white">
            Solicitar turno
        </a>
    </div>

    @if (session('ok'))
        <p class="mt-4 rounded bg-primario p-2 text-white">{{ session('ok') }}</p>
    @endif

    <table class="mt-4 w-full text-left text-sm">
        <thead>
            <tr class="bg-primario text-white">
                <th class="p-2">Mascota</th>
                <th class="p-2">Fecha</th>
                <th class="p-2">Motivo</th>
                <th class="p-2">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($turnos as $t)
                <tr class="border-b border-zinc-700">
                    <td class="p-2">{{ $t->mascota->nombre }}</td>
                    <td class="p-2">{{ date('d/m/Y', strtotime($t->fecha)) }}</td>
                    <td class="p-2">{{ $t->motivo }}</td>
                    <td class="p-2">{{ $t->estado }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-2">No tienes turnos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts::app>
