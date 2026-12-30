<?php

namespace App\Services\Time;

use App\Models\School;
use App\Models\Time\TimePracticalObservation;
use App\Models\Time\TimeReport;
use App\Models\Time\TimeSchoolProfile;
use App\Models\Time\TimeStudentAssessment;
use App\Models\Time\TimeStudentBatch;
use App\Models\Time\TimeTeacherAssessment;
use App\Models\Time\TimeTeacherParticipant;
use App\Models\Time\TimeTraining;
use Illuminate\Support\Collection;

class TimeReportBuilder
{
    public function __construct(private readonly TimeStatisticsService $stats) {}

    /**
     * Build a frozen, auditable data snapshot for a report.
     *
     * @return array<string, mixed>
     */
    public function build(TimeReport $report): array
    {
        $report->loadMissing('school.region');

        $schoolId = $report->type === 'school' ? $report->school_id : null;
        $schoolProfile = $schoolId
            ? TimeSchoolProfile::query()->where('school_id', $schoolId)->first()
            : null;
        $start = $report->period_start?->copy()->startOfDay();
        $end = $report->period_end?->copy()->endOfDay();

        $teacherAssessments = TimeTeacherAssessment::query()
            ->with(['participant.school', 'school'])
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->when($start, fn ($query) => $query->where('submitted_at', '>=', $start))
            ->when($end, fn ($query) => $query->where('submitted_at', '<=', $end))
            ->get();

        $preAssessments = $teacherAssessments->where('phase', 'pre')->values();
        $postAssessments = $teacherAssessments->where('phase', 'post')->values();

        $pairs = collect();

        foreach ($teacherAssessments->groupBy('participant_id') as $assessments) {
            $pre = $assessments->firstWhere('phase', 'pre');
            $post = $assessments->firstWhere('phase', 'post');

            if ($pre && $post) {
                $pairs->push(['pre' => $pre, 'post' => $post]);
            }
        }

        $participantIds = $teacherAssessments->pluck('participant_id')->unique()->values();

        $participants = TimeTeacherParticipant::query()
            ->with('school')
            ->whereIn('id', $participantIds)
            ->get();

        $students = TimeStudentAssessment::query()
            ->with(['school', 'programme', 'batch'])
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->when($start, fn ($query) => $query->whereDate('assessment_date', '>=', $start->toDateString()))
            ->when($end, fn ($query) => $query->whereDate('assessment_date', '<=', $end->toDateString()))
            ->get();

        $trainings = TimeTraining::query()
            ->with('school')
            ->withCount(['participants as fully_participated_count' => function ($query) {
                $query->whereNotNull('pre_completed_at')
                    ->whereNotNull('post_completed_at');
            }])
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->when($start && $end, function ($query) use ($start, $end) {
                $query->where(function ($query) use ($start, $end) {
                    $query->whereBetween('starts_at', [$start, $end])
                        ->orWhere(function ($query) use ($start, $end) {
                            $query->whereNull('starts_at')
                                ->whereBetween('created_at', [$start, $end]);
                        });
                });
            })
            ->get();

        $batches = TimeStudentBatch::query()
            ->with(['school', 'programme'])
            ->withCount('assessments')
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->when($start, fn ($query) => $query->whereDate('assessment_date', '>=', $start->toDateString()))
            ->when($end, fn ($query) => $query->whereDate('assessment_date', '<=', $end->toDateString()))
            ->get();

        $observations = TimePracticalObservation::query()
            ->when($schoolId, fn ($query) => $query->where('school_id', $schoolId))
            ->when($start, fn ($query) => $query->whereDate('observed_on', '>=', $start->toDateString()))
            ->when($end, fn ($query) => $query->whereDate('observed_on', '<=', $end->toDateString()))
            ->get();

        $schoolIds = $participants->pluck('school_id')
            ->merge($students->pluck('school_id'))
            ->merge($trainings->pluck('school_id'))
            ->filter()
            ->unique()
            ->values();

        return [
            'meta' => [
                'type' => $report->type,
                'report_style' => $report->report_style ?? 'technical',
                'report_basis' => $report->basisLabel(),
                'title' => $report->title,
                'school' => $report->school ? [
                    'name' => $report->school->name,
                    'district' => $report->school->district,
                    'region' => $report->school->region?->name,
                    'logo_path' => $schoolProfile?->logo_path,
                ] : null,
                'period_start' => $report->period_start?->toDateString(),
                'period_end' => $report->period_end?->toDateString(),
                'period_label' => $report->periodLabel(),
                'generated_at' => now()->toDateTimeString(),
                'instrument_version' => config('time.version'),
            ],
            'overview' => [
                'schools' => max(
                    $schoolIds->count(),
                    $report->type === 'school' && $report->school_id ? 1 : 0
                ),
                'trainings' => $trainings->count(),
                'trainings_completed' => $trainings->where('status', 'completed')->count(),
                'teachers' => $participants->count(),
                'pre' => $preAssessments->count(),
                'post' => $postAssessments->count(),
                'matched' => $participants->where('match_status', 'matched')->count(),
                'pre_only' => $participants->where('match_status', 'unmatched_pre')->count(),
                'post_only' => $participants->where('match_status', 'unmatched_post')->count(),
                'students' => $students->count(),
                'student_batches' => $batches->count(),
            ],
            'teacher' => [
                'demographics' => [
                    'sex' => $this->stats->distribution(
                        $participants->pluck('sex'),
                        config('time.teacher.sex')
                    ),
                    'experience' => $this->stats->distribution(
                        $participants->pluck('experience_band'),
                        config('time.teacher.experience_bands')
                    ),
                    'previous_training' => $this->stats->distribution(
                        $participants->map(fn (TimeTeacherParticipant $participant) => $participant->previous_training === null
                            ? null
                            : ($participant->previous_training ? 'yes' : 'no')),
                        ['yes' => 'Yes', 'no' => 'No']
                    ),
                ],
                'pre' => $this->stats->teacherProfile($preAssessments, 'pre'),
                'post' => $this->stats->teacherProfile($postAssessments, 'post'),
                'comparison' => $this->stats->comparison($pairs),
                'by_school' => $this->teacherBySchool($participants, $teacherAssessments),
            ],
            'student' => $this->stats->studentProfile($students),
            'monitoring' => [
                'trainings_total' => $trainings->count(),
                'trainings_completed' => $trainings->where('status', 'completed')->count(),
                'teachers_expected' => (int) $trainings->sum('teachers_expected'),
                'teachers_attended' => (int) $trainings->sum('fully_participated_count'),
                'students_target' => (int) $trainings->sum('students_target'),
                'students_assessed' => $students->count(),
                'attendance_rate' => $trainings->sum('teachers_expected') > 0
                    ? round(($trainings->sum('fully_participated_count') / $trainings->sum('teachers_expected')) * 100, 1)
                    : null,
                'sessions' => $trainings->map(fn (TimeTraining $training) => [
                    'title' => $training->title,
                    'school' => $training->school?->name,
                    'date' => $training->starts_at?->format('j M Y'),
                    'status' => $training->statusLabel(),
                    'teachers_expected' => $training->teachers_expected,
                    'teachers_attended' => $training->fully_participated_count,
                    'students_target' => $training->students_target,
                ])->values()->all(),
                'batches' => $batches->map(fn (TimeStudentBatch $batch) => [
                    'school' => $batch->school?->name,
                    'programme' => $batch->programme?->name,
                    'level' => config('time.student.levels')[$batch->level] ?? $batch->level,
                    'assessment_date' => $batch->assessment_date?->format('j M Y'),
                    'expected' => $batch->expected_count,
                    'entered' => $batch->assessments_count,
                ])->values()->all(),
            ],
            'observed' => [
                'n' => $observations->count(),
                'mean' => $observations->isEmpty() ? null : round((float) $observations->avg('rating'), 2),
            ],
            'data_notes' => [
                'matched_note' => 'Matched pre/post comparisons use participant codes and include only teachers with both questionnaires.',
                'missing_note' => 'Percentages use valid responses for each question. Missing responses are shown rather than imputed.',
            ],
        ];
    }

    /**
     * @param  Collection<int, TimeTeacherParticipant>  $participants
     * @param  Collection<int, TimeTeacherAssessment>  $assessments
     * @return array<int, array<string, mixed>>
     */
    private function teacherBySchool(Collection $participants, Collection $assessments): array
    {
        $schoolIds = $participants->pluck('school_id')->unique()->values();
        $rows = [];

        foreach ($schoolIds as $schoolId) {
            $schoolParticipants = $participants->where('school_id', $schoolId);
            $schoolAssessments = $assessments->where('school_id', $schoolId);

            $rows[] = [
                'school' => $schoolParticipants->first()?->school?->name
                    ?? School::query()->find($schoolId)?->name
                    ?? 'Unknown school',
                'teachers' => $schoolParticipants->count(),
                'pre' => $schoolAssessments->where('phase', 'pre')->count(),
                'post' => $schoolAssessments->where('phase', 'post')->count(),
                'matched' => $schoolParticipants->where('match_status', 'matched')->count(),
            ];
        }

        return $rows;
    }
}
