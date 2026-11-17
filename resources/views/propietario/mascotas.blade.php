<x-layouts::app :title="__('Mis mascotas')">
    <h1 class="text-2xl font-bold text-acento">Mis mascotas</h1>

    <table class="mt-4 w-full text-left text-sm">
        <thead>
            <tr class="bg-primario text-white">
                <th class="p-2">Nombre</th>
                <th class="p-2">Especie</th>
                <th class="p-2">Raza</th>
                <th class="p-2">Nacimiento</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mascotas as $m)
                <tr class="border-b border-zinc-700">
                    <td class="p-2">{{ $m->nombre }}</td>
                    <td class="p-2">{{ $m->especie }}</td>
                    <td class="p-2">{{ $m->raza }}</td>
                    <td class="p-2">{{ date('d/m/Y', strtotime($m->fecha_nacimiento)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-2">No tienes mascotas registradas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-layouts::app>
