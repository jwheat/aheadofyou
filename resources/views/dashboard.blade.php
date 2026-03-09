@extends('layouts.app')
@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-500 mt-1">Welcome back, {{ auth()->user()->name }}</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="text-sm font-medium text-gray-500">Total Leaderboards</div>
        <div class="text-3xl font-bold text-gray-900 mt-1">{{ $leaderboards->count() }}</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="text-sm font-medium text-gray-500">Total Entries</div>
        <div class="text-3xl font-bold text-gray-900 mt-1">{{ $totalEntries }}</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="text-sm font-medium text-gray-500">Company</div>
        <div class="text-3xl font-bold text-gray-900 mt-1">{{ $company->name }}</div>
    </div>
</div>

<div class="flex items-center justify-between mb-4">
    <h2 class="text-lg font-semibold text-gray-900">Your Leaderboards</h2>
    <a href="{{ route('leaderboards.create') }}"
       class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition-opacity">
        New Leaderboard
    </a>
</div>

@if($leaderboards->isEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <p class="text-gray-500">No leaderboards yet. Create your first one to get started.</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($leaderboards as $leaderboard)
            <a href="{{ route('leaderboards.show', $leaderboard) }}"
               class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow block">
                <h3 class="font-semibold text-gray-900">{{ $leaderboard->name }}</h3>
                @if($leaderboard->description)
                    <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $leaderboard->description }}</p>
                @endif
                <div class="flex items-center space-x-4 mt-3 text-xs text-gray-400">
                    <span>{{ $leaderboard->entries_count }} entries</span>
                    <span>{{ $leaderboard->sort_direction === 'desc' ? 'Highest first' : 'Lowest first' }}</span>
                    @if($leaderboard->unit)
                        <span>{{ $leaderboard->unit }}</span>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection
