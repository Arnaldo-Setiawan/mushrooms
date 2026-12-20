<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mushroomdle</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/mushroomdle.css', 'resources/js/mushroomdle.js'])
</head>

<body>
    @include('components.navbar')

    <main class="game">
        <header class="banner">
            <h1>MUSHROOMDLE</h1>
            <p>Daily fungus. Guess the mystery mushroom</p>
        </header>

        <nav class="toolbar" aria-label="Game modes">
            <strong>
                {{ $mode === 'daily' ? 'Daily #' . $dayNumber : 'Infinite' }}
                &bull; Guesses: {{ $guessCount }}
                @if ($streak !== null)
                    &bull; Streak: {{ $streak }} {{ $streak === 1 ? 'day' : 'days' }}
                @endif
            </strong>
            <div class="toolbar-actions">
                <details class="help">
                    <summary aria-label="How to play">?</summary>
                    <p>Guess a mushroom from the database. Green means the detail matches, yellow means some values match, and red means it does not. Keep guessing until every detail is green.</p>
                </details>
                <a href="{{ route('mushroomdle.index', ['mode' => 'daily']) }}"
                   class="{{ $mode === 'daily' ? 'active' : '' }}">Daily</a>
                <a href="{{ route('mushroomdle.index', ['mode' => 'infinite']) }}"
                   class="{{ $mode === 'infinite' ? 'active' : '' }}">Infinite</a>
                @auth
                    <a href="{{ route('mushroomdle.stats') }}">Stats</a>
                @endauth
            </div>
        </nav>

        <p class="prompt">Type any mushroom to start...</p>
        <form class="guess-form" method="POST" action="{{ route('mushroomdle.guess') }}">
            @csrf
            <input type="hidden" name="mode" value="{{ $mode }}">
            <div class="guess-control">
                <input
                    id="mushroom-guess"
                    type="text"
                    name="guess"
                    value="{{ old('guess') }}"
                    placeholder="Search mushrooms... (e.g. Fly Agaric)"
                    autocomplete="off"
                    role="combobox"
                    aria-autocomplete="list"
                    aria-expanded="false"
                    aria-controls="mushroom-suggestions"
                    required
                    aria-label="Guess a mushroom"
                    {{ $isSolved ? 'disabled' : '' }}>
                <div id="mushroom-suggestions" class="suggestions" role="listbox" aria-label="Mushroom suggestions" hidden>
                    @foreach ($mushrooms as $mushroom)
                        <div
                            id="mushroom-option-{{ $mushroom->id }}"
                            class="suggestion"
                            role="option"
                            aria-selected="false"
                            data-value="{{ $mushroom->name }}"
                            data-search="{{ mb_strtolower($mushroom->name . ' ' . $mushroom->genus_name . ' ' . $mushroom->specific_name) }}">
                            <span>{{ $mushroom->name }}</span>
                            <small>{{ $mushroom->genus_name }} {{ $mushroom->specific_name }}</small>
                        </div>
                    @endforeach
                    <p class="suggestions-empty" role="status" hidden>No mushrooms found.</p>
                </div>
            </div>
            <button type="submit" {{ $isSolved ? 'disabled' : '' }}>Guess</button>
        </form>

        @error('guess')
            <p class="error" role="alert">{{ $message }}</p>
        @enderror

        @if ($isSolved)
            <div class="result" role="status">
                {{ $mode === 'daily' ? "You found today's mushroom!" : 'You found the mushroom!' }}
                @if ($savesProgress)
                    <a href="{{ route('mushroomdle.stats') }}">See your stats</a>
                @endif
            </div>
            @if ($mode === 'infinite')
                <form method="POST" action="{{ route('mushroomdle.new') }}">
                    @csrf
                    <input type="hidden" name="mode" value="infinite">
                    <button class="new-game" type="submit">Next mushroom</button>
                </form>
            @endif
        @endif

        <div class="table-wrap">
            <table class="guesses">
                <thead>
                    <tr>
                        <th scope="col">Mushroom</th>
                        <th scope="col">Edibility</th>
                        <th scope="col">Bruises</th>
                        <th scope="col">Season</th>
                        <th scope="col">Habitat</th>
                        <th scope="col">Spore print</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($guesses->isNotEmpty())
                        @foreach ($guesses as $row)
                            @php($mushroom = $row['mushroom'])
                            <tr>
                                <td class="mushroom-cell is-{{ $row['name_status'] }}">
                                    <div class="mushroom-info">
                                        @if ($mushroom->image_link)
                                            <img src="{{ $mushroom->image_link }}" alt="" loading="lazy">
                                        @endif
                                        <span>
                                            {{ $mushroom->name }}
                                            <small>{{ $mushroom->genus_name }}</small>
                                        </span>
                                    </div>
                                </td>
                                @foreach (['edibility', 'bruises', 'season', 'habitat', 'spore_print'] as $attribute)
                                    @php($cell = $row['feedback'][$attribute])
                                    <td class="is-{{ $cell['status'] }}" aria-label="{{ ucfirst($cell['status']) }}: {{ $cell['value'] }}">
                                        {{ $cell['value'] }} {{ $cell['status'] === 'correct' ? '✓' : ($cell['status'] === 'close' ? '~' : '×') }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @else
                        <tr><td class="empty" colspan="6">Your guesses will appear here.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>

        @unless ($savesProgress)
            <p class="footer"><a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">register</a> to save your progress.</p>
        @endunless

        <footer class="footer">{{ $mushrooms->count() }} mushrooms in database &bull; New daily mushroom at midnight</footer>
    </main>

</body>

</html>
