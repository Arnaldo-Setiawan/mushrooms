<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mushroom_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->json('gill_attachment');
            $table->json('gill_spacing');
            $table->json('gill_color');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gills');
    }
};
