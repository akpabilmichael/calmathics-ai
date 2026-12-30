<x-peer-public-layout
    title="Certificate Verification"
    description="Verify a CalMathics Peer Learning certificate."
    active=""
>
    @push('styles')
        <style>
            .verify-card { max-width: 720px; margin: 0 auto; padding: 28px; }
            .verify-status { display: inline-flex; align-items: center; gap: 7px; padding: 6px 11px; border-radius: 999px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; }
            .verify-status--valid { background: var(--success-bg); border: 1px solid var(--success-line); color: var(--success); }
            .verify-status--invalid { background: var(--danger-bg); border: 1px solid #F3C9C2; color: #8A2C1D; }
            .verify-status--revoked { background: var(--warning-bg); border: 1px solid var(--warning-line); color: var(--warning); }
            .verify-name { margin-top: 14px; font-family: 'Sora', sans-serif; font-size: 30px; color: var(--blue-600); font-weight: 700; }
            .verify-kv { margin-top: 20px; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; text-align: left; }
            .verify-kv span { display: block; color: var(--muted); font-size: 10px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; }
            .verify-kv strong { display: block; margin-top: 3px; color: var(--ink); font-size: 13px; overflow-wrap: anywhere; }
            @media (max-width: 600px) { .verify-kv { grid-template-columns: minmax(0, 1fr); } .verify-card { padding: 20px; } }
        </style>
    @endpush

    <section class="pl-section">
        <div class="pl-shell">
            <div class="pl-card verify-card">
                @if($certificate)
                    @php($valid = $certificate->isIssued())
                    <div style="text-align:center;">
                        <span class="verify-status {{ $valid ? 'verify-status--valid' : 'verify-status--revoked' }}">
                            {{ $valid ? 'Valid certificate' : 'Certificate revoked' }}
                        </span>
                        <div class="verify-name">{{ $certificate->user?->peerProfile?->display_name ?? $certificate->user?->name }}</div>
                        <p class="pl-lead" style="margin-left:auto;margin-right:auto;text-align:center;">{{ $certificate->title }}</p>
                    </div>

                    <div class="verify-kv">
                        <div>
                            <span>Certificate type</span>
                            <strong>{{ $certificate->type?->label() }}</strong>
                        </div>
                        <div>
                            <span>Certificate number</span>
                            <strong>{{ $certificate->certificate_number }}</strong>
                        </div>
                        <div>
                            <span>Issued</span>
                            <strong>{{ $certificate->issued_at?->format('F j, Y') }}</strong>
                        </div>
                        <div>
                            <span>Confirmed sessions</span>
                            <strong>{{ $certificate->sessions_count }}</strong>
                        </div>
                        <div>
                            <span>Status</span>
                            <strong>{{ $certificate->status?->label() }}</strong>
                        </div>
                        <div>
                            <span>Issued by</span>
                            <strong>CalMathics EdTech Ltd</strong>
                        </div>
                    </div>

                    @if(! $valid)
                        <div class="pl-note" style="margin-top:20px;background:var(--danger-bg);border-color:#F3C9C2;color:#8A2C1D;">
                            This certificate has been revoked and should not be relied upon.
                        </div>
                    @else
                        <div class="pl-note" style="margin-top:20px;">
                            This certifies that the named student completed the academic contribution described above through CalMathics Peer Learning.
                        </div>
                    @endif
                @else
                    <div style="text-align:center;">
                        <span class="verify-status verify-status--invalid">Not found</span>
                        <h1 style="margin-top:16px;font-size:30px;">Certificate not found</h1>
                        <p class="pl-lead" style="margin-left:auto;margin-right:auto;text-align:center;">
                            This verification link is invalid, or the certificate no longer exists. Check the link with CalMathics.
                        </p>
                    </div>
                @endif

                <div class="pl-final-actions" style="justify-content:center;">
                    <a href="{{ route('peer.landing') }}" class="pl-btn pl-btn--blue">CalMathics Peer Learning</a>
                    <a href="{{ route('peer.guidelines') }}" class="pl-btn pl-btn--outline">Safety &amp; conduct</a>
                </div>
            </div>
        </div>
    </section>
</x-peer-public-layout>
