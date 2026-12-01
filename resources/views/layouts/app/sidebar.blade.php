<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-fondo text-texto">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-700 bg-secundario">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                @if (auth()->user()->rol === 'veterinario')
                    <flux:sidebar.group heading="Veterinario" class="grid">
                        <flux:sidebar.item icon="home" :href="route('veterinario.dashboard')" :current="request()->routeIs('veterinario.dashboard')" wire:navigate>
                            Dashboard
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="users" :href="route('veterinario.propietarios')" :current="request()->routeIs('veterinario.propietarios*')" wire:navigate>
                            Propietarios
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="heart" :href="route('veterinario.mascotas')" :current="request()->routeIs('veterinario.mascotas*')" wire:navigate>
                            Mascotas
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="calendar" :href="route('veterinario.agenda')" :current="request()->routeIs('veterinario.agenda*')" wire:navigate>
                            Agenda
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="bell" :href="route('veterinario.recordatorios')" :current="request()->routeIs('veterinario.recordatorios*')" wire:navigate>
                            Recordatorios
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

                @if (auth()->user()->rol === 'propietario')
                    <flux:sidebar.group heading="Propietario" class="grid">
                        <flux:sidebar.item icon="home" :href="route('propietario.dashboard')" :current="request()->routeIs('propietario.dashboard')" wire:navigate>
                            Dashboard
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="heart" :href="route('propietario.mascotas')" :current="request()->routeIs('propietario.mascotas')" wire:navigate>
                            Mis mascotas
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="calendar" :href="route('propietario.turnos')" :current="request()->routeIs('propietario.turnos*')" wire:navigate>
                            Mis turnos
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="bell" :href="route('propietario.recordatorios')" :current="request()->routeIs('propietario.recordatorios')" wire:navigate>
                            Mis recordatorios
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
