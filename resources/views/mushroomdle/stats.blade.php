<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mushroomdle stats</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/mushroomdle.css'])
</head>

<body>
    @include('components.navbar')

    <main class="game">
        <header class="banner">
            <h1>YOUR STATS</h1>
            <p>{{ auth()->user()->name }}'s Mushroomdle progress</p>
        </header>

        <nav class="toolbar" aria-label="Mushroomdle">
            <strong>
                @if ($stats['daily']['solved_today'])
                    Today's mushroom found
                @else
                    Today's mushroom not found yet
                @endif
            </strong>
            <div class="toolbar-actions">
                <a href="{{ route('mushroomdle.index', ['mode' => 'daily']) }}">Daily</a>
                <a href="{{ route('mushroomdle.index', ['mode' => 'infinite']) }}">Infinite</a>
                <a href="{{ route('mushroomdle.stats') }}" class="active">Stats</a>
            </div>
        </nav>

        <h2 class="stats-heading">Daily</h2>
        <section class="stat-grid" aria-label="Daily stats">
            <div class="stat"><span class="stat-value">{{ $stats['daily']['current_streak'] }}</span><span class="stat-label">Current streak</span></div>
            <div class="stat"><span class="stat-value">{{ $stats['daily']['max_streak'] }}</span><span class="stat-label">Best streak</span></div>
            <div class="stat"><span class="stat-value">{{ $stats['daily']['played'] }}</span><span class="stat-label">Played</span></div>
            <div class="stat"><span class="stat-value">{{ $stats['daily']['win_rate'] }}%</span><span class="stat-label">Solved</span></div>
            <div class="stat"><span class="stat-value">{{ $stats['daily']['average_guesses'] ?? '–' }}</span><span class="stat-label">Avg. guesses</span></div>
        </section>

        <h2 class="stats-heading">Infinite</h2>
        <section class="stat-grid" aria-label="Infinite stats">
            <div class="stat"><span class="stat-value">{{ $stats['infinite']['solved'] }}</span><span class="stat-label">Solved</span></div>
            <div class="stat"><span class="stat-value">{{ $stats['infinite']['played'] }}</span><span class="stat-label">Played</span></div>
            <div class="stat"><span class="stat-value">{{ $stats['infinite']['average_guesses'] ?? '–' }}</span><span class="stat-label">Avg. guesses</span></div>
            <div class="stat"><span class="stat-value">{{ $stats['infinite']['best'] ?? '–' }}</span><span class="stat-label">Fewest guesses</span></div>
        </section>

        <h2 class="stats-heading">Guess distribution</h2>
        @php($maxBucket = max(1, max($stats['distribution'])))
        <section class="distribution" aria-label="Number of guesses needed for solved games">
            @foreach ($stats['distribution'] as $guesses => $count)
                <div class="distribution-row">
                    <span class="distribution-label">{{ $guesses }}{{ $guesses === $distributionCap ? '+' : '' }}</span>
                    <span class="distribution-track">
                        <span class="distribution-bar" style="width: {{ max(4, $count / $maxBucket * 100) }}%">{{ $count }}</span>
                    </span>
                </div>
            @endforeach
        </section>

        <h2 class="stats-heading">Recent games</h2>
        @if ($stats['recent']->isEmpty())
            <p class="empty">No games yet. <a href="{{ route('mushroomdle.index') }}">Play today's Mushroomdle</a>.</p>
        @else
            <div class="table-wrap">
                <table class="history">
                    <thead>
                        <tr>
                            <th scope="col">Game</th>
                            <th scope="col">Mushroom</th>
                            <th scope="col">Guesses</th>
                            <th scope="col">Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stats['recent'] as $game)
                            <tr>
                                <td>{{ $game->mode === 'daily' ? 'Daily ' . \Illuminate\Support\Carbon::parse($game->dailyDate())->format('j M Y') : 'Infinite' }}</td>
                                <td>
                                    @if ($game->isSolved())
                                        {{ $game->target?->name ?? 'Removed mushroom' }}
                                    @else
                                        <span class="muted">Hidden until solved</span>
                                    @endif
                                </td>
                                <td>{{ $game->guessCount() }}</td>
                                <td><span class="pill {{ $game->isSolved() ? 'pill-solved' : 'pill-open' }}">{{ $game->isSolved() ? 'Solved' : 'In progress' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>
</body>

</html>
