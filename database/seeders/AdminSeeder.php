<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@budgetcollab.com'],
            [
                'name' => 'Admin BudgetCollab',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Admin',
            ]
        );
    }
}
