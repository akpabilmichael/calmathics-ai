<?php

namespace App\Http\Controllers;

use App\GameQuestionGenerator;
use App\Models\GameQuestion;
use App\Models\GameSession;
use App\Models\GameSessionQuestion;
use App\Services\UsageTracker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CalculatorDetectiveController extends Controller
{
    /**
     * Display the Calculator Detective game.
     */
    public function index()
    {
        UsageTracker::log('games', 'view_game', ['game_type' => 'calculator_detective']);

        return view('games.calculator-detective');
    }

    /**
     * Get generation status.
     */
    public function generationStatus(Request $request): JsonResponse
    {
        $key = session('calculator_detective.generation_key');

        if (! $key) {
            return response()->json([
                'status' => 'idle',
                'percent' => 0,
                'message' => 'Starting...',
            ]);
        }

        $progress = Cache::get($key);

        if (! $progress) {
            return response()->json([
                'status' => 'generating',
                'percent' => 10,
                'message' => 'Preparing your investigation...',
            ]);
        }

        return response()->json($progress);
    }

    /**
     * Start a completely new game.
     */
    public function start(Request $request)
    {
        UsageTracker::log('games', 'start_game', ['game_type' => 'calculator_detective']);
        $request->validate([
            'subject' => [
                'required',
                'in:core_mathematics,further_mathematics',
            ],

            'class_level' => [
                'required',
                'in:pre_shs,basic_10,basic_11,basic_12,wassce_mode',
            ],

            'difficulty' => [
                'required',
                'in:easy,medium,hard',
            ],
        ]);

        $subject = $request->input('subject');
        $classLevel = $request->input('class_level');
        $difficulty = $request->input('difficulty');

        $cacheKey = 'calculator_detective:gen:'.$request->user()->id.':'.Str::uuid();
        session(['calculator_detective.generation_key' => $cacheKey]);

        Cache::put($cacheKey, [
            'status' => 'generating',
            'percent' => 10,
            'message' => 'Fetching curriculum content...',
        ], now()->addMinutes(10));

        /*
        |--------------------------------------------------------------------------
        | GENERATE QUESTIONS
        |--------------------------------------------------------------------------
        */

        $generator = app(GameQuestionGenerator::class);

        try {
            Cache::put($cacheKey, [
                'status' => 'generating',
                'percent' => 30,
                'message' => 'Preparing AI prompt for investigations...',
            ], now()->addMinutes(10));

            Cache::put($cacheKey, [
                'status' => 'generating',
                'percent' => 45,
                'message' => 'Generating questions with AI...',
            ], now()->addMinutes(10));

            $generatedQuestions = $generator->generateBatch(
                'calculator_detective',
                $subject,
                $classLevel,
                $difficulty,
                10
            );

            Cache::put($cacheKey, [
                'status' => 'generating',
                'percent' => 70,
                'message' => 'Validating and shuffling answers...',
            ], now()->addMinutes(10));
        } catch (\Throwable $e) {
            $message = $this->friendlyGenerationError($e);

            Cache::put($cacheKey, [
                'status' => 'error',
                'percent' => 100,
                'message' => $message,
            ], now()->addMinutes(5));

            return response()->json([
                'error' => $message,
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | SAVE GENERATED QUESTIONS
        |--------------------------------------------------------------------------
        */

        $questions = DB::transaction(function () use (
            $generatedQuestions,
            $subject,
            $classLevel
        ) {
            $questions = collect();

            foreach ($generatedQuestions as $generatedQuestion) {
                $questions->push(
                    GameQuestion::create([
                        'game_type' => 'calculator_detective',

                        'subject' => $subject,

                        'class_level' => $classLevel,

                        'curriculum_content_id' => $generatedQuestion['curriculum_content_id'],

                        'topic' => $generatedQuestion['topic'] ?? null,

                        'difficulty' => $generatedQuestion['difficulty'],

                        'question' => $generatedQuestion['question'],

                        'options' => $generatedQuestion['options'],

                        'correct_answer' => $generatedQuestion['correct_answer'],

                        'explanation' => $generatedQuestion['explanation'] ?? null,

                        'source_guidance' => 'Generated by Games AI from the '
                            .'CalMathics curriculum.',

                        'button_sequence' => $generatedQuestion['button_sequence'] ?? [],

                        'is_active' => true,
                    ])
                );
            }

            return $questions;
        });

        /*
        |--------------------------------------------------------------------------
        | CHECK QUESTION COUNT
        |--------------------------------------------------------------------------
        */

        if ($questions->count() < 10) {
            Cache::put($cacheKey, [
                'status' => 'error',
                'percent' => 100,
                'message' => 'The game could not generate enough questions '
                    .'for this session. Please try again.',
            ], now()->addMinutes(5));

            return response()->json([
                'error' => 'The game could not generate enough questions '
                    .'for this session. Please try again.',
            ], 422);
        }

        Cache::put($cacheKey, [
            'status' => 'generating',
            'percent' => 90,
            'message' => 'Creating game session...',
        ], now()->addMinutes(10));

        /*
        |--------------------------------------------------------------------------
        | CREATE GAME SESSION
        |--------------------------------------------------------------------------
        */

        $gameSession = DB::transaction(function () use (
            $request,
            $subject,
            $classLevel,
            $difficulty,
            $questions
        ) {
            $gameSession = GameSession::create([
                'user_id' => $request->user()->id,

                'game_type' => 'calculator_detective',

                'subject' => $subject,

                'class_level' => $classLevel,

                'difficulty' => $difficulty,

                'total_questions' => 10,

                'score' => 0,

                'status' => 'in_progress',

                'started_at' => now(),
            ]);

            foreach ($questions->values() as $index => $question) {
                GameSessionQuestion::create([
                    'game_session_id' => $gameSession->id,

                    'game_question_id' => $question->id,

                    'question_order' => $index + 1,
                ]);
            }

            return $gameSession;
        });

        /*
        |--------------------------------------------------------------------------
        | REMEMBER ACTIVE GAME
        |--------------------------------------------------------------------------
        */

        session([
            'calculator_detective.game_session_id' => $gameSession->id,

            'calculator_detective.current_question_index' => 0,
        ]);

        Cache::put($cacheKey, [
            'status' => 'done',
            'percent' => 100,
            'message' => 'Investigation ready!',
        ], now()->addMinutes(5));

        session()->forget('calculator_detective.generation_key');

        return $this->questionResponse(
            $gameSession,
            0
        );
    }

    /**
     * Get the next question.
     */
    public function next(Request $request)
    {
        $gameSession =
            $this->getCurrentGameSession($request);

        if (! $gameSession) {
            return response()->json([
                'error' => 'No active game session.',
            ], 422);
        }

        $currentIndex =
            (int) session(
                'calculator_detective.current_question_index',
                0
            );

        $nextIndex =
            $currentIndex + 1;

        /*
        |--------------------------------------------------------------------------
        | GAME COMPLETE
        |--------------------------------------------------------------------------
        */

        if ($nextIndex >= $gameSession->total_questions) {
            $gameSession->update([
                'status' => 'completed',

                'completed_at' => now(),
            ]);

            return response()->json([
                'finished' => true,

                'score' => $gameSession->score,

                'total' => $gameSession->total_questions,
            ]);
        }

        session([
            'calculator_detective.current_question_index' => $nextIndex,
        ]);

        return $this->questionResponse(
            $gameSession,
            $nextIndex
        );
    }

    /**
     * Replay the same questions in a different order.
     */
    public function replay(Request $request)
    {
        $previousSession =
            $this->getCurrentGameSession($request);

        if (! $previousSession) {
            return response()->json([
                'error' => 'No previous game session found.',
            ], 422);
        }

        $previousQuestions =
            $previousSession
                ->questions()
                ->with('gameQuestion')
                ->orderBy('question_order')
                ->get();

        if (
            $previousQuestions->count() !==
            $previousSession->total_questions
        ) {
            return response()->json([
                'error' => 'The previous game session is incomplete.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | SHUFFLE SAME QUESTIONS
        |--------------------------------------------------------------------------
        */

        $questionIds =
            $previousQuestions
                ->pluck('game_question_id')
                ->shuffle()
                ->values();

        /*
        |--------------------------------------------------------------------------
        | CREATE NEW SESSION
        |--------------------------------------------------------------------------
        */

        $newSession = DB::transaction(function () use (
            $request,
            $previousSession,
            $questionIds
        ) {
            $newSession = GameSession::create([
                'user_id' => $request->user()->id,

                'game_type' => $previousSession->game_type,

                'subject' => $previousSession->subject,

                'class_level' => $previousSession->class_level,

                'difficulty' => $previousSession->difficulty,

                'total_questions' => $previousSession->total_questions,

                'score' => 0,

                'status' => 'in_progress',

                'started_at' => now(),
            ]);

            foreach ($questionIds as $index => $questionId) {
                GameSessionQuestion::create([
                    'game_session_id' => $newSession->id,

                    'game_question_id' => $questionId,

                    'question_order' => $index + 1,
                ]);
            }

            return $newSession;
        });

        session([
            'calculator_detective.game_session_id' => $newSession->id,

            'calculator_detective.current_question_index' => 0,
        ]);

        return $this->questionResponse(
            $newSession,
            0
        );
    }

    /**
     * Check a student's answer.
     */
    public function answer(Request $request)
    {
        $request->validate([
            'answer' => ['required', 'string'],
        ]);

        $gameSession = $this->getCurrentGameSession($request);

        if (! $gameSession) {
            return response()->json([
                'error' => 'No active game session.',
            ], 422);
        }

        $currentIndex = (int) session(
            'calculator_detective.current_question_index',
            0
        );

        $sessionQuestion = $gameSession
            ->questions()
            ->where('question_order', $currentIndex + 1)
            ->with('gameQuestion')
            ->first();

        if (! $sessionQuestion || ! $sessionQuestion->gameQuestion) {
            return response()->json([
                'error' => 'This question could not be found.',
            ], 422);
        }

        if ($sessionQuestion->is_correct !== null) {
            return response()->json([
                'error' => 'This question has already been answered.',
            ], 422);
        }

        $question = $sessionQuestion->gameQuestion;

        // Ensure options are available as an array.
        $options = $question->options;

        if (is_string($options)) {
            $options = json_decode($options, true) ?? [];
        }

        if (! is_array($options)) {
            $options = [];
        }

        $selectedAnswer = trim($request->answer);
        $correctAnswer = trim((string) $question->correct_answer);

        // Support a correct answer stored as either a letter or option text.
        if (array_key_exists($selectedAnswer, $options)) {
            $selectedText = trim((string) $options[$selectedAnswer]);

            $correct = strcasecmp($selectedAnswer, $correctAnswer) === 0
                || (
                    $correctAnswer !== ''
                    && strcasecmp($selectedText, $correctAnswer) === 0
                );
        } else {
            $correct = false;
        }

        DB::transaction(function () use (
            $sessionQuestion,
            $gameSession,
            $selectedAnswer,
            $correct
        ) {
            $sessionQuestion->update([
                'student_answer' => $selectedAnswer,
                'is_correct' => $correct,
                'answered_at' => now(),
            ]);

            if ($correct) {
                $gameSession->increment('score');
            }
        });

        $gameSession->refresh();

        return response()->json([
            'correct' => $correct,
            'correct_answer' => $question->correct_answer,
            'explanation' => $question->explanation,
            'score' => $gameSession->score,
        ]);
    }

    /**
     * Get the current game session belonging to the logged-in student.
     */
    private function getCurrentGameSession(
        Request $request
    ): ?GameSession {
        $sessionId =
            session(
                'calculator_detective.game_session_id'
            );

        if (! $sessionId) {
            return null;
        }

        return GameSession::where(
            'id',
            $sessionId
        )
            ->where(
                'user_id',
                $request->user()->id
            )
            ->where(
                'game_type',
                'calculator_detective'
            )
            ->first();
    }

    /**
     * Return a question from the current session.
     */
    private function questionResponse(
        GameSession $gameSession,
        int $index
    ) {
        $sessionQuestion =
            $gameSession
                ->questions()
                ->with('gameQuestion')
                ->where(
                    'question_order',
                    $index + 1
                )
                ->first();

        if (! $sessionQuestion) {
            return response()->json([
                'error' => 'Question could not be found.',
            ], 404);
        }

        $question =
            $sessionQuestion->gameQuestion;

        return response()->json([
            'question_id' => $question->id,

            'question' => $question->question,

            'options' => $question->options,

            'button_sequence' => $question->button_sequence,

            'question_number' => $index + 1,

            'total_questions' => $gameSession->total_questions,
        ]);
    }

    /**
     * Turn technical failures into a student-friendly message.
     */
    private function friendlyGenerationError(\Throwable $e): string
    {
        $message = $e->getMessage();

        if (str_contains($message, 'No curriculum content found')) {
            return $message;
        }

        if (
            str_contains($message, 'cURL')
            || str_contains($message, 'timed out')
            || str_contains($message, 'Connection')
            || str_contains($message, 'OpenAI')
            || str_contains($message, 'Games AI')
            || str_contains($message, 'JSON')
            || str_contains($message, 'SSL')
        ) {
            return 'We could not reach the question service. Please check your internet connection and try again in a moment.';
        }

        return 'Something went wrong while preparing your game. Please check your connection and try again.';
    }
}
