<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - BudgetCollab</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_12%_18%,#ede9fe_0,#f8fbff_30%,transparent_55%),radial-gradient(circle_at_88%_12%,#dbeafe_0,#f8fbff_34%,transparent_58%)] text-slate-950">
    @php($errors = $errors ?? new \Illuminate\Support\ViewErrorBag)

    <main class="mx-auto grid min-h-screen max-w-6xl items-center gap-10 px-5 py-10 lg:grid-cols-[0.9fr_1.1fr]">
        <section class="hidden lg:block">
            <a href="{{ route('home') }}" class="mb-12 inline-flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 via-blue-600 to-cyan-400 text-white shadow-lg shadow-blue-500/25">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 17V9m6 8V5m6 12v-6" /></svg>
                </span>
                <span class="text-2xl font-black tracking-tight">BudgetCollab</span>
            </a>

            <h1 class="max-w-xl text-5xl font-black leading-tight tracking-tight">Creez votre compte et commencez simplement.</h1>
            <p class="mt-6 max-w-lg text-lg leading-8 text-slate-600">Votre compte sera envoye a l administrateur pour approbation avant la premiere connexion.</p>

            <div class="mt-10 grid max-w-xl grid-cols-2 gap-4">
                @foreach(['Budget partage', 'Alertes depenses', 'Validation admin', 'Analyses claires'] as $item)
                    <div class="rounded-2xl border border-white bg-white/80 p-5 font-extrabold shadow-lg shadow-blue-100/60">{{ $item }}</div>
                @endforeach
            </div>
        </section>

        <section class="mx-auto w-full max-w-md">
            <div class="rounded-[2rem] border border-white bg-white/90 p-8 shadow-2xl shadow-blue-200/60 backdrop-blur">
                <div class="mb-8">
                    <a href="{{ route('home') }}" class="mb-6 inline-flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 via-blue-600 to-cyan-400 text-white shadow-lg shadow-blue-500/25">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M6 17V9m6 8V5m6 12v-6" /></svg>
                        </span>
                        <span class="text-xl font-black tracking-tight">BudgetCollab</span>
                    </a>
                    <p class="text-sm font-extrabold uppercase tracking-wide text-blue-600">Inscription</p>
                    <h2 class="mt-2 text-3xl font-black tracking-tight">Nouveau compte</h2>
                    <p class="mt-2 text-slate-500">Remplissez vos informations pour demander l acces.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-bold text-slate-700">Nom</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 @error('name') border-red-500 @enderror">
                        @error('name')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-bold text-slate-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 @error('email') border-red-500 @enderror">
                        @error('email')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-bold text-slate-700">Mot de passe</label>
                        <input type="password" name="password" id="password" required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100 @error('password') border-red-500 @enderror">
                        @error('password')<p class="mt-2 text-sm text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-bold text-slate-700">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               class="w-full rounded-xl border border-blue-100 bg-blue-50/50 px-4 py-3 outline-none transition focus:border-blue-400 focus:ring-4 focus:ring-blue-100">
                    </div>

                    <label class="flex items-start text-sm font-semibold text-slate-600">
                        <input type="checkbox" name="terms" required class="mt-1 rounded border-blue-200 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2">J'accepte les conditions d'utilisation et la politique de confidentialite</span>
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-violet-600 px-5 py-3 font-extrabold text-white shadow-lg shadow-blue-500/25 hover:from-blue-500 hover:to-violet-500">
                        Creer un compte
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
                Vous avez deja un compte ?
                <a href="{{ route('login') }}" class="font-extrabold text-blue-600 hover:text-violet-600">Connectez-vous</a>
            </p>
        </section>
    </main>
</body>
</html>
