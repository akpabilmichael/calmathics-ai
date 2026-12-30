<?php

namespace App\Services\Time;

use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class TeacherPaperDocxService
{
    public function render(string $phase): string
    {
        $teacher = config('time.teacher');
        $models = config('time.calculator_models');
        $isPost = $phase === 'post';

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
        $section->addText(
            $isPost ? 'Teacher Post-Training Questionnaire' : 'Teacher Pre-Training Questionnaire',
            ['bold' => true, 'size' => 18, 'color' => '0B1533']
        );
        $section->addText('Anonymous teacher response · Please use a black or blue pen.', ['size' => 9, 'color' => '5D6B8A']);
        $section->addTextBreak(1);

        $section->addText(
            'This questionnaire helps CalMathics understand teachers\' calculator use, perceptions and familiarity. Do not write your name unless the facilitator asks you to attach a participant code.',
            ['size' => 9],
            ['spaceAfter' => 160]
        );

        if (! $isPost) {
            $section->addText('Section A · Teacher information', ['bold' => true, 'size' => 12, 'color' => '34549E']);
            $section->addText('1. School name: ____________________________________________________________');
            $section->addText('2. Training session: ________________________________________________________');
            $section->addText('3. Sex:    [  ] Male      [  ] Female');
            $section->addText('4. Years of Mathematics teaching experience:');
            $section->addText('    '.$this->options($teacher['experience_bands']));
            $section->addText('5. Have you received any previous in-service training on scientific calculator use?');
            $section->addText('    [  ] Yes       [  ] No');
            $section->addText('    If yes, provide details: ________________________________________________');
            $section->addTextBreak(1);

            $section->addText('Section B · Calculator usage', ['bold' => true, 'size' => 12, 'color' => '34549E']);
            $section->addText('6. Which scientific calculator model(s) do you primarily use?');
            $section->addText('    '.$this->options($models));
            $section->addText('7. Roughly what percentage of your students have access to scientific calculators during Mathematics lessons?');
            $section->addText('    '.$this->options($teacher['access_bands']));

            $section->addText('Section E · Calculator competency familiarity', ['bold' => true, 'size' => 12, 'color' => '34549E']);
            $section->addText('Please indicate your current level of understanding and familiarity with the following scientific calculator applications.');
            $section->addText('1 = Not familiar · 2 = Slightly familiar · 3 = Moderately familiar · 4 = Familiar · 5 = Very familiar', ['size' => 8.5, 'color' => '5D6B8A']);
            $this->competencyTable($section, $teacher['competencies'], $teacher['familiarity_scale']);

            $section->addPageBreak();
            $section->addText('Section C · Perceptions and attitudes', ['bold' => true, 'size' => 12, 'color' => '34549E']);
            $section->addText('8. How much do you think students\' mastery of scientific calculators can contribute to WASSCE Mathematics performance?');
            $section->addText('    '.$this->options($teacher['access_bands']));
            $section->addText('9. Which section of WASSCE do you think scientific calculators are most useful for?');
            $section->addText('    '.$this->options($teacher['wassce_sections']));
            $section->addText('10. Scientific calculator use makes students overly dependent on calculators and weakens their manual calculation skills.');
            $section->addText('    '.$this->options($teacher['agreement_scale']));
            $section->addText('11. Scientific calculator use encourages cheating in Mathematics examinations.');
            $section->addText('    '.$this->options($teacher['agreement_scale']));

            $section->addText('Section D · CalMathics textbook awareness', ['bold' => true, 'size' => 12, 'color' => '34549E']);
            $section->addText('12. Which statement best describes your awareness of the CalMathics textbook?');
            $section->addText('    '.$this->options($teacher['textbook_awareness']));
        } else {
            $section->addText('Perceptions and attitudes', ['bold' => true, 'size' => 12, 'color' => '34549E']);
            $section->addText('How much do you think students\' mastery of scientific calculators can contribute to WASSCE Mathematics performance?');
            $section->addText('    '.$this->options($teacher['access_bands']));
            $section->addText('Which section of WASSCE do you think scientific calculators are most useful for?');
            $section->addText('    '.$this->options($teacher['wassce_sections']));
            $section->addText('Scientific calculator use makes students overly dependent on calculators and weakens their manual calculation skills.');
            $section->addText('    '.$this->options($teacher['agreement_scale']));
            $section->addText('Scientific calculator use encourages cheating in Mathematics examinations.');
            $section->addText('    '.$this->options($teacher['agreement_scale']));

            $section->addText('Calculator competency familiarity', ['bold' => true, 'size' => 12, 'color' => '34549E']);
            $section->addText('1 = Not familiar · 2 = Slightly familiar · 3 = Moderately familiar · 4 = Familiar · 5 = Very familiar', ['size' => 8.5, 'color' => '5D6B8A']);
            $this->competencyTable($section, $teacher['competencies'], $teacher['familiarity_scale']);

            $section->addPageBreak();
            $section->addText('Training evaluation', ['bold' => true, 'size' => 12, 'color' => '34549E']);
            $section->addText('1. How relevant was the training to your Mathematics teaching?');
            $section->addText('    '.$this->options($teacher['training_relevance_scale']));
            $section->addText('2. How useful were the practical demonstrations?');
            $section->addText('    '.$this->options($teacher['training_practical_scale']));
            $section->addText('3. Which calculator applications did you find most useful? (optional)');
            $section->addText('    __________________________________________________________________________');
            $section->addText('4. What additional support would you require? (optional)');
            $section->addText('    __________________________________________________________________________');
        }

        $section->addTextBreak(1);
        $section->addText(
            'CalMathics TiME — Technology-Integrated Mathematics Education.',
            ['size' => 7.5, 'color' => '5D6B8A']
        );

        $footer = $section->addFooter();
        $footer->addPreserveText('CalMathics TiME · Teacher questionnaire · Page {PAGE} of {NUMPAGES}', ['size' => 7.5, 'color' => '5D6B8A'], ['alignment' => 'center']);

        $relative = 'time/teacher-'.$phase.'-questionnaire.docx';
        Storage::disk('local')->makeDirectory(dirname($relative));
        IOFactory::createWriter($phpWord, 'Word2007')->save(Storage::disk('local')->path($relative));

        return $relative;
    }

    private function competencyTable($section, array $competencies, array $scale): void
    {
        $table = $section->addTable([
            'borderSize' => 4,
            'borderColor' => 'DCE3EF',
            'cellMargin' => 60,
        ]);

        $table->addRow();
        $table->addCell(6200, ['bgColor' => 'F8FAFF'])->addText('Competency area', ['bold' => true, 'size' => 8]);

        foreach ($scale as $value => $label) {
            $table->addCell(500, ['bgColor' => 'F8FAFF'])->addText((string) $value, ['bold' => true, 'size' => 8], ['alignment' => 'center']);
        }

        foreach ($competencies as $number => $competency) {
            $table->addRow();
            $table->addCell(6200)->addText($number.'. '.$competency['label'], ['size' => 8.5]);

            foreach ($scale as $value => $label) {
                $table->addCell(500)->addText('○', ['size' => 9], ['alignment' => 'center']);
            }
        }
    }

    /**
     * @param  array<int|string, string>  $options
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
