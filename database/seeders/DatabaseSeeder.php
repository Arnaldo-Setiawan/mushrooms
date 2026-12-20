<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // The seeders truncate tables that other tables point at. SQLite doesn't
        // mind, but MySQL refuses unless foreign key checks are off.
        Schema::disableForeignKeyConstraints();

        try {
            $this->call([
                MushroomSeeder::class,
                CapSeeder::class,
                GillSeeder::class,
                StemSeeder::class,
                VeilSeeder::class,
                RingSeeder::class,
                DefaultAccountsSeeder::class,
            ]);
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}
