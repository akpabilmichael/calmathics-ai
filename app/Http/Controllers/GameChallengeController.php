<?php

namespace App\Http\Controllers;

use App\Models\GameChallenge;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GameChallengeController extends Controller
{
    /**
     * Create a new game challenge.
     */
    public function store(): JsonResponse
    {
        $validated = request()->validate([
            'game_name' => [
                'required',
                'string',
                'max:100',
            ],

            'subject' => [
                'required',
                'in:core_mathematics,further_mathematics',
            ],

            'class_level' => [
                'required',
                'in:pre_shs,basic_10,basic_11,basic_12,wassce_mode',
            ],

            'score' => [
                'required',
                'integer',
            ],

            'total_questions' => [
                'required',
                'integer',
                'min:1',
            ],

            'difficulty' => [
                'required',
                'in:easy,medium,hard',
            ],
        ]);

        $challenge = GameChallenge::create([
            'user_id' => auth()->id(),

            'game_name' => $validated['game_name'],

            'subject' => $validated['subject'],

            'class_level' => $validated['class_level'],

            'score' => $validated['score'],

            'total_questions' => $validated['total_questions'],

            'difficulty' => $validated['difficulty'],

            'token' => Str::random(32),

            'views' => 0,
        ]);

        return response()->json([
            'success' => true,

            'url' => route(
                'games.challenge.show',
                $challenge->token
            ),
        ]);
    }

    /**
     * Display a challenge.
     */
    public function show(string $token): View
    {
        $challenge = GameChallenge::with('user')
            ->where('token', $token)
            ->firstOrFail();

        $challenge->increment('views');

        return view(
            'games.challenge',
            compact('challenge')
        );
    }
}
