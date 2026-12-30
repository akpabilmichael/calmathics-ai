<?php

namespace App\Http\Controllers\Admin\Time;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgramme;
use App\Models\School;
use App\Models\Time\TimeStudentAssessment;
use App\Models\Time\TimeStudentBatch;
use App\Services\Time\ParticipantCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentAssessmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = $this->filteredQuery($request)->with(['school', 'programme', 'batch']);

        return view('admin.time.students.index', [
            'assessments' => $query->latest('assessment_date')->latest('id')->paginate(25)->withQueryString(),
            'schools' => School::query()->active()->orderBy('name')->get(),
            'programmes' => AcademicProgramme::query()->active()->ordered()->get(),
            'levels' => config('time.student.levels'),
            'total' => $this->filteredQuery($request)->count(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.time.students.create', [
            'schools' => School::query()->active()->orderBy('name')->get(),
            'programmes' => AcademicProgramme::query()->active()->ordered()->get(),
            'batches' => TimeStudentBatch::query()->with(['school', 'programme'])->latest('assessment_date')->limit(30)->get(),
            'levels' => config('time.student.levels'),
            'sexes' => config('time.student.sex'),
            'startedLevels' => config('time.student.started_levels'),
            'fates' => config('time.student.calculator_fates'),
            'models' => config('time.calculator_models'),
            'sections' => config('time.student.wassce_sections'),
            'scale' => config('time.student.confidence_scale'),
            'competencies' => config('time.student.competencies'),
            'selectedBatchId' => $request->integer('batch'),
        ]);
    }

    public function store(Request $request, ParticipantCodeService $codes): RedirectResponse
    {
        $data = $this->validated($request);

        $assessment = TimeStudentAssessment::create(array_merge($data, [
            'response_code' => $codes->student((int) $data['school_id']),
            'source' => 'paper_entry',
            'entered_by' => $request->user()->id,
        ]));

        if ($request->input('action') === 'add_another') {
            return redirect()
                ->route('admin.time.students.create', array_filter([
                    'batch' => $assessment->batch_id,
                ]))
                ->with('status', 'Student response '.$assessment->response_code.' saved. Add the next response.');
        }

        return redirect()
            ->route('admin.time.students.show', $assessment)
            ->with('status', 'Student response saved as '.$assessment->response_code.'.');
    }

    public function show(TimeStudentAssessment $student): View
    {
        $student->load(['school.region', 'programme', 'batch', 'enteredBy']);

        return view('admin.time.students.show', [
            'assessment' => $student,
            'studentConfig' => config('time.student'),
            'models' => config('time.calculator_models'),
        ]);
    }

    public function edit(TimeStudentAssessment $student): View
    {
        return view('admin.time.students.edit', [
            'assessment' => $student,
            'schools' => School::query()->active()->orderBy('name')->get(),
            'programmes' => AcademicProgramme::query()->active()->ordered()->get(),
            'batches' => TimeStudentBatch::query()->with(['school', 'programme'])->latest('assessment_date')->limit(30)->get(),
            'levels' => config('time.student.levels'),
            'sexes' => config('time.student.sex'),
            'startedLevels' => config('time.student.started_levels'),
            'fates' => config('time.student.calculator_fates'),
            'models' => config('time.calculator_models'),
            'sections' => config('time.student.wassce_sections'),
            'scale' => config('time.student.confidence_scale'),
            'competencies' => config('time.student.competencies'),
        ]);
    }

    public function update(Request $request, TimeStudentAssessment $student): RedirectResponse
    {
        $student->update($this->validated($request));

        return redirect()
            ->route('admin.time.students.show', $student)
            ->with('status', 'Student response updated.');
    }

    public function import(Request $request): View
    {
        return view('admin.time.students.import', [
            'schools' => School::query()->active()->orderBy('name')->get(),
            'programmes' => AcademicProgramme::query()->active()->ordered()->get(),
            'batches' => TimeStudentBatch::query()->with(['school', 'programme'])->latest('assessment_date')->limit(30)->get(),
            'levels' => config('time.student.levels'),
        ]);
    }

    public function importPreview(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'academic_programme_id' => ['nullable', 'exists:academic_programmes,id'],
            'level' => ['required', Rule::in(array_keys(config('time.student.levels')))],
            'assessment_date' => ['required', 'date'],
            'batch_id' => ['nullable', 'exists:time_student_batches,id'],
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:4096'],
        ]);

        if (filled($data['batch_id'] ?? null) && ! $this->batchMatches(
            (int) $data['batch_id'],
            (int) $data['school_id'],
            $data['academic_programme_id'] ?? null,
            (string) $data['level']
        )) {
            return back()
                ->withErrors(['batch_id' => 'The selected batch does not match the school, programme and level.'])
                ->withInput();
        }

        unset($data['file']);

        $parsed = $this->parseCsv($request, $data);

        if ($parsed['fatal'] !== null) {
            return back()->withErrors(['file' => $parsed['fatal']])->withInput();
        }

        session()->put('time_student_import', $parsed);

        return view('admin.time.students.import-preview', [
            'import' => $parsed,
            'levels' => config('time.student.levels'),
        ]);
    }

    public function importStore(Request $request, ParticipantCodeService $codes): RedirectResponse
    {
        $import = session()->get('time_student_import');

        if (! is_array($import) || empty($import['rows'])) {
            return redirect()
                ->route('admin.time.students.import')
                ->withErrors(['file' => 'The import preview expired. Upload the CSV file again.']);
        }

        $validRows = collect($import['rows'])->where('errors', [])->values();

        if ($validRows->isEmpty()) {
            return redirect()
                ->route('admin.time.students.import')
                ->withErrors(['file' => 'There are no valid rows to import. Correct the errors and upload again.']);
        }

        $meta = $import['meta'];

        $result = DB::transaction(function () use ($meta, $validRows, $codes, $request) {
            $batch = filled($meta['batch_id'] ?? null)
                ? TimeStudentBatch::query()->find($meta['batch_id'])
                : null;

            if (! $batch) {
                $batch = TimeStudentBatch::create([
                    'school_id' => $meta['school_id'],
                    'academic_programme_id' => $meta['academic_programme_id'],
                    'level' => $meta['level'],
                    'assessment_date' => $meta['assessment_date'],
                    'expected_count' => $validRows->count(),
                    'entered_by' => $request->user()->id,
                    'notes' => 'Created from CSV import.',
                ]);
            }

            $created = 0;
            $skipped = 0;

            foreach ($validRows as $row) {
                $exists = TimeStudentAssessment::query()
                    ->where('batch_id', $batch->id)
                    ->where('row_hash', $row['row_hash'])
                    ->exists();

                if ($exists) {
                    $skipped++;

                    continue;
                }

                TimeStudentAssessment::create(array_merge($row['data'], [
                    'batch_id' => $batch->id,
                    'school_id' => $meta['school_id'],
                    'academic_programme_id' => $meta['academic_programme_id'],
                    'level' => $meta['level'],
                    'assessment_date' => $meta['assessment_date'],
                    'response_code' => $codes->student((int) $meta['school_id']),
                    'source' => 'csv',
                    'row_hash' => $row['row_hash'],
                    'entered_by' => $request->user()->id,
                ]));

                $created++;
            }

            return [$batch, $created, $skipped];
        });

        session()->forget('time_student_import');

        return redirect()
            ->route('admin.time.students.index', ['school' => $meta['school_id']])
            ->with('status', "Import complete: {$result[1]} response(s) added, {$result[2]} duplicate(s) skipped.");
    }

    public function template(): StreamedResponse
    {
        $competencies = array_map(
            fn ($competency) => $competency['key'],
            config('time.student.competencies')
        );

        $headers = array_merge([
            'sex',
            'started_level',
            'still_using_shs1_calculator',
            'calculator_fate',
            'current_calculator_model',
            'wassce_calculator_model',
            'wassce_section',
        ], $competencies);

        return response()->streamDownload(function () use ($headers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            $example = array_fill(0, count($headers), '');
            $example[0] = 'female';
            $example[1] = 'shs1';
            $example[2] = 'yes';
            $example[4] = 'fx-991es-plus';
            $example[5] = 'fx-991es-plus';
            $example[6] = 'both';
            for ($i = 7; $i < count($headers); $i++) {
                $example[$i] = 3;
            }
            fputcsv($out, $example);
            fclose($out);
        }, 'calmathics-time-student-import-template.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function batches(Request $request): View
    {
        $query = TimeStudentBatch::query()
            ->with(['school', 'programme'])
            ->withCount('assessments');

        if ($request->filled('school')) {
            $query->where('school_id', $request->integer('school'));
        }

        return view('admin.time.students.batches', [
            'batches' => $query->latest('assessment_date')->paginate(25)->withQueryString(),
            'schools' => School::query()->active()->orderBy('name')->get(),
            'programmes' => AcademicProgramme::query()->active()->ordered()->get(),
            'levels' => config('time.student.levels'),
        ]);
    }

    public function storeBatch(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'school_id' => ['required', 'exists:schools,id'],
            'academic_programme_id' => ['nullable', 'exists:academic_programmes,id'],
            'level' => ['required', Rule::in(array_keys(config('time.student.levels')))],
            'assessment_date' => ['required', 'date'],
            'expected_count' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        TimeStudentBatch::create(array_merge($data, [
            'entered_by' => $request->user()->id,
        ]));

        return back()->with('status', 'Student sample batch created.');
    }

    private function validated(Request $request): array
    {
        $student = config('time.student');
        $rules = [
            'batch_id' => ['nullable', 'exists:time_student_batches,id'],
            'school_id' => ['required', 'exists:schools,id'],
            'academic_programme_id' => ['nullable', 'exists:academic_programmes,id'],
            'level' => ['required', Rule::in(array_keys($student['levels']))],
            'sex' => ['required', Rule::in(array_keys($student['sex']))],
            'started_level' => ['nullable', Rule::in(array_keys($student['started_levels']))],
            'still_using_shs1_calculator' => ['nullable', 'boolean'],
            'calculator_fate' => ['nullable', Rule::in(array_keys($student['calculator_fates']))],
            'current_calculator_model' => ['nullable', Rule::in(array_keys(config('time.calculator_models')))],
            'wassce_calculator_model' => ['nullable', Rule::in(array_keys(config('time.calculator_models')))],
            'wassce_section' => ['nullable', Rule::in(array_keys($student['wassce_sections']))],
            'assessment_date' => ['required', 'date'],
        ];

        foreach ($student['competencies'] as $competency) {
            $rules[$competency['key']] = ['nullable', 'integer', 'between:1,5'];
        }

        $data = $request->validate($rules);

        $batchId = $request->filled('batch_id')
            ? $request->integer('batch_id')
            : null;

        if ($batchId && ! $this->batchMatches(
            $batchId,
            (int) $data['school_id'],
            $data['academic_programme_id'] ?? null,
            (string) $data['level']
        )) {
            throw ValidationException::withMessages([
                'batch_id' => 'The selected batch does not match the school, programme and level.',
            ]);
        }

        $data['batch_id'] = $batchId;

        return $data;
    }

    private function batchMatches(
        int $batchId,
        int $schoolId,
        ?int $programmeId,
        string $level
    ): bool {
        $batch = TimeStudentBatch::query()->find($batchId);

        if (! $batch) {
            return true;
        }

        return (int) $batch->school_id === $schoolId
            && (string) $batch->level === $level
            && (string) ($batch->academic_programme_id ?? '') === (string) ($programmeId ?? '');
    }

    private function filteredQuery(Request $request)
    {
        $query = TimeStudentAssessment::query();

        if ($request->filled('school')) {
            $query->where('school_id', $request->integer('school'));
        }

        if ($request->filled('programme')) {
            $query->where('academic_programme_id', $request->integer('programme'));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->string('level')->toString());
        }

        if ($request->filled('from')) {
            $query->whereDate('assessment_date', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('assessment_date', '<=', $request->date('to'));
        }

        return $query;
    }

    /**
     * @return array{meta: array<string, mixed>, rows: array<int, array<string, mixed>>, fatal: ?string}
     */
    private function parseCsv(Request $request, array $meta): array
    {
        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');

        if ($handle === false) {
            return ['meta' => $meta, 'rows' => [], 'fatal' => 'The uploaded file could not be read.'];
        }

        $headers = fgetcsv($handle);

        if ($headers === false) {
            fclose($handle);

            return ['meta' => $meta, 'rows' => [], 'fatal' => 'The CSV file is empty.'];
        }

        $headers = array_map(function ($header) {
            $header = str_replace("\xEF\xBB\xBF", '', (string) $header);

            return strtolower(trim($header));
        }, $headers);

        if (! in_array('sex', $headers, true)) {
            fclose($handle);

            return ['meta' => $meta, 'rows' => [], 'fatal' => 'The CSV must include a "sex" column. Download the template to see the expected format.'];
        }

        $student = config('time.student');
        $models = array_keys(config('time.calculator_models'));
        $competencies = array_map(fn ($competency) => $competency['key'], $student['competencies']);
        $rows = [];
        $line = 1;

        while (($values = fgetcsv($handle)) !== false) {
            $line++;

            if ($values === [null] || count(array_filter($values, fn ($value) => $value !== null && trim((string) $value) !== '')) === 0) {
                continue;
            }

            $values = array_pad($values, count($headers), null);
            $raw = array_combine($headers, array_slice($values, 0, count($headers)));
            $errors = [];

            $sex = strtolower(trim((string) ($raw['sex'] ?? '')));
            if (! array_key_exists($sex, $student['sex'])) {
                $errors[] = 'Sex must be male or female.';
            }

            $startedLevel = strtolower(trim((string) ($raw['started_level'] ?? '')));
            if ($startedLevel !== '' && ! array_key_exists($startedLevel, $student['started_levels'])) {
                $errors[] = 'Started level must be shs1, shs2 or shs3.';
            }

            $stillUsing = $this->normalizeBoolean($raw['still_using_shs1_calculator'] ?? null);
            if (filled($raw['still_using_shs1_calculator'] ?? null) && $stillUsing === null) {
                $errors[] = 'Still using SHS 1 calculator must be yes or no.';
            }

            $fate = strtolower(trim((string) ($raw['calculator_fate'] ?? '')));
            if ($fate !== '' && ! array_key_exists($fate, $student['calculator_fates'])) {
                $errors[] = 'Calculator fate value is not recognised.';
            }

            $currentModel = strtolower(trim((string) ($raw['current_calculator_model'] ?? '')));
            if ($currentModel !== '' && ! in_array($currentModel, $models, true)) {
                $errors[] = 'Current calculator model value is not recognised.';
            }

            $wassceModel = strtolower(trim((string) ($raw['wassce_calculator_model'] ?? '')));
            if ($wassceModel !== '' && ! in_array($wassceModel, $models, true)) {
                $errors[] = 'WASSCE calculator model value is not recognised.';
            }

            $section = strtolower(trim((string) ($raw['wassce_section'] ?? '')));
            if ($section !== '' && ! array_key_exists($section, $student['wassce_sections'])) {
                $errors[] = 'WASSCE section value is not recognised.';
            }

            $competencyValues = [];
            $answered = 0;

            foreach ($competencies as $key) {
                $value = $this->normalizeLikert($raw[$key] ?? null);

                if ($value === null && filled($raw[$key] ?? null)) {
                    $errors[] = $key.' must be between 1 and 5.';
                }

                if ($value !== null) {
                    $answered++;
                }

                $competencyValues[$key] = $value;
            }

            if ($answered === 0) {
                $errors[] = 'At least one competency rating is required.';
            }

            $data = array_merge($competencyValues, [
                'sex' => $sex,
                'started_level' => $startedLevel ?: null,
                'still_using_shs1_calculator' => $stillUsing,
                'calculator_fate' => $fate ?: null,
                'current_calculator_model' => $currentModel ?: null,
                'wassce_calculator_model' => $wassceModel ?: null,
                'wassce_section' => $section ?: null,
            ]);

            $hash = hash('sha256', json_encode([
                $meta['school_id'],
                $meta['academic_programme_id'],
                $meta['level'],
                $meta['assessment_date'],
                $data,
            ]));

            $rows[] = [
                'line' => $line,
                'data' => $data,
                'row_hash' => $hash,
                'errors' => $errors,
            ];
        }

        fclose($handle);

        return [
            'meta' => $meta,
            'rows' => $rows,
            'valid_count' => collect($rows)->where('errors', [])->count(),
            'error_count' => collect($rows)->filter(fn ($row) => $row['errors'] !== [])->count(),
            'fatal' => null,
        ];
    }

    private function normalizeBoolean(mixed $value): ?bool
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $value = strtolower(trim((string) $value));

        if (in_array($value, ['1', 'yes', 'true', 'y'], true)) {
            return true;
        }

        if (in_array($value, ['0', 'no', 'false', 'n'], true)) {
            return false;
        }

        return null;
    }

    private function normalizeLikert(mixed $value): ?int
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        if (! is_numeric($value)) {
            return null;
        }

        $value = (int) $value;

        return $value >= 1 && $value <= 5 ? $value : null;
    }
}
