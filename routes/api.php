<?php

use App\Http\Controllers\Api\LeaderboardApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/leaderboards', [LeaderboardApiController::class, 'index']);
    Route::get('/leaderboards/{leaderboard}', [LeaderboardApiController::class, 'show']);
    Route::post('/leaderboards/{leaderboard}/entries', [LeaderboardApiController::class, 'addEntry']);
});
