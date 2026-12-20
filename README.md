# Mushroom encyclopedia

A Laravel mushroom encyclopedia where visitors can browse mushroom information and play Mushroomdle. Registered accounts have guest access by default; administrators can create, edit, and delete mushroom records.

## Run locally

1. Install PHP/Composer dependencies with `composer install`.
2. Copy `.env.example` to `.env`, configure the database, and run `php artisan key:generate`.
3. Run `php artisan migrate`.
4. Install frontend dependencies with `npm install` and build assets with `npm run build`.
5. Start the app with `php artisan serve`.
6. Open the URL shown by Artisan.

## Accounts and access

- Register through the app to create a guest account. Guests can browse mushroom information and play Mushroomdle.
- Register a second account to use as the administrator, then promote it locally:

  ```sh
  php artisan tinker
  ```

  ```php
  User::where('email', 'admin@example.test')->update(['role' => 'admin']);
  ```

- Log in with that account to manage mushrooms. Registration always creates a guest; role changes are not accepted from the registration form.

## Tests

Run the feature tests with `php artisan test`.
