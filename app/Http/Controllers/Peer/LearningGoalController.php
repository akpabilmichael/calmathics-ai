<?php

namespace App\Http\Controllers\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreLearningGoalRequest;
use App\Http\Requests\Peer\UpdateLearningGoalRequest;
use App\Models\Peer\LearningGoal;
use App\Services\Peer\LearningGoalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LearningGoalController extends Controller
{
    public function store(StoreLearningGoalRequest $request, LearningGoalService $goals): RedirectResponse
    {
        $goals->create($request->user()->peerProfile, $request->validated());

        return redirect()
            ->route('peer.achievements.index')
            ->with('status', 'Learning goal added.');
    }

    public function update(
        UpdateLearningGoalRequest $request,
        LearningGoal $goal,
        LearningGoalService $goals
    ): RedirectResponse {
        Gate::authorize('update', $goal);

        $goals->update($goal, $request->validated());

        return redirect()
            ->route('peer.achievements.index')
            ->with('status', 'Learning goal updated.');
    }

    public function destroy(Request $request, LearningGoal $goal, LearningGoalService $goals): RedirectResponse
    {
        Gate::authorize('delete', $goal);

        $goals->archive($goal);

        return redirect()
            ->route('peer.achievements.index')
            ->with('status', 'Learning goal archived.');
    }
}
