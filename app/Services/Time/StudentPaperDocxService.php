<?php

namespace App\Services\Time;

use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class StudentPaperDocxService
{
    public function render(): string
    {
        $student = config('time.student');
        $models = config('time.calculator_models');

        $phpWord = new PhpWord;
        $phpWord->setDefaultFontName('DejaVu Sans');
        $phpWord->setDefaultFontSize(10);

        $section = $phpWord->addSection([
            'marginTop' => 900,
            'marginBottom' => 900,
            'marginLeft' => 900,
            'marginRight' => 900,
        ]);

        $section->addText('CalMathics TiME Programme', ['bold' => true, 'size' => 10, 'color' => 'D4A72C']);
        $section->addText('Student Scientific Calculator Survey', ['bold' => true, 'size' => 18, 'color' => '0B1533']);
        $section->addText('Senior High School sample · Anonymous response · Please use a black or blue pen.', ['size' => 9, 'color' => '5D6B8A']);
        $section->addTextBreak(1);

        $section->addText(
            'This questionnaire measures your reported calculator access, experience and confidence. It is not a mathematics test and there are no right or wrong answers. Do not write your name. Tick one response per question unless instructed otherwise.',
            ['size' => 9],
            ['spaceAfter' => 160]
        );

        $section->addText('Section A · Student information', ['bold' => true, 'size' => 12, 'color' => '34549E']);
        $section->addText('1. School name: ____________________________________________________________');
        $section->addText('2. Programme of study: ____________________________________________________');
        $section->addText('3. Level:    [  ] SHS 1     [  ] SHS 2     [  ] SHS 3');
        $section->addText('4. Sex:      [  ] Male      [  ] Female');
        $section->addTextBreak(1);

        $section->addText('Section B · Calculator experience', ['bold' => true, 'size' => 12, 'color' => '34549E']);
        $section->addText('5. At what SHS level did you begin using the scientific calculator seriously?');
        $section->addText('    [  ] SHS 1     [  ] SHS 2     [  ] SHS 3');
        $section->addText('6. Are you still using the scientific calculator you purchased in SHS 1?');
        $section->addText('    [  ] Yes       [  ] No');
        $section->addText('7. If not, what happened to the calculator?');
        $section->addText('    '.$this->options($student['calculator_fates']));
        $section->addText('11. Which scientific calculator model are you currently using?');
        $section->addText('    '.$this->options($models));
        $section->addText('12. Which scientific calculator model do you intend to use for WASSCE?');
        $section->addText('    '.$this->options($models));
        $section->addText('13. Which WASSCE section do you think benefits most from calculator use?');
        $section->addText('    '.$this->options($student['wassce_sections']));

        $section->addPageBreak();

        $section->addText('Section C · Calculator confidence', ['bold' => true, 'size' => 12, 'color' => '34549E']);
        $section->addText('For each area below, tick the number that best describes how confident you are in using the scientific calculator for that area.');
        $section->addText('1 = Not confident · 2 = Slightly confident · 3 = Moderately confident · 4 = Confident · 5 = Very confident', ['size' => 8.5, 'color' => '5D6B8A']);
        $section->addTextBreak(1);

        $table = $section->addTable([
            'borderSize' => 4,
            'borderColor' => 'DCE3EF',
            'cellMargin' => 60,
        ]);

        $table->addRow();
        $table->addCell(6200, ['bgColor' => 'F8FAFF'])->addText('Competency area', ['bold' => true, 'size' => 8]);
        for ($i = 1; $i <= 5; $i++) {
            $table->addCell(500, ['bgColor' => 'F8FAFF'])->addText((string) $i, ['bold' => true, 'size' => 8], ['alignment' => 'center']);
        }

        foreach ($student['competencies'] as $number => $competency) {
            $table->addRow();
            $table->addCell(6200)->addText($number.'. '.$competency['label'], ['size' => 8.5]);
            for ($i = 1; $i <= 5; $i++) {
                $table->addCell(500)->addText('○', ['size' => 9], ['alignment' => 'center']);
            }
        }

        $section->addTextBreak(1);
        $section->addText(
            'CalMathics TiME — Technology-Integrated Mathematics Education. This form is anonymous. The completed form will be entered into the TiME dashboard by a programme coordinator.',
            ['size' => 7.5, 'color' => '5D6B8A']
        );

        $footer = $section->addFooter();
        $footer->addPreserveText('CalMathics TiME · Student paper questionnaire · Page {PAGE} of {NUMPAGES}', ['size' => 7.5, 'color' => '5D6B8A'], ['alignment' => 'center']);

        $relative = 'time/student-paper-questionnaire.docx';
        Storage::disk('local')->makeDirectory(dirname($relative));
        IOFactory::createWriter($phpWord, 'Word2007')->save(Storage::disk('local')->path($relative));

        return $relative;
    }

    /**
     * @param  array<string, string>  $options
     */
    private function options(array $options): string
    {
        $parts = [];

        foreach ($options as $label) {
            $parts[] = '[  ] '.$label;
        }

        return implode('     ', $parts);
    }
}
