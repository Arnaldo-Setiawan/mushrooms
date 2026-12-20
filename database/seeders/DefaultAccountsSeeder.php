<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DefaultAccountsSeeder extends Seeder
{
    /**
     * Creates the two built-in accounts. Safe to run on every deploy: accounts
     * are matched by email, so nothing is duplicated, and the name, password
     * and role are reset to the values below each time.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'user1', 'email' => 'admin@mushrooms.com', 'password' => 'admin123', 'role' => User::ROLE_ADMIN],
            ['name' => 'user2', 'email' => 'reguser@mushrooms.com', 'password' => 'reguser123', 'role' => User::ROLE_USER],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);
            $user->forceFill($account)->save(); // password is hashed by the model's cast
        }
    }
}
