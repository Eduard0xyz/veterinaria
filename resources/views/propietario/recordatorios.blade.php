<x-layouts::app :title="__('Mis recordatorios')">
    <h1 class="text-2xl font-bold text-acento">Mis recordatorios</h1>

    <div class="mt-4 space-y-3">
        @forelse ($recordatorios as $r)
            <div class="rounded border border-zinc-700 p-3">
                <p class="font-bold text-acento">{{ $r->tipo }} - {{ date('d/m/Y', strtotime($r->fecha)) }}</p>
                <p>Mascota: {{ $r->mascota->nombre }}</p>
                @if ($r->nota)
                    <p>Nota: {{ $r->nota }}</p>
                @endif
            </div>
        @empty
            <p>No tienes recordatorios pendientes.</p>
        @endforelse
    </div>
</x-layouts::app>
