<?php

namespace App\Services;

use App\Models\User;

class StatsService
{
    public function userSummary(User $user): array
    {
        $revenues = $user->transactions()->where('type', 'revenu')->sum('montant');
        $expenses = $user->transactions()->where('type', 'depense')->sum('montant');
        $balance = $revenues - $expenses;

        return [
            'revenues' => $revenues,
            'expenses' => $expenses,
            'balance' => $balance,
            'savings_rate' => $revenues > 0 ? ($balance / $revenues) * 100 : 0,
            'expense_rate' => $revenues > 0 ? ($expenses / $revenues) * 100 : 0,
        ];
    }
}
