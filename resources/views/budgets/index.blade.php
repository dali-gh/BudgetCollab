@extends('layouts.app')

@section('title', 'Budgets - BudgetCollab')

@section('content')
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">{{ session('success') }}</div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestion des Budgets</h1>
            <p class="text-gray-600 mt-1">Créez et gérez vos budgets facilement</p>
        </div>
        <button type="button" onclick="openModal('createBudgetModal')" class="bg-blue-950 text-white px-4 py-2 rounded-lg hover:bg-blue-900 font-semibold flex items-center gap-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
            Créer un budget
        </button>
    </div>

    <div class="grid md:grid-cols-3 gap-6 mb-8">
        @forelse($budgets as $budget)
            @php
                $percentage = $budget->getPercentageUsed();
                $status = $budget->getStatus();
                $color = $status === 'depasse' ? 'bg-red-500' : ($status === 'proche_limite' ? 'bg-orange-500' : 'bg-green-500');
            @endphp
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 hover:shadow-md transition">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <div class="text-3xl mb-2">{{ $budget->icon ?? '💼' }}</div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ $budget->name }}</h3>
                    </div>
                    <span class="px-2 py-1 {{ $budget->type === 'partage' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }} text-xs font-semibold rounded">
                        {{ $budget->type === 'partage' ? 'PARTAGÉ' : 'INDIVIDUEL' }}
                    </span>
                </div>

                @if($budget->type === 'partage')
                    <div class="flex -space-x-2 mb-4">
                        @foreach($budget->members->take(3) as $member)
                            <img src="{{ $member->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ $member->name }}" class="w-8 h-8 rounded-full border-2 border-white" title="{{ $member->name }}">
                        @endforeach
                        @if($budget->members->count() > 3)
                            <div class="w-8 h-8 rounded-full border-2 border-white bg-gray-300 flex items-center justify-center text-xs font-bold">+{{ $budget->members->count() - 3 }}</div>
                        @endif
                    </div>
                @endif

                <div class="mb-4">
                    <p class="text-3xl font-bold text-gray-900">
                        {{ number_format($budget->getTotalSpent(), 2) }} DT
                        <span class="text-lg text-gray-600 font-normal">sur {{ number_format($budget->plafond_global, 2) }} DT</span>
                    </p>
                </div>

                <div class="w-full bg-gray-200 rounded-full h-3 mb-2">
                    <div class="{{ $color }} h-3 rounded-full" style="width: {{ min($percentage, 100) }}%"></div>
                </div>

                <p class="text-sm font-semibold mb-4">
                    @if($status === 'depasse')
                        <span class="text-red-600">⊘ Dépassé de {{ number_format($budget->getTotalSpent() - $budget->plafond_global, 2) }} DT</span>
                    @elseif($status === 'proche_limite')
                        <span class="text-orange-600">⚠ Proche limite</span>
                    @else
                        <span class="text-green-600">✓ Maîtrisé</span>
                    @endif
                </p>

                <p class="text-sm text-gray-600">{{ round($percentage) }}% utilisé</p>

                <div class="mt-5 flex gap-2">
                    <a href="{{ route('budgets.show', $budget) }}" class="flex-1 rounded-lg bg-blue-950 px-3 py-2 text-center text-sm font-medium text-white hover:bg-blue-900">Détails</a>
                    <a href="{{ route('budgets.edit', $budget) }}" class="rounded-lg bg-gray-100 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200">Modifier</a>
                    <form method="POST" action="{{ route('budgets.destroy', $budget) }}" onsubmit="return confirm('Supprimer ce budget ?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg bg-red-50 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-100">Supprimer</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-3 bg-white rounded-xl p-8 text-center text-gray-500 border border-gray-200">
                Aucun budget. Cliquez sur "Créer un budget" pour commencer.
            </div>
        @endforelse
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Analyse par sous-catégories</h3>
                <p class="text-sm text-gray-600">Plafonds détaillés pour {{ $activeBudget?->name ?? 'votre budget' }}</p>
            </div>
            <div class="flex gap-2">
                @if($activeBudget)
                    <a href="{{ route('budgets.export', $activeBudget) }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium">Exporter Rapport</a>
                    <button type="button" onclick="openModal('limitsModal')" class="px-4 py-2 bg-blue-950 text-white rounded-lg hover:bg-blue-900 text-sm font-medium">Modifier les limites</button>
                @else
                    <button type="button" disabled class="px-4 py-2 bg-gray-100 text-gray-400 rounded-lg text-sm font-medium">Exporter Rapport</button>
                    <button type="button" disabled class="px-4 py-2 bg-gray-300 text-white rounded-lg text-sm font-medium">Modifier les limites</button>
                @endif
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @forelse($activeBudget?->categoryLimits ?? [] as $limit)
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <p class="font-medium text-gray-900">{{ $limit->category->icon }} {{ $limit->category->name }}</p>
                        <p class="text-sm text-gray-600">{{ number_format($limit->getSpent(), 2) }} / {{ number_format($limit->plafond, 2) }} DT</p>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php
                            $catPercentage = min($limit->getPercentageUsed(), 100);
                            $catColor = $limit->getPercentageUsed() >= 100 ? 'bg-red-500' : ($limit->getPercentageUsed() >= 80 ? 'bg-orange-500' : 'bg-green-500');
                        @endphp
                        <div class="{{ $catColor }} h-2 rounded-full" style="width: {{ $catPercentage }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-2">Aucune limite de catégorie configurée</p>
            @endforelse
        </div>
    </div>

    <div id="createBudgetModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 px-4">
        <div class="w-full max-w-xl bg-white rounded-xl shadow-xl">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold">Créer un budget</h3>
                <button onclick="closeModal('createBudgetModal')" class="text-gray-500 hover:text-gray-800">✕</button>
            </div>
            <form method="POST" action="{{ route('budgets.store') }}" class="p-6 grid md:grid-cols-2 gap-4">
                @csrf
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nom</label>
                    <input name="name" required class="w-full px-4 py-2 border rounded-lg" placeholder="Budget Alimentation">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                    <select name="type" required class="w-full px-4 py-2 border rounded-lg">
                        <option value="individuel">Individuel</option>
                        <option value="partage">Partagé</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Période</label>
                    <select name="periode" required class="w-full px-4 py-2 border rounded-lg">
                        <option value="mensuel">Mensuel</option>
                        <option value="hebdomadaire">Hebdomadaire</option>
                        <option value="personnalise">Personnalisé</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date début</label>
                    <input type="date" name="date_debut" value="{{ now()->toDateString() }}" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date fin</label>
                    <input type="date" name="date_fin" class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Plafond global</label>
                    <input type="number" step="0.01" min="0" name="plafond_global" required class="w-full px-4 py-2 border rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Icône</label>
                    <input name="icon" maxlength="50" class="w-full px-4 py-2 border rounded-lg" placeholder="💼">
                </div>
                <div class="md:col-span-2 flex justify-end gap-3">
                    <button type="button" onclick="closeModal('createBudgetModal')" class="px-4 py-2 border rounded-lg">Annuler</button>
                    <button class="px-4 py-2 bg-blue-950 text-white rounded-lg">Créer</button>
                </div>
            </form>
        </div>
    </div>

    @if($activeBudget)
        <div id="limitsModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 px-4">
            <div class="w-full max-w-xl bg-white rounded-xl shadow-xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold">Modifier les limites</h3>
                    <button onclick="closeModal('limitsModal')" class="text-gray-500 hover:text-gray-800">✕</button>
                </div>
                <form method="POST" action="{{ route('budgets.limits.update', $activeBudget) }}" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')
                    @foreach($categories as $category)
                        @php $current = $activeBudget->categoryLimits->firstWhere('category_id', $category->id); @endphp
                        <div class="flex items-center gap-4">
                            <label class="flex-1 text-sm font-medium text-gray-700">{{ $category->icon }} {{ $category->name }}</label>
                            <input type="number" step="0.01" min="0" name="limits[{{ $category->id }}]" value="{{ $current?->plafond }}" class="w-40 px-4 py-2 border rounded-lg" placeholder="0.00">
                        </div>
                    @endforeach
                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" onclick="closeModal('limitsModal')" class="px-4 py-2 border rounded-lg">Annuler</button>
                        <button class="px-4 py-2 bg-blue-950 text-white rounded-lg">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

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
