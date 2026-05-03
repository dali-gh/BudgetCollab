<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'MonBudget') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
    <h1>edited to push into the github</h1>

    <x-landing.alert-banner />
    <x-landing.navbar />

    <main>
        <x-landing.hero-section />
        <x-landing.features-grid />
        <x-landing.how-it-works />
    </main>

    <x-landing.footer />

</body>
</html>