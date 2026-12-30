<?php

namespace App\Http\Controllers\Admin\Time;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Time\TimeTeacherParticipant;
use App\Models\Time\TimeTraining;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeacherAssessmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request)
            ->with(['school', 'training', 'preAssessment', 'postAssessment']);

        return view('admin.time.teachers.index', [
            'participants' => $query->latest()->paginate(25)->withQueryString(),
            'schools' => School::query()->active()->orderBy('name')->get(),
            'trainings' => TimeTraining::query()->with('school')->orderByDesc('starts_at')->get(),
        ]);
    }

    public function show(TimeTeacherParticipant $participant): View
    {
        $participant->load([
            'school.region',
            'training',
            'preAssessment',
            'postAssessment',
        ]);

        return view('admin.time.teachers.show', [
            'participant' => $participant,
            'teacher' => config('time.teacher'),
            'calculatorModels' => config('time.calculator_models'),
        ]);
    }

    public function edit(TimeTeacherParticipant $participant): View
    {
        $participant->load(['school.region', 'training', 'preAssessment', 'postAssessment']);

        return view('admin.time.teachers.edit', [
            'participant' => $participant,
            'teacher' => config('time.teacher'),
            'calculatorModels' => config('time.calculator_models'),
        ]);
    }

    public function update(Request $request, TimeTeacherParticipant $participant): RedirectResponse
    {
        $participant->load(['preAssessment', 'postAssessment']);

        $data = $request->validate($this->editRules($participant));

        DB::transaction(function () use ($data, $participant) {
            $participant->update([
                'sex' => $data['sex'],
                'experience_band' => $data['experience_band'],
                'previous_training' => (bool) $data['previous_training'],
                'previous_training_details' => $data['previous_training_details'] ?? null,
            ]);

            if ($participant->preAssessment) {
                $participant->preAssessment->update($this->preEditPayload($data));
            }

            if ($participant->postAssessment) {
                $participant->postAssessment->update($this->postEditPayload($data));
            }

            $participant->update([
                'match_status' => $participant->preAssessment && $participant->postAssessment
                    ? 'matched'
                    : ($participant->preAssessment ? 'unmatched_pre' : 'unmatched_post'),
            ]);
        });

        return redirect()
            ->route('admin.time.teachers.show', $participant)
            ->with('status', 'Participant response updated.');
    }

    public function export(Request $request): StreamedResponse
    {
        $participants = $this->filteredQuery($request)
            ->with(['school', 'training', 'preAssessment', 'postAssessment'])
            ->latest()
            ->get();

        $teacher = config('time.teacher');
        $competencies = $teacher['competencies'];

        return response()->streamDownload(function () use ($participants, $competencies) {
            $out = fopen('php://output', 'w');

            $headers = [
                'participant_code',
                'school',
                'region',
                'training',
                'sex',
                'experience_band',
                'previous_training',
                'match_status',
                'pre_submitted_at',
                'post_submitted_at',
            ];

            foreach ($competencies as $competency) {
                $headers[] = 'pre_'.$competency['key'];
            }

            foreach ($competencies as $competency) {
                $headers[] = 'post_'.$competency['key'];
            }

            $headers = array_merge($headers, [
                'pre_wassce_contribution_band',
                'post_wassce_contribution_band',
                'pre_wassce_section',
                'post_wassce_section',
                'pre_dependence_attitude',
                'post_dependence_attitude',
                'pre_cheating_attitude',
                'post_cheating_attitude',
            ]);

            fputcsv($out, $headers);

            foreach ($participants as $participant) {
                $pre = $participant->preAssessment;
                $post = $participant->postAssessment;

                $row = [
                    $participant->participant_code,
                    $participant->school?->name,
                    $participant->school?->region?->name,
                    $participant->training?->title,
                    $participant->sex,
                    $participant->experience_band,
                    $participant->previous_training === null ? '' : ($participant->previous_training ? 'yes' : 'no'),
                    $participant->match_status,
                    $pre?->submitted_at?->format('Y-m-d H:i'),
                    $post?->submitted_at?->format('Y-m-d H:i'),
                ];

                foreach ($competencies as $competency) {
                    $row[] = $pre?->{$competency['key']};
                }

                foreach ($competencies as $competency) {
                    $row[] = $post?->{$competency['key']};
                }

                $row = array_merge($row, [
                    $pre?->wassce_contribution_band,
                    $post?->wassce_contribution_band,
                    $pre?->wassce_section,
                    $post?->wassce_section,
                    $pre?->dependence_attitude,
                    $post?->dependence_attitude,
                    $pre?->cheating_attitude,
                    $post?->cheating_attitude,
                ]);

                fputcsv($out, $row);
            }

            fclose($out);
        }, 'calmathics-time-teacher-assessments-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function editRules(TimeTeacherParticipant $participant): array
    {
        $teacher = config('time.teacher');
        $rules = [
            'sex' => ['required', Rule::in(array_keys($teacher['sex']))],
            'experience_band' => ['required', Rule::in(array_keys($teacher['experience_bands']))],
            'previous_training' => ['required', 'boolean'],
            'previous_training_details' => ['nullable', 'string', 'max:1000', 'required_if:previous_training,1'],
        ];

        if ($participant->preAssessment) {
            $rules += [
                'pre_calculator_models' => ['required', 'array', 'min:1'],
                'pre_calculator_models.*' => [Rule::in(array_keys(config('time.calculator_models')))],
                'pre_student_access_band' => ['required', Rule::in(array_keys($teacher['access_bands']))],
                'pre_wassce_contribution_band' => ['required', Rule::in(array_keys($teacher['access_bands']))],
                'pre_wassce_section' => ['required', Rule::in(array_keys($teacher['wassce_sections']))],
                'pre_dependence_attitude' => ['required', 'integer', 'between:1,5'],
                'pre_cheating_attitude' => ['required', 'integer', 'between:1,5'],
                'pre_textbook_awareness' => ['required', Rule::in(array_keys($teacher['textbook_awareness']))],
            ];

            foreach ($teacher['competencies'] as $competency) {
                $rules['pre_'.$competency['key']] = ['required', 'integer', 'between:1,5'];
            }
        }

        if ($participant->postAssessment) {
            $rules += [
                'post_wassce_contribution_band' => ['required', Rule::in(array_keys($teacher['access_bands']))],
                'post_wassce_section' => ['required', Rule::in(array_keys($teacher['wassce_sections']))],
                'post_dependence_attitude' => ['required', 'integer', 'between:1,5'],
                'post_cheating_attitude' => ['required', 'integer', 'between:1,5'],
                'post_training_relevance' => ['required', 'integer', 'between:1,5'],
                'post_training_practical' => ['required', 'integer', 'between:1,5'],
                'post_training_useful_apps' => ['nullable', 'string', 'max:2000'],
                'post_training_support' => ['nullable', 'string', 'max:2000'],
            ];

            foreach ($teacher['competencies'] as $competency) {
                $rules['post_'.$competency['key']] = ['required', 'integer', 'between:1,5'];
            }
        }

        return $rules;
    }

    private function preEditPayload(array $data): array
    {
        $payload = [
            'calculator_models' => array_values($data['pre_calculator_models']),
            'student_access_band' => $data['pre_student_access_band'],
            'wassce_contribution_band' => $data['pre_wassce_contribution_band'],
            'wassce_section' => $data['pre_wassce_section'],
            'dependence_attitude' => $data['pre_dependence_attitude'],
            'cheating_attitude' => $data['pre_cheating_attitude'],
            'textbook_awareness' => $data['pre_textbook_awareness'],
        ];

        foreach (config('time.teacher.competencies') as $competency) {
            $payload[$competency['key']] = $data['pre_'.$competency['key']];
        }

        return $payload;
    }

    private function postEditPayload(array $data): array
    {
        $payload = [
            'wassce_contribution_band' => $data['post_wassce_contribution_band'],
            'wassce_section' => $data['post_wassce_section'],
            'dependence_attitude' => $data['post_dependence_attitude'],
            'cheating_attitude' => $data['post_cheating_attitude'],
            'training_relevance' => $data['post_training_relevance'],
            'training_practical' => $data['post_training_practical'],
            'training_useful_apps' => $data['post_training_useful_apps'] ?? null,
            'training_support' => $data['post_training_support'] ?? null,
        ];

        foreach (config('time.teacher.competencies') as $competency) {
            $payload[$competency['key']] = $data['post_'.$competency['key']];
        }

        return $payload;
    }

    private function filteredQuery(Request $request)
    {
        $query = TimeTeacherParticipant::query();

        if ($request->filled('school')) {
            $query->where('school_id', $request->integer('school'));
        }

        if ($request->filled('training')) {
            $query->where('training_id', $request->integer('training'));
        }

        if ($request->filled('status')) {
            match ($request->string('status')->toString()) {
                'matched' => $query->where('match_status', 'matched'),
                'pre_only' => $query->where('match_status', 'unmatched_pre'),
                'post_only' => $query->where('match_status', 'unmatched_post'),
                default => null,
            };
        }

        if ($request->filled('search')) {
            $term = strtoupper(trim($request->string('search')->toString()));
            $query->where('participant_code', 'like', "%{$term}%");
        }

        return $query;
    }
}
