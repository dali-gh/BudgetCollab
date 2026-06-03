<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BudgetCollab')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[radial-gradient(circle_at_84%_0%,#dbeafe_0,#f8fbff_32%,transparent_56%),linear-gradient(135deg,#f8fbff_0%,#eef4ff_100%)] text-slate-950">
    <div class="flex min-h-screen">
        <aside class="fixed left-0 top-0 hidden h-screen w-64 overflow-y-auto border-r border-white/20 bg-gradient-to-b from-slate-950 via-blue-950 to-blue-900 text-white shadow-2xl shadow-blue-950/20 md:block">
            <div class="border-b border-white/10 p-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 via-blue-600 to-cyan-400 text-white shadow-lg shadow-blue-500/25">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 17V9m6 8V5m6 12v-6" />
                        </svg>
                    </span>
                    <span>
                        <span class="block text-xl font-black tracking-tight">BudgetCollab</span>
                        <span class="block text-xs text-blue-100">Household Finance</span>
                    </span>
                </a>
            </div>

            <nav class="mt-8 px-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('dashboard') }}" class="flex items-center rounded-xl px-4 py-3 font-semibold transition @if(Route::is('dashboard')) bg-white text-blue-700 shadow-lg shadow-blue-950/20 @else text-blue-50 hover:bg-white/10 @endif">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3 7-4 7 4 2 3M5 10v10h14V10"/></svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('transactions.index') }}" class="flex items-center rounded-xl px-4 py-3 font-semibold transition @if(Route::is('transactions.*')) bg-white text-blue-700 shadow-lg shadow-blue-950/20 @else text-blue-50 hover:bg-white/10 @endif">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>Transactions</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('budgets.index') }}" class="flex items-center rounded-xl px-4 py-3 font-semibold transition @if(Route::is('budgets.*')) bg-white text-blue-700 shadow-lg shadow-blue-950/20 @else text-blue-50 hover:bg-white/10 @endif">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 3-3 3m0-11V6m0 12v-1m8-5a8 8 0 11-16 0 8 8 0 0116 0z"/></svg>
                            <span>Budgets</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('collaboration.index') }}" class="flex items-center rounded-xl px-4 py-3 font-semibold transition @if(Route::is('collaboration.*')) bg-white text-blue-700 shadow-lg shadow-blue-950/20 @else text-blue-50 hover:bg-white/10 @endif">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Collaboration</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categories.index') }}" class="flex items-center rounded-xl px-4 py-3 font-semibold transition @if(Route::is('categories.*')) bg-white text-blue-700 shadow-lg shadow-blue-950/20 @else text-blue-50 hover:bg-white/10 @endif">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M3 5a2 2 0 012-2h6l10 10-8 8L3 11z"/></svg>
                            <span>Categories</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.show') }}" class="flex items-center rounded-xl px-4 py-3 font-semibold transition @if(Route::is('profile.*')) bg-white text-blue-700 shadow-lg shadow-blue-950/20 @else text-blue-50 hover:bg-white/10 @endif">
                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A9 9 0 1118.88 17.8M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Profil</span>
                        </a>
                    </li>
                    @if(Auth::user()->isAdmin())
                        <li>
                            <a href="{{ route('admin.index') }}" class="flex items-center rounded-xl px-4 py-3 font-semibold transition @if(Route::is('admin.*')) bg-white text-blue-700 shadow-lg shadow-blue-950/20 @else text-blue-50 hover:bg-white/10 @endif">
                                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7z"/></svg>
                                <span>Administration</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>

            <div class="absolute bottom-0 left-0 right-0 border-t border-white/10 bg-white/10 p-4 backdrop-blur">
                <div class="flex items-center">
                    <img src="{{ Auth::user()->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ Auth::user()->name }}" class="mr-3 h-10 w-10 rounded-full border border-white/30">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-blue-100">{{ Auth::user()->isAdmin() ? 'Admin' : 'Premium Plan' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex flex-1 flex-col md:ml-64">
            <header class="sticky top-0 z-40 border-b border-blue-100/80 bg-white/85 shadow-sm shadow-blue-100/50 backdrop-blur-xl">
                <div class="flex flex-col gap-4 px-4 py-4 md:px-8 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center justify-between md:hidden">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-xl font-black text-slate-950">
                            <span class="h-8 w-8 rounded-xl bg-gradient-to-br from-violet-600 to-blue-600"></span>
                            BudgetCollab
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="rounded-xl bg-gradient-to-r from-blue-600 to-violet-600 px-3 py-2 text-sm font-bold text-white">Deconnexion</button>
                        </form>
                    </div>

                    <div class="max-w-md flex-1">
                        <div class="relative">
                            <svg class="absolute left-3 top-3.5 h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" placeholder="Rechercher..." class="w-full rounded-xl border border-blue-100 bg-blue-50/60 py-3 pl-10 pr-4 outline-none focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 lg:ml-8">
                        @if(Auth::user()->role === 'user')
                            <x-user-notification />
                        @endif

                        @if(Auth::user()->role === 'admin')
                            <x-admin-notification />
                        @endif

                        <div class="hidden items-center space-x-3 border-l border-blue-100 pl-6 sm:flex">
                            <span class="text-sm font-bold text-slate-700">{{ Auth::user()->name }}</span>
                            <img src="{{ Auth::user()->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ Auth::user()->name }}" class="h-9 w-9 rounded-full border border-blue-100">
                            <div class="group relative">
                                <button class="text-slate-600 hover:text-blue-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                <div class="invisible absolute right-0 z-50 mt-0 w-48 rounded-xl border border-blue-100 bg-white opacity-0 shadow-xl shadow-blue-100/70 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                                    <a href="{{ route('profile.show') }}" class="block px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-blue-50">Profil</a>
                                    <form method="POST" action="{{ route('logout') }}" class="block">
                                        @csrf
                                        <button type="submit" class="w-full px-4 py-3 text-left text-sm font-semibold text-slate-700 hover:bg-blue-50">Deconnexion</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <nav class="overflow-x-auto bg-slate-950 text-white md:hidden">
                <div class="flex min-w-max gap-2 px-4 py-3 text-sm font-semibold">
                    <a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-2 @if(Route::is('dashboard')) bg-white text-blue-700 @endif">Dashboard</a>
                    <a href="{{ route('transactions.index') }}" class="rounded-xl px-3 py-2 @if(Route::is('transactions.*')) bg-white text-blue-700 @endif">Transactions</a>
                    <a href="{{ route('budgets.index') }}" class="rounded-xl px-3 py-2 @if(Route::is('budgets.*')) bg-white text-blue-700 @endif">Budgets</a>
                    <a href="{{ route('collaboration.index') }}" class="rounded-xl px-3 py-2 @if(Route::is('collaboration.*')) bg-white text-blue-700 @endif">Collaboration</a>
                    <a href="{{ route('categories.index') }}" class="rounded-xl px-3 py-2 @if(Route::is('categories.*')) bg-white text-blue-700 @endif">Categories</a>
                    <a href="{{ route('profile.show') }}" class="rounded-xl px-3 py-2 @if(Route::is('profile.*')) bg-white text-blue-700 @endif">Profil</a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.index') }}" class="rounded-xl px-3 py-2 @if(Route::is('admin.*')) bg-white text-blue-700 @endif">Admin</a>
                    @endif
                </div>
            </nav>

            <main class="flex-1 overflow-y-auto p-4 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')

    <script>
        function toggleNotif() {
            document.getElementById('notifBox')?.classList.toggle('hidden');
        }

        document.addEventListener('click', function (event) {
            const box = document.getElementById('notifBox');

            if (!event.target.closest('.relative')) {
                box?.classList.add('hidden');
            }
        });

        function toggleUserNotif() {
            document.getElementById('userNotifBox')?.classList.toggle('hidden');
        }
    </script>
</body>
</html>
