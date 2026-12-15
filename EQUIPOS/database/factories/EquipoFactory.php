<?php

namespace Database\Factories;

use App\Models\Equipo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipo>
 */
class EquipoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo' => 'EQ-' . fake()->unique()->numerify('#####'),
            'nombre' => fake()->randomElement(['Laptop', 'Monitor', 'Impresora', 'Servidor', 'Teclado', 'Router', 'Proyector']),
            'marca' => fake()->randomElement(['Dell', 'HP', 'Lenovo', 'Asus', 'Epson', 'Cisco']),
            'fecha_adquisicion' => fake()->dateTimeBetween('-4 years', 'now')->format('Y-m-d'),
            'estado' => fake()->randomElement(['disponible', 'asignado', 'mantenimiento']),
        ];
    }
}
