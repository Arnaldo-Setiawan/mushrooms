<?php

namespace App\Services;

use App\Models\MushroomdleGame;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class MushroomdleStats
{
    /** Guess counts above this are grouped into one "N+" bar. */
    public const DISTRIBUTION_CAP = 10;

    public function forUser(User $user): array
    {
        $games = MushroomdleGame::query()
            ->with('target')
            ->where('user_id', $user->id)
            ->get();

        // A game only counts as played once at least one guess was made.
        $played = $games->filter(fn (MushroomdleGame $game) => $game->guessCount() > 0);
        $daily = $played->where('mode', 'daily');
        $infinite = $played->where('mode', 'infinite');

        $solvedDates = $daily->filter->isSolved()
            ->map->dailyDate()
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return [
            'daily' => $this->summary($daily) + [
                'current_streak' => $this->currentStreak($solvedDates),
                'max_streak' => $this->maxStreak($solvedDates),
                'solved_today' => $solvedDates->contains(now()->toDateString()),
            ],
            'infinite' => $this->summary($infinite),
            'distribution' => $this->distribution($played->filter->isSolved()),
            'recent' => $played->sortByDesc('updated_at')->take(10)->values(),
        ];
    }

    /** Just the current streak, for the small badge on the game page. */
    public function currentStreakForUser(User $user): int
    {
        $dates = MushroomdleGame::query()
            ->where('user_id', $user->id)
            ->where('mode', 'daily')
            ->whereNotNull('solved_at')
            ->pluck('game_key')
            ->map(fn (string $key) => substr($key, strlen('daily.')))
            ->unique()
            ->sort()
            ->values();

        return $this->currentStreak($dates);
    }

    private function summary(Collection $games): array
    {
        $solved = $games->filter->isSolved();

        return [
            'played' => $games->count(),
            'solved' => $solved->count(),
            'win_rate' => $games->isEmpty() ? 0 : (int) round($solved->count() / $games->count() * 100),
            'average_guesses' => $solved->isEmpty() ? null : round($solved->avg(fn ($game) => $game->guessCount()), 1),
            'best' => $solved->isEmpty() ? null : $solved->min(fn ($game) => $game->guessCount()),
        ];
    }

    /**
     * Consecutive solved days ending today. If today isn't solved yet the
     * streak is still alive as long as yesterday was solved.
     */
    private function currentStreak(Collection $solvedDates): int
    {
        $solved = $solvedDates->flip();
        $day = Carbon::today();

        if (! $solved->has($day->toDateString())) {
            $day->subDay();
        }

        $streak = 0;
        while ($solved->has($day->toDateString())) {
            $streak++;
            $day->subDay();
        }

        return $streak;
    }

    private function maxStreak(Collection $sortedDates): int
    {
        $best = 0;
        $run = 0;
        $previous = null;

        foreach ($sortedDates as $date) {
            $current = Carbon::parse($date);
            $run = $previous && $previous->copy()->addDay()->isSameDay($current) ? $run + 1 : 1;
            $best = max($best, $run);
            $previous = $current;
        }

        return $best;
    }

    private function distribution(Collection $solvedGames): array
    {
        $buckets = array_fill(1, self::DISTRIBUTION_CAP, 0);

        foreach ($solvedGames as $game) {
            $buckets[min($game->guessCount(), self::DISTRIBUTION_CAP)]++;
        }

        return $buckets;
    }
}
