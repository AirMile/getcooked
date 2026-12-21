# GetCooked

A full-stack recipe platform built with Laravel. Users write, share and save recipes; an admin reviews submissions before they go public.

> **School project** for the CMGT programme at Rotterdam University of Applied Sciences (2025).

![Browse page with recipe cards](docs/screenshots/browse.webp)

## Features

- **Recipes**: ingredients, preparation steps, servings, cooking time and an optional photo
- **Approval flow**: submit a recipe for review, then an admin approves it or rejects it with a reason
- **Verified users**: publish directly, without review
- **Search and filters**: by difficulty, cooking time, meal type, cuisine and dietary tags
- **Likes and dislikes**, with the share of likes shown on each recipe
- **Collection**: your own and saved recipes in one place
- **Notifications** when a recipe is approved, rejected or removed by an admin
- **Admin panel**: review pending recipes and manage users

<details>
<summary>More screenshots</summary>

![Admin overview of pending recipes](docs/screenshots/pending.webp)

![Recipe detail with ingredients and steps](docs/screenshots/recipe.webp)

</details>

## Tech stack

Laravel 12, Blade, Tailwind CSS, Alpine.js, SQLite and Vite. Authentication is based on Laravel Breeze.

## Getting started

You need PHP 8.3 or 8.4 (with the SQLite, DOM, mbstring and XML extensions), Composer and Node.js 20.19+ or 22.12+. The locked dependencies do not install on PHP 8.5.

```bash
git clone https://github.com/AirMile/getcooked.git
cd getcooked
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open [localhost:8000](http://localhost:8000). The seeder creates local demo accounts, listed in [TEST_ACCOUNTS.md](TEST_ACCOUNTS.md). Never use them on a public server.

## Known issues

- With the demo data, the meal type, cuisine and dietary tag filters return no results.
- Demo recipes with dietary tags give an error on their detail page.

## Documentation

- [Architecture](docs/architecture.md)
- [Entity relationship diagram](docs/erd.mmd)
- [User stories](docs/user-stories.md): the original plan, not all of it was built
- [Changelog](docs/changelog.md)
