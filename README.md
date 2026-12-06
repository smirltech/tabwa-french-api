# Tabwa-French API

Backend for the Tabwa–French community dictionary app
([smirltech/tabwa-french](https://github.com/smirltech/tabwa-french)).
It stores words, translations, word types, contributors and pronunciation audio.

## Stack

- PHP 8.2+ and Laravel 12
- MySQL in production (SQLite works for local development and tests)

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_* in .env, then:
php artisan migrate --seed
php artisan serve
```

Run the tests with `php vendor/bin/phpunit`.

## Configuration

- `DEPLOY_SECRET`: secret for the `/git-deploy` hook. Call it as
  `/git-deploy?secret=...` or with an `X-Deploy-Secret` header. Leave it empty to
  turn the hook off.
- `MAIL_*`: used for password reset codes and admin notifications.

## API overview

Public: `GET /api/words`, `GET /api/words/{id}`, `GET /api/types`, `GET /api/users`,
`POST /api/login`, `POST /api/register`, password reset routes.

Needs `Authorization: Bearer <token>` (from login): creating, editing and deleting
words and translations, `POST /api/audio_add`, `POST /api/edituser`, `POST /api/editpass`.
