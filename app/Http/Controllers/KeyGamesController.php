<?php

namespace App\Http\Controllers;

use App\GameQuestionGenerator;
use App\Models\GameQuestion;
use App\Models\GameSession;
use App\Models\GameSessionQuestion;
use App\Services\UsageTracker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Shared controller for the key-entry games:
 *
 *   - Find the Key          (find_the_key)
 *   - Calculator Race       (calculator_race)
 *   - The Calculator Keyboard (calculator_keyboard)
 *
 * All three games use the same session/question model and only differ in
 * the question batch that the AI generator is asked for.
 */
class KeyGamesController extends Controller
{
    /**
     * Map the public slug to the internal game type.
     */
    private function gameType(string $slug): string
    {
        return match ($slug) {
            'calculator-race' => 'calculator_race',
            'calculator-keyboard' => 'calculator_keyboard',
            default => 'find_the_key',
        };
    }

    /**
     * Show the game page.
     */
    public function show(string $game): View
    {
        $gameType = $this->gameType($game);

        UsageTracker::log('games', 'view_game', ['game_type' => $gameType]);

        return view('games.key-games', [
            'gameType' => $gameType,
        ]);
    }

    /**
     * Report generation progress.
     */
    public function generationStatus(Request $request, string $game): JsonResponse
    {
        $slug = $this->gameType($game);

        $key = session($slug.'.generation_key');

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
                'message' => 'Preparing your questions...',
            ]);
        }

        return response()->json($progress);
    }

    /**
     * Start a brand new game.
     */
    public function start(Request $request, string $game): JsonResponse
    {
        $gameType = $this->gameType($game);

        UsageTracker::log('games', 'start_game', ['game_type' => $gameType]);

        $request->validate([
            'subject' => ['required', 'in:core_mathematics,further_mathematics'],
            'class_level' => ['required', 'in:pre_shs,basic_10,basic_11,basic_12,wassce_mode'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
        ]);

        $subject = $request->input('subject');
        $classLevel = $request->input('class_level');
        $difficulty = $request->input('difficulty');

        $cacheKey = $gameType.':gen:'.$request->user()->id.':'.Str::uuid();

        session([$gameType.'.generation_key' => $cacheKey]);

        Cache::put($cacheKey, [
            'status' => 'generating',
            'percent' => 10,
            'message' => 'Fetching curriculum content...',
        ], now()->addMinutes(10));

        $generator = app(GameQuestionGenerator::class);

        try {
            /*
            |--------------------------------------------------------------------------
            | REVIEWED WORKBOOK QUESTIONS
            |--------------------------------------------------------------------------
            |
            | For games that have a curated bank for the selected level, use the
            | reviewed questions instead of asking the AI. This keeps foundational
            | calculator-key content accurate and repeatable.
            |
            */
            $curatedQuestions = $this->curatedQuestions(
                $gameType,
                $subject,
                $classLevel,
                $difficulty,
                10
            );

            if ($curatedQuestions->count() === 10) {
                Cache::put($cacheKey, [
                    'status' => 'generating',
                    'percent' => 70,
                    'message' => 'Loading reviewed workbook questions...',
                ], now()->addMinutes(10));

                $questions = $curatedQuestions;
            } else {
                Cache::put($cacheKey, [
                    'status' => 'generating',
                    'percent' => 40,
                    'message' => 'Generating questions with AI...',
                ], now()->addMinutes(10));

                $generatedQuestions = $generator->generateBatch(
                    $gameType,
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

                $questions = DB::transaction(function () use (
                    $generatedQuestions,
                    $gameType,
                    $subject,
                    $classLevel
                ) {
                    $questions = collect();

                    foreach ($generatedQuestions as $generatedQuestion) {
                        $questions->push(
                            GameQuestion::create([
                                'game_type' => $gameType,
                                'subject' => $subject,
                                'class_level' => $classLevel,
                                'curriculum_content_id' => $generatedQuestion['curriculum_content_id'],
                                'topic' => $generatedQuestion['topic'] ?? null,
                                'difficulty' => $generatedQuestion['difficulty'],
                                'question' => $generatedQuestion['question'],
                                'options' => $generatedQuestion['options'],
                                'correct_answer' => $generatedQuestion['correct_answer'],
                                'explanation' => $generatedQuestion['explanation'] ?? null,
                                'source_guidance' => 'Generated by Games AI from the CalMathics curriculum.',
                                'button_sequence' => $generatedQuestion['button_sequence'] ?? [],
                                'is_active' => true,
                            ])
                        );
                    }

                    return $questions;
                });
            }

            if ($questions->count() < 10) {
                $message = 'The game could not generate enough questions for this session. Please try again.';

                Cache::put($cacheKey, [
                    'status' => 'error',
                    'percent' => 100,
                    'message' => $message,
                ], now()->addMinutes(5));

                return response()->json(['error' => $message], 422);
            }

            Cache::put($cacheKey, [
                'status' => 'generating',
                'percent' => 90,
                'message' => 'Creating game session...',
            ], now()->addMinutes(10));

            $gameSession = DB::transaction(function () use (
                $request,
                $gameType,
                $subject,
                $classLevel,
                $difficulty,
                $questions
            ) {
                $gameSession = GameSession::create([
                    'user_id' => $request->user()->id,
                    'game_type' => $gameType,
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

            Cache::put($cacheKey, [
                'status' => 'done',
                'percent' => 100,
                'message' => 'Questions ready!',
            ], now()->addMinutes(5));

            session([
                $gameType.'.game_session_id' => $gameSession->id,
                $gameType.'.current_question_index' => 0,
            ]);

            session()->forget($gameType.'.generation_key');

            return $this->questionResponse($gameSession, 0);
        } catch (\Throwable $e) {
            $message = $this->friendlyGenerationError($e);

            Cache::put($cacheKey, [
                'status' => 'error',
                'percent' => 100,
                'message' => $message,
            ], now()->addMinutes(5));

            return response()->json(['error' => $message], 500);
        }
    }

    /**
     * Turn technical failures into a message a student can act on.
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

    /**
     * Pull a reviewed workbook question set when one exists for this game.
     */
    private function curatedQuestions(
        string $gameType,
        string $subject,
        string $classLevel,
        string $difficulty,
        int $limit
    ): Collection {
        $query = GameQuestion::query()
            ->where('game_type', $gameType)
            ->where('subject', $subject)
            ->where('class_level', $classLevel)
            ->where('is_active', true)
            ->where('source_guidance', 'like', 'Workbook%');

        $questions = (clone $query)
            ->where('difficulty', $difficulty)
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        if ($questions->count() < $limit) {
            $questions = $query
                ->inRandomOrder()
                ->limit($limit)
                ->get();
        }

        return $questions;
    }

    /**
     * Move to the next question.
     */
    public function next(Request $request, string $game): JsonResponse
    {
        $gameType = $this->gameType($game);

        $gameSession = $this->currentGameSession($request, $gameType);

        if (! $gameSession) {
            return response()->json(['error' => 'No active game session.'], 422);
        }

        $currentIndex = (int) session($gameType.'.current_question_index', 0);
        $nextIndex = $currentIndex + 1;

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

        session([$gameType.'.current_question_index' => $nextIndex]);

        return $this->questionResponse($gameSession, $nextIndex);
    }

    /**
     * Record a round that ran out of time, then move on.
     *
     * A question the student never attempted scores -1. A wrong attempt
     * still scores 0.
     */
    public function timeout(Request $request, string $game): JsonResponse
    {
        $gameType = $this->gameType($game);

        $gameSession = $this->currentGameSession($request, $gameType);

        if (! $gameSession) {
            return response()->json([
                'error' => 'Your game session has ended. Please start a new game.',
            ], 422);
        }

        $currentIndex = (int) session($gameType.'.current_question_index', 0);

        $sessionQuestion = $gameSession
            ->questions()
            ->where('question_order', $currentIndex + 1)
            ->first();

        if ($sessionQuestion && $sessionQuestion->is_correct === null) {
            DB::transaction(function () use ($sessionQuestion, $gameSession) {
                $sessionQuestion->update([
                    'student_answer' => '__timeout__',
                    'is_correct' => false,
                    'answered_at' => now(),
                ]);

                $gameSession->decrement('score');
            });
        }

        $gameSession->refresh();

        $nextIndex = $currentIndex + 1;

        if ($nextIndex >= $gameSession->total_questions) {
            $gameSession->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            return response()->json([
                'timed_out' => true,
                'finished' => true,
                'score' => $gameSession->score,
                'total' => $gameSession->total_questions,
            ]);
        }

        session([$gameType.'.current_question_index' => $nextIndex]);

        $question = $this->questionResponse($gameSession, $nextIndex);
        $data = $question->getData(true);
        $data['timed_out'] = true;
        $data['score'] = $gameSession->score;

        return response()->json($data);
    }

    /**
     * Replay the same questions in a different order.
     */
    public function replay(Request $request, string $game): JsonResponse
    {
        $gameType = $this->gameType($game);

        $previousSession = $this->currentGameSession($request, $gameType);

        if (! $previousSession) {
            return response()->json(['error' => 'No previous game session found.'], 422);
        }

        $previousQuestions = $previousSession
            ->questions()
            ->with('gameQuestion')
            ->orderBy('question_order')
            ->get();

        if ($previousQuestions->count() !== $previousSession->total_questions) {
            return response()->json(['error' => 'The previous game session is incomplete.'], 422);
        }

        $questionIds = $previousQuestions->pluck('game_question_id')->shuffle()->values();

        $newSession = DB::transaction(function () use ($request, $previousSession, $questionIds) {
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
            $gameType.'.game_session_id' => $newSession->id,
            $gameType.'.current_question_index' => 0,
        ]);

        return $this->questionResponse($newSession, 0);
    }

    /**
     * Check the student's answer.
     */
    public function answer(Request $request, string $game): JsonResponse
    {
        $gameType = $this->gameType($game);

        $request->validate([
            'answer' => ['required', 'string'],
        ]);

        $gameSession = $this->currentGameSession($request, $gameType);

        if (! $gameSession) {
            return response()->json(['error' => 'No active game session.'], 422);
        }

        $currentIndex = (int) session($gameType.'.current_question_index', 0);

        $sessionQuestion = $gameSession
            ->questions()
            ->where('question_order', $currentIndex + 1)
            ->with('gameQuestion')
            ->first();

        if (! $sessionQuestion || ! $sessionQuestion->gameQuestion) {
            return response()->json(['error' => 'This question could not be found.'], 422);
        }

        if ($sessionQuestion->is_correct !== null) {
            return response()->json(['error' => 'This question has already been answered.'], 422);
        }

        $question = $sessionQuestion->gameQuestion;

        $options = $this->shuffledOptions($question, $gameSession);

        $selectedAnswer = trim($request->answer);
        $correctAnswer = trim((string) $question->correct_answer);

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

        DB::transaction(function () use ($sessionQuestion, $gameSession, $selectedAnswer, $correct) {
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
     * The active session for this student and game.
     */
    private function currentGameSession(Request $request, string $gameType): ?GameSession
    {
        $sessionId = session($gameType.'.game_session_id');

        if (! $sessionId) {
            return null;
        }

        return GameSession::where('id', $sessionId)
            ->where('user_id', $request->user()->id)
            ->where('game_type', $gameType)
            ->first();
    }

    /**
     * Build the JSON payload for one question.
     */
    private function questionResponse(GameSession $gameSession, int $index): JsonResponse
    {
        $sessionQuestion = $gameSession
            ->questions()
            ->with('gameQuestion')
            ->where('question_order', $index + 1)
            ->first();

        if (! $sessionQuestion) {
            return response()->json(['error' => 'Question could not be found.'], 404);
        }

        $question = $sessionQuestion->gameQuestion;

        return response()->json([
            'session_id' => $gameSession->id,
            'question_id' => $question->id,
            'question' => $question->question,
            'options' => $this->shuffledOptions($question, $gameSession),
            'button_sequence' => $question->button_sequence,
            'question_number' => $index + 1,
            'total_questions' => $gameSession->total_questions,
        ]);
    }

    /**
     * Return a question's four options with the correct answer placed in a
     * random position. The shuffle is deterministic per question + session so
     * the same order is shown when the answer is later checked, but differs
     * from one game session to the next.
     *
     * @return array<string, string>
     */
    private function shuffledOptions(GameQuestion $question, GameSession $session): array
    {
        $options = $question->options;

        if (is_string($options)) {
            $options = json_decode($options, true) ?? [];
        }

        if (! is_array($options) || count($options) !== 4) {
            return is_array($options) ? $options : [];
        }

        $values = array_values(array_map(
            fn ($option) => (string) $option,
            $options
        ));

        mt_srand(crc32((string) $question->id.':'.(string) $session->id));
        shuffle($values);
        mt_srand();

        $letters = ['A', 'B', 'C', 'D'];
        $shuffled = [];

        foreach ($values as $index => $value) {
            $shuffled[$letters[$index]] = $value;
        }

        return $shuffled;
    }
}
