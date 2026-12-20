<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Some Wikimedia thumbnail links are over 255 characters, which MySQL rejects.
    public function up(): void
    {
        Schema::table('mushrooms', function (Blueprint $table) {
            $table->text('image_link')->change();
        });
    }

    public function down(): void
    {
        Schema::table('mushrooms', function (Blueprint $table) {
            $table->string('image_link')->change();
        });
    }
};
