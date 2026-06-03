<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BudgetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->words(2, true),
            'type' => fake()->randomElement(['individuel', 'partage']),
            'periode' => fake()->randomElement(['mensuel', 'hebdomadaire', 'personnalise']),
            'date_debut' => now()->startOfMonth(),
            'date_fin' => null,
            'plafond_global' => fake()->randomFloat(2, 500, 5000),
            'icon' => '💼',
        ];
    }
}
