# CalMathics AI

CalMathics AI is a Laravel web application that helps Ghanaian Senior High School (SHS) students master the **991ES Plus scientific calculator** for WASSCE Mathematics. It combines an AI tutor ("Sir Akpa"), curriculum-aligned calculator games, a peer-learning space, and a TiME (Technology-Integrated Mathematics Education) assessment and reporting module.

This repository is a sanitised public snapshot of the CalMathics platform prepared for the OpenAI Foundation Fellowship application. Proprietary curriculum files, workbook question banks, private reports, uploaded media, local databases, logs, and credentials are intentionally excluded.

## Purpose

Many students use scientific calculators for examinations without being taught the correct calculator procedures. CalMathics addresses that gap by:

- Teaching calculator procedures step by step, with clear mathematics underneath.
- Keeping the AI tutor focused on the 991ES Plus rather than acting as a general-purpose chatbot.
- Aligning game questions with the Ghanaian mathematics curriculum and WASSCE-style work.
- Helping schools and programme teams interpret assessment data responsibly.

## Implemented Features

### AI Tutor — Sir Akpa

- Text questions up to 2,000 characters.
- Optional photo of a question (JPG, JPEG, PNG, or WebP, up to 8 MB), sent to the model with the tutor request.
- Optional voice-note transcription through OpenAI Whisper, which fills the composer with text; transcription is only enabled when `OPENAI_API_KEY` is configured.
- Keyword retrieval over an approved `knowledge_documents` knowledge base (see [AI Architecture](#ai-architecture)).
- Responses returned as plain text plus structured segments. Calculator button markers (`[BUTTON:shift]`, etc.) render as calculator key images; LaTeX is rendered with MathJax.
- Source topics used for the answer are returned to the UI.
- Auth- and phone-verification-protected routes with per-minute and per-day rate limits.
- Graceful error responses when the AI provider is not configured or unavailable.

### AI Game Question Generation

- Generates game question batches from the curriculum database via the Anthropic Messages API.
- Supports Calculator Detective, Chief Examiner, and the key-entry games (Find the Key, Calculator Race, Calculator Keyboard).
- Uses Anthropic tool use with a JSON schema to request structured questions, then validates and normalises options, correct answers, curriculum content IDs, and button sequences.
- Randomises answer positions so the correct answer is not tied to a fixed option.
- Can also be run from the console with `php artisan games:generate-questions`.

### TiME Assessment and Reporting

- School and training-session management, teacher pre/post questionnaires, anonymous student paper-survey entry, and programme/school reports (PDF and DOCX).
- `TimeInterpretationService` asks the model to explain verified aggregate statistics only; participant codes and individual responses are not included in the AI prompt.
- A deterministic fallback generates report wording from calculated figures if the AI service is unavailable.

### Broader Platform

- Calculator games and challenge links (`/games/*`).
- Peer Learning module with mentoring, study groups, resources, certificates, moderation, and guardian consent.
- CalMathics Toolkit checkout and admin order management via Paystack.
- Phone OTP registration and SMS delivery via Arkesel.
- Curriculum-aligned admin and dashboard areas.

## Technology Stack

- **Backend:** PHP ^8.2, Laravel 12
- **Frontend:** Blade, Livewire 3, Volt, Tailwind CSS, Vite 6
- **Database:** SQLite by default (any Laravel-supported database can be configured)
- **Testing:** Pest 4 with the Pest Laravel plugin
- **Documents:** `barryvdh/laravel-dompdf` (PDF) and `phpoffice/phpword` (DOCX)
- **AI providers:**
  - Anthropic Messages API for tutor chat, photo questions, game question generation, and TiME report interpretation.
  - OpenAI Audio Transcriptions API (Whisper) only for optional voice-note transcription.
- **Integrations:** Paystack (payments), Arkesel (SMS)

## AI Architecture

All Anthropic calls go through `app/Services/Anthropic.php`, a thin Laravel HTTP client wrapper around the Messages API. The model, API key, base URL, token limits, and timeout are configured in `config/services.php` from environment variables.

| Surface | Entry point | AI approach |
|---|---|---|
| Tutor chat and photo questions | `AiTutorController@ask` | System prompt (Sir Akpa persona) + retrieved knowledge context + user text/image sent to Anthropic |
| Voice-note transcription | `AiTutorController@transcribe` | Audio sent to OpenAI `/audio/transcriptions` |
| Game question generation | `GameQuestionGenerator::generateBatch` | Curriculum content + game-specific prompt; forced Anthropic tool call with JSON schema |
| TiME report interpretation | `TimeInterpretationService::generate` | Aggregate statistics snapshot + forced Anthropic tool call with JSON schema; deterministic fallback |

### Knowledge Retrieval Method

The tutor does **not** use embeddings or a vector database. Retrieval is lexical and deterministic:

1. The student's message is lowercased and tokenised into keywords.
2. Common stop words and words shorter than three characters are removed; `%` and `_` are stripped from search terms; at most eight keywords are kept.
3. Active rows in `knowledge_documents` are matched with SQL `LIKE` queries over `title`, `category`, and `content` (up to 20 candidates).
4. Candidates are ranked by a simple keyword score: title matches count 5×, category matches 3×, and content matches 1×.
5. The top four documents are included in the system prompt, capped at 1,800 characters per document and 6,000 characters in total.

The knowledge base content itself is private CalMathics material and is not included in this repository. A fresh installation starts with an empty `knowledge_documents` table; the tutor can still respond from the model's general 991ES Plus knowledge, as instructed by its prompt, and clearly reports when no matching teaching material was found.

### Data Handling

- Tutor questions and optional images are sent to Anthropic for processing. The controller base64-encodes the image for the API request and does not persist it.
- Voice notes are sent to OpenAI only when the student uses the microphone and `OPENAI_API_KEY` is set.
- The tutor endpoint is single-turn: chat history is not stored by the controller. `UsageTracker` logs feature/action metadata, route, user ID, and IP address for authenticated usage.
- TiME AI interpretation receives aggregate statistics only, never participant codes or individual responses.
- Provider error responses may be written to Laravel logs during failures; logs are excluded from version control.

See [`docs/AI_ARCHITECTURE.md`](docs/AI_ARCHITECTURE.md) for component-level details.

## Installation

### Requirements

- PHP 8.2+ with the extensions required by Laravel and `ext-zip` (for DOCX generation)
- Composer
- Node.js and npm
- SQLite (default) or another Laravel-supported database

### Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate

# Create the local SQLite database (Windows: type nul > database\database.sqlite)
touch database/database.sqlite

# Add your own API keys to .env (never commit .env)
# ANTHROPIC_API_KEY=...
# OPENAI_API_KEY=...        # optional, voice notes only

php artisan migrate
php artisan db:seed --class=CurriculumSeeder
php artisan storage:link

npm install
npm run build

php artisan serve
```

Open `http://localhost:8000`. For the Vite dev server, run `npm run dev` in a second terminal, or use `composer run dev` to run the server, queue listener, log viewer, and Vite together.

Notes:

- `CurriculumSeeder` populates curriculum subjects, levels, strands, and contents used by game question generation. Without it, prompt-based game generation has no curriculum source.
- Do not run the default `DatabaseSeeder` in production; it creates a demo user with a known test email.
- The private workbook seeders (`WorkbookModuleOneSeeder`, `WorkbookClassBankSeeder`) import JSON question banks that are intentionally excluded from this repository. They skip safely with a warning when those private files are unavailable and are not run by default.
- Populate `knowledge_documents` with approved teaching material separately before relying on tutor retrieval.
- API keys, Paystack keys, Arkesel keys, and mail/database credentials must be supplied through `.env` or your hosting environment.

See [`docs/DEVELOPMENT.md`](docs/DEVELOPMENT.md) for development commands, testing, and troubleshooting.

### Environment Variables

The main AI-related variables are documented in `.env.example`:

| Variable | Purpose |
|---|---|
| `ANTHROPIC_API_KEY` | Required for tutor chat, photo questions, game generation, and TiME interpretation |
| `ANTHROPIC_MODEL` | Anthropic model ID (default in this repository: `claude-sonnet-5`) |
| `ANTHROPIC_BASE_URL` | Anthropic API base URL |
| `ANTHROPIC_VERSION` | Anthropic API version header |
| `ANTHROPIC_MAX_TOKENS` | Tutor reply token limit |
| `ANTHROPIC_GENERATION_MAX_TOKENS` | Game generation token limit |
| `ANTHROPIC_TIMEOUT` | Anthropic request timeout |
| `OPENAI_API_KEY` | Optional; enables voice-note transcription |
| `OPENAI_TRANSCRIPTION_MODEL` | Whisper model ID (default `whisper-1`) |
| `OPENAI_BASE_URL` | Optional override for the OpenAI API base URL (config default) |

## Testing

Tests use Pest and the in-memory SQLite database configured in `phpunit.xml`. External AI calls are faked with `Http::fake()`, so no real API keys are required.

```bash
php artisan test
# or
vendor/bin/pest

# Run a single test file
vendor/bin/pest tests/Feature/AiTutorAnthropicTest.php
```

## Limitations

- **AI accuracy:** Model output can be incorrect or incomplete. Sir Akpa is scoped to the 991ES Plus and is a study aid, not a replacement for teachers, textbooks, or examination rules.
- **Knowledge retrieval:** Keyword search with SQL `LIKE` and heuristic scoring is not semantic search. Retrieval quality depends on the content, wording, and size of the private `knowledge_documents` table.
- **Single-turn tutor requests:** The `/ai-tutor/ask` endpoint does not maintain conversation history; each question is sent independently.
- **Provider configuration:** The tutor and game generation return clear errors or are disabled until `ANTHROPIC_API_KEY` is configured and the configured model ID is valid. Voice notes require `OPENAI_API_KEY`.
- **Excluded content:** Proprietary textbooks, workbooks, workbook question banks, curriculum SQL exports, private reports, uploaded school/partner logos, and the approved knowledge base are not part of this repository.
- **Third-party services:** Payments, SMS, email, Anthropic, and OpenAI integrations require the deployer's own accounts and credentials.
- **Browser features:** Voice recording depends on browser `MediaRecorder` support. MathJax is loaded from a CDN.
- **Security:** No application is immune to abuse. Review rate limits, authentication, phone verification, and provider spending limits before public deployment.

## Security

- Never commit `.env` or real credentials.
- Local databases, logs, caches, sessions, private storage, and proprietary content are excluded through `.gitignore`.
- If you discover a credential or security issue in this repository, contact CalMathics privately rather than opening a public issue.

## Project Documentation

- [`docs/AI_ARCHITECTURE.md`](docs/AI_ARCHITECTURE.md) — AI components, request flows, and data handling
- [`docs/DEVELOPMENT.md`](docs/DEVELOPMENT.md) — development setup, commands, and repository hygiene
- [`docs/time/IMPLEMENTATION.md`](docs/time/IMPLEMENTATION.md) — TiME assessment module reference
- [`docs/peer-learning/`](docs/peer-learning/) — Peer Learning implementation notes

## Copyright and Usage

Copyright © 2026 CalMathics. All rights reserved.

CalMathics AI is proprietary software developed by CalMathics. This repository is made publicly available for portfolio review and technical evaluation.

Unless expressly authorised in writing by CalMathics, no permission is granted to reproduce, modify, redistribute or commercially exploit the project's original source code or proprietary materials.

Third-party libraries and dependencies remain subject to their respective licences.
