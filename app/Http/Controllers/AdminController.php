<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $growthLabels = [];
        $growthData = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $growthLabels[] = $date->translatedFormat('M');
            $growthData[] = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        $monthlyExpenseData = [];
        $monthlyRevenueData = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyExpenseData[] = Transaction::where('type', 'depense')
                ->whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('montant');
            $monthlyRevenueData[] = Transaction::where('type', 'revenu')
                ->whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('montant');
        }

        $totalRevenues = Transaction::where('type', 'revenu')->sum('montant');
        $totalExpenses = Transaction::where('type', 'depense')->sum('montant');
        $budgetStatusCounts = Budget::all()
            ->groupBy(fn (Budget $budget) => $budget->getStatus())
            ->map->count();

        $categoryStats = Transaction::where('type', 'depense')
            ->with('category')
            ->get()
            ->groupBy(fn (Transaction $transaction) => $transaction->category?->name ?? 'Sans catégorie')
            ->map(fn ($transactions) => $transactions->sum('montant'))
            ->sortDesc()
            ->take(6);

        return view('admin.index', [
            'users' => User::withCount('transactions')->latest()->paginate(20),
            'deletionRequests' => User::whereNotNull('deletion_requested_at')->latest('deletion_requested_at')->get(),
            'totalUsers' => User::count(),
            'pendingUsers' => User::where('status', 'pending')->count(),
            'activeBudgets' => Budget::count(),
            'sharedBudgets' => Budget::where('type', 'partage')->count(),
            'todayTransactions' => Transaction::whereDate('created_at', today())->count(),
            'totalTransactions' => Transaction::count(),
            'totalRevenues' => $totalRevenues,
            'totalExpenses' => $totalExpenses,
            'systemBalance' => $totalRevenues - $totalExpenses,
            'budgetStatusCounts' => $budgetStatusCounts,
            'categoryStats' => $categoryStats,
            'growthLabels' => $growthLabels,
            'growthData' => $growthData,
            'monthlyExpenseData' => $monthlyExpenseData,
            'monthlyRevenueData' => $monthlyRevenueData,
        ]);
    }

    public function validateUser(User $user): RedirectResponse
    {
        $user->update(['status' => 'active']);

        return redirect()->route('admin.index')
            ->with('success', 'Utilisateur validé avec succès.');
    }

    public function inviteAdmin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'] ?? 'password'),
            'role' => 'admin',
            'status' => 'active',
            'avatar' => 'https://api.dicebear.com/7.x/avataaars/svg?seed='.urlencode($validated['name']),
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Admin invité avec succès. Mot de passe initial : '.($validated['password'] ?? 'password'));
    }

    public function toggleRole(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.index')
                ->with('error', 'Vous ne pouvez pas modifier votre propre role.');
        }

        $user->update([
            'role' => $user->role === 'admin' ? 'user' : 'admin',
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Role utilisateur mis a jour.');
    }

    public function destroy(User $user): RedirectResponse
    {
        
        // the admin cannot delete himself
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        // the admin cannot delete admin
        if ($user->role === 'admin') {
        return redirect()->route('admin.index')
            ->with('error', 'Vous ne pouvez pas supprimer un compte administrateur.');
        }
        $user->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Utilisateur supprime.');
    }
}
