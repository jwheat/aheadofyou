@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">{{ $leaderboard->name }}</h1>
        @if($leaderboard->description)
            <p class="text-gray-500 mt-1">{{ $leaderboard->description }}</p>
        @endif
        <div class="flex items-center space-x-4 mt-2 text-sm text-gray-400">
            <span>{{ $leaderboard->sort_direction === 'desc' ? 'Highest first' : 'Lowest first' }}</span>
            @if($leaderboard->unit)
                <span>Unit: {{ $leaderboard->unit }}</span>
            @endif
            @if($leaderboard->is_public)
                <a href="{{ route('public.leaderboard', [$company->slug, $leaderboard->slug]) }}" class="text-primary hover:underline" target="_blank">Public link</a>
            @endif
        </div>
    </div>
    <a href="{{ route('leaderboards.edit', $leaderboard) }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium">Edit</a>
</div>

<!-- Add Entry Form -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <h2 class="text-sm font-semibold text-gray-700 mb-3">Add Entry</h2>
    <form method="POST" action="{{ route('leaderboard-entries.store', $leaderboard) }}" class="flex items-end space-x-4">
        @csrf
        <div class="flex-1">
            <label for="name" class="block text-xs text-gray-500 mb-1">Name</label>
            <input type="text" name="name" id="name" required placeholder="Participant name"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
        </div>
        <div class="w-40">
            <label for="score" class="block text-xs text-gray-500 mb-1">Score {{ $leaderboard->unit ? '(' . $leaderboard->unit . ')' : '' }}</label>
            <input type="number" name="score" id="score" required step="0.01" placeholder="0.00"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border text-sm">
        </div>
        <button type="submit"
            class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition-opacity whitespace-nowrap">
            Add
        </button>
    </form>
</div>

<!-- Entries Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    @if($entries->isEmpty())
        <div class="p-12 text-center text-gray-500">
            No entries yet. Add your first entry above, or use the API to submit data.
        </div>
    @else
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-16">Rank</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($entries as $index => $entry)
                    @php $rank = $entries->firstItem() + $index; @endphp
                    <tr class="{{ $rank <= 3 ? 'bg-accent/5' : '' }}">
                        <td class="px-6 py-4 text-sm font-bold {{ $rank <= 3 ? 'text-accent' : 'text-gray-400' }}">
                            #{{ $rank }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $entry->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900 text-right font-mono">
                            {{ number_format($entry->score, 2) }}{{ $leaderboard->unit ? ' ' . $leaderboard->unit : '' }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('leaderboard-entries.destroy', $entry) }}"
                                  onsubmit="return confirm('Remove this entry?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 text-xs">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-6 py-3 border-t border-gray-100">
            {{ $entries->links() }}
        </div>
    @endif
</div>
@endsection
