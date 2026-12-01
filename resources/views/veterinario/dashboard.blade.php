<x-layouts::app :title="__('Panel del veterinario')">
    <h1 class="text-2xl font-bold text-acento">Panel del veterinario</h1>

    <div class="mt-4 grid grid-cols-3 gap-4">
        <div class="rounded border border-zinc-700 p-4">
            <p>Propietarios</p>
            <p class="text-3xl font-bold text-acento">{{ $propietarios }}</p>
        </div>
        <div class="rounded border border-zinc-700 p-4">
            <p>Mascotas</p>
            <p class="text-3xl font-bold text-acento">{{ $mascotas }}</p>
        </div>
        <div class="rounded border border-zinc-700 p-4">
            <p>Turnos pendientes</p>
            <p class="text-3xl font-bold text-acento">{{ $pendientes }}</p>
        </div>
    </div>

    <h2 class="mt-6 text-xl font-bold text-acento">Próximos turnos confirmados</h2>

    <table class="mt-2 w-full text-left text-sm">
        <thead>
            <tr class="bg-primario text-white">
                <th class="p-2">Fecha</th>
                <th class="p-2">Tipo</th>
                <th class="p-2">Mascota</th>
                <th class="p-2">Propietario</th>
                <th class="p-2">Motivo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($proximos as $t)
                <tr class="border-b border-zinc-700">
                    <td class="p-2">{{ date('d/m/Y', strtotime($t->fecha)) }}</td>
                    <td class="p-2">{{ $t->tipo }}</td>
                    <td class="p-2">{{ $t->mascota->nombre }}</td>
                    <td class="p-2">{{ $t->mascota->user->name }}</td>
                    <td class="p-2">{{ $t->motivo }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-2">No hay turnos confirmados próximos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts::app>
