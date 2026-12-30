<?php

namespace App\Http\Controllers\Admin\Time;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\Time\TimePartner;
use App\Models\Time\TimeReport;
use App\Services\Time\TimeBrandingService;
use App\Services\Time\TimeChartService;
use App\Services\Time\TimeDocxService;
use App\Services\Time\TimeInterpretationService;
use App\Services\Time\TimePdfService;
use App\Services\Time\TimeReportBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = TimeReport::query()->with('school');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('admin.time.reports.index', [
            'reports' => $query->latest()->paginate(20)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.time.reports.create', [
            'schools' => School::query()->active()->orderBy('name')->get(),
            'partners' => TimePartner::query()->active()->ordered()->get(),
            'report' => new TimeReport([
                'type' => 'school',
                'report_style' => 'technical',
                'include_teachers' => true,
                'include_students' => true,
            ]),
            'periodStart' => now()->startOfYear()->toDateString(),
            'periodEnd' => now()->toDateString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $school = filled($data['school_id'] ?? null) ? School::query()->find($data['school_id']) : null;
        [$includeTeachers, $includeStudents] = $this->reportBasis($data);

        $report = TimeReport::create([
            'type' => $data['type'],
            'report_style' => $data['report_style'] ?? 'technical',
            'school_id' => $data['type'] === 'school' ? $data['school_id'] : null,
            'title' => ($data['title'] ?? null) ?: $this->defaultTitle($data['type'], $school, $data['period_start'] ?? null, $data['period_end'] ?? null),
            'period_start' => $data['period_start'] ?? null,
            'period_end' => $data['period_end'] ?? null,
            'include_teachers' => $includeTeachers,
            'include_students' => $includeStudents,
            'partner_ids' => array_values($data['partner_ids'] ?? []),
            'status' => 'draft',
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.time.reports.show', $report)
            ->with('status', 'Report created. Generate the data snapshot next.');
    }

    public function show(TimeReport $report): View
    {
        $report->load(['school.region', 'creator', 'reviewer']);

        return view('admin.time.reports.show', [
            'report' => $report,
            'partners' => TimePartner::query()->active()->ordered()->get(),
            'aiSections' => $report->ai_sections ?? [],
        ]);
    }

    public function edit(TimeReport $report): View
    {
        if ($report->isFinalised()) {
            abort(403, 'Finalised reports cannot be edited.');
        }

        return view('admin.time.reports.edit', [
            'report' => $report,
            'schools' => School::query()->active()->orderBy('name')->get(),
            'partners' => TimePartner::query()->active()->ordered()->get(),
        ]);
    }

    public function update(Request $request, TimeReport $report): RedirectResponse
    {
        if ($report->isFinalised()) {
            abort(403, 'Finalised reports cannot be edited.');
        }

        $data = $this->validated($request);
        $school = filled($data['school_id'] ?? null) ? School::query()->find($data['school_id']) : null;
        [$includeTeachers, $includeStudents] = $this->reportBasis($data);

        $report->update([
            'type' => $data['type'],
            'report_style' => $data['report_style'] ?? 'technical',
            'school_id' => $data['type'] === 'school' ? $data['school_id'] : null,
            'title' => ($data['title'] ?? null) ?: $this->defaultTitle($data['type'], $school, $data['period_start'] ?? null, $data['period_end'] ?? null),
            'period_start' => $data['period_start'] ?? null,
            'period_end' => $data['period_end'] ?? null,
            'include_teachers' => $includeTeachers,
            'include_students' => $includeStudents,
            'partner_ids' => array_values($data['partner_ids'] ?? []),
            'status' => 'draft',
            'data_snapshot' => null,
            'ai_sections' => null,
            'ai_status' => 'not_generated',
            'ai_model' => null,
            'ai_generated_at' => null,
            'ai_reviewed_by' => null,
            'pdf_path' => null,
            'docx_path' => null,
        ]);

        return redirect()
            ->route('admin.time.reports.show', $report)
            ->with('status', 'Report settings updated. Generate a fresh data snapshot.');
    }

    public function snapshot(
        TimeReport $report,
        TimeReportBuilder $builder
    ): RedirectResponse {
        if ($report->isFinalised()) {
            abort(403, 'Finalised reports cannot be regenerated.');
        }

        $snapshot = $builder->build($report);

        $report->update([
            'data_snapshot' => $snapshot,
            'status' => 'data_ready',
            'ai_sections' => null,
            'ai_status' => 'not_generated',
            'ai_model' => null,
            'ai_generated_at' => null,
            'ai_reviewed_by' => null,
            'pdf_path' => null,
            'docx_path' => null,
        ]);

        return back()->with('status', 'Data snapshot generated. You can now review the figures and generate interpretations.');
    }

    public function ai(
        TimeReport $report,
        TimeInterpretationService $interpretations
    ): RedirectResponse {
        if ($report->isFinalised()) {
            abort(403, 'Finalised reports cannot be regenerated.');
        }

        if (empty($report->data_snapshot)) {
            return back()->withErrors(['ai' => 'Generate the data snapshot before generating interpretations.']);
        }

        try {
            $sections = $interpretations->generate($report);
            $status = 'generated';
            $message = 'AI-assisted interpretation generated. Review and edit it before finalising.';
        } catch (\Throwable $exception) {
            report($exception);
            $sections = $interpretations->fallback($report->data_snapshot);
            $status = 'fallback';
            $message = 'The AI service was unavailable, so a deterministic interpretation was prepared from the verified statistics. You can edit it before finalising.';
        }

        $report->update([
            'ai_sections' => $sections,
            'ai_status' => $status,
            'ai_model' => $status === 'generated' ? config('services.anthropic.model') : null,
            'ai_generated_at' => now(),
        ]);

        return back()->with('status', $message);
    }

    public function saveAi(Request $request, TimeReport $report): RedirectResponse
    {
        if ($report->isFinalised()) {
            abort(403, 'Finalised reports cannot be edited.');
        }

        $data = $request->validate([
            'sections' => ['required', 'array'],
            'sections.*.key_findings' => ['nullable', 'string', 'max:5000'],
            'sections.*.interpretation' => ['nullable', 'string', 'max:8000'],
            'sections.*.implications' => ['nullable', 'string', 'max:5000'],
            'sections.*.recommendations' => ['nullable', 'string', 'max:5000'],
        ]);

        $sections = [];

        foreach ($data['sections'] as $name => $section) {
            if (! in_array($name, ['executive_summary', 'teacher_findings', 'student_findings', 'comparison', 'implementation', 'conclusion'], true)) {
                continue;
            }

            $sections[$name] = [
                'key_findings' => $this->lines($section['key_findings'] ?? ''),
                'interpretation' => trim((string) ($section['interpretation'] ?? '')),
                'implications' => $this->lines($section['implications'] ?? ''),
                'recommendations' => $this->lines($section['recommendations'] ?? ''),
            ];
        }

        $report->update([
            'ai_sections' => $sections,
            'ai_status' => 'edited',
            'ai_reviewed_by' => $request->user()->id,
            'ai_generated_at' => $report->ai_generated_at ?? now(),
        ]);

        return back()->with('status', 'Interpretation saved and marked as reviewed.');
    }

    public function preview(TimeReport $report, TimeChartService $charts, TimeBrandingService $branding): View|RedirectResponse
    {
        if (empty($report->data_snapshot)) {
            return redirect()
                ->route('admin.time.reports.show', $report)
                ->withErrors(['preview' => 'Generate the data snapshot before previewing the report.']);
        }

        $report->load(['school.region']);

        return view('time.reports.document', [
            'report' => $report,
            'snapshot' => $report->data_snapshot,
            'chartPaths' => $this->chartPaths($report, $charts),
            'branding' => $branding,
            'forPdf' => false,
        ]);
    }

    public function finalise(Request $request, TimeReport $report): RedirectResponse
    {
        if (empty($report->data_snapshot)) {
            return back()->withErrors(['finalise' => 'Generate the data snapshot before finalising.']);
        }

        if (empty($report->ai_sections)) {
            return back()->withErrors(['finalise' => 'Generate or add the interpretation before finalising the report.']);
        }

        $report->update([
            'status' => 'finalised',
            'finalised_at' => now(),
            'ai_reviewed_by' => $report->ai_reviewed_by ?? $request->user()->id,
        ]);

        return back()->with('status', 'Report finalised. It is now locked for editing.');
    }

    public function pdf(
        TimeReport $report,
        TimeChartService $charts,
        TimePdfService $pdf
    ) {
        if (empty($report->data_snapshot)) {
            return back()->withErrors(['pdf' => 'Generate the data snapshot before downloading the report.']);
        }

        $path = $pdf->render($report, $report->data_snapshot, $this->chartPaths($report, $charts));

        return response()->download(
            Storage::disk('local')->path($path),
            $this->filename($report, 'pdf')
        );
    }

    public function destroy(TimeReport $report): RedirectResponse
    {
        foreach (['pdf_path', 'docx_path'] as $field) {
            if (filled($report->{$field})) {
                Storage::disk('local')->delete($report->{$field});
            }
        }

        $report->delete();

        return redirect()
            ->route('admin.time.reports.index')
            ->with('status', 'Report deleted.');
    }

    public function docx(
        TimeReport $report,
        TimeChartService $charts,
        TimeDocxService $docx
    ) {
        if (empty($report->data_snapshot)) {
            return back()->withErrors(['docx' => 'Generate the data snapshot before downloading the report.']);
        }

        $path = $docx->render($report, $report->data_snapshot, $this->chartPaths($report, $charts));

        return response()->download(
            Storage::disk('local')->path($path),
            $this->filename($report, 'docx')
        );
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(['school', 'programme'])],
            'report_basis' => ['nullable', Rule::in(['both', 'teachers', 'students'])],
            'report_style' => ['nullable', Rule::in(array_keys(config('time.report_styles')))],
            'school_id' => ['nullable', 'required_if:type,school', 'exists:schools,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'period_start' => ['nullable', 'date'],
            'period_end' => ['nullable', 'date', 'after_or_equal:period_start'],
            'include_teachers' => ['nullable', 'boolean'],
            'include_students' => ['nullable', 'boolean'],
            'partner_ids' => ['nullable', 'array'],
            'partner_ids.*' => ['exists:time_partners,id'],
        ]);
    }

    /**
     * @return array{0: bool, 1: bool}
     */
    private function reportBasis(array $data): array
    {
        $basis = $data['report_basis'] ?? null;

        if ($basis === null) {
            return [
                (bool) ($data['include_teachers'] ?? false),
                (bool) ($data['include_students'] ?? false),
            ];
        }

        return [
            in_array($basis, ['both', 'teachers'], true),
            in_array($basis, ['both', 'students'], true),
        ];
    }

    private function defaultTitle(string $type, ?School $school, ?string $start, ?string $end): string
    {
        if ($type === 'school' && $school) {
            return 'TiME School Assessment Report — '.$school->name;
        }

        return 'TiME Programme Assessment Report';
    }

    /**
     * @return array<string, string|null>
     */
    private function chartPaths(TimeReport $report, TimeChartService $charts): array
    {
        $snapshot = $report->data_snapshot ?? [];
        $teacher = config('time.teacher');
        $student = config('time.student');
        $paths = [];

        $pre = $snapshot['teacher']['pre']['competencies'] ?? [];
        $paths['teacher_pre'] = $charts->horizontalBarChart(
            'teacher_pre_'.$report->id,
            'Pre-training familiarity with the eleven competency areas (mean out of 5)',
            $this->competencyChartItems($pre, $teacher['short_labels'] ?? []),
            5,
            ''
        );

        $post = $snapshot['teacher']['post']['competencies'] ?? [];
        $paths['teacher_post'] = $charts->horizontalBarChart(
            'teacher_post_'.$report->id,
            'Post-training familiarity with the eleven competency areas (mean out of 5)',
            $this->competencyChartItems($post, $teacher['short_labels'] ?? []),
            5,
            ''
        );

        $comparison = $snapshot['teacher']['comparison']['competencies'] ?? [];
        $comparisonItems = [];

        foreach ($comparison as $number => $competency) {
            $comparisonItems[] = [
                'label' => $number.'. '.($teacher['short_labels'][$number] ?? $competency['label']),
                'before' => $competency['pre_mean'],
                'after' => $competency['post_mean'],
            ];
        }

        $paths['comparison'] = $charts->groupedBarChart(
            'teacher_comparison_'.$report->id,
            'Matched pre-training and post-training familiarity (mean out of 5)',
            $comparisonItems,
            5
        );

        $studentCompetencies = $snapshot['student']['competencies'] ?? [];
        $paths['student'] = $charts->horizontalBarChart(
            'student_confidence_'.$report->id,
            'Reported confidence across the twenty-five competency areas (mean out of 5)',
            $this->competencyChartItems($studentCompetencies, $student['short_labels'] ?? []),
            5,
            ''
        );

        return $paths;
    }

    /**
     * @param  array<int, array<string, mixed>>  $competencies
     * @param  array<int, string>  $shortLabels
     * @return array<int, array{label: string, value: float|int|null}>
     */
    private function competencyChartItems(array $competencies, array $shortLabels): array
    {
        $items = [];

        foreach ($competencies as $number => $competency) {
            $items[] = [
                'label' => $number.'. '.($shortLabels[$number] ?? $competency['label']),
                'value' => $competency['mean'] ?? null,
            ];
        }

        return $items;
    }

    private function filename(TimeReport $report, string $extension): string
    {
        $base = $report->type === 'school' && $report->school
            ? 'calmathics-time-school-report-'.$report->school->slug
            : 'calmathics-time-programme-report';

        return $base.'-'.now()->format('Y-m-d').'.'.$extension;
    }

    /**
     * @return array<int, string>
     */
    private function lines(string $value): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $value) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }
}
