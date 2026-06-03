<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\User;

class InviteService
{
    public function addMember(Budget $budget, User $user, string $role = 'member'): void
    {
        $budget->members()->syncWithoutDetaching([
            $user->id => ['role' => $role],
        ]);
    }
}
