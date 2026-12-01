<?php

namespace Database\Seeders;

use App\Models\Atencion;
use App\Models\Mascota;
use App\Models\Recordatorio;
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

        $turno = Turno::create([
            'mascota_id' => $firulais->id,
            'fecha' => '2026-11-15',
            'tipo' => 'Consulta',
            'motivo' => 'Vacunación',
            'estado' => 'Atendido',
        ]);

        Atencion::create([
            'turno_id' => $turno->id,
            'mascota_id' => $firulais->id,
            'diagnostico' => 'Paciente sano, peso adecuado.',
            'tratamiento' => 'Vacuna antirrábica 1 ml.',
            'receta' => 'Drontal Plus 1 tableta, repetir en 3 meses.',
        ]);

        Turno::create([
            'mascota_id' => $michi->id,
            'fecha' => '2026-12-10',
            'tipo' => 'Consulta',
            'motivo' => 'Consulta general',
        ]);

        Turno::create([
            'mascota_id' => $firulais->id,
            'fecha' => '2026-12-15',
            'tipo' => 'Cirugía',
            'motivo' => 'Limpieza dental',
            'estado' => 'Confirmado',
        ]);

        Recordatorio::create([
            'mascota_id' => $firulais->id,
            'tipo' => 'Desparasitación',
            'fecha' => '2027-02-15',
            'nota' => 'Traer en ayunas.',
        ]);
    }
}
