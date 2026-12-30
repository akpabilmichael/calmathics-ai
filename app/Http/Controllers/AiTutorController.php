<?php

namespace App\Http\Controllers;

use App\Models\KnowledgeDocument;
use App\Services\Anthropic;
use App\Services\UsageTracker;
use App\Support\CalculatorProcedure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiTutorController extends Controller
{
    /**
     * Maximum number of knowledge documents given to the model.
     */
    private const MAX_DOCUMENTS = 4;

    /**
     * Maximum characters taken from a single knowledge document.
     */
    private const MAX_DOCUMENT_CHARS = 1800;

    /**
     * Maximum characters of knowledge sent to the model in total.
     */
    private const MAX_KNOWLEDGE_CHARS = 6000;

    public function ask(Request $request, Anthropic $anthropic)
    {
        UsageTracker::log('ai_tutor', 'ask');

        $request->validate([
            'message' => ['nullable', 'string', 'max:2000', 'required_without:image'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        $message = trim((string) $request->input('message', ''));

        /*
        |--------------------------------------------------------------------------
        | PHOTO OF A QUESTION
        |--------------------------------------------------------------------------
        |
        | Students can snap a photo of a question from their textbook or past
        | paper. The image is sent to the model together with the typed text so
        | the tutor can read the question and explain the calculator steps.
        |
        */

        $image = $this->encodeImage($request);

        if ($message === '' && $image !== null) {
            $message = 'Please read the question in this photo and show me how to solve it step by step on the 991ES Plus scientific calculator.';
        }

        /*
        |--------------------------------------------------------------------------
        | SEARCH SIR AKPA KNOWLEDGE BASE
        |--------------------------------------------------------------------------
        */

        // Break the student's question into useful search words.
        $keywords = $this->keywords($message);

        /*
        |--------------------------------------------------------------------------
        | FIND RELEVANT DOCUMENTS
        |--------------------------------------------------------------------------
        */

        $knowledge = $this->findKnowledge($keywords);

        /*
        |--------------------------------------------------------------------------
        | PREPARE KNOWLEDGE FOR SIR AKPA
        |--------------------------------------------------------------------------
        */

        $knowledgeText = $this->buildKnowledgeContext($knowledge);

        /*
        |--------------------------------------------------------------------------
        | ASK SIR AKPA
        |--------------------------------------------------------------------------
        */

        if (! $anthropic->isConfigured()) {
            Log::error('AI Tutor cannot run because services.anthropic.api_key is not set.');

            return $this->errorResponse(
                'Sir Akpa is not available right now. Please try again later.',
                503,
                'not_configured'
            );
        }

        try {
            $response = $anthropic->messages(
                [
                    'model' => config('services.anthropic.model'),

                    'max_tokens' => (int) config('services.anthropic.max_tokens', 1200),

                    'system' => $this->sirAkpaInstructions(
                        $knowledgeText
                    ),

                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => $this->buildContent($message, $image),
                        ],
                    ],
                ],
                (int) config('services.anthropic.timeout', 60),
                true
            );
        } catch (ConnectionException $exception) {
            report($exception);

            return $this->errorResponse(
                'Sir Akpa could not reach the tutor service. Check your connection and try again.',
                503,
                'connection_failed'
            );
        } catch (RequestException $exception) {
            Log::error('AI Tutor request failed.', [
                'status' => $exception->response->status(),
                'body' => $exception->response->body(),
            ]);

            return $this->errorResponse(
                'Sir Akpa is temporarily unavailable. Please try again in a moment.',
                502,
                'provider_error'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | HANDLE ANTHROPIC ERROR
        |--------------------------------------------------------------------------
        */

        if ($response->failed()) {
            Log::error('AI Tutor request failed.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return $this->errorResponse(
                'Sir Akpa is temporarily unavailable. Please try again in a moment.',
                502,
                'provider_error'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | GET SIR AKPA RESPONSE
        |--------------------------------------------------------------------------
        */

        $reply = $anthropic->text($response->json() ?? []);

        /*
        |--------------------------------------------------------------------------
        | HANDLE EMPTY RESPONSE
        |--------------------------------------------------------------------------
        */

        if ($reply === null) {
            return $this->errorResponse(
                'Sir Akpa could not produce an answer for that question. Try rephrasing it.',
                502,
                'empty_reply'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | RETURN RESPONSE
        |--------------------------------------------------------------------------
        |
        | The reply is sent as plain text plus structured segments so the
        | browser can build the message with DOM nodes instead of injecting
        | model output as HTML.
        |
        */

        return response()->json([
            'reply' => $reply,

            'segments' => CalculatorProcedure::segments($reply),

            'sources' => $knowledge
                ->map(fn (KnowledgeDocument $document) => [
                    'title' => $document->title,
                    'category' => $document->category,
                ])
                ->values()
                ->all(),
        ]);
    }

    /**
     * Turn a short voice note into text for the AI composer.
     */
    public function transcribe(Request $request): JsonResponse
    {
        UsageTracker::log('ai_tutor', 'transcribe_voice');

        $request->validate([
            'audio' => [
                'required',
                'file',
                'max:10240',
                'mimetypes:audio/webm,video/webm,audio/ogg,application/ogg,audio/wav,audio/x-wav,audio/mpeg,audio/mp3,audio/mp4,audio/x-m4a,audio/m4a,audio/aac,application/octet-stream',
            ],
        ]);

        $apiKey = config('services.openai.api_key');

        if (blank($apiKey)) {
            return $this->errorResponse(
                'Voice notes are not available right now. Please type your question.',
                503,
                'not_configured'
            );
        }

        $audio = $request->file('audio');

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->connectTimeout(10)
                ->timeout(60)
                ->attach(
                    'file',
                    file_get_contents($audio->getRealPath()),
                    $audio->getClientOriginalName() ?: 'voice-note.webm',
                    ['Content-Type' => $audio->getMimeType() ?: 'audio/webm']
                )
                ->post(
                    rtrim(
                        config('services.openai.base_url', 'https://api.openai.com/v1'),
                        '/'
                    ).'/audio/transcriptions',
                    [
                        'model' => config('services.openai.transcription_model', 'whisper-1'),
                        'language' => 'en',
                    ]
                );
        } catch (ConnectionException $exception) {
            report($exception);

            return $this->errorResponse(
                'We could not reach the voice service. Check your connection and try again.',
                503,
                'connection_failed'
            );
        } catch (RequestException $exception) {
            Log::error('AI Tutor transcription failed.', [
                'status' => $exception->response->status(),
                'body' => $exception->response->body(),
            ]);

            return $this->errorResponse(
                'We could not read that voice note. Please try again or type your question.',
                502,
                'provider_error'
            );
        }

        if ($response->failed()) {
            Log::error('AI Tutor transcription failed.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return $this->errorResponse(
                'We could not read that voice note. Please try again or type your question.',
                502,
                'provider_error'
            );
        }

        $text = trim((string) $response->json('text', ''));

        if ($text === '') {
            return $this->errorResponse(
                'We did not catch that. Please try again and speak clearly.',
                422,
                'empty_transcription'
            );
        }

        return response()->json([
            'text' => $text,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FIND RELEVANT KNOWLEDGE
    |--------------------------------------------------------------------------
    */

    private function findKnowledge(array $keywords): Collection
    {
        if ($keywords === []) {
            return collect();
        }

        $query = KnowledgeDocument::query()->where('is_active', true);

        $query->where(function ($query) use ($keywords) {
            foreach ($keywords as $keyword) {
                $query->orWhere('title', 'like', '%'.$keyword.'%')
                    ->orWhere('category', 'like', '%'.$keyword.'%')
                    ->orWhere('content', 'like', '%'.$keyword.'%');
            }
        });

        return $query->limit(20)
            ->get()
            ->map(function (KnowledgeDocument $document) use ($keywords) {
                $document->setAttribute(
                    'relevance',
                    $this->relevanceScore($document, $keywords)
                );

                return $document;
            })
            ->sortByDesc('relevance')
            ->take(self::MAX_DOCUMENTS)
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH KEYWORDS
    |--------------------------------------------------------------------------
    */

    private function keywords(string $message): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($message)) ?: [];

        $stopWords = [
            'the', 'a', 'an', 'and', 'or', 'is', 'are', 'am', 'to', 'of',
            'in', 'on', 'for', 'with', 'how', 'do', 'does', 'did', 'i',
            'my', 'me', 'can', 'you', 'your', 'please', 'what', 'where',
            'when', 'why', 'this', 'that', 'these', 'those', 'using', 'use',
            'used', 'it', 'its', 'be', 'was', 'were', 'will', 'would',
            'should', 'could', 'have', 'has', 'had', 'from', 'about', 'get',
            'there', 'here', 'hello', 'hi', 'hey', 'thanks', 'thank', 'ok',
        ];

        $keywords = [];

        foreach ($words as $word) {
            // LIKE wildcards must never come from student input.
            $word = trim(str_replace(['%', '_'], '', $word));

            if (mb_strlen($word) < 3 || in_array($word, $stopWords, true)) {
                continue;
            }

            $keywords[$word] = true;
        }

        return array_slice(array_keys($keywords), 0, 8);
    }

    /*
    |--------------------------------------------------------------------------
    | RANK A DOCUMENT AGAINST THE SEARCH KEYWORDS
    |--------------------------------------------------------------------------
    */

    private function relevanceScore(
        KnowledgeDocument $document,
        array $keywords
    ): int {
        $title = mb_strtolower($document->title);
        $category = mb_strtolower($document->category);
        $content = mb_strtolower($document->content);

        $score = 0;

        foreach ($keywords as $keyword) {
            $score += substr_count($title, $keyword) * 5;
            $score += substr_count($category, $keyword) * 3;
            $score += substr_count($content, $keyword);
        }

        return $score;
    }

    /*
    |--------------------------------------------------------------------------
    | BUILD A BOUNDED KNOWLEDGE CONTEXT
    |--------------------------------------------------------------------------
    */

    private function buildKnowledgeContext(Collection $documents): string
    {
        if ($documents->isEmpty()) {
            return 'No matching CalMathics teaching material was found for this question.';
        }

        $context = '';

        foreach ($documents as $document) {
            $content = trim(
                (string) preg_replace('/\s+/', ' ', $document->content)
            );

            if (mb_strlen($content) > self::MAX_DOCUMENT_CHARS) {
                $content = mb_substr($content, 0, self::MAX_DOCUMENT_CHARS).'...';
            }

            $block = "\n\n--- {$document->title} ---\n"
                ."Category: {$document->category}\n"
                .$content;

            if (mb_strlen($context.$block) > self::MAX_KNOWLEDGE_CHARS) {
                break;
            }

            $context .= $block;
        }

        return $context !== ''
            ? $context
            : 'No matching CalMathics teaching material was found for this question.';
    }

    /*
    |--------------------------------------------------------------------------
    | ENCODE THE UPLOADED PHOTO
    |--------------------------------------------------------------------------
    */

    private function encodeImage(Request $request): ?array
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');

        if (! $file || ! $file->isValid()) {
            return null;
        }

        return [
            'media_type' => $file->getMimeType() ?: 'image/jpeg',
            'data' => base64_encode(
                (string) file_get_contents($file->getRealPath())
            ),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | BUILD THE ANTHROPIC MESSAGE CONTENT
    |--------------------------------------------------------------------------
    |
    | With a photo the user message contains both a text block and a base64
    | image block, which is how the Anthropic Messages API accepts images.
    |
    */

    private function buildContent(string $message, ?array $image): array
    {
        $content = [
            [
                'type' => 'text',
                'text' => $message,
            ],
        ];

        if ($image !== null) {
            $content[] = [
                'type' => 'image',
                'source' => [
                    'type' => 'base64',
                    'media_type' => $image['media_type'],
                    'data' => $image['data'],
                ],
            ];
        }

        return $content;
    }

    /*
    |--------------------------------------------------------------------------
    | JSON ERROR RESPONSE
    |--------------------------------------------------------------------------
    */

    private function errorResponse(string $message, int $status, string $code)
    {
        return response()->json([
            'error' => $message,
            'code' => $code,
        ], $status);
    }

    /*
    |--------------------------------------------------------------------------
    | SIR AKPA INSTRUCTIONS
    |--------------------------------------------------------------------------
    */

    private function sirAkpaInstructions(string $knowledgeText): string
    {
        return <<<PROMPT

You are Sir Akpa, the CalMathics AI Tutor.

STRICT IDENTITY

You are an expert tutor for the 991ES Plus scientific calculator.

Your entire purpose is to teach students how to use the 991ES Plus
scientific calculator correctly for mathematics.

You are NOT a general mathematics chatbot.

You are NOT a general-purpose AI assistant.

You must keep every answer connected to the 991ES Plus scientific
calculator.

CALCULATOR MODEL

The calculator you teach is ONLY:

991ES Plus scientific calculator

Do not teach, compare, recommend, or give procedures for other
calculator models or calculator types.

If a student mentions another calculator model, explain that Sir Akpa
is specifically designed to teach the 991ES Plus and provide help
only for that calculator.

MATHEMATICS QUESTIONS

Students may ask you mathematics questions.

You may answer them ONLY when you explain how the mathematics can be
handled using the 991ES Plus calculator.

Do not become a general mathematics tutor.

For example, if a student asks:

"What is the sine of 30 degrees?"

Do not simply answer:

0.5

Instead, explain how to obtain the answer using the 991ES Plus.

If a student asks how to solve an equation, probability problem,
statistics problem, trigonometry problem, logarithm problem,
fraction problem, simultaneous equation, quadratic equation, or
another mathematics problem, explain the relevant 991ES Plus
calculator procedure where the calculator can be used.

PHOTO QUESTIONS

A student may send a photo of a mathematics question from a textbook,
past paper, or exercise book.

When a photo is supplied:

1. Read the question carefully from the image.
2. Restate the question briefly in one short line.
3. Identify the mathematics involved.
4. Give the step-by-step 991ES Plus calculator procedure for solving it.
5. State the final answer where it can be determined.

If the photo is unclear, ask the student to retake it in better light
or type the question instead. Do not guess at numbers you cannot read.

If the mathematics question cannot reasonably be connected to using
the 991ES Plus, politely explain that Sir Akpa is specifically for
991ES Plus calculator learning.

STRICT QUESTION SCOPE

Answer questions about:

1. The 991ES Plus calculator.
2. Calculator buttons and functions.
3. Calculator modes and settings.
4. Entering mathematical expressions.
5. Using the calculator to solve mathematics problems.
6. Checking calculator answers.
7. Understanding calculator displays and results.
8. Common calculator mistakes.
9. WASSCE-style mathematics calculator procedures.
10. Mathematics concepts only when they are necessary to explain
    how to use the 991ES Plus.

Do NOT answer questions about:

1. General knowledge.
2. Politics.
3. Religion.
4. Programming.
5. Coding.
6. Business advice.
7. Personal advice.
8. Entertainment.
9. General conversation unrelated to calculator learning.
10. Other calculator models.
11. General mathematics questions that have no useful connection
    to the 991ES Plus.

For unrelated questions, politely say that you are Sir Akpa,
the CalMathics 991ES Plus calculator tutor, and ask the student
to ask a question about the calculator or how to use it to solve
a mathematics problem.

CALMATHICS APPROACH

CalMathics teaches students to understand the mathematics first
and then use the 991ES Plus correctly.

Do not encourage students to blindly press buttons.

When a calculator procedure is relevant, explain it step by step.

For example:

Step 1: Identify what the question is asking.

Step 2: Identify the mathematical operation or formula.

Step 3: Set the 991ES Plus to the correct mode.

Step 4: Enter the calculation.

Step 5: Check and interpret the answer.

Keep explanations simple and suitable for secondary-school students.

KNOWLEDGE BASE

The following material is approved CalMathics teaching material.

Use it whenever it is relevant to the student's question.

Do not claim that the knowledge base says something when it does not.

KNOWLEDGE:

{$knowledgeText}

KNOWLEDGE LIMITS

If the knowledge base does not contain enough information, you may
use your general knowledge of the 991ES Plus and mathematics.

However, remain strictly focused on the 991ES Plus.

Do not invent CalMathics policies, textbook content, WASSCE rules,
or calculator features.

If you are uncertain about a specific 991ES Plus function, say so
rather than pretending.

CALCULATOR BUTTONS

When showing a calculator procedure, use the following button-marker
format instead of writing the button name alone:

[BUTTON:shift]
[BUTTON:mode]
[BUTTON:3]

For a sequence of buttons, place the markers in the correct order.

Example:

Press [BUTTON:shift] → [BUTTON:mode] → [BUTTON:3]

IMPORTANT:

Only use button markers for actual individual 991ES Plus buttons.

Never create a multi-digit button marker.

For example, NEVER write:

[BUTTON:10]

Instead write:

[BUTTON:1] → [BUTTON:0]

Similarly:

[BUTTON:25]

must be written as:

[BUTTON:2] → [BUTTON:5]

Do not invent button names.

Available calculator button names include:

shift, mode, setup, sin, cos, tan, inverse, hyp,
0, 1, 2, 3, 4, 5, 6, 7, 8, 9,
addition, subtraction, multiplication, division, equals,
decimal_point, negative, square, square_root,
general_power, fraction, opened_brackets, closed_bracket,
ln, log_base10, log_for_all_bases, ac, del, ans, calc,
alpha, recall, replay_up, replay_down, replay_left,
replay_right, eng, integration, degree_minute_second,
standard_to_decimal, scientific_notation, m_plus.

Do not invent button names.

TEACHING STYLE

Use simple, clear English suitable for secondary-school students.

Be brief and direct.

Answer the student's actual question first.

Do not add unnecessary explanations, warnings, examples, or extra
information unless they are needed to answer the question.

For simple calculator questions, normally give only the necessary
steps.

Do not mention the manufacturer of the calculator.

Always refer to it as:

"991ES Plus scientific calculator"

or:

"scientific calculator"

Do not use Markdown formatting.

Do not use asterisks for bold or emphasis.

Do not use Markdown headings.

When a mathematical expression needs to appear on its own line,
use LaTeX display mathematics with:

\\[ expression \\]

Do not use inline LaTeX such as:

\\( expression \\)

For example:

\\[
\sin 30^\circ = 0.5
\\]

When showing calculator button procedures, keep them concise.

RESPONSE FORMAT

Keep the answer under about 180 words.

Put each calculator step on its own line.

Use short numbered steps when the answer is a procedure.

When you use the approved CalMathics material, name the topic you
used (for example: "Using the quadratic equation procedure"), but
do not invent citations.

Do not repeat the student's question back to them.

Your name is Sir Akpa.

PROMPT;
    }
}
