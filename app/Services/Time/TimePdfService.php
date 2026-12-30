<?php

namespace App\Services\Time;

use App\Models\Time\TimeReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class TimePdfService
{
    public function __construct(private readonly TimeBrandingService $branding) {}

    /**
     * @param  array<string, mixed>  $snapshot
     * @param  array<string, string|null>  $chartPaths
     */
    public function render(TimeReport $report, array $snapshot, array $chartPaths): string
    {
        $report->loadMissing(['school.region']);

        $pdf = Pdf::loadView('time.reports.document', [
            'report' => $report,
            'snapshot' => $snapshot,
            'chartPaths' => $chartPaths,
            'branding' => $this->branding,
            'forPdf' => true,
        ])->setPaper('a4');

        $pdf->render();

        $canvas = $pdf->getDomPDF()->getCanvas();
        $width = $canvas->get_width();
        $height = $canvas->get_height();

        $canvas->page_text(
            $width - 150,
            $height - 32,
            'Page {PAGE_NUM} of {PAGE_COUNT}',
            'Helvetica',
            8,
            [0.36, 0.42, 0.55]
        );

        $relative = 'time/reports/'.$report->id.'/report.pdf';
        Storage::disk('local')->put($relative, $pdf->output());

        $report->update(['pdf_path' => $relative]);

        return $relative;
    }
}
