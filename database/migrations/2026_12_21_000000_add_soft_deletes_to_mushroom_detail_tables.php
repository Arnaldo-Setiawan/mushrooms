<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = ['caps', 'gills', 'stems', 'veils', 'rings'];

    // The create_* migrations were edited to add softDeletes after they had
    // already run on some databases, so those databases never got the column.
    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (! Schema::hasColumn($table, 'deleted_at')) {
                Schema::table($table, fn (Blueprint $t) => $t->softDeletes());
            }
        }
    }

    public function down(): void
    {
        // Left in place: the original create_* migrations define this column.
    }
};
