<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Enums\Peer\SchoolVerificationStatus;
use App\Enums\Peer\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\ReviewSchoolVerificationRequest;
use App\Models\Peer\SchoolVerification;
use App\Services\Peer\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SchoolVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $query = SchoolVerification::query()
            ->with(['user', 'profile', 'school.region', 'reviewer'])
            ->latest();

        $status = $request->string('status')->toString();

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        return view('admin.peer.verifications.index', [
            'verifications' => $query->paginate(20)->withQueryString(),
            'pendingCount' => SchoolVerification::query()->pending()->count(),
        ]);
    }

    public function review(
        ReviewSchoolVerificationRequest $request,
        SchoolVerification $verification,
        AuditService $audit
    ): RedirectResponse {
        if ($verification->status !== VerificationStatus::Pending) {
            return back()->with('error', 'This verification has already been reviewed.');
        }

        $data = $request->validated();
        $decision = VerificationStatus::from($data['decision']);
        $profile = $verification->profile;

        if ($decision === VerificationStatus::Approved
            && (! $profile || (int) $profile->school_id !== (int) $verification->school_id)) {
            return back()->with(
                'error',
                'The student has changed school since this document was uploaded. Reject it and ask for a new document.'
            );
        }

        DB::transaction(function () use ($request, $verification, $audit, $data, $decision) {
            $verification->update([
                'status' => $decision,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_notes' => $data['review_notes'] ?? null,
            ]);

            $profile = $verification->profile;

            if ($profile) {
                if ($decision === VerificationStatus::Approved) {
                    $profile->update([
                        'school_verification_status' => SchoolVerificationStatus::Verified,
                        'school_verified_at' => now(),
                        'school_verified_by' => $request->user()->id,
                    ]);
                } else {
                    $profile->update([
                        'school_verification_status' => SchoolVerificationStatus::Rejected,
                        'school_verified_at' => null,
                        'school_verified_by' => null,
                    ]);
                }
            }

            $audit->log(
                'school_verification.'.$decision->value,
                $verification,
                'School verification '.$decision->label().' for profile #'.$verification->peer_profile_id,
                [],
                ['status' => $decision->value]
            );
        });

        return back()->with('status', 'School verification '.$decision->label().'.');
    }

    public function evidence(SchoolVerification $verification): BinaryFileResponse
    {
        Gate::authorize('viewEvidence', $verification);

        $path = (string) $verification->evidence_path;
        $prefix = trim((string) config('peer.verification_path', 'peer/verifications'), '/').'/';

        abort_unless($path !== '' && str_starts_with($path, $prefix), 404);

        $disk = Storage::disk(config('peer.verification_disk', 'local'));

        abort_unless($disk->exists($path), 404);

        $filename = preg_replace(
            '/[^A-Za-z0-9._-]/',
            '_',
            $verification->original_filename ?: 'school-evidence'
        );

        return response()->file($disk->path($path), [
            'Content-Type' => $disk->mimeType($path) ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$filename.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
