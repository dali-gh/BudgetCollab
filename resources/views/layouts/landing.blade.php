<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BudgetCollab — Gérez votre budget ensemble')</title>
 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
 
    @vite(['resources/css/app.css', 'resources/js/app.js'])
 
    <style>
        body                      { font-family: 'DM Sans', sans-serif; }
        h1,h2,h3,h4,.font-display { font-family: 'Sora', sans-serif; }
 
        @keyframes float {
            0%,100% { transform: translateY(0); }
            50%     { transform: translateY(-7px); }
        }
        .animate-float        { animation: float 4s ease-in-out infinite; }
        .animate-float-delay  { animation: float 4s ease-in-out 2s infinite; }
    </style>
 
    @stack('styles')
</head>
<body class="bg-white text-[#1a1a2e] antialiased">
 
    <x-landing.navbar />
 
    <main>
        <x-landing.hero />
        <x-landing.features />
        <x-landing.lifestyle />
        <x-landing.cta />
    </main>
 
    <x-landing.footer />
 
    @stack('scripts')
</body>
</html>