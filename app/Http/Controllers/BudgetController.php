<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBudgetRequest;
use App\Http\Requests\UpdateBudgetRequest;
use App\Models\Budget;
use App\Models\BudgetCategoryLimit;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BudgetController extends Controller
{
    public function index(): View
    {
        $budgets = Budget::where('user_id', Auth::id())
            ->orWhereHas('members', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with('members', 'categoryLimits.category')
            ->get();

        return view('budgets.index', [
            'budgets' => $budgets,
            'activeBudget' => $budgets->first(),
            'categories' => Category::where('is_default', true)
                ->orWhere('user_id', Auth::id())
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('budgets.create');
    }

    public function store(StoreBudgetRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();

        $budget = Budget::create($validated);

        if ($budget->type === 'partage') {
            $budget->members()->attach(Auth::id(), ['role' => 'owner']);
        }

        return redirect()->route('budgets.index')
            ->with('success', 'Budget créé avec succès.');
    }

    public function show(Budget $budget): View
    {
        $this->authorize('view', $budget);

        return view('budgets.show', [
            'budget' => $budget->load('user', 'categoryLimits.category', 'members', 'transactions.category', 'transactions.user'),
        ]);
    }

    public function edit(Budget $budget): View
    {
        $this->authorize('update', $budget);

        return view('budgets.edit', compact('budget'));
    }

    public function update(UpdateBudgetRequest $request, Budget $budget): RedirectResponse
    {
        $this->authorize('update', $budget);

        $budget->update($request->validated());

        return redirect()->route('budgets.index')
            ->with('success', 'Budget mis à jour.');
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        $this->authorize('delete', $budget);

        $budget->delete();

        return redirect()->route('budgets.index')
            ->with('success', 'Budget supprimé.');
    }

    public function updateLimits(Request $request, Budget $budget): RedirectResponse
    {
        $this->authorize('update', $budget);

        $validated = $request->validate([
            'limits' => ['required', 'array'],
            'limits.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach ($validated['limits'] as $categoryId => $plafond) {
            if ($plafond === null || $plafond === '') {
                BudgetCategoryLimit::where('budget_id', $budget->id)
                    ->where('category_id', $categoryId)
                    ->delete();

                continue;
            }

            BudgetCategoryLimit::updateOrCreate(
                ['budget_id' => $budget->id, 'category_id' => $categoryId],
                ['plafond' => $plafond]
            );
        }

        return redirect()->route('budgets.index')
            ->with('success', 'Limites mises à jour.');
    }

    public function exportReport(Budget $budget): StreamedResponse
    {
        $this->authorize('view', $budget);

        $budget->load('transactions.category', 'transactions.user');

        return response()->streamDownload(function () use ($budget) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Budget', $budget->name]);
            fputcsv($handle, ['Plafond global', $budget->plafond_global]);
            fputcsv($handle, []);
            fputcsv($handle, ['Date', 'Description', 'Catégorie', 'Type', 'Montant', 'Auteur']);

            foreach ($budget->transactions as $transaction) {
                fputcsv($handle, [
                    $transaction->date->format('Y-m-d'),
                    $transaction->description,
                    $transaction->category?->name,
                    $transaction->type,
                    $transaction->montant,
                    $transaction->user?->name,
                ]);
            }

            fclose($handle);
        }, 'rapport-budget-'.$budget->id.'.csv', ['Content-Type' => 'text/csv']);
    }
}
