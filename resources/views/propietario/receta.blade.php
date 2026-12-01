<x-layouts::app :title="__('Receta')">
    <h1 class="text-2xl font-bold text-acento">Receta digital</h1>

    <div class="mt-4 max-w-md rounded border border-zinc-700 p-4">
        <p><strong>Mascota:</strong> {{ $turno->mascota->nombre }} ({{ $turno->mascota->especie }})</p>
        <p><strong>Fecha:</strong> {{ date('d/m/Y', strtotime($turno->fecha)) }}</p>
        <p><strong>Diagnóstico:</strong> {{ $turno->atencion->diagnostico }}</p>
        <p><strong>Tratamiento:</strong> {{ $turno->atencion->tratamiento }}</p>
        <p><strong>Receta:</strong> {{ $turno->atencion->receta ?? 'Sin receta' }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ route('propietario.turnos') }}" class="rounded bg-zinc-600 px-4 py-2 text-white">Volver</a>
    </div>
</x-layouts::app>
