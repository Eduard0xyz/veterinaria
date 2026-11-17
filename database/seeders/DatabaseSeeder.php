<?php

namespace Database\Seeders;

use App\Models\Mascota;
use App\Models\Turno;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create(['name' => 'Veterinario', 'email' => 'vet@vet.com', 'rol' => 'veterinario', 'dni' => '40123456', 'telefono' => '962111222']);

        $dueno = User::factory()->create(['name' => 'Propietario', 'email' => 'dueno@vet.com', 'rol' => 'propietario', 'dni' => '45213698', 'telefono' => '962145871']);

        $firulais = Mascota::create([
            'user_id' => $dueno->id,
            'nombre' => 'Firulais',
            'especie' => 'Perro',
            'raza' => 'Mestizo',
            'fecha_nacimiento' => '2022-03-15',
        ]);

        $michi = Mascota::create([
            'user_id' => $dueno->id,
            'nombre' => 'Michi',
            'especie' => 'Gato',
            'raza' => 'Siamés',
            'fecha_nacimiento' => '2023-07-02',
        ]);

        Turno::create([
            'mascota_id' => $firulais->id,
            'fecha' => '2026-11-15',
            'motivo' => 'Vacunación',
            'estado' => 'Confirmado',
        ]);

        Turno::create([
            'mascota_id' => $michi->id,
            'fecha' => '2026-11-20',
            'motivo' => 'Consulta general',
        ]);
    }
}
