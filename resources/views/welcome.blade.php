<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ahead of You - Multi-Tenant Leaderboards</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <span class="font-bold text-xl text-gray-900">Ahead of You</span>
                <div class="space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-medium text-sm">Sign In</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-20 px-4 text-center">
        <h1 class="text-5xl font-bold text-gray-900 mb-6">Create leaderboards<br>for anything.</h1>
        <p class="text-xl text-gray-500 mb-10 max-w-2xl mx-auto">
            Build, customize, and share leaderboards with your team. Connect via API to score data from any source. Brand it with your company colors.
        </p>
        <div class="space-x-4">
            @auth
                <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors inline-block">Go to Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-blue-700 transition-colors inline-block">Start Free</a>
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-medium inline-block px-4 py-3">Sign In</a>
            @endauth
        </div>

        <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="text-2xl mb-3 text-blue-600 font-bold">#1</div>
                <h3 class="font-semibold text-gray-900 mb-2">Multi-Tenant</h3>
                <p class="text-gray-500 text-sm">Each company gets their own isolated workspace with unlimited leaderboards.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="text-2xl mb-3 text-blue-600 font-bold">API</div>
                <h3 class="font-semibold text-gray-900 mb-2">API-First</h3>
                <p class="text-gray-500 text-sm">Submit scores via REST API with token authentication. Connect any 3rd party system.</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="text-2xl mb-3 text-blue-600 font-bold">...</div>
                <h3 class="font-semibold text-gray-900 mb-2">Custom Themes</h3>
                <p class="text-gray-500 text-sm">Brand your leaderboards with your company colors. Share public links with your audience.</p>
            </div>
        </div>
    </div>
</body>
</html>
