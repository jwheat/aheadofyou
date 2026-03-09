@extends('layouts.app')
@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">API Tokens</h1>

    @if(session('token'))
        <div class="mb-6 rounded-lg bg-blue-50 border border-blue-200 p-4">
            <p class="text-sm font-medium text-blue-900 mb-2">Your new API token (copy it now):</p>
            <code class="block bg-white rounded px-3 py-2 text-sm font-mono text-blue-800 border border-blue-200 break-all select-all">{{ session('token') }}</code>
        </div>
    @endif

    <!-- Create Token -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Create New Token</h2>
        <form method="POST" action="{{ route('api-tokens.store') }}" class="flex items-end space-x-4">
            @csrf
            <div class="flex-1">
                <label for="token_name" class="block text-xs text-gray-500 mb-1">Token Name</label>
                <input type="text" name="token_name" id="token_name" required placeholder="e.g., Production API"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
            </div>
            <button type="submit"
                class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition-opacity whitespace-nowrap">
                Create Token
            </button>
        </form>
    </div>

    <!-- Existing Tokens -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-sm font-semibold text-gray-700">Existing Tokens</h2>
        </div>
        @if($tokens->isEmpty())
            <div class="p-8 text-center text-gray-500 text-sm">
                No API tokens yet.
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach($tokens as $token)
                    <li class="px-6 py-4 flex items-center justify-between">
                        <div>
                            <span class="text-sm font-medium text-gray-900">{{ $token->name }}</span>
                            <span class="text-xs text-gray-400 ml-2">Created {{ $token->created_at->diffForHumans() }}</span>
                        </div>
                        <form method="POST" action="{{ route('api-tokens.destroy', $token->id) }}"
                              onsubmit="return confirm('Revoke this token?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-medium">Revoke</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <!-- API Usage Documentation -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">API Usage</h2>
        <div class="space-y-4 text-sm text-gray-600">
            <div>
                <p class="font-medium text-gray-700">List leaderboards:</p>
                <code class="block bg-gray-50 rounded px-3 py-2 mt-1 text-xs font-mono">GET /api/leaderboards</code>
            </div>
            <div>
                <p class="font-medium text-gray-700">Get leaderboard with entries:</p>
                <code class="block bg-gray-50 rounded px-3 py-2 mt-1 text-xs font-mono">GET /api/leaderboards/{id}</code>
            </div>
            <div>
                <p class="font-medium text-gray-700">Add entry to leaderboard:</p>
                <code class="block bg-gray-50 rounded px-3 py-2 mt-1 text-xs font-mono">POST /api/leaderboards/{id}/entries</code>
                <code class="block bg-gray-50 rounded px-3 py-2 mt-1 text-xs font-mono">Body: { "name": "Player Name", "score": 100, "metadata": {} }</code>
            </div>
            <div>
                <p class="font-medium text-gray-700">Authentication header:</p>
                <code class="block bg-gray-50 rounded px-3 py-2 mt-1 text-xs font-mono">Authorization: Bearer YOUR_TOKEN</code>
            </div>
        </div>
    </div>
</div>
@endsection
