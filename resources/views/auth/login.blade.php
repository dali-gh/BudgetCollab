<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - BudgetCollab</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_15%_20%,#ede9fe_0,#f8fbff_32%,transparent_55%),radial-gradient(circle_at_90%_15%,#dbeafe_0,#f8fbff_36%,transparent_58%)] text-slate-950">
    @php($errors = $errors ?? new \Illuminate\Support\ViewErrorBag)

    <main class="mx-auto grid min-h-screen max-w-6xl items-center gap-10 px-5 py-10 lg:grid-cols-[0.95fr_1.05fr]">
        <section class="hidden lg:block">
            <a href="{{ route('home') }}" class="mb-12 inline-flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 via-blue-600 to-cyan-400 text-white shadow-lg shadow-blue-500/25">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 17V9m6 8V5m6 12v-6" /></svg>
                </span>
                <span class="text-2xl font-black tracking-tight">BudgetCollab</span>
            </a>

            <h1 class="max-w-xl text-5xl font-black leading-tight tracking-tight">Retrouvez votre espace financier collaboratif.</h1>
            <p class="mt-6 max-w-lg text-lg leading-8 text-slate-600">Connectez-vous pour suivre vos revenus, vos depenses, vos budgets partages et les notifications admin.</p>

            <div class="mt-10 rounded-[2rem] border border-white bg-white/80 p-6 shadow-2xl shadow-blue-200/50 backdrop-blur">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-500">Budget Famille</p>
                        <p class="mt-2 text-4xl font-black">2,046.60 DT</p>
                    </div>
                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-extrabold text-emerald-700">Maitrise</span>
                </div>
                <div class="h-4 rounded-full bg-slate-200">
                    <div class="h-4 w-[65%] rounded-full bg-gradient-to-r from-blue-600 via-sky-500 to-emerald-400"></div>
                </div>
                <div class="mt-6 grid grid-cols-3 gap-4">
                    <div class="rounded-2xl bg-emerald-50 p-4"><p class="text-sm font-bold text-slate-500">Revenus</p><p class="mt-2 text-xl font-black text-emerald-600">2,850 DT</p></div>
                    <div class="rounded-2xl bg-red-50 p-4"><p class="text-sm font-bold text-slate-500">Depenses</p><p class="mt-2 text-xl font-black text-red-600">1,804 DT</p></div>
                    <div class="rounded-2xl bg-blue-50 p-4"><p class="text-sm font-bold text-slate-500">Epargne</p><p class="mt-2 text-xl font-black text-blue-600">1,046 DT</p></div>
                </div>
            </div>
        </section>

        <section class="mx-auto w-full max-w-md">
            <div class="mb-8 text-center lg:hidden">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 via-blue-600 to-cyan-400 text-white shadow-lg shadow-blue-500/25">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 17V9m6 8V5m6 12v-6" /></svg>
                    </span>
                    <span class="text-2xl font-black tracking-tight">BudgetCollab</span>
                </a>
            </div>

            <div class="rounded-[2rem] border border-white bg-white/90 p-8 shadow-2xl shadow-blue-200/60 backdrop-blur">
                <div class="mb-8">
                    <p class="text-sm font-extrabold uppercase tracking-wide text-blue-600">Connexion</p>
                    <h2 class="mt-2 text-3xl font-black tracking-tight">Bienvenue</h2>
                    <p class="mt-2 text-slate-500">Connectez-vous a votre espace financier.</p>
                </div>

                @if(session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-bold text-slate-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-bold text-slate-700">Mot de passe</label>
                        <input type="password" name="password" id="password" required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 @error('password') border-red-500 @enderror">
                        
                               @error('password')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-4">
                        <label class="flex items-center text-sm font-semibold text-slate-600">
                            <input type="checkbox" name="remember" class="rounded border-blue-200 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2">Se souvenir de moi</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-sm font-bold text-blue-600 hover:text-violet-600">Mot de passe oublie ?</a>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-violet-600 px-5 py-3 font-extrabold text-white shadow-lg shadow-blue-500/25 hover:from-blue-500 hover:to-violet-500">
                        Se connecter
                    </button>
                </form>

                <div class="my-7 flex items-center gap-3 text-sm text-slate-400">
                    <span class="h-px flex-1 bg-blue-100"></span>
                    Ou continuer avec
                    <span class="h-px flex-1 bg-blue-100"></span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('social.redirect', 'google') }}" class="rounded-xl border border-blue-100 bg-white px-4 py-3 text-center font-bold text-slate-700 shadow-sm hover:bg-blue-50">Google</a>
                    <a href="{{ route('social.redirect', 'github') }}" class="rounded-xl border border-blue-100 bg-white px-4 py-3 text-center font-bold text-slate-700 shadow-sm hover:bg-blue-50">GitHub</a>
                </div>
            </div>

            <p class="mt-6 text-center text-slate-600">
                Vous n'avez pas de compte ?
                <a href="{{ route('register') }}" class="font-extrabold text-blue-600 hover:text-violet-600">Inscrivez-vous ici</a>
            </p>
        </section>
    </main>
</body>
</html>
