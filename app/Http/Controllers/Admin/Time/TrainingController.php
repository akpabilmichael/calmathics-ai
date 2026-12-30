<?php

namespace App\Http\Controllers\Admin\Time;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Time\TimeTraining;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(Request $request): View
    {
        $query = TimeTraining::query()
            ->with('school')
            ->withCount([
                'participants',
                'participants as fully_participated_count' => function ($query) {
                    $query->whereNotNull('pre_completed_at')
                        ->whereNotNull('post_completed_at');
                },
            ]);

        if ($request->filled('school')) {
            $query->where('school_id', $request->integer('school'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->filled('search')) {
            $term = $request->string('search')->toString();
            $query->where(function ($query) use ($term) {
                $query->where('title', 'like', "%{$term}%")
                    ->orWhere('venue', 'like', "%{$term}%")
                    ->orWhereHas('school', fn ($query) => $query->where('name', 'like', "%{$term}%"));
            });
        }

        return view('admin.time.trainings.index', [
            'trainings' => $query->orderByDesc('starts_at')->orderByDesc('id')->paginate(20)->withQueryString(),
            'schools' => School::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $selectedSchool = $request->filled('school')
            ? School::query()->find($request->integer('school'))
            : null;

        return view('admin.time.trainings.create', [
            'schools' => School::query()->active()->orderBy('name')->get(),
            'selectedSchool' => $selectedSchool,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;

        $training = TimeTraining::create($data);

        return redirect()
            ->route('admin.time.trainings.show', $training)
            ->with('status', 'Training session created. Share the public link with teachers.');
    }

    public function show(TimeTraining $training): View
    {
        $training->load(['school.region', 'school.timeProfile', 'participants.assessments']);

        return view('admin.time.trainings.show', [
            'training' => $training,
            'preCount' => $training->assessments()->where('phase', 'pre')->count(),
            'postCount' => $training->assessments()->where('phase', 'post')->count(),
            'matchedCount' => $training->participants()->where('match_status', 'matched')->count(),
            'fullyParticipated' => $training->fullyParticipatedCount(),
        ]);
    }

    public function edit(TimeTraining $training): View
    {
        return view('admin.time.trainings.edit', [
            'training' => $training,
            'schools' => School::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, TimeTraining $training): RedirectResponse
    {
        $training->update($this->validated($request));

        return redirect()
            ->route('admin.time.trainings.show', $training)
            ->with('status', 'Training session updated.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['pre', 'post', 'combined'])],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'venue' => ['nullable', 'string', 'max:255'],
            'facilitator' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['planned', 'in_progress', 'completed', 'cancelled'])],
            'teachers_expected' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'students_target' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
    }
}
