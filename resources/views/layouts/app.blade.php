<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Dashboard' }} - Ahead of You</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(isset($company))
    <style>
        :root {
            --color-primary: {{ $company->primary_color }};
            --color-secondary: {{ $company->secondary_color }};
            --color-accent: {{ $company->accent_color }};
        }
    </style>
    @endif
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-primary shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="text-white font-bold text-xl">Ahead of You</a>
                    <a href="{{ route('dashboard') }}" class="text-blue-100 hover:text-white text-sm font-medium">Dashboard</a>
                    <a href="{{ route('leaderboards.index') }}" class="text-blue-100 hover:text-white text-sm font-medium">Leaderboards</a>
                    <a href="{{ route('settings.edit') }}" class="text-blue-100 hover:text-white text-sm font-medium">Settings</a>
                    <a href="{{ route('api-tokens.index') }}" class="text-blue-100 hover:text-white text-sm font-medium">API Tokens</a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-blue-100 text-sm">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-blue-100 hover:text-white text-sm font-medium">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 p-4 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-red-800 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
