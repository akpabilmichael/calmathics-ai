<?php

namespace App\Http\Controllers\Time;

use App\Http\Controllers\Controller;
use App\Services\Time\StudentPaperDocxService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentPaperController extends Controller
{
    public function paperForm(): View
    {
        return view('time.student.paper', [
            'forPdf' => false,
        ]);
    }

    public function paperFormPdf(): Response
    {
        $pdf = Pdf::loadView('time.student.paper', [
            'forPdf' => true,
        ])->setPaper('a4');

        return $pdf->download('calmathics-time-student-paper-questionnaire.pdf');
    }

    public function paperFormDocx(StudentPaperDocxService $docx)
    {
        $path = $docx->render();

        return response()->download(
            Storage::disk('local')->path($path),
            'calmathics-time-student-paper-questionnaire.docx'
        );
    }
}
