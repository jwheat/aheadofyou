<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Leaderboard' }} - {{ $company->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-primary: {{ $company->primary_color }};
            --color-secondary: {{ $company->secondary_color }};
            --color-accent: {{ $company->accent_color }};
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-primary shadow-sm">
        <div class="max-w-4xl mx-auto px-4 py-4">
            <span class="text-white font-bold text-xl">{{ $company->name }}</span>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto py-8 px-4">
        @yield('content')
    </main>

    <footer class="text-center py-6 text-gray-400 text-xs">
        Powered by Ahead of You
    </footer>
</body>
</html>
