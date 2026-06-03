@extends('layouts.app')

@section('title', 'Catégories - BudgetCollab')

@section('content')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Gestion des Catégories</h1>
            <p class="text-gray-600 mt-1">Personnalisez vos catégories de dépenses</p>
        </div>
        <a href="{{ route('categories.create') }}" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 font-semibold">
            + Ajouter une catégorie personnalisée
        </a>
    </div>

    <div class="grid md:grid-cols-4 gap-6">
        <div class="md:col-span-1">
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200 mb-6">
                <h3 class="text-sm font-semibold text-gray-700 mb-4">APERÇU DE L'USAGE</h3>
                <p class="text-sm mb-4">
                    <span class="font-bold text-lg text-gray-900">Catégories actives</span>
                    <span class="text-gray-600">{{ $categories->total() }}/24</span>
                </p>
                <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                    <div class="bg-green-500 h-2 rounded-full" style="width: {{ min(($categories->total() / 24) * 100, 100) }}%"></div>
                </div>
                <p class="text-xs text-gray-600 mb-4">Catégorie la plus utilisée :</p>
                <p class="text-sm font-semibold text-gray-900">🍔 Alimentation</p>
                <p class="text-xs text-gray-600">42% des dépenses</p>
            </div>

            <div class="bg-blue-950 text-white rounded-xl p-6">
                <h3 class="text-sm font-semibold mb-4">MEMBRES DU WORKSPACE</h3>
                <div class="flex -space-x-2 mb-3">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=user1" alt="User 1" class="w-8 h-8 rounded-full border-2 border-white">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=user2" alt="User 2" class="w-8 h-8 rounded-full border-2 border-white">
                    <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=user3" alt="User 3" class="w-8 h-8 rounded-full border-2 border-white">
                </div>
                <p class="text-xs opacity-75">Les catégories par défaut sont accessibles à tous</p>
            </div>
        </div>

        <div class="md:col-span-3">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left py-3 px-6 font-semibold text-gray-700 text-sm">ICÔNE & NOM</th>
                            <th class="text-left py-3 px-6 font-semibold text-gray-700 text-sm">TYPE</th>
                            <th class="text-left py-3 px-6 font-semibold text-gray-700 text-sm">STATUT</th>
                            <th class="text-center py-3 px-6 font-semibold text-gray-700 text-sm">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-3 px-6">
                                    <div class="flex items-center gap-2">
                                        <span class="text-lg">{{ $category->icon }}</span>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $category->name }}</p>
                                            <p class="text-xs text-gray-500">Sous-catégories: Courses, Resto...</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-6 text-sm text-gray-600">{{ str_replace('_', ' ', ucfirst($category->type)) }}</td>
                                <td class="py-3 px-6">
                                    <span class="px-2 py-1 {{ $category->is_default ? 'bg-gray-100 text-gray-800' : 'bg-white text-gray-700 border border-gray-200' }} text-xs font-semibold rounded">
                                        {{ $category->is_default ? 'Par défaut' : 'Personnalisée' }}
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('categories.edit', $category) }}" class="text-gray-400 hover:text-gray-600">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path></svg>
                                        </a>
                                        <form method="POST" action="{{ route('categories.destroy', $category) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-gray-400 hover:text-red-600 disabled:opacity-30" @disabled($category->is_default) onclick="return confirm('Supprimer cette catégorie ?')">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                    <p class="text-sm text-gray-600">Affichage de {{ $categories->firstItem() ?? 0 }}-{{ $categories->lastItem() ?? 0 }} sur {{ $categories->total() }} catégories</p>
                    <div>{{ $categories->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
