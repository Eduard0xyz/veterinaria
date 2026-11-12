<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main class="flex min-h-screen flex-col">
        {{ $slot }}

        <footer class="mt-auto border-t border-zinc-700 pt-4 text-center text-sm">
            Clínica Veterinaria - 2026
        </footer>
    </flux:main>
</x-layouts::app.sidebar>
