@extends('layouts.app')

@section('title', 'Modifier la catégorie - BudgetCollab')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Modifier la catégorie</h1>
                    <p class="text-gray-600">Modifiez les paramètres de cette catégorie</p>
                </div>
            </div>

            <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nom -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nom de la catégorie</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Ex: Abonnement Netflix" required>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type de catégorie</label>
                    <select name="type" id="type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Sélectionnez un type</option>
                        <option value="depense_variable" {{ old('type', $category->type) === 'depense_variable' ? 'selected' : '' }}>Dépense variable</option>
                        <option value="depense_fixe" {{ old('type', $category->type) === 'depense_fixe' ? 'selected' : '' }}>Dépense fixe</option>
                        <option value="revenu" {{ old('type', $category->type) === 'revenu' ? 'selected' : '' }}>Revenu</option>
                        <option value="investissement" {{ old('type', $category->type) === 'investissement' ? 'selected' : '' }}>Investissement</option>
                        <option value="loisirs" {{ old('type', $category->type) === 'loisirs' ? 'selected' : '' }}>Loisirs</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Icône (optionnel) -->
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">Icône (optionnel)</label>
                    <input type="text" name="icon" id="icon" value="{{ old('icon', $category->icon) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Ex: 🍕, 🎬, 📱">
                    @error('icon')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex gap-3 pt-4">
                    <a href="{{ route('categories.index') }}"
                       class="flex-1 px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors text-center">
                        Annuler
                    </a>
                    <button type="submit"
                            class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        Modifier la catégorie
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection