@extends('layouts.app')

@section('title', 'Tableau de bord - BudgetCollab')

@section('content')
    <!-- Alerts -->
    @if($budgetExceeded)
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
            <span class="text-red-700"><strong>⚠ Budget {{ $exceededBudget->name }} dépassé !</strong></span>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <!-- Total Balance -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-gray-600 font-medium">SOLDE TOTAL</h3>
                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"></path></svg>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($totalBalance, 2) }} DT</p>
            <p class="{{ $monthlySavings >= 0 ? 'text-green-500' : 'text-red-500' }} text-sm mt-2 flex items-center gap-1">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h.01a1 1 0 110 2H12zm-3.646 6.954a1 1 0 01.707-.707 1 1 0 011.414 0l4-4a1 1 0 010-1.414l-1.414-1.414a1 1 0 11 1.414-1.414l4 4a3 3 0 010 4.242l-4 4a1 1 0 01-1.414-1.414l.707-.707-4-4z" clip-rule="evenodd"></path></svg>
                Épargne : {{ number_format($monthlySavings, 2) }} DT
            </p>
        </div>

        <!-- Revenues -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <h3 class="text-gray-600 font-medium mb-2">REVENUS</h3>
            <p class="text-3xl font-bold text-green-500">{{ number_format($totalRevenues, 2) }} DT</p>
            <div class="mt-4 w-full bg-gray-200 rounded-full h-2">
                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $totalRevenues > 0 ? 100 : 0 }}%"></div>
            </div>
        </div>

        <!-- Expenses -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <h3 class="text-gray-600 font-medium mb-2">DÉPENSES</h3>
            <p class="text-3xl font-bold text-red-500">{{ number_format($totalExpenses, 2) }} DT</p>
            <div class="mt-4 w-full bg-gray-200 rounded-full h-2">
                <div class="bg-red-500 h-2 rounded-full" style="width: {{ min($expenseRate, 100) }}%"></div>
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <h3 class="text-gray-600 font-medium mb-2">TAUX D'ÉPARGNE</h3>
            <p class="text-3xl font-bold {{ $savingsRate >= 0 ? 'text-green-500' : 'text-red-500' }}">{{ round($savingsRate) }}%</p>
            <p class="text-sm text-gray-600 mt-2">Revenus moins dépenses / revenus</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <h3 class="text-gray-600 font-medium mb-2">TAUX DE DÉPENSES</h3>
            <p class="text-3xl font-bold {{ $expenseRate <= 80 ? 'text-green-500' : 'text-orange-500' }}">{{ round($expenseRate) }}%</p>
            <p class="text-sm text-gray-600 mt-2">Part des revenus consommée</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <h3 class="text-gray-600 font-medium mb-2">COMPARAISON MENSUELLE</h3>
            <p class="text-3xl font-bold {{ $monthlyExpenseEvolution <= 0 ? 'text-green-500' : 'text-red-500' }}">{{ $monthlyExpenseEvolution >= 0 ? '+' : '' }}{{ round($monthlyExpenseEvolution) }}%</p>
            <p class="text-sm text-gray-600 mt-2">Dépenses vs mois précédent</p>
        </div>
    </div>

    <!-- Budget Overview & Charts -->
    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <!-- Global Consumption -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Consommation globale</h3>
            <p class="text-4xl font-bold text-orange-500 mb-2">{{ round($budgetPercentage) }}%</p>
            <div class="w-full bg-gray-200 rounded-full h-3 mb-6">
                <div class="bg-orange-500 h-3 rounded-full" style="width: {{ min($budgetPercentage, 100) }}%"></div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-600 text-sm">Épargne du mois</p>
                    <p class="text-xl font-semibold {{ $monthlySavings >= 0 ? 'text-green-500' : 'text-red-500' }}">{{ number_format($monthlySavings, 2) }} DT</p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Taux de dépenses</p>
                    <p class="text-xl font-semibold text-gray-900">{{ round($expenseRate) }}% <span class="text-xs {{ $expenseRate <= 80 ? 'text-green-500' : 'text-orange-500' }}">{{ $expenseRate <= 80 ? 'Sain' : 'À surveiller' }}</span></p>
                </div>
            </div>
        </div>

        <!-- Evolution & Categories -->
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Évolution & Répartition</h3>
                <div class="flex gap-2">
                    <button class="px-3 py-1 bg-blue-950 text-white text-sm rounded hover:bg-blue-900">Mensuel</button>
                    <button class="px-3 py-1 bg-gray-200 text-gray-700 text-sm rounded hover:bg-gray-300">Annuel</button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <canvas id="monthlyChart" height="80"></canvas>
                </div>
                <div>
                    <canvas id="categoriesChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mb-8">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pourcentage consommé par catégorie</h3>
        <div class="space-y-4">
            @forelse($categoryPercentages as $category)
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <p class="font-medium text-gray-900">{{ $category['name'] }}</p>
                        <p class="text-sm text-gray-600">{{ number_format($category['amount'], 2) }} DT · {{ round($category['percentage']) }}%</p>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-950 h-2 rounded-full" style="width: {{ min($category['percentage'], 100) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Aucune dépense à analyser.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mb-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Dernières transactions</h3>
            <a href="{{ route('transactions.index') }}" class="text-blue-950 hover:underline text-sm font-medium">Voir tout →</a>
        </div>

        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm">NOM</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm">CATÉGORIE</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700 text-sm">DATE</th>
                    <th class="text-right py-3 px-4 font-semibold text-gray-700 text-sm">MONTANT</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $transaction)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4 flex items-center gap-2">
                            <span class="text-lg">{{ $transaction->category?->icon ?? '📁' }}</span>
                            <span class="font-medium text-gray-900">{{ $transaction->description }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800">
                                {{ $transaction->category?->name ?? 'Sans catégorie' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-gray-600 text-sm">{{ $transaction->date->format('d M Y') }}</td>
                        <td class="py-3 px-4 text-right font-semibold text-sm">
                            <span class="@if($transaction->type === 'depense') text-red-500 @else text-green-500 @endif">
                                @if($transaction->type === 'depense')
                                    -{{ number_format($transaction->montant, 2) }} DT
                                @else
                                    +{{ number_format($transaction->montant, 2) }} DT
                                @endif
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-gray-500">Aucune transaction récente.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Team Members -->
    <div class="text-center py-8 text-gray-600">
        <div class="flex justify-center -space-x-2 mb-2">
            @foreach($teamMembers as $member)
                <img src="{{ $member->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" 
                     alt="{{ $member->name }}" 
                     class="w-8 h-8 rounded-full border-2 border-white"
                     title="{{ $member->name }}">
            @endforeach
        </div>
        @if($activeBudget && $teamMembers->isNotEmpty())
            <p class="text-sm">{{ $teamMembers->pluck('name')->join(', ') }} consultent le budget {{ $activeBudget->name }}</p>
        @else
            <p class="text-sm">Créez ou rejoignez un budget partagé pour collaborer avec d'autres membres.</p>
        @endif
    </div>

    @push('scripts')
    <script>
        // Monthly Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: @json($moisLabels),
                datasets: [{
                    label: 'Dépenses',
                    data: @json($depensesMensuelles),
                    backgroundColor: '#1e3a5f',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true, display: false }
                }
            }
        });

        // Categories Donut Chart
        const categoriesCtx = document.getElementById('categoriesChart').getContext('2d');
        new Chart(categoriesCtx, {
            type: 'doughnut',
            data: {
                labels: @json($categoriesLabels),
                datasets: [{
                    data: @json($categoriesData),
                    backgroundColor: ['#1e3a5f', '#22c55e', '#f97316', '#ef4444', '#8b5cf6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
    @endpush
@endsection
