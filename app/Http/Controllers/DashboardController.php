<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $company = $request->user()->company;
        $leaderboards = $company->leaderboards()->withCount('entries')->latest()->get();
        $totalEntries = $leaderboards->sum('entries_count');

        return view('dashboard', compact('leaderboards', 'totalEntries'));
    }
}
