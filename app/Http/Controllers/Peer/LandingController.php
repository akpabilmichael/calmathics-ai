<?php

namespace App\Http\Controllers\Peer;

use App\Http\Controllers\Controller;
use App\Models\CurriculumSubject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            if ($user->role === 'admin') {
                return redirect()->route('admin.peer.dashboard');
            }

            return $user->peerProfile
                ? redirect()->route('peer.overview')
                : redirect()->route('peer.join');
        }

        return view('peer.landing', [
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
            'profile' => null,
        ]);
    }

    public function guidelines(): View
    {
        return view('peer.guidelines');
    }
}
