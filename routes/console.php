<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:make-admin {email}', function (string $email) {
    $user = \App\Models\User::where('email', $email)->first();

    if (! $user) {
        $this->error("No account found for {$email}. Register on the site first.");

        return 1;
    }

    $user->forceFill(['role' => \App\Models\User::ROLE_ADMIN])->save();
    $this->info("{$user->name} is now an admin.");
})->purpose('Give an existing account the admin role');

Artisan::command('app:seed-if-empty', function () {
    if (\App\Models\Mushroom::withTrashed()->exists()) {
        $this->info('Mushroom data already present, skipping seed.');

        return;
    }

    $this->call('db:seed', ['--force' => true]);
})->purpose('Seed the mushroom data, but only on an empty database (safe to run on every deploy)');

Artisan::command('app:deploy', function () {
    $this->call('migrate', ['--force' => true]);
    $this->call('app:seed-if-empty');
    $this->call('db:seed', ['--class' => 'DefaultAccountsSeeder', '--force' => true]);
    $this->info('Deploy tasks finished.');
})->purpose('Run on every deploy: migrate, load mushroom data if empty, ensure the default accounts exist');
