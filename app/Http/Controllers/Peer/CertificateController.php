<?php

namespace App\Http\Controllers\Peer;

use App\Http\Controllers\Controller;
use App\Models\Peer\Certificate;
use App\Services\Peer\CertificateService;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function show(Certificate $certificate): View
    {
        Gate::authorize('view', $certificate);

        $certificate->load(['user.peerProfile']);

        return view('peer.certificates.show', [
            'certificate' => $certificate,
        ]);
    }

    public function verify(string $token, CertificateService $certificates): View
    {
        $certificate = $certificates->verify($token);

        return view('peer.certificates.verify', [
            'certificate' => $certificate,
            'token' => $token,
        ]);
    }
}
