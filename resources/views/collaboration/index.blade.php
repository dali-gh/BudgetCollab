@extends('layouts.app')

@section('title', 'Collaboration - BudgetCollab')

@section('content')
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">{{ session('success') }}</div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">{{ $errors->first() }}</div>
    @endif

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Collaboration</h1>
            <p class="text-gray-600 mt-1">Gérez vos budgets en groupe</p>
        </div>
        <button type="button" onclick="openModal('inviteModal')" class="bg-blue-950 text-white px-4 py-2 rounded-lg hover:bg-blue-900 font-semibold flex items-center gap-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
            Inviter un membre
        </button>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            @if($activeBudget)
                @php
                    $spent = $activeBudget->getTotalSpent();
                    $percentage = $activeBudget->getPercentageUsed();
                    $remaining = $activeBudget->plafond_global - $spent;
                    $revenues = $activeBudget->transactions->where('type', 'revenu')->sum('montant');
                @endphp
                <div class="flex items-start gap-4 mb-6">
                    <div class="text-4xl">{{ $activeBudget->icon ?? '👥' }}</div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $activeBudget->name }}</h2>
                        <p class="text-gray-600">Budget commun de la maison</p>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">MEMBRES</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($activeBudget->members as $member)
                            <img src="{{ $member->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ $member->name }}" class="w-10 h-10 rounded-full" title="{{ $member->name }}">
                        @endforeach
                        <button type="button" onclick="openModal('inviteModal')" class="w-10 h-10 rounded-full border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400 hover:border-gray-400">+</button>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div>
                        <p class="text-gray-600 text-sm">SOLDE COMMUN</p>
                        <p class="text-2xl font-bold text-green-500">{{ number_format($revenues - $spent, 2) }} DT</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">DÉPENSES (MOIS)</p>
                        <p class="text-2xl font-bold text-red-500">{{ number_format($spent, 2) }} DT</p>
                    </div>
                    <div>
                        <p class="text-gray-600 text-sm">OBJECTIF ÉPARGNE</p>
                        <p class="text-2xl font-bold text-blue-950">{{ number_format(max($remaining, 0), 2) }} DT</p>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-medium text-gray-700 mb-2">Budget mensuel</p>
                    <div class="w-full bg-gray-200 rounded-full h-2 mb-1">
                        <div class="bg-orange-500 h-2 rounded-full" style="width: {{ min($percentage, 100) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-600">{{ round($percentage) }}% utilisé • Encore {{ number_format(max($remaining, 0), 2) }} DT disponibles...</p>
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-gray-500 mb-4">Aucun groupe partagé pour le moment.</p>
                    <button type="button" onclick="openModal('groupModal')" class="px-4 py-2 bg-blue-950 text-white rounded-lg">Créer un groupe</button>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Historique des actions</h3>
            <div class="space-y-4">
                @forelse($activityLogs as $log)
                    <div class="flex gap-3">
                        <img src="{{ $log->user?->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ $log->user?->name }}" class="w-8 h-8 rounded-full flex-shrink-0">
                        <div class="text-sm">
                            <p class="text-gray-700">{{ $log->description }}</p>
                            <p class="text-xs text-gray-500">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Aucune action récente.</p>
                @endforelse
            </div>
            <a href="#" class="text-blue-950 hover:underline text-sm font-medium mt-4 block">Voir tout l'historique</a>
        </div>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mt-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Transactions récentes du groupe</h3>
        <table class="w-full text-sm">
            <thead class="border-b border-gray-200">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">DATE</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">DÉSIGNATION</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">CATÉGORIE</th>
                    <th class="text-right py-3 px-4 font-semibold text-gray-700">MONTANT</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">AJOUTÉ PAR</th>
                    <th class="text-center py-3 px-4 font-semibold text-gray-700">STATUT</th>
                </tr>
            </thead>
            <tbody>
                @forelse(($activeBudget?->transactions ?? collect())->sortByDesc('date')->take(5) as $transaction)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $transaction->date->format('d M') }}</td>
                        <td class="py-3 px-4">
                            <p class="font-medium">{{ $transaction->description }}</p>
                            <p class="text-xs text-gray-500">{{ $transaction->budget?->name ?? 'Budget groupe' }}</p>
                            @if($transaction->comment)
                                <p class="mt-1 text-xs text-blue-700">{{ $transaction->comment }}</p>
                            @endif
                        </td>
                        <td class="py-3 px-4"><span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs font-semibold rounded">{{ $transaction->category?->name }}</span></td>
                        <td class="py-3 px-4 text-right font-semibold {{ $transaction->type === 'depense' ? 'text-red-500' : 'text-green-500' }}">
                            {{ $transaction->type === 'depense' ? '-' : '+' }}{{ number_format($transaction->montant, 2) }} DT
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-2">
                                <img src="{{ $transaction->user?->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ $transaction->user?->name }}" class="w-6 h-6 rounded-full">
                                <span>{{ $transaction->user?->name }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-center"><span class="text-green-500">✓</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-6 text-center text-gray-500">Aucune transaction de groupe.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Autres groupes</h3>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($sharedBudgets as $group)
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <p class="text-2xl mb-2">{{ $group->icon ?? '👥' }}</p>
                    <h4 class="text-lg font-semibold text-gray-900">{{ $group->name }}</h4>
                    <p class="text-sm text-gray-600">{{ $group->members->count() }} membres • Objectif: {{ number_format($group->plafond_global, 2) }} DT</p>
                    <div class="w-full bg-gray-200 rounded-full h-2 mt-4">
                        <div class="bg-blue-950 h-2 rounded-full" style="width: {{ min($group->getPercentageUsed(), 100) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-600 mt-2">{{ round($group->getPercentageUsed()) }}% complété</p>
                </div>
            @endforeach

            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex items-center justify-center text-center">
                <button type="button" onclick="openModal('groupModal')" class="text-gray-500 hover:text-gray-700">
                    <p class="text-2xl mb-2">+</p>
                    <p class="font-semibold">Nouveau groupe</p>
                </button>
            </div>
        </div>
    </div>

    <div id="inviteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 px-4">
        <div class="w-full max-w-md bg-white rounded-xl shadow-xl">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">Inviter un membre</h3>
                <button onclick="closeModal('inviteModal')" class="text-gray-500">✕</button>
            </div>
            <form method="POST" action="{{ route('collaboration.invite') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-2">Budget partagé</label>
                    <select name="budget_id" required class="w-full px-4 py-2 border rounded-lg">
                        @foreach($sharedBudgets as $budget)
                            <option value="{{ $budget->id }}">{{ $budget->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Email du membre</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 border rounded-lg" placeholder="jean@example.com">
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('inviteModal')" class="px-4 py-2 border rounded-lg">Annuler</button>
                    <button class="px-4 py-2 bg-blue-950 text-white rounded-lg">Inviter</button>
                </div>
            </form>
        </div>
    </div>

    <div id="groupModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 px-4">
        <div class="w-full max-w-md bg-white rounded-xl shadow-xl">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">Nouveau groupe</h3>
                <button onclick="closeModal('groupModal')" class="text-gray-500">✕</button>
            </div>
            <form method="POST" action="{{ route('collaboration.store') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-2">Nom du groupe</label>
                    <input name="name" required class="w-full px-4 py-2 border rounded-lg" placeholder="Famille, Colocation...">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Objectif / plafond</label>
                    <input type="number" step="0.01" min="1" name="plafond_global" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Icône</label>
                    <input name="icon" maxlength="50" class="w-full px-4 py-2 border rounded-lg" placeholder="👥">
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeModal('groupModal')" class="px-4 py-2 border rounded-lg">Annuler</button>
                    <button class="px-4 py-2 bg-blue-950 text-white rounded-lg">Créer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        }
    </script>
@endsection
