<?php

namespace App\Http\Controllers;

use App\Models\Leaderboard;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $leaderboards = $request->user()->company
            ->leaderboards()
            ->withCount('entries')
            ->latest()
            ->get();

        return view('leaderboards.index', compact('leaderboards'));
    }

    public function create()
    {
        return view('leaderboards.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'sort_direction' => 'required|in:asc,desc',
            'unit' => 'nullable|string|max:50',
            'is_public' => 'boolean',
        ]);

        $validated['is_public'] = $request->boolean('is_public');

        $request->user()->company->leaderboards()->create($validated);

        return redirect()->route('leaderboards.index')
            ->with('success', 'Leaderboard created successfully.');
    }

    public function show(Request $request, Leaderboard $leaderboard)
    {
        if ($leaderboard->company_id !== $request->user()->company_id) {
            abort(404);
        }

        $entries = $leaderboard->rankedEntries()->paginate(50);

        return view('leaderboards.show', compact('leaderboard', 'entries'));
    }

    public function edit(Request $request, Leaderboard $leaderboard)
    {
        if ($leaderboard->company_id !== $request->user()->company_id) {
            abort(404);
        }

        return view('leaderboards.edit', compact('leaderboard'));
    }

    public function update(Request $request, Leaderboard $leaderboard)
    {
        if ($leaderboard->company_id !== $request->user()->company_id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'sort_direction' => 'required|in:asc,desc',
            'unit' => 'nullable|string|max:50',
            'is_public' => 'boolean',
        ]);

        $validated['is_public'] = $request->boolean('is_public');

        $leaderboard->update($validated);

        return redirect()->route('leaderboards.show', $leaderboard)
            ->with('success', 'Leaderboard updated successfully.');
    }

    public function destroy(Request $request, Leaderboard $leaderboard)
    {
        if ($leaderboard->company_id !== $request->user()->company_id) {
            abort(404);
        }

        $leaderboard->delete();

        return redirect()->route('leaderboards.index')
            ->with('success', 'Leaderboard deleted successfully.');
    }
}
