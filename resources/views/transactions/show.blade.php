@extends('layouts.app')

@section('title', 'Détails de la transaction - BudgetCollab')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 {{ $transaction->type === 'revenu' ? 'bg-green-100' : 'bg-red-100' }} rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 {{ $transaction->type === 'revenu' ? 'text-green-600' : 'text-red-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($transaction->type === 'revenu')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            @endif
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $transaction->description }}</h1>
                        <p class="text-gray-600">{{ $transaction->category->name }}</p>
                    </div>
                </div>
                <a href="{{ route('transactions.edit', $transaction) }}"
                   class="px-4 py-2 text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50 transition-colors">
                    Modifier
                </a>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <!-- Montant -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Montant</h3>
                    <p class="text-2xl font-bold {{ $transaction->type === 'revenu' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $transaction->type === 'revenu' ? '+' : '-' }}{{ number_format($transaction->montant, 2) }} €
                    </p>
                </div>

                <!-- Date -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Date</h3>
                    <p class="text-lg font-semibold text-gray-900">{{ $transaction->date->format('d/m/Y') }}</p>
                </div>

                <!-- Type -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Type</h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $transaction->type === 'revenu' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($transaction->type) }}
                    </span>
                </div>

                <!-- Catégorie -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Catégorie</h3>
                    <p class="text-lg font-semibold text-gray-900">{{ $transaction->category->name }}</p>
                </div>

                @if($transaction->budget)
                <!-- Budget -->
                <div class="bg-gray-50 rounded-lg p-4 md:col-span-2">
                    <h3 class="text-sm font-medium text-gray-500 mb-1">Budget</h3>
                    <p class="text-lg font-semibold text-gray-900">{{ $transaction->budget->name }}</p>
                </div>
                @endif

                @if($transaction->comment)
                    <div class="bg-blue-50 rounded-lg p-4 md:col-span-2">
                        <h3 class="text-sm font-medium text-blue-700 mb-1">Commentaire collaboratif</h3>
                        <p class="text-gray-900">{{ $transaction->comment }}</p>
                    </div>
                @endif
            </div>

            <!-- Utilisateur -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <h3 class="text-sm font-medium text-gray-500 mb-1">Ajouté par</h3>
                <div class="flex items-center gap-3">
                    <img src="{{ $transaction->user->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . $transaction->user->name }}" 
                         alt="{{ $transaction->user->name }}" 
                         class="w-8 h-8 rounded-full">
                    <span class="font-medium text-gray-900">{{ $transaction->user->name }}</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-3">
                <a href="{{ route('transactions.index') }}"
                   class="flex-1 px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors text-center">
                    Retour à la liste
                </a>
                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette transaction ?')">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
