@extends('layouts.app')

@section('title', 'Administration - BudgetCollab')

@section('content')
    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-700">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">{{ session('error') }}</div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">{{ $errors->first() }}</div>
    @endif

    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Administration</h1>
            <p class="mt-1 text-gray-600">Vue système complète : utilisateurs, budgets, transactions et santé globale.</p>
        </div>
        <button type="button" onclick="openAdminModal('inviteAdminModal')" class="rounded-lg bg-blue-950 px-4 py-2 font-semibold text-white hover:bg-blue-900">
            Inviter un admin
        </button>
    </div>

    <div class="mb-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Utilisateurs</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalUsers }}</p>
            <p class="mt-2 text-sm text-orange-600">{{ $pendingUsers }} en attente</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Budgets</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $activeBudgets }}</p>
            <p class="mt-2 text-sm text-blue-700">{{ $sharedBudgets }} partagés</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Transactions</p>
            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalTransactions }}</p>
            <p class="mt-2 text-sm text-gray-600">{{ $todayTransactions }} aujourd'hui</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-gray-600">Solde système</p>
            <p class="mt-2 text-3xl font-bold {{ $systemBalance >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($systemBalance, 2) }} DT</p>
            <p class="mt-2 text-sm text-gray-600">Tous utilisateurs</p>
        </div>
    </div>

    <div class="mb-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Comparaison mensuelle globale</h2>
            <div class="h-72">
                <canvas id="monthlySystemChart"></canvas>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">État des budgets</h2>
            <div class="space-y-4">
                <div class="flex items-center justify-between rounded-lg bg-green-50 px-4 py-3">
                    <span class="font-medium text-green-800">Maîtrisés</span>
                    <span class="font-bold text-green-800">{{ $budgetStatusCounts->get('maitrise', 0) }}</span>
                </div>
                <div class="flex items-center justify-between rounded-lg bg-orange-50 px-4 py-3">
                    <span class="font-medium text-orange-800">Proches limite</span>
                    <span class="font-bold text-orange-800">{{ $budgetStatusCounts->get('proche_limite', 0) }}</span>
                </div>
                <div class="flex items-center justify-between rounded-lg bg-red-50 px-4 py-3">
                    <span class="font-medium text-red-800">Dépassés</span>
                    <span class="font-bold text-red-800">{{ $budgetStatusCounts->get('depasse', 0) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Revenus et dépenses</h2>
            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-600">Revenus totaux</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($totalRevenues, 2) }} DT</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Dépenses totales</p>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($totalExpenses, 2) }} DT</p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="mb-4 text-lg font-semibold text-gray-900">Catégories les plus dépensées</h2>
            <div class="space-y-3">
                @forelse($categoryStats as $category => $amount)
                    @php $percentage = $totalExpenses > 0 ? ($amount / $totalExpenses) * 100 : 0; @endphp
                    <div>
                        <div class="mb-1 flex justify-between text-sm">
                            <span class="font-medium text-gray-800">{{ $category }}</span>
                            <span class="text-gray-600">{{ number_format($amount, 2) }} DT</span>
                        </div>
                        <div class="h-2 rounded-full bg-gray-200">
                            <div class="h-2 rounded-full bg-blue-950" style="width: {{ min($percentage, 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Aucune dépense enregistrée.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if($deletionRequests->isNotEmpty())
        <div class="mb-8 rounded-xl border border-red-200 bg-red-50 p-6">
            <h2 class="mb-4 text-lg font-semibold text-red-900">Demandes de suppression</h2>
            <div class="space-y-3">
                @foreach($deletionRequests as $requestUser)
                    <div class="flex flex-col gap-3 rounded-lg bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3">
                            <img src="{{ $requestUser->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ $requestUser->name }}" class="h-10 w-10 rounded-full">
                            <div>
                                <p class="font-medium text-gray-900">{{ $requestUser->name }}</p>
                                <p class="text-xs text-gray-600">{{ $requestUser->email }} · demandé {{ $requestUser->deletion_requested_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.users.destroy', $requestUser) }}" onsubmit="return confirm('Supprimer définitivement ce compte ?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700">Supprimer</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900">Gestion des utilisateurs</h2>
        </div>

        <table class="w-full min-w-[900px]">
            <thead class="border-b border-gray-200 bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Utilisateur</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Rôle</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Statut</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Transactions</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $user->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ $user->name }}" class="h-9 w-9 rounded-full object-cover">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-600">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3">
                            <span class="rounded bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-800">{{ $user->isAdmin() ? 'Admin' : 'User' }}</span>
                        </td>
                        <td class="px-6 py-3">
                            @if($user->deletion_requested_at)
                                <span class="text-sm font-medium text-red-600">Suppression demandée</span>
                            @elseif($user->status === 'active')
                                <span class="text-sm font-medium text-green-600">Actif</span>
                            @else
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-orange-600">En attente</span>
                                    <form method="POST" action="{{ route('admin.users.validate', $user) }}">
                                        @csrf
                                        @method('PUT')
                                        <button class="rounded bg-green-100 px-2 py-1 text-xs font-semibold text-green-800 hover:bg-green-200">Valider + email</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-sm text-gray-600">{{ $user->transactions_count }}</td>
                        <td class="px-6 py-3">
                            <div class="flex justify-center gap-2">
                                <form method="POST" action="{{ route('admin.users.toggleRole', $user) }}">
                                    @csrf
                                    @method('PUT')
                                    <button class="rounded-lg bg-gray-100 px-3 py-2 text-sm text-gray-700 hover:bg-gray-200">Rôle</button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-600 hover:bg-red-100">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-t border-gray-200 bg-gray-50 px-6 py-4">
            {{ $users->links() }}
        </div>
    </div>

    <div id="inviteAdminModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 px-4">
        <div class="w-full max-w-md rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Inviter un admin</h3>
                <button type="button" onclick="closeAdminModal('inviteAdminModal')" class="text-gray-500 hover:text-gray-800">×</button>
            </div>
            <form method="POST" action="{{ route('admin.users.inviteAdmin') }}" class="space-y-4 p-6">
                @csrf
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Nom complet</label>
                    <input name="name" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-950" placeholder="Nouveau admin">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" required class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-950" placeholder="admin@example.com">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Mot de passe initial</label>
                    <input type="password" name="password" minlength="8" class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-950" placeholder="password si vide">
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeAdminModal('inviteAdminModal')" class="rounded-lg border border-gray-300 px-4 py-2">Annuler</button>
                    <button class="rounded-lg bg-blue-950 px-4 py-2 text-white">Créer</button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function openAdminModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.getElementById(id).classList.add('flex');
        }

        function closeAdminModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        }

        new Chart(document.getElementById('monthlySystemChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($growthLabels),
                datasets: [
                    { label: 'Revenus', data: @json($monthlyRevenueData), backgroundColor: '#22c55e', borderRadius: 4 },
                    { label: 'Dépenses', data: @json($monthlyExpenseData), backgroundColor: '#ef4444', borderRadius: 4 },
                    { label: 'Nouveaux utilisateurs', data: @json($growthData), type: 'line', borderColor: '#1e3a8a', backgroundColor: '#1e3a8a', yAxisID: 'y1' }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true },
                    y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } }
                }
            }
        });
    </script>
    @endpush
@endsection
