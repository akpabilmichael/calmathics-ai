<?php

namespace App\Services\Time;

use App\Models\Time\TimeReport;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class TimeDocxService
{
    public function __construct(private readonly TimeBrandingService $branding) {}

    /**
     * @param  array<string, mixed>  $snapshot
     * @param  array<string, string|null>  $chartPaths
     */
    public function render(TimeReport $report, array $snapshot, array $chartPaths): string
    {
        $report->loadMissing(['school.region']);

        // Interpretation sections live on the report, not inside the frozen
        // statistical snapshot. Make them available to the section builders.
        $snapshot['ai_sections'] = $report->ai_sections ?? [];

        $phpWord = new PhpWord;
        $phpWord->setDefaultFontName('DejaVu Sans');
        $phpWord->setDefaultFontSize(9.5);
        $phpWord->setDefaultParagraphStyle([
            'spaceAfter' => 120,
            'lineHeight' => 1.25,
        ]);

        $section = $phpWord->addSection([
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1000,
            'marginRight' => 1000,
        ]);

        $this->cover($section, $report, $snapshot);
        $section->addPageBreak();

        $this->heading($section, 'Project rationale');

        foreach (config('time.rationale', []) as $paragraph) {
            $this->paragraph($section, (string) $paragraph);
        }

        $overview = $snapshot['overview'] ?? [];
        $this->heading($section, 'Executive summary');

        if (! $report->isTechnical()) {
            $this->paragraph($section, 'This is a non-technical report. It explains the meaning of the findings in plain language and focuses on what the results mean for teachers, students and WASSCE preparation.');
        }

        $this->overviewTable($section, $overview);
        $this->aiBlock($section, $snapshot['ai_sections']['executive_summary'] ?? []);

        $this->heading($section, 'Programme and assessment information');
        $this->informationTable($section, $report, $snapshot);

        if ($report->include_teachers && ($overview['teachers'] ?? 0) > 0) {
            $this->teacherSection($section, $snapshot, $chartPaths);
        } elseif ($report->include_teachers) {
            $this->paragraph($section, 'No teacher responses were recorded for this school or period, so the teacher findings section has been omitted.');
        }

        if ($report->include_students && ($overview['students'] ?? 0) > 0) {
            $this->studentSection($section, $snapshot, $chartPaths);
        } elseif ($report->include_students) {
            $this->paragraph($section, 'Student assessment was not carried out for this school or period, so the student findings section has been omitted.');
        }

        $this->monitoringSection($section, $snapshot);

        $this->heading($section, 'Conclusion');
        $this->aiBlock($section, $snapshot['ai_sections']['conclusion'] ?? []);

        if (($overview['teachers'] ?? 0) > 0 || ($overview['students'] ?? 0) > 0) {
            $this->heading($section, 'Recommended support', 2);
            $this->paragraph($section, (string) config('time.toolkit.recommendation'));
        }

        $this->heading($section, 'Notes on the data');
        $notes = $snapshot['data_notes'] ?? [];
        $this->paragraph($section, $notes['matched_note'] ?? 'Matched responses are identified by participant code.');
        $this->paragraph($section, $notes['missing_note'] ?? 'Missing responses are reported rather than imputed.');
        $this->paragraph($section, 'Self-reported familiarity, confidence and attitudes are reported separately from demonstrated practical competency.');

        $footer = $section->addFooter();
        $footer->addPreserveText(
            'CalMathics TiME  |  Page {PAGE} of {NUMPAGES}',
            ['size' => 8, 'color' => '5D6B8A'],
            ['alignment' => 'center']
        );

        $relative = 'time/reports/'.$report->id.'/report.docx';
        Storage::disk('local')->makeDirectory(dirname($relative));
        $absolute = Storage::disk('local')->path($relative);

        IOFactory::createWriter($phpWord, 'Word2007')->save($absolute);

        $report->update(['docx_path' => $relative]);

        return $relative;
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    private function cover($section, TimeReport $report, array $snapshot): void
    {
        $logo = $this->branding->logoPath();
        $schoolLogoPath = $snapshot['meta']['school']['logo_path'] ?? null;
        $schoolLogo = $schoolLogoPath
            ? Storage::disk('public')->path($schoolLogoPath)
            : null;

        $logoTable = $section->addTable(['borderSize' => 0, 'cellMargin' => 0]);
        $logoTable->addRow();

        $brandCell = $logoTable->addCell(4300);
        if ($logo !== null && is_file($logo)) {
            $brandCell->addImage($logo, ['width' => 300]);
        }

        $schoolCell = $logoTable->addCell(4300, ['valign' => 'center']);
        if ($schoolLogo !== null && is_file($schoolLogo)) {
            $schoolCell->addImage($schoolLogo, ['width' => 130]);
        }

        $section->addTextBreak(3);
        $section->addText(
            'CALMATHICS TiME PROGRAMME',
            ['bold' => true, 'size' => 10, 'color' => 'D4A72C', 'spacing' => 120],
            ['spaceAfter' => 180]
        );

        $title = $report->type === 'school'
            ? 'TiME School Assessment Report'
            : 'TiME Programme Assessment Report';

        $section->addText(
            $title,
            ['bold' => true, 'size' => 28, 'color' => '0B1533'],
            ['spaceAfter' => 160]
        );

        if ($report->type === 'school' && $report->school) {
            $section->addText(
                $report->school->name,
                ['bold' => true, 'size' => 20, 'color' => '34549E'],
                ['spaceAfter' => 80]
            );

            $location = collect([
                $report->school->district,
                $report->school->region?->name,
            ])->filter()->implode(', ');

            if ($location !== '') {
                $section->addText($location, ['size' => 12, 'color' => '5D6B8A']);
            }
        } else {
            $section->addText(
                'Ghana Senior High Schools',
                ['size' => 14, 'color' => '5D6B8A']
            );
        }

        $section->addTextBreak(1);
        $section->addText(
            'Assessment period: '.$report->periodLabel(),
            ['size' => 12, 'color' => '0B1533'],
            ['spaceAfter' => 60]
        );
        $section->addText(
            'Generated: '.now()->format('j F Y'),
            ['size' => 10, 'color' => '5D6B8A']
        );

        $partners = $report->partners();

        if ($partners->isNotEmpty()) {
            $section->addTextBreak(2);
            $section->addText(
                'IN PARTNERSHIP WITH',
                ['bold' => true, 'size' => 8, 'color' => '5D6B8A', 'spacing' => 100],
                ['spaceAfter' => 100]
            );

            $table = $section->addTable(['borderSize' => 0, 'cellMargin' => 80]);

            foreach ($partners->chunk(3) as $chunk) {
                $table->addRow();

                foreach ($chunk as $partner) {
                    $cell = $table->addCell(2800);
                    $path = $partner->logoAbsolutePath();

                    if ($path !== null) {
                        $cell->addImage($path, ['width' => 120]);
                        $cell->addText($partner->name, ['size' => 8, 'color' => '5D6B8A']);
                    } else {
                        $cell->addText($partner->name, ['size' => 8, 'color' => '5D6B8A']);
                    }
                }
            }
        }

        $section->addTextBreak(3);
        $section->addText(
            'Prepared by CalMathics',
            ['bold' => true, 'size' => 10, 'color' => '34549E']
        );
        $section->addText(
            'Technology-Integrated Mathematics Education (TiME)',
            ['size' => 9, 'color' => '5D6B8A']
        );
    }

    /**
     * @param  array<string, mixed>  $snapshot
     * @param  array<string, string|null>  $chartPaths
     */
    private function teacherSection($section, array $snapshot, array $chartPaths): void
    {
        $teacher = $snapshot['teacher'] ?? [];
        $pre = $teacher['pre'] ?? [];
        $post = $teacher['post'] ?? [];
        $comparison = $teacher['comparison'] ?? [];

        $isTechnical = ($snapshot['meta']['report_style'] ?? 'technical') === 'technical';

        $this->heading($section, 'Teacher findings');
        $this->paragraph(
            $section,
            'Teacher findings are based on self-reported pre-training and post-training questionnaires. Matched comparisons use participant codes.'
        );

        if ($isTechnical) {
            $this->heading($section, 'Teacher profile', 2);
            $this->distributionTable($section, 'Sex', $teacher['demographics']['sex'] ?? []);
            $this->distributionTable($section, 'Years of Mathematics teaching', $teacher['demographics']['experience'] ?? []);
            $this->distributionTable($section, 'Previous in-service training on scientific calculators', $teacher['demographics']['previous_training'] ?? []);
        }

        if (($snapshot['meta']['type'] ?? null) === 'programme' && ! empty($teacher['by_school'])) {
            $this->heading($section, 'School-level response summary', 2);
            $schoolTable = $section->addTable($this->tableStyle());
            $this->tableHeader($schoolTable, ['School', 'Teachers', 'Pre', 'Post', 'Matched']);

            foreach ($teacher['by_school'] as $row) {
                $schoolTable->addRow();
                $schoolTable->addCell(4800)->addText((string) ($row['school'] ?? ''), ['size' => 8.5]);
                $schoolTable->addCell(1200)->addText((string) ($row['teachers'] ?? 0), ['size' => 8.5]);
                $schoolTable->addCell(1200)->addText((string) ($row['pre'] ?? 0), ['size' => 8.5]);
                $schoolTable->addCell(1200)->addText((string) ($row['post'] ?? 0), ['size' => 8.5]);
                $schoolTable->addCell(1200)->addText((string) ($row['matched'] ?? 0), ['size' => 8.5]);
            }
        }

        if ($isTechnical) {
            $this->heading($section, 'Pre-training calculator access and perceptions', 2);
            $this->distributionTable($section, 'Calculators teachers primarily use', $pre['calculator_models'] ?? []);
            $this->distributionTable($section, 'Students with access to scientific calculators', $pre['student_access_band'] ?? []);
            $this->distributionTable($section, 'Perceived contribution of calculator mastery to WASSCE performance', $pre['wassce_contribution_band'] ?? []);
            $this->distributionTable($section, 'WASSCE section where calculators are most useful', $pre['wassce_section'] ?? []);
            $this->distributionTable($section, 'Calculator use weakens manual calculation skills', $pre['dependence_attitude'] ?? []);
            $this->distributionTable($section, 'Calculator use encourages cheating', $pre['cheating_attitude'] ?? []);
            $this->distributionTable($section, 'Awareness of the CalMathics textbook', $pre['textbook_awareness'] ?? []);
        }

        $this->heading($section, 'Pre-training familiarity with the eleven competency areas', 2);

        if ($isTechnical) {
            $this->competencyTable($section, $pre['competencies'] ?? []);
        }

        if (isset($chartPaths['teacher_pre']) && is_file((string) $chartPaths['teacher_pre'])) {
            $section->addImage($chartPaths['teacher_pre'], ['width' => 680]);
        }

        $this->aiBlock($section, $snapshot['ai_sections']['teacher_findings'] ?? []);

        if (($post['n'] ?? 0) > 0) {
            if ($isTechnical) {
                $this->heading($section, 'Post-training findings', 2);
                $this->distributionTable($section, 'Perceived contribution of calculator mastery to WASSCE performance', $post['wassce_contribution_band'] ?? []);
                $this->distributionTable($section, 'WASSCE section where calculators are most useful', $post['wassce_section'] ?? []);
                $this->distributionTable($section, 'Calculator use weakens manual calculation skills', $post['dependence_attitude'] ?? []);
                $this->distributionTable($section, 'Calculator use encourages cheating', $post['cheating_attitude'] ?? []);
                $this->distributionTable($section, 'Relevance of the training', $post['training_relevance'] ?? []);
                $this->distributionTable($section, 'Usefulness of practical demonstrations', $post['training_practical'] ?? []);
            }

            if (! empty($post['training_useful_apps'])) {
                $this->heading($section, 'Which calculator applications did you find most useful?', 3);

                foreach (array_slice($post['training_useful_apps'], 0, 20) as $response) {
                    $section->addListItem((string) $response, 0, ['size' => 8.5]);
                }

                if (count($post['training_useful_apps']) > 20) {
                    $this->paragraph($section, 'Showing 20 of '.count($post['training_useful_apps']).' responses.');
                }
            }

            if (! empty($post['training_support'])) {
                $this->heading($section, 'What additional support did teachers request?', 3);

                foreach (array_slice($post['training_support'], 0, 20) as $response) {
                    $section->addListItem((string) $response, 0, ['size' => 8.5]);
                }

                if (count($post['training_support']) > 20) {
                    $this->paragraph($section, 'Showing 20 of '.count($post['training_support']).' responses.');
                }
            }

            $this->heading($section, 'Post-training familiarity with the eleven competency areas', 2);

            if ($isTechnical) {
                $this->competencyTable($section, $post['competencies'] ?? []);
            }

            if (isset($chartPaths['teacher_post']) && is_file((string) $chartPaths['teacher_post'])) {
                $section->addImage($chartPaths['teacher_post'], ['width' => 680]);
            }
        }

        $this->heading($section, 'Matched pre-training and post-training comparison', 2);
        $this->paragraph(
            $section,
            'Matched pairs: '.($comparison['pairs'] ?? 0).'. Only teachers with both questionnaires are included.'
        );
        if ($isTechnical) {
            $this->comparisonTable($section, $comparison['competencies'] ?? []);
        }

        if (isset($chartPaths['comparison']) && is_file((string) $chartPaths['comparison'])) {
            $section->addImage($chartPaths['comparison'], ['width' => 680]);
        }

        $this->aiBlock($section, $snapshot['ai_sections']['comparison'] ?? []);
    }

    /**
     * @param  array<string, mixed>  $snapshot
     * @param  array<string, string|null>  $chartPaths
     */
    private function studentSection($section, array $snapshot, array $chartPaths): void
    {
        $student = $snapshot['student'] ?? [];
        $isTechnical = ($snapshot['meta']['report_style'] ?? 'technical') === 'technical';

        $this->heading($section, 'Student findings');
        $this->paragraph(
            $section,
            'Student findings come from printed paper questionnaires entered by coordinators. They measure reported calculator access, experience and confidence. They are not a test of demonstrated calculator competency.'
        );

        $this->heading($section, 'Student sample', 2);
        $this->paragraph($section, 'Students assessed: '.($student['n'] ?? 0).'.');

        if ($isTechnical) {
            $this->distributionTable($section, 'SHS level', $student['by_level'] ?? []);
            $this->distributionTable($section, 'Sex', $student['by_sex'] ?? []);
            $this->distributionTable($section, 'Programme of study', $student['by_programme'] ?? []);
            $this->distributionTable($section, 'School', $student['by_school'] ?? []);

            $this->heading($section, 'Calculator experience', 2);
            $this->distributionTable($section, 'Level at which students began using the calculator seriously', $student['started_level'] ?? []);
            $this->distributionTable($section, 'Still using the calculator purchased in SHS 1', $student['still_using_shs1_calculator'] ?? []);
            $this->distributionTable($section, 'What happened to the calculator', $student['calculator_fate'] ?? []);
            $this->distributionTable($section, 'Current calculator model', $student['current_calculator_model'] ?? []);
            $this->distributionTable($section, 'Calculator intended for WASSCE', $student['wassce_calculator_model'] ?? []);
            $this->distributionTable($section, 'WASSCE section that benefits most from calculator use', $student['wassce_section'] ?? []);
        }

        $this->heading($section, 'Reported confidence across the twenty-five competency areas', 2);

        if ($isTechnical) {
            $this->competencyTable($section, $student['competencies'] ?? [], 'Confident');
        }

        if (isset($chartPaths['student']) && is_file((string) $chartPaths['student'])) {
            $section->addImage($chartPaths['student'], ['width' => 680]);
        }

        $this->aiBlock($section, $snapshot['ai_sections']['student_findings'] ?? []);

        $observed = $snapshot['observed'] ?? [];

        if (($observed['n'] ?? 0) > 0) {
            $this->heading($section, 'Observed practical competency', 2);
            $this->paragraph($section, 'Observed assessments recorded: '.($observed['n'] ?? 0).'. Mean rating: '.($observed['mean'] ?? '—').'.');
        }
    }

    /**
     * @param  array<string, mixed>  $snapshot
     */
    private function monitoringSection($section, array $snapshot): void
    {
        $monitoring = $snapshot['monitoring'] ?? [];
        $isTechnical = ($snapshot['meta']['report_style'] ?? 'technical') === 'technical';

        $this->heading($section, 'Implementation monitoring');
        $this->summaryTable($section, [
            'Training sessions recorded' => $monitoring['trainings_total'] ?? 0,
            'Training sessions completed' => $monitoring['trainings_completed'] ?? 0,
            'Teachers expected' => $monitoring['teachers_expected'] ?? 0,
            'Teachers who fully participated' => $monitoring['teachers_attended'] ?? 0,
            'Teacher attendance rate' => isset($monitoring['attendance_rate']) ? $monitoring['attendance_rate'].'%' : '—',
            'Student assessment target' => $monitoring['students_target'] ?? 0,
            'Students assessed' => $monitoring['students_assessed'] ?? 0,
        ]);

        if ($isTechnical && ! empty($monitoring['sessions'])) {
            $this->heading($section, 'Training sessions', 2);
            $table = $section->addTable($this->tableStyle());
            $this->tableHeader($table, ['Session', 'School', 'Date', 'Status', 'Fully participated / expected']);

            foreach ($monitoring['sessions'] as $session) {
                $table->addRow();
                $table->addCell(2400)->addText((string) ($session['title'] ?? ''), ['size' => 8.5]);
                $table->addCell(1800)->addText((string) ($session['school'] ?? ''), ['size' => 8.5]);
                $table->addCell(1200)->addText((string) ($session['date'] ?? ''), ['size' => 8.5]);
                $table->addCell(1200)->addText((string) ($session['status'] ?? ''), ['size' => 8.5]);
                $table->addCell(1600)->addText(
                    ($session['teachers_attended'] ?? 0).' / '.($session['teachers_expected'] ?? 0),
                    ['size' => 8.5]
                );
            }
        }

        $this->aiBlock($section, $snapshot['ai_sections']['implementation'] ?? []);
    }

    /**
     * @param  array<string, mixed>  $report
     * @param  array<string, mixed>  $snapshot
     */
    private function informationTable($section, TimeReport $report, array $snapshot): void
    {
        $meta = $snapshot['meta'] ?? [];
        $school = $meta['school'] ?? null;

        $rows = [
            'Report type' => $report->typeLabel(),
            'Report style' => $report->styleLabel(),
            'Report basis' => $report->basisLabel(),
            'Assessment period' => $report->periodLabel(),
            'Instrument version' => $meta['instrument_version'] ?? config('time.version'),
            'Data generated' => $meta['generated_at'] ?? now()->toDateTimeString(),
        ];

        if ($school) {
            $rows = array_merge([
                'School' => $school['name'] ?? '—',
                'District' => $school['district'] ?? '—',
                'Region' => $school['region'] ?? '—',
            ], $rows);
        }

        $this->summaryTable($section, $rows);
    }

    /**
     * @param  array<string, mixed>  $overview
     */
    private function overviewTable($section, array $overview): void
    {
        $this->summaryTable($section, [
            'Schools reached' => $overview['schools'] ?? 0,
            'Teachers reached' => $overview['teachers'] ?? 0,
            'Pre-training questionnaires' => $overview['pre'] ?? 0,
            'Post-training questionnaires' => $overview['post'] ?? 0,
            'Matched pre/post pairs' => $overview['matched'] ?? 0,
            'Pre-only responses' => $overview['pre_only'] ?? 0,
            'Post-only responses' => $overview['post_only'] ?? 0,
            'Students assessed' => $overview['students'] ?? 0,
            'Training sessions' => $overview['trainings'] ?? 0,
        ]);
    }

    /**
     * @param  array<string, mixed>  $distribution
     */
    private function distributionTable($section, string $title, array $distribution): void
    {
        if (empty($distribution['rows'])) {
            return;
        }

        $this->heading($section, $title, 3);

        $table = $section->addTable($this->tableStyle());
        $this->tableHeader($table, ['Response', 'Count', 'Valid %']);

        foreach ($distribution['rows'] as $row) {
            $table->addRow();
            $table->addCell(5200)->addText((string) $row['label'], ['size' => 8.5]);
            $table->addCell(1400)->addText((string) ($row['count'] ?? 0), ['size' => 8.5]);
            $table->addCell(1400)->addText(number_format((float) ($row['percentage'] ?? 0), 1).'%', ['size' => 8.5]);
        }

        $table->addRow();
        $table->addCell(5200)->addText(
            'Valid responses: '.($distribution['n'] ?? 0).'  |  Missing: '.($distribution['missing'] ?? 0),
            ['size' => 8, 'color' => '5D6B8A']
        );
        $table->addCell(1400);
        $table->addCell(1400);
    }

    /**
     * @param  array<int, array<string, mixed>>  $competencies
     */
    private function competencyTable($section, array $competencies, string $label = 'Familiar'): void
    {
        $table = $section->addTable($this->tableStyle());
        $this->tableHeader($table, ['#', 'Competency area', 'Mean (1-5)', $label.' (4-5)', 'N', 'Missing']);

        foreach ($competencies as $number => $competency) {
            $table->addRow();
            $table->addCell(700)->addText((string) $number, ['size' => 8.5]);
            $table->addCell(4200)->addText((string) ($competency['label'] ?? ''), ['size' => 8.5]);
            $table->addCell(1300)->addText($competency['mean'] === null ? '—' : number_format((float) $competency['mean'], 2), ['size' => 8.5]);
            $table->addCell(1400)->addText(number_format((float) ($competency['familiar_pct'] ?? 0), 1).'%', ['size' => 8.5]);
            $table->addCell(800)->addText((string) ($competency['n'] ?? 0), ['size' => 8.5]);
            $table->addCell(900)->addText((string) ($competency['missing'] ?? 0), ['size' => 8.5]);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $competencies
     */
    private function comparisonTable($section, array $competencies): void
    {
        $table = $section->addTable($this->tableStyle());
        $this->tableHeader($table, ['Competency area', 'Before', 'After', 'Change', 'Improved', 'N']);

        foreach ($competencies as $competency) {
            $table->addRow();
            $table->addCell(3600)->addText((string) ($competency['label'] ?? ''), ['size' => 8.5]);
            $table->addCell(1100)->addText($competency['pre_mean'] === null ? '—' : number_format((float) $competency['pre_mean'], 2), ['size' => 8.5]);
            $table->addCell(1100)->addText($competency['post_mean'] === null ? '—' : number_format((float) $competency['post_mean'], 2), ['size' => 8.5]);
            $table->addCell(1100)->addText($competency['delta'] === null ? '—' : number_format((float) $competency['delta'], 2), ['size' => 8.5]);
            $table->addCell(1200)->addText(number_format((float) ($competency['improved_pct'] ?? 0), 1).'%', ['size' => 8.5]);
            $table->addCell(800)->addText((string) ($competency['n'] ?? 0), ['size' => 8.5]);
        }
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function summaryTable($section, array $values): void
    {
        $table = $section->addTable($this->tableStyle());

        foreach ($values as $label => $value) {
            $table->addRow();
            $table->addCell(4200, ['bgColor' => 'F8FAFF'])->addText((string) $label, ['bold' => true, 'size' => 8.5, 'color' => '5D6B8A']);
            $table->addCell(4200)->addText((string) $value, ['size' => 9]);
        }
    }

    /**
     * @param  array<string, mixed>  $ai
     */
    private function aiBlock($section, array $ai): void
    {
        if ($ai === []) {
            $this->paragraph($section, 'AI-assisted interpretation has not been generated for this section. The verified figures above remain available for coordinator review.');
            $this->paragraph($section, 'Key findings, interpretation, implications and recommendations should be added before finalising the report.');

            return;
        }

        $this->subheading($section, 'Key findings');

        foreach (($ai['key_findings'] ?? []) as $finding) {
            $section->addListItem((string) $finding, 0, ['size' => 9]);
        }

        if (filled($ai['interpretation'] ?? null)) {
            $this->subheading($section, 'Interpretation');
            $this->paragraph($section, (string) $ai['interpretation']);
        }

        if (! empty($ai['implications'])) {
            $this->subheading($section, 'Implications');

            foreach ($ai['implications'] as $implication) {
                $section->addListItem((string) $implication, 0, ['size' => 9]);
            }
        }

        if (! empty($ai['recommendations'])) {
            $this->subheading($section, 'Recommendations');

            foreach ($ai['recommendations'] as $recommendation) {
                $section->addListItem((string) $recommendation, 0, ['size' => 9]);
            }
        }
    }

    private function heading($section, string $text, int $level = 1): void
    {
        $size = $level === 1 ? 16 : ($level === 2 ? 12 : 10.5);
        $color = $level === 1 ? '0B1533' : '34549E';

        $section->addText(
            $text,
            ['bold' => true, 'size' => $size, 'color' => $color],
            ['spaceBefore' => $level === 1 ? 260 : 180, 'spaceAfter' => 100]
        );
    }

    private function subheading($section, string $text): void
    {
        $section->addText(
            $text,
            ['bold' => true, 'size' => 9, 'color' => '5D6B8A'],
            ['spaceBefore' => 100, 'spaceAfter' => 40]
        );
    }

    private function paragraph($section, string $text): void
    {
        $section->addText($text, ['size' => 9.5, 'color' => '0B1533'], ['spaceAfter' => 120]);
    }

    /**
     * @return array<string, mixed>
     */
    private function tableStyle(): array
    {
        return [
            'borderSize' => 4,
            'borderColor' => 'E3E8F1',
            'cellMargin' => 70,
        ];
    }

    /**
     * @param  array<int, string>  $headers
     */
    private function tableHeader($table, array $headers): void
    {
        $table->addRow();

        foreach ($headers as $header) {
            $table->addCell(null, ['bgColor' => 'F8FAFF'])->addText(
                $header,
                ['bold' => true, 'size' => 8, 'color' => '5D6B8A']
            );
        }
    }
}
