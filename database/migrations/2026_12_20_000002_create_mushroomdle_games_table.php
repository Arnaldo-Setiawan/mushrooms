<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mushroomdle_games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // "daily.2026-12-20" for a daily game, "infinite" for the current infinite game.
            $table->string('game_key');
            $table->unsignedBigInteger('target_id');
            $table->json('guesses');
            $table->timestamps();

            $table->unique(['user_id', 'game_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mushroomdle_games');
    }
};
