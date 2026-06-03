<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\View\View;

class SharedBudgetController extends Controller
{
    public function show(Budget $budget): View
    {
        $this->authorize('view', $budget);

        abort_unless($budget->type === 'partage', 404);

        return view('shared-budget.show', [
            'budget' => $budget->load('user', 'members', 'transactions.category', 'transactions.user'),
        ]);
    }
}
