<?php

namespace App\Http\Controllers\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreReportRequest;
use App\Models\Peer\Report;
use App\Services\Peer\PeerReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function store(StoreReportRequest $request, PeerReportService $reports): RedirectResponse
    {
        Gate::authorize('create', Report::class);

        $reports->create($request->user(), $request->validated());

        return back()->with('status', 'Thank you. Your report was sent to CalMathics for review.');
    }
}
