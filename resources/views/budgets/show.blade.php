@extends('layouts.app')

@section('title', $budget->name.' - BudgetCollab')

@section('content')
    @php
        $spent = $budget->getTotalSpent();
        $remaining = $budget->getRemainingBudget();
        $percentage = $budget->getPercentageUsed();
        $status = $budget->getStatus();
        $statusClasses = [
            'depasse' => 'bg-red-100 text-red-700',
            'proche_limite' => 'bg-orange-100 text-orange-700',
            'maitrise' => 'bg-green-100 text-green-700',
        ][$status];
    @endphp

    <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('budgets.index') }}" class="text-sm font-medium text-blue-950 hover:underline">Retour aux budgets</a>
            <div class="mt-3 flex items-center gap-3">
                <span class="text-4xl">{{ $budget->icon ?? '💼' }}</span>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $budget->name }}</h1>
                    <p class="text-gray-600">
                        {{ $budget->type === 'partage' ? 'Budget partagé' : 'Budget individuel' }}
                        · {{ ucfirst($budget->periode) }}
                        · depuis {{ $budget->date_debut->format('d/m/Y') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('budgets.export', $budget) }}" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">Exporter CSV</a>
            <a href="{{ route('budgets.edit', $budget) }}" class="rounded-lg bg-blue-950 px-4 py-2 text-sm font-medium text-white hover:bg-blue-900">Modifier</a>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Plafond</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($budget->plafond_global, 2) }} DT</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Dépenses</p>
            <p class="mt-2 text-2xl font-bold text-red-500">{{ number_format($spent, 2) }} DT</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Reste</p>
            <p class="mt-2 text-2xl font-bold {{ $remaining >= 0 ? 'text-green-500' : 'text-red-500' }}">{{ number_format($remaining, 2) }} DT</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-600">État</p>
            <span class="mt-3 inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $statusClasses }}">
                {{ $status === 'depasse' ? 'Dépassé' : ($status === 'proche_limite' ? 'Proche limite' : 'Maîtrisé') }}
            </span>
        </div>
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-2 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">Consommation globale</h2>
            <span class="text-sm font-medium text-gray-600">{{ round($percentage) }}%</span>
        </div>
        <div class="h-3 w-full rounded-full bg-gray-200">
            <div class="h-3 rounded-full {{ $status === 'depasse' ? 'bg-red-500' : ($status === 'proche_limite' ? 'bg-orange-500' : 'bg-green-500') }}" style="width: {{ min($percentage, 100) }}%"></div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Limites par catégorie</h2>
            <div class="space-y-4">
                @forelse($budget->categoryLimits as $limit)
                    @php
                        $limitPercentage = $limit->getPercentageUsed();
                    @endphp
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <p class="font-medium text-gray-900">{{ $limit->category?->icon }} {{ $limit->category?->name }}</p>
                            <p class="text-sm text-gray-600">{{ number_format($limit->getSpent(), 2) }} / {{ number_format($limit->plafond, 2) }} DT</p>
                        </div>
                        <div class="h-2 w-full rounded-full bg-gray-200">
                            <div class="h-2 rounded-full {{ $limitPercentage >= 100 ? 'bg-red-500' : ($limitPercentage >= 80 ? 'bg-orange-500' : 'bg-green-500') }}" style="width: {{ min($limitPercentage, 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Aucune limite par catégorie configurée.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Membres</h2>
            <div class="space-y-3">
                <div class="flex items-center gap-3 rounded-lg bg-gray-50 p-3">
                    <img src="{{ $budget->user?->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=owner' }}" alt="{{ $budget->user?->name }}" class="h-10 w-10 rounded-full">
                    <div>
                        <p class="font-medium text-gray-900">{{ $budget->user?->name }}</p>
                        <p class="text-xs text-gray-500">Propriétaire</p>
                    </div>
                </div>
                @foreach($budget->members->where('id', '!=', $budget->user_id) as $member)
                    <div class="flex items-center gap-3 rounded-lg bg-gray-50 p-3">
                        <img src="{{ $member->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=member' }}" alt="{{ $member->name }}" class="h-10 w-10 rounded-full">
                        <div>
                            <p class="font-medium text-gray-900">{{ $member->name }}</p>
                            <p class="text-xs text-gray-500">{{ $member->pivot->role === 'owner' ? 'Responsable' : 'Membre' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-semibold text-gray-900">Transactions du budget</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Description</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Catégorie</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Auteur</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Commentaire</th>
                        <th class="px-4 py-3 text-right font-semibold text-gray-700">Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($budget->transactions->sortByDesc('date') as $transaction)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-600">{{ $transaction->date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $transaction->description }}</td>
                            <td class="px-4 py-3">{{ $transaction->category?->name ?? 'Sans catégorie' }}</td>
                            <td class="px-4 py-3">{{ $transaction->user?->name ?? 'Utilisateur supprimé' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $transaction->comment ?: '-' }}</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $transaction->type === 'depense' ? 'text-red-500' : 'text-green-500' }}">
                                {{ $transaction->type === 'depense' ? '-' : '+' }}{{ number_format($transaction->montant, 2) }} DT
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucune transaction pour ce budget.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
