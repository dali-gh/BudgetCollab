<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class TransactionController extends Controller
{
    /**
     * Display a listing of transactions.
     */
    public function index(Request $request): View
    {
        $query = Transaction::where('user_id', Auth::id())
            ->with('category', 'user');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $transactions = $query->latest('date')->paginate(10);
        $categories = Category::where('is_default', true)
            ->orWhere('user_id', Auth::id())
            ->get();
        $budgets = Auth::user()->budgets()
            ->orWhereHas('members', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->get();

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => $categories,
            'budgets' => $budgets,
        ]);
    }

    public function exportPdf(): Response
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->with('category', 'budget')
            ->latest('date')
            ->get();

        $lines = [
            'BudgetCollab - Export des transactions',
            'Utilisateur : '.Auth::user()->name,
            'Date export : '.now()->format('d/m/Y H:i'),
            '',
        ];

        foreach ($transactions as $transaction) {
            $sign = $transaction->type === 'revenu' ? '+' : '-';
            $lines[] = $transaction->date->format('d/m/Y').' | '.
                Str::limit($transaction->description, 38, '').' | '.
                ($transaction->category?->name ?? 'Sans categorie').' | '.
                $sign.number_format((float) $transaction->montant, 2).' DT';

            if ($transaction->comment) {
                $lines[] = 'Commentaire : '.Str::limit($transaction->comment, 80, '');
            }
        }

        $pdf = $this->makeSimplePdf($lines);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="transactions.pdf"',
        ]);
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create(): View
    {
        $categories = Category::where('is_default', true)
            ->orWhere('user_id', Auth::id())
            ->get();

        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        $budgets = $user->budgets()
            ->orWhereHas('members', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->get();

        return view('transactions.create', [
            'categories' => $categories,
            'budgets' => $budgets,
        ]);
    }

    /**
     * Store a newly created transaction.
     */
    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();

        $transaction = Transaction::create($validated);

        if ($transaction->budget_id) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'budget_id' => $transaction->budget_id,
                'action' => 'added_transaction',
                'description' => Auth::user()->name.' a ajouté la transaction "'.$transaction->description.'"',
            ]);
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction ajoutée avec succès');
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction): View
    {
        $this->authorize('view', $transaction);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing a transaction.
     */
    public function edit(Transaction $transaction)
    {
        $this->authorize('update', $transaction);

        $categories = Category::where('is_default', true)
            ->orWhere('user_id', Auth::id())
            ->get();

        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        $budgets = $user->budgets()
            ->orWhereHas('members', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->get();

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => $categories,
            'budgets' => $budgets,
        ]);
    }

    /**
     * Update the specified transaction.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('update', $transaction);

        $transaction->update($request->validated());

        if ($transaction->budget_id) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'budget_id' => $transaction->budget_id,
                'action' => 'updated_transaction',
                'description' => Auth::user()->name.' a modifié la transaction "'.$transaction->description.'"',
            ]);
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction mise à jour');
    }

    /**
     * Remove the specified transaction.
     */
    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->authorize('delete', $transaction);

        $budgetId = $transaction->budget_id;
        $description = $transaction->description;

        $transaction->delete();

        if ($budgetId) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'budget_id' => $budgetId,
                'action' => 'deleted_transaction',
                'description' => Auth::user()->name.' a supprimé la transaction "'.$description.'"',
            ]);
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction supprimée');
    }

    /**
     * Generate a small valid PDF without adding an external dependency.
     *
     * @param  array<int, string>  $lines
     */
    private function makeSimplePdf(array $lines): string
    {
        $content = "BT\n/F1 12 Tf\n50 790 Td\n14 TL\n";

        foreach ($lines as $line) {
            $safeLine = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $line) ?: $line);
            $content .= '('.$safeLine.") Tj\nT*\n";
        }

        $content .= 'ET';

        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n",
            "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
            "5 0 obj\n<< /Length ".strlen($content)." >>\nstream\n".$content."\nendstream\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object;
        }

        $xrefPosition = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n".$xrefPosition."\n%%EOF";

        return $pdf;
    }
}
