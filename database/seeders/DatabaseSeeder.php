<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Budget;
use App\Models\BudgetCategoryLimit;
use App\Models\BudgetMember;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin BudgetCollab',
            'email' => 'admin@budgetcollab.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
            'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Admin',
        ]);

        $sarah = User::create([
            'name' => 'Sarah Dupont',
            'email' => 'sarah@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
            'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Sarah',
        ]);

        $jean = User::create([
            'name' => 'Jean Dupont',
            'email' => 'jean@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
            'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Jean',
        ]);

        $marie = User::create([
            'name' => 'Marie Claude',
            'email' => 'marie@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'pending',
            'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=Marie',
        ]);

        $defaults = [
            ['name' => 'Alimentation', 'icon' => '🍔', 'type' => 'depense_variable'],
            ['name' => 'Transport', 'icon' => '🚗', 'type' => 'depense_variable'],
            ['name' => 'Logement', 'icon' => '🏠', 'type' => 'depense_fixe'],
            ['name' => 'Santé', 'icon' => '💊', 'type' => 'depense_variable'],
            ['name' => 'Loisirs', 'icon' => '🎮', 'type' => 'loisirs'],
            ['name' => 'Études', 'icon' => '📚', 'type' => 'investissement'],
            ['name' => 'Services', 'icon' => '📡', 'type' => 'depense_fixe'],
            ['name' => 'Revenu', 'icon' => '💰', 'type' => 'revenu'],
        ];

        $categories = collect($defaults)->mapWithKeys(function (array $category) {
            $model = Category::create($category + ['is_default' => true, 'user_id' => null]);

            return [$model->name => $model];
        });

        $personal = Budget::create([
            'user_id' => $sarah->id,
            'name' => 'Budget Personnel',
            'type' => 'individuel',
            'periode' => 'mensuel',
            'date_debut' => now()->startOfMonth(),
            'date_fin' => null,
            'plafond_global' => 2000,
            'icon' => '💼',
        ]);

        $family = Budget::create([
            'user_id' => $sarah->id,
            'name' => 'Famille Dupont',
            'type' => 'partage',
            'periode' => 'mensuel',
            'date_debut' => now()->startOfMonth(),
            'date_fin' => null,
            'plafond_global' => 5000,
            'icon' => '👨‍👩‍👧‍👦',
        ]);

        foreach ([[$sarah, 'owner'], [$jean, 'member'], [$marie, 'member']] as [$member, $role]) {
            BudgetMember::create([
                'budget_id' => $family->id,
                'user_id' => $member->id,
                'role' => $role,
            ]);
        }

        foreach ([
            'Alimentation' => 500,
            'Transport' => 300,
            'Logement' => 1500,
            'Loisirs' => 250,
        ] as $name => $limit) {
            BudgetCategoryLimit::create([
                'budget_id' => $family->id,
                'category_id' => $categories[$name]->id,
                'plafond' => $limit,
            ]);
        }

        $rows = [
            [$sarah, $family, 'Alimentation', 'depense', 120.50, 'Courses Hebdo', 5],
            [$sarah, $family, 'Transport', 'depense', 45.00, 'Essence', 4],
            [$jean, $family, 'Alimentation', 'depense', 85.30, 'Marché bio', 3],
            [$sarah, $family, 'Loisirs', 'depense', 65.00, 'Cinéma', 2],
            [$sarah, $personal, 'Revenu', 'revenu', 2500.00, 'Salaire', 1],
            [$jean, $family, 'Transport', 'depense', 40.00, 'Péage autoroute', 0],
            [$sarah, $family, 'Logement', 'depense', 1200.00, 'Loyer', 12],
            [$sarah, $personal, 'Santé', 'depense', 50.00, 'Pharmacie', 6],
            [$sarah, $personal, 'Études', 'depense', 150.00, 'Formation en ligne', 7],
            [$jean, $family, 'Services', 'depense', 89.90, 'Internet maison', 8],
            [$sarah, $family, 'Alimentation', 'depense', 74.20, 'Boulangerie et épicerie', 9],
            [$jean, $family, 'Loisirs', 'depense', 35.00, 'Jeux vidéo', 10],
            [$sarah, $personal, 'Revenu', 'revenu', 350.00, 'Mission freelance', 11],
            [$sarah, $family, 'Transport', 'depense', 22.00, 'Taxi', 13],
            [$jean, $family, 'Santé', 'depense', 32.80, 'Consultation', 14],
            [$sarah, $family, 'Services', 'depense', 28.50, 'Téléphonie', 15],
            [$sarah, $personal, 'Loisirs', 'depense', 49.00, 'Restaurant', 16],
            [$jean, $family, 'Alimentation', 'depense', 98.40, 'Supermarché', 17],
            [$admin, null, 'Revenu', 'revenu', 900.00, 'Audit admin', 18],
            [$marie, $family, 'Études', 'depense', 110.00, 'Livres scolaires', 19],
        ];

        foreach ($rows as [$user, $budget, $category, $type, $amount, $description, $daysAgo]) {
            Transaction::create([
                'user_id' => $user->id,
                'budget_id' => $budget?->id,
                'category_id' => $categories[$category]->id,
                'type' => $type,
                'montant' => $amount,
                'description' => $description,
                'date' => now()->subDays($daysAgo),
            ]);
        }

        foreach ([
            [$sarah, $family, 'added_transaction', 'Sarah a ajouté une dépense "Courses Hebdo"'],
            [$jean, $family, 'added_transaction', 'Jean a ajouté une dépense "Essence"'],
            [$sarah, $family, 'added_member', 'Sarah a invité Jean au budget Famille Dupont'],
        ] as [$user, $budget, $action, $description]) {
            ActivityLog::create([
                'user_id' => $user->id,
                'budget_id' => $budget->id,
                'action' => $action,
                'description' => $description,
            ]);
        }
    }
}
