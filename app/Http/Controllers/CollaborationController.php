<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Budget;
use App\Models\BudgetMember;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollaborationController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $ownedSharedBudgets = $user->budgets()
            ->where('type', 'partage')
            ->with('members', 'transactions.category', 'transactions.user')
            ->get();

        $memberSharedBudgets = $user->sharedBudgets()
            ->with('members', 'transactions.category', 'transactions.user')
            ->get();

        $sharedBudgets = $ownedSharedBudgets
            ->merge($memberSharedBudgets)
            ->unique('id')
            ->values();

        $activeBudget = $sharedBudgets->first();

        $activityLogs = ActivityLog::whereIn('budget_id', $sharedBudgets->pluck('id'))
            ->with('user', 'budget')
            ->latest()
            ->take(10)
            ->get();

        return view('collaboration.index', [
            'activeBudget' => $activeBudget,
            'sharedBudgets' => $sharedBudgets,
            'activityLogs' => $activityLogs,
        ]);
    }

    public function invite(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'budget_id' => ['required', 'exists:budgets,id'],
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $budget = Budget::findOrFail($validated['budget_id']);
        $this->authorize('update', $budget);

        $invitedUser = User::where('email', $validated['email'])->firstOrFail();

        BudgetMember::updateOrCreate([
            'budget_id' => $budget->id,
            'user_id' => $invitedUser->id,
        ], ['role' => 'member']);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'budget_id' => $budget->id,
            'action' => 'invited_member',
            'description' => auth()->user()->name.' a invité '.$invitedUser->name,
        ]);

        return redirect()->route('collaboration.index')
            ->with('success', 'Membre invité avec succès.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'plafond_global' => ['required', 'numeric', 'min:1'],
            'icon' => ['nullable', 'string', 'max:50'],
        ]);

        $budget = Budget::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'type' => 'partage',
            'periode' => 'mensuel',
            'date_debut' => now()->startOfMonth(),
            'plafond_global' => $validated['plafond_global'],
            'icon' => $validated['icon'] ?? '👥',
        ]);

        BudgetMember::create([
            'budget_id' => $budget->id,
            'user_id' => auth()->id(),
            'role' => 'owner',
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'budget_id' => $budget->id,
            'action' => 'created_budget',
            'description' => auth()->user()->name.' a créé le groupe '.$budget->name,
        ]);

        return redirect()->route('collaboration.index')
            ->with('success', 'Nouveau groupe créé avec succès.');
    }
}
