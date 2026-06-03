<?php

namespace App\Services;

use App\Models\Budget;

class BudgetAlertService
{
    public function status(Budget $budget): array
    {
        $percentage = $budget->getPercentageUsed();

        return [
            'percentage' => $percentage,
            'status' => $budget->getStatus(),
            'message' => match (true) {
                $percentage >= 100 => 'Budget dépassé',
                $percentage >= 80 => 'Budget proche de la limite',
                default => 'Budget maîtrisé',
            },
        ];
    }
}
