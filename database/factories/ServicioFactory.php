<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServicioFactory extends Factory
{
    public function definition(): array
    {
        $categorias = ['Masajes', 'Faciales', 'Corporales', 'Circuito de aguas'];

        $nombres = [
            'Masaje Descontracturante Profundo',
            'Masaje con Piedras Calientes',
            'Drenaje Linfático Manual',
            'Limpieza Facial Profunda',
            'Hidratación Facial con Ácido Hialurónico',
            'Radiofrecuencia Facial',
            'Exfoliación Corporal con Sales Marinas',
            'Envoltura en Fango Termal',
            'Chocolaterapia Relajante',
            'Circuito Hídrico Completo (2 hs)',
            'Hidromasaje Aromático y Sauna',
            'Reflexología Podal',
            'Masaje Craneofacial Antiestrés',
            'Ritual Urbano Relax Total',
            'Peeling Enzimático Renovador',
            'Baño de Vapor y Ducha Escocesa',
            'Masaje Deportivo Recuperador',
            'Tratamiento Reafirmante Corporal',
        ];

        return [
            'nombre' => fake()->unique()->randomElement($nombres),
            'descripcion' => fake()->sentence(14),
            'precio' => fake()->randomFloat(2, 15000, 65000),
            'categoria' => fake()->randomElement($categorias),
        ];
    }
}