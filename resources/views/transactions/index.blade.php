@extends('layouts.app')

@section('title', 'Transactions - BudgetCollab')

@section('content')
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">{{ session('success') }}</div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">{{ $errors->first() }}</div>
    @endif

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Historique des Transactions</h1>
        <p class="text-gray-600 mt-1">Gérez et consultez toutes vos transactions</p>
    </div>

    <!-- Add Button -->
    <div class="flex flex-col sm:flex-row justify-end gap-3 mb-6">
        <a href="{{ route('transactions.export.pdf') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 font-semibold text-center">
            Export PDF
        </a>
        <button type="button" onclick="openTransactionModal('transactionModal')" class="bg-blue-950 text-white px-4 py-2 rounded-lg hover:bg-blue-900 font-semibold flex items-center gap-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
            Ajouter une transaction
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mb-6">
        <form method="GET" action="{{ route('transactions.index') }}" class="grid gap-4 md:grid-cols-4 md:items-end">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                    <option value="">Tous les types</option>
                    <option value="revenu">Revenu</option>
                    <option value="depense">Dépense</option>
                </select>
            </div>

            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                    <option value="">Toutes catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-2">Période</label>
                <select name="period" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                    <option value="">Ce mois-ci</option>
                    <option value="week">Cette semaine</option>
                    <option value="year">Cette année</option>
                </select>
            </div>

            <button type="submit" class="bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-900 font-medium flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1H3zm0 3h14V4H3v2zm0 3h14v8H3v-8zm0 9h14v-1H3v1z" clip-rule="evenodd"></path></svg>
                Filtrer
            </button>

            <a href="{{ route('transactions.index') }}" class="border border-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-50 font-medium">
                Réinitialiser
            </a>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto mb-6">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left py-3 px-6 font-semibold text-gray-700 text-sm">DATE</th>
                    <th class="text-left py-3 px-6 font-semibold text-gray-700 text-sm">DESCRIPTION</th>
                    <th class="text-left py-3 px-6 font-semibold text-gray-700 text-sm">CATÉGORIE</th>
                    <th class="text-left py-3 px-6 font-semibold text-gray-700 text-sm">TYPE</th>
                    <th class="text-right py-3 px-6 font-semibold text-gray-700 text-sm">MONTANT</th>
                    <th class="text-left py-3 px-6 font-semibold text-gray-700 text-sm">AUTEUR</th>
                    <th class="text-center py-3 px-6 font-semibold text-gray-700 text-sm">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-6 text-sm text-gray-600">{{ $transaction->date->format('d M Y') }}</td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-900">
                            {{ $transaction->description }}
                            @if($transaction->comment)
                                <p class="mt-1 text-xs text-gray-500">{{ $transaction->comment }}</p>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-sm">
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-orange-100 text-orange-800">
                                {{ $transaction->category->name }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-sm">
                            @if($transaction->type === 'revenu')
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800">↗ Revenu</span>
                            @else
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-800">↘ Dépense</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-right text-sm font-semibold">
                            @if($transaction->type === 'revenu')
                                <span class="text-green-500">+{{ number_format($transaction->montant, 2) }} €</span>
                            @else
                                <span class="text-red-500">-{{ number_format($transaction->montant, 2) }} €</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-sm">
                            <div class="flex items-center gap-2">
                                <img src="{{ $transaction->user->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" 
                                     alt="{{ $transaction->user->name }}" 
                                     class="w-6 h-6 rounded-full">
                                <span class="text-xs text-gray-600">{{ $transaction->user->name }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-6 text-center text-sm">
                            <div class="flex justify-center gap-2">
                                <button type="button" onclick="openTransactionModal('editTransactionModal{{ $transaction->id }}')" class="text-gray-400 hover:text-gray-600" title="Modifier">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path></svg>
                                </button>
                                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-600" onclick="return confirm('Êtes-vous sûr ?')">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-500">
                            Aucune transaction trouvée
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
            <p class="text-sm text-gray-600">Affichage de 1-{{ min($transactions->count(), 10) }} sur {{ $transactions->total() }} transactions</p>
            <div>
                {{ $transactions->links() }}
            </div>
        </div>
    </div>

    <!-- Floating Add Button -->
    <button type="button" onclick="openTransactionModal('transactionModal')" class="fixed bottom-8 right-8 w-14 h-14 bg-green-500 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 z-40">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
    </button>

    <div id="transactionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 px-4">
        <div class="w-full max-w-2xl bg-white rounded-xl shadow-xl">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Ajouter une transaction</h3>
                <button type="button" onclick="closeTransactionModal('transactionModal')" class="text-gray-400 hover:text-gray-700">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('transactions.store') }}" class="p-6 grid md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select name="type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                        <option value="depense">Dépense</option>
                        <option value="revenu">Revenu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Montant</label>
                    <input type="number" step="0.01" min="0.01" name="montant" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <input type="text" name="description" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire collaboratif (optionnel)</label>
                    <textarea name="comment" rows="3" maxlength="1000" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950" placeholder="Note utile pour les autres membres du budget partagé"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                    <input type="date" name="date" value="{{ now()->toDateString() }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                    <select name="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->icon }} {{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Budget (optionnel)</label>
                    <select name="budget_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                        <option value="">Aucun budget</option>
                        @foreach($budgets as $budget)
                            <option value="{{ $budget->id }}">{{ $budget->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeTransactionModal('transactionModal')" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">Annuler</button>
                    <button type="submit" class="px-4 py-2 bg-blue-950 text-white rounded-lg hover:bg-blue-900">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    @foreach($transactions as $transaction)
        <div id="editTransactionModal{{ $transaction->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 px-4">
            <div class="w-full max-w-2xl bg-white rounded-xl shadow-xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Modifier la transaction</h3>
                    <button type="button" onclick="closeTransactionModal('editTransactionModal{{ $transaction->id }}')" class="text-gray-400 hover:text-gray-700">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="p-6 grid md:grid-cols-2 gap-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                        <select name="type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                            <option value="depense" @selected($transaction->type === 'depense')>Dépense</option>
                            <option value="revenu" @selected($transaction->type === 'revenu')>Revenu</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Montant</label>
                        <input type="number" step="0.01" min="0.01" name="montant" value="{{ $transaction->montant }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <input type="text" name="description" value="{{ $transaction->description }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire collaboratif (optionnel)</label>
                        <textarea name="comment" rows="3" maxlength="1000" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">{{ $transaction->comment }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date</label>
                        <input type="date" name="date" value="{{ $transaction->date->toDateString() }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                        <select name="category_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected($transaction->category_id === $category->id)>{{ $category->icon }} {{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Budget (optionnel)</label>
                        <select name="budget_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                            <option value="">Aucun budget</option>
                            @foreach($budgets as $budget)
                                <option value="{{ $budget->id }}" @selected($transaction->budget_id === $budget->id)>{{ $budget->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2 flex justify-end gap-3 pt-2">
                        <button type="button" onclick="closeTransactionModal('editTransactionModal{{ $transaction->id }}')" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">Annuler</button>
                        <button type="submit" class="px-4 py-2 bg-blue-950 text-white rounded-lg hover:bg-blue-900">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <script>
        function openTransactionModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
        }

        function closeTransactionModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        }
    </script>
@endsection
