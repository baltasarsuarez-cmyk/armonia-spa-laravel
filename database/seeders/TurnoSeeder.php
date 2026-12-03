<?php

namespace Database\Seeders;

use App\Models\Servicio;
use App\Models\Turno;
use Illuminate\Database\Seeder;

class TurnoSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = Servicio::all();

        Turno::factory()->count(22)->create()->each(function (Turno $turno) use ($servicios) {
            // Vincula entre 1 y 3 servicios aleatorios existentes a cada turno
            $serviciosAleatorios = $servicios->random(rand(1, 3))->pluck('id');
            $turno->servicios()->attach($serviciosAleatorios);
        });
    }
}
