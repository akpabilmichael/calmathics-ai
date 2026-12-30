<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\UpdatePeerSettingsRequest;
use App\Services\Peer\AuditService;
use App\Services\Peer\PeerSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(PeerSettings $settings): View
    {
        $defaults = [
            'minimum_age' => config('peer.minimum_age', 12),
            'guardian_consent_age' => config('peer.guardian_consent_age', 18),
            'conduct_policy_version' => '2026-11',
            'default_max_mentees' => config('peer.default_max_mentees', 5),
            'request_expiry_days' => config('peer.request_expiry_days', 7),
            'auto_hide_report_threshold' => config('peer.auto_hide_report_threshold', 3),
            'school_verification_required_for_mentors' => true,
            'feature_mentor_applications' => false,
            'feature_public_discussions' => true,
        ];

        $values = [];

        foreach ($defaults as $key => $default) {
            $values[$key] = $settings->get($key, $default);
        }

        return view('admin.peer.settings.index', [
            'values' => $values,
        ]);
    }

    public function update(
        UpdatePeerSettingsRequest $request,
        PeerSettings $settings,
        AuditService $audit
    ): RedirectResponse {
        $before = [];
        $after = [];

        foreach ($request->validated() as $key => $value) {
            $before[$key] = $settings->get($key);
            $settings->set($key, $value, $request->user()->id);
            $after[$key] = $value;
        }

        $audit->log('peer.settings.updated', null, 'Updated Peer Learning settings', $before, $after);

        return back()->with('status', 'Peer Learning settings saved.');
    }
}
