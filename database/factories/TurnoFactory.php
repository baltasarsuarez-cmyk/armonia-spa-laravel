<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TurnoFactory extends Factory
{
    public function definition(): array
    {
        $horarios = ['09:00', '10:30', '12:00', '14:00', '15:30', '17:00', '18:30'];

        return [
            'nombre_cliente' => fake()->name(),
            'email' => fake()->safeEmail(),
            'telefono' => fake()->phoneNumber(),
            'fecha' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'hora' => fake()->randomElement($horarios),
            'cantidad_personas' => fake()->numberBetween(1, 10),
            'observaciones' => fake()->optional(0.5)->sentence(10),
        ];
    }
}
