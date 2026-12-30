<?php

namespace App\Http\Controllers\Time;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Time\TimeSchoolProfile;
use App\Models\Time\TimeTeacherParticipant;
use App\Models\Time\TimeTraining;
use App\Services\Time\ParticipantCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TeacherAssessmentController extends Controller
{
    public function showPre(Request $request): View|RedirectResponse
    {
        $training = $this->resolveTraining($request);

        if (! $training && ! $request->filled('school')) {
            return redirect()
                ->route('time.landing')
                ->with('status', 'Select your school first to see whether the assessment is open.');
        }

        $requestedSchoolId = $training?->school_id ?? $request->integer('school');

        if ($requestedSchoolId && ! $this->assessmentIsOpen((int) $requestedSchoolId, 'pre')) {
            return $this->closedView('Pre-training assessment closed', $training?->school?->name ?? School::query()->find($requestedSchoolId)?->name, 'pre');
        }

        return view('time.teacher.pre', [
            'schools' => $this->openSchools('pre'),
            'trainings' => $this->openTrainings('pre'),
            'training' => $training,
            'selectedSchoolId' => old('school_id', $training?->school_id ?? $request->integer('school')),
            'selectedTrainingId' => old('training_id', $training?->id),
        ]);
    }

    public function storePre(Request $request, ParticipantCodeService $codes): RedirectResponse
    {
        $data = $this->validatePre($request);

        $this->ensureAssessmentOpen((int) $data['school_id'], 'pre', 'school_id');

        $training = $this->resolveTrainingForSchool($data['training_id'] ?? null, (int) $data['school_id']);

        $participant = DB::transaction(function () use ($data, $training, $codes, $request) {
            $participant = TimeTeacherParticipant::create([
                'training_id' => $training?->id,
                'school_id' => $data['school_id'],
                'participant_code' => $codes->teacher((int) $data['school_id']),
                'sex' => $data['sex'],
                'experience_band' => $data['experience_band'],
                'previous_training' => (bool) $data['previous_training'],
                'previous_training_details' => $data['previous_training_details'] ?? null,
                'match_status' => 'unmatched_pre',
                'recovery_ip_hash' => $this->ipHash($request),
                'pre_completed_at' => now(),
            ]);

            $participant->assessments()->create($this->prePayload($data, $participant));

            return $participant;
        });

        return redirect()
            ->route('time.teacher.confirmation', $participant)
            ->with('pre_submitted', true);
    }

    public function confirmation(TimeTeacherParticipant $participant): View
    {
        $participant->load(['school.region', 'training', 'assessments']);

        return view('time.teacher.confirmation', [
            'participant' => $participant,
        ]);
    }

    public function slip(TimeTeacherParticipant $participant): View
    {
        $participant->load(['school.region', 'training']);

        return view('time.teacher.slip', [
            'participant' => $participant,
            'forPdf' => false,
        ]);
    }

    public function slipPdf(TimeTeacherParticipant $participant)
    {
        $participant->load(['school.region', 'training']);

        $pdf = Pdf::loadView('time.teacher.slip', [
            'participant' => $participant,
            'forPdf' => true,
        ])->setPaper('a5');

        return $pdf->download('calmathics-time-participant-'.$participant->participant_code.'.pdf');
    }

    public function showPostLookup(Request $request): View
    {
        $training = $this->resolveTraining($request);

        if ($training && ! $this->assessmentIsOpen((int) $training->school_id, 'post')) {
            return $this->closedView('Post-training assessment closed', $training->school?->name, 'post');
        }

        if ($request->filled('school') && ! $this->assessmentIsOpen($request->integer('school'), 'post')) {
            return $this->closedView('Post-training assessment closed', School::query()->find($request->integer('school'))?->name, 'post');
        }

        return view('time.teacher.post-lookup', [
            'schools' => $this->openSchools('post'),
            'trainings' => $this->openTrainings('post'),
            'training' => $training,
            'selectedSchoolId' => old('school_id', $training?->school_id ?? $request->integer('school')),
            'selectedTrainingId' => old('training_id', $training?->id),
        ]);
    }

    public function lookupPost(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'participant_code' => ['required', 'string', 'max:30'],
            'school_id' => ['required', 'exists:schools,id'],
            'training_id' => ['nullable', 'exists:time_trainings,id'],
        ]);

        $participant = TimeTeacherParticipant::query()
            ->where('participant_code', strtoupper(trim($data['participant_code'])))
            ->first();

        if (! $participant) {
            return back()
                ->withInput()
                ->withErrors([
                    'participant_code' => 'We could not find that participant code. Check the code on your confirmation slip, or use the option below if you no longer have it.',
                ]);
        }

        if (! $this->assessmentIsOpen((int) $participant->school_id, 'post')) {
            return back()
                ->withInput()
                ->withErrors([
                    'participant_code' => 'The post-training assessment is not currently open for this school. This usually means the training has not yet taken place. If you believe it should be open, contact the TiME facilitator or programme coordinator.',
                ]);
        }

        return redirect()->route('time.teacher.post', $participant);
    }

    public function recoverCode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
        ]);

        if (! $this->assessmentIsOpen((int) $data['school_id'], 'post')) {
            return back()
                ->withInput()
                ->withErrors([
                    'participant_code' => 'The post-training assessment is not currently open for this school. This usually means the training has not yet taken place. If you believe it should be open, contact the TiME facilitator or programme coordinator.',
                ]);
        }

        $participants = TimeTeacherParticipant::query()
            ->where('school_id', $data['school_id'])
            ->where('recovery_ip_hash', $this->ipHash($request))
            ->whereNotNull('pre_completed_at')
            ->latest()
            ->limit(2)
            ->get();

        if ($participants->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors([
                    'participant_code' => 'No participant code created from this device could be found for that school. Please check your confirmation slip or ask the facilitator.',
                ]);
        }

        if ($participants->count() > 1) {
            return back()
                ->withInput()
                ->withErrors([
                    'participant_code' => 'More than one participant code was created from this device. For privacy, please check your confirmation slip or ask the facilitator to help you find it.',
                ]);
        }

        return redirect()
            ->route('time.teacher.post', $participants->first())
            ->with('status', 'We found your participant code from this device: '.$participants->first()->participant_code);
    }

    public function storeUnmatchedPost(Request $request, ParticipantCodeService $codes): RedirectResponse
    {
        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'training_id' => ['nullable', 'exists:time_trainings,id'],
        ]);

        $this->ensureAssessmentOpen((int) $data['school_id'], 'post', 'school_id');

        $training = $this->resolveTrainingForSchool($data['training_id'] ?? null, (int) $data['school_id']);

        $participant = TimeTeacherParticipant::create([
            'training_id' => $training?->id,
            'school_id' => $data['school_id'],
            'participant_code' => $codes->teacher((int) $data['school_id']),
            'match_status' => 'unmatched_post',
            'label' => 'Post-training only',
        ]);

        return redirect()
            ->route('time.teacher.post', $participant)
            ->with('unmatched_notice', true);
    }

    public function showPost(TimeTeacherParticipant $participant): View
    {
        $participant->load(['school.region', 'training', 'preAssessment', 'postAssessment']);

        if (! $participant->postAssessment && ! $this->assessmentIsOpen((int) $participant->school_id, 'post')) {
            return $this->closedView('Post-training assessment closed', $participant->school?->name, 'post');
        }

        return view('time.teacher.post', [
            'participant' => $participant,
            'alreadySubmitted' => $participant->postAssessment !== null,
        ]);
    }

    public function storePost(
        Request $request,
        TimeTeacherParticipant $participant
    ): RedirectResponse {
        if ($participant->postAssessment()->exists()) {
            return redirect()
                ->route('time.teacher.confirmation', $participant)
                ->with('post_submitted', true);
        }

        if (! $this->assessmentIsOpen((int) $participant->school_id, 'post')) {
            return redirect()->route('time.teacher.post', $participant);
        }

        $data = $this->validatePost($request);

        DB::transaction(function () use ($data, $participant) {
            $payload = $this->postPayload($data, $participant);

            $participant->assessments()->create($payload);

            $participant->update([
                'post_completed_at' => now(),
                'match_status' => $participant->pre_completed_at ? 'matched' : 'unmatched_post',
            ]);
        });

        return redirect()
            ->route('time.teacher.confirmation', $participant)
            ->with('post_submitted', true);
    }

    private function validatePre(Request $request): array
    {
        $teacher = config('time.teacher');
        $rules = [
            'school_id' => ['required', 'exists:schools,id'],
            'training_id' => ['nullable', 'exists:time_trainings,id'],
            'sex' => ['required', Rule::in(array_keys($teacher['sex']))],
            'experience_band' => ['required', Rule::in(array_keys($teacher['experience_bands']))],
            'previous_training' => ['required', 'boolean'],
            'previous_training_details' => ['nullable', 'string', 'max:1000', 'required_if:previous_training,1'],
            'calculator_models' => ['required', 'array', 'min:1'],
            'calculator_models.*' => [Rule::in(array_keys(config('time.calculator_models')))],
            'student_access_band' => ['required', Rule::in(array_keys($teacher['access_bands']))],
            'wassce_contribution_band' => ['required', Rule::in(array_keys($teacher['access_bands']))],
            'wassce_section' => ['required', Rule::in(array_keys($teacher['wassce_sections']))],
            'dependence_attitude' => ['required', 'integer', 'between:1,5'],
            'cheating_attitude' => ['required', 'integer', 'between:1,5'],
            'textbook_awareness' => ['required', Rule::in(array_keys($teacher['textbook_awareness']))],
        ];

        foreach ($teacher['competencies'] as $competency) {
            $rules[$competency['key']] = ['required', 'integer', 'between:1,5'];
        }

        $messages = [
            'school_id.required' => 'Please select your school.',
            'sex.required' => 'Please select your sex.',
            'experience_band.required' => 'Please select your years of Mathematics teaching experience.',
            'previous_training.required' => 'Please answer the previous in-service training question.',
            'previous_training_details.required_if' => 'Please give brief details of the previous in-service training.',
            'calculator_models.required' => 'Select at least one calculator model.',
            'student_access_band.required' => 'Please estimate the percentage of students with calculator access.',
            'wassce_contribution_band.required' => 'Please answer the WASSCE contribution question.',
            'wassce_section.required' => 'Please select the WASSCE section.',
            'dependence_attitude.required' => 'Please answer the calculator dependence statement.',
            'cheating_attitude.required' => 'Please answer the examination cheating statement.',
            'textbook_awareness.required' => 'Please answer the CalMathics textbook awareness question.',
        ];

        foreach ($teacher['competencies'] as $number => $competency) {
            $messages[$competency['key'].'.required'] = 'Please rate competency area '.$number.'.';
        }

        return $request->validate($rules, $messages);
    }

    private function validatePost(Request $request): array
    {
        $teacher = config('time.teacher');
        $rules = [
            'wassce_contribution_band' => ['required', Rule::in(array_keys($teacher['access_bands']))],
            'wassce_section' => ['required', Rule::in(array_keys($teacher['wassce_sections']))],
            'dependence_attitude' => ['required', 'integer', 'between:1,5'],
            'cheating_attitude' => ['required', 'integer', 'between:1,5'],
            'training_relevance' => ['required', 'integer', 'between:1,5'],
            'training_practical' => ['required', 'integer', 'between:1,5'],
            'training_useful_apps' => ['nullable', 'string', 'max:2000'],
            'training_support' => ['nullable', 'string', 'max:2000'],
        ];

        foreach ($teacher['competencies'] as $competency) {
            $rules[$competency['key']] = ['required', 'integer', 'between:1,5'];
        }

        $messages = [
            'wassce_contribution_band.required' => 'Please answer the WASSCE contribution question.',
            'wassce_section.required' => 'Please select the WASSCE section.',
            'dependence_attitude.required' => 'Please answer the calculator dependence statement.',
            'cheating_attitude.required' => 'Please answer the examination cheating statement.',
            'training_relevance.required' => 'Please rate how relevant the training was.',
            'training_practical.required' => 'Please rate the usefulness of the practical demonstrations.',
        ];

        foreach ($teacher['competencies'] as $number => $competency) {
            $messages[$competency['key'].'.required'] = 'Please rate competency area '.$number.'.';
        }

        return $request->validate($rules, $messages);
    }

    private function prePayload(array $data, TimeTeacherParticipant $participant): array
    {
        $payload = [
            'school_id' => $participant->school_id,
            'training_id' => $participant->training_id,
            'phase' => 'pre',
            'instrument_version' => config('time.version'),
            'calculator_models' => array_values($data['calculator_models']),
            'student_access_band' => $data['student_access_band'],
            'wassce_contribution_band' => $data['wassce_contribution_band'],
            'wassce_section' => $data['wassce_section'],
            'dependence_attitude' => $data['dependence_attitude'],
            'cheating_attitude' => $data['cheating_attitude'],
            'textbook_awareness' => $data['textbook_awareness'],
            'submitted_at' => now(),
        ];

        foreach (config('time.teacher.competencies') as $competency) {
            $payload[$competency['key']] = $data[$competency['key']];
        }

        return $payload;
    }

    private function postPayload(array $data, TimeTeacherParticipant $participant): array
    {
        $payload = [
            'school_id' => $participant->school_id,
            'training_id' => $participant->training_id,
            'phase' => 'post',
            'instrument_version' => config('time.version'),
            'wassce_contribution_band' => $data['wassce_contribution_band'],
            'wassce_section' => $data['wassce_section'],
            'dependence_attitude' => $data['dependence_attitude'],
            'cheating_attitude' => $data['cheating_attitude'],
            'training_relevance' => $data['training_relevance'],
            'training_practical' => $data['training_practical'],
            'training_useful_apps' => $data['training_useful_apps'] ?? null,
            'training_support' => $data['training_support'] ?? null,
            'submitted_at' => now(),
        ];

        foreach (config('time.teacher.competencies') as $competency) {
            $payload[$competency['key']] = $data[$competency['key']];
        }

        return $payload;
    }

    private function openSchools(string $phase)
    {
        return School::query()
            ->active()
            ->whereHas('timeProfile', function ($query) use ($phase) {
                $query->where($phase.'_assessment_open', true);
            })
            ->orderBy('name')
            ->get();
    }

    private function openTrainings(string $phase)
    {
        return TimeTraining::query()
            ->with('school.timeProfile')
            ->whereHas('school.timeProfile', function ($query) use ($phase) {
                $query->where($phase.'_assessment_open', true);
            })
            ->orderByDesc('starts_at')
            ->get();
    }

    private function assessmentIsOpen(int $schoolId, string $phase): bool
    {
        $profile = TimeSchoolProfile::query()
            ->where('school_id', $schoolId)
            ->first();

        return $profile !== null
            && (bool) $profile->{$phase.'_assessment_open'};
    }

    private function ensureAssessmentOpen(int $schoolId, string $phase, string $errorKey): void
    {
        if ($this->assessmentIsOpen($schoolId, $phase)) {
            return;
        }

        $message = $phase === 'post'
            ? 'The post-training assessment is not currently open for the selected school. This usually means the training has not yet taken place. If you believe it should be open, contact the TiME facilitator or programme coordinator.'
            : 'The pre-training assessment is not currently open for the selected school. If you believe it should be open, contact the TiME facilitator or programme coordinator.';

        throw ValidationException::withMessages([
            $errorKey => $message,
        ]);
    }

    private function closedView(string $title, ?string $schoolName = null, string $phase = 'post'): View
    {
        return view('time.teacher.closed', [
            'title' => $title,
            'schoolName' => $schoolName,
            'phase' => $phase,
        ]);
    }

    private function ipHash(Request $request): string
    {
        return hash('sha256', (string) $request->ip().'|'.(string) config('app.key'));
    }

    private function resolveTraining(Request $request): ?TimeTraining
    {
        if (filled($request->query('training'))) {
            return TimeTraining::query()
                ->with('school.region')
                ->where('public_token', $request->query('training'))
                ->first();
        }

        if (filled($request->query('training_id'))) {
            return TimeTraining::query()->with('school.region')->find($request->integer('training_id'));
        }

        return null;
    }

    private function resolveTrainingForSchool(int|string|null $trainingId, int $schoolId): ?TimeTraining
    {
        if (blank($trainingId)) {
            return null;
        }

        $training = TimeTraining::query()->findOrFail($trainingId);

        if ((int) $training->school_id !== $schoolId) {
            throw ValidationException::withMessages([
                'training_id' => 'The selected training session does not belong to the selected school.',
            ]);
        }

        return $training;
    }
}
