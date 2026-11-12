<x-layouts::app :title="__('Propietarios')">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-acento">Propietarios</h1>
        <a href="{{ route('veterinario.propietarios.crear') }}" class="rounded bg-primario px-4 py-2 text-white">
            Nuevo propietario
        </a>
    </div>

    @if (session('ok'))
        <p class="mt-4 rounded bg-primario p-2 text-white">{{ session('ok') }}</p>
    @endif

    <table class="mt-4 w-full text-left text-sm">
        <thead>
            <tr class="bg-primario text-white">
                <th class="p-2">Nombre</th>
                <th class="p-2">DNI</th>
                <th class="p-2">Teléfono</th>
                <th class="p-2">Correo</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($propietarios as $p)
                <tr class="border-b border-zinc-700">
                    <td class="p-2">{{ $p['nombre'] }}</td>
                    <td class="p-2">{{ $p['dni'] }}</td>
                    <td class="p-2">{{ $p['telefono'] }}</td>
                    <td class="p-2">{{ $p['correo'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts::app>
