<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Leaderboard extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'slug',
        'description',
        'sort_direction',
        'unit',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Leaderboard $leaderboard) {
            if (empty($leaderboard->slug)) {
                $leaderboard->slug = Str::slug($leaderboard->name);
                $original = $leaderboard->slug;
                $count = 1;
                while (static::where('company_id', $leaderboard->company_id)
                    ->where('slug', $leaderboard->slug)
                    ->exists()) {
                    $leaderboard->slug = $original . '-' . $count++;
                }
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(LeaderboardEntry::class);
    }

    public function rankedEntries()
    {
        return $this->entries()->orderBy('score', $this->sort_direction);
    }
}
