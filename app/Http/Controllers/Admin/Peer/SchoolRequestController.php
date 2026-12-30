<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Enums\Peer\SchoolRequestStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\ReviewSchoolRequestRequest;
use App\Models\Peer\SchoolRequest;
use App\Services\Peer\AuditService;
use App\Services\Peer\SchoolDirectoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SchoolRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = SchoolRequest::query()
            ->with(['user', 'profile', 'region', 'reviewer', 'createdSchool'])
            ->latest();

        $status = $request->string('status')->toString();

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        return view('admin.peer.schools.requests', [
            'requests' => $query->paginate(20)->withQueryString(),
            'pendingCount' => SchoolRequest::query()->pending()->count(),
        ]);
    }

    public function review(
        ReviewSchoolRequestRequest $request,
        SchoolRequest $schoolRequest,
        SchoolDirectoryService $directory,
        AuditService $audit
    ): RedirectResponse {
        if ($schoolRequest->status !== SchoolRequestStatus::Pending) {
            return back()->with('error', 'This school request has already been reviewed.');
        }

        $data = $request->validated();
        $decision = SchoolRequestStatus::from($data['decision']);

        DB::transaction(function () use ($request, $schoolRequest, $directory, $audit, $data, $decision) {
            $school = null;

            if ($decision === SchoolRequestStatus::Approved) {
                $school = $directory->createFromRequest($schoolRequest, $request->user()->id);

                $profile = $schoolRequest->profile;

                if ($profile && ! $profile->school_id) {
                    $profile->update([
                        'school_id' => $school->id,
                        'region_id' => $school->region_id,
                    ]);
                }
            }

            $schoolRequest->update([
                'status' => $decision,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $data['review_notes'] ?? null,
                'created_school_id' => $school?->id,
            ]);

            $audit->log(
                'school_request.'.$decision->value,
                $schoolRequest,
                'School request '.$decision->label().' for '.$schoolRequest->proposed_name,
                [],
                ['status' => $decision->value, 'school_id' => $school?->id]
            );
        });

        return back()->with('status', 'School request '.$decision->label().'.');
    }
}
