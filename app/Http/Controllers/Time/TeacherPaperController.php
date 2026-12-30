<?php

namespace App\Http\Controllers\Time;

use App\Http\Controllers\Controller;
use App\Services\Time\TeacherPaperDocxService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class TeacherPaperController extends Controller
{
    public function prePdf()
    {
        return $this->pdf('pre');
    }

    public function postPdf()
    {
        return $this->pdf('post');
    }

    public function preDocx(TeacherPaperDocxService $docx)
    {
        return $this->downloadDocx($docx->render('pre'), 'pre');
    }

    public function postDocx(TeacherPaperDocxService $docx)
    {
        return $this->downloadDocx($docx->render('post'), 'post');
    }

    private function pdf(string $phase)
    {
        $pdf = Pdf::loadView('time.teacher.paper', [
            'phase' => $phase,
            'forPdf' => true,
        ])->setPaper('a4');

        return $pdf->download('calmathics-time-teacher-'.$phase.'-questionnaire.pdf');
    }

    private function downloadDocx(string $path, string $phase)
    {
        return response()->download(
            Storage::disk('local')->path($path),
            'calmathics-time-teacher-'.$phase.'-questionnaire.docx'
        );
    }
}
