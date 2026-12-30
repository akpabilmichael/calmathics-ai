@php
    $user = auth()->user();
    $avatar = strtoupper(mb_substr($question->user?->peerProfile?->display_name ?? $question->user?->name ?? 'S', 0, 1));
    $tone = $question->type->tone();
    $pillClass = $tone === 'neutral' ? 'peer-pill' : 'peer-pill peer-pill--'.$tone;

    $topAnswers = $answers->where('helpful_count', '>', 0)->take(3)->values();
    $maxHelpful = (int) ($topAnswers->max('helpful_count') ?: 1);
    $barColors = ['#4567B7', '#D4A72C', '#2F8A5B', '#8A5FB0', '#C0563B'];
@endphp

<x-peer-layout
    :title="$question->isQuestion() ? \Illuminate\Support\Str::limit($question->title, 70) : $question->type->label()"
    description="Public discussion"
    active="questions"
>
    @push('styles')
        <style>
            .q-top-answer {
                display: grid; gap: 8px; padding: 12px 14px;
                background: #fff; border: 1px solid var(--line); border-radius: 13px;
                text-decoration: none; color: var(--ink);
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }
            .q-top-answer:hover { border-color: #C9D6EE; box-shadow: 0 16px 30px -26px rgba(9, 20, 45, 0.5); }
            .q-top-answer-meta { display: flex; align-items: center; gap: 10px; }
            .q-top-answer-body {
                flex: 1; min-width: 0; color: #33415C; font-size: 13px; line-height: 1.5;
                overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
            }
            .q-top-answer-count { font-family: 'Sora', sans-serif; font-size: 15px; font-weight: 700; }
            .q-vote-track { height: 8px; border-radius: 999px; background: #EEF2F8; overflow: hidden; }
            .q-vote-track > span { display: block; height: 100%; border-radius: inherit; transition: width 0.3s ease; }
            .q-answer-card { scroll-margin-top: 90px; }
            .q-replies { margin-top: 12px; padding-top: 10px; border-top: 1px dashed #E6EBF4; display: grid; gap: 8px; }
            .q-reply { display: flex; gap: 8px; }
            .q-reply-body { color: #33415C; font-size: 12.5px; line-height: 1.6; }
            .q-reply-meta { color: var(--muted); font-size: 10.5px; margin-top: 2px; }
            .q-reply-toggle {
                display: inline-flex; align-items: center; gap: 5px; padding: 6px 9px;
                border-radius: 8px; border: 0; background: transparent; color: var(--blue-600);
                font-size: 11.5px; font-weight: 700; cursor: pointer;
            }
            .q-reply-toggle:hover { background: var(--blue-soft); }
            .q-reply-form { margin-top: 8px; display: grid; gap: 8px; }
            .q-reply-form textarea {
                width: 100%; min-height: 60px; padding: 9px 11px; border: 1px solid #CFD8E8;
                border-radius: 9px; background: #FBFCFE; color: var(--ink); font: inherit; font-size: 12.5px;
                resize: vertical; outline: none;
            }
            .q-reply-form textarea:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(69, 103, 183, 0.13); }
        </style>
    @endpush

    <x-slot name="actions">
        <a href="{{ route('peer.questions.index') }}" class="peer-btn peer-btn--outline peer-btn--small">All discussions</a>
    </x-slot>

    <div class="q-layout">
        <article class="q-post">
            <div class="q-post-head">
                <span class="q-avatar" aria-hidden="true">{{ $avatar }}</span>
                <div style="min-width:0;">
                    <div class="q-post-author">
                        <strong>{{ $question->user?->peerProfile?->display_name ?? $question->user?->name ?? 'Student' }}</strong>
                        {{ $question->type->feedLabel() }}
                    </div>
                    <div class="q-post-meta">{{ $question->created_at?->format('M j, Y g:i A') }} · Public</div>
                </div>
                <span class="{{ $pillClass }} q-post-type">{{ $question->type->label() }}</span>
            </div>

            @if(filled($question->body))
                <div class="q-post-body {{ $question->isQuestion() ? 'q-post-body--question' : '' }}">
                    {!! nl2br(e($question->body)) !!}
                </div>
            @endif

            @if($question->image_path)
                <img src="{{ $question->imageUrl() }}" alt="Picture shared in a public discussion" class="q-post-image">
            @endif

            <div class="q-actions">
                <a href="#answers" class="q-action">{{ $question->answers_count }} {{ strtolower($question->type->answersLabel()) }}</a>
                <span class="q-action" style="cursor:default;">{{ $question->views_count }} views</span>
                <button type="button" class="q-action" data-copy-url="{{ route('peer.questions.show', $question) }}">Share</button>

                @if($isOwner)
                    <form method="POST" action="{{ route('peer.questions.close', $question) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $question->status === \App\Enums\Peer\QuestionStatus::Closed ? 'open' : 'closed' }}">
                        <button type="submit" class="q-action">{{ $question->status === \App\Enums\Peer\QuestionStatus::Closed ? 'Reopen' : 'Close post' }}</button>
                    </form>
                @endif

                @if(! $isOwner)
                    <details style="margin-left:auto;">
                        <summary class="q-action" style="list-style:none;">Report</summary>
                        <form method="POST" action="{{ route('peer.reports.store') }}" style="margin-top:8px;min-width:220px;">
                            @csrf
                            <input type="hidden" name="reportable_type" value="question">
                            <input type="hidden" name="reportable_id" value="{{ $question->id }}">
                            <div class="peer-field">
                                <label for="question_report_category">Reason</label>
                                <select id="question_report_category" name="category" required>
                                    @foreach(\App\Enums\Peer\ReportCategory::cases() as $category)
                                        <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="peer-field">
                                <label for="question_report_details">Details <span class="peer-label-note">(optional)</span></label>
                                <textarea id="question_report_details" name="details" maxlength="2000" style="min-height:60px;"></textarea>
                            </div>
                            <button type="submit" class="peer-btn peer-btn--danger peer-btn--small">Send report</button>
                        </form>
                    </details>
                @endif
            </div>
        </article>

        @if($canAnswer)
            <section class="q-post q-answer-composer" id="reply">
                <div class="q-post-head">
                    <span class="q-avatar" aria-hidden="true">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <div>
                        <div class="q-post-author"><strong>{{ $user->name }}</strong></div>
                        <div class="q-post-meta">{{ $question->type->answerLabel() }} this post</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('peer.questions.answers.store', $question) }}" style="margin-top:10px;">
                    @csrf
                    <div class="peer-field">
                        <label for="answer_body" class="peer-label-note">Your {{ strtolower($question->type->answerLabel()) }}</label>
                        <textarea id="answer_body" name="body" maxlength="3000" required placeholder="{{ $question->isQuestion() ? 'Write a clear answer...' : 'Write a reply...' }}">{{ old('body') }}</textarea>
                        @error('body') <span class="peer-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="peer-form-actions">
                        <button type="submit" class="peer-btn peer-btn--gold">Post {{ strtolower($question->type->answerLabel()) }}</button>
                    </div>
                </form>
            </section>
        @endif

        @if($topAnswers->isNotEmpty())
            <section class="q-post" id="top-answers">
                <div class="q-feed-bar" style="margin-bottom:8px;">
                    <div>
                        <h2 style="font-size:18px;">Top answers</h2>
                        <p class="peer-muted" style="font-size:11.5px;">The answers with the most agreeing votes.</p>
                    </div>
                </div>
                <div class="peer-stack">
                    @foreach($topAnswers as $index => $answer)
                        @php($color = $barColors[$index % count($barColors)])
                        <a href="#answer-{{ $answer->id }}" class="q-top-answer">
                            <div class="q-top-answer-meta">
                                <span class="q-avatar" aria-hidden="true">{{ strtoupper(mb_substr($answer->user?->peerProfile?->display_name ?? $answer->user?->name ?? 'S', 0, 1)) }}</span>
                                <span class="q-top-answer-body">{{ \Illuminate\Support\Str::limit($answer->body, 120) }}</span>
                                <span class="q-top-answer-count" style="color:{{ $color }};">{{ $answer->helpful_count }}</span>
                            </div>
                            <div class="q-vote-track" aria-hidden="true">
                                <span style="width: {{ max(4, (int) round($answer->helpful_count / $maxHelpful * 100)) }}%; background: {{ $color }};"></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="answers">
            <div class="q-feed-bar" style="margin-bottom:10px;">
                <div>
                    <h2 style="font-size:18px;">{{ $question->type->answersLabel() }}</h2>
                    <p class="peer-muted" style="font-size:11.5px;">Agree or disagree with any {{ strtolower($question->type->answerLabel()) }}.</p>
                </div>
                <span class="peer-muted">{{ $answers->count() }} shown</span>
            </div>

            @if($answers->isEmpty())
                <section class="q-post q-empty-feed">
                    <strong>No {{ strtolower($question->type->answersLabel()) }} yet.</strong>
                    <p class="peer-muted" style="margin-top:4px;">Be the first to respond.</p>
                </section>
            @else
                <div class="peer-stack">
                    @foreach($answers as $answer)
                        @php($myVote = $answer->votes->first()?->value)
                        @php($answerAvatar = strtoupper(mb_substr($answer->user?->peerProfile?->display_name ?? $answer->user?->name ?? 'S', 0, 1)))
                        <article class="q-answer-card {{ $answer->is_accepted ? 'q-answer-card--accepted' : '' }}" id="answer-{{ $answer->id }}">
                            <div class="q-post-head">
                                <span class="q-avatar" aria-hidden="true">{{ $answerAvatar }}</span>
                                <div style="min-width:0;">
                                    <div class="q-post-author">
                                        <strong>{{ $answer->user?->peerProfile?->display_name ?? $answer->user?->name ?? 'Student' }}</strong>
                                    </div>
                                    <div class="q-post-meta">{{ $answer->created_at?->diffForHumans() }}</div>
                                </div>
                                @if($answer->is_accepted)
                                    <span class="peer-pill peer-pill--success q-post-type">Accepted</span>
                                @endif
                            </div>

                            <div class="q-answer-body">{!! nl2br(e($answer->body)) !!}</div>

                            <div class="q-actions">
                                @if($answer->user_id !== $user->id)
                                    <form method="POST" action="{{ route('peer.answers.rate', $answer) }}">
                                        @csrf
                                        <input type="hidden" name="vote" value="agree">
                                        <button type="submit" class="q-action {{ $myVote === 1 ? 'q-action--agree' : '' }}">Agree {{ $answer->helpful_count }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('peer.answers.rate', $answer) }}">
                                        @csrf
                                        <input type="hidden" name="vote" value="disagree">
                                        <button type="submit" class="q-action {{ $myVote === -1 ? 'q-action--disagree' : '' }}">Disagree {{ $answer->disagree_count }}</button>
                                    </form>
                                @else
                                    <span class="q-action" style="cursor:default;">Agree {{ $answer->helpful_count }}</span>
                                    <span class="q-action" style="cursor:default;">Disagree {{ $answer->disagree_count }}</span>
                                @endif

                                @if($isOwner && $question->isQuestion())
                                    <form method="POST" action="{{ route('peer.questions.answers.accept', [$question, $answer]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="q-action {{ $answer->is_accepted ? 'q-action--accept' : '' }}">
                                            {{ $answer->is_accepted ? 'Accepted' : 'Accept answer' }}
                                        </button>
                                    </form>
                                @endif

                                <button type="button" class="q-reply-toggle" data-reply-toggle="answer-{{ $answer->id }}">Reply</button>

                                @if($answer->user_id !== $user->id)
                                    <details style="margin-left:auto;">
                                        <summary class="q-action" style="list-style:none;">Report</summary>
                                        <form method="POST" action="{{ route('peer.reports.store') }}" style="margin-top:8px;min-width:220px;">
                                            @csrf
                                            <input type="hidden" name="reportable_type" value="answer">
                                            <input type="hidden" name="reportable_id" value="{{ $answer->id }}">
                                            <div class="peer-field">
                                                <label for="answer_category_{{ $answer->id }}">Reason</label>
                                                <select id="answer_category_{{ $answer->id }}" name="category" required>
                                                    @foreach(\App\Enums\Peer\ReportCategory::cases() as $category)
                                                        <option value="{{ $category->value }}">{{ $category->label() }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button type="submit" class="peer-btn peer-btn--danger peer-btn--small" style="margin-top:6px;">Send report</button>
                                        </form>
                                    </details>
                                @endif
                            </div>

                            @if($answer->comments->isNotEmpty())
                                <div class="q-replies">
                                    @foreach($answer->comments as $comment)
                                        <div class="q-reply">
                                            <span class="q-avatar" aria-hidden="true" style="width:26px;height:26px;font-size:9.5px;">{{ strtoupper(mb_substr($comment->user?->peerProfile?->display_name ?? $comment->user?->name ?? 'S', 0, 1)) }}</span>
                                            <div style="min-width:0;">
                                                <div class="q-reply-body">{!! nl2br(e($comment->body)) !!}</div>
                                                <div class="q-reply-meta">{{ $comment->user?->peerProfile?->display_name ?? $comment->user?->name ?? 'Student' }} · {{ $comment->created_at?->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="q-reply-form" data-reply-form="answer-{{ $answer->id }}" hidden>
                                <form method="POST" action="{{ route('peer.comments.store') }}">
                                    @csrf
                                    <input type="hidden" name="commentable_type" value="answer">
                                    <input type="hidden" name="commentable_id" value="{{ $answer->id }}">
                                    <textarea name="body" maxlength="1000" required placeholder="Reply to this answer..."></textarea>
                                    <div class="peer-form-actions" style="margin-top:6px;">
                                        <button type="submit" class="peer-btn peer-btn--primary peer-btn--small">Post reply</button>
                                    </div>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    @push('scripts')
        <script>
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

            document.querySelectorAll('[data-reply-toggle]').forEach(function (button) {
                button.addEventListener('click', function () {
                    var form = document.querySelector('[data-reply-form="' + button.getAttribute('data-reply-toggle') + '"]');
                    if (form) {
                        var isHidden = form.hidden;
                        form.hidden = !isHidden;
                        button.textContent = isHidden ? 'Cancel' : 'Reply';
                        if (!isHidden) {
                            var textarea = form.querySelector('textarea');
                            if (textarea) textarea.focus();
                        }
                    }
                });
            });
        </script>
    @endpush
</x-peer-layout>