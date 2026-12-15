<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mushroomdle</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Arial, Helvetica, sans-serif;
            color: #24292f;
            background: #f7f8fa;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 18px;
        }

        .game {
            width: min(1016px, 100%);
            margin: 0 auto;
        }

        .banner {
            padding: 22px 24px;
            border-radius: 9px;
            background: #542c13;
            color: #fff;
        }

        .banner h1 {
            margin: 0;
            font-size: clamp(25px, 5vw, 34px);
            letter-spacing: .3px;
        }

        .banner p {
            margin: 5px 0 0;
            color: #d7e1dc;
            font-size: 13px;
            text-transform: uppercase;
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 16px 0;
            padding: 9px 12px;
            border: 1px solid #d9dde2;
            border-radius: 6px;
            background: #fff;
            color: #65717c;
        }

        .toolbar strong {
            color: #66717b;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .toolbar a,
        .toolbar summary {
            display: inline-flex;
            min-height: 32px;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            border: 1px solid #abb3bb;
            border-radius: 4px;
            color: #66717b;
            text-decoration: none;
            cursor: pointer;
        }

        .toolbar a.active {
            border-color: #198754;
            background: #198754;
            color: #fff;
        }

        .help {
            position: relative;
        }

        .help p {
            position: absolute;
            z-index: 1;
            right: 0;
            width: 250px;
            margin: 6px 0;
            padding: 12px;
            border: 1px solid #d9dde2;
            border-radius: 6px;
            background: white;
            box-shadow: 0 4px 16px #0002;
            color: #40474f;
            font-size: 14px;
            line-height: 1.5;
        }

        .prompt {
            margin: 18px 0 8px;
            font-weight: 700;
        }

        .guess-form {
            display: flex;
            gap: 8px;
        }

        .guess-control {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .guess-form input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d9dde2;
            border-radius: 8px;
            font: inherit;
            font-size: 18px;
        }

        .suggestions {
            position: absolute;
            z-index: 20;
            top: calc(100% + 6px);
            right: 0;
            left: 0;
            max-height: min(320px, 42vh);
            overflow-y: auto;
            overscroll-behavior: contain;
            border: 1px solid #d9dde2;
            border-radius: 7px;
            background: #fff;
            box-shadow: 0 8px 22px #0003;
            scrollbar-gutter: stable;
        }

        .suggestions.opens-up {
            top: auto;
            bottom: calc(100% + 6px);
        }

        .suggestions[hidden],
        .suggestion[hidden],
        .suggestions-empty[hidden] {
            display: none;
        }

        .suggestion {
            display: flex;
            width: 100%;
            min-height: 38px;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 8px 12px;
            border: 0;
            border-bottom: 1px solid #edf0f2;
            border-radius: 0;
            background: #fff;
            color: #24292f;
            font-size: 14px;
            text-align: left;
        }

        .suggestion:hover,
        .suggestion[aria-selected="true"] {
            background: #e9f4ef;
        }

        .suggestion small {
            color: #6d7780;
            font-size: 12px;
            font-style: italic;
            font-weight: 400;
            text-align: right;
        }

        .suggestions-empty {
            margin: 0;
            padding: 12px;
            color: #69747e;
            font-size: 14px;
        }

        button {
            padding: 0 22px;
            border: 0;
            border-radius: 8px;
            background: #228b5a;
            color: #fff;
            font: inherit;
            font-size: 17px;
            cursor: pointer;
        }

        button:disabled {
            background: #8ebba5;
            cursor: not-allowed;
        }

        .error {
            margin: 8px 0 0;
            color: #b42332;
        }

        .table-wrap {
            margin-top: 20px;
            overflow-x: auto;
        }

        .guesses {
            width: 100%;
            min-width: 800px;
            border-collapse: separate;
            border-spacing: 7px;
            table-layout: fixed;
        }

        .guesses th {
            padding: 0 8px 2px;
            color: #59636d;
            font-size: 13px;
            text-align: center;
            text-transform: uppercase;
        }

        .guesses th:first-child {
            width: 25%;
            text-align: left;
        }

        .guesses td {
            height: 75px;
            padding: 10px;
            border-radius: 8px;
            background: #d93648;
            color: white;
            font-size: 15px;
            font-weight: 700;
            text-align: center;
        }

        .guesses td.is-correct {
            background: #198754;
        }

        .guesses td.is-close {
            background: #e4a900;
        }

        .guesses td.empty {
            height: 56px;
            background: transparent;
            color: #69747e;
            font-weight: 400;
            text-align: center;
        }

        .guesses td.mushroom-cell {
            text-align: left;
        }

        .mushroom-info {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .mushroom-info img {
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            border-radius: 5px;
            object-fit: cover;
        }

        .mushroom-info small {
            display: block;
            margin-top: 3px;
            font-size: 12px;
            font-style: italic;
            font-weight: 400;
        }

        .result {
            margin-top: 18px;
            padding: 14px;
            border-radius: 7px;
            background: #e6f4ec;
            color: #17653f;
            font-weight: 700;
            text-align: center;
        }

        .new-game {
            display: block;
            min-height: 42px;
            margin: 12px auto;
        }

        .empty {
            padding: 24px;
            color: #69747e;
            text-align: center;
        }

        .footer {
            margin-top: 18px;
            color: #77818b;
            font-size: 13px;
            text-align: center;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px 10px;
            }

            .banner {
                padding: 18px;
            }

            .toolbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .guess-form {
                flex-direction: column;
            }

            .guess-form button {
                min-height: 44px;
            }
        }
    </style>
</head>

<body>

    <main class="game">
        <header class="banner">
            <h1>MUSHROOMDLE</h1>
            <p>Daily fungus. Guess the mystery mushroom</p>
        </header>

        <nav class="toolbar" aria-label="Game modes">
            <strong>
                {{ $mode === 'daily' ? 'Daily #' . $dayNumber : 'Infinite' }}
                &bull; Guesses: {{ $guessCount }}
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

        <footer class="footer">{{ $mushrooms->count() }} mushrooms in database &bull; New daily mushroom at midnight</footer>
    </main>
    <script>
        const guessInput = document.getElementById('mushroom-guess');
        const suggestionList = document.getElementById('mushroom-suggestions');
        const suggestionOptions = Array.from(suggestionList.querySelectorAll('[role="option"]'));
        const noSuggestions = suggestionList.querySelector('.suggestions-empty');
        let activeOptionIndex = -1;

        function closeSuggestions() {
            suggestionList.hidden = true;
            suggestionList.classList.remove('opens-up');
            guessInput.setAttribute('aria-expanded', 'false');
            guessInput.removeAttribute('aria-activedescendant');
            activeOptionIndex = -1;
            suggestionOptions.forEach((option) => option.setAttribute('aria-selected', 'false'));
        }

        function positionSuggestions() {
            if (suggestionList.hidden) {
                return;
            }

            const inputBounds = guessInput.getBoundingClientRect();
            const maxHeight = Math.min(320, window.innerHeight * 0.42);
            const spaceBelow = window.innerHeight - inputBounds.bottom - 12;
            const spaceAbove = inputBounds.top - 12;
            const openAbove = spaceBelow < Math.min(maxHeight, 180) && spaceAbove > spaceBelow;
            const availableSpace = openAbove ? spaceAbove : spaceBelow;

            suggestionList.style.maxHeight = `${Math.max(60, Math.min(maxHeight, availableSpace))}px`;
            suggestionList.classList.toggle('opens-up', openAbove);
        }

        function updateSuggestions() {
            const query = guessInput.value.trim().toLocaleLowerCase();
            let visibleCount = 0;

            suggestionOptions.forEach((option) => {
                const matches = option.dataset.search.includes(query);
                option.hidden = !matches;
                option.setAttribute('aria-selected', 'false');
                visibleCount += matches ? 1 : 0;
            });

            noSuggestions.hidden = visibleCount > 0;
            suggestionList.hidden = false;
            guessInput.setAttribute('aria-expanded', 'true');
            guessInput.removeAttribute('aria-activedescendant');
            activeOptionIndex = -1;
            positionSuggestions();
        }

        function selectSuggestion(option) {
            guessInput.value = option.dataset.value;
            closeSuggestions();
            guessInput.focus();
        }

        function moveActiveOption(direction) {
            const visibleOptions = suggestionOptions.filter((option) => !option.hidden);
            if (visibleOptions.length === 0) {
                return;
            }

            activeOptionIndex = Math.max(0, Math.min(
                visibleOptions.length - 1,
                activeOptionIndex + direction
            ));

            const activeOption = visibleOptions[activeOptionIndex];
            suggestionOptions.forEach((option) => option.setAttribute('aria-selected', 'false'));
            activeOption.setAttribute('aria-selected', 'true');
            guessInput.setAttribute('aria-activedescendant', activeOption.id);
            activeOption.scrollIntoView({ block: 'nearest' });
        }

        guessInput.addEventListener('focus', updateSuggestions);
        guessInput.addEventListener('input', updateSuggestions);
        guessInput.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();
                if (suggestionList.hidden) {
                    updateSuggestions();
                }
                moveActiveOption(event.key === 'ArrowDown' ? 1 : -1);
            } else if (event.key === 'Enter' && activeOptionIndex >= 0) {
                const visibleOptions = suggestionOptions.filter((option) => !option.hidden);
                if (visibleOptions[activeOptionIndex]) {
                    event.preventDefault();
                    selectSuggestion(visibleOptions[activeOptionIndex]);
                }
            } else if (event.key === 'Escape') {
                closeSuggestions();
            }
        });

        suggestionList.addEventListener('click', (event) => {
            const option = event.target.closest('[role="option"]');
            if (option) {
                selectSuggestion(option);
            }
        });

        document.addEventListener('pointerdown', (event) => {
            if (!event.target.closest('.guess-control')) {
                closeSuggestions();
            }
        });

        guessInput.addEventListener('blur', () => {
            window.setTimeout(() => {
                if (!suggestionList.matches(':hover')) {
                    closeSuggestions();
                }
            }, 120);
        });

        window.addEventListener('resize', positionSuggestions);
        window.addEventListener('scroll', positionSuggestions, true);
    </script>
</body>

</html>
