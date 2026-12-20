<?php

namespace App\Http\Controllers;

use App\Models\Mushroom;
use App\Models\MushroomdleGame;
use App\Services\MushroomdleStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MushroomdleController extends Controller
{
    private const ATTRIBUTE_LABELS = [
        'edibility' => [
            'e' => 'Edible',
            'i' => 'Inedible',
            'p' => 'Poisonous',
        ],
        'season' => [
            's' => 'Spring',
            'u' => 'Summer',
            'a' => 'Autumn',
            'w' => 'Winter',
        ],
        'habitat' => [
            'g' => 'Grasses',
            'l' => 'Leaves',
            'm' => 'Meadows',
            'p' => 'Paths',
            'h' => 'Heaths',
            'u' => 'Urban',
            'w' => 'Waste',
            'd' => 'Woods',
            '?' => 'Indeterminate',
        ],
        'spore_print' => [
            'n' => 'Brown',
            'b' => 'Buff',
            'g' => 'Gray',
            'r' => 'Green',
            'p' => 'Pink',
            'u' => 'Purple',
            'e' => 'Red',
            'w' => 'White',
            'y' => 'Yellow',
            'l' => 'Blue',
            'o' => 'Orange',
            'k' => 'Black',
            'f' => 'None',
            '?' => 'Indeterminate',
        ],
    ];

    public function index(Request $request): View
    {
        $mode = $request->query('mode') === 'infinite' ? 'infinite' : 'daily';
        $mushrooms = Mushroom::query()->orderBy('id')->get();

        abort_if($mushrooms->isEmpty(), 503, 'No mushrooms are available to play Mushroomdle.');

        $game = $this->gameState($request, $mode, $mushrooms);
        $target = Mushroom::findOrFail($game['target_id']);
        $guesses = Mushroom::query()
            ->whereIn('id', $game['guesses'])
            ->get()
            ->keyBy('id');

        $guessRows = collect($game['guesses'])
            ->map(function (int $id) use ($guesses, $target) {
                $mushroom = $guesses->get($id);

                return [
                    'mushroom' => $mushroom,
                    'name_status' => $mushroom && $mushroom->id === $target->id ? 'correct' : 'wrong',
                    'feedback' => $mushroom ? $this->feedback($mushroom, $target) : [],
                ];
            })
            ->filter(fn (array $row) => $row['mushroom'] !== null)
            ->values();

        return view('mushroomdle.index', [
            'mode' => $mode,
            'dayNumber' => now()->dayOfYear,
            'mushrooms' => $mushrooms,
            'guesses' => $guessRows,
            'guessCount' => $guessRows->count(),
            'isSolved' => $guessRows->contains(fn (array $row) => $row['mushroom']->id === $target->id),
            'savesProgress' => $request->user() !== null,
            'streak' => $request->user() ? app(MushroomdleStats::class)->currentStreakForUser($request->user()) : null,
        ]);
    }

    public function stats(Request $request, MushroomdleStats $stats): View
    {
        return view('mushroomdle.stats', [
            'stats' => $stats->forUser($request->user()),
            'distributionCap' => MushroomdleStats::DISTRIBUTION_CAP,
        ]);
    }

    public function guess(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:daily,infinite'],
            'guess' => ['required', 'string', 'max:150'],
        ]);
        $mode = $validated['mode'];
        $mushrooms = Mushroom::query()->orderBy('id')->get();

        abort_if($mushrooms->isEmpty(), 503, 'No mushrooms are available to play Mushroomdle.');

        $game = $this->gameState($request, $mode, $mushrooms);
        $target = Mushroom::findOrFail($game['target_id']);

        if (in_array($target->id, $game['guesses'], true)) {
            return back()->withErrors(['guess' => 'You already found this mushroom.']);
        }

        $guess = Mushroom::query()
            ->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($validated['guess']))])
            ->first();

        if (! $guess) {
            return back()->withErrors(['guess' => 'Choose a mushroom from the database suggestions.'])
                ->withInput();
        }

        if (in_array($guess->id, $game['guesses'], true)) {
            return back()->withErrors(['guess' => 'You already guessed that mushroom.'])
                ->withInput();
        }

        $game['guesses'][] = $guess->id;
        $this->saveState($request, $mode, $game);

        return redirect()->route('mushroomdle.index', ['mode' => $mode]);
    }

    public function newGame(Request $request): RedirectResponse
    {
        $request->validate(['mode' => ['required', 'in:infinite']]);

        $previousGame = $this->loadState($request, 'infinite');
        $previousTarget = $previousGame['target_id'] ?? null;
        $query = Mushroom::query();

        if ($previousTarget !== null && Mushroom::whereKey($previousTarget)->exists() && Mushroom::count() > 1) {
            $query->where('id', '!=', $previousTarget);
        }

        $targetId = $query->inRandomOrder()->value('id');

        abort_if($targetId === null, 503, 'No mushrooms are available to play Mushroomdle.');

        $this->saveState($request, 'infinite', [
            'target_id' => $targetId,
            'guesses' => [],
        ], fresh: true);

        return redirect()->route('mushroomdle.index', ['mode' => 'infinite']);
    }

    private function gameState(Request $request, string $mode, Collection $mushrooms): array
    {
        $state = $this->loadState($request, $mode);

        if ($mode === 'daily') {
            $targetId = $mushrooms[(now()->dayOfYear - 1) % $mushrooms->count()]->id;
        } else {
            $targetId = $state['target_id'] ?? null;
            if ($targetId === null || ! $mushrooms->contains('id', $targetId)) {
                $targetId = $mushrooms->random()->id;
            }
        }

        if (! is_array($state) || ($state['target_id'] ?? null) !== $targetId) {
            $state = ['target_id' => $targetId, 'guesses' => []];
            $this->saveState($request, $mode, $state, fresh: true);
        }

        $state['guesses'] = array_values(array_map('intval', $state['guesses'] ?? []));

        return $state;
    }

    /**
     * Logged-in users keep their games in the database so progress survives
     * logging out or switching devices. Guests only keep it in their session.
     */
    private function loadState(Request $request, string $mode): ?array
    {
        if ($user = $request->user()) {
            $game = $this->currentGame($user->id, $mode);

            return $game ? ['target_id' => $game->target_id, 'guesses' => $game->guesses ?? []] : null;
        }

        return $request->session()->get($this->sessionKey($mode));
    }

    /**
     * $fresh starts a new game. Daily games are one row per day; every infinite
     * game gets its own row so finished ones stay in the player's history.
     */
    private function saveState(Request $request, string $mode, array $state, bool $fresh = false): void
    {
        $state = [
            'target_id' => (int) $state['target_id'],
            'guesses' => array_values(array_map('intval', $state['guesses'] ?? [])),
        ];

        $user = $request->user();

        if (! $user) {
            $request->session()->put($this->sessionKey($mode), $state);

            return;
        }

        $game = $fresh && $mode === 'infinite' ? null : $this->currentGame($user->id, $mode);
        $game ??= new MushroomdleGame([
            'user_id' => $user->id,
            'mode' => $mode,
            'game_key' => $mode === 'daily' ? $this->dailyKey() : 'infinite.'.Str::uuid(),
        ]);

        $solved = in_array($state['target_id'], $state['guesses'], true);
        $game->fill($state);
        $game->solved_at = $solved ? ($game->solved_at ?? now()) : null;
        $game->save();
    }

    private function currentGame(int $userId, string $mode): ?MushroomdleGame
    {
        $query = MushroomdleGame::query()->where('user_id', $userId);

        return $mode === 'daily'
            ? $query->where('game_key', $this->dailyKey())->first()
            : $query->where('mode', 'infinite')->latest('id')->first();
    }

    private function dailyKey(): string
    {
        return 'daily.'.now()->toDateString();
    }

    private function sessionKey(string $mode): string
    {
        return 'mushroomdle.'.($mode === 'daily' ? $this->dailyKey() : 'infinite');
    }

    private function feedback(Mushroom $guess, Mushroom $target): array
    {
        $feedback = [
            'edibility' => $this->compareScalar($guess->edibility, $target->edibility),
            'bruises' => $this->compareScalar($guess->has_bruises, $target->has_bruises),
            'season' => $this->compareList($guess->season, $target->season),
            'habitat' => $this->compareList($guess->habitat, $target->habitat),
            'spore_print' => $this->compareList($guess->spore_print, $target->spore_print),
        ];

        foreach (['edibility', 'season', 'habitat', 'spore_print'] as $attribute) {
            $feedback[$attribute]['value'] = $this->formatAttribute($attribute, $guess->{$attribute});
        }

        $feedback['bruises']['value'] = $guess->has_bruises ? 'Yes' : 'No';

        return $feedback;
    }

    private function compareScalar(mixed $guess, mixed $target): array
    {
        return ['status' => (string) $guess === (string) $target ? 'correct' : 'wrong'];
    }

    private function compareList(?array $guess, ?array $target): array
    {
        $guess = $this->normalizedList($guess);
        $target = $this->normalizedList($target);

        if ($guess === $target) {
            $status = 'correct';
        } elseif (array_intersect($guess, $target) !== []) {
            $status = 'close';
        } else {
            $status = 'wrong';
        }

        return ['status' => $status];
    }

    private function normalizedList(?array $values): array
    {
        $values = array_values(array_unique(array_map('strval', $values ?? [])));
        sort($values);

        return $values;
    }

    private function formatAttribute(string $attribute, mixed $value): string
    {
        $values = is_array($value) ? $value : [$value];
        $labels = self::ATTRIBUTE_LABELS[$attribute] ?? [];

        return collect($values)
            ->map(fn ($item) => $labels[(string) $item] ?? ucfirst((string) $item))
            ->implode(', ');
    }
}
