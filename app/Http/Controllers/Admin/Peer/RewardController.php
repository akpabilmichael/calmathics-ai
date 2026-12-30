<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\IssueCertificateRequest;
use App\Http\Requests\Admin\Peer\RevokeCertificateRequest;
use App\Http\Requests\Admin\Peer\StoreBadgeRequest;
use App\Http\Requests\Admin\Peer\UpdateBadgeRequest;
use App\Http\Requests\Admin\Peer\UpdatePointRuleRequest;
use App\Models\Peer\Badge;
use App\Models\Peer\Certificate;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\PointRule;
use App\Models\User;
use App\Services\Peer\AuditService;
use App\Services\Peer\CertificateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RewardController extends Controller
{
    public function index(CertificateService $certificates): View
    {
        return view('admin.peer.rewards.index', [
            'rules' => PointRule::query()->orderBy('key')->get(),
            'badges' => Badge::query()->ordered()->withCount('awards')->get(),
            'certificates' => Certificate::query()->with(['user.peerProfile', 'issuer'])->latest('issued_at')->limit(50)->get(),
            'eligibleMentors' => $certificates->eligibleMentors(),
            'students' => PeerProfile::query()->with('user')->orderBy('display_name')->limit(300)->get(),
        ]);
    }

    public function updateRule(
        UpdatePointRuleRequest $request,
        PointRule $rule,
        AuditService $audit
    ): RedirectResponse {
        $before = $rule->only(['label', 'points', 'daily_cap', 'is_active']);
        $rule->update($request->validated());

        $audit->log('reward.rule_updated', $rule, 'Updated point rule '.$rule->key, $before, $rule->fresh()->only([
            'label', 'points', 'daily_cap', 'is_active',
        ]));

        return back()->with('status', 'Point rule updated.');
    }

    public function storeBadge(StoreBadgeRequest $request, AuditService $audit): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $badge = Badge::create($data);

        $audit->log('reward.badge_created', $badge, 'Created badge '.$badge->name);

        return back()->with('status', 'Badge created.');
    }

    public function updateBadge(
        UpdateBadgeRequest $request,
        Badge $badge,
        AuditService $audit
    ): RedirectResponse {
        $before = $badge->only(['name', 'description', 'criteria_type', 'criteria_value', 'is_active', 'sort_order']);
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $badge->update($data);

        $audit->log('reward.badge_updated', $badge, 'Updated badge '.$badge->name, $before, $badge->fresh()->only([
            'name', 'description', 'criteria_type', 'criteria_value', 'is_active', 'sort_order',
        ]));

        return back()->with('status', 'Badge updated.');
    }

    public function issueCertificate(
        IssueCertificateRequest $request,
        CertificateService $certificates,
        AuditService $audit
    ): RedirectResponse {
        $user = User::query()->findOrFail($request->integer('user_id'));
        $certificate = $certificates->issue($user, $request->user(), $request->validated());

        $audit->log(
            'reward.certificate_issued',
            $certificate,
            'Issued certificate '.$certificate->certificate_number.' to '.$user->name
        );

        return back()->with('status', 'Certificate issued.');
    }

    public function revokeCertificate(
        RevokeCertificateRequest $request,
        Certificate $certificate,
        CertificateService $certificates,
        AuditService $audit
    ): RedirectResponse {
        $certificates->revoke($certificate, $request->user(), $request->validated()['reason']);

        $audit->log(
            'reward.certificate_revoked',
            $certificate,
            'Revoked certificate '.$certificate->certificate_number.': '.$request->validated()['reason']
        );

        return back()->with('status', 'Certificate revoked.');
    }
}
