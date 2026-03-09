@extends('layouts.public')
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">{{ $leaderboard->name }}</h1>
    @if($leaderboard->description)
        <p class="text-gray-500 mt-1">{{ $leaderboard->description }}</p>
    @endif
    <div class="flex items-center space-x-4 mt-2 text-sm text-gray-400">
        <span>{{ $entries->total() }} participants</span>
        @if($leaderboard->unit)
            <span>Measured in {{ $leaderboard->unit }}</span>
        @endif
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    @if($entries->isEmpty())
        <div class="p-12 text-center text-gray-500">
            No entries on this leaderboard yet.
        </div>
    @else
        <table class="w-full">
            <thead class="bg-secondary text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider w-16">Rank</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider">Score</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($entries as $index => $entry)
                    @php $rank = $entries->firstItem() + $index; @endphp
                    <tr class="{{ $rank <= 3 ? 'bg-accent/5' : '' }}">
                        <td class="px-6 py-4 text-sm font-bold {{ $rank <= 3 ? 'text-accent' : 'text-gray-400' }}">
                            @if($rank === 1) <span class="text-lg">1</span>
                            @elseif($rank === 2) <span class="text-base">2</span>
                            @elseif($rank === 3) <span class="text-base">3</span>
                            @else {{ $rank }}
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $entry->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900 text-right font-mono">
                            {{ number_format($entry->score, 2) }}{{ $leaderboard->unit ? ' ' . $leaderboard->unit : '' }}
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
