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
