<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
    \App\Models\User::factory()->create(['name'=>'Veterinario','email'=>'vet@vet.com','rol'=>'veterinario']);
    \App\Models\User::factory()->create(['name'=>'Propietario','email'=>'dueno@vet.com','rol'=>'propietario']);
    }
}
