# JobNest

Arabic-first (RTL) job board built with Laravel, Livewire, Flux UI, and Filament. Seekers find and apply for jobs, employers post jobs and manage applicants, and admins manage the platform.

## Run locally

Requirements: PHP 8.3+, Composer, Node.js 20+.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. The seeder creates the demo data and accounts.

Shortcut: `composer setup` runs the steps above (it uses pnpm).

## Demo accounts

| Role     | Email                | Password |
| -------- | -------------------- | -------- |
| Seeker   | seeker@example.com   | password |
| Employer | employer@example.com | password |
| Admin    | admin@example.com    | password |

Admin panel: http://127.0.0.1:8000/admin — it asks you to set up two-factor authentication on first sign-in.

## Notes

- Email is not sent. Password-reset links are written to `storage/logs/laravel.log`, and notifications appear inside the app.
- Run all checks with `composer test`.
