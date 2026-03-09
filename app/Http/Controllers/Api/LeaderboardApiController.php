<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Leaderboard;
use Illuminate\Http\Request;

class LeaderboardApiController extends Controller
{
    public function index(Request $request)
    {
        $leaderboards = $request->user()->company
            ->leaderboards()
            ->withCount('entries')
            ->get();

        return response()->json(['data' => $leaderboards]);
    }

    public function show(Request $request, Leaderboard $leaderboard)
    {
        if ($leaderboard->company_id !== $request->user()->company_id) {
            return response()->json(['message' => 'Not found.'], 404);
        }

        $leaderboard->load(['entries' => function ($query) use ($leaderboard) {
            $query->orderBy('score', $leaderboard->sort_direction);
        }]);

        return response()->json(['data' => $leaderboard]);
    }

    public function addEntry(Request $request, Leaderboard $leaderboard)
    {
        if ($leaderboard->company_id !== $request->user()->company_id) {
            return response()->json(['message' => 'Not found.'], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'score' => 'required|numeric',
            'metadata' => 'nullable|array',
        ]);

        $entry = $leaderboard->entries()->create($validated);

        return response()->json(['data' => $entry], 201);
    }
}
