<?php

namespace App\Http\Controllers;

use App\Models\Mushroom;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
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
        $request->session()->put($this->sessionKey($mode), $game);

        return redirect()->route('mushroomdle.index', ['mode' => $mode]);
    }

    public function newGame(Request $request): RedirectResponse
    {
        $request->validate(['mode' => ['required', 'in:infinite']]);

        $key = $this->sessionKey('infinite');
        $previousGame = $request->session()->get($key, []);
        $previousTarget = $previousGame['target_id'] ?? null;
        $query = Mushroom::query();

        if ($previousTarget !== null && Mushroom::whereKey($previousTarget)->exists() && Mushroom::count() > 1) {
            $query->where('id', '!=', $previousTarget);
        }

        $targetId = $query->inRandomOrder()->value('id');

        abort_if($targetId === null, 503, 'No mushrooms are available to play Mushroomdle.');

        $request->session()->put($key, [
            'target_id' => $targetId,
            'guesses' => [],
        ]);

        return redirect()->route('mushroomdle.index', ['mode' => 'infinite']);
    }

    private function gameState(Request $request, string $mode, Collection $mushrooms): array
    {
        $key = $this->sessionKey($mode);
        $state = $request->session()->get($key);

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
            $request->session()->put($key, $state);
        }

        $state['guesses'] = array_values(array_map('intval', $state['guesses'] ?? []));

        return $state;
    }

    private function sessionKey(string $mode): string
    {
        return $mode === 'daily'
            ? 'mushroomdle.daily.'.now()->toDateString()
            : 'mushroomdle.infinite';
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
