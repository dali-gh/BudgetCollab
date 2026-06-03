<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lien généré - BudgetCollab</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-3">Lien de réinitialisation généré</h1>
            <p class="text-gray-600 mb-5">
                En local, l'application affiche directement le lien au lieu d'envoyer un email.
            </p>
            <a href="{{ $resetUrl }}" class="block break-all rounded-lg bg-blue-50 border border-blue-100 px-4 py-3 text-blue-950 hover:underline">
                {{ $resetUrl }}
            </a>
            <a href="{{ route('login') }}" class="mt-6 inline-block text-sm font-semibold text-blue-950 hover:underline">Retour connexion</a>
        </div>
    </div>
</body>
</html>
