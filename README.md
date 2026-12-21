# Mushroom Encyclopedia

A Laravel web app for browsing mushroom information and playing **Mushroomdle**, a daily mushroom-guessing game. Administrators can create, edit, and delete mushroom records.

## Problem Statement

Identifying mushrooms is hard. Information is scattered across field guides and websites, and it is rarely organised by the physical traits people actually see in the field, such as cap, gills, stem, veil, and ring. Beginners have no single place to look up a species, compare features, and learn them in an engaging way. Misidentification can also be dangerous.

## Solution

The Mushroom Encyclopedia gathers mushroom data in one searchable catalogue. Each species has a detail page and can be filtered by its morphological features. Mushroomdle makes learning the features fun: players guess the mystery mushroom and get feedback on how close each guess is. Role-based access means only administrators can change the catalogue, so the data stays trustworthy.

> This app is for education only. Never eat a wild mushroom based on information from this app.

## Features

- **Mushroom catalogue**: browse all mushrooms with a detail page for each species.
- **Search and filtering**: find mushrooms by name and by cap, gill, stem, veil, and ring characteristics.
- **Mushroomdle**: a guessing game with two modes.
  - *Daily*: one mystery mushroom per day.
  - *Infinite*: start new games as often as you like.
- **Mushroomdle stats**: logged-in players can see their game history and statistics.
- **Authentication**: register, log in, and log out. Registration always creates a regular user, and role changes are never accepted from the form.
- **Role-based access**: regular users browse and play. Admins also create, edit, and delete mushrooms (including cap, gill, stem, veil, and ring details).
- **Seeded data**: the mushroom data is imported from JSON files in `database/data`.

## Test Accounts

Create these accounts by running the seeder (see below).

| Role  | Email                   | Password     |
|-------|-------------------------|--------------|
| Admin | `admin@mushrooms.com`   | `admin123`   |
| User  | `reguser@mushrooms.com` | `reguser123` |

Running the seeder again resets these accounts to the values above. Change or remove them before any production deployment.

## Tech Stack

- **Backend:** PHP 8.4+, Laravel 11
- **Authentication:** Laravel session auth, `laravel/ui`, and a custom admin middleware
- **Database:** SQLite by default (MySQL also works)
- **Frontend:** Blade templates, Bootstrap 5, Tailwind CSS, Sass, and vanilla JavaScript, built with Vite
- **Testing:** PHPUnit 11
- **Deployment:** Railway (`railway.json`)

## How to Run Locally

### Prerequisites

- PHP 8.4 or newer with the SQLite extension
- Composer
- Node.js and npm

### Steps

1. Install the PHP dependencies:

   ```sh
   composer install
   ```

2. Set up the environment file and generate an app key:

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env`.

3. Create the SQLite database file (the default `DB_CONNECTION=sqlite`):

   ```sh
   touch database/database.sqlite
   ```

   On Windows PowerShell, use `New-Item database/database.sqlite -ItemType File`. To use MySQL instead, set the `DB_*` values in `.env`.

4. Run the migrations and seed the mushroom data and test accounts:

   ```sh
   php artisan migrate --seed
   ```

5. Install the frontend dependencies and build the assets:

   ```sh
   npm install
   npm run build
   ```

   For development with hot reload, run `npm run dev` in a separate terminal.

6. Start the app:

   ```sh
   php artisan serve
   ```

7. Open <http://localhost:8000> and log in with a test account.

## Tests

```sh
php artisan test
```
