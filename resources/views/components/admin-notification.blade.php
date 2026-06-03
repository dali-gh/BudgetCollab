<div class="relative">

    <!-- Bell -->
    <button type="button"
            onclick="toggleNotif()"
            class="relative text-gray-600 hover:text-gray-900">

        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0a3 3 0 01-6 0"/>
        </svg>

        @if($totalNotifications > 0)
            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px]
                         px-1 bg-red-500 text-white text-xs rounded-full
                         flex items-center justify-center">
                {{ $totalNotifications > 99 ? '99+' : $totalNotifications }}
            </span>
        @endif
    </button>

    <!-- Dropdown -->
    <div id="notifBox"
         class="hidden absolute right-0 mt-3 w-96 bg-white shadow-xl rounded-xl border z-50">

        <div class="flex items-center justify-between p-4 border-b">
            <div class="font-semibold text-lg">Notifications admin</div>
            @if($totalNotifications > 0)
                <span class="rounded-full bg-red-50 px-2 py-1 text-xs font-semibold text-red-600">
                    {{ $totalNotifications }}
                </span>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto">

            @if($pendingList->isNotEmpty())
                <div class="px-4 py-2 text-xs font-semibold uppercase tracking-wide text-orange-600 bg-orange-50">
                    Inscriptions a approuver
                </div>
                @foreach($pendingList as $user)
                    <a href="{{ route('admin.index') }}" class="block p-4 border-b hover:bg-gray-50 transition">
                        <div class="font-medium text-gray-900">
                            {{ $user->name }}
                        </div>

                        <div class="text-sm text-gray-600">
                            Nouveau compte en attente de validation
                        </div>

                        <div class="text-xs text-gray-400 mt-1">
                            {{ $user->email }} &middot; {{ $user->created_at->diffForHumans() }}
                        </div>
                    </a>
                @endforeach
            @endif

            @if($deletionRequests->isNotEmpty())
                <div class="px-4 py-2 text-xs font-semibold uppercase tracking-wide text-red-600 bg-red-50">
                    Demandes de suppression
                </div>
                @foreach($deletionRequests as $user)
                    <a href="{{ route('admin.index') }}" class="block p-4 border-b hover:bg-gray-50 transition">
                        <div class="font-medium text-gray-900">
                            {{ $user->name }}
                        </div>

                        <div class="text-sm text-gray-600">
                            Demande de suppression de compte
                        </div>

                        <div class="text-xs text-gray-400 mt-1">
                            {{ $user->email }} &middot; {{ $user->deletion_requested_at->diffForHumans() }}
                        </div>
                    </a>
                @endforeach
            @endif

            @if($latestExpenses->isNotEmpty())
                <div class="px-4 py-2 text-xs font-semibold uppercase tracking-wide text-blue-700 bg-blue-50">
                    Dernieres depenses
                </div>
                @foreach($latestExpenses as $expense)
                    <a href="{{ route('transactions.index', ['type' => 'depense']) }}" class="block p-4 border-b hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="font-medium text-gray-900">
                                    {{ $expense->description }}
                                </div>

                                <div class="text-sm text-gray-600">
                                    {{ $expense->user?->name ?? 'Utilisateur' }}
                                    @if($expense->category)
                                        &middot; {{ $expense->category->name }}
                                    @endif
                                </div>

                                <div class="text-xs text-gray-400 mt-1">
                                    {{ $expense->created_at->diffForHumans() }}
                                </div>
                            </div>

                            <div class="shrink-0 font-semibold text-red-600">
                                -{{ number_format($expense->montant, 2) }} DT
                            </div>
                        </div>
                    </a>
                @endforeach
            @endif

            @if($pendingList->isEmpty() && $deletionRequests->isEmpty() && $latestExpenses->isEmpty())
                <div class="p-4 text-gray-500 text-center">
                    Aucune notification
                </div>
            @endif

        </div>
    </div>
</div>
