<x-peer-layout
    title="Learning Resources"
    description="Use CalMathics tools alongside peer mentoring to understand concepts, practise questions and prepare for WASSCE."
    active="resources"
>
    <div class="peer-alert peer-alert--info">
        <strong>Peer Learning is independent.</strong> You do not need a CalMathics Toolkit purchase to use any part of Peer Learning. These resources are here to support your study.
    </div>

    <div class="peer-stats" style="grid-template-columns:repeat(3,minmax(0,1fr));">
        <a href="{{ url('/ai-tutor') }}" class="peer-stat peer-stat--gold" style="text-decoration:none;">
            <div class="peer-stat-label">Ask for an explanation</div>
            <div class="peer-stat-value" style="font-size:19px;">CalMathics AI</div>
            <div class="peer-stat-note">Step-by-step help for difficult questions</div>
        </a>
        <a href="{{ route('games.index') }}" class="peer-stat" style="text-decoration:none;">
            <div class="peer-stat-label">Practise</div>
            <div class="peer-stat-value" style="font-size:19px;">Learning games</div>
            <div class="peer-stat-note">WASSCE-style calculator challenges</div>
        </a>
        <a href="{{ route('toolkit') }}" class="peer-stat" style="text-decoration:none;">
            <div class="peer-stat-label">Calculator skills</div>
            <div class="peer-stat-value" style="font-size:19px;">Toolkit</div>
            <div class="peer-stat-note">991ES Plus procedures and guides</div>
        </a>
    </div>

    @if($resources->isNotEmpty())
        <section class="peer-card" style="margin-bottom:18px;">
            <div class="peer-card-head">
                <div>
                    <h2 class="peer-card-title">Curated Peer Learning resources</h2>
                    <p class="peer-card-sub">Resources approved by CalMathics for peer study.</p>
                </div>
            </div>
            <div class="peer-card-body">
                <div class="peer-grid peer-grid--2">
                    @foreach($resources as $resource)
                        @php($external = str_starts_with((string) $resource->url, 'http'))
                        <article class="peer-card" style="box-shadow:none;">
                            <div class="peer-card-body">
                                <div class="peer-tag-row">
                                    <span class="peer-tag">{{ $resource->type?->label() ?? 'Resource' }}</span>
                                    @if($resource->subject)
                                        <span class="peer-pill">{{ $resource->subject->name }}</span>
                                    @endif
                                </div>
                                <h3 style="font-size:14px;margin-top:9px;">{{ $resource->title }}</h3>
                                @if($resource->description)
                                    <p class="peer-muted" style="margin-top:5px;">{{ $resource->description }}</p>
                                @endif
                                @if($resource->url)
                                    <a href="{{ $resource->url }}" class="peer-btn peer-btn--outline peer-btn--small" style="margin-top:10px;" @if($external) target="_blank" rel="noopener" @endif>
                                        Open resource
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="peer-grid peer-grid--sidebar">
        <div class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Use resources in a study session</h2>
                        <p class="peer-card-sub">A simple way to combine peer support with CalMathics tools.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <div class="peer-list">
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">1. Agree on the topic</div>
                                <div class="peer-list-meta">Use your learning focus or the mentee's session agenda to choose one topic, not the whole subject.</div>
                            </div>
                            <span class="peer-pill peer-pill--info">Start</span>
                        </div>
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">2. Explain it in your own words</div>
                                <div class="peer-list-meta">The mentor explains first, then asks the mentee to explain it back. This is more useful than copying an answer.</div>
                            </div>
                            <span class="peer-pill peer-pill--info">Explain</span>
                        </div>
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">3. Ask CalMathics AI for a second explanation</div>
                                <div class="peer-list-meta">If a concept is still unclear, use CalMathics AI for another step-by-step explanation and compare it with the session notes.</div>
                            </div>
                            <a href="{{ url('/ai-tutor') }}" class="peer-btn peer-btn--outline peer-btn--small">Open AI</a>
                        </div>
                        <div class="peer-list-item">
                            <div>
                                <div class="peer-list-title">4. Practise with a game or past question</div>
                                <div class="peer-list-meta">Use a short learning game or a WASSCE-style question to check understanding. Record what still needs work.</div>
                            </div>
                            <a href="{{ route('games.index') }}" class="peer-btn peer-btn--outline peer-btn--small">Open games</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Subjects in Peer Learning</h2>
                        <p class="peer-card-sub">CalMathics AI and the learning games are especially useful for calculation-heavy topics.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    @if($subjects->isEmpty())
                        <p class="peer-muted">Subjects are being set up.</p>
                    @else
                        <div class="peer-tag-row">
                            @foreach($subjects as $subject)
                                <span class="peer-tag">{{ $subject->name }}</span>
                            @endforeach
                        </div>
                    @endif
                    <div class="peer-divider"></div>
                    <div class="peer-note">
                        <strong>Study tip:</strong> Write down one question you still cannot answer before a session. A focused question makes peer time more useful.
                    </div>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <div>
                        <h2 class="peer-card-title">Calculator support</h2>
                        <p class="peer-card-sub">The CalMathics Toolkit explains calculator procedures used in WASSCE.</p>
                    </div>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">You can reference the toolkit during a session, but owning it is not required to join or take part in Peer Learning.</p>
                    <div class="peer-form-actions">
                        <a href="{{ route('toolkit') }}" class="peer-btn peer-btn--primary peer-btn--small">Open the toolkit</a>
                        <a href="{{ route('programs') }}" class="peer-btn peer-btn--outline peer-btn--small">CalMathics programmes</a>
                    </div>
                </div>
            </section>
        </div>

        <aside class="peer-stack">
            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Quick links</h2>
                </div>
                <div class="peer-card-body">
                    <div class="peer-list">
                        <a href="{{ url('/ai-tutor') }}" class="peer-list-item">
                            <div>
                                <div class="peer-list-title">CalMathics AI</div>
                                <div class="peer-list-meta">Ask a Mathematics question</div>
                            </div>
                            <span class="peer-pill peer-pill--info">Open</span>
                        </a>
                        <a href="{{ route('games.index') }}" class="peer-list-item">
                            <div>
                                <div class="peer-list-title">Learning games</div>
                                <div class="peer-list-meta">Calculator Detective and more</div>
                            </div>
                            <span class="peer-pill peer-pill--info">Open</span>
                        </a>
                        <a href="{{ route('toolkit') }}" class="peer-list-item">
                            <div>
                                <div class="peer-list-title">Toolkit</div>
                                <div class="peer-list-meta">Procedures and revision material</div>
                            </div>
                            <span class="peer-pill peer-pill--info">Open</span>
                        </a>
                    </div>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Stay safe</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">Do not use external links or private contact details to arrange study. Keep sessions and discussions inside CalMathics.</p>
                    <a href="{{ route('peer.guidelines') }}" class="peer-btn peer-btn--outline peer-btn--small peer-btn--block" style="margin-top:10px;">Safety &amp; conduct</a>
                </div>
            </section>

            <section class="peer-card">
                <div class="peer-card-head">
                    <h2 class="peer-card-title">Your profile</h2>
                </div>
                <div class="peer-card-body">
                    <p class="peer-muted">Keep your subjects and learning focus up to date so future mentor matching is accurate.</p>
                    <div class="peer-form-actions">
                        <a href="{{ route('peer.profile.edit') }}" class="peer-btn peer-btn--primary peer-btn--small peer-btn--block">Edit profile</a>
                        <a href="{{ route('peer.overview') }}" class="peer-btn peer-btn--quiet peer-btn--small peer-btn--block">Back to overview</a>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</x-peer-layout>
