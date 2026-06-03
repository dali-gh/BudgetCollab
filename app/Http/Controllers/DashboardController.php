<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(): View
    {
        $user = auth()->user();

        // Get active budget (first personal or first shared)
        $activeBudget = $user->budgets()
            ->with('user', 'members')
            ->first();

        if (! $activeBudget) {
            $activeBudget = $user->sharedBudgets()
                ->with('user', 'members')
                ->first();
        }

        // Calculate balance
        $totalBalance = $user->getTotalBalance();

        // Calculate revenues and expenses
        $totalRevenues = $user->transactions()
            ->where('type', 'revenu')
            ->sum('montant');

        $totalExpenses = $user->transactions()
            ->where('type', 'depense')
            ->sum('montant');

        // Get recent transactions
        $recentTransactions = $user->transactions()
            ->with('category')
            ->latest('date')
            ->take(5)
            ->get();

        $budgetPercentage = $activeBudget ? $activeBudget->getPercentageUsed() : 0;
        $monthlySavings = $totalRevenues - $totalExpenses;
        $expenseRate = $totalRevenues > 0 ? ($totalExpenses / $totalRevenues) * 100 : 0;
        $savingsRate = $totalRevenues > 0 ? ($monthlySavings / $totalRevenues) * 100 : 0;
        $currentMonthExpenses = $user->transactions()
            ->where('type', 'depense')
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('montant');
        $previousMonthDate = now()->subMonth();
        $previousMonthExpenses = $user->transactions()
            ->where('type', 'depense')
            ->whereMonth('date', $previousMonthDate->month)
            ->whereYear('date', $previousMonthDate->year)
            ->sum('montant');
        $monthlyExpenseEvolution = $previousMonthExpenses > 0
            ? (($currentMonthExpenses - $previousMonthExpenses) / $previousMonthExpenses) * 100
            : ($currentMonthExpenses > 0 ? 100 : 0);

        // Get team members from active budget
        $teamMembers = collect();
        if ($activeBudget) {
            $teamMembers = collect([$activeBudget->user])
                ->merge($activeBudget->members)
                ->filter()
                ->unique('id')
                ->values();
        }

        // Check for budget exceeded
        $exceededBudget = null;
        $budgetExceeded = false;
        if ($activeBudget && $activeBudget->getPercentageUsed() > 100) {
            $budgetExceeded = true;
            $exceededBudget = $activeBudget;
        }

        // Monthly data for chart
        $moisLabels = [];
        $depensesMensuelles = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $moisLabels[] = $date->format('M');
            $depensesMensuelles[] = $user->transactions()
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->where('type', 'depense')
                ->sum('montant');
        }

        // Categories data for donut chart
        $expensesByCategory = $user->transactions()
            ->where('type', 'depense')
            ->with('category')
            ->get()
            ->groupBy(fn ($transaction) => $transaction->category?->name ?? 'Sans catégorie');

        $categoriesLabels = $expensesByCategory->keys()->values()->toArray();
        $categoriesData = $expensesByCategory
            ->map(fn ($transactions) => $transactions->sum('montant'))
            ->values()
            ->toArray();
        $categoryPercentages = $expensesByCategory
            ->map(fn ($transactions, $category) => [
                'name' => $category,
                'amount' => $transactions->sum('montant'),
                'percentage' => $totalExpenses > 0 ? ($transactions->sum('montant') / $totalExpenses) * 100 : 0,
            ])
            ->sortByDesc('amount')
            ->values();

        return view('dashboard', [
            'totalBalance' => $totalBalance,
            'totalRevenues' => $totalRevenues,
            'totalExpenses' => $totalExpenses,
            'recentTransactions' => $recentTransactions,
            'teamMembers' => $teamMembers,
            'budgetExceeded' => $budgetExceeded,
            'exceededBudget' => $exceededBudget,
            'activeBudget' => $activeBudget,
            'budgetPercentage' => $budgetPercentage,
            'monthlySavings' => $monthlySavings,
            'expenseRate' => $expenseRate,
            'savingsRate' => $savingsRate,
            'currentMonthExpenses' => $currentMonthExpenses,
            'previousMonthExpenses' => $previousMonthExpenses,
            'monthlyExpenseEvolution' => $monthlyExpenseEvolution,
            'categoryPercentages' => $categoryPercentages,
            'moisLabels' => $moisLabels,
            'depensesMensuelles' => $depensesMensuelles,
            'categoriesLabels' => $categoriesLabels,
            'categoriesData' => $categoriesData,
        ]);
    }
}
