<?php

namespace App\Http\Controllers\Time;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Time\TimeSchoolProfile;
use App\Models\Time\TimeTraining;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $schools = TimeSchoolProfile::query()
            ->with('school.region')
            ->where('status', 'active')
            ->whereHas('school', fn ($query) => $query->active())
            ->get()
            ->sortBy(fn (TimeSchoolProfile $profile) => mb_strtolower((string) $profile->school?->name))
            ->values();

        return view('time.landing', [
            'schools' => $schools,
        ]);
    }

    public function selectSchool(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school' => ['required', 'exists:schools,id'],
        ]);

        return redirect()->route('time.school', $data['school']);
    }

    public function school(School $school): View
    {
        $profile = TimeSchoolProfile::query()
            ->with('school.region')
            ->where('school_id', $school->id)
            ->firstOrFail();

        return view('time.school', [
            'profile' => $profile,
            'school' => $profile->school,
        ]);
    }

    public function training(string $token): View
    {
        $training = TimeTraining::query()
            ->with(['school.region', 'school.timeProfile'])
            ->where('public_token', $token)
            ->firstOrFail();

        return view('time.training', [
            'training' => $training,
        ]);
    }
}
