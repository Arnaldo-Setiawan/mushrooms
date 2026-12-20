<?php

namespace Tests\Feature;

use App\Models\Mushroom;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MushroomdleTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_game_marks_a_correct_guess_as_solved(): void
    {
        $mushroom = $this->createMushroom();

        $this->get(route('mushroomdle.index', ['mode' => 'daily']))
            ->assertOk()
            ->assertSee('MUSHROOMDLE')
            ->assertSee('Edibility')
            ->assertSee('Spore print');

        $this->post(route('mushroomdle.guess'), [
            'mode' => 'daily',
            'guess' => $mushroom->name,
        ])->assertRedirect(route('mushroomdle.index', ['mode' => 'daily']));

        $this->get(route('mushroomdle.index', ['mode' => 'daily']))
            ->assertOk()
            ->assertSee("You found today's mushroom!")
            ->assertViewHas('guesses', function ($guesses) {
                return count($guesses) === 1
                    && collect($guesses[0]['feedback'])->every(
                        fn (array $feedback) => $feedback['status'] === 'correct'
                    );
            });
    }

    public function test_infinite_mode_starts_a_new_game_after_a_correct_guess(): void
    {
        $this->createMushroom();
        $this->createMushroom();

        $this->get(route('mushroomdle.index', ['mode' => 'infinite']))->assertOk();
        $targetId = $this->app['session.store']->get('mushroomdle.infinite.target_id');
        $target = Mushroom::findOrFail($targetId);

        $this->post(route('mushroomdle.guess'), [
            'mode' => 'infinite',
            'guess' => $target->name,
        ])->assertRedirect(route('mushroomdle.index', ['mode' => 'infinite']));

        $this->get(route('mushroomdle.index', ['mode' => 'infinite']))
            ->assertSee('You found the mushroom!');

        $this->post(route('mushroomdle.new'), ['mode' => 'infinite'])
            ->assertRedirect(route('mushroomdle.index', ['mode' => 'infinite']));

        $this->get(route('mushroomdle.index', ['mode' => 'infinite']))
            ->assertViewHas('guessCount', 0);
    }

    public function test_guess_feedback_marks_exact_arrays_correct_and_partial_arrays_close(): void
    {
        $mushrooms = collect([
            $this->createMushroom([
                'name' => 'Target Mushroom',
                'edibility' => 'p',
                'has_bruises' => true,
                'season' => ['u', 'a'],
                'habitat' => ['d'],
                'spore_print' => ['w'],
            ]),
            $this->createMushroom([
                'name' => 'Guessed Mushroom',
                'edibility' => 'e',
                'has_bruises' => false,
                'season' => ['u'],
                'habitat' => ['g'],
                'spore_print' => ['w'],
            ]),
        ]);
        $targetIndex = (now()->dayOfYear - 1) % $mushrooms->count();
        $guess = $mushrooms[1 - $targetIndex];

        $this->post(route('mushroomdle.guess'), [
            'mode' => 'daily',
            'guess' => $guess->name,
        ])->assertRedirect();

        $this->get(route('mushroomdle.index', ['mode' => 'daily']))
            ->assertViewHas('guesses', function ($guesses) {
                $feedback = $guesses[0]['feedback'];

                return $feedback['edibility']['status'] === 'wrong'
                    && $feedback['bruises']['status'] === 'wrong'
                    && $feedback['season']['status'] === 'close'
                    && $feedback['habitat']['status'] === 'wrong'
                    && $feedback['spore_print']['status'] === 'correct';
            });
    }

    public function test_unknown_mushroom_is_rejected_without_using_a_guess(): void
    {
        $this->createMushroom();

        $this->from(route('mushroomdle.index', ['mode' => 'daily']))
            ->post(route('mushroomdle.guess'), [
                'mode' => 'daily',
                'guess' => 'Not in the database',
            ])
            ->assertRedirect(route('mushroomdle.index', ['mode' => 'daily']))
            ->assertSessionHasErrors('guess');

        $this->get(route('mushroomdle.index', ['mode' => 'daily']))
            ->assertViewHas('guessCount', 0);
    }

    private function createMushroom(array $attributes = []): Mushroom
    {
        static $nextName = 1;

        return Mushroom::create(array_merge([
            'name' => 'Test Mushroom '.$nextName++,
            'image_link' => 'https://example.test/mushroom.jpg',
            'wikipedia_link' => 'https://example.test/mushroom',
            'genus_name' => 'Test',
            'specific_name' => 'mushroom',
            'book_name' => 'Test Mushroom',
            'edibility' => 'e',
            'edibility_notes' => 'Test notes',
            'poisonous' => 'n',
            'has_bruises' => false,
            'spore_print' => ['w'],
            'habitat' => ['d'],
            'season' => ['a'],
            'enrichable' => false,
        ], $attributes));
    }
}
