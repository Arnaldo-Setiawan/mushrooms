<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mushroomdle_games', function (Blueprint $table) {
            $table->string('mode')->default('daily')->after('user_id');
            $table->timestamp('solved_at')->nullable()->after('guesses');
            $table->index(['user_id', 'mode']);
        });

        // Backfill existing rows: work out the mode and whether they were solved.
        DB::table('mushroomdle_games')->orderBy('id')->each(function ($game) {
            $mode = str_starts_with($game->game_key, 'daily.') ? 'daily' : 'infinite';
            $guesses = array_map('intval', json_decode($game->guesses ?? '[]', true) ?: []);
            $solved = in_array((int) $game->target_id, $guesses, true);

            DB::table('mushroomdle_games')->where('id', $game->id)->update([
                'mode' => $mode,
                // Infinite games now get one row each, so give the old shared row its own key.
                'game_key' => $mode === 'infinite' ? 'infinite.'.$game->id : $game->game_key,
                'solved_at' => $solved ? $game->updated_at : null,
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('mushroomdle_games', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'mode']);
            $table->dropColumn(['mode', 'solved_at']);
        });
    }
};
