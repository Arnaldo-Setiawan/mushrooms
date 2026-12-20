<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MushroomdleGame extends Model
{
    protected $fillable = ['user_id', 'mode', 'game_key', 'target_id', 'guesses', 'solved_at'];

    protected $casts = [
        'target_id' => 'integer',
        'guesses' => 'array',
        'solved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function target(): BelongsTo
    {
        return $this->belongsTo(Mushroom::class, 'target_id');
    }

    public function isSolved(): bool
    {
        return $this->solved_at !== null;
    }

    public function guessCount(): int
    {
        return count($this->guesses ?? []);
    }

    /** The calendar date of a daily game, taken from its "daily.YYYY-MM-DD" key. */
    public function dailyDate(): ?string
    {
        return $this->mode === 'daily' ? substr($this->game_key, strlen('daily.')) : null;
    }
}
