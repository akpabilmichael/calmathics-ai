<?php

namespace App\Http\Controllers;

use App\Models\GameSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    /**
     * Display the learner's profile.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $sessions = GameSession::query()
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        $gameLabels = [
            'calculator_detective' => 'Calculator Detective',
            'chief_examiner' => 'Chief Examiner',
            'find_the_key' => 'Find the Key',
            'calculator_race' => 'Calculator Race',
            'calculator_keyboard' => 'The Calculator Keyboard',
        ];

        $subjectLabels = [
            'core_mathematics' => 'Core Mathematics',
            'further_mathematics' => 'Further Mathematics',
        ];

        $levelLabels = [
            'pre_shs' => 'Pre-SHS',
            'basic_10' => 'Basic 10',
            'basic_11' => 'Basic 11',
            'basic_12' => 'Basic 12',
            'wassce_mode' => 'WASSCE Mode',
        ];

        $accuracy = $this->accuracy($sessions);

        $gamesPlayed = max(
            (int) ($user->games_played ?? 0),
            $sessions->count()
        );

        $bestScore = max(
            (int) ($user->best_score ?? 0),
            (int) $sessions->max('score')
        );

        $questionsAttempted = (int) $sessions->sum('total_questions');

        $challengesWon = (int) ($user->challenges_won ?? 0);
        $challengesPlayed = $challengesWon + (int) ($user->challenges_lost ?? 0);

        $byGame = $this->breakdown($sessions, 'game_type', $gameLabels);
        $bySubject = $this->breakdown($sessions, 'subject', $subjectLabels);

        $recentSessions = $sessions
            ->take(5)
            ->map(function (GameSession $session) use ($gameLabels, $subjectLabels, $levelLabels) {
                $total = (int) $session->total_questions;
                $score = (int) $session->score;

                return [
                    'game' => $gameLabels[$session->game_type]
                        ?? Str::of((string) $session->game_type)->replace('_', ' ')->title()->toString(),
                    'subject' => $subjectLabels[$session->subject]
                        ?? Str::of((string) $session->subject)->replace('_', ' ')->title()->toString(),
                    'level' => $levelLabels[$session->class_level]
                        ?? Str::of((string) $session->class_level)->replace('_', ' ')->title()->toString(),
                    'score' => $score,
                    'total' => $total,
                    'percent' => $total > 0 ? (int) round(($score / $total) * 100) : 0,
                    'completed' => $session->status === 'completed',
                    'date' => $session->completed_at ?? $session->created_at,
                ];
            })
            ->all();

        [$strengths, $focusAreas] = $this->learningFocus($user, $bySubject);

        $streak = $this->activityStreak($user);

        return view('profile-enhanced', [
            'user' => $user,
            'initials' => $this->initials($user->name),
            'stats' => [
                'games_played' => $gamesPlayed,
                'best_score' => $bestScore,
                'accuracy' => $accuracy,
                'questions_attempted' => $questionsAttempted,
                'challenges_won' => $challengesWon,
                'challenges_played' => $challengesPlayed,
                'streak' => $streak,
            ],
            'byGame' => $byGame,
            'bySubject' => $bySubject,
            'recentSessions' => $recentSessions,
            'strengths' => $strengths,
            'focusAreas' => $focusAreas,
        ]);
    }

    /**
     * Upload a new profile picture for the learner.
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();

        $path = $request->file('avatar')->store('avatars', 'local');

        if ($user->avatar_path && Storage::disk('local')->exists($user->avatar_path)) {
            Storage::disk('local')->delete($user->avatar_path);
        }

        $user->update(['avatar_path' => $path]);

        return back()->with('status', 'Your profile picture has been updated.');
    }

    /**
     * Remove the learner's profile picture.
     */
    public function removeAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar_path && Storage::disk('local')->exists($user->avatar_path)) {
            Storage::disk('local')->delete($user->avatar_path);
        }

        $user->update(['avatar_path' => null]);

        return back()->with('status', 'Your profile picture has been removed.');
    }

    /**
     * Serve the authenticated learner's profile picture.
     */
    public function avatar(Request $request): StreamedResponse
    {
        $user = $request->user();

        abort_unless(
            $user->avatar_path && Storage::disk('local')->exists($user->avatar_path),
            404
        );

        return Storage::disk('local')->response($user->avatar_path);
    }

    /**
     * Average percentage score across sessions that recorded a total.
     */
    private function accuracy(Collection $sessions): ?int
    {
        $scored = $sessions->filter(
            fn (GameSession $session) => (int) $session->total_questions > 0
        );

        if ($scored->isEmpty()) {
            return null;
        }

        $average = $scored->avg(
            fn (GameSession $session) => ((int) $session->score / (int) $session->total_questions) * 100
        );

        return (int) round($average);
    }

    /**
     * Group sessions by a column and summarise each group.
     */
    private function breakdown(Collection $sessions, string $column, array $labels): array
    {
        return $sessions
            ->groupBy(fn (GameSession $session) => $session->{$column} ?: 'unknown')
            ->map(function (Collection $group, string $value) use ($labels) {
                return [
                    'key' => $value,
                    'label' => $labels[$value]
                        ?? Str::of($value)->replace('_', ' ')->title()->toString(),
                    'sessions' => $group->count(),
                    'accuracy' => $this->accuracy($group),
                    'best' => (int) $group->max('score'),
                    'total' => (int) $group->max('total_questions'),
                ];
            })
            ->sortByDesc('sessions')
            ->values()
            ->all();
    }

    /**
     * Pick out what the learner is good at and what to work on next.
     */
    private function learningFocus($user, array $bySubject): array
    {
        $strengths = is_array($user->strengths) ? $user->strengths : [];
        $focusAreas = is_array($user->weak_areas) ? $user->weak_areas : [];

        $rated = collect($bySubject)->filter(
            fn (array $subject) => $subject['accuracy'] !== null
        );

        if ($strengths === [] && $rated->isNotEmpty()) {
            $best = $rated->sortByDesc('accuracy')->first();

            if ($best['accuracy'] >= 60) {
                $strengths[] = $best['label'];
            }
        }

        if ($focusAreas === [] && $rated->count() > 1) {
            $weakest = $rated->sortBy('accuracy')->first();

            if ($weakest['accuracy'] < 60) {
                $focusAreas[] = $weakest['label'];
            }
        }

        return [$strengths, $focusAreas];
    }

    /**
     * Consecutive days with recorded CalMathics activity.
     */
    private function activityStreak($user): int
    {
        $dates = $user->usageLogs()
            ->orderByDesc('created_at')
            ->pluck('created_at')
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->unique()
            ->values();

        if ($dates->isEmpty()) {
            return 0;
        }

        $cursor = now()->startOfDay();

        if ($dates->first() !== $cursor->toDateString()) {
            $cursor = $cursor->subDay();
        }

        $streak = 0;

        foreach ($dates as $date) {
            if ($date === $cursor->toDateString()) {
                $streak++;
                $cursor = $cursor->subDay();

                continue;
            }

            if ($date < $cursor->toDateString()) {
                break;
            }
        }

        return $streak;
    }

    /**
     * First letters of the learner's name.
     */
    private function initials(?string $name): string
    {
        $parts = preg_split('/\s+/', trim((string) $name)) ?: [];

        $parts = array_filter($parts);

        if ($parts === []) {
            return 'CM';
        }

        $first = mb_substr($parts[0], 0, 1);

        $last = count($parts) > 1
            ? mb_substr($parts[count($parts) - 1], 0, 1)
            : '';

        return mb_strtoupper("{$first}{$last}");
    }
}
