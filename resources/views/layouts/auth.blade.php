<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'BudgetCollab' }}</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy:       #1b2d4f;
            --navy-dark:  #142240;
            --navy-light: #243d63;
            --green:      #2d8a4e;
            --green-dark: #226b3c;
            --accent:     #e8f4ff;
            --surface:    #ffffff;
            --bg:         #f4f6f9;
            --muted:      #8094ae;
            --border:     #dde3ed;
            --text:       #1b2d4f;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1, h2, h3, .brand-name {
            font-family: 'Sora', sans-serif;
        }
    </style>
</head>
<body>

    @yield('content')

</body>
</html>
