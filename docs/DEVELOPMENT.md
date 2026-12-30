# Development Setup

## Prerequisites

- PHP 8.2+ with Laravel-required extensions and `ext-zip` (for DOCX generation)
- Composer
- Node.js and npm
- SQLite (default) or another Laravel-supported database

## Local Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan db:seed --class=CurriculumSeeder
php artisan storage:link
npm install
npm run build
php artisan serve
```

On Windows, create the SQLite file with `type nul > database\database.sqlite` or `New-Item database\database.sqlite`.

Set at least the following in `.env` for AI features:

```dotenv
ANTHROPIC_API_KEY=your-own-key
OPENAI_API_KEY=your-own-key   # optional, voice transcription only
```

Do not copy production credentials into a local or public environment.

## Useful Commands

| Task | Command |
|---|---|
| Run all tests | `php artisan test` or `vendor/bin/pest` |
| Run a single test file | `vendor/bin/pest tests/Feature/AiTutorAnthropicTest.php` |
| Format PHP | `vendor/bin/pint` |
| Run Vite dev server | `npm run dev` |
| Build frontend assets | `npm run build` |
| Run server, queue, logs, and Vite together | `composer run dev` |
| Generate game questions from console | `php artisan games:generate-questions` |

Tests use the in-memory SQLite database and array/sync drivers configured in `phpunit.xml`. AI provider calls are faked with `Http::fake()`, so tests do not need real API keys or network access.

## Environment Notes

- `.env.example` is a template only. It contains no real credentials.
- `SESSION_SECURE_COOKIE` should be `true` in production over HTTPS and can stay `false` for local HTTP development.
- Laravel defaults to SQLite for local development. For MySQL/PostgreSQL, configure `DB_*` values in `.env`.
- The default `DatabaseSeeder` creates a demo user (`test@example.com`). Do not run it in production.
- `CurriculumSeeder` provides the curriculum content required by AI game question generation.
- The approved tutor knowledge base lives in the `knowledge_documents` table and is not included in this repository. Populate it with approved content before relying on retrieval.
- The private workbook seeders import local JSON question banks under `database/seeders/data/` that are excluded from Git. When those files are unavailable, the seeders skip safely with a warning; they are not required for the core application to run.

## Public Repository Hygiene

Before staging or committing, check that no sensitive or proprietary files are included:

- Never commit `.env`, `.env.*` (other than `.env.example`), API keys, tokens, or database credentials.
- Keep `vendor/`, `node_modules/`, `public/build/`, `bootstrap/cache/*.php`, and test caches out of Git.
- Keep `storage/app/*`, `storage/logs/*`, and `storage/framework/*` out of Git. These contain uploaded files, private reports, imports (textbooks, workbooks, manuals), caches, sessions, and logs.
- Keep local databases (`database/*.sqlite*`, `/laravel`) and SQL exports (`curriculum_data.sql`) out of Git.
- Keep proprietary workbook question banks (`database/seeders/data/workbook-*.json`) out of Git.
- Keep `private-backup/` and local diagnostic scripts such as `public/dns-test.php` out of Git.

These paths are listed in `.gitignore`. Review `git status` carefully before the first commit and before every push.

## Verification

After making changes:

1. Check PHP syntax with `php -l <file>` or run `vendor/bin/pint --test`.
2. Run relevant tests, for example:
   - `vendor/bin/pest tests/Feature/AiTutorAnthropicTest.php`
   - `vendor/bin/pest tests/Feature/AiTutorVoiceTest.php`
   - `vendor/bin/pest tests/Feature/Time/TimeInterpretationTest.php`
3. Run `npm run build` if frontend assets changed.
