<x-layouts::app :title="__('Historial')">
    <h1 class="text-2xl font-bold text-acento">Historial de {{ $mascota->nombre }}</h1>

    @if (session('ok'))
        <p class="mt-4 rounded bg-primario p-2 text-white">{{ session('ok') }}</p>
    @endif

    <p class="mt-2">{{ $mascota->especie }} - {{ $mascota->raza }} - Propietario: {{ $mascota->user->name }}</p>

    <div class="mt-4 space-y-3">
        @forelse ($atenciones as $a)
            <div class="rounded border border-zinc-700 p-3">
                <p class="font-bold text-acento">{{ $a->created_at->format('d/m/Y') }}</p>
                <p><strong>Diagnóstico:</strong> {{ $a->diagnostico }}</p>
                <p><strong>Tratamiento:</strong> {{ $a->tratamiento }}</p>
                <p><strong>Receta:</strong> {{ $a->receta ?? 'Sin receta' }}</p>
            </div>
        @empty
            <p>Esta mascota no tiene atenciones registradas.</p>
        @endforelse
    </div>

    <div class="mt-4">
        <a href="{{ route('veterinario.agenda') }}" class="rounded bg-zinc-600 px-4 py-2 text-white">Volver a la agenda</a>
    </div>
</x-layouts::app>
