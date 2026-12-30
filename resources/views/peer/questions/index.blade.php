@php
    $user = auth()->user();
    $avatar = strtoupper(mb_substr($user->name, 0, 1));
    $selectedType = old('type', $activeType?->value ?? 'question');
@endphp

<x-peer-layout
    title="Public Discussions"
    description="Ask a question, share a thought or motivate another student."
    active="questions"
>
    @push('styles')
        <style>
            .q-composer textarea::placeholder { color: #98A4BA; }
            .q-section-title {
                display: flex; align-items: center; gap: 10px;
                margin: 2px 0 0; font-family: 'Sora', sans-serif;
                font-size: 19px; font-weight: 700; letter-spacing: -0.02em; color: var(--ink);
            }
            .q-section-title::before {
                content: ''; width: 6px; height: 22px; border-radius: 3px;
                background: linear-gradient(180deg, var(--gold-bright), var(--gold));
            }
            .q-section-title--feed { margin-top: 18px; }
            .q-section-title--feed::before { background: linear-gradient(180deg, var(--blue-bright), var(--blue)); }
        </style>
    @endpush

    <div class="q-layout">
        <h2 class="q-section-title">Ask your question or share a thought</h2>

        <form method="POST" action="{{ route('peer.questions.store') }}" enctype="multipart/form-data" class="q-composer">
            @csrf

            <div class="q-composer-head">
                <span class="q-avatar" aria-hidden="true">{{ $avatar }}</span>
                <div>
                    <div class="q-composer-name">{{ $user->name }}</div>
                    <div class="q-composer-sub">Posting publicly · your CalMathics account</div>
                </div>
            </div>

            <div class="q-compose-tabs" role="radiogroup" aria-label="Post type">
                @foreach(\App\Enums\Peer\DiscussionType::cases() as $type)
                    <label class="q-compose-tab">
                        <input type="radio" name="type" value="{{ $type->value }}" @checked($selectedType === $type->value)>
                        <span>{{ $type->composerLabel() }}</span>
                    </label>
                @endforeach
            </div>

            <label for="discussion-body" class="peer-label-note" style="display:block;margin-top:8px;">Your post</label>
            <textarea id="discussion-body" name="body" maxlength="3000" placeholder="What do you want to ask or share?">{{ old('body') }}</textarea>
            @error('body') <span class="peer-error">{{ $message }}</span> @enderror
            @error('type') <span class="peer-error">{{ $message }}</span> @enderror

            <div class="q-photo-row">
                <label class="q-photo-label" for="discussion-image">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><path d="m21 15-5-5L5 21"></path></svg>
                    Add picture
                </label>
                <input type="file" id="discussion-image" name="image" accept="image/jpeg,image/png,image/webp" class="q-photo-input">
                <span class="q-photo-name" id="discussion-image-name">JPG, PNG or WebP · up to 5 MB</span>
            </div>
            @error('image') <span class="peer-error">{{ $message }}</span> @enderror
            <img id="discussion-image-preview" class="q-post-image" alt="Selected picture preview" hidden>

            <div class="q-compose-foot">
                <span class="q-composer-sub">Anyone registered on CalMathics can reply.</span>
                <button type="submit" class="peer-btn peer-btn--gold" id="discussion-submit">Post</button>
            </div>
        </form>

        <h2 class="q-section-title q-section-title--feed">What people are discussing</h2>

        <div class="q-feed-bar">
            <div class="q-feed-tabs">
                <a href="{{ route('peer.questions.index') }}" class="q-feed-tab {{ ! $activeType ? 'is-active' : '' }}">All</a>
                @foreach(\App\Enums\Peer\DiscussionType::cases() as $type)
                    <a href="{{ route('peer.questions.index', ['type' => $type->value]) }}" class="q-feed-tab {{ $activeType === $type ? 'is-active' : '' }}">{{ $type->label() }}</a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('peer.questions.index') }}" class="q-search">
                @if($activeType)
                    <input type="hidden" name="type" value="{{ $activeType->value }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" maxlength="100" placeholder="Search discussions" aria-label="Search discussions">
                <button type="submit" class="peer-btn peer-btn--outline peer-btn--small">Search</button>
            </form>
        </div>

        @if($questions->isEmpty())
            <section class="q-post q-empty-feed">
                <strong>No posts yet.</strong>
                <p class="peer-muted" style="margin-top:4px;">Ask a question, share a thought or post something encouraging.</p>
            </section>
        @else
            @foreach($questions as $question)
                @php
                    $tone = $question->type->tone();
                    $pillClass = $tone === 'neutral' ? 'peer-pill' : 'peer-pill peer-pill--'.$tone;
                @endphp
                <article class="q-post">
                    <div class="q-post-head">
                        <span class="q-avatar" aria-hidden="true">{{ strtoupper(mb_substr($question->user?->peerProfile?->display_name ?? $question->user?->name ?? 'S', 0, 1)) }}</span>
                        <div style="min-width:0;">
                            <div class="q-post-author">
                                <strong>{{ $question->user?->peerProfile?->display_name ?? $question->user?->name ?? 'Student' }}</strong>
                                {{ $question->type->feedLabel() }}
                            </div>
                            <div class="q-post-meta">{{ $question->created_at?->diffForHumans() }} · Public</div>
                        </div>
                        <span class="{{ $pillClass }} q-post-type">{{ $question->type->label() }}</span>
                    </div>

                    @if(filled($question->body))
                        <div class="q-post-body {{ $question->isQuestion() ? 'q-post-body--question' : '' }}">
                            {!! nl2br(e(\Illuminate\Support\Str::limit($question->body, 420))) !!}
                        </div>
                    @endif

                    @if($question->image_path)
                        <a href="{{ route('peer.questions.show', $question) }}">
                            <img src="{{ $question->imageUrl() }}" alt="Picture shared in a public discussion" class="q-post-image" loading="lazy">
                        </a>
                    @endif

                    <div class="q-actions">
                        <a href="{{ route('peer.questions.show', $question) }}#answers" class="q-action">
                            {{ $question->answers_count }} {{ strtolower($question->type->answersLabel()) }}
                        </a>
                        <a href="{{ route('peer.questions.show', $question) }}#reply" class="q-action">{{ $question->isQuestion() ? 'Answer' : 'Reply' }}</a>
                        <button type="button" class="q-action" data-copy-url="{{ route('peer.questions.show', $question) }}">Share</button>
                        @if($question->created_at?->diffInDays(now()) < 7)
                            <span class="q-action" style="cursor:default;">{{ $question->views_count }} views</span>
                        @endif
                    </div>
                </article>
            @endforeach

            {{ $questions->links('peer.partials.pagination') }}
        @endif
    </div>

    @push('scripts')
        <script>
            (function () {
                var body = document.getElementById('discussion-body');
                var submit = document.getElementById('discussion-submit');
                var tabs = document.querySelectorAll('input[name="type"]');
                var placeholders = {
                    question: 'What do you want to ask?',
                    thought: 'Share a thought with other students...',
                    motivation: 'Share something encouraging...'
                };
                var labels = {
                    question: 'Ask question',
                    thought: 'Post thought',
                    motivation: 'Post motivation'
                };

                tabs.forEach(function (tab) {
                    tab.addEventListener('change', function () {
                        if (body) {
                            body.placeholder = placeholders[tab.value] || placeholders.question;
                        }
                        if (submit) {
                            submit.textContent = labels[tab.value] || 'Post';
                        }
                    });
                });

                if (body) {
                    body.placeholder = placeholders[{{ \Illuminate\Support\Js::from($selectedType) }}] || placeholders.question;
                }
                if (submit) {
                    submit.textContent = labels[{{ \Illuminate\Support\Js::from($selectedType) }}] || 'Post';
                }

                var image = document.getElementById('discussion-image');
                var imageName = document.getElementById('discussion-image-name');
                var preview = document.getElementById('discussion-image-preview');
                var objectUrl = null;

                if (image) {
                    image.addEventListener('change', function () {
                        if (objectUrl) {
                            URL.revokeObjectURL(objectUrl);
                            objectUrl = null;
                        }

                        if (!image.files || !image.files[0]) {
                            if (imageName) imageName.textContent = 'JPG, PNG or WebP · up to 5 MB';
                            if (preview) preview.hidden = true;
                            return;
                        }

                        if (imageName) imageName.textContent = image.files[0].name;
                        if (preview) {
                            objectUrl = URL.createObjectURL(image.files[0]);
                            preview.src = objectUrl;
                            preview.hidden = false;
                        }
                    });
                }

                document.querySelectorAll('[data-copy-url]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        var url = button.getAttribute('data-copy-url');
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(url).then(function () {
                                button.textContent = 'Link copied';
                            });
                        }
                    });
                });
            })();
        </script>
    @endpush
</x-peer-layout>
