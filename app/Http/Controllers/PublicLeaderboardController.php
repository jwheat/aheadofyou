<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Leaderboard;

class PublicLeaderboardController extends Controller
{
    public function show(Company $company, string $leaderboardSlug)
    {
        $leaderboard = $company->leaderboards()
            ->where('slug', $leaderboardSlug)
            ->where('is_public', true)
            ->firstOrFail();

        $entries = $leaderboard->rankedEntries()->paginate(50);

        return view('public.leaderboard', compact('company', 'leaderboard', 'entries'));
    }
}
