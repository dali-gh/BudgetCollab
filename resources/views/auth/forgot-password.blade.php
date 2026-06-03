<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - BudgetCollab</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-950 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold text-white">B</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Réinitialiser le mot de passe</h1>
                <p class="text-gray-600 mt-2">Entrez votre email pour générer un lien de réinitialisation local.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8">
                @if(isset($errors) && $errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-950">
                    </div>
                    <button class="w-full bg-blue-950 text-white py-2 rounded-lg font-semibold hover:bg-blue-900">
                        Générer le lien
                    </button>
                </form>
            </div>

            <p class="text-center mt-6">
                <a href="{{ route('login') }}" class="text-blue-950 font-semibold hover:underline">Retour à la connexion</a>
            </p>
        </div>
    </div>
</body>
</html>
