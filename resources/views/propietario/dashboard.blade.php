<x-layouts::app :title="__('Panel del propietario')">
    <h1 class="text-2xl font-bold text-acento">Panel del propietario</h1>

    <div class="mt-4 rounded border border-zinc-700 p-4">
        <p>Mis mascotas registradas</p>
        <p class="text-3xl font-bold text-acento">{{ $mascotas }}</p>
    </div>

    <h2 class="mt-6 text-xl font-bold text-acento">Mis próximos turnos</h2>

    <div class="mt-2 space-y-2">
        @forelse ($turnos as $t)
            <div class="rounded border border-zinc-700 p-3">
                <p class="font-bold">{{ date('d/m/Y', strtotime($t->fecha)) }} - {{ $t->mascota->nombre }}</p>
                <p>{{ $t->tipo }}: {{ $t->motivo }} - {{ $t->estado }}</p>
            </div>
        @empty
            <p>No tienes turnos próximos.</p>
        @endforelse
    </div>

    <h2 class="mt-6 text-xl font-bold text-acento">Próximos recordatorios</h2>

    <div class="mt-2 space-y-2">
        @forelse ($recordatorios as $r)
            <div class="rounded border border-zinc-700 p-3">
                <p class="font-bold">{{ $r->tipo }} - {{ date('d/m/Y', strtotime($r->fecha)) }}</p>
                <p>Mascota: {{ $r->mascota->nombre }}</p>
            </div>
        @empty
            <p>No tienes recordatorios pendientes.</p>
        @endforelse
    </div>
</x-layouts::app>
