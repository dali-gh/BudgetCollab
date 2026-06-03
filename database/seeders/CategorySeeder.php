<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('budget.default_categories') as $name) {
            Category::firstOrCreate(
                ['name' => $name, 'user_id' => null],
                [
                    'icon' => match ($name) {
                        'Alimentation' => '🍔',
                        'Transport' => '🚗',
                        'Logement' => '🏠',
                        'Santé' => '💊',
                        'Loisirs' => '🎮',
                        'Études' => '📚',
                        'Services' => '📡',
                        default => '💰',
                    },
                    'type' => $name === 'Revenu' ? 'revenu' : 'depense_variable',
                    'is_default' => true,
                ]
            );
        }
    }
}
