<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BudgetCollab - Gestion collaborative de budget</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fbff] text-slate-950 antialiased">
    <nav class="sticky top-0 z-50 border-b border-blue-100/80 bg-white/90 shadow-sm shadow-blue-100/40 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 via-blue-600 to-cyan-400 text-white shadow-lg shadow-blue-500/25">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 17V9m6 8V5m6 12v-6" />
                    </svg>
                </span>
                <span class="text-2xl font-black tracking-tight">BudgetCollab</span>
            </a>

            <div class="hidden items-center gap-10 lg:flex">
                <a href="#fonctionnalites" class="inline-flex items-center gap-2 text-sm font-bold text-slate-800 hover:text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/></svg>
                    Fonctionnalites
                </a>
                <a href="#collaboration" class="inline-flex items-center gap-2 text-sm font-bold text-slate-800 hover:text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m8-4.13a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Collaboration
                </a>
                <a href="#securite" class="inline-flex items-center gap-2 text-sm font-bold text-slate-800 hover:text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7z"/></svg>
                    Securite
                </a>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="hidden rounded-xl border border-blue-100 bg-white px-5 py-3 text-sm font-extrabold text-slate-900 shadow-md shadow-blue-100/60 hover:border-blue-200 sm:inline-flex">Connexion</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-3 text-sm font-extrabold text-white shadow-lg shadow-blue-500/25 hover:from-violet-500 hover:to-blue-500">Inscription</a>
            </div>
        </div>
    </nav>

    <main class="overflow-hidden">
        <section class="relative min-h-[calc(100vh-81px)] border-b border-blue-100 bg-[radial-gradient(circle_at_88%_18%,#dbeafe_0,#eef4ff_24%,transparent_42%),linear-gradient(135deg,#ffffff_0%,#f8fbff_42%,#eaf1ff_100%)]">
            <div class="absolute -left-24 bottom-8 h-64 w-64 rounded-full bg-violet-200/40 blur-3xl"></div>
            <div class="absolute right-0 top-36 h-80 w-80 rounded-full bg-blue-300/40 blur-3xl"></div>
            <div class="pointer-events-none absolute right-8 top-24 hidden grid-cols-6 gap-3 opacity-70 lg:grid">
                @for($i = 0; $i < 54; $i++)
                    <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                @endfor
            </div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-5 py-14 lg:grid-cols-[0.95fr_1.05fr] lg:px-8 lg:py-12">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-violet-100 px-5 py-3 text-sm font-extrabold text-blue-700 shadow-sm">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l1.7 4.6L18 9.3l-4.3 1.7L12 16l-1.7-5L6 9.3l4.3-1.7zM19 14l.8 2.2L22 17l-2.2.8L19 20l-.8-2.2L16 17l2.2-.8z"/></svg>
                        Budget personnel et partage
                    </span>

                    <h1 class="mt-9 max-w-3xl text-5xl font-black leading-[1.05] tracking-tight text-slate-950 sm:text-6xl lg:text-7xl">
                        Gerez vos revenus, depenses et budgets communs
                        <span class="relative inline-block bg-gradient-to-r from-cyan-500 via-blue-600 to-violet-600 bg-clip-text text-transparent">
                            simplement.
                            <span class="absolute -bottom-2 left-0 h-1.5 w-full rounded-full bg-gradient-to-r from-cyan-400 to-violet-500"></span>
                        </span>
                    </h1>

                    <p class="mt-8 max-w-2xl text-lg leading-8 text-slate-600">
                        BudgetCollab aide les etudiants, familles et colocataires a suivre les depenses, fixer des plafonds et collaborer sur un budget partage.
                    </p>

                    <div class="mt-9 flex flex-col gap-4 sm:flex-row">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-blue-600 to-violet-600 px-8 py-4 text-base font-extrabold text-white shadow-xl shadow-blue-500/25 hover:from-blue-500 hover:to-violet-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7M12 3v4m0 10v4m8-8h-4M8 13H4"/></svg>
                            Creer un compte
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-3 rounded-xl border border-blue-100 bg-white px-8 py-4 text-base font-extrabold text-slate-950 shadow-lg shadow-blue-100/60 hover:border-blue-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H3m12 0l-4-4m4 4l-4 4m7-9V5a2 2 0 00-2-2H8m10 14v2a2 2 0 01-2 2H8"/></svg>
                            Se connecter
                        </a>
                    </div>

                    <div class="mt-10 grid max-w-3xl grid-cols-2 gap-4 sm:grid-cols-4">
                        @foreach([
                            ['Securise', 'text-emerald-600', 'bg-emerald-100'],
                            ['Collaboratif', 'text-violet-600', 'bg-violet-100'],
                            ['Alertes', 'text-amber-600', 'bg-amber-100'],
                            ['Analyses', 'text-blue-600', 'bg-blue-100'],
                        ] as [$label, $text, $bg])
                            <div class="flex items-center gap-3 rounded-2xl border border-white/80 bg-white/80 px-4 py-4 font-extrabold text-slate-900 shadow-lg shadow-blue-100/60 backdrop-blur">
                                <span class="h-8 w-8 rounded-full {{ $bg }} {{ $text }}"></span>
                                {{ $label }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="relative">
                    <div class="rounded-[2rem] border border-white/80 bg-white/90 p-6 shadow-2xl shadow-blue-400/20 backdrop-blur-xl lg:p-8">
                        <div class="flex items-start justify-between border-b border-slate-200 pb-6">
                            <div class="flex items-center gap-4">
                                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-blue-700 text-white shadow-lg shadow-blue-500/25">
                                    <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-black">Budget Famille</h2>
                                    <span class="mt-2 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-sm font-extrabold text-emerald-700">Maitrise</span>
                                </div>
                            </div>
                            <span class="text-3xl font-black leading-none text-slate-950">...</span>
                        </div>

                        <div class="mt-8 flex items-end justify-between gap-4">
                            <div>
                                <p class="text-5xl font-black tracking-tight">2,046.60 DT</p>
                                <p class="mt-3 text-lg font-semibold text-slate-500">Budget maitrise</p>
                            </div>
                            <div class="text-right">
                                <p class="text-3xl font-black text-emerald-500">65%</p>
                                <p class="font-semibold text-slate-500">utilise</p>
                            </div>
                        </div>

                        <div class="mt-6 h-4 rounded-full bg-slate-200">
                            <div class="h-4 w-[65%] rounded-full bg-gradient-to-r from-blue-600 via-sky-500 to-emerald-400"></div>
                        </div>

                        <div class="mt-8 grid gap-5 md:grid-cols-3">
                            @foreach([
                                ['Revenus', '2,850 DT', '+18% ce mois', 'text-emerald-600', 'bg-emerald-100'],
                                ['Depenses', '1,804 DT', '+6% ce mois', 'text-red-600', 'bg-red-100'],
                                ['Epargne', '1,046 DT', '+27% ce mois', 'text-blue-600', 'bg-blue-100'],
                            ] as [$label, $amount, $trend, $text, $bg])
                                <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-lg shadow-blue-100/60">
                                    <div class="mb-4 h-12 w-12 rounded-full {{ $bg }}"></div>
                                    <p class="font-semibold text-slate-600">{{ $label }}</p>
                                    <p class="mt-2 text-2xl font-black {{ $text }}">{{ $amount }}</p>
                                    <span class="mt-4 inline-flex rounded-full {{ $bg }} px-3 py-1 text-xs font-extrabold {{ $text }}">{{ $trend }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8 rounded-2xl border border-blue-100 bg-white p-5 shadow-inner">
                            <div class="mb-5 flex items-center justify-between">
                                <h3 class="font-black">Apercu rapide</h3>
                                <span class="rounded-lg border border-blue-100 px-3 py-2 text-sm font-bold">Ce mois</span>
                            </div>
                            <div class="relative h-44">
                                <svg class="h-full w-full" viewBox="0 0 640 180" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="chartFill" x1="0" x2="1" y1="0" y2="1">
                                            <stop offset="0%" stop-color="#2563eb" stop-opacity=".24" />
                                            <stop offset="100%" stop-color="#8b5cf6" stop-opacity=".18" />
                                        </linearGradient>
                                    </defs>
                                    <path d="M0 145 C70 100 98 120 150 75 S245 105 300 45 S395 95 445 78 S535 105 640 125 L640 180 L0 180 Z" fill="url(#chartFill)" />
                                    <path d="M0 145 C70 100 98 120 150 75 S245 105 300 45 S395 95 445 78 S535 105 640 125" fill="none" stroke="#2563eb" stroke-width="5" stroke-linecap="round" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-12 left-8 hidden items-end gap-2 lg:flex">
                        <div class="h-28 w-20 rounded-t-full bg-blue-600"></div>
                        <div class="h-36 w-20 rounded-t-full bg-amber-400"></div>
                        <div class="h-32 w-20 rounded-t-full bg-emerald-500"></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="fonctionnalites" class="bg-white py-20">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <h2 class="text-3xl font-black text-slate-950 sm:text-4xl">Fonctionnalites principales</h2>
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach([
                        ['Transactions', 'Ajout, modification, suppression, categories, filtres et export PDF.'],
                        ['Budgets', 'Budgets individuels ou partages avec plafonds globaux et limites par categorie.'],
                        ['Tableau de bord', 'Statistiques, graphiques, taux d epargne, taux de depenses et alertes.'],
                    ] as [$title, $copy])
                        <div class="rounded-2xl border border-blue-100 bg-[#f8fbff] p-7 shadow-lg shadow-blue-100/40">
                            <h3 class="text-xl font-black">{{ $title }}</h3>
                            <p class="mt-3 leading-7 text-slate-600">{{ $copy }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="collaboration" class="bg-gradient-to-br from-blue-50 to-violet-50 py-20">
            <div class="mx-auto grid max-w-7xl gap-8 px-5 lg:grid-cols-2 lg:px-8">
                <div>
                    <h2 class="text-3xl font-black sm:text-4xl">Collaboration en groupe</h2>
                    <p class="mt-5 max-w-xl leading-8 text-slate-600">Chaque budget partage peut avoir plusieurs membres. Les transactions gardent l auteur, les commentaires et l historique des actions.</p>
                </div>
                <div class="rounded-3xl border border-white bg-white/80 p-8 shadow-xl shadow-blue-100/70">
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach(['Groupes famille ou colocation', 'Invitation par email', 'Suivi commun des depenses', 'Alertes budgetaires'] as $item)
                            <div class="rounded-2xl bg-blue-50 p-4 font-bold text-slate-800">{{ $item }}</div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="securite" class="bg-white py-20">
            <div class="mx-auto max-w-4xl px-5 text-center lg:px-8">
                <h2 class="text-3xl font-black sm:text-4xl">Securite et administration</h2>
                <p class="mx-auto mt-5 max-w-2xl leading-8 text-slate-600">Authentification, mots de passe haches, roles, validation des comptes par administrateur et controle d acces aux donnees.</p>
            </div>
        </section>
    </main>

    <footer class="border-t border-blue-100 bg-slate-950 py-8 text-center text-slate-300">
        <p>© 2026 BudgetCollab. Application web de gestion collaborative de budget personnel.</p>
    </footer>
</body>
</html>
