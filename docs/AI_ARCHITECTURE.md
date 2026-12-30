# AI Architecture

This document describes the AI features actually implemented in CalMathics AI. It is intended for reviewers and contributors.

## Overview

| Feature | Provider | Main code |
|---|---|---|
| Sir Akpa tutor chat and photo questions | Anthropic Messages API | `app/Http/Controllers/AiTutorController.php` |
| Voice-note transcription (optional) | OpenAI Audio Transcriptions API | `AiTutorController@transcribe` |
| Game question generation | Anthropic Messages API (tool use) | `app/GameQuestionGenerator.php` |
| TiME report interpretation | Anthropic Messages API (tool use) | `app/Services/Time/TimeInterpretationService.php` |

Anthropic access is centralised in `app/Services/Anthropic.php`:

- Sends requests to `{ANTHROPIC_BASE_URL}/messages` using `x-api-key` and `anthropic-version` headers.
- Supports connection timeouts, request timeouts, optional retry on connection errors, 5xx responses, and HTTP 429, plus helpers to join text blocks and read structured `tool_use` input.
- Reads credentials and model settings from `config/services.php`.

OpenAI is used **only** for optional speech-to-text via `config('services.openai')`. No other OpenAI models are called by the application.

## Configuration

Environment variables (see `.env.example` and `config/services.php`):

| Variable | Default | Used for |
|---|---|---|
| `ANTHROPIC_API_KEY` | none | Required for all Anthropic features |
| `ANTHROPIC_MODEL` | `claude-sonnet-5` | Model ID for tutor, games, and TiME |
| `ANTHROPIC_BASE_URL` | `https://api.anthropic.com/v1` | API base URL |
| `ANTHROPIC_VERSION` | `2023-06-01` | API version header |
| `ANTHROPIC_MAX_TOKENS` | `1200` | Tutor response limit |
| `ANTHROPIC_GENERATION_MAX_TOKENS` | `8192` | Game generation response limit |
| `ANTHROPIC_TIMEOUT` | `60` | Request timeout (seconds) |
| `OPENAI_API_KEY` | none | Optional voice-note transcription |
| `OPENAI_TRANSCRIPTION_MODEL` | `whisper-1` | Transcription model |
| `OPENAI_BASE_URL` | `https://api.openai.com/v1` | OpenAI API base URL |

## Tutor Flow (`POST /ai-tutor/ask`)

Route middleware: `auth`, `phone.verified`, and the `ai-tutor` rate limiter (8 requests/minute and 60 requests/day per user).

1. **Validate input.** `message` is optional only when an image is present; max 2,000 characters. `image` accepts JPG, JPEG, PNG, or WebP up to 8 MB.
2. **Encode image.** The uploaded image is read and base64-encoded for the Anthropic image content block. It is not saved to application storage.
3. **Extract keywords.** Lowercase tokenisation, stop-word removal, minimum word length of 3, removal of SQL `LIKE` wildcard characters, and a cap of eight keywords.
4. **Retrieve knowledge.**
   - Query active `knowledge_documents` rows with `LIKE` matches on `title`, `category`, and `content`, limited to 20 candidates.
   - Score each candidate: title match ×5, category match ×3, content match ×1.
   - Take the top four documents.
5. **Build context.** Each document is whitespace-normalised and capped at 1,800 characters; the combined context is capped at 6,000 characters. If no documents match, the model is told that no matching CalMathics material was found.
6. **Call Anthropic.** The system prompt defines the "Sir Akpa" persona and strict scope (991ES Plus calculator teaching, WASSCE-style procedures, button marker format, LaTeX response guidance, roughly 180-word limit). The user message contains the text and optional image block.
7. **Return response.** JSON contains:
   - `reply` — plain text,
   - `segments` — structured segments produced by `App\Support\CalculatorProcedure::segments` so the browser can render the message safely without injecting model output as HTML,
   - `sources` — titles and categories of retrieved knowledge documents.

The browser renders button markers as calculator key images and uses MathJax for LaTeX. The endpoint does not store conversation history; it is a single-turn request. `UsageTracker` records usage metadata for authenticated users.

### Voice Notes (`POST /ai-tutor/transcribe`)

- Middleware: `auth`, `phone.verified`, and the `ai-transcribe` rate limiter (12 requests/minute and 120 requests/day per user).
- Accepts audio uploads up to 10 MB in common browser recording formats.
- Sends the audio file to `{OPENAI_BASE_URL}/audio/transcriptions` with `whisper-1` and `language=en`.
- Returns the transcribed text for the student to review or edit in the composer.
- Disabled with a `503 not_configured` response when `OPENAI_API_KEY` is blank.

## Game Question Generation

`App\GameQuestionGenerator::generateBatch()` is used by Calculator Detective, Chief Examiner, and the key-entry games, and by the `games:generate-questions` Artisan command.

1. Loads curriculum content rows for the selected subject and class level from `curriculum_contents`.
2. Builds a prompt for the selected game, subject, class level, and difficulty, including game-specific focus areas and the supplied curriculum content as the only allowed curriculum source.
3. Calls Anthropic with a forced tool named `game_questions` whose input schema describes the expected question array.
4. Reads the tool-use input (falling back to parsing the model's text as JSON).
5. Validates and normalises questions, including curriculum content IDs, four options, correct answer membership, and button sequences.
6. Randomises answer positions and persists generated questions through the relevant game controller.

Generation is synchronous within the start request. Controllers expose a generation-status endpoint backed by cache entries so the UI can show progress. If the Anthropic key is missing or the provider fails, the controller returns a user-facing generation error.

## TiME Report Interpretation

`App\Services\Time\TimeInterpretationService::generate()` receives a `TimeReport` with a frozen `data_snapshot` of verified aggregate statistics.

- Only aggregate data is sent to the model; participant codes and individual responses are not included.
- The model is forced to call the `submit_time_interpretation` tool with structured sections: `executive_summary`, `teacher_findings`, `student_findings`, `comparison`, `implementation`, and `conclusion`.
- The system prompt instructs the model to use only the supplied figures and never invent or extrapolate numbers.
- `fallback()` produces deterministic wording from the calculated snapshot when the AI service is unavailable.

## Privacy, Security, and Operational Notes

- Secrets are read from environment variables only. Never commit `.env`.
- Input validation and named rate limiters reduce abuse of paid AI endpoints.
- Images are not persisted by the tutor controller; voice files are uploaded temporarily for transcription.
- Provider error response bodies are logged on failure for diagnostics; Laravel logs are excluded from version control.
- The knowledge base (`knowledge_documents`) and proprietary workbook/curriculum source files are private and excluded from this repository.
- AI output should be reviewed as a teaching aid; the tutor is intentionally scoped to the 991ES Plus calculator.
