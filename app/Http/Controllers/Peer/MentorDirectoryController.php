<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\MentorSubjectStatus;
use App\Enums\Peer\ShsLevel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreMentoringRequestRequest;
use App\Models\AcademicProgramme;
use App\Models\CurriculumSubject;
use App\Models\Peer\Block;
use App\Models\Peer\PeerProfile;
use App\Models\Region;
use App\Models\School;
use App\Services\Peer\MentoringRequestService;
use App\Services\Peer\MentorMatchingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MentorDirectoryController extends Controller
{
    public function index(Request $request, MentorMatchingService $matching): View
    {
        $viewer = $request->user()->peerProfile()
            ->with(['learningNeeds.subject', 'subjectInterests.subject'])
            ->firstOrFail();

        $filters = $request->validate([
            'subject_id' => ['nullable', 'integer', Rule::exists('curriculum_subjects', 'id')->where('is_active', true)],
            'region_id' => ['nullable', 'integer', Rule::exists('regions', 'id')],
            'school_id' => ['nullable', 'integer', Rule::exists('schools', 'id')],
            'programme_id' => ['nullable', 'integer', Rule::exists('academic_programmes', 'id')],
            'shs_level' => ['nullable', Rule::enum(ShsLevel::class)],
            'day' => ['nullable', Rule::in(array_keys(config('peer.availability.days', [])))],
            'time' => ['nullable', Rule::in(array_keys(config('peer.availability.times', [])))],
            'cross_school' => ['nullable', 'boolean'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $filters['cross_school'] = $request->boolean('cross_school');
        $mentors = $matching->search($viewer, $filters);
        $selectedSubject = ! empty($filters['subject_id'])
            ? $matching->resolveSubject($viewer, $filters['subject_id'])
            : null;

        return view('peer.mentors.index', [
            'viewer' => $viewer,
            'mentors' => $mentors,
            'selectedSubject' => $selectedSubject,
            'regions' => Region::query()->active()->ordered()->get(),
            'schools' => School::query()->active()->orderBy('name')->get(),
            'programmes' => AcademicProgramme::query()->active()->ordered()->get(),
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
            'filters' => $filters,
            'canRequest' => ! $viewer->isTeacherSupporter() && $viewer->participation_status->canParticipate(),
            'filtersOpen' => $request->hasAny(['subject_id', 'region_id', 'school_id', 'programme_id', 'shs_level', 'day', 'time', 'cross_school', 'search']),
        ]);
    }

    public function show(Request $request, string $handle): View
    {
        $mentor = PeerProfile::query()
            ->with([
                'user',
                'school',
                'region',
                'programme',
                'mentorSubjects' => fn ($query) => $query->where('status', MentorSubjectStatus::Approved->value),
                'mentorSubjects.subject',
                'availabilitySlots' => fn ($query) => $query->where('is_active', true)->orderBy('day_of_week')->orderBy('start_time'),
            ])
            ->where('handle', $handle)
            ->where('mentor_status', MentorStatus::Approved->value)
            ->firstOrFail();

        $viewer = $request->user()->peerProfile;

        $blocked = Block::query()
            ->where(function ($query) use ($viewer, $mentor) {
                $query->where('blocker_id', $viewer->user_id)->where('blocked_id', $mentor->user_id);
            })
            ->orWhere(function ($query) use ($viewer, $mentor) {
                $query->where('blocker_id', $mentor->user_id)->where('blocked_id', $viewer->user_id);
            })
            ->exists();

        $canRequest = $viewer
            && ! $viewer->isTeacherSupporter()
            && $viewer->participation_status->canParticipate()
            && $viewer->user_id !== $mentor->user_id
            && $mentor->is_accepting_requests
            && $mentor->mentorSubjects->isNotEmpty()
            && ! $blocked;

        return view('peer.mentors.show', [
            'mentor' => $mentor,
            'viewer' => $viewer,
            'canRequest' => $canRequest,
            'approvedSubjects' => $mentor->mentorSubjects,
        ]);
    }

    public function storeRequest(
        StoreMentoringRequestRequest $request,
        string $handle,
        MentoringRequestService $requests
    ): RedirectResponse {
        $mentor = PeerProfile::query()
            ->with(['user', 'mentorSubjects.subject'])
            ->where('handle', $handle)
            ->where('mentor_status', MentorStatus::Approved->value)
            ->firstOrFail();

        $mentee = $request->user()->peerProfile()->firstOrFail();
        $subject = CurriculumSubject::query()->where('is_active', true)->findOrFail($request->integer('subject_id'));

        $requests->create($mentee, $mentor, $subject, $request->validated());

        return redirect()
            ->route('peer.mentoring.index')
            ->with('status', 'Your mentoring request was sent. You will be notified when the mentor responds.');
    }
}
