@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Leaderboards</h1>
    <a href="{{ route('leaderboards.create') }}"
       class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition-opacity">
        New Leaderboard
    </a>
</div>

@if($leaderboards->isEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
        <p class="text-gray-500 mb-4">You haven't created any leaderboards yet.</p>
        <a href="{{ route('leaderboards.create') }}" class="text-primary hover:underline font-medium">Create your first leaderboard</a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($leaderboards as $leaderboard)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-start justify-between">
                    <h3 class="font-semibold text-gray-900">{{ $leaderboard->name }}</h3>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('leaderboards.edit', $leaderboard) }}" class="text-gray-400 hover:text-gray-600 text-sm">Edit</a>
                    </div>
                </div>
                @if($leaderboard->description)
                    <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $leaderboard->description }}</p>
                @endif
                <div class="flex items-center space-x-4 mt-3 text-xs text-gray-400">
                    <span>{{ $leaderboard->entries_count }} entries</span>
                    <span>{{ $leaderboard->sort_direction === 'desc' ? 'Highest first' : 'Lowest first' }}</span>
                    @if($leaderboard->is_public)
                        <span class="text-green-500">Public</span>
                    @else
                        <span class="text-gray-400">Private</span>
                    @endif
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <a href="{{ route('leaderboards.show', $leaderboard) }}" class="text-primary hover:underline text-sm font-medium">View Leaderboard</a>
                    @if($leaderboard->is_public)
                        <span class="mx-2 text-gray-300">|</span>
                        <a href="{{ route('public.leaderboard', [$company->slug, $leaderboard->slug]) }}" class="text-gray-400 hover:text-gray-600 text-sm" target="_blank">Public Link</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
