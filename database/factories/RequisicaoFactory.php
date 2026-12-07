<?php

namespace Database\Factories;

use App\Models\Requisicao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Requisicao>
 */
class RequisicaoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'solicitante_nome' => fake()->name(),
            'matricula' => fake()->unique()->numerify('########'),
            'solicitante_email' => fake()->safeEmail(),
            'area' => 'tecnica',
            'equipe' => fake()->word(),
            'tipo' => 'item',
            'item_servico' => fake()->word(),
            'quantidade' => fake()->numberBetween(1, 10),
        ];
    }
}
