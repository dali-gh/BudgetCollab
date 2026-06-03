@extends('layouts.app')

@section('title', 'Détails de la catégorie - BudgetCollab')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-xl">
                        {{ $category->icon ?? '📁' }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $category->name }}</h1>
                        <p class="text-gray-600">{{ ucfirst(str_replace('_', ' ', $category->type)) }}</p>
                        @if($category->is_default)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                Catégorie par défaut
                            </span>
                        @endif
                    </div>
                </div>
                @if(!$category->is_default)
                    <a href="{{ route('categories.edit', $category) }}"
                       class="px-4 py-2 text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50 transition-colors">
                        Modifier
                    </a>
                @endif
            </div>

            <!-- Statistiques -->
            <div class="grid md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Total des transactions</h3>
                    <p class="text-2xl font-bold text-gray-900">{{ $category->transactions()->count() }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Dépenses totales</h3>
                    <p class="text-2xl font-bold text-red-600">
                        {{ number_format($category->transactions()->where('type', 'depense')->sum('montant'), 2) }} €
                    </p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Revenus totaux</h3>
                    <p class="text-2xl font-bold text-green-600">
                        {{ number_format($category->transactions()->where('type', 'revenu')->sum('montant'), 2) }} €
                    </p>
                </div>
            </div>

            <!-- Transactions récentes -->
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Transactions récentes</h2>
                @if($category->transactions()->count() > 0)
                    <div class="space-y-3">
                        @foreach($category->transactions()->latest('date')->take(10)->get() as $transaction)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 {{ $transaction->type === 'revenu' ? 'bg-green-100' : 'bg-red-100' }} rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 {{ $transaction->type === 'revenu' ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            @if($transaction->type === 'revenu')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                            @endif
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $transaction->description }}</p>
                                        <p class="text-sm text-gray-600">{{ $transaction->date->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold {{ $transaction->type === 'revenu' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $transaction->type === 'revenu' ? '+' : '-' }}{{ number_format($transaction->montant, 2) }} €
                                    </p>
                                    @if($transaction->budget)
                                        <p class="text-xs text-gray-500">{{ $transaction->budget->name }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($category->transactions()->count() > 10)
                        <div class="mt-4 text-center">
                            <a href="{{ route('transactions.index', ['category' => $category->id]) }}"
                               class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Voir toutes les transactions →
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p>Aucune transaction dans cette catégorie</p>
                    </div>
                @endif
            </div>

            @if(!$category->is_default)
                <!-- Actions -->
                <div class="flex gap-3 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('categories.index') }}"
                       class="flex-1 px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors text-center">
                        Retour à la liste
                    </a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ? Toutes les transactions associées resteront mais ne seront plus catégorisées.')">
                            Supprimer
                        </button>
                    </form>
                </div>
            @else
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('categories.index') }}"
                       class="w-full px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors text-center block">
                        Retour à la liste
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection