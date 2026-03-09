<?php

namespace App\Http\Controllers;

use App\Models\Leaderboard;
use App\Models\LeaderboardEntry;
use Illuminate\Http\Request;

class LeaderboardEntryController extends Controller
{
    public function store(Request $request, Leaderboard $leaderboard)
    {
        if ($leaderboard->company_id !== $request->user()->company_id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'score' => 'required|numeric',
        ]);

        $leaderboard->entries()->create($validated);

        return redirect()->route('leaderboards.show', $leaderboard)
            ->with('success', 'Entry added successfully.');
    }

    public function destroy(Request $request, LeaderboardEntry $entry)
    {
        if ($entry->leaderboard->company_id !== $request->user()->company_id) {
            abort(404);
        }

        $leaderboardId = $entry->leaderboard_id;
        $entry->delete();

        return redirect()->route('leaderboards.show', $leaderboardId)
            ->with('success', 'Entry removed successfully.');
    }
}
