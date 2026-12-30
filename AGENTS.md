# AGENTS.md

## Stack

- Laravel 12 (PHP ^8.2), Livewire 3 + Volt, Tailwind CSS 3, Vite 6
- Auth via Breeze; roles/permissions appear to use admin middleware (`app/Http/Middleware/...` referenced as `admin` in routes)
- Tests: Pest 4 + Pest Laravel plugin (phpunit config points to `tests/Unit`, `tests/Feature`)

## Key Commands

From `composer.json`:

- Install deps: `composer install`
- Dev server + queue + logs + vite (concurrently): `composer run dev`  
  Equivalent runs: `php artisan serve`, `php artisan queue:listen --tries=1`, `php artisan pail --timeout=0`, `npm run dev`
- Post-install/autoload helpers are defined (key generate, sqlite touch, migrate) but not critical for day-to-day

From `package.json`:

- Dev: `npm run dev` (vite)
- Build: `npm run build`

Tests (Pest/PHPUnit):

- Run all: `vendor/bin/pest` or `./vendor/bin/pest` (Windows `vendor\bin\pest.bat`)
- Run unit only: `vendor/bin/pest tests/Unit`
- Run feature only: `vendor/bin/pest tests/Feature`
- Filter by name: `vendor/bin/pest --filter=TestName`
- Run single file: `vendor/bin/pest tests/Feature/ExampleTest.php`
- PHPunit equivalent also works via config; Pest is used.

Lint/format (if present):

- Pint configured in dev deps (`laravel/pint`) — run `vendor/bin/pint` to format. Not referenced in composer scripts; use as needed.

## Setup Notes

- `.env.example` exists; copy to `.env` and set keys. `composer post-root-package-install` copies if missing.
- DB defaults in `phpunit.xml` for testing: `APP_ENV=testing`, `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`, `SESSION_DRIVER=array`, `MAIL_MAILER=array`, DB left commented (tests may use sqlite memory or default from env). Check local `.env` if running feature tests against real DB.
- `database/database.sqlite` may be created by post-create script; migrations exist under `database/migrations/`.
- Curriculum data: `curriculum_data.sql` in repo root (large SQL) — likely seed data for curriculum tables.

## Architecture (repo-specific)

- **Games**: `app/Http/Controllers/CalculatorDetectiveController.php` drives Calculator Detective flow (start/generate questions via `App\GameQuestionGenerator`, create `GameSession` + `GameSessionQuestion`, answer/next/replay). Models: `GameQuestion`, `GameSession`, `GameSessionQuestion`, `GameChallenge`. Routes under `/games/*` (auth required).
- **Curriculum**: `App\Models\{CurriculumSubject,CurriculumLevel,CurriculumStrand,CurriculumContent}` with migrations creating those tables and `game_questions` linked via `curriculum_content_id`. Questions can be curriculum-aligned.
- **AI Tutor**: `AiTutorController`, route `POST /ai-tutor/ask` (auth), view `ai-tutor`. `KnowledgeDocument` model + migration.
- **E-commerce/Admin**: `CheckoutController`, `AdminOrderController`, `AdminDashboardController`, `Order` model. Admin routes protected by `admin` middleware.
- **Auth**: Breeze scaffolding present (`routes/auth.php` required), `app/Http/Controllers/Auth/*` structure implied.
- **Frontend**: `resources/views/` (Blade), Livewire components likely under `app/Livewire/` or Volt (`resources/views/livewire/` / `routes` using Volt). Check `livewire/volt` in deps.

## Gotchas

- Routes use inline closures in places (e.g. `/`, `/checkout`, `/bulk-orders`, `/ai-tutor` view, `/dashboard`, `/profile`, `/time`, `/about`, `/games`) and controller actions elsewhere — follow existing style when editing.
- `CalculatorDetectiveController` does heavy DB transactions when creating sessions/questions and shuffles/reuses questions on replay; watch for session state stored in `session()` keys like `calculator_detective.game_session_id` and `calculator_detective.current_question_index`.
- Testing env disables external services (array drivers) — if adding features that hit mail/queue/cache externally, adjust or use fakes/mocks.
- The working copy is not currently a Git repository. Do not initialise Git, commit or push without explicit approval from the project owner.
- Windows paths/line endings are fine; use repo-relative paths in commands.

### Public Repository Hygiene

- This repository is being prepared as a public GitHub showcase. Never commit `.env`, API keys, database credentials, logs, local databases, private reports, uploaded media, textbook/workbook source files or proprietary workbook question banks.
- The following are intentionally ignored and must stay out of version control: `.env*` (except `.env.example`), `storage/app/*`, `storage/logs/*`, `storage/framework/*`, `database/*.sqlite*`, `/laravel`, `/curriculum_data.sql`, `/private-backup/`, and `/database/seeders/data/workbook-*.json`.
- The CalMathics knowledge base (`knowledge_documents` table) is populated from private data and is not seeded by this repository. See `docs/AI_ARCHITECTURE.md` and `docs/DEVELOPMENT.md`.

## CalMathics Development Rules

### Project Identity

- This is CalMathics V2, the Mathematics educational technology platform.
- Preserve the existing CalMathics identity and functionality unless the user specifically requests a change.
- The main brand colours are CalMathics Blue and Gold.
- The interface should look modern, clean, professional, educational and polished.
- Avoid generic Laravel/Breeze-looking interfaces.

### Development Approach

- Before changing code, inspect the existing implementation and understand how the relevant feature currently works.
- Make the smallest appropriate set of changes needed to complete the requested task.
- Do not modify unrelated files or features.
- Do not remove working functionality unless explicitly instructed.
- When changing an existing feature, preserve existing routes, database relationships and functionality unless the task requires otherwise.
- Prefer extending existing components and services over creating duplicate implementations.
- After making changes, check for syntax errors and run relevant tests or build commands where practical.

### Frontend and UI

- Build attractive, responsive interfaces for desktop, tablet and mobile.
- Use the existing CalMathics visual style consistently.
- Avoid excessive decoration, oversized headings, unnecessary cards and excessive spacing.
- Keep interfaces compact and easy for students and teachers to use.
- Maintain good alignment, spacing, typography and visual hierarchy.
- Mobile layouts must be deliberately designed, not simply allowed to collapse from desktop layouts.
- Do not introduce a new visual style when an existing CalMathics page already establishes the appropriate design pattern.
- Game pages should maintain the approved Calculator Detective-style interface unless the user specifically requests a different design.
- Logged-in game pages should retain the compact user area with the user's name, Profile and Logout.

### Mathematics and Calculator Features

- Mathematical expressions must render correctly and clearly.
- Use MathJax or the project's existing mathematical rendering approach where appropriate.
- Calculator-style numbers, symbols, fractions, powers, roots, trigonometric notation and other mathematical expressions must be visually readable.
- Do not replace mathematical notation with plain text when proper mathematical rendering is available.
- Calculator interfaces should feel like real calculator interfaces where appropriate.
- Ensure mathematical symbols and expressions remain readable on mobile devices.
- Preserve WASSCE/Ghana curriculum context when developing educational content or calculator features.

### Games

- Games must be functional, not merely visual mockups.
- Question generation, scoring, answers, sessions, replay and challenge functionality must continue working after UI changes.
- Questions should be concise and appropriate for students.
- Game questions should reflect the intended learning areas rather than repeatedly testing only one area unless explicitly requested.
- Challenge links and sharing functionality should be preserved when present.
- A game advertised on the Games page should be accessible from that page unless explicitly marked as unavailable.

### Laravel

- Follow Laravel 12 conventions and the existing project architecture.
- Use existing controllers, models, services, middleware and routes where appropriate.
- Do not introduce unnecessary packages.
- Do not change authentication, roles or permissions unless explicitly requested.
- Be careful with database transactions and session state, especially in game functionality.
- Keep sensitive keys and credentials out of source files.

### Before Completing a Task

- Inspect the relevant files before editing.
- Explain briefly what you intend to change when the task is substantial.
- After editing, verify the affected functionality.
- If something cannot be verified, state that clearly rather than claiming it works.
- Report the files changed and any tests or commands run.
